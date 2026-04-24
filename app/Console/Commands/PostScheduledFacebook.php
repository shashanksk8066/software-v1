<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ManualFb;
use App\Models\BulkFb;
use Carbon\Carbon;
use App\Jobs\ProcessManualFacebookJob;
use App\Jobs\ProcessBulkFacebookJob;

class PostScheduledFacebook extends Command
{
    protected $signature = 'facebook:post';
    protected $description = 'Dispatch Facebook manual & bulk posts';

    public function handle()
    {
        $now = Carbon::now();
        $timeNow = $now->format('H:i');
        $dayToday = strtolower($now->format('l'));

        $this->info("⏰ Facebook dispatch: {$dayToday} {$timeNow}");

        /** ---------- MANUAL ---------- */
        $manuals = ManualFb::whereBetween('schedule_datetime', [
            now()->startOfMinute(),
            now()->endOfMinute()
        ])->get();

        foreach ($manuals as $manual) {
            ProcessManualFacebookJob::dispatch($manual->id)
                ->onQueue('facebook');
        }

        /** ---------- BULK ---------- */
        $bulks = BulkFb::whereJsonContains('days', $dayToday)->get();

        foreach ($bulks as $bulk) {
            if (!in_array($timeNow, (array) $bulk->post_times)) {
                continue;
            }

            ProcessBulkFacebookJob::dispatch($bulk->id)
                ->onQueue('facebook');
        }

        $this->info("✅ Facebook dispatch completed");
    }
}
