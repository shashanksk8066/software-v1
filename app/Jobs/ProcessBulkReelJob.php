<?php

namespace App\Jobs;

use App\Models\BulkSchedule;
use App\Models\Post;
use App\Models\InstagramAccount;
use App\Services\GoogleDriveService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProcessBulkReelJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $bulkId;
    public string $timeNow;

    public int $timeout = 300;
    public int $tries   = 1;

    public function __construct(int $bulkId, string $timeNow)
    {
        $this->bulkId  = $bulkId;
        $this->timeNow = $timeNow;
    }

    public function handle(): void
    {
        Log::info('🟢 IG BULK REEL JOB STARTED', [
            'bulk_id' => $this->bulkId,
            'time'    => $this->timeNow,
            'job_id'  => $this->job?->getJobId(),
        ]);

        Log::info('📥 STEP 1 → Fetching BulkSchedule');
        $bulk = BulkSchedule::find($this->bulkId);

        if (!$bulk) {
            Log::warning('❌ BulkSchedule NOT FOUND', [
                'bulk_id' => $this->bulkId,
            ]);
            return;
        }

        Log::info('✅ BulkSchedule loaded', [
            'instagram_account_id' => $bulk->instagram_account_id,
            'drive_link'           => $bulk->drive_link,
        ]);

        /* =====================================================
           1️⃣ PICK NEXT UNUSED DRIVE VIDEO
        ===================================================== */
        Log::info('📂 STEP 2 → Picking next unused Drive video');

        $file = $this->pickNextDriveVideo(
            $bulk->drive_link,
            $bulk->instagram_account_id
        );

        if (!$file) {
            Log::info('⚠️ No unused Drive videos left', [
                'bulk_id' => $bulk->id,
            ]);
            return;
        }

        Log::info('✅ Drive video selected', [
            'drive_file_id' => $file->id,
            'file_name'     => $file->name ?? null,
        ]);

        /* =====================================================
           2️⃣ LOCK POST
        ===================================================== */
        Log::info('🔒 STEP 3 → Locking post (processing)');

        $post = Post::create([
            'instagram_account_id' => $bulk->instagram_account_id,
            'drive_file_id'        => $file->id,
            'status'               => 'processing',
        ]);

        Log::info('✅ Post locked', [
            'post_id'       => $post->id,
            'drive_file_id' => $file->id,
        ]);

        $inputPath = null;
        $processed = null;

        $caption = '';

        if ($bulk->static_caption) {
            $caption = $bulk->static_caption;
        } 
        elseif ($bulk->ai_caption_prompt) {
        $ai = $this->generateAICaption($bulk->ai_caption_prompt);

        if (!empty($ai['caption'])) {
            $caption = $ai['caption'];
        } else {
            Log::warning('AI caption failed', [
                'error' => $ai['error'] ?? null
            ]);
            $caption = '';
        }
    }

        try {
            /* =====================================================
               3️⃣ DOWNLOAD VIDEO
            ===================================================== */
            Log::info('⬇️ STEP 4 → Downloading Drive video');

            $downloaded = $this->downloadDriveVideo($file->id);
            if (!$downloaded) {
                throw new \Exception('Drive download failed');
            }

            $inputPath = storage_path("app/public/temp/{$downloaded}");

            Log::info('✅ Drive video downloaded', [
                'local_path' => $inputPath,
                'size_mb'    => round(filesize($inputPath) / 1024 / 1024, 2),
            ]);

            /* =====================================================
               4️⃣ FFMPEG → INSTAGRAM REEL FORMAT
            ===================================================== */
            Log::info('🎬 STEP 5 → Starting FFmpeg processing');

            $processed = $this->prepareInstagramReel($inputPath);
            $publicUrl = url("storage/temp/{$processed}");

            Log::info('✅ FFmpeg processing completed', [
                'processed_file' => $processed,
                'public_url'     => $publicUrl,
            ]);

            Log::info('File public check', [
            'exists' => file_exists(storage_path("app/public/temp/{$processed}")),
            'public_url' => url("storage/temp/{$processed}")
        ]);

            /* =====================================================
               5️⃣ CREATE IG CONTAINER
            ===================================================== */
            Log::info('📦 STEP 6 → Creating Instagram container');

            $account = InstagramAccount::find($bulk->instagram_account_id);
            if (!$account) {
                throw new \Exception('Instagram account not found');
            }

            Log::info('🔑 Instagram account loaded', [
                'ig_user_id' => $account->ig_user_id,
                'page_name'  => $account->page_name ?? null,
            ]);

             Log::info('details', [
                'video_url'    => $publicUrl,
                'caption'      => $caption,
                'access_token' => $account->access_token,
            ]);

            $res = Http::timeout(30)->post(
                "https://graph.facebook.com/v19.0/{$account->ig_user_id}/media",
                [
                    'media_type'   => 'REELS',
                    'video_url'    => $publicUrl,
                    'caption'      => $caption,
                    'access_token' => $account->access_token,
                ]
            );

            if (!$res->successful()) {
                throw new \Exception(
                    'Instagram container request failed: ' . $res->body()
                );
            }

            $container = $res->json();

            if (empty($container['id'])) {
                throw new \Exception(
                    $container['error']['message'] ?? 'Failed to create Instagram container'
                );
            }

            $containerId = $container['id'];

            Log::info('✅ IG container created', [
                'container_id' => $containerId,
                'post_id'      => $post->id,
            ]);

            /* =====================================================
               6️⃣ SAVE + DISPATCH STATUS JOB
            ===================================================== */
            Log::info('🚀 STEP 7 → Saving container + dispatching status job');

            $post->update([
                'external_id'    => $containerId,
                'video_path'     => basename($inputPath),
                'processed_path' => $processed,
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

        } catch (\Throwable $e) {

            Log::error('🔴 IG BULK REEL FAILED', [
                'bulk_id' => $bulk->id,
                'post_id' => $post->id ?? null,
                'error'   => $e->getMessage(),
            ]);

            if ($post) {
        $post->update([
            'status'   => 'failed',
            'response' => $e->getMessage(),
        ]);
    }

    // 🔥 CLEANUP IF STATUS JOB WON'T RUN
    if ($inputPath && file_exists($inputPath)) {
        @unlink($inputPath);
    }

    if ($processed) {
        $processedPath = storage_path("app/public/temp/{$processed}");
        if (file_exists($processedPath)) {
            @unlink($processedPath);
        }
    }
}
    }

    /* =====================================================
       HELPERS
    ===================================================== */

    private function pickNextDriveVideo(string $driveLink, int $instagramAccountId)
    {
        Log::info('🔍 Searching Drive folder', ['drive_link' => $driveLink]);

        preg_match('/[-\w]{25,}/', $driveLink, $m);
        $folderId = $m[0] ?? null;

        if (!$folderId) {
            Log::error('❌ Invalid Drive folder link');
            return null;
        }

        $drive = new GoogleDriveService();
        $files = $drive->listFilesInFolder($folderId);

        Log::info('📁 Drive files fetched', ['count' => count($files)]);

        foreach ($files as $file) {
            $used = Post::where('instagram_account_id', $instagramAccountId)
                ->where('drive_file_id', $file->id)
                ->whereIn('status', ['processing', 'posted'])
                ->exists();

            if (!$used) {
                Log::info('✅ Unused Drive file found', ['file_id' => $file->id]);
                return $file;
            }
        }

        Log::info('⚠️ All Drive files already used');
        return null;
    }

    private function downloadDriveVideo(string $fileId): ?string
    {
        Log::info('⬇️ Downloading Drive file', ['file_id' => $fileId]);

        $dir = storage_path('app/public/temp');
        if (!is_dir($dir)) mkdir($dir, 0777, true);

        $file = "{$fileId}.mp4";
        $path = "{$dir}/{$file}";

        $url = "https://drive.google.com/uc?export=download&id={$fileId}";

        $res = Http::withHeaders([
            'User-Agent' => 'Mozilla/5.0',
        ])->timeout(120)->get($url);

        if (!$res->successful()) {
            Log::error('❌ Drive download failed', ['status' => $res->status()]);
            return null;
        }

        file_put_contents($path, $res->body());

        Log::info('✅ Drive file saved', ['path' => $path]);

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


  private function generateAICaption(string $prompt): array
{
    try {

        $endpoint = config('services.ai.endpoint');
        $key      = config('services.gemini.key'); // 🔑 User's key from their .env

        if (empty($key)) {
            return [
                'caption' => null,
                'error'   => 'Gemini API key not configured',
            ];
        }

       Log::info("🤖 Sending AI request to central endpoint...");
       Log::info("📡 Endpoint: {$endpoint}");

        $response = Http::timeout(30)->post($endpoint, [
            'prompt'  => $prompt,
            'api_key' => $key, // ✅ Send user key to your API
            'provider'=> 'gemini', // optional future-proofing
        ]);

        if (!$response->successful()) {

            Log::error("❌ AI endpoint failed: " . $response->body());

            return [
                'caption' => null,
                'error'   => 'AI endpoint request failed',
            ];
        }

        $data = $response->json();

        $rawCaption =
            $data['text']
            ?? $data['caption']
            ?? $data['output']
            ?? null;

        if (!$rawCaption || !is_string($rawCaption)) {

            Log::error("❌ Invalid AI response: " . json_encode($data));

            return [
                'caption' => null,
                'error'   => 'Invalid AI response format',
            ];
        }

        // Clean formatting
        $cleanCaption = preg_replace('/^\*+|\*+$/', '', $rawCaption);
        $cleanCaption = trim($cleanCaption, "\" \n\r\t");

        return [
            'caption' => $cleanCaption,
            'error'   => null,
        ];

    } catch (\Throwable $e) {

        Log::error("🔥 AI Exception: {$e->getMessage()}");

        return [
            'caption' => null,
            'error'   => $e->getMessage(),
        ];
    }
}
}