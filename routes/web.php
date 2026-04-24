<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FacebookController;
use App\Services\GoogleDriveService;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\FacebookScheduleController;
use App\Http\Controllers\YouTubeController;
use App\Http\Controllers\YouTubeScheduleController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\PostOverviewController;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\BulkFb;
use App\Models\ManualFb;
use App\Models\BulkYt;
use App\Models\ManualYt;
use App\Models\BulkSchedule;
use App\Models\ManualSchedule;
use App\Models\InstagramAccount;
use App\Models\FbPost;
use App\Models\YtPost;
use App\Models\Post;
use App\Models\YouTubeAccount;
use App\Models\FacebookPage;

Route::get('/start', function () {
    return redirect()->away('https://schedulrpro.com/docs/intro');
});

Route::post('/upload-video', [ScheduleController::class, 'uploadVideo'])->name('upload.video');
Route::post('/upload-video/facebook', [FacebookScheduleController::class, 'uploadVideo']);
Route::post('/upload-video/youtube', [YouTubeScheduleController::class, 'uploadVideo'])
        ->name('youtube.upload.video');

use App\Http\Controllers\InstagramController;

Route::get('/instagram/login', [InstagramController::class, 'redirectToInstagram']);
Route::get('/instagram/callback', [InstagramController::class, 'handleCallback']);


// Post overview routes
Route::get('/instagram-posts', [PostOverviewController::class, 'instagramPosts'])->name('posts.instagram.posts');
Route::get('/facebook-posts', [PostOverviewController::class, 'facebookPosts'])->name('posts.facebook.posts');
Route::get('/youtube-posts', [PostOverviewController::class, 'youtubePosts'])->name('posts.youtube.posts');





Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');
    Route::get('/settings', fn() => view('settings'));
    Route::get('/instagram-accounts', fn() => view('instagram'));
    Route::get('/schedules', fn() => view('schedules'));
    Route::get('/auth/facebook', [FacebookController::class, 'redirect'])->name('facebook.login');
    Route::get('/auth/facebook/callback', [FacebookController::class, 'callback'])->name('facebook.callback');
    Route::get('/instagram', [\App\Http\Controllers\InstagramController::class, 'index'])->middleware('auth');
    Route::get('/test-drive', function () {
    $drive = new GoogleDriveService();

    // 🔹 Replace this with your actual shared folder ID
    $folderId = '1_Nwk1p8SafK2n4osAnAE1dmV6q2emr_t';

    $files = $drive->listFilesInFolder($folderId);

    dd($files); // this will dump the files list in browser
});

    Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::post('/schedules/{account}', [ScheduleController::class, 'store'])->name('schedules.store');
    Route::delete('/instagram-accounts/{id}', [FacebookController::class, 'delete'])->name('instagram.delete');
    Route::get('/instagram-accounts', [FacebookController::class, 'showAccounts'])->name('instagram.accounts');
    Route::post('/bulk-schedule/{accountId}', [ScheduleController::class, 'storeBulk'])->name('bulk.schedule.store');
    Route::post('/manual-schedule/{accountId}', [ScheduleController::class, 'storeManual'])->name('manual.schedule.store');
    Route::delete('/schedule/bulk/{id}', [ScheduleController::class, 'deleteBulk'])->name('schedules.bulk.delete');
    Route::delete('/schedule/manual/{id}', [ScheduleController::class, 'deleteManual'])->name('schedules.manual.delete');


Route::get('/facebook-accounts', [FacebookController::class, 'showFacebookPages'])->name('facebook.fbpages');
Route::get('/facebook-schedules', [FacebookScheduleController::class, 'index'])->name('facebook.schedules');
Route::post('/facebook-schedules/bulk', [FacebookScheduleController::class, 'storeBulk'])->name('facebook.bulk.store');
Route::post('/facebook-schedules/manual', [FacebookScheduleController::class, 'storeManual'])->name('facebook.manual.store');
Route::delete('/facebook-pages/{id}', [FacebookController::class, 'deleteFacebookPage'])->name('facebook.delete');
Route::delete('/facebook-schedules/bulk/{id}', [FacebookScheduleController::class, 'deleteBulk'])->name('facebook.bulk.delete');
Route::delete('/facebook-schedules/manual/{id}', [FacebookScheduleController::class, 'deleteManual'])->name('facebook.manual.delete');

