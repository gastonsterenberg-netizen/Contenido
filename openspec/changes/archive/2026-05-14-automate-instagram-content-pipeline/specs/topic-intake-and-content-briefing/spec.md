## ADDED Requirements

### Requirement: Structured topic intake
The system SHALL allow the operator to create and manage a topic backlog with mandatory fields: title, audience level, objective, and category.

#### Scenario: Create topic with required data
- **WHEN** the operator submits a new topic with all mandatory fields completed
- **THEN** the system MUST persist the topic in `draft` status and show it in the backlog list

### Requirement: Brief generation from topic
The system SHALL generate a content brief from a selected topic including angle, key points, call-to-action, and technical caution notes.

#### Scenario: Generate brief successfully
- **WHEN** the operator requests brief generation for a valid topic
- **THEN** the system MUST create a versioned brief record linked to that topic

### Requirement: Guided clarification questions
The system MUST provide configurable clarification questions before finalizing a brief to reduce ambiguous or low-quality inputs.

#### Scenario: Ask clarification before final brief
- **WHEN** a topic misses context fields needed for generation
- **THEN** the system SHALL present clarification questions and block final brief approval until they are answered

### Requirement: Service-pillar classification
The system SHALL require each topic to be tagged to at least one service pillar: formatting, SSD upgrade, hardware/software cleaning, or AI-based custom systems.

#### Scenario: Topic tagged to service pillar
- **WHEN** the operator creates or edits a topic
- **THEN** the system MUST enforce at least one valid service-pillar tag before saving

### Requirement: Plain-language brief style
The system MUST generate briefs in plain, non-technical language with conversion-oriented intent.

#### Scenario: Brief generated for broad audience
- **WHEN** the operator generates a brief for an approved topic
- **THEN** the system SHALL include a simple explanation style and a service CTA suitable for non-technical audiences
