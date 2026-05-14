## ADDED Requirements

### Requirement: Prompt templating for image generation
The system SHALL build Nano Banana prompts from reusable templates with placeholders for topic, style, and visual constraints.

#### Scenario: Render prompt from template
- **WHEN** a brief is marked ready for image generation
- **THEN** the system MUST render a complete prompt by replacing all required placeholders

### Requirement: Image generation job execution
The system MUST submit image generation jobs to Nano Banana and store resulting assets with metadata (provider job id, prompt version, timestamp).

#### Scenario: Generation returns an image
- **WHEN** Nano Banana responds with a successful result
- **THEN** the system SHALL save the image URL/file reference and metadata under the related post draft

### Requirement: Failure handling and retry
The system SHALL detect generation failures and support retry with bounded attempts and visible error reason.

#### Scenario: Generation fails at provider
- **WHEN** Nano Banana returns an error or timeout
- **THEN** the system MUST mark the job as failed, store the provider error, and allow retry within configured limits

### Requirement: Format-aware asset generation
The system SHALL generate assets with format-specific constraints for story and reel workflows.

#### Scenario: Generate story asset with proper constraints
- **WHEN** a draft is scheduled as `story`
- **THEN** the prompt renderer MUST apply story-specific visual and aspect ratio constraints before job submission
