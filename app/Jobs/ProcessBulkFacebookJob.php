<?php

namespace App\Jobs;

use App\Models\BulkFb;
use App\Models\FbPost;
use App\Models\FacebookPage;
use App\Services\GoogleDriveService;
use App\Jobs\CheckFacebookStatusJob;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProcessBulkFacebookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $bulkId;

    public $timeout = 180;
    public $tries   = 1;

    public function __construct(int $bulkId)
    {
        $this->bulkId = $bulkId;
    }

    public function handle()
    {
        Log::info('🟢 FB BULK JOB STARTED', ['bulk_id' => $this->bulkId]);

        $bulk = BulkFb::find($this->bulkId);
        if (!$bulk) {
            Log::warning('❌ BulkFb not found', ['bulk_id' => $this->bulkId]);
            return;
        }

        $page = FacebookPage::find($bulk->facebook_page_id);
        if (!$page) {
            Log::warning('❌ Facebook page not found', [
                'page_id' => $bulk->facebook_page_id
            ]);
            return;
        }

        /* =====================================================
           1️⃣ PICK DRIVE VIDEO
        ===================================================== */
        $file = $this->pickNextDriveVideo(
            $bulk->drive_link,
            $bulk->facebook_page_id
        );

        if (!$file) {
            Log::warning('⚠️ No unused Drive videos left');
            return;
        }

        $post = FbPost::create([
            'facebook_page_id' => $bulk->facebook_page_id,
            'drive_file_id'    => $file->id,
            'status'           => 'processing',
            'post_type'        => $bulk->post_type,
        ]);

        $downloaded     = null;
        $processedFile  = null;

        try {
            /* =====================================================
               2️⃣ DOWNLOAD
            ===================================================== */
            $downloaded = $this->downloadDriveVideo($file->id);
            if (!$downloaded) {
                throw new \Exception('Drive download failed');
            }

            $videoPath = storage_path("app/public/temp/{$downloaded}");

            /* =====================================================
               3️⃣ CAPTION
            ===================================================== */
            $caption = '';
            if ($bulk->static_caption) {
                $caption = $bulk->static_caption;
            } elseif ($bulk->ai_caption_prompt) {
                $caption = $this->generateAICaption(
                    $bulk->ai_caption_prompt
                )['caption'] ?? '';
            }

            /* =====================================================
               4️⃣ UPLOAD
            ===================================================== */
            if ($bulk->post_type === 'reel') {

                $processedFile = $this->prepareReelVideo($videoPath);

                $videoId = $this->postFacebookReel(
                    $page,
                    $processedFile,
                    $caption
                );

            } else {

                $videoId = $this->postFacebookVideo(
                    $page,
                    $videoPath,
                    $caption
                );
            }

            /* =====================================================
               5️⃣ STATUS JOB
            ===================================================== */
            $post->update([
                'external_id' => $videoId,
            ]);

            CheckFacebookStatusJob::dispatch(
                $post->id,
                $videoId,
                $page->access_token,
                $bulk->post_type
            )
            ->onQueue('facebook')
            ->delay(now()->addSeconds(15));

        } catch (\Throwable $e) {

            Log::error('🔴 FB BULK FAILED', [
                'bulk_id' => $bulk->id,
                'error'   => $e->getMessage(),
            ]);

            $post->update([
                'status'   => 'failed',
                'response' => $e->getMessage(),
            ]);
        }

        /* =====================================================
           🧹 CLEANUP
        ===================================================== */
        if ($downloaded) {
            @unlink(storage_path("app/public/temp/{$downloaded}"));
        }

        if ($processedFile) {
            @unlink(storage_path("app/public/temp/{$processedFile}"));
        }

        Log::info('🧹 FB BULK JOB FINISHED', ['post_id' => $post->id]);
    }

    /* =====================================================
       UPLOAD HELPERS (SAME AS MANUAL)
    ===================================================== */

    private function postFacebookReel(
        FacebookPage $page,
        string $fileName,
        string $caption
    ): string {
        $videoPath = storage_path("app/public/temp/{$fileName}");

        /* START */
        $start = Http::asForm()->post(
            "https://graph.facebook.com/v23.0/{$page->page_id}/video_reels",
            [
                'upload_phase' => 'start',
                'access_token' => $page->access_token,
            ]
        );

       $startJson = $start->json();

        if (!$start->successful() || empty($startJson['video_id']) || empty($startJson['upload_url'])) {
            throw new \Exception(
                $startJson['error']['message'] ?? 'Reel start failed'
            );
        }

        $videoId   = $startJson['video_id'];
        $uploadUrl = $startJson['upload_url'];

        if (!$videoId || !$uploadUrl) {
            throw new \Exception('Invalid reel upload session');
        }

        /* CHUNKS */
        $handle    = fopen($videoPath, 'rb');
        $fileSize  = filesize($videoPath);
        $offset    = 0;
        $chunkSize = 2 * 1024 * 1024;

        while (!feof($handle)) {
            $chunk = fread($handle, $chunkSize);

            $upload = Http::retry(2, 2000)
            ->withOptions([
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

        /* FINISH */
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

    /* =====================================================
       UTILS
    ===================================================== */

    private function pickNextDriveVideo(string $driveLink, int $pageId)
    {
        preg_match('/[-\w]{25,}/', $driveLink, $m);
        $folderId = $m[0] ?? null;
        if (!$folderId) return null;

        $drive = new GoogleDriveService();
        $files = $drive->listFilesInFolder($folderId);

        foreach ($files as $file) {
            $used = FbPost::where('facebook_page_id', $pageId)
                ->where('drive_file_id', $file->id)
                ->whereIn('status', ['processing', 'posted'])
                ->exists();

            if (!$used) return $file;
        }

        return null;
    }

    private function downloadDriveVideo(string $fileId): ?string
    {
        $dir = storage_path('app/public/temp');
        if (!is_dir($dir)) mkdir($dir, 0777, true);

        $file = "{$fileId}.mp4";
        $path = "{$dir}/{$file}";

        $res = Http::retry(2, 2000)->timeout(120)->get(
            "https://drive.google.com/uc?export=download&id={$fileId}"
        );

        if (!$res->successful()) return null;

        file_put_contents($path, $res->body());

        return file_exists($path) && filesize($path) > 0 ? $file : null;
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