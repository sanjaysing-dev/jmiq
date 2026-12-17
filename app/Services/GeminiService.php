<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    protected string $apiKey;
    protected string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent';

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
    }


    public function generateQuestions(string $topic, int $count = 5, string $difficulty = 'medium', string $type = 'mcq'): array
    {
        $prompt = "Generate {$count} {$difficulty}-level {$type} questions about '{$topic}'. 
        Each question must be returned in valid JSON format like:
        [
          {
            \"question\": \"...\",
            \"option_a\": \"...\",
            \"option_b\": \"...\",
            \"option_c\": \"...\",
            \"option_d\": \"...\",
            \"correct_answer\": \"A\"
          }
        ]";

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}?key={$this->apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            // 🧾 Debug details for transparency
            if ($response->failed()) {
                return [
                    'error' => true,
                    'message' => 'Gemini API request failed.',
                    'details' => $response->body(), // ✅ include error body
                ];
            }

            $result = $response->json();
            $rawText = $result['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if (!$rawText) {
                return [
                    'error' => true,
                    'message' => 'No content returned from Gemini.',
                    'details' => $result,
                ];
            }

            // 🧹 Clean up Gemini's markdown-wrapped JSON
            $jsonText = preg_replace('/```json|```/', '', $rawText);
            $questions = json_decode(trim($jsonText), true);

            if (!is_array($questions)) {
                return [
                    'error' => true,
                    'message' => 'Failed to parse valid JSON from Gemini output.',
                    'raw' => $rawText,
                ];
            }

            return [
                'error' => false,
                'questions' => $questions,
            ];

        } catch (\Exception $e) {
            return [
                'error' => true,
                'message' => 'Gemini API connection failed.',
                'details' => $e->getMessage(),
            ];
        }
    }
}
