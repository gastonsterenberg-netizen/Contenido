## ADDED Requirements

### Requirement: Send post package to Telegram on successful generation
The system SHALL send a Telegram message to the configured chat ID when a draft reaches `status = ready`. The message SHALL include: the generated JPEG image, the full caption text, and the hashtag string — formatted for easy copy-paste into Instagram Stories.

#### Scenario: Story package notification
- **WHEN** a story draft is successfully generated
- **THEN** `TelegramService::sendPhoto()` is called with the local JPEG path and a caption formatted as:
  ```
  ✅ Historia lista para publicar

  📋 Caption:
  [caption text]

  #hashtag1 #hashtag2 ...

  📐 Formato: Historia (1080×1920)
  👥 Audiencia: Laico / Gamer
  ```

#### Scenario: Feed post package notification
- **WHEN** a feed draft is successfully generated
- **THEN** the same notification is sent with format label `Feed (1080×1080)`

#### Scenario: Telegram token not configured
- **WHEN** `TELEGRAM_BOT_TOKEN` is not set in the environment
- **THEN** `TelegramService::sendPhoto()` returns `false` and logs a warning; the draft is still marked `ready` so the image is accessible from the web dashboard

---

### Requirement: Web dashboard shows ready drafts
The system SHALL display all drafts with `status = ready` in the web dashboard so the user can view the generated image and copy the caption even if Telegram is unavailable.

#### Scenario: Dashboard lists ready drafts
- **WHEN** the user visits the dashboard
- **THEN** all drafts with `status = ready` are listed with thumbnail, caption preview, audience label, and generation date

#### Scenario: User marks draft as published
- **WHEN** the user clicks "Publicado" on a draft
- **THEN** the draft status updates to `published` and it is moved out of the active queue
