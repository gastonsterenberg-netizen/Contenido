## ADDED Requirements

### Requirement: Publish mode selection
The system SHALL support two publish modes per account: `auto_publish` and `assist_publish`.

#### Scenario: Account supports API publishing
- **WHEN** account configuration and token validation pass API capability checks
- **THEN** the system MUST allow scheduling and execution via `auto_publish`

### Requirement: Automated publish execution
In `auto_publish` mode, the system MUST execute scheduled posts through Instagram API and persist publish outcome identifiers.

#### Scenario: Scheduled post publishes automatically
- **WHEN** a scheduled time is reached for an approved post in `auto_publish`
- **THEN** the system SHALL call the API, mark status `published` on success, and store external publish id

### Requirement: Assisted publishing fallback
In `assist_publish` mode, the system SHALL provide an operator-ready export/checklist package and reminder at scheduled time.

#### Scenario: Account not eligible for auto publish
- **WHEN** capability checks fail or configuration disables API publishing
- **THEN** the system MUST switch to `assist_publish` and provide the content package with manual publication steps

### Requirement: Personal-account compatibility enforcement
The system MUST default personal Instagram accounts to `assist_publish` and prevent unsupported automatic publish attempts.

#### Scenario: Account type is personal
- **WHEN** account diagnostics detect a non-professional account
- **THEN** the system SHALL lock publish mode to `assist_publish` and display required upgrade steps for `auto_publish`

### Requirement: Auto-publish activation after upgrade
The system SHALL allow switching to `auto_publish` only after professional account linkage and token capability checks pass.

#### Scenario: Account upgraded and validated
- **WHEN** the operator finishes account upgrade and validation succeeds
- **THEN** the system MUST allow `auto_publish` scheduling for approved posts
