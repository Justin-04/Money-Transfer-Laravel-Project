<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;
use Illuminate\Support\Facades\Storage;

class IdCardParserService
{
    public function parse($imagePath): array
    {
        // Convert the file to base64
        $imageData = base64_encode(Storage::get($imagePath));

        // Prepare the prompt for GPT-4o
        $prompt = <<<PROMPT
You are a strict JSON extractor.
You will be given an image of an ID card.
Extract the following fields and output ONLY valid JSON (no explanations, no text before or after):
    (gender F for female and M for male)
{
  "first_name": "...",
  "last_name": "...",
  "id_number": "...",
  "gender":"...",
  "address":"...",
  "date_of_birth": "...",
  "expiry_date": "..."
}
If a field is missing, use null.
Do not include any extra text or commentary outside the JSON.
PROMPT;


        $response = OpenAI::chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => [
                        ['type' => 'text', 'text' => $prompt],
                        [
                            'type' => 'image_url',
                            'image_url' => [
                                'url' => "data:image/jpeg;base64,{$imageData}",
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        $content = $response->choices[0]->message->content ?? '{}';

        $data = json_decode($content, true);
        if (!is_array($data)) {
            $data = ['error' => 'Failed to parse ID card data'];
        }

        return $data;
    }
}
