<?php

namespace App\Jobs;

use App\Models\ManualFb;
use App\Models\FbPost;
use App\Models\FacebookPage;
use App\Jobs\CheckFacebookStatusJob;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProcessManualFacebookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $manualId;

    public $timeout = 180; // hard safety
    public $tries   = 2;

    public function __construct(int $manualId)
    {
        $this->manualId = $manualId;
    }

    public function handle()
    {
        Log::info('🟢 FB MANUAL JOB STARTED', ['manual_id' => $this->manualId]);

        $manual = ManualFb::find($this->manualId);
        if (!$manual) {
            Log::warning('❌ ManualFb not found', ['manual_id' => $this->manualId]);
            return;
        }

        $videoPath     = null;
        $processedFile = null;

        $post = FbPost::create([
            'facebook_page_id' => $manual->facebook_page_id,
            'status'           => 'processing',
            'post_type'        => $manual->post_type,
        ]);

        try {
            /* =====================================================
               1️⃣ SOURCE VIDEO
            ===================================================== */
            if ($manual->video_path) {
                $videoPath = storage_path("app/public/{$manual->video_path}");
                if (!file_exists($videoPath)) {
                    throw new \Exception('Uploaded video not found');
                }
            } else {
                $file = $this->downloadVideo(
                    $manual->video_url,
                    storage_path('app/public/temp')
                );

                if (!$file) {
                    throw new \Exception('Video download failed');
                }

                $videoPath = storage_path("app/public/temp/{$file}");
            }

            $page = FacebookPage::find($manual->facebook_page_id);
            if (!$page) {
                throw new \Exception('Facebook page not found');
            }

            /* =====================================================
               2️⃣ UPLOAD
            ===================================================== */
            if ($manual->post_type === 'reel') {

                // Prepare reel
                $processedFile = $this->prepareReelVideo($videoPath);

                // Resumable Reel Upload
                $videoId = $this->postFacebookReel(
                    $page,
                    $processedFile,
                    $manual->description ?? ''
                );

            } else {

                // Normal Video Upload
                $videoId = $this->postFacebookVideo(
                    $page,
                    $videoPath,
                    $manual->description ?? ''
                );
            }

            /* =====================================================
               3️⃣ SAVE + STATUS JOB
            ===================================================== */
            $post->update([
                'external_id' => $videoId,
            ]);

            CheckFacebookStatusJob::dispatch(
                $post->id,
                $videoId,
                $page->access_token,
                $manual->post_type
            )
            ->onQueue('facebook')
            ->delay(now()->addSeconds(15));

            $manual->delete();

        } catch (\Throwable $e) {

            Log::error('🔴 FB MANUAL FAILED', [
                'manual_id' => $this->manualId,
                'error'     => $e->getMessage(),
            ]);

            $post->update([
                'status'   => 'failed',
                'response' => $e->getMessage(),
            ]);
        }

       /* =====================================================
        🧹 CLEANUP (FB SAFE – deletes fb + temp)
        ===================================================== */
        try {

            // 1️⃣ Delete original source video (fb OR temp)
            if ($videoPath && file_exists($videoPath)) {
                @unlink($videoPath);

                Log::info('🗑 FB source video deleted', [
                    'path' => $videoPath,
                ]);
            }

            // 2️⃣ Delete processed reel (always in temp)
            if ($processedFile) {
                $processedPath = storage_path("app/public/temp/{$processedFile}");

                if (file_exists($processedPath)) {
                    @unlink($processedPath);

                    Log::info('🗑 FB processed reel deleted', [
                        'path' => $processedPath,
                    ]);
                }
            }

        } catch (\Throwable $e) {
            Log::warning('⚠️ FB cleanup failed', [
                'error' => $e->getMessage(),
            ]);
        }
        Log::info('🧹 FB MANUAL CLEANUP DONE', ['post_id' => $post->id]);
    }

    /* =====================================================
       HELPERS
    ===================================================== */

    private function postFacebookReel(FacebookPage $page, string $fileName, string $caption): string
    {
        $videoPath = storage_path("app/public/temp/{$fileName}");

        /* STEP 1: START */
        $start = Http::asForm()->post(
            "https://graph.facebook.com/v23.0/{$page->page_id}/video_reels",
            [
                'upload_phase' => 'start',
                'access_token' => $page->access_token,
            ]
        );

        if ($start->failed()) {
            throw new \Exception($start->json('error.message') ?? 'Reel start failed');
        }

        $videoId   = $start->json('video_id');
        $uploadUrl = $start->json('upload_url');

        if (!$videoId || !$uploadUrl) {
            throw new \Exception('Invalid reel upload session');
        }

        /* STEP 2: CHUNKS */
        $handle    = fopen($videoPath, 'rb');
        $fileSize  = filesize($videoPath);
        $offset    = 0;
        $chunkSize = 2 * 1024 * 1024;

        while (!feof($handle)) {
            $chunk = fread($handle, $chunkSize);

            $upload = Http::withOptions([
                'stream' => true,
                'timeout' => 180,
            ])->withHeaders([
                'Authorization'  => "OAuth {$page->access_token}",
                'offset'         => (string) $offset,
                'file_size'      => (string) $fileSize,
                'Content-Length' => strlen($chunk),
            ])->withBody($chunk, 'application/octet-stream')
            ->post($uploadUrl);

            if ($upload->failed()) {
                fclose($handle);
                throw new \Exception('Reel chunk upload failed');
            }

            $offset += strlen($chunk);
        }

        fclose($handle);

        /* STEP 3: FINISH */
        $finish = Http::asForm()->post(
            "https://graph.facebook.com/v23.0/{$page->page_id}/video_reels",
            [
                'upload_phase' => 'finish',
                'video_state'  => 'PUBLISHED',
                'video_id'     => $videoId,
                'description'  => $caption,
                'access_token' => $page->access_token,
            ]
        );

        if ($finish->failed()) {
            throw new \Exception('Reel finish failed');
        }

        return $videoId;
    }

    private function postFacebookVideo(
    FacebookPage $page,
    string $videoPath,
    string $caption
): string {
    if (!file_exists($videoPath)) {
        throw new \Exception("Video file not found: {$videoPath}");
    }

    $stream = fopen($videoPath, 'r');

    if ($stream === false) {
        throw new \Exception('Unable to open video file for reading');
    }

    try {
        $response = Http::timeout(0)          // ⏱ unlimited time (important)
            ->retry(2, 3000)                  // 🔁 retry network failures
            ->attach(
                'source',
                $stream,                      // ✅ stream from disk (no memory spike)
                basename($videoPath)
            )
            ->post(
                "https://graph-video.facebook.com/v23.0/{$page->page_id}/videos",
                [
                    'access_token' => $page->access_token,
                    'description'  => $caption,
                ]
            );

        $json = $response->json();

        if ($response->failed() || empty($json['id'])) {
            throw new \Exception(
                $json['error']['message']
                ?? 'Facebook video upload failed'
            );
        }

        return $json['id'];

    } finally {
        // 🧹 ALWAYS close file handle
        if (is_resource($stream)) {
            fclose($stream);
        }
    }
}
    private function downloadVideo(string $videoUrl, string $saveDir): ?string
    {
        if (!is_dir($saveDir)) mkdir($saveDir, 0777, true);

        $fileName = Str::uuid() . '.mp4';
        $path = "{$saveDir}/{$fileName}";

        if (preg_match('/drive\.google\.com/', $videoUrl)) {
            preg_match('/[-\w]{25,}/', $videoUrl, $m);
            if (!$m) return null;
            $videoUrl = "https://drive.google.com/uc?export=download&id={$m[0]}";
        }

        $res = Http::timeout(120)->get($videoUrl);
        if (!$res->successful()) return null;

        file_put_contents($path, $res->body());

        return file_exists($path) && filesize($path) > 0 ? $fileName : null;
    }

    private function prepareReelVideo($inputPath)
{
    if (!file_exists($inputPath)) {
        throw new \Exception("Video file not found: {$inputPath}");
    }

    // Generate new file name
    $fileName = Str::uuid() . '_processed.mp4';
    $outputPath = storage_path('app/public/temp/' . $fileName);

    // Check original duration
    $originalDuration = shell_exec("ffprobe -i " . escapeshellarg($inputPath) . " \
        -show_entries format=duration -v quiet -of csv=\"p=0\"");
    $originalDuration = floatval($originalDuration);

    // If too long, trim to 90 seconds
    $trimOption = "";
    if ($originalDuration > 90) {
        $trimOption = "-t 90";
    }

    // FFmpeg processing with Facebook requirements
    $cmd = "ffmpeg -i " . escapeshellarg($inputPath) . " \
      -vf \"scale=1080:1920:force_original_aspect_ratio=decrease,\
      pad=1080:1920:(ow-iw)/2:(oh-ih)/2,setsar=1\" \
      -r 30 \
      -c:v libx264 -preset veryfast -profile:v high -level:v 4.1 -pix_fmt yuv420p \
      -g 60 -sc_threshold 0 \
      -c:a aac -b:a 128k -ac 2 -ar 48000 \
      -movflags +faststart \
      {$trimOption} \
      " . escapeshellarg($outputPath) . " -y";

    exec($cmd, $output, $returnCode);

    if ($returnCode !== 0) {
        throw new \Exception("FFmpeg processing failed: " . implode("\n", $output));
    }

    // Validate duration after processing
    $duration = shell_exec("ffprobe -i " . escapeshellarg($outputPath) . " \
        -show_entries format=duration -v quiet -of csv=\"p=0\"");
    $duration = floatval($duration);

    if ($duration < 3 || $duration > 90) {
        unlink($outputPath);
        throw new \Exception("Video duration must be between 3 and 90 seconds. Duration: {$duration}s");
    }

    // Return only file name (without path)
    return $fileName;
}
}