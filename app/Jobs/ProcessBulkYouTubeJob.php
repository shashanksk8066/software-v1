<?php

namespace App\Jobs;

use App\Models\BulkYt;
use App\Models\YtPost;
use App\Models\YouTubeAccount;
use App\Services\GoogleDriveService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProcessBulkYouTubeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $bulkId;

    public function __construct(int $bulkId)
    {
        $this->bulkId = $bulkId;
    }

    public function handle()
    {
        Log::info('🟢 YT BULK JOB STARTED', ['bulk_id' => $this->bulkId]);

        $bulk = BulkYt::find($this->bulkId);
        if (!$bulk) {
            Log::warning('❌ BulkYt not found', ['bulk_id' => $this->bulkId]);
            return;
        }

        $downloaded = null;
        $post       = null;

        try {
            /* ===============================
               📂 PICK DRIVE VIDEO
            =============================== */
            $file = $this->pickNextDriveVideo(
                $bulk->drive_link,
                $bulk->channel_id
            );

            if (!$file) {
                Log::warning('⚠️ No unused Drive videos left', [
                    'bulk_id' => $bulk->id,
                ]);
                return;
            }

            Log::info('🎥 Drive video selected', [
                'file_id'   => $file->id,
                'file_name' => $file->name ?? null,
            ]);

            /* ===============================
               🔒 LOCK POST
            =============================== */
            $post = YtPost::create([
                'channel_id' => $bulk->channel_id,
                'video_path' => $file->id,
                'status'     => 'processing',
            ]);

            Log::info('🔒 YT post locked', [
                'post_id'    => $post->id,
                'channel_id' => $bulk->channel_id,
            ]);

            /* ===============================
               ⬇️ DOWNLOAD VIDEO
            =============================== */
            $downloaded = $this->downloadVideoToTemp(
                "https://drive.google.com/uc?export=download&id={$file->id}"
            );

            if (!$downloaded) {
                throw new \Exception("Drive download failed");
            }

            Log::info('⬇️ Video downloaded', [
                'temp_file' => $downloaded,
            ]);

            /* ===============================
               🧠 TITLE GENERATION
            =============================== */
            $aiError = null;

            if (!empty($bulk->title)) {
                $title = $bulk->title;

                Log::info('📝 Title source: STATIC', [
                    'title' => $title,
                ]);

            } elseif (!empty($bulk->title_prompt)) {

                Log::info('🤖 AI TITLE GENERATION STARTED', [
                    'prompt' => $bulk->title_prompt,
                ]);

                $ai = $this->generateAICaption($bulk->title_prompt);
                $title   = $ai['caption'];
                $aiError = $ai['error'];

                if ($title) {
                    Log::info('✅ AI TITLE GENERATED', [
                        'title' => $title,
                    ]);
                } else {
                    Log::warning('❌ AI TITLE FAILED', [
                        'error' => $aiError,
                    ]);
                }
                $title = $title ?: 'Untitled Video';

            } else {
                $title = 'Untitled Video';
                Log::info('ℹ️ No title provided (static or AI)');
            }

            /* ===============================
               🧠 DESCRIPTION GENERATION
            =============================== */
            if (!empty($bulk->static_caption)) {
                $description = $bulk->static_caption;

                Log::info('📝 Description source: STATIC', [
                    'description' => $description,
                ]);

            } elseif (!empty($bulk->ai_caption_prompt)) {

                Log::info('🤖 AI DESCRIPTION GENERATION STARTED', [
                    'prompt' => $bulk->ai_caption_prompt,
                ]);

                $ai = $this->generateAICaption($bulk->ai_caption_prompt);
                $description = $ai['caption'];
                $aiError     = $aiError ?? $ai['error'];

                if ($description) {
                    Log::info('✅ AI DESCRIPTION GENERATED', [
                        'description' => $description,
                    ]);
                } else {
                    Log::warning('❌ AI DESCRIPTION FAILED', [
                        'error' => $aiError,
                    ]);
                }

            } else {
                $description = null;
                Log::info('ℹ️ No description provided (static or AI)');
            }

            /* ===============================
               ⬆️ POST TO YOUTUBE
            =============================== */
            Log::info('🚀 Uploading to YouTube', [
                'post_id'     => $post->id,
                'uses_ai'     => (bool) ($bulk->title_prompt || $bulk->ai_caption_prompt),
                'ai_error'    => $aiError,
            ]);

            $this->postYouTubeVideo(
                $bulk->channel_id,
                $post,
                $downloaded,
                $title,
                $description,
                'public',
                $aiError
            );

            Log::info('🎉 YT BULK UPLOAD COMPLETED', [
                'post_id' => $post->id,
            ]);

        } catch (\Throwable $e) {

            Log::error('🔴 YT BULK FAILED', [
                'bulk_id' => $bulk->id,
                'error'   => $e->getMessage(),
            ]);

            if ($post) {
                $post->update([
                    'status'   => 'failed',
                    'response' => $e->getMessage(),
                ]);
            }

        } finally {
            /* ===============================
               🧹 CLEANUP
            =============================== */
            if ($downloaded) {
                @unlink(storage_path("app/public/temp/{$downloaded}"));
                Log::info('🗑 Temp video deleted', ['file' => $downloaded]);
            }
        }

        Log::info('🧹 YT BULK JOB DONE', ['bulk_id' => $this->bulkId]);
    }
    /* ===========================================================
     | HELPERS (copied exactly from your command)
     =========================================================== */

    private function pickNextDriveVideo($driveLink, $channelId)
    {
        preg_match('/[-\w]{25,}/', $driveLink, $m);
        $folderId = $m[0] ?? null;

        if (!$folderId) return null;

        $drive = new GoogleDriveService();
        $files = $drive->listFilesInFolder($folderId);

        foreach ($files as $file) {

            $locked = YtPost::where('video_path', $file->id)
                ->where('channel_id', $channelId)
                ->whereIn('status', ['processing', 'posted'])
                ->exists();

            if ($locked) continue;

            return $file;
        }

        return null;
    }

    private function downloadVideoToTemp($sourceUrl)
    {
        try {
            $tempDir = storage_path('app/public/temp');
            if (!is_dir($tempDir)) mkdir($tempDir, 0777, true);

            $fileName = uniqid('yt_') . '.mp4';
            $filePath = "{$tempDir}/{$fileName}";

            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0',
            ])->timeout(120)->get($sourceUrl);

            if (!$response->successful()) {
                throw new \Exception("Download failed");
            }

            file_put_contents($filePath, $response->body());

            if (!file_exists($filePath) || filesize($filePath) === 0) {
                throw new \Exception("Empty file");
            }

            if (strpos(mime_content_type($filePath), 'video') === false) {
                unlink($filePath);
                throw new \Exception("Invalid video");
            }

            return $fileName;

        } catch (\Exception $e) {
            Log::error("YT bulk download failed: {$e->getMessage()}");
            return false;
        }
    }

     private function postYouTubeVideo(
        $channelId,
        YtPost $post,
        $videoFileName,
        $title,
        $description,
        $privacyStatus = 'public',
        $aiError = null
    ) {
        $channel = YouTubeAccount::find($channelId);
        if (!$channel) {
            throw new \Exception('YouTube channel not found');
        }

        $videoPath = storage_path("app/public/temp/{$videoFileName}");
        if (!file_exists($videoPath)) {
            throw new \Exception("Video file missing");
        }

        /** 🔑 Refresh token */
        $tokenRes = Http::asForm()->post(
            'https://oauth2.googleapis.com/token',
            [
                'client_id'     => config('services.youtube.client_id'),
                'client_secret' => config('services.youtube.client_secret'),
                'refresh_token' => $channel->refresh_token,
                'grant_type'    => 'refresh_token',
            ]
        );

        if ($tokenRes->failed()) {
            throw new \Exception("Token refresh failed");
        }

        $accessToken = $tokenRes->json('access_token');

        /** 📡 Init upload */
        $init = Http::withHeaders([
            'Authorization' => "Bearer {$accessToken}",
            'Content-Type'  => 'application/json; charset=UTF-8',
            'X-Upload-Content-Length' => filesize($videoPath),
            'X-Upload-Content-Type'   => mime_content_type($videoPath),
        ])->post(
            'https://www.googleapis.com/upload/youtube/v3/videos?uploadType=resumable&part=snippet,status',
            [
                'snippet' => [
                    'title'       => $title,
                    'description' => $description,
                    'categoryId'  => '22',
                ],
                'status' => [
                    'privacyStatus' => $privacyStatus,
                ],
            ]
        );

        if ($init->failed()) {
            throw new \Exception('YouTube init failed');
        }

        $uploadUrl = $init->header('Location');

        if (!$uploadUrl || !filter_var($uploadUrl, FILTER_VALIDATE_URL)) {

            Log::error('❌ Invalid YouTube upload URL', [
                'headers' => $init->headers(),
                'body'    => $init->body(),
            ]);

            throw new \Exception('Invalid YouTube upload URL');
        }

        /** ⬆️ Upload */
       $stream = fopen($videoPath, 'r');

        try {
            $upload = Http::retry(2, 3000)
            ->withHeaders([
                'Authorization' => "Bearer {$accessToken}",
                'Content-Type'  => mime_content_type($videoPath),
            ])->withBody(
                $stream,
                mime_content_type($videoPath)
            )->send('PUT', $uploadUrl);
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        if (!$upload->successful()) {
            throw new \Exception('YouTube upload failed');
        }

        $videoId = $upload->json('id') ?? 'unknown';

        $post->update([
            'status'    => 'posted',
            'response'  => "Uploaded successfully (ID: {$videoId})",
            'posted_at' => now(),
        ]);

        return true;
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
