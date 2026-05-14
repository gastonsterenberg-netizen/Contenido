<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NanoBananaService
{
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.nano_banana.key');
        $this->baseUrl = config('services.nano_banana.url', 'https://api.google.com/nano-banana/v1');
    }

    /**
     * Generate an image with specific format and text awareness.
     * 
     * @param string $prompt
     * @param string $format (story, post, reel)
     * @param string|null $overlayText
     * @return array|null
     */
    public function generate(string $prompt, string $format = 'post', string $overlayText = null)
    {
        $dimensions = $this->getDimensions($format);

        try {
            // Simulación si no hay API Key real o si es la key por defecto
            if (empty($this->apiKey) || $this->apiKey === 'your_key_here') {
                return [
                    'job_id' => 'nb_' . bin2hex(random_bytes(8)),
                    'status' => 'completed',
                    'url' => 'https://via.placeholder.com/' . str_replace(':', 'x', $dimensions) . '.png?text=' . urlencode($overlayText ?? 'Apple Style')
                ];
            }

            // Mapeo de dimensiones para Imagen 3
            $aspectRatio = $format === 'post' ? '1:1' : '9:16';
            
            // Usamos la API de Gemini Imagen 4.0
            $geminiEndpoint = "https://generativelanguage.googleapis.com/v1beta/models/imagen-4.0-generate-001:predict?key={$this->apiKey}";

            $response = Http::post($geminiEndpoint, [
                'instances' => [
                    ['prompt' => $prompt]
                ],
                'parameters' => [
                    'sampleCount' => 1,
                    'aspectRatio' => $aspectRatio
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['predictions'][0]['bytesBase64Encoded'])) {
                    $base64 = $data['predictions'][0]['bytesBase64Encoded'];
                    
                    // Guardar la imagen localmente
                    $filename = 'assets/img_' . time() . '.png';
                    \Illuminate\Support\Facades\Storage::disk('public')->put($filename, base64_decode($base64));
                    
                    return ['url' => $filename]; // Retornamos la ruta local
                }
            }

            Log::error("Gemini Imagen Error: " . $response->body());
            
            // Usando placehold.co que es más estable
            return ['url' => 'https://placehold.co/' . str_replace(':', 'x', $dimensions) . '/000000/FFFFFF/png?text=Imagen+Generada'];

        } catch (\Exception $e) {
            Log::error("Imagen Adapter Error: " . $e->getMessage());
            return ['url' => 'https://placehold.co/1080x1080/000000/FFFFFF/png?text=Error+Local'];
        }
    }

    protected function getDimensions(string $format): string
    {
        return match ($format) {
            'story', 'reel' => '1080:1920',
            default => '1080:1080',
        };
    }
}
