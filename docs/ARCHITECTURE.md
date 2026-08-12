# Architecture — Backend Structure

## Overview

Crimson API is a Laravel 13 backend built on a layered architecture that separates concerns across Routes, Controllers, Actions, Models, and Data Objects.

## Directory Structure

```
app/
├── Http/
│   ├── Controllers/           — Request routing and response
│   │   ├── AuthController.php
│   │   ├── UserController.php
│   │   ├── MoviesController.php
│   │   ├── SeriesController.php
│   │   ├── SearchController.php
│   │   ├── TrendingController.php
│   │   ├── LibraryController.php
│   │   ├── WatchlistController.php
│   │   ├── CustomListsController.php
│   │   ├── SettingsController.php
│   │   └── PersonController.php
│   └── Middleware/            — Request middleware
│       ├── VerifyCsrfToken.php
│       └── EnsureActiveProfile.php
│
├── Models/                     — Eloquent models (data layer)
│   ├── User.php
│   ├── Profile.php
│   ├── LibraryItem.php
│   ├── UserProgress.php
│   ├── Watchlist.php
│   ├── CustomList.php
│   ├── Media.php               — Cached TMDB media
│   └── Policies/               — Authorization policies
│       └── CustomListPolicy.php
│
├── Actions/                    — Business logic (encapsulated actions)
│   ├── Backdrop/
│   │   └── BuildBackdropFeed.php
│   ├── Movies/
│   │   ├── GetMovieGenres.php
│   │   ├── FetchTopRatedMovies.php
│   │   ├── FetchTrendingMovies.php
│   │   ├── DiscoverMovies.php
│   │   ├── FetchUpcomingMovies.php
│   │   ├── GetMovieDetails.php
│   │   └── FetchNowPlayingMovies.php
│   ├── Series/
│   │   ├── GetSeriesGenres.php
│   │   ├── GetSeriesDetails.php
│   │   ├── GetSeasonDetails.php
│   │   └── FetchTrendingSeries.php
│   ├── Library/
│   │   ├── StreamEpisodeFile.php
│   │   ├── ListEpisodeFiles.php
│   │   ├── StreamSubtitleTrack.php
│   │   ├── ScanLibrary.php
│   │   ├── MatchFolderToTmdb.php
│   │   ├── ListMediaTracks.php
│   │   ├── StreamAudioTrack.php
│   │   └── CheckLibraryItemAvailability.php
│   ├── User/
│   │   ├── UpdateUser.php
│   │   ├── SaveUserProgress.php
│   │   ├── GetContinueWatchingItems.php
│   │   ├── CreateUser.php
│   │   └── GetItemProgress.php
│   ├── Search/
│   │   └── SearchMedia.php
│   ├── Watchlist/
│   │   ├── AddToWatchlist.php
│   │   ├── RemoveFromWatchlist.php
│   │   └── UpdateWatchlistStatus.php
│   ├── CustomLists/
│   │   ├── CreateCustomList.php
│   │   ├── AddToCustomList.php
│   │   └── RemoveFromCustomList.php
│   └── Settings/
│       └── UpdateUserSettings.php
│
├── DataObjects/                — Data serialization (DTO)
│   ├── Library/
│   │   └── EpisodeFileData.php
│   ├── User/
│   │   ├── AppearanceSettings.php
│   │   ├── ExperienceSettings.php
│   │   ├── ContentSettings.php
│   │   └── UserSettings.php
│   ├── Tmdb/
│   │   ├── SeasonData.php
│   │   ├── MediaItemData.php
│   │   ├── EpisodeData.php
│   │   ├── SeriesData.php
│   │   ├── PersonData.php
│   │   └── MovieData.php
│   ├── Profile/
│   │   ├── ProfileSettings.php
│   │   └── ProfileData.php
│   └── Watchlist/
│       └── WatchlistData.php
│
├── Enums/
│   └── TmdbGenre.php           — Genre enum from TMDB
│
├── Providers/
│   ├── AppServiceProvider.php
│   └── TelescopeServiceProvider.php
│
└── Policies/
    └── CustomListPolicy.php    — Authorization rules
```

