<?php

namespace App\Console\Commands;

use App\Jobs\GenerateContentJob;
use App\Models\Topic;
use Illuminate\Console\Command;

class GenerateBatchCommand extends Command
{
    protected $signature   = 'content:batch {--count=35 : Cantidad de posts a generar} {--format=story}';
    protected $description = 'Genera un lote de posts variados alternando audiencias';

    public function handle(): void
    {
        $count  = (int) $this->option('count');
        $format = $this->option('format');

        $pending = Topic::where('status', 'pending')->count();
        if ($pending === 0) {
            $this->error('No hay temas pendientes en el backlog.');
            return;
        }

        $count = min($count, $pending);
        $this->info("Generando {$count} posts ({$format})...");
        $bar = $this->output->createProgressBar($count);
        $bar->start();

        $ok = 0;
        $fail = 0;

        for ($i = 0; $i < $count; $i++) {
            try {
                dispatch_sync(new GenerateContentJob($format, null));
                $ok++;
            } catch (\Throwable $e) {
                $fail++;
                $this->newLine();
                $this->warn("  Error en post " . ($i + 1) . ": " . $e->getMessage());
            }

            $bar->advance();

            // Pausa entre requests para respetar el rate limit de Gemini (15 rpm)
            if ($i < $count - 1) {
                sleep(5);
            }
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Completado: {$ok} generados, {$fail} fallidos.");
    }
}
