<?php

namespace App\Services;

class ContentBrainService
{
    protected $llm;

    public function __construct(LLMService $llm)
    {
        $this->llm = $llm;
    }

    /**
     * Generate structured copy for a topic.
     * Returns array with keys: hook, value, cta, caption, hashtags.
     */
    public function generateCopy(string $topicDescription, string $audience, string $format = 'story'): array
    {
        $systemPrompt = $this->getSystemPrompt($audience, $format);
        $userPrompt   = $this->buildUserPrompt($topicDescription, $format);

        $raw = $this->llm->generate($systemPrompt, $userPrompt);
        $parsed = $this->parseJson($raw);

        if ($parsed === null) {
            $raw    = $this->llm->generate($systemPrompt, $userPrompt . "\n\nResponde ÚNICAMENTE con JSON válido, sin texto adicional.");
            $parsed = $this->parseJson($raw);
        }

        if ($parsed === null) {
            throw new \RuntimeException("LLM no devolvió JSON válido después de 2 intentos.");
        }

        return $parsed;
    }

    /**
     * Generate a visual prompt for Pollinations based on audience and topic.
     */
    public function generateVisualPrompt(string $visualDescription, string $audience): string
    {
        $base = 'high-end tech photography, minimalist, clean, professional, soft cinematic lighting, 8k resolution, Apple aesthetic, neutral tones';

        $audienceModifier = strtolower($audience) === 'gamer'
            ? 'premium gaming setup, subtle RGB accent lighting, mechanical keyboard, high-performance hardware, dark desk, focused atmosphere'
            : 'clean office workspace, white minimal desk, soft daylight, laptop, calm productive atmosphere, light neutral background';

        return "{$visualDescription}, {$audienceModifier}, {$base}";
    }

    public function getSystemPrompt(string $audience, string $format = 'story'): string
    {
        $audience = strtolower($audience);
        $prompts  = config('prompts.personas');

        $basePrompt = $prompts[$audience]['system_prompt'] ?? $prompts['laico']['system_prompt'];
        $structure  = config('prompts.structure.hook_value_cta');

        $jsonInstruction = $format === 'story'
            ? "Responde EXCLUSIVAMENTE con un JSON con esta estructura exacta (sin texto adicional):
{
  \"hook\": \"frase corta de gancho (máx 8 palabras)\",
  \"value\": \"consejo o dato valioso (máx 20 palabras)\",
  \"cta\": \"llamado a la acción (máx 10 palabras)\",
  \"caption\": \"caption completo para Instagram con emojis\",
  \"hashtags\": \"#hashtag1 #hashtag2 #hashtag3 #hashtag4 #hashtag5\",
  \"pexels_keywords\": \"2-3 palabras en inglés para buscar foto de fondo en Pexels (ej: gaming setup, laptop office, PC repair)\"
}"
            : "Responde EXCLUSIVAMENTE con un JSON con esta estructura exacta (sin texto adicional):
{
  \"hook\": \"frase corta de gancho (máx 8 palabras)\",
  \"value\": \"consejo o dato valioso (máx 30 palabras)\",
  \"cta\": \"llamado a la acción (máx 10 palabras)\",
  \"caption\": \"caption completo para Instagram con emojis\",
  \"hashtags\": \"#hashtag1 #hashtag2 #hashtag3 #hashtag4 #hashtag5 #hashtag6\",
  \"pexels_keywords\": \"2-3 palabras en inglés para buscar foto de fondo en Pexels (ej: gaming setup, laptop office, PC repair)\"
}";

        return "{$basePrompt}\n\n{$structure}\n\n{$jsonInstruction}";
    }

    private function buildUserPrompt(string $topicDescription, string $format): string
    {
        $label = $format === 'story' ? 'Historia de Instagram (9:16)' : 'Post de feed de Instagram (1:1)';
        return "Genera contenido para un {$label} sobre este tema: {$topicDescription}";
    }

    private function parseJson(?string $raw): ?array
    {
        if (empty($raw)) return null;

        $raw = trim($raw);

        if (preg_match('/```(?:json)?\s*([\s\S]+?)\s*```/', $raw, $matches)) {
            $raw = $matches[1];
        }

        $data = json_decode($raw, true);

        if (!is_array($data)) return null;

        // hook and value are the only truly required fields (they go on the image)
        if (empty($data['hook']) || empty($data['value'])) return null;

        // Fill in defaults for optional fields so a partial response still works
        $data['cta']             ??= 'Escribime para más info';
        $data['caption']         = $data['caption'] ?? ($data['hook'] . "\n\n" . $data['value']);
        $data['hashtags']        ??= '#ServicioTecnico #TecnologiaArgentina #GastonTechOK';
        $data['pexels_keywords'] ??= 'technology computer professional';

        return $data;
    }
}
