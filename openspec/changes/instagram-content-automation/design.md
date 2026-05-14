## Context

El proyecto ya tiene una arquitectura de servicios Laravel funcional (`ContentBrainService`, `LLMService`, `TelegramService`, `AssetService`) y modelos de datos (`Topic`, `Draft`, `Asset`). El único servicio bloqueante es `NanoBananaService`, que actualmente llama a **Gemini Imagen 4.0** (requiere billing habilitado en Google Cloud). El `LLMService` usa Gemini 1.5 Pro (tier de pago). El resto del pipeline está listo y probado en modo simulación.

La cuenta de Instagram es personal (@gastontechok), por lo que la publicación automática vía Graph API no está disponible aún. Se opera en modo `assist_publish`: el sistema genera el paquete y notifica al usuario vía Telegram.

## Goals / Non-Goals

**Goals:**
- Generar 1 historia diaria (1080×1920) de forma totalmente automática vía cron en VPS Hostinger
- Generar posts de feed (1080×1080) con menor frecuencia, con aprobación via Telegram
- Costo operativo $0 (solo APIs gratuitas)
- Imágenes con texto legible y estética profesional (Apple-style minimalismo)
- Soporte para dos audiencias diferenciadas: Laico y Gamer

**Non-Goals:**
- Publicación automática directa a Instagram (requiere cuenta Business + Graph API, es v2)
- Carruseles multi-slide (imagen única por ahora)
- Generación de Reels con video
- Analytics de engagement o métricas de conversión
- Soporte a otras redes sociales

## Decisions

### D1: Pollinations.ai como proveedor de imagen de fondo

**Decisión**: Usar `https://image.pollinations.ai/prompt/{prompt}` para generar el fondo fotográfico.

**Alternativas consideradas**:
- **Hugging Face Inference API (free)**: Buena calidad, pero requiere token y tiene rate limits variables según carga del servidor
- **Gemini Imagen 4.0** (actual): Excelente calidad, pero requiere billing — descartado
- **Unsplash/Pexels API**: Fotos reales de alta calidad, gratis. Opción válida pero no es IA generativa; el usuario quiere generación AI

**Rationale**: Pollinations es la única opción completamente gratuita, sin API key, sin rate limits documentados en uso normal, con modelos FLUX de buena calidad para fotografía de contexto técnico.

**Tradeoff aceptado**: La calidad es variable y puede ser lenta (~5-15s). Para el caso de uso (background foto de workspace/PC) es suficiente. El texto NO se genera en la imagen AI — se superpone via PHP, evitando el problema de texto distorsionado.

---

### D2: intervention/image para composición de imagen final

**Decisión**: Usar el paquete PHP `intervention/image` (v3) para componer la imagen final: cargar fondo, aplicar overlay semitransparente, renderizar texto con fuentes TTF.

**Alternativas consideradas**:
- **wkhtmltoimage + Blade HTML**: Mayor control CSS (glassmorphism, flexbox), pero requiere instalar binario en VPS y tiene incompatibilidades entre plataformas
- **Puppeteer (Node.js)**: Control HTML/CSS completo, pero agrega dependencia Node.js al stack PHP/Laravel
- **GD nativo PHP**: Disponible por defecto pero API de bajo nivel, difícil de usar para layouts complejos

**Rationale**: `intervention/image` es el estándar de facto en Laravel, tiene soporte nativo para GD e Imagick, maneja fuentes TTF directamente, y funciona en cualquier VPS sin dependencias externas. El diseño de historia (overlay + texto bold centrado) es simple y no requiere CSS avanzado.

---

### D3: Gemini 1.5 Flash para generación de copy

**Decisión**: Cambiar `LLMService` de `gemini-1.5-pro` a `gemini-1.5-flash`.

**Rationale**: Flash tiene un tier gratuito de 15 RPM y 1M tokens/día — suficiente para la cadencia prevista (~15 posts/semana = ~225 requests/mes). La calidad para copy de Instagram (copy corto, estructurado) es equivalente a Pro. El usuario paga Claude y ChatGPT pero no quiere costo adicional; la API de Gemini Flash es gratuita con la misma clave de Google Cloud (sin billing requerido para Flash).

---

### D4: Formato de plantilla de Historia

**Decisión**: Overlay semi-transparente negro en la mitad inferior de la imagen (gradient de abajo hacia arriba), texto blanco en Inter Bold, sin glassmorphism.

```
┌─────────────────────────────────────┐
│  [Foto AI de fondo, full bleed]     │  1080px
│                                     │
│                                     │
│  ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░  │  ← gradient negro 60% opacity
│  ████████████████████████████████  │
│  █                               █  │
│  █  HOOK texto grande (Inter 72) █  │
│  █  Valor texto medio (Inter 36) █  │
│  █  CTA pequeño (Inter 28)       █  │
│  █  @gastontechok                █  │
│  ████████████████████████████████  │
└─────────────────────────────────────┘
                                     1920px
```

**Rationale**: Este patrón (gradient negro inferior + texto blanco) es robusto contra cualquier fondo generado (claro u oscuro) y es el estándar de Instagram Stories de marcas profesionales.

## Risks / Trade-offs

| Riesgo | Mitigación |
|--------|------------|
| Pollinations.ai no responde o es lento | Timeout de 30s; si falla, usar imagen de fondo de color sólido (fallback) guardada localmente |
| Texto desbordando el overlay según longitud | ContentBrainService limita el copy: Hook ≤ 8 palabras, Valor ≤ 20 palabras |
| Gemini Flash tier gratuito alcanza límite | Improbable con la cadencia actual. Si ocurre, el job falla silenciosamente y loguea — no bloquea el sistema |
| intervention/image no disponible en VPS | Verificar extensión GD o Imagick en Hostinger VPS antes del deploy |
| Cuenta Instagram personal (no Business) | Se opera en `assist_publish` hasta cambiar a Business; no hay impacto técnico |

## Migration Plan

1. Instalar `intervention/image` via Composer en el VPS
2. Crear `PollinationsService` y `TemplateRendererService`
3. Reemplazar referencia a `NanoBananaService` → `PollinationsService` en `ContentBrainService` y en el controlador/job que lo llame
4. Actualizar `.env` en VPS: agregar `GEMINI_API_KEY`, eliminar `NANO_BANANA_API_KEY`
5. Subir fuentes Inter y Outfit a `public/fonts/`
6. Configurar cron en Hostinger VPS: `0 8 * * * php /path/to/artisan schedule:run`
7. Verificar con ejecución manual: `php artisan content:generate --audience=laico --format=story`

**Rollback**: `NanoBananaService` se conserva sin modificar hasta validar el nuevo pipeline en producción.

## Open Questions

- ¿El `SchedulerService` existente ya tiene la lógica de rotación de temas del backlog, o hay que implementarla?
- ¿Las fuentes Inter/Outfit tienen licencia libre para uso comercial en el VPS? (Sí — SIL Open Font License)
