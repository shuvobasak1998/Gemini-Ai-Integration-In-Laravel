<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;

class GeminiService
{
    protected string $apiKey;
    protected string $endpoint;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key');

        $this->endpoint =
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent';
    }

    public function generate(string $prompt): string
    {
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])
                ->withOptions([
                    'verify' => false, // ✅ TEMP FIX FOR LOCAL
                ])
                ->timeout(30)
                ->post($this->endpoint . '?key=' . $this->apiKey, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt],
                            ],
                        ],
                    ],
                ]);

            // ✅ Ensure we got a Laravel Response
            if (!method_exists($response, 'json')) {
                throw new \Exception('Invalid HTTP response type');
            }

            return $response->json('candidates.0.content.parts.0.text')
                ?? 'No response from Gemini.';
        } catch (RequestException $e) {
            return 'Gemini Request Error: ' . $e->getMessage();
        } catch (\Throwable $e) {
            return 'Unexpected Error: ' . $e->getMessage();
        }
    }
}



//  public function generate(string $prompt): string
//     {
//         $response = Http::post($this->endpoint . "?key=" . $this->apiKey, [
//             'contents' => [
//                 [
//                     'parts' => [
//                         ['text' => $prompt]
//                     ]
//                 ]
//             ]
//         ]);

//         return $response->json()['candidates'][0]['content']['parts'][0]['text']
//             ?? 'No response from Gemini.';
//     }
