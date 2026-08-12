# API Specification — Endpoints Reference

**Base URL:** `http://localhost/api/`

All requests require `Content-Type: application/json` and `Accept: application/json` headers.

## Authentication

### Sanctum SPA Authentication Flow

1. **Get CSRF Cookie:**
   ```
   GET /sanctum/csrf-cookie
   ```
   Response sets `XSRF-TOKEN` in Set-Cookie

2. **Login:**
   ```
   POST /login
   Content-Type: application/json
   
   {
     "email": "user@example.com",
     "password": "password"
   }
   ```
   Response sets session cookie (`LARAVEL_SESSION`)

3. **Use Authenticated Endpoints:**
   ```
   GET /api/user
   Cookie: LARAVEL_SESSION=...
   X-XSRF-TOKEN: ...
   ```

4. **Logout:**
   ```
   POST /logout
   Cookie: LARAVEL_SESSION=...
   X-XSRF-TOKEN: ...
   ```

All authenticated endpoints require the session cookie and XSRF token.

---

## Movies

### List Movies (Trending)
```
GET /api/movies/trending?page=1&per_page=20
```

**Response (200):**
```json
{
  "data": [
    {
      "id": 1,
      "title": "Inception",
      "overview": "A thief...",
      "vote_average": 8.8,
      "poster_path": "/...",
      "backdrop_path": "/...",
      "release_date": "2010-07-16"
    }
  ],
  "links": { "first": "...", "last": "...", "next": "...", "prev": null },
  "meta": { "current_page": 1, "last_page": 5, "total": 100, "per_page": 20 }
}
```

### Get Movie Detail
```
GET /api/movies/{id}
```

**Response (200):**
```json
{
  "data": {
    "id": 1,
    "title": "Inception",
    "overview": "A skilled thief who steals corporate secrets...",
    "vote_average": 8.8,
    "vote_count": 25000,
    "release_date": "2010-07-16",
    "runtime": 148,
    "genres": [
      { "id": 28, "name": "Action" },
      { "id": 12, "name": "Adventure" }
    ],
    "credits": {
      "cast": [
        { "id": 3, "name": "Leonardo DiCaprio", "character": "Dom Cobb" }
      ],
      "crew": [
        { "id": 4, "name": "Christopher Nolan", "job": "Director" }
      ]
    },
    "videos": {
      "results": [
        { "key": "YoHD3HAMwZE", "name": "Official Trailer", "type": "Trailer" }
      ]
    },
    "watch_providers": {
      "results": {
        "US": {
          "flatrate": [
            { "provider_id": 8, "provider_name": "Netflix", "logo_path": "/..." }
          ]
        }
      }
    }
  }
}
```

### Discover Movies (with Filters)
```
GET /api/movies/discover?genres=28&sort_by=popularity.desc&page=1
```

**Query Parameters:**
- `genres` — comma-separated genre IDs
- `sort_by` — popularity.desc, vote_average.desc, release_date.desc
- `page` — pagination
- `per_page` — items per page (default: 20)

---

## Series

### List Series
```
GET /api/series/trending?page=1
```

### Get Series Detail with Seasons
```
GET /api/series/{id}
```

**Response includes:**
- Series info
- Seasons array with episode counts
- Cast and crew
- Similar shows

### Get Season Details
```
GET /api/series/{seriesId}/season/{seasonNumber}
```

**Response:**
```json
{
  "data": {
    "season_number": 1,
    "name": "Season 1",
    "episodes": [
      {
        "id": 1,
        "episode_number": 1,
        "season_number": 1,
        "name": "Pilot",
        "overview": "...",
        "air_date": "2023-01-15",
        "runtime": 42,
        "vote_average": 8.5,
        "still_path": "/..."
      }
    ]
  }
}
```

---

## Library (Local Files)

### List Library Items
```
GET /api/library?type=series&filter[available]=1
Auth required: Yes
```

**Response:**
```json
{
  "data": [
    {
      "uuid": "...",
      "tmdb_id": 1,
      "media_type": "series",
      "title": "Breaking Bad",
      "status": "available",
      "last_checked": "2024-01-15T10:30:00Z"
    }
  ]
}
```

### Check Item Availability
```
GET /api/library/{tmdbId}/availability?media_type=series
```

**Response (200):**
```json
{
  "data": {
    "available": true,
    "episodes": 62,
    "seasons": 5
  }
}
```

### List Episode Files
```
GET /api/library/{itemUuid}/episodes
Auth required: Yes
```

**Response:**
```json
{
  "data": [
    {
      "uuid": "...",
      "title": "S01E01 - Pilot.mkv",
      "season": 1,
      "episode": 1,
      "path": "/media/breaking-bad/s01e01.mkv",
      "duration": 2700,
      "subtitle_tracks": [
        { "index": 0, "language": "eng", "path": "/..." }
      ],
      "audio_tracks": [
        { "index": 0, "language": "eng", "title": "English 5.1" }
      ]
    }
  ]
}
```

### Stream Episode
```
GET /api/library/{itemUuid}/stream/{season}/{episode}
Auth required: Yes
```

Returns video stream (HLS/MP4)

### Stream Subtitle
```
GET /api/library/{itemUuid}/subtitles/{trackIndex}
Auth required: Yes
```

Returns .vtt subtitle file

### Stream Audio Track
```
GET /api/library/{itemUuid}/audio/{trackIndex}
Auth required: Yes
```

Returns audio stream

### Save Progress
```
POST /api/user/progress
Auth required: Yes

{
  "item_uuid": "...",
  "progress_ratio": 0.45,
  "season": 1,
  "episode": 5
}
```

**Response (201):**
```json
{
  "data": {
    "item_uuid": "...",
    "progress_ratio": 0.45,
    "last_watched_at": "2024-01-15T14:30:00Z"
  }
}
```

---

## Watchlist

### List Watchlist
```
GET /api/watchlist?status=watch-later&filter[media_type]=movie&page=1
Auth required: Yes
```

**Response:**
```json
{
  "data": [
    {
      "uuid": "...",
      "tmdb_id": 1,
      "media_type": "movie",
      "title": "Inception",
      "status": "watch-later",
      "poster_path": "/...",
      "vote_average": 8.8,
      "created_at": "2024-01-15T10:30:00Z"
    }
  ]
}
```

### Add to Watchlist
```
POST /api/watchlist
Auth required: Yes

{
  "tmdb_id": 550,
  "media_type": "movie",
  "status": "watch-later"
}
```

**Response (201):**
```json
{
  "data": {
    "uuid": "...",
    "tmdb_id": 550,
    "media_type": "movie",
    "status": "watch-later"
  }
}
```

### Update Watchlist Status
```
PATCH /api/watchlist/{uuid}
Auth required: Yes

{
  "status": "watching"
}
```

**Statuses:** `watch-later`, `watching`, `completed`

### Remove from Watchlist
```
DELETE /api/watchlist/{uuid}
Auth required: Yes
```

**Response (204):** No content

---

## Custom Lists

### List Custom Lists
```
GET /api/custom-lists
Auth required: Yes
```

### Create Custom List
```
POST /api/custom-lists
Auth required: Yes

{
  "name": "My Favorites",
  "description": "Movies I love",
  "color": "#FF6B6B",
  "is_public": false
}
```

**Response (201):**
```json
{
  "data": {
    "id": 1,
    "name": "My Favorites",
    "description": "Movies I love",
    "color": "#FF6B6B",
    "is_public": false,
    "item_count": 0,
    "created_at": "2024-01-15T10:30:00Z"
  }
}
```

### Update Custom List
```
PATCH /api/custom-lists/{id}
Auth required: Yes
Authorization: Must be list owner

{
  "name": "Favorites",
  "color": "#00FF00"
}
```

### Delete Custom List
```
DELETE /api/custom-lists/{id}
Auth required: Yes
Authorization: Must be list owner
```

**Response (204):** No content

