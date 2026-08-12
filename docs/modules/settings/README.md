# Settings Module

## Overview

User preferences and application settings.

## Key Actions

### UpdateUserSettings
Update user preferences.

## Settings Structure

```json
{
  "experience": {
    "autoplay_trailers": true
  },
  "appearance": {
    "theme": "dark"
  }
}
```

## Available Settings

### Experience
- `autoplay_trailers` — Auto-play trailers in detail pages

### Appearance
- `theme` — 'dark' or 'light'

## API Endpoints

- `PATCH /api/user/settings` — Update settings

## Persistence

Settings are stored in `users.settings` (JSON) and returned with user data.

## See Also

- [User](../user/README.md) — User data and auth
