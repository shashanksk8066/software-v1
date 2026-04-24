<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Socialite\Events\SocialiteWasCalled;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
     public function boot(): void
    {
        // ✅ Register Facebook driver
        $this->app['events']->listen(SocialiteWasCalled::class, function ($event) {
            $event->extendSocialite(
                'facebook',
                \SocialiteProviders\Facebook\FacebookExtendSocialite::class
            );
        });

        // ✅ Load API credentials safely
        try {
            if (Schema::hasTable('settings')) {

                $settings = Setting::first();

                if ($settings) {
                    config([
                        'services.facebook.client_id'     => $settings->facebook_client_id,
                        'services.facebook.client_secret' => $settings->facebook_client_secret,
                        'services.gemini.key'             => $settings->google_gemini_api_key,
                        'services.youtube.client_id'      => $settings->google_client_id,
                        'services.youtube.client_secret'  => $settings->google_client_secret,
                    ]);
                }
            }
        } catch (\Throwable $e) {
            \Log::warning('⚠️ Settings not loaded: '.$e->getMessage());
        }
    }
}
