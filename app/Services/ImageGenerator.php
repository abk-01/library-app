<?php

namespace App\Services;

use App\Models\Book;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Storage;

class ImageGenerator
{
    protected Client $http;

    public function __construct()
    {
        $this->http = new Client(['timeout' => 30]);
    }

    /**
     * Generate an AI image for a book using OpenAI Images API and save to storage.
     * Requires OPENAI_API_KEY in the environment.
     * Returns the storage path on success or null on failure.
     */
    public function generateForBook(Book $book): ?string
    {
        $apiKey = env('OPENAI_API_KEY');
        if (empty($apiKey)) {
            return null;
        }

        $category = $book->category?->name ?? 'general';
        $title = $book->title ?? 'Untitled';

        $prompt = sprintf("A beautiful, professional book cover for a %s book titled '%s'. Aesthetic, modern, clean composition, subtle textures, centered title text.", $category, $title);

        try {
            $response = $this->http->post('https://api.openai.com/v1/images/generations', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'prompt' => $prompt,
                    'n' => 1,
                    'size' => '512x512',
                    'response_format' => 'b64_json',
                ],
            ]);

            $body = json_decode((string)$response->getBody(), true);
            $b64 = $body['data'][0]['b64_json'] ?? null;
            if (! $b64) {
                return null;
            }

            $img = base64_decode($b64);
            $path = 'covers/book_' . $book->id . '.png';
            Storage::disk('public')->put($path, $img);

            return $path;
        } catch (\Throwable $e) {
            // don't throw; caller will fallback to SVG
            logger()->warning('AI image generation failed: ' . $e->getMessage());
            return null;
        }
    }
}
