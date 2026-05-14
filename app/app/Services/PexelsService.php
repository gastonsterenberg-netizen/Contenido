<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PexelsService
{
    private const FALLBACK_QUERIES = [
        'laico'  => ['laptop office desk', 'computer repair technician', 'professional workspace', 'tech support office'],
        'gamer'  => ['gaming setup RGB', 'gaming PC battlestation', 'gaming desk setup', 'esports gaming room', 'RGB mechanical keyboard'],
        'default'=> ['technology workspace', 'computer setup', 'digital workspace'],
    ];

    public function fetchBackground(string $keywords, string $audience, string $format = 'story'): string
    {
        $apiKey = config('services.pexels.key');

        if (empty($apiKey) || $apiKey === 'your_pexels_key_here') {
            Log::info("PexelsService: sin API key, usando fallback.");
            return $this->fallbackPath($format);
        }

        $orientation = $format === 'story' ? 'portrait' : 'landscape';
        $query       = $this->buildQuery($keywords, $audience);
        Log::info("PexelsService: audience={$audience}, keywords=[{$keywords}], query=[{$query}]");

        try {
            $response = Http::withHeaders(['Authorization' => $apiKey])
                ->timeout(10)
                ->get('https://api.pexels.com/v1/search', [
                    'query'       => $query,
                    'per_page'    => 5,
                    'orientation' => $orientation,
                ]);

            if (!$response->successful()) {
                throw new \RuntimeException("Pexels HTTP {$response->status()}");
            }

            $photos = $response->json('photos');
            if (empty($photos)) {
                // Retry with generic audience query
                return $this->fetchWithFallbackQuery($apiKey, $audience, $orientation, $format);
            }

            $photo    = $photos[array_rand($photos)];
            $photoUrl = $format === 'story'
                ? ($photo['src']['portrait'] ?? $photo['src']['large2x'])
                : ($photo['src']['landscape'] ?? $photo['src']['large2x']);

            return $this->downloadPhoto($photoUrl, $format);

        } catch (\Exception $e) {
            Log::warning("PexelsService error: {$e->getMessage()}");
            return $this->fallbackPath($format);
        }
    }

    private function fetchWithFallbackQuery(string $apiKey, string $audience, string $orientation, string $format): string
    {
        $queries  = self::FALLBACK_QUERIES[strtolower($audience)] ?? self::FALLBACK_QUERIES['default'];
        $query    = $queries[array_rand($queries)];

        $response = Http::withHeaders(['Authorization' => $apiKey])
            ->timeout(10)
            ->get('https://api.pexels.com/v1/search', [
                'query'       => $query,
                'per_page'    => 5,
                'orientation' => $orientation,
            ]);

        $photos = $response->successful() ? $response->json('photos') : [];

        if (empty($photos)) {
            return $this->fallbackPath($format);
        }

        $photo    = $photos[array_rand($photos)];
        $photoUrl = $photo['src']['large2x'] ?? $photo['src']['original'];

        return $this->downloadPhoto($photoUrl, $format);
    }

    private function downloadPhoto(string $url, string $format): string
    {
        $response = Http::timeout(15)->get($url);

        if (!$response->successful()) {
            return $this->fallbackPath($format);
        }

        $filename = 'assets/pexels_' . uniqid() . '.jpg';
        Storage::disk('public')->put($filename, $response->body());

        return $filename;
    }

    private const GAMER_TERMS = ['gaming', 'gamer', 'rgb', 'esport', 'fps', 'setup', 'battlestation'];

    private function buildQuery(string $keywords, string $audience): string
    {
        $isGamer = strtolower($audience) === 'gamer';

        // If gamer audience but keywords look office-y, override with gaming terms
        if ($isGamer) {
            $lowerKw = strtolower($keywords);
            $hasGaming = array_filter(self::GAMER_TERMS, fn($t) => str_contains($lowerKw, $t));
            if (empty($hasGaming)) {
                $gamerQueries = self::FALLBACK_QUERIES['gamer'];
                return $gamerQueries[array_rand($gamerQueries)];
            }
        }

        $words = array_filter(explode(',', $keywords), fn($w) => strlen(trim($w)) > 3);
        $query = implode(' ', array_slice(array_map('trim', $words), 0, 3));

        return $query ?: ($isGamer ? 'gaming setup RGB' : 'professional workspace laptop');
    }

    private function fallbackPath(string $format): string
    {
        return "images/fallback-bg-{$format}.jpg";
    }
}
