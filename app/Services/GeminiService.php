<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService {
    public static function parseChat($message) {
        $apiKey = env('GEMINI_API_KEY');
        $prompt = "Kamu adalah asisten keuangan. Ekstrak pesan berikut menjadi JSON murni (tanpa markdown). 
                   Format: {\"type\": \"in/out\", \"amount\": integer, \"category\": string, \"description\": string}.
                   Pesan user: '$message'";

        $response = Http::post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=$apiKey", [
            'contents' => [
                ['parts' => [['text' => $prompt]]]
            ]
        ]);

        $result = $response->json();
        $text = $result['candidates'][0]['content']['parts'][0]['text'] ?? '{}';
        return json_decode(trim($text), true);
    }
}


?>