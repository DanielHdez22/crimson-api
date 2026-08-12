# Movies Module

## Overview

Movie discovery, filtering, and detailed information from TMDB and local database.

## Structure

```
app/
├── Http/Controllers/Api/MovieController.php
├── Actions/Movies/
│   ├── DiscoverMovies.php
│   ├── GetMovieGenres.php
│   ├── GetMovieDetails.php
│   ├── FetchTrendingMovies.php
│   ├── FetchPopularMovies.php
│   ├── FetchNowPlayingMovies.php
│   └── FetchTopRatedMovies.php
├── Http/Resources/Api/MovieResource.php
├── Models/Movie.php
└── DataObjects/Tmdb/MovieData.php

routes/api/movies.php
```

## Models

**Movie Model:**
- `tmdb_id` — TMDB identifier
- `title` — Movie title
- `overview` — Full description
- `vote_average` — Rating (0-10)
- `vote_count` — Number of votes
- `release_date` — Release date
- `runtime` — Duration in minutes
- `poster_path` — TMDB poster image path
- `backdrop_path` — TMDB backdrop image path

**Relationships:**
- Belongs to many `Genre`
- Has many `Review` (local)
- Cached credits and videos from TMDB

## Key Actions

### DiscoverMovies
Discover movies with filtering and sorting.

```php
$movies = DiscoverMovies::dispatch([
    'page' => 1,
    'genres' => [28, 12],  // Action, Adventure
    'sort_by' => 'popularity.desc',
]);
```

### GetMovieDetails
Fetch full movie detail from TMDB with credits, videos, watch providers.

```php
$detail = GetMovieDetails::dispatch(550); // Fight Club
```

### FetchTrendingMovies
Get trending movies (daily).

```php
$trending = FetchTrendingMovies::dispatch(page: 1);
```

## API Endpoints

- `GET /api/movies/trending` — Trending movies
- `GET /api/movies/{id}` — Movie detail
- `GET /api/movies/discover` — Discover with filters
- `GET /api/movies/genres` — Available genres

## Integration

Movies are displayed in:
- Home page (hero + carousels)
- Search results
- Watchlist (add/remove)
- Custom lists
- Continue watching (if available locally)

## Data Flow

```
TMDB API
  ↓
DiscoverMovies Action
  ↓
MovieData DTO (serialization)
  ↓
MovieResource (API response)
  ↓
Frontend
```

## Caching

TMDB responses are cached for performance:
- Trending: 1 hour
- Details: 24 hours
- Genres: 7 days

## See Also

- [Library](../library/README.md) — Local file streaming
- [Watchlist](../watchlist/README.md) — User watchlists
- [Search](../search/README.md) — Movie search
