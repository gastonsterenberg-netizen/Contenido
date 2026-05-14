## ADDED Requirements

### Requirement: Generate background photo via Pollinations.ai
The system SHALL generate a background photograph using Pollinations.ai (FLUX model) by making a GET request to `https://image.pollinations.ai/prompt/{encoded_prompt}` with the appropriate width and height parameters. No API key is required. The generated image SHALL be saved to local storage before compositing.

#### Scenario: Successful background generation for story format
- **WHEN** `PollinationsService::generate()` is called with a text prompt and format `story`
- **THEN** the service requests a 1080×1920 image from Pollinations.ai and returns the local file path after saving to `storage/app/public/assets/`

#### Scenario: Successful background generation for feed format
- **WHEN** `PollinationsService::generate()` is called with a text prompt and format `feed`
- **THEN** the service requests a 1080×1080 image and returns the local file path

#### Scenario: Pollinations.ai timeout or error
- **WHEN** the Pollinations.ai request fails or exceeds 30 seconds
- **THEN** the service returns a fallback solid-color background (dark gradient JPEG pre-generated) and logs the error

---

### Requirement: Compose final image with text overlay
The system SHALL use `intervention/image` to compose the final post image by layering: (1) the AI-generated background, (2) a semi-transparent black gradient overlay on the lower 60% of the image, and (3) text blocks rendered with Inter Bold TTF font.

#### Scenario: Story image composition with all text blocks
- **WHEN** `TemplateRendererService::render()` is called with hook, value, cta strings and format `story`
- **THEN** the service produces a 1080×1920 JPEG with the background photo, gradient overlay, and three text blocks (Hook in 72pt, Value in 36pt, CTA in 28pt) plus the `@gastontechok` handle, saved to `storage/app/public/assets/`

#### Scenario: Feed image composition
- **WHEN** `TemplateRendererService::render()` is called with format `feed`
- **THEN** the service produces a 1080×1080 JPEG with the same overlay and text structure

#### Scenario: Text overflow prevention
- **WHEN** the hook text exceeds 8 words or value text exceeds 20 words
- **THEN** `TemplateRendererService` truncates the text with an ellipsis before rendering to prevent overflow outside the overlay area

---

### Requirement: Store generated asset linked to draft
The system SHALL persist every generated image as an `Asset` record linked to its parent `Draft`, with `provider` set to `pollinations` and `file_path` pointing to the stored JPEG.

#### Scenario: Asset record created after successful render
- **WHEN** a final image is successfully composed and saved
- **THEN** an `Asset` record is created with `draft_id`, `provider = 'pollinations'`, and the correct `file_path`
