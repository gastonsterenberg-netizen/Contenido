<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\Draft;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AssetService
{
    public function attachImageToDraft(Draft $draft, string $imagePath, array $metadata = []): ?Asset
    {
        try {
            // Ruta ya guardada en storage/app/public (viene de TemplateRendererService o PollinationsService)
            if (!filter_var($imagePath, FILTER_VALIDATE_URL)) {
                return Asset::create([
                    'draft_id' => $draft->id,
                    'provider' => $metadata['provider'] ?? 'pollinations',
                    'file_path' => $imagePath,
                    'metadata'  => $metadata,
                ]);
            }

            // URL externa de placeholder — solo registrar sin descargar
            if (str_contains($imagePath, 'via.placeholder.com') || str_contains($imagePath, 'placehold.co')) {
                return Asset::create([
                    'draft_id' => $draft->id,
                    'provider' => 'placeholder',
                    'file_path' => $imagePath,
                    'metadata'  => $metadata,
                ]);
            }

            // URL HTTP externa real — descargar y guardar
            $response = Http::timeout(30)->get($imagePath);
            if (!$response->successful()) {
                throw new \RuntimeException("HTTP {$response->status()} al descargar {$imagePath}");
            }

            $filename = 'assets/' . $draft->id . '_' . time() . '.jpg';
            Storage::disk('public')->put($filename, $response->body());

            return Asset::create([
                'draft_id' => $draft->id,
                'provider' => 'external',
                'file_path' => $filename,
                'metadata'  => $metadata,
            ]);

        } catch (\Exception $e) {
            Log::error("AssetService Error: {$e->getMessage()}");
            return null;
        }
    }
}
