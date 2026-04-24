<?php

namespace App\Jobs;

use App\Models\ManualSchedule;
use App\Models\InstagramAccount;
use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProcessManualReelJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $manualId;

    public $timeout = 300;
    public $tries   = 1;

    public function __construct(int $manualId)
    {
        $this->manualId = $manualId;
    }

    public function handle()
    {
        Log::info('🟢 IG MANUAL REEL JOB STARTED', [
            'manual_id' => $this->manualId,
            'job_id'    => $this->job?->getJobId(),
        ]);

        Log::info('📥 STEP 1 → Fetching ManualSchedule');
        $manual = ManualSchedule::find($this->manualId);

        if (!$manual) {
            Log::warning('❌ ManualSchedule NOT FOUND', [
                'manual_id' => $this->manualId,
            ]);
            return;
        }

        Log::info('✅ ManualSchedule loaded', [
            'instagram_account_id' => $manual->instagram_account_id,
            'video_path'           => $manual->video_path,
            'video_url'            => $manual->video_url,
        ]);

        Log::info('🔒 STEP 2 → Locking post (processing)');
        $post = Post::create([
            'instagram_account_id' => $manual->instagram_account_id,
            'status'               => 'processing',
        ]);

        Log::info('✅ Post locked', [
            'post_id' => $post->id,
        ]);

        $inputPath = null;
        $processed = null;

        try {
            /* ===========================
               1️⃣ GET VIDEO
            =========================== */
            Log::info('🎥 STEP 3 → Resolving video source');

            if ($manual->video_path) {
                $inputPath = storage_path("app/public/{$manual->video_path}");

                Log::info('📂 Using local video', [
                    'path' => $inputPath,
                ]);

                if (!file_exists($inputPath)) {
                    throw new \Exception('Local video not found');
                }
            } else {
                Log::info('🌐 Downloading video from URL', [
                    'url' => $manual->video_url,
                ]);

                $file = $this->downloadVideo(
                    $manual->video_url,
                    storage_path('app/public/temp')
                );

                if (!$file) {
                    throw new \Exception('Video download failed');
                }

                $inputPath = storage_path("app/public/temp/{$file}");

                Log::info('✅ Video downloaded', [
                    'local_path' => $inputPath,
                    'size_mb'    => round(filesize($inputPath) / 1024 / 1024, 2),
                ]);
            }

            /* ===========================
               2️⃣ FFMPEG PROCESS
            =========================== */
            Log::info('🎬 STEP 4 → Starting FFmpeg processing');

            $processed = $this->prepareInstagramReel($inputPath);
            $publicUrl = url("storage/temp/{$processed}");

            Log::info('✅ FFmpeg processing completed', [
                'processed_file' => $processed,
                'public_url'     => $publicUrl,
            ]);

            /* ===========================
               3️⃣ CREATE IG CONTAINER
            =========================== */
            Log::info('📦 STEP 5 → Creating Instagram container');

            $account = InstagramAccount::find($manual->instagram_account_id);
            if (!$account) {
                throw new \Exception('Instagram account not found');
            }

            Log::info('🔑 Instagram account loaded', [
                'ig_user_id' => $account->ig_user_id,
                'page_name'  => $account->page_name ?? null,
            ]);

            $container = Http::timeout(30)->post(
                "https://graph.facebook.com/v19.0/{$account->ig_user_id}/media",
                [
                    'media_type'   => 'REELS',
                    'video_url'    => $publicUrl,
                    'caption'      => $manual->caption ?? '',
                    'access_token' => $account->access_token,
                ]
            )->json();

            if (empty($container['id'])) {
                throw new \Exception(
                    $container['error']['message'] ?? 'Failed to create IG container'
                );
            }

            $containerId = $container['id'];

            Log::info('✅ IG container created', [
                'container_id' => $containerId,
                'post_id'      => $post->id,
            ]);

            /* ===========================
               4️⃣ SAVE + DISPATCH STATUS JOB
            =========================== */
            Log::info('🚀 STEP 6 → Saving container & dispatching status job');

            $post->update([
                'external_id'   => $containerId,
                'video_path'    => basename($inputPath),        // input file
                'processed_path'=> $processed,                  // processed file
            ]);

            CheckInstagramReelStatusJob::dispatch(
                $post->id,
                $containerId,
                $account->access_token
            )
                ->onQueue('instagram')
                ->delay(now()->addSeconds(20));

            Log::info('⏳ Status job dispatched', [
                'post_id'      => $post->id,
                'container_id' => $containerId,
            ]);

            $manual->delete();
            Log::info('🧹 ManualSchedule deleted after dispatch', [
                'manual_id' => $this->manualId,
            ]);

        } catch (\Throwable $e) {

            Log::error('🔴 IG MANUAL REEL FAILED', [
                'manual_id' => $manual->id ?? null,
                'post_id'   => $post->id ?? null,
                'error'     => $e->getMessage(),
            ]);

            $post->update([
                'status'   => 'failed',
                'response' => $e->getMessage(),
            ]);
        }


        Log::info('✅ IG MANUAL REEL JOB COMPLETED', [
            'post_id' => $post->id,
        ]);
    }

    /* =====================================================
       HELPERS
    ===================================================== */

    private function downloadVideo(string $url, string $dir): ?string
    {
        Log::info('⬇️ Downloading video', ['url' => $url]);

        if (!is_dir($dir)) mkdir($dir, 0777, true);

        if (preg_match('/drive\.google\.com/', $url)) {
            preg_match('/[-\w]{25,}/', $url, $m);
            if (!$m) return null;
            $url = "https://drive.google.com/uc?export=download&id={$m[0]}";
        }

        $file = Str::uuid() . '.mp4';
        $path = "{$dir}/{$file}";

        $res = Http::timeout(120)->get($url);
        if (!$res->successful()) {
            Log::error('❌ Video download failed', ['status' => $res->status()]);
            return null;
        }

        file_put_contents($path, $res->body());

        Log::info('✅ Video saved', ['path' => $path]);

        return filesize($path) > 0 ? $file : null;
    }

      private function prepareInstagramReel($inputPath)
    {
       
        if (!file_exists($inputPath)) {
            throw new \Exception("Video file not found: {$inputPath}");
        }

        // Generate new file name
        $fileName = Str::uuid() . '_insta_processed.mp4';
        $outputPath = storage_path('app/public/temp/' . $fileName);

        // Get duration
        $originalDuration = shell_exec("ffprobe -i " . escapeshellarg($inputPath) . " \
            -show_entries format=duration -v quiet -of csv=\"p=0\"");
        $originalDuration = floatval($originalDuration);

        // Trim if longer than 15 minutes (900s)
        $trimOption = "";
        if ($originalDuration > 900) {
            $trimOption = "-t 900";
        }

        // FFmpeg command for Instagram Reels
        $cmd = "ffmpeg -i " . escapeshellarg($inputPath) . " \
        -vf \"scale=1080:1920:force_original_aspect_ratio=decrease,\
        pad=1080:1920:(ow-iw)/2:(oh-ih)/2,setsar=1\" \
        -r 30 \
        -c:v libx264 -preset veryfast -profile:v high -level 4.1 -pix_fmt yuv420p \
        -b:v 4M -maxrate 8M -bufsize 4M \
        -g 60 -sc_threshold 0 \
        -c:a aac -b:a 128k -ac 2 -ar 48000 \
        -movflags +faststart \
        {$trimOption} \
        " . escapeshellarg($outputPath) . " -y";

        exec($cmd, $output, $returnCode);

        if ($returnCode !== 0) {
            throw new \Exception("FFmpeg processing failed: " . implode("\n", $output));
        }

        // Check output duration
        $duration = shell_exec("ffprobe -i " . escapeshellarg($outputPath) . " \
            -show_entries format=duration -v quiet -of csv=\"p=0\"");
        $duration = floatval($duration);

        if ($duration < 3 || $duration > 900) {
            unlink($outputPath);
            throw new \Exception("Video duration must be between 3 and 900 seconds. Duration: {$duration}s");
        }

        // Check file size (Instagram limit: 300MB)
        $fileSizeMB = filesize($outputPath) / (1024 * 1024);
        if ($fileSizeMB > 300) {
            unlink($outputPath);
            throw new \Exception("File size exceeds 300MB limit. Size: " . round($fileSizeMB, 2) . "MB");
        }

        return $fileName;
    }
}
   
