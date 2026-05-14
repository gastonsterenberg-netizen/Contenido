## 1. Infraestructura y Dependencias

- [x] 1.1 Instalar `intervention/image` v3 via Composer: `composer require intervention/image`
- [x] 1.2 Publicar config de intervention/image: `php artisan vendor:publish --provider="Intervention\Image\Laravel\ServiceProvider"`
- [x] 1.3 Descargar fuentes Inter Bold y Regular (TTF) desde Google Fonts y copiar a `public/fonts/`
- [x] 1.4 Agregar `GEMINI_API_KEY` al `.env` y al `.env.example`; eliminar `NANO_BANANA_API_KEY`
- [x] 1.5 Actualizar `config/services.php`: eliminar bloque `nano_banana`, agregar bloque `gemini`
- [x] 1.6 Crear imagen de fallback (fondo negro con gradiente) y guardar en `public/images/fallback-bg-story.jpg` y `fallback-bg-feed.jpg`

## 2. PollinationsService

- [x] 2.1 Crear `app/Services/PollinationsService.php` con método `generate(string $prompt, string $format): string` que hace GET a `https://image.pollinations.ai/prompt/{encoded_prompt}&width={w}&height={h}&nologo=true`
- [x] 2.2 Implementar timeout de 30 segundos y fallback a imagen local si la request falla
- [x] 2.3 Guardar imagen descargada en `storage/app/public/assets/` con nombre único y retornar la ruta relativa
- [x] 2.4 Registrar `PollinationsService` en el service container de Laravel (`AppServiceProvider`)

## 3. TemplateRendererService

- [x] 3.1 Crear `app/Services/TemplateRendererService.php` con método `render(array $copy, string $backgroundPath, string $format): string`
- [x] 3.2 Implementar composición para formato `story` (1080×1920): cargar fondo, aplicar gradient overlay negro en el 60% inferior con 70% de opacidad
- [x] 3.3 Renderizar texto Hook (Inter Bold 72px, blanco, centrado), Value (Inter Regular 36px, blanco, centrado) y CTA (Inter Regular 28px, blanco/gris, centrado) dentro del área del overlay
- [x] 3.4 Renderizar handle `@gastontechok` en la parte superior izquierda (Inter Regular 24px, blanco 80% opacity)
- [x] 3.5 Implementar truncado automático: Hook ≤ 8 palabras, Value ≤ 20 palabras, CTA ≤ 10 palabras
- [x] 3.6 Implementar el mismo flujo para formato `feed` (1080×1080) con proporciones de texto ajustadas
- [x] 3.7 Guardar imagen final como JPEG (calidad 90) en `storage/app/public/assets/` y retornar ruta relativa

## 4. Actualización de Servicios Existentes

- [x] 4.1 Actualizar `LLMService.php`: cambiar modelo default a `gemini-1.5-flash`, renombrar env var a `GEMINI_API_KEY`
- [x] 4.2 Actualizar `ContentBrainService::generateCopy()`: cambiar prompt para retornar JSON estructurado con claves `hook`, `value`, `cta`, `caption`, `hashtags`
- [x] 4.3 Agregar lógica de retry en `ContentBrainService`: si el LLM no retorna JSON válido, reintentar una vez con instrucción explícita `"Responde ÚNICAMENTE con JSON válido"`
- [x] 4.4 Actualizar `ContentBrainService::generateVisualPrompt()`: agregar modificadores específicos por audiencia (laico: oficina/luz natural; gamer: RGB/hardware)
- [x] 4.5 Actualizar `AssetService::attachImageToDraft()`: cambiar `provider` de `'Nano Banana Pro'` a `'pollinations'`

## 5. Pipeline de Orquestación

- [x] 5.1 Crear `app/Jobs/GenerateContentJob.php` (queued job) que orquesta: selección de topic → `ContentBrainService` → `PollinationsService` → `TemplateRendererService` → `AssetService` → `TelegramService`
- [x] 5.2 Implementar creación de `Draft` al inicio del job con `status = generating` y actualización a `ready` o `failed` al finalizar
- [x] 5.3 Implementar lógica de rotación de audiencia: leer el último draft generado y alternar audiencia
- [x] 5.4 Crear comando Artisan `content:generate` con opciones `--audience` y `--format` que dispara `GenerateContentJob` sincrónicamente para pruebas manuales
- [x] 5.5 Registrar el job en el scheduler de Laravel (`app/Console/Kernel.php`): historia diaria a las `08:00` usando `->dailyAt('08:00')`

## 6. Notificación Telegram

- [x] 6.1 Actualizar `TelegramService::sendPhoto()`: formatear caption con estructura `✅ Lista para publicar`, `📋 Caption:`, hashtags, y metadata de formato/audiencia
- [x] 6.2 Agregar método `TelegramService::sendContentPackage(Draft $draft)` que encapsula el formato completo del mensaje
- [x] 6.3 Verificar que el envío de imagen local (no URL externa) funciona correctamente con el bot de Telegram

## 7. Dashboard Web

- [x] 7.1 Actualizar `dashboard.blade.php` para listar drafts con `status = ready` o `published` con thumbnail, caption truncado, badge de audiencia y fecha
- [x] 7.2 Agregar botón "Publicado" que hace POST a `/drafts/{id}/mark-published` y actualiza `status = published`
- [x] 7.3 Crear ruta y método de controlador para `mark-published`

## 8. Deploy en VPS Hostinger

- [ ] 8.1 Subir código al VPS via git pull o SFTP
- [ ] 8.2 Ejecutar `composer install --no-dev` en el VPS
- [ ] 8.3 Verificar que la extensión GD o Imagick está habilitada en el PHP del VPS: `php -m | grep -E "gd|imagick"`
- [ ] 8.4 Configurar cron en Hostinger: `* * * * * php /home/user/public_html/artisan schedule:run >> /dev/null 2>&1`
- [ ] 8.5 Probar manualmente: `php artisan content:generate --audience=laico --format=story`
- [ ] 8.6 Verificar llegada de la historia generada en Telegram
