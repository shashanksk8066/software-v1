<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;

class GoogleAIHelper
{
    public static function generateCaption($prompt)
    {
        $apiKey = config('services.google_ai.api_key');

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'x-goog-api-key' => $apiKey,
        ])->post('https://generativelanguage.googleapis.com/v1beta3/models/text-bison-001:generateText', [
            'prompt' => ['text' => $prompt],
            'temperature' => 0.7,
            'candidateCount' => 1,
        ]);

        return $response->json()['candidates'][0]['output'] ?? '';
    }
}