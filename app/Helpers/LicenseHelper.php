<?php
namespace App\Helpers;
use Illuminate\Support\Facades\Log;

class LicenseHelper
{
    public static function generateSignature($email, $license)
    {
        $secret = config('app.license_secret'); // stored in .env
        $data = $email . '|' . $license;
        $signature = hash_hmac('sha256', $data, $secret);

        // Print to Laravel log (storage/logs/laravel.log)
        Log::info("Generated license signature for {$email}: {$signature}");
        return hash_hmac('sha256', $data, $secret);
    }

    public static function verifySignature($email, $license, $signature)
    {
        $expected = self::generateSignature($email, $license);
        return hash_equals($expected, $signature);
    }
}
