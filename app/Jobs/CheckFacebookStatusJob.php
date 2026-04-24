<?php

namespace App\Jobs;

use App\Models\FbPost;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CheckFacebookStatusJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $postId;
    public string $videoId;
    public string $accessToken;
    public string $type;     // reel | video
    public int $attempt;

    public $timeout = 30;    // hard safety
    public $tries   = 1;     // retries handled manually

    public function __construct(
        int $postId,
        string $videoId,
        string $accessToken,
        string $type = 'video',
        int $attempt = 1
    ) {
        $this->postId      = $postId;
        $this->videoId     = $videoId;
        $this->accessToken = $accessToken;
        $this->type        = $type;
        $this->attempt     = $attempt;
    }

    public function handle()
    {
        $post = FbPost::find($this->postId);

        if (!$post) {
            Log::warning('❌ FB STATUS: Post not found', [
                'post_id' => $this->postId
            ]);
            return;
        }

        if ($post->status !== 'processing') {
            Log::info('ℹ️ FB STATUS: Already handled', [
                'post_id' => $post->id,
                'status'  => $post->status
            ]);
            return;
        }

        Log::info('⏳ FB STATUS CHECK', [
            'post_id' => $post->id,
            'video_id'=> $this->videoId,
            'attempt' => $this->attempt,
        ]);

        try {
            $response = Http::timeout(15)->get(
                "https://graph.facebook.com/v23.0/{$this->videoId}",
                [
                    'fields'        => 'status',
                    'access_token' => $this->accessToken,
                ]
            );

            if ($response->failed()) {
                throw new \Exception('Facebook status API failed');
            }

            $data  = $response->json();
            $state = $data['status']['video_status'] ?? null;

            Log::info('📨 FB STATUS RESPONSE', [
                'post_id' => $post->id,
                'state'   => $state,
            ]);

            /* ✅ SUCCESS */
            if ($state === 'ready') {
                $post->update([
                    'status'    => 'posted',
                    'response'  => "Published successfully (FB ID: {$this->videoId})",
                    'posted_at' => now(),
                ]);

                Log::info('✅ FB POST PUBLISHED', [
                    'post_id' => $post->id,
                ]);
                return;
            }

            /* ❌ HARD FAILURE */
            if ($state === 'error') {
                $post->update([
                    'status'   => 'failed',
                    'response' => 'Facebook processing error',
                ]);

                Log::warning('❌ FB PROCESSING ERROR', [
                    'post_id' => $post->id,
                ]);
                return;
            }

            /* 🔁 RETRY */
            if ($this->attempt < 12) {
                self::dispatch(
                    $this->postId,
                    $this->videoId,
                    $this->accessToken,
                    $this->type,
                    $this->attempt + 1
                )
                ->onQueue('facebook')
                ->delay(now()->addSeconds(15));

                Log::info('🔁 FB STATUS RETRY SCHEDULED', [
                    'post_id' => $post->id,
                    'next_attempt' => $this->attempt + 1,
                ]);
                return;
            }

            /* ⏰ TIMEOUT */
            $post->update([
                'status'   => 'failed',
                'response' => 'Facebook publish timeout',
            ]);

            Log::warning('⏰ FB PUBLISH TIMEOUT', [
                'post_id' => $post->id,
            ]);

        } catch (\Throwable $e) {

            Log::error('🔥 FB STATUS JOB EXCEPTION', [
                'post_id' => $post->id,
                'error'   => $e->getMessage(),
            ]);

            if ($this->attempt < 12) {
                self::dispatch(
                    $this->postId,
                    $this->videoId,
                    $this->accessToken,
                    $this->type,
                    $this->attempt + 1
                )
                ->onQueue('facebook')
                ->delay(now()->addSeconds(20));
            }
        }
    }
}