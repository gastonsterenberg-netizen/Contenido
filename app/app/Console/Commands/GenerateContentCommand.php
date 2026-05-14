<?php

namespace App\Console\Commands;

use App\Jobs\GenerateContentJob;
use Illuminate\Console\Command;

class GenerateContentCommand extends Command
{
    protected $signature = 'content:generate
                            {--audience= : laico or gamer (auto-rotates if omitted)}
                            {--format=story : story or feed}
                            {--topic= : specific topic ID (optional)}';

    protected $description = 'Generate an Instagram content package (copy + image + Telegram notification)';

    public function handle(): int
    {
        $format   = $this->option('format');
        $audience = $this->option('audience');
        $topicId  = $this->option('topic') ? (int)$this->option('topic') : null;

        if (!in_array($format, ['story', 'feed'])) {
            $this->error("Format must be 'story' or 'feed'.");
            return self::FAILURE;
        }

        $this->info("Generating {$format}" . ($audience ? " for {$audience}" : " (auto-audience)") . "...");

        dispatch_sync(new GenerateContentJob($format, $audience, $topicId));

        $this->info("Done. Check Telegram for the preview.");
        return self::SUCCESS;
    }
}
