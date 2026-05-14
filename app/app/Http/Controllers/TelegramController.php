<?php

namespace App\Http\Controllers;

use App\Models\Draft;
use App\Services\TelegramService;
use Illuminate\Http\Request;

class TelegramController extends Controller
{
    protected $telegram;

    public function __construct(TelegramService $telegram)
    {
        $this->telegram = $telegram;
    }

    /**
     * Handle incoming Telegram webhook updates.
     */
    public function handle(Request $request)
    {
        $message = $request->input('message');
        
        if (!$message || !isset($message['text'])) {
            return response()->json(['status' => 'ok']);
        }

        $text = $message['text'];

        if ($text === '/get_pending') {
            $this->sendPendingPost();
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Manual trigger to send a specific draft to Telegram.
     */
    public function sendToTelegram(Draft $draft)
    {
        $asset = $draft->assets->first();
        $caption = "<b>Post Individual</b>\n\n" . 
                   "{$draft->caption}\n\n" . 
                   "<i>Hashtags:</i>\n{$draft->hashtags}";

        if ($asset) {
            $this->telegram->sendPhoto($asset->file_path, $caption);
        } else {
            $this->telegram->sendMessage($caption);
        }

        return back()->with('success', 'Contenido enviado a Telegram correctamente.');
    }

    /**
     * Send the next pending (approved) post to Telegram.
     */
    public function sendPendingPost()
    {
        $draft = Draft::where('status', 'approved')
            ->with('assets')
            ->orderBy('scheduled_at', 'asc')
            ->first();

        if (!$draft) {
            $this->telegram->sendMessage("No hay posts aprobados pendientes de publicar.");
            return;
        }

        $asset = $draft->assets->first();
        $caption = "<b>Post Listo para Publicar</b>\n\n" . 
                   "{$draft->caption}\n\n" . 
                   "<i>Hashtags:</i>\n{$draft->hashtags}";

        if ($asset) {
            $this->telegram->sendPhoto($asset->file_path, $caption);
        } else {
            $this->telegram->sendMessage($caption);
        }
    }
}
