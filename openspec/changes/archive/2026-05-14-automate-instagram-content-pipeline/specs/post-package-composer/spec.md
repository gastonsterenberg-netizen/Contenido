## ADDED Requirements

### Requirement: Unified post package composition
The system SHALL compose a post package containing image reference, caption, hashtag set, CTA, and alt text from the approved brief.

#### Scenario: Compose package after image generation
- **WHEN** image generation is complete for a draft post
- **THEN** the system MUST produce a complete post package and set status to `generated`

### Requirement: Editable generated content
The system MUST allow the operator to edit caption, hashtags, CTA, and alt text before approval without losing previous versions.

#### Scenario: Edit generated caption
- **WHEN** the operator modifies the generated caption
- **THEN** the system SHALL save a new version and keep prior versions available for audit

### Requirement: Validation before approval
The system SHALL validate that required package fields exist and meet minimum quality rules before allowing approval.

#### Scenario: Missing required field
- **WHEN** the operator attempts approval with missing alt text or caption
- **THEN** the system MUST reject approval and display validation errors

### Requirement: Mandatory human approval gate
The system MUST require explicit operator approval before any post can be scheduled or published in any mode.

#### Scenario: Attempt scheduling without approval
- **WHEN** a generated package remains unapproved
- **THEN** the system SHALL block scheduling/publishing actions and show approval is required
