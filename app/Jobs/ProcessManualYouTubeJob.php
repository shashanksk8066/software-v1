<?php

namespace App\Jobs;

use App\Models\ManualYt;
use App\Models\YtPost;
use App\Models\YouTubeAccount;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProcessManualYouTubeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $manualId;

    public int $timeout = 900; // ⏱ allow long uploads
    public int $tries   = 1;

    public function __construct(int $manualId)
    {
        $this->manualId = $manualId;
    }

    public function handle(): void
    {
        Log::info('🟢 YT MANUAL JOB STARTED', ['manual_id' => $this->manualId]);

        $manual = ManualYt::find($this->manualId);
        if (!$manual) {
            Log::warning('❌ ManualYt not found', ['manual_id' => $this->manualId]);
            return;
        }

        $post         = null;
        $tempFile     = null;
        $originalFile = null;

        try {
            /* ===============================
               🔒 LOCK POST
            =============================== */
            $post = YtPost::create([
                'channel_id' => $manual->channel_id,
                'video_path' => $manual->video_path ?? $manual->video_url ?? '',
                'caption'    => $manual->title ?? '',
                'status'     => 'processing',
            ]);

            /* ===============================
               🎥 RESOLVE INPUT VIDEO
            =============================== */
            if ($manual->video_path) {
                // Manual upload → public/yt/...
                $originalFile = storage_path("app/public/{$manual->video_path}");

                if (!file_exists($originalFile)) {
                    throw new \Exception('Uploaded video not found');
                }

                $tempFile = Str::uuid() . '.mp4';
                copy(
                    $originalFile,
                    storage_path("app/public/temp/{$tempFile}")
                );

            } elseif ($manual->video_url) {
                // URL / Drive
                $tempFile = $this->downloadVideo(
                    $manual->video_url,
                    storage_path('app/public/temp')
                );

                if (!$tempFile) {
                    throw new \Exception('Video download failed');
                }

            } else {
                throw new \Exception('No video source found');
            }

            /* ===============================
               ⬆️ UPLOAD TO YOUTUBE
            =============================== */
            $this->uploadToYouTube(
                $manual->channel_id,
                $post,
                $tempFile,
                $manual->title,
                $manual->description
            );

            $manual->delete();

            Log::info('✅ YT MANUAL UPLOADED', [
                'manual_id' => $manual->id,
                'post_id'   => $post->id,
            ]);

        } catch (\Throwable $e) {

            Log::error('🔴 YT MANUAL FAILED', [
                'manual_id' => $manual->id,
                'error'     => $e->getMessage(),
            ]);

            if ($post) {
                $post->update([
                    'status'   => 'failed',
                    'response' => $e->getMessage(),
                ]);
            }

        } finally {
            /* ===============================
               🧹 CLEANUP FILES
            =============================== */
            if ($tempFile) {
                @unlink(storage_path("app/public/temp/{$tempFile}"));
            }

            if ($originalFile && file_exists($originalFile)) {
                @unlink($originalFile); // remove manual upload
            }

            Log::info('🧹 YT MANUAL CLEANUP DONE', [
                'manual_id' => $this->manualId,
            ]);
        }
    }

    /* ===========================================================
       📥 DOWNLOAD (URL / DRIVE)
    =========================================================== */
    private function downloadVideo(string $videoUrl, string $saveDir): ?string
    {
        try {
            if (!is_dir($saveDir)) {
                mkdir($saveDir, 0777, true);
            }

            $fileName = Str::uuid() . '.mp4';
            $savePath = "{$saveDir}/{$fileName}";

            if (preg_match('/drive\.google\.com/', $videoUrl)) {
                preg_match('/[-\w]{25,}/', $videoUrl, $m);
                if (!$m) {
                    throw new \Exception('Invalid Drive URL');
                }
                $videoUrl = "https://drive.google.com/uc?export=download&id={$m[0]}";
            }

            $res = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0',
            ])->timeout(120)->get($videoUrl);

            if (!$res->successful()) {
                throw new \Exception("Download failed ({$res->status()})");
            }

            file_put_contents($savePath, $res->body());

            if (strpos(mime_content_type($savePath), 'video') === false) {
                unlink($savePath);
                throw new \Exception('Invalid video file');
            }

            return $fileName;

        } catch (\Exception $e) {
            Log::error('YT download failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /* ===========================================================
       ⬆️ YOUTUBE RESUMABLE UPLOAD (STREAM SAFE)
    =========================================================== */
    private function uploadToYouTube(
        int $channelId,
        YtPost $post,
        string $videoFile,
        ?string $title,
        ?string $description
    ): void {
        $channel = YouTubeAccount::find($channelId);
        if (!$channel) {
            throw new \Exception('YouTube channel not found');
        }

        $videoPath = storage_path("app/public/temp/{$videoFile}");
        if (!file_exists($videoPath)) {
            throw new \Exception('Video file missing');
        }

        /* 🔑 TOKEN */
        $token = Http::asForm()->post(
            'https://oauth2.googleapis.com/token',
            [
                'client_id'     => config('services.youtube.client_id'),
                'client_secret' => config('services.youtube.client_secret'),
                'refresh_token' => $channel->refresh_token,
                'grant_type'    => 'refresh_token',
            ]
        );

        if ($token->failed()) {
            throw new \Exception('Token refresh failed');
        }

        $accessToken = $token->json('access_token');

        /* 📡 INIT */
        $init = Http::withHeaders([
            'Authorization' => "Bearer {$accessToken}",
            'Content-Type'  => 'application/json; charset=UTF-8',
            'X-Upload-Content-Length' => filesize($videoPath),
            'X-Upload-Content-Type'   => mime_content_type($videoPath),
        ])->post(
            'https://www.googleapis.com/upload/youtube/v3/videos?uploadType=resumable&part=snippet,status',
            [
                'snippet' => [
                    'title'       => $title ?? 'Untitled',
                    'description' => $description ?? '',
                    'categoryId'  => '22',
                ],
                'status' => [
                    'privacyStatus' => 'public',
                ],
            ]
        );

        if ($init->failed()) {
            throw new \Exception('YouTube init failed');
        }

        $uploadUrl = $init->header('Location');

        /* ⬆️ STREAM UPLOAD (NO TIMEOUT) */
        $stream = fopen($videoPath, 'rb');

        try {
            $upload = Http::withHeaders([
                    'Authorization' => "Bearer {$accessToken}",
                    'Content-Type'  => mime_content_type($videoPath),
                ])
                ->timeout(0) // 🚨 critical
                ->withOptions(['read_timeout' => 0])
                ->withBody($stream, mime_content_type($videoPath))
                ->send('PUT', $uploadUrl);

            if (!$upload->successful()) {
                throw new \Exception('YouTube upload failed');
            }

            $videoId = $upload->json('id') ?? 'unknown';

            $post->update([
                'status'    => 'posted',
                'response'  => "Uploaded successfully (ID: {$videoId})",
                'posted_at' => now(),
            ]);

        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }
    }
}