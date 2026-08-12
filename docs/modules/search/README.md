# Search Module

## Overview

Full-text global search across movies, series, and local content.

## Key Actions

### SearchMedia
Full-text search with optional type filtering.

```php
$results = SearchMedia::dispatch($user, 'inception', page: 1);
```

## Search Strategy

Uses `nicolaslopezj/searchable` trait on models:
- Full-text search on title, overview
- Weighted by relevance
- Paginated results

## API Endpoints

- `GET /api/search?q=query&type=movie&page=1`

## Query Parameters

- `q` — Search term (required)
- `type` — 'movie', 'tv' (optional)
- `page` — Pagination

## Response

```json
{
  "data": [
    {
      "id": 550,
      "title": "Fight Club",
      "media_type": "movie",
      "vote_average": 8.8,
      "poster_path": "/..."
    }
  ]
}
```

## See Also

- [Movies](../movies/README.md)
- [Series](../series/README.md)
