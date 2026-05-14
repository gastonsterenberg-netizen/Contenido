## Why

Mantener activo el contenido de Instagram (@gastontechok) en paralelo al trabajo técnico diario es insostenible manualmente. La meta es automatizar la generación diaria de historias y posts de feed con estética profesional que convierta audiencia en clientes de servicio técnico y programación, sin costo adicional de APIs de imagen.

## What Changes

- Reemplazar `NanoBananaService` (Gemini Imagen 4.0, requiere billing) por `PollinationsService` (gratuito, sin API key)
- Agregar `TemplateRendererService` que compone imagen final (fondo AI + overlay de texto profesional) usando `intervention/image`
- Actualizar `LLMService` para usar Gemini 1.5 Flash (tier gratuito, 1M tokens/día)
- Adaptar `ContentBrainService` con prompts optimizados para formato historia (1080×1920) y feed (1080×1080)
- Configurar cron diario en VPS Hostinger para historia automática a las 8:00 AM
- Implementar flujo `assist_publish`: notificación vía Telegram Bot con preview + caption listo para copiar
- Agregar backlog de temas gestionable desde la web app existente con selector de audiencia (Laico/Gamer)

## Capabilities

### New Capabilities

- `image-generation`: Generación de foto de fondo mediante Pollinations.ai (FLUX, gratuito) y composición final con texto overlay usando intervention/image. Soporta formatos historia (1080×1920) y feed (1080×1080).
- `content-scheduling`: Cron job diario que selecciona tema del backlog, genera el paquete completo (copy + imagen) y envía notificación Telegram para publicación asistida.
- `audience-aware-briefing`: Orquestación del copy diferenciado por audiencia (Laico/Gamer) con estructura Gancho-Valor-CTA adaptada al formato historia vs. feed.
- `assisted-publishing-notifier`: Envío del paquete final (imagen JPEG + caption + hashtags) a Telegram para aprobación y publicación manual por el usuario.

### Modified Capabilities

*(Ninguna — las capacidades existentes no cambian sus requisitos funcionales.)*

## Impact

- **Eliminar dependencia**: `NanoBananaService` + config `nano_banana` en `services.php`
- **Nueva dependencia PHP**: `intervention/image` (Composer)
- **Nueva dependencia JS**: ninguna
- **Archivos modificados**: `LLMService.php`, `ContentBrainService.php`, `SchedulerService.php`, `AssetService.php`, `config/services.php`
- **Archivos nuevos**: `PollinationsService.php`, `TemplateRendererService.php`, plantillas Blade para historia y feed
- **Infraestructura**: cron job en VPS Hostinger, fuentes Inter/Outfit en `public/fonts/`
- **Variables de entorno**: reemplazar `NANO_BANANA_API_KEY` por `GEMINI_API_KEY`
