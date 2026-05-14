## ADDED Requirements

### Requirement: Calendar-based scheduling
The system SHALL provide a calendar view where approved posts can be scheduled with date, time, and publish mode.

#### Scenario: Schedule approved post
- **WHEN** the operator schedules an approved post with valid date/time
- **THEN** the system MUST create a schedule entry and queue execution at the selected slot

### Requirement: Post lifecycle tracking
The system MUST track lifecycle states for every post (`draft`, `generated`, `approved`, `scheduled`, `published`, `failed`) with timestamps.

#### Scenario: Status transition after publish failure
- **WHEN** publish execution fails
- **THEN** the system SHALL move the post to `failed`, store the reason, and make it available for retry or reschedule

### Requirement: Basic performance feedback
The system SHALL store and display basic post performance metrics (impressions, likes, comments, saves, or equivalent available data) for iterative improvement.

#### Scenario: Metrics update run
- **WHEN** a metrics sync job executes for published posts
- **THEN** the system MUST update the stored metrics and expose them in a per-post history view

### Requirement: Recurring cadence templates
The system MUST support recurring scheduling templates including daily stories and two weekly reels.

#### Scenario: Apply weekly cadence template
- **WHEN** the operator enables the default cadence template
- **THEN** the system SHALL pre-create weekly slots for 7 stories and 2 reels with editable times

### Requirement: Weekly promotional slot
The system SHALL support a dedicated recurring promotional slot (for example, formatting promotion once per week).

#### Scenario: Configure promotional day
- **WHEN** the operator configures a weekly promo slot
- **THEN** the calendar MUST reserve that slot and tag generated content as `promo`
