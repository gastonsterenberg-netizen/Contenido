## Context
Se requiere una solución para mantener contenido activo en Instagram con foco comercial y poca carga operativa diaria. El operador quiere automatizar generación y planificación, pero mantener aprobación manual previa. 
La audiencia es mixta:
- **Perfil Laico (Oficinas/Salud):** Poco conocimiento técnico, valoran la estabilidad y rapidez.
- **Perfil Gamer:** Conocimiento técnico alto, valoran FPS, temperaturas y hardware de punta.

Restricciones:
- Estética Apple: minimalismo, sobriedad y profesionalismo.
- Control humano obligatorio antes de publicar.
- Publicación asistida inicial por ser cuenta personal.

## Goals / Non-Goals
**Goals:**
- Implementar un motor de briefing con selector de audiencia (Laico/Gamer).
- Generar visuales con Nano Banana Pro siguiendo una guía de estilo "Apple" (San Francisco-style fonts, clean product shots).
- Automatizar la estructura Hook-Value-CTA para cada post.
- Enviar notificaciones de publicación lista vía Telegram/WhatsApp.

**Non-Goals:**
- Mezclar lenguajes técnicos con el perfil laico.
- Usar estéticas saturadas o informales.

## Decisions
1) Lógica de "Briefing" basada en Persona
- Decisión: El sistema inyectará un "System Prompt" diferente según el target seleccionado.
- Rationale: Asegura que el tono sea empático con el nivel de conocimiento del usuario.

2) Guía de Estilo Visual para Nano Banana Pro
- Decisión: Se usarán modificadores constantes en los prompts (e.g., "shot on iPhone", "minimalist desk setup", "high-end tech photography", "San Francisco font style").
- Rationale: Garantiza coherencia de marca tipo Apple en cada post.

3) Sistema de Notificación Asistida
- Decisión: Integrar un bot de Telegram para enviar el "Post Package" al celular del técnico.
- Rationale: Facilita el copiado y pegado manual mientras la cuenta sea personal.

4) Estructura de Posts Educativos (3 Pilares)
- Decisión: Cada tema del backlog debe clasificarse como Educativo, Detrás de Escena o Mito vs Realidad.
- Rationale: Mantiene el feed equilibrado y profesional.

## Risks / Trade-offs
- [IA Generativa confundiendo perfiles] → Mitigación: Validar el brief generado antes de crear la imagen.
- [Dependencia de Nano Banana Pro] → Mitigación: Mantener plantillas de prompts agnósticas al motor.
- [Publicación manual tediosa] → Mitigación: Paquete listo para copiar (caption + hashtags) en un solo clic desde Telegram.

## Migration Plan
1. Fase 1 (MVP "Apple-Style"):
   - Selector de audiencia, prompts duales y generación con Nano Banana.
   - Bot de Telegram para publicación asistida.
2. Fase 2 (Optimización):
   - Carruseles automáticos y medición de engagement por perfil.

## Open Questions
- ¿Qué servicio de notificaciones prefieres para el modo asistido: Telegram o WhatsApp? (Telegram es más fácil de integrar técnicamente).
- ¿Tienes ya un logo o color de marca específico que debamos inyectar en la estética Apple?
nal de formateo?
- ¿Se desea una librería de testimonios/casos para reutilizar en reels y stories?
