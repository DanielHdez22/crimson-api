# Trending Module

## Overview

Real-time trending rankings for movies and series.

## Key Actions

### FetchTrendingMovies
Get trending movies for specified window (day/week).

### FetchTrendingSeries
Get trending series for specified window.

## Windows

- `day` — Last 24 hours
- `week` — Last 7 days

## API Endpoints

- `GET /api/trending/day?page=1` — Daily trending
- `GET /api/trending/week?page=1` — Weekly trending

## Data Cached

- Updated every hour
- Reduces TMDB API calls
- Serves historical data on failure

## See Also

- [Movies](../movies/README.md)
- [Series](../series/README.md)
