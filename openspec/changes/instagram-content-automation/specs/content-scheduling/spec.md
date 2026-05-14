## ADDED Requirements

### Requirement: Daily story generation via scheduled cron
The system SHALL run a scheduled Artisan command every day at 08:00 AM (server time) that automatically selects a topic from the backlog, generates a complete story package (copy + image), and dispatches a Telegram notification. The cron SHALL be configured in Laravel's `schedule()` method and executed by a system cron on the Hostinger VPS.

#### Scenario: Cron triggers at 08:00 AM with pending topics
- **WHEN** the scheduler runs at 08:00 AM and there is at least one `Topic` with `status = pending` in the backlog
- **THEN** the system selects the oldest pending topic, runs the full generation pipeline, and sends the resulting package via Telegram

#### Scenario: No pending topics in backlog
- **WHEN** the scheduler runs and the backlog has no pending topics
- **THEN** the system logs a warning "No pending topics in backlog" and skips generation without error

#### Scenario: Manual trigger via Artisan command
- **WHEN** the developer runs `php artisan content:generate --audience=laico --format=story`
- **THEN** the system generates a story for the specified audience using the next pending topic and sends the Telegram notification

---

### Requirement: Topic rotation between Laico and Gamer audiences
The system SHALL alternate topic selection between `laico` and `gamer` audiences on consecutive runs, ensuring balanced content output.

#### Scenario: Alternating audience selection
- **WHEN** the last generated draft had `audience = laico`
- **THEN** the next scheduled generation selects a topic with `audience = gamer` (or `audience = any`) from the backlog

#### Scenario: Only one audience has pending topics
- **WHEN** the preferred alternating audience has no pending topics but the other does
- **THEN** the system selects from the available audience and logs the deviation

---

### Requirement: Draft lifecycle tracking
The system SHALL create a `Draft` record for each generation run with status transitions: `generating` → `ready` (on success) or `failed` (on error). Each draft SHALL store the audience, format, generated copy, and linked Asset.

#### Scenario: Successful generation creates ready draft
- **WHEN** the full pipeline completes without errors
- **THEN** a `Draft` record exists with `status = ready`, `audience`, `format`, `caption`, `hashtags`, and a linked `Asset`

#### Scenario: Pipeline error marks draft as failed
- **WHEN** any step of the pipeline throws an exception
- **THEN** the `Draft` record is updated to `status = failed` with the error message logged, and no Telegram notification is sent
