# Watchlist Module

## Overview

User watchlists for tracking movies and series to watch.

## Key Actions

### AddToWatchlist
Add media to user's watchlist.

### RemoveFromWatchlist
Remove media from watchlist.

### UpdateWatchlistStatus
Update viewing status (watch-later, watching, completed).

### ListWatchlist
Get user's watchlist with filtering/sorting.

## Statuses

- `watch-later` — Plan to watch
- `watching` — Currently watching
- `completed` — Finished watching

## Models

### Watchlist
- `uuid` — Unique identifier
- `user_id` — Owner
- `tmdb_id` — TMDB media ID
- `media_type` — 'movie' or 'series'
- `status` — Current status
- `title` — Cached title
- `poster_path` — Cached poster
- `vote_average` — Cached rating

## API Endpoints

- `GET /api/watchlist` — List with filters
- `POST /api/watchlist` — Add item
- `PATCH /api/watchlist/{uuid}` — Update status
- `DELETE /api/watchlist/{uuid}` — Remove item

## Filters

- `status` — Filter by status
- `media_type` — Filter by type (movie/tv)
- `search` — Search by title

## See Also

- [Custom Lists](../custom-lists/README.md) — User-created lists
