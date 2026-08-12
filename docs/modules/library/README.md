# Library Module

## Overview

Manage local media files (movies, episodes), streaming, and metadata tracking.

## Key Actions

### ListEpisodeFiles
Get all episode files for a series.

### StreamEpisodeFile
Stream video file to client (HLS or direct).

### StreamSubtitleTrack
Return subtitle file (.vtt format).

### StreamAudioTrack
Return audio stream for specific track.

### ScanLibrary
Scan filesystem for media files and match to TMDB.

### CheckLibraryItemAvailability
Check if item is available locally.

## Models

### LibraryItem
- `uuid` — Unique identifier
- `tmdb_id` — Associated TMDB ID
- `media_type` — 'movie' or 'series'
- `title` — Item title
- `status` — 'available', 'missing'
- `last_checked_at` — Last scan time

### EpisodeFile
- `uuid` — File identifier
- `path` — Filesystem path
- `season` — Season number
- `episode` — Episode number
- `duration` — Video duration (seconds)
- `subtitle_tracks` — Available subtitles
- `audio_tracks` — Available audio tracks

## API Endpoints

- `GET /api/library` — List library items
- `GET /api/library/{uuid}/availability` — Check availability
- `GET /api/library/{uuid}/episodes` — List episode files
- `GET /api/library/{uuid}/stream/{season}/{episode}` — Stream video
- `GET /api/library/{uuid}/subtitles/{index}` — Get subtitles
- `GET /api/library/{uuid}/audio/{index}` — Get audio track

## See Also

- [User Progress](../user/README.md) — Track playback progress
