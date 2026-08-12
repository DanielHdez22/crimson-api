# User Module

## Overview

User authentication, settings, progress tracking, and profile management.

## Key Models

### User
- `name` — User name
- `email` — Email address
- `password` — Hashed password
- `settings` — JSON user preferences
- `created_at` / `updated_at` — Timestamps

### UserProgress
- `user_id` — User reference
- `item_uuid` — Library item
- `progress_ratio` — 0.0 to 1.0
- `season` / `episode` — Current position (series)
- `last_watched_at` — When last updated

## Key Actions

### SaveUserProgress
Update playback progress for an item.

### GetItemProgress
Get current progress for a specific item.

### GetContinueWatchingItems
Get recently watched items to resume.

### UpdateUserSettings
Update user preferences (autoplay, etc.).

## API Endpoints

- `GET /api/user` — Current user
- `GET /api/user/continue-watching` — Resume watching list
- `POST /api/user/progress` — Save progress
- `PATCH /api/user/settings` — Update settings

## Settings Structure

```json
{
  "experience": {
    "autoplay_trailers": true
  }
}
```

## See Also

- [Library](../library/README.md) — Streaming
- [Watchlist](../watchlist/README.md) — User lists
