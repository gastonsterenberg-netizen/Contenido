## ADDED Requirements

### Requirement: Generate story-optimized copy per audience
The system SHALL generate copy via `ContentBrainService` that is constrained to the story format limits: Hook ≤ 8 words, Value ≤ 20 words, CTA ≤ 10 words. The LLM SHALL be instructed to return a structured JSON response with keys `hook`, `value`, `cta`, `caption`, and `hashtags`.

#### Scenario: Laico audience story copy generation
- **WHEN** `ContentBrainService::generateCopy()` is called with `audience = laico` and `format = story`
- **THEN** the LLM returns copy using the Laico persona (no technical jargon, analogy-based, Apple Support tone) with hook ≤ 8 words, value ≤ 20 words, and a CTA inviting the user to message for a quote

#### Scenario: Gamer audience story copy generation
- **WHEN** `ContentBrainService::generateCopy()` is called with `audience = gamer` and `format = story`
- **THEN** the LLM returns copy using the Gamer persona (technical, performance-focused, benchmark language) with appropriate length limits

#### Scenario: LLM returns non-JSON or malformed response
- **WHEN** the LLM response cannot be parsed as valid JSON with required keys
- **THEN** `ContentBrainService` retries once with an explicit JSON-only instruction; if it fails again, it throws an exception to be caught by the pipeline

---

### Requirement: Generate audience-appropriate visual prompt
The system SHALL generate a Pollinations image prompt tailored to the audience and topic, appending Apple-aesthetic modifiers.

#### Scenario: Visual prompt for Laico audience
- **WHEN** `ContentBrainService::generateVisualPrompt()` is called with `audience = laico`
- **THEN** the returned prompt includes modifiers: `clean office workspace, soft daylight, minimal desk setup, professional, Apple aesthetic, high-end tech photography, neutral colors`

#### Scenario: Visual prompt for Gamer audience
- **WHEN** `ContentBrainService::generateVisualPrompt()` is called with `audience = gamer`
- **THEN** the returned prompt includes modifiers: `premium gaming setup, subtle RGB lighting, high-performance hardware, dark aesthetic, professional photography`

---

### Requirement: Use Gemini 1.5 Flash on free tier
The system SHALL configure `LLMService` to use `gemini-1.5-flash` model via the Google Generative Language API. The API key SHALL be read from the `GEMINI_API_KEY` environment variable.

#### Scenario: Successful LLM call with valid API key
- **WHEN** `LLMService::generate()` is called with a system and user prompt
- **THEN** the service calls `generativelanguage.googleapis.com` with model `gemini-1.5-flash` and returns the generated text

#### Scenario: Missing or invalid API key
- **WHEN** `GEMINI_API_KEY` is not set or is the placeholder `your_key_here`
- **THEN** `LLMService` returns a hardcoded mock response (as currently implemented) to allow local development without credentials