// web.php
Route::get('/youtube', [YouTubeController::class, 'index'])->name('youtube.index');
Route::get('/youtube/add', [YouTubeController::class, 'redirectToGoogle'])->name('youtube.add');
Route::get('/youtube/callback', [YouTubeController::class, 'handleGoogleCallback'])->name('youtube.callback');
Route::delete('/youtube/{id}', [YouTubeController::class, 'destroy'])
    ->name('youtube.delete');

Route::get('/youtube_schedules', [YouTubeScheduleController::class, 'createBulk'])->name('youtube.bulk.create');
Route::post('/youtube/bulk/store', [YouTubeScheduleController::class, 'storeBulk'])->name('youtube.bulk.store');

Route::get('/youtube_schedules', [YouTubeScheduleController::class, 'createManual'])->name('youtube.manual.create');
Route::post('/youtube/manual/store', [YouTubeScheduleController::class, 'storeManual'])->name('youtube.manual.store');

Route::delete('/youtube/bulk/{id}', [YouTubeScheduleController::class, 'deleteBulk'])
    ->name('youtube.schedules.bulk.delete');
Route::delete('/youtube/manual/{id}', [YouTubeScheduleController::class, 'deleteManual'])
    ->name('youtube.schedules.manual.delete');


// Settings routes


Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
Route::post('/settings/upload-service-account', [SettingsController::class, 'uploadServiceAccount'])
    ->name('settings.uploadServiceAccount');



// Dashboard route

