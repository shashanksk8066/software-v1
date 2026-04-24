<?php

namespace App\Jobs;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CheckInstagramReelStatusJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $postId;
    public string $containerId;
    public string $accessToken;
    public int $attempt;

    public int $tries = 1;

    public function __construct(
        int $postId,
        string $containerId,
        string $accessToken,
        int $attempt = 1
    ) {
        $this->postId       = $postId;
        $this->containerId = $containerId;
        $this->accessToken = $accessToken;
        $this->attempt     = $attempt;
    }

    public function handle(): void
    {
        Log::info('🔍 IG STATUS JOB STARTED', [
            'post_id' => $this->postId,
            'attempt' => $this->attempt,
        ]);

        $post = Post::with('instagramAccount')->find($this->postId);

        if (!$post || $post->status !== 'processing') {
            return;
        }

        $res = Http::timeout(15)->get(
            "https://graph.facebook.com/v19.0/{$this->containerId}",
            [
                'fields'       => 'status_code,status',
                'access_token' => $this->accessToken,
            ]
        );

        $data   = $res->json();
        $status = $data['status_code'] ?? 'UNKNOWN';

        Log::info('📡 IG STATUS RESPONSE', [
            'post_id' => $post->id,
            'status'  => $status,
            'raw'     => $data,
        ]);

        /* ================= FINISHED ================= */
        if ($status === 'FINISHED') {

            $publish = Http::post(
                "https://graph.facebook.com/v19.0/{$post->instagramAccount->ig_user_id}/media_publish",
                [
                    'creation_id'  => $this->containerId,
                    'access_token' => $this->accessToken,
                ]
            )->json();

            if (!empty($publish['id'])) {
                $post->update([
                    'status'    => 'posted',
                    'response'  => "Reel posted ({$publish['id']})",
                    'posted_at' => now(),
                ]);
            } else {
                $post->update([
                    'status'   => 'failed',
                    'response' => 'Publish failed',
                ]);
            }

            $this->cleanup($post);
            return;
        }

        /* ================= ERROR ================= */
        if ($status === 'ERROR') {

            $post->update([
                'status'   => 'failed',
                'response' => $data['status'] ?? 'IG processing error',
            ]);

            $this->cleanup($post);
            return;
        }

        /* ================= RETRY ================= */
        if ($this->attempt < 40) {
            self::dispatch(
                $this->postId,
                $this->containerId,
                $this->accessToken,
                $this->attempt + 1
            )
                ->onQueue('instagram')
                ->delay(now()->addSeconds(20));

            return;
        }

        /* ================= TIMEOUT ================= */
        $post->update([
            'status'   => 'failed',
            'response' => 'Instagram processing timeout',
        ]);

        $this->cleanup($post);
    }

/* ================= CLEANUP ================= */
private function cleanup(Post $post): void
{
    foreach (['video_path', 'processed_path'] as $field) {

        if (empty($post->$field)) {
            continue;
        }

        $file = basename($post->$field); // safe even if path is stored

        $possiblePaths = [
            storage_path('app/public/temp/' . $file),
            storage_path('app/public/instagram/' . $file),
            storage_path('app/public/' . ltrim($post->$field, '/')), // fallback
        ];

        foreach ($possiblePaths as $path) {
            if (file_exists($path)) {
                @unlink($path);

                Log::info('🗑 File deleted', [
                    'post_id' => $post->id,
                    'path'    => $path,
                ]);

                break; // stop once deleted
            }
        }
    }
}
}