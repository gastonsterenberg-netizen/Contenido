## Requirement: Audience-aware Content Briefing
The system SHALL support generating content briefs tailored to different target audiences (Laico vs Gamer).

### Scenario: Generate brief for Laico audience
- **GIVEN** a topic (e.g., "Mantenimiento Preventivo")
- **AND** the target audience is selected as "Laico"
- **WHEN** the user requests a brief generation
- **THEN** the system MUST use a system prompt focused on benefits, productivity, and non-technical analogies.
- **AND** the resulting copy MUST follow the Hook-Value-CTA structure.

### Scenario: Generate brief for Gamer audience
- **GIVEN** a topic (e.g., "Mantenimiento Preventivo")
- **AND** the target audience is selected as "Gamer"
- **WHEN** the user requests a brief generation
- **THEN** the system MUST use a system prompt focused on performance (FPS, Latency, Temps) and technical specifications.
- **AND** the resulting copy MUST follow the Hook-Value-CTA structure.

## Requirement: Apple-style Visual Prompting
The system SHALL enrich Nano Banana prompts with specific visual modifiers to ensure a professional, minimalist aesthetic.

### Scenario: Apply visual style to prompt
- **GIVEN** a raw visual description (e.g., "a clean computer workspace")
- **WHEN** the prompt is being prepared for Nano Banana
- **THEN** the system MUST append modifiers such as "shot on iPhone", "minimalist desk setup", "high-end tech photography", "San Francisco font style", "soft lighting", "neutral color palette".
- **AND** for Gamers, it MAY add "subtle RGB accents" or "cyberpunk aesthetics" if appropriate, while maintaining sobriety.
