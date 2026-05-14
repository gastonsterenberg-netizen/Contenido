<?php

namespace App\Jobs;

use App\Models\Draft;
use App\Models\Topic;
use App\Services\AssetService;
use App\Services\ContentBrainService;
use App\Services\PexelsService;
use App\Services\TelegramService;
use App\Services\TemplateRendererService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class GenerateContentJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private string $format   = 'story',
        private ?string $audience = null,
        private ?int $topicId    = null,
    ) {}

    public function handle(
        ContentBrainService     $brain,
        PexelsService           $pexels,
        TemplateRendererService $renderer,
        AssetService            $assets,
        TelegramService         $telegram,
    ): void {
        $topic = $this->resolveTopic();

        if (!$topic) {
            Log::warning("GenerateContentJob: No hay temas pendientes en el backlog.");
            return;
        }

        $audience = $this->audience ?? strtolower($topic->audience_level ?? 'laico');

        // Mark topic used immediately so failed jobs don't re-select the same one
        $topic->update(['status' => 'used']);

        $draft = Draft::create([
            'topic_id' => $topic->id,
            'format'   => $this->format,
            'status'   => 'generating',
            'caption'  => '',
            'hashtags' => '',
        ]);

        try {
            $copy      = $brain->generateCopy($topic->title, $audience, $this->format);
            $bgPath    = $pexels->fetchBackground(
                $copy['pexels_keywords'] ?? $topic->title,
                $audience,
                $this->format
            );
            $finalPath = $renderer->render($copy, $bgPath, $this->format);

            $draft->update([
                'status'     => 'ready',
                'brief_json' => $copy,
                'caption'    => $copy['caption'],
                'hashtags'   => $copy['hashtags'],
                'cta'        => $copy['cta'],
            ]);

            $asset = $assets->attachImageToDraft($draft, $finalPath, [
                'format'   => $this->format,
                'audience' => $audience,
                'bg_path'  => $bgPath,
            ]);

            $draft->refresh();
            $telegram->sendContentPackage($draft);

        } catch (\Throwable $e) {
            $draft->update(['status' => 'failed']);
            Log::error("GenerateContentJob failed: {$e->getMessage()}", ['topic_id' => $topic->id]);
            throw $e;
        }
    }

    private function resolveAudience(): string
    {
        $last = Draft::whereIn('status', ['ready', 'published'])
            ->latest()
            ->first();

        if (!$last) return 'laico';

        $lastAudience = $last->topic?->audience_level ?? 'laico';
        return strtolower($lastAudience) === 'laico' ? 'gamer' : 'laico';
    }

    private function resolveTopic(): ?Topic
    {
        Log::info("GenerateContentJob::resolveTopic", [
            'topicId'  => $this->topicId,
            'audience' => $this->audience,
            'format'   => $this->format,
        ]);

        if ($this->topicId) {
            $topic = Topic::find($this->topicId);
            Log::info("GenerateContentJob: topic encontrado por ID", [
                'found_id'    => $topic?->id,
                'found_title' => $topic?->title,
            ]);
            return $topic;
        }

        $audience      = $this->audience ?? $this->resolveAudience();
        $audienceLabel = ucfirst($audience);

        return Topic::where('status', 'pending')
            ->where('audience_level', $audienceLabel)
            ->oldest()
            ->first()
            ?? Topic::where('status', 'pending')->oldest()->first();
    }
}
