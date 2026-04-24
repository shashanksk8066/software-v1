<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ManualSchedule;
use App\Models\BulkSchedule;
use App\Jobs\ProcessManualReelJob;
use App\Jobs\ProcessBulkReelJob;
use Carbon\Carbon;

class PostScheduledReels extends Command
{
    protected $signature = 'reels:post';
    protected $description = 'Dispatch scheduled reels jobs';

    public function handle() 
    {
        $now = Carbon::now();
        $timeNow = $now->format('H:i');
        $dayToday = strtolower($now->format('l'));

        $this->info("⏰ Checking schedules at: {$dayToday} {$timeNow}");

        // MANUAL
        $manualSchedules = ManualSchedule::whereBetween('schedule_datetime', [
            now()->startOfMinute(),
            now()->endOfMinute()
        ])->get();

        $this->info("📌 Found {$manualSchedules->count()} manual schedules");

        foreach ($manualSchedules as $manual) {
            ProcessManualReelJob::dispatch($manual->id)
                ->onQueue('instagram');
        }

        // BULK
        $bulkSchedules = BulkSchedule::whereJsonContains('days', $dayToday)->get();
        $this->info("📌 Found {$bulkSchedules->count()} bulk schedules for today");

        foreach ($bulkSchedules as $bulk) {
            if (in_array($timeNow, (array)$bulk->post_times)) {
                ProcessBulkReelJob::dispatch($bulk->id, $timeNow)
                    ->onQueue('instagram');
            }
        }

        $this->info("✅ Schedule dispatch completed.");
    }
}