### Add Item to Custom List
```
POST /api/custom-lists/{listId}/items
Auth required: Yes
Authorization: Must be list owner

{
  "media_id": 550,
  "media_type": "movie"
}
```

### Remove Item from Custom List
```
DELETE /api/custom-lists/{listId}/items/{itemId}
Auth required: Yes
Authorization: Must be list owner
```

---

## Search

### Global Search
```
GET /api/search?q=inception&type=movie&page=1
```

**Query Parameters:**
- `q` — search query (required)
- `type` — movie, tv (optional)
- `page` — pagination

**Response:**
```json
{
  "data": [
    {
      "id": 27205,
      "title": "Inception",
      "media_type": "movie",
      "vote_average": 8.8,
      "poster_path": "/...",
      "release_date": "2010-07-16"
    }
  ]
}
```

---

## Trending

### Daily Trending
```
GET /api/trending/day?page=1
```

### Weekly Trending
```
GET /api/trending/week?page=1
```

---

## User

### Get Current User
```
GET /api/user
Auth required: Yes
```

**Response:**
```json
{
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "settings": {
      "experience": {
        "autoplay_trailers": true
      }
    },
    "created_at": "2024-01-01T00:00:00Z"
  }
}
```

### Get Continue Watching
```
GET /api/user/continue-watching?limit=10
Auth required: Yes
```

**Response:**
```json
{
  "data": [
    {
      "uuid": "...",
      "title": "Breaking Bad",
      "media_type": "series",
      "season": 2,
      "episode": 5,
      "progress_ratio": 0.65,
      "poster_path": "/...",
      "last_watched_at": "2024-01-15T14:30:00Z"
    }
  ]
}
```

### Update User Settings
```
PATCH /api/user/settings
Auth required: Yes

{
  "experience": {
    "autoplay_trailers": false
  }
}
```

### Update Password
```
POST /api/user/password
Auth required: Yes

{
  "current_password": "oldpass",
  "new_password": "newpass",
  "new_password_confirmation": "newpass"
}
```

**Response (200):**
```json
{
  "message": "Password updated successfully."
}
```

---

## Persons (Actors/Directors)

### Get Person Detail
```
GET /api/person/{id}
```

**Response:**
```json
{
  "data": {
    "id": 3,
    "name": "Leonardo DiCaprio",
    "biography": "...",
    "profile_path": "/...",
    "birthday": "1974-11-11",
    "place_of_birth": "Los Angeles, California, USA",
    "filmography": [
      {
        "id": 550,
        "title": "Fight Club",
        "character": "The Narrator",
        "media_type": "movie"
      }
    ]
  }
}
```

---

## Error Responses

### 422 Validation Error
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email has already been taken."],
    "password": ["The password must be at least 8 characters."]
  }
}
```

### 401 Unauthorized
```json
{
  "message": "Unauthenticated."
}
```

### 403 Forbidden
```json
{
  "message": "This action is unauthorized."
}
```

### 404 Not Found
```json
{
  "message": "Not found."
}
```

### 500 Server Error
```json
{
  "message": "Server error",
  "error": "..."
}
```

---

## Rate Limiting

- Auth endpoints (login, register): 60 requests per minute per IP
- API endpoints: 300 requests per minute per user
- TMDB endpoints: Rate-limited by Saloon's retry logic

---

## Headers

### Required Request Headers

```
Content-Type: application/json
Accept: application/json
```

### Response Headers

```
Content-Type: application/json
Cache-Control: no-cache, private
X-RateLimit-Limit: 300
X-RateLimit-Remaining: 299
X-RateLimit-Reset: 1234567890
```

---

## Data Types

### DateTime Format
ISO 8601: `2024-01-15T10:30:00Z`

### Enum: Media Type
- `movie`
- `tv`

### Enum: Watchlist Status
- `watch-later`
- `watching`
- `completed`

### Image Sizes
- `w300` — Poster in grids
- `w500` — Fallback poster
- `w780` — Backdrops
- `original` — Hero images
