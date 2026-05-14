<?php

namespace App\Services;

use App\Models\Draft;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TelegramService
{
    protected $token;
    protected $chatId;
    protected $baseUrl;

    public function __construct()
    {
        $this->token   = env('TELEGRAM_BOT_TOKEN');
        $this->chatId  = env('TELEGRAM_CHAT_ID');
        $this->baseUrl = "https://api.telegram.org/bot{$this->token}";
    }

    public function sendContentPackage(Draft $draft): bool
    {
        if (empty($this->token)) {
            Log::warning("TelegramService: TELEGRAM_BOT_TOKEN no configurado. Draft {$draft->id} listo en dashboard.");
            return false;
        }

        $audience = ucfirst($draft->topic?->audience_level ?? 'Laico');
        $format   = $draft->format === 'story' ? 'Historia (1080×1920)' : 'Feed (1080×1080)';

        $caption  = "✅ <b>Contenido listo para publicar</b>\n\n";
        $caption .= "📋 <b>Caption:</b>\n{$draft->caption}\n\n";
        $caption .= "{$draft->hashtags}\n\n";
        $caption .= "─────────────────\n";
        $caption .= "📐 <b>Formato:</b> {$format}\n";
        $caption .= "👥 <b>Audiencia:</b> {$audience}";

        $asset = $draft->assets()->first();

        if ($asset) {
            return $this->sendPhoto($asset->file_path, $caption);
        }

        return $this->sendMessage($caption);
    }

    public function sendMessage(string $message): bool
    {
        if (empty($this->token)) return false;

        try {
            $response = Http::post("{$this->baseUrl}/sendMessage", [
                'chat_id'    => $this->chatId,
                'text'       => $message,
                'parse_mode' => 'HTML',
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error("Telegram sendMessage Error: {$e->getMessage()}");
            return false;
        }
    }

    public function sendPhoto(string $photoPath, string $caption): bool
    {
        if (empty($this->token)) return false;

        try {
            if (filter_var($photoPath, FILTER_VALIDATE_URL)) {
                $response = Http::post("{$this->baseUrl}/sendPhoto", [
                    'chat_id'    => $this->chatId,
                    'photo'      => $photoPath,
                    'caption'    => $caption,
                    'parse_mode' => 'HTML',
                ]);
            } else {
                $filePath = Storage::disk('public')->path($photoPath);
                if (!file_exists($filePath)) {
                    Log::warning("TelegramService: archivo no encontrado en {$filePath}");
                    return $this->sendMessage($caption);
                }

                $response = Http::attach(
                    'photo', file_get_contents($filePath), basename($filePath)
                )->post("{$this->baseUrl}/sendPhoto", [
                    'chat_id'    => $this->chatId,
                    'caption'    => $caption,
                    'parse_mode' => 'HTML',
                ]);
            }

            return $response->successful();
        } catch (\Exception $e) {
            Log::error("Telegram sendPhoto Error: {$e->getMessage()}");
            return false;
        }
    }
}
