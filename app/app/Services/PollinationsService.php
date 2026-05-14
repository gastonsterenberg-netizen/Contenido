<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PollinationsService
{
    private const DIMENSIONS = [
        'story' => ['width' => 1080, 'height' => 1920],
        'feed'  => ['width' => 1080, 'height' => 1080],
    ];

    private const FALLBACKS = [
        'story' => 'images/fallback-bg-story.jpg',
        'feed'  => 'images/fallback-bg-feed.jpg',
    ];

    public function generate(string $prompt, string $format = 'feed'): string
    {
        $dims = self::DIMENSIONS[$format] ?? self::DIMENSIONS['feed'];

        try {
            $url = sprintf(
                'https://image.pollinations.ai/prompt/%s?width=%d&height=%d&nologo=true&enhance=true',
                rawurlencode($prompt),
                $dims['width'],
                $dims['height']
            );

            $response = Http::timeout(30)->get($url);

            if (!$response->successful()) {
                throw new \RuntimeException("Pollinations returned HTTP {$response->status()}");
            }

            $filename = 'assets/bg_' . uniqid() . '.jpg';
            Storage::disk('public')->put($filename, $response->body());

            return $filename;

        } catch (\Exception $e) {
            Log::warning("PollinationsService fallback: {$e->getMessage()}");
            return self::FALLBACKS[$format] ?? self::FALLBACKS['feed'];
        }
    }
}
