<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you can define all of your scheduled tasks and
| closure-based Artisan commands for your Laravel application.
|
*/

// Example closure-based Artisan command
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ✅ Your scheduled tasks
Schedule::command('reels:post')
    ->everyMinute()
    ->appendOutputTo(storage_path('logs/scheduler.log'));

Schedule::command('instagram:refresh-tokens')
    ->weekly()
    ->appendOutputTo(storage_path('logs/refreshtoken.log'));
Schedule::command('facebook:post')
    ->everyMinute()
    ->appendOutputTo(storage_path('logs/facebook_scheduler.log'));  
Schedule::command('youtube:post')
    ->everyMinute()
    ->appendOutputTo(storage_path('logs/youtube_scheduler.log'));
Schedule::job(new \App\Jobs\CleanTempUploads)
    ->everyFifteenMinutes();