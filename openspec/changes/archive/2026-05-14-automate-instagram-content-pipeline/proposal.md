## Why
Mantener activo el contenido de Instagram en paralelo al trabajo técnico diario es difícil de sostener manualmente. La meta es automatizar la generación de contenido educativo y persuasivo que hable tanto a clientes no técnicos (oficinas/médicos) como a gamers, utilizando una estética profesional "Apple-style" para convertir audiencia en clientes de servicio técnico y programación.

## What Changes
- Crear una web app para gestionar un backlog de temas enfocado en dos perfiles: **Laico** (productividad, seguridad, mantenimiento) y **Gamer** (rendimiento, FPS, hardware).
- Implementar un "Cerebro de Contenido" que genere briefs diferenciados por tono:
    - **Tono Laico:** Analógico, centrado en beneficios y paz mental.
    - **Tono Gamer:** Técnico, centrado en rendimiento y optimización.
- Integrar Nano Banana Pro para generar piezas visuales con estética Apple: minimalismo, tipografía limpia (Inter/Outfit) y fotografía de producto de alta calidad.
- Generar paquetes listos para publicar con estructura Gancho-Valor-CTA adaptada a cada audiencia.
- Operar en modo `assist_publish` (notificaciones vía Telegram/WhatsApp) para cuenta personal, con vía libre a `auto_publish` para el futuro.
- Definir cadencia recurrente: Historia diaria (tips rápidos), 2 Reels/Carruseles semanales (educativos/detrás de escena), 1 post promocional semanal.

## Capabilities

### New Capabilities
- `audience-aware-content-briefing`: Orquestador que selecciona el tono (Laico/Gamer) y genera el copy y prompts visuales específicos.
- `apple-aesthetic-visual-engine`: Generador de assets con Nano Banana aplicando reglas de diseño minimalista y profesional.
- `post-package-composer`: Arma el paquete (caption, hashtags, asset) y gestiona la aprobación humana.
- `assisted-publishing-notifier`: Sistema de alertas (Telegram/WhatsApp) para facilitar la subida manual a Instagram.

### Modified Capabilities
- Ninguna.

## Impact
- Frontend de operación con selector de audiencia por post y previsualización de estética Apple.
- Backend con lógica de prompts ramificada según el perfil del cliente.
- Integración con Nano Banana Pro optimizada para renderizado de texto en imágenes educativas.
- Historial de publicaciones para medir qué audiencia (Gamer vs Laico) genera más leads.
