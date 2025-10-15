<?php

namespace App\Services;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class translater
{
  public function __construct()
    {
        $this->apiKey = 'AIzaSyA-7UQUg6MO8sNQnjB2qhAGULLi3v-uDP0';  // Your API key here
    }

    public function translate($text, $targetLanguage = 'pa')
    {
        $response = Http::post('https://translation.googleapis.com/language/translate/v2', [
            'q' => $text,
            'target' => $targetLanguage,
            'key' => $this->apiKey,
        ]);
            Log::info("Translation API response status: " . $response->status());  // Status code (200, 400, etc.)

Log::info("Translation API request sent for text: " . $text);
        if ($response->successful()) {
            Log::info("Translation API response: " . $response->body());
            return $response->json()['data']['translations'][0]['translatedText'];
        }

        return null;  // Handle translation failure
    }
}
