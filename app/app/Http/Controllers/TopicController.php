<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateContentJob;
use App\Models\Draft;
use App\Models\Topic;
use App\Services\AssetService;
use App\Services\ContentBrainService;
use App\Services\PexelsService;
use App\Services\TelegramService;
use App\Services\TemplateRendererService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TopicController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'pending');

        $base = Draft::with(['topic', 'assets'])->orderBy('created_at', 'desc');

        $drafts = match($tab) {
            'approved'  => (clone $base)->where('status', 'approved')->get(),
            'published' => (clone $base)->where('status', 'published')->get(),
            default     => (clone $base)->whereIn('status', ['ready', 'generating', 'failed'])->get(),
        };

        $stats = [
            'pending'   => Draft::whereIn('status', ['ready', 'generating'])->count(),
            'approved'  => Draft::where('status', 'approved')->count(),
            'published' => Draft::where('status', 'published')->count(),
            'topics'    => Topic::where('status', 'pending')->count(),
        ];

        $topicsByCategory = Topic::orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('dashboard', compact('drafts', 'stats', 'tab', 'topicsByCategory'));
    }

    public function update(Request $request, Draft $draft)
    {
        $draft->update($request->validate([
            'caption'  => 'required|string',
            'hashtags' => 'nullable|string',
            'cta'      => 'nullable|string',
        ]));

        return back()->with('success', 'Borrador actualizado.');
    }

    public function approve(Draft $draft)
    {
        $draft->update(['status' => 'approved']);
        return back()->with('success', 'Post aprobado.');
    }

    public function markAsPublished(Draft $draft)
    {
        $draft->update(['status' => 'published']);
        return back()->with('success', 'Post marcado como publicado.');
    }

    public function deleteDraft(Draft $draft)
    {
        $draft->delete();
        return back()->with('success', 'Borrador eliminado.');
    }

    public function generate(Request $request)
    {
        $audience = $request->input('audience') ?: null;
        $format   = $request->input('format', 'story');

        dispatch_sync(new GenerateContentJob($format, $audience));

        return back()->with('success', 'Contenido generado. Revisá la bandeja de pendientes.');
    }

    public function storeTopic(Request $request)
    {
        Topic::create(array_merge(
            $request->validate([
                'title'          => 'required|string|max:255',
                'audience_level' => 'required|in:Laico,Gamer',
                'category'       => 'required|string|max:100',
            ]),
            ['status' => 'pending', 'objective' => 'Informar']
        ));

        return back()->with('success', 'Tema agregado al backlog.');
    }

    public function deleteTopic(Topic $topic)
    {
        $topic->delete();
        return back()->with('success', 'Tema eliminado.');
    }

    public function generateFromTopic(
        Topic $topic,
        ContentBrainService $brain,
        PexelsService $pexels,
        TemplateRendererService $renderer,
        AssetService $assets,
        TelegramService $telegram
    ) {
        $audience = strtolower($topic->audience_level ?? 'laico');

        $draft = Draft::create([
            'topic_id' => $topic->id,
            'format'   => 'story',
            'status'   => 'generating',
            'caption'  => '',
            'hashtags' => '',
        ]);

        try {
            $copy      = $brain->generateCopy($topic->title, $audience, 'story');
            $bgPath    = $pexels->fetchBackground($copy['pexels_keywords'] ?? $topic->title, $audience, 'story');
            $finalPath = $renderer->render($copy, $bgPath, 'story');

            $draft->update([
                'status'     => 'ready',
                'brief_json' => $copy,
                'caption'    => $copy['caption'],
                'hashtags'   => $copy['hashtags'],
                'cta'        => $copy['cta'],
            ]);

            $assets->attachImageToDraft($draft, $finalPath, [
                'format'   => 'story',
                'audience' => $audience,
                'bg_path'  => $bgPath,
            ]);

            $draft->refresh();
            $telegram->sendContentPackage($draft);

            // Topic status stays unchanged — never marked as used — always available to regenerate

        } catch (\Throwable $e) {
            $draft->update(['status' => 'failed']);
            Log::error("generateFromTopic failed: {$e->getMessage()}", ['topic_id' => $topic->id]);
            return back()->with('error', "Error generando contenido para \"{$topic->title}\".");
        }

        return back()->with('success', "Contenido generado para \"{$topic->title}\". Revisá la bandeja de pendientes.");
    }

    public function sendToTelegram(Draft $draft, TelegramService $telegram)
    {
        $telegram->sendContentPackage($draft);
        return back()->with('success', 'Enviado a Telegram.');
    }
}
