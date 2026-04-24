<?php

use App\Models\Setting;

if (!function_exists('settings')) {
    function settings(): ?Setting
    {
        static $settings = null;

        if ($settings === null) {
            $settings = Setting::first();
        }

        return $settings;
    }
}