## Layered Architecture

### Request Flow

```
Frontend
  ↓
Route (routes/api.php or routes/api/*.php)
  ↓
Controller (Http/Controllers)
  ↓
Action (App/Actions)
  ↓
Model (App/Models)
  ↓
Database / External APIs (TMDB)
```

### Response Flow

```
Model
  ↓
DataObject (serialize)
  ↓
Action (transform)
  ↓
Controller (return JSON)
  ↓
Frontend
```

## Layer Responsibilities

### Routes (`routes/api/`)

- Define HTTP endpoints
- Specify HTTP methods (GET, POST, PUT, DELETE)
- Apply route middleware
- Example: `GET /api/movies` → MoviesController@index

### Controllers (`Http/Controllers/`)

- Handle HTTP requests
- Extract parameters from requests
- Call Actions to execute business logic
- Return JSON responses
- Example:
  ```php
  public function index() {
      $movies = DiscoverMovies::dispatch();
      return MovieData::collect($movies);
  }
  ```

### Actions (`Actions/`)

- Encapsulate business logic
- Can be called from controllers or other actions
- Single responsibility
- Stateless (call via static dispatch)
- Example:
  ```php
  class DiscoverMovies {
      public function handle() {
          // Fetch from TMDB or cache
          // Transform data
          // Save to database if needed
          // Return result
      }
  }
  ```

### Models (`Models/`)

- Eloquent ORM models
- Define database tables
- Relationships between models
- Local scopes for queries
- Authorization policies

### DataObjects (`DataObjects/`)

- Serialize models to arrays/JSON
- Transform data for frontend consumption
- Type-safe data structures using Spatie Data
- Handle nested relationships

## Key Patterns

### Action Pattern

Actions encapsulate reusable business logic:

```php
// In Controller
$movies = DiscoverMovies::dispatch([
    'page' => request('page'),
    'genres' => request('genres'),
]);

// In Action
class DiscoverMovies {
    public function __invoke($params = []) {
        return Movie::where('genre', $params['genres'] ?? null)
            ->paginate();
    }
}
```

### DataObject Pattern

Serialize models consistently:

```php
// In Controller
return MovieData::collect($movies);

// Serializes all movies with their relationships
// Types are enforced, frontend gets guaranteed structure
```

### Policy Pattern

Authorization at model level:

```php
// In CustomListPolicy
public function update(User $user, CustomList $list) {
    return $user->id === $list->user_id;
}

// In Controller
$this->authorize('update', $customList);
```

## Database

- **Driver:** MySQL (via Laravel Sail)
- **Migrations:** Database schema with timestamped migrations
- **Seeders:** Database seeding for development

Key tables:
- `users` — User accounts
- `profiles` — User profiles (per user)
- `library_items` — Local media files
- `user_progress` — Playback progress tracking
- `watchlists` — User watchlists
- `custom_lists` — User-created content lists
- `media` — Cached TMDB data

## External APIs

### TMDB (The Movie Database)

- **Client:** Saloon HTTP client
- **Base URL:** `https://api.themoviedb.org/3`
- **Authentication:** API key via environment variable
- **Rate Limit:** Handled via Saloon

### File Streaming

- **Location:** `storage/app/` (local filesystem)
- **Access:** Via `StreamEpisodeFile`, `StreamSubtitleTrack`, `StreamAudioTrack` actions
- **Serving:** Direct file serving or streaming

## Authentication & Authorization

- **Method:** Laravel Sanctum (SPA tokens)
- **Session:** Cookie-based with XSRF tokens
- **Middleware:** `ensure.active.profile` (requires active profile)
- **Policies:** Model-based authorization

## Performance Considerations

- **Caching:** TMDB data cached in `media` table
- **Pagination:** All list endpoints paginated
- **Relationships:** Eager loading via `with()` in models
- **Query Optimization:** Use scopes and indexes

## Error Handling

- Exceptions caught at controller level
- JSON error responses with status codes
- Validation errors return 422 with error details
- 401 for auth failures, 403 for authorization failures