Route::get('/dashboard', function () {
    // Connected pages counts
    $instagramCount = InstagramAccount::count();
    $facebookCount  = FacebookPage::count();
    $youtubeCount   = YouTubeAccount::count();
    $totalConnected = $instagramCount + $facebookCount + $youtubeCount;

    // Total schedules
    $bulkCount = \App\Models\BulkSchedule::count()
                + \App\Models\BulkFb::count()
                + \App\Models\BulkYt::count();
    $manualCount = \App\Models\ManualSchedule::count()
                + \App\Models\ManualFb::count()
                + \App\Models\ManualYt::count();
    $totalSchedules = $bulkCount + $manualCount;

    // Posted
    $totalInstagram = \App\Models\Post::where('status', 'posted')->count();
    $totalFacebook  = \App\Models\FbPost::where('status', 'posted')->count();
    $totalYouTube   = \App\Models\YtPost::where('status', 'posted')->count();
    $totalPosted = $totalInstagram + $totalFacebook + $totalYouTube;

    // Failed uploads
    $failedInstagram = \App\Models\Post::where('status', 'failed')->count();
    $failedFacebook  = \App\Models\FbPost::where('status', 'failed')->count();
    $failedYouTube   = \App\Models\YtPost::where('status', 'failed')->count();
    $failedUploads = \App\Models\Post::where('status', 'failed')->count()
                    + \App\Models\FbPost::where('status', 'failed')->count()
                    + \App\Models\YtPost::where('status', 'failed')->count();

    // Upcoming schedules
    $upcoming = collect();

    // Manual Schedules
    $manualModels = [
        \App\Models\ManualSchedule::class    => ['fk' => 'instagram_account_id', 'table' => InstagramAccount::class, 'name' => 'page_name'],
        \App\Models\ManualFb::class          => ['fk' => 'facebook_page_id',     'table' => FacebookPage::class,   'name' => 'name'],
        \App\Models\ManualYt::class          => ['fk' => 'channel_id',           'table' => YouTubeAccount::class, 'name' => 'channel_name'],
    ];

    foreach ($manualModels as $model => $meta) {
        foreach ($model::where('schedule_datetime', '>=', now())->get() as $manual) {
            $pageName = optional($meta['table']::find($manual->{$meta['fk']}))->{$meta['name']} ?? '-';

            $upcoming->push((object)[
                'platform'       => class_basename($model),
                'page_name'      => $pageName,
                'type'           => $manual->post_type ?? '-',
                'caption'        => $manual->caption ?? '-',
                'schedule_time'  => $manual->schedule_datetime,
                'formatted_time' => Carbon::parse($manual->schedule_datetime)->format('M d, Y h:i A'),
            ]);
        }
    }

    // Bulk Schedules
    $bulkModels = [
        \App\Models\BulkSchedule::class  => ['fk' => 'instagram_account_id', 'table' => InstagramAccount::class, 'name' => 'page_name'],
        \App\Models\BulkFb::class        => ['fk' => 'facebook_page_id',     'table' => FacebookPage::class,   'name' => 'name'],
        \App\Models\BulkYt::class        => ['fk' => 'channel_id',           'table' => YouTubeAccount::class, 'name' => 'channel_name'],
    ];

    foreach ($bulkModels as $model => $meta) {
        foreach ($model::all() as $bulk) {
            $postTimes = is_string($bulk->post_times) ? json_decode($bulk->post_times, true) : $bulk->post_times;
            $days      = is_string($bulk->days) ? json_decode($bulk->days, true) : $bulk->days;

            $postTimes = $postTimes ?? [];
            $days      = $days ?? [];

            $pageName = optional($meta['table']::find($bulk->{$meta['fk']}))->{$meta['name']} ?? '-';

            foreach ($days as $day) {
                foreach ($postTimes as $time) {
                    $dateTime = Carbon::parse("next $day $time");

                    if ($dateTime->greaterThanOrEqualTo(now())) {
                        $upcoming->push((object)[
                            'platform'       => class_basename($model),
                            'page_name'      => $pageName,
                            'type'           => $bulk->post_type ?? '-',
                            'caption'        => $bulk->caption ?? '-',
                            'schedule_time'  => $dateTime->toDateTimeString(),
                            'formatted_time' => $dateTime->format('M d, Y h:i A'),
                        ]);
                    }
                }
            }
        }
    }

    // Final sort & limit
    $upcoming = $upcoming->sortBy('schedule_time')->take(10);

  $recentInstagram = Post::with('instagramAccount:id,page_name')
    ->latest('created_at')
    ->take(10)
    ->get()
    ->map(function ($p) {
        return [
            'platform'  => 'Instagram',
            'page_name' => $p->instagramAccount->page_name ?? '-',
            'caption'   => $p->caption ?? '-',
            'status'   => $p->status,
            'posted_at' => $p->created_at, // keep Carbon here
        ];
    });

$recentFacebook = FbPost::with('facebookPage')
    ->latest('created_at')
    ->take(10)
    ->get()
    ->map(function ($p) {
        return [
            'platform'  => 'Facebook',
            'page_name' => $p->facebookPage->name ?? '-',
            'caption'   => $p->caption ?? '-',
            'status'   => $p->status,
            'posted_at' => $p->created_at,
        ];
    });

$recentYouTube = YtPost::with('youTubeAccount:id,channel_name')
    ->latest('created_at')
    ->take(10)
    ->get()
    ->map(function ($p) {
        return [
            'platform'  => 'YouTube',
            'page_name' => $p->youTubeAccount->channel_name ?? '-',
            'caption'   => $p->caption ?? '-',
            'status'   => $p->status,
            'posted_at' => $p->created_at,
        ];
    });

// Merge & sort
$recent = $recentInstagram
    ->concat($recentFacebook)
    ->concat($recentYouTube)   // ✅ fixed typo
    ->sortByDesc('posted_at')
    ->take(10)
    ->map(function ($item) {
        $item['posted_at'] = $item['posted_at']->format('M d, Y h:i A'); // format here
        return $item;
    });


    return view('dashboard', [
    'instagramCount' => $instagramCount,
    'facebookCount'  => $facebookCount,
    'youtubeCount'   => $youtubeCount,
    'totalConnected' => $totalConnected,
    'bulkCount'      => $bulkCount,
    'manualCount'    => $manualCount,
    'totalSchedules' => $totalSchedules,
    'totalInstagram' => $totalInstagram,
    'totalFacebook'  => $totalFacebook,
    'totalYouTube'   => $totalYouTube,
    'totalPosted'    => $totalPosted,
    'failedInstagram' => $failedInstagram,
    'failedFacebook'  => $failedFacebook,
    'failedYouTube'   => $failedYouTube,
    'failedUploads'  => $failedUploads,
    'upcoming'       => $upcoming,
    'recent'         => $recent,
]);
})->name('dashboard');



});

require __DIR__.'/auth.php';
