<?php

use App\Models\Setting;

// Try to get settings from DB safely
$settings = null;

try {
    if (class_exists(\App\Models\Setting::class)) {
        $settings = \App\Models\Setting::first();
    }
} catch (Throwable $e) {
    $settings = null;
}

return [

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // --- Your DB-based services ---
    'facebook' => [
        'client_id'     => $settings?->facebook_client_id ?? null,
        'client_secret' => $settings?->facebook_client_secret ?? null,
        'redirect'      => rtrim(env('APP_URL', ''), '/') . '/auth/facebook/callback',
    ],

    'gemini' => [
        'key' => $settings?->google_gemini_api_key ?? null,
    ],

    'youtube' => [
        'client_id'     => $settings?->google_client_id ?? null,
        'client_secret' => $settings?->google_client_secret ?? null,
        'redirect'      => rtrim(env('APP_URL', ''), '/') . '/youtube/callback',
    ],
    'instagram' => [
    'client_id' => env('INSTAGRAM_CLIENT_ID'),
    'client_secret' => env('INSTAGRAM_CLIENT_SECRET'),
    'redirect' => env('INSTAGRAM_REDIRECT_URI'),
],
'ai' => [
    'endpoint' => env('AI_API_ENDPOINT', 'http://127.0.0.1:8001/api/ai/generate'),
],


];
