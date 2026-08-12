# Series Module

## Overview

TV series discovery, season/episode management, and streaming from local files.

## Structure

```
app/
├── Actions/Series/
│   ├── GetSeriesDetails.php
│   ├── GetSeasonDetails.php
│   └── FetchTrendingSeries.php
├── Http/Resources/Api/SeriesResource.php
└── Models/
    ├── Series.php
    ├── Season.php
    └── Episode.php
```

## Key Actions

### GetSeriesDetails
Fetch complete series with all seasons, cast, videos.

### GetSeasonDetails
Fetch specific season with all episodes.

### FetchTrendingSeries
Get trending series (daily/weekly).

## API Endpoints

- `GET /api/series/trending` — Trending series
- `GET /api/series/{id}` — Series detail
- `GET /api/series/{id}/season/{number}` — Season detail

## Episode Model

- `season_number` — Season number
- `episode_number` — Episode number
- `name` — Episode title
- `overview` — Description
- `air_date` — Air date
- `runtime` — Duration
- `vote_average` — Rating

## Integration

Series integrate with:
- Library (for local episode files)
- Watchlist (track viewing status)
- User progress (resume watching)

## See Also

- [Library](../library/README.md) — Episode streaming
- [User Progress](../user/README.md) — Resume watching
