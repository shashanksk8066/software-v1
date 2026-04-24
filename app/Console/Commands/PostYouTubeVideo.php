<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\ManualYt;
use App\Models\BulkYt;
use App\Jobs\ProcessManualYouTubeJob;
use App\Jobs\ProcessBulkYouTubeJob;
use Illuminate\Support\Facades\Log;

class PostYouTubeVideo extends Command
{
    protected $signature = 'youtube:post';
    protected $description = 'Dispatch YouTube manual & bulk posts to queue';

    public function handle()
    {
        $now       = Carbon::now();
        $timeNow   = $now->format('H:i');
        $dayToday  = strtolower($now->format('l'));

        Log::info("⏰ YT DISPATCH RUN", [
            'day'  => $dayToday,
            'time' => $timeNow,
        ]);

        /*
        |--------------------------------------------------------------------------
        | 1️⃣ MANUAL YOUTUBE
        |--------------------------------------------------------------------------
        */
        $manuals = ManualYt::whereBetween('schedule_datetime', [
            now()->startOfMinute(),
            now()->endOfMinute(),
        ])->get();

        foreach ($manuals as $manual) {
            ProcessManualYouTubeJob::dispatch($manual->id)
                ->onQueue('youtube');

            Log::info("📤 Dispatched MANUAL YouTube job", [
                'manual_id' => $manual->id,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 2️⃣ BULK YOUTUBE
        |--------------------------------------------------------------------------
        */
        $bulks = BulkYt::whereJsonContains('days', $dayToday)->get();

        foreach ($bulks as $bulk) {
            if (!in_array($timeNow, (array) $bulk->post_times)) {
                continue;
            }

            ProcessBulkYouTubeJob::dispatch($bulk->id)
                ->onQueue('youtube');

            Log::info("📤 Dispatched BULK YouTube job", [
                'bulk_id' => $bulk->id,
            ]);
        }

        Log::info("✅ YT DISPATCH COMPLETED");
    }
}
