<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Jobs\CleanTempUploads;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('reels:post')->everyMinute()->runInBackground();
        $schedule->command('instagram:refresh-tokens')->weekly();
        $schedule->command('facebook:post')->everyMinute()->runInBackground();
        $schedule->command('youtube:post')->everyMinute()->runInBackground();
        $schedule->job(new CleanTempUploads)->everyFifteenMinutes()->onQueue('default');
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
