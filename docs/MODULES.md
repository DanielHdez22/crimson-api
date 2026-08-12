# Modules — Architecture Patterns

## Module Types

Crimson API is organized around logical modules (Movies, Series, Library, User, etc.). Each module follows consistent patterns across Controllers, Actions, Models, and DataObjects.

## Canonical Module Structure

```
App/
├── Http/Controllers/{Module}Controller.php
├── Actions/{Module}/
│   ├── FetchXXX.php
│   ├── GetXXX.php
│   └── CreateXXX.php
├── Models/{Module}.php
├── DataObjects/{Module}/
│   ├── {Module}Data.php
│   └── {Module}ListData.php (for collections)
└── Policies/{Module}Policy.php (if authorization needed)

routes/api/{module}.php
```

## Controllers Pattern

Controllers handle HTTP requests and delegate to Actions:

```php
<?php

namespace App\Http\Controllers;

use App\Actions\Movies\DiscoverMovies;
use App\DataObjects\Tmdb\MovieData;

class MoviesController extends Controller
{
    public function index()
    {
        $movies = DiscoverMovies::dispatch([
            'page' => request('page', 1),
            'genres' => request('genres'),
        ]);

        return MovieData::collect($movies);
    }

    public function show(int $id)
    {
        $movie = GetMovieDetails::dispatch($id);
        return MovieData::from($movie);
    }
}
```

**Rules:**
- One controller per module
- Delegate business logic to Actions (never put it in the controller)
- Extract request parameters in controller
- Return DataObjects (never return Models directly)

## Actions Pattern

Actions encapsulate business logic and are called from controllers:

```php
<?php

namespace App\Actions\Movies;

use App\Models\Movie;
use Lorisleiva\Actions\Action;

class DiscoverMovies extends Action
{
    public function handle(int $page = 1, array $genres = [])
    {
        return Movie::query()
            ->when(!empty($genres), fn($q) => $q->whereHas('genres', ...))
            ->paginate(per_page: 20);
    }
}
```

**Rules:**
- One action per behavior
- Use `handle()` method
- Can call other actions
- Use Action trait for middleware/authorization
- Return models (controller converts to DataObjects)

## Models Pattern

Eloquent models define schema and relationships:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Series extends Model
{
    protected $fillable = ['tmdb_id', 'name', 'description', ...];

    // Relationships
    public function seasons(): HasMany {
        return $this->hasMany(Season::class);
    }

    // Scopes (reusable queries)
    public function scopePopular($query) {
        return $query->where('vote_count', '>', 100);
    }
}
```

**Rules:**
- Define $fillable (not $guarded)
- Use relationships for all foreign keys
- Use scopes for common queries
- Type-hint relationships
- No business logic (use Actions for that)

## DataObjects Pattern

Serialize models to JSON using Spatie Data:

```php
<?php

namespace App\DataObjects\Tmdb;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Lazy;

class MovieData extends Data
{
    public function __construct(
        public int $id,
        public string $title,
        public string $overview,
        public float $vote_average,
        public ?Lazy $credits = null, // Lazy-load relationships
    ) {}

    public static function collect(mixed $items): array|Lazy {
        return Lazy::create(fn () => 
            parent::collect($items, multiple: true)
        );
    }
}
```

**Rules:**
- Type-hint all properties
- Use Lazy for expensive relationships
- Use `collect()` for lists
- Use `from()` for single objects
- Transform data here (never in controllers)

## Routes Pattern

Routes are modular, one file per module:

```php
// routes/api/movies.php

use App\Http\Controllers\MoviesController;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('movies', [MoviesController::class, 'index']);
    Route::get('movies/{id}', [MoviesController::class, 'show']);
});
```

**Rules:**
- One file per logical module
- Group by auth requirement
- Use resource routes when applicable
- Import from routes/api.php

## Authorization with Policies

Use policies for model-level authorization:

```php
<?php

namespace App\Policies;

use App\Models\CustomList;
use App\Models\User;

class CustomListPolicy
{
    public function update(User $user, CustomList $list): bool
    {
        return $user->id === $list->user_id;
    }

    public function delete(User $user, CustomList $list): bool
    {
        return $user->id === $list->user_id;
    }
}
```

**Usage in Controller:**
```php
$this->authorize('update', $customList);
```

## Module Checklist

When creating a new module:

1. **Create Controller** — routes and request handling
2. **Create Actions** — business logic
3. **Create/Update Models** — schema and relationships
4. **Create DataObjects** — serialization
5. **Create Routes** — HTTP endpoints
6. **Create Policy** — authorization (if needed)
7. **Write Tests** — feature tests for endpoints

## Common Patterns

### Pagination

```php
$items = Item::paginate(20);
return ItemData::collect($items); // Includes pagination metadata
```

### Filtering

```php
$items = Item::query()
    ->when(request('search'), fn($q) => $q->search(request('search')))
    ->when(request('genre_id'), fn($q) => $q->where('genre_id', request('genre_id')))
    ->paginate();
```

### TMDB Integration

```php
use App\Services\TmdbClient;

$tmdbData = TmdbClient::getMovies();
$localData = Movie::updateOrCreate(
    ['tmdb_id' => $tmdbData['id']],
    $tmdbData
);
```

### User Progress Tracking

```php
$user->progress()->firstOrCreate(
    ['item_id' => $id],
    ['progress_ratio' => 0.0]
);

$user->progress()
    ->where('item_id', $id)
    ->update(['progress_ratio' => $ratio]);
```

## Testing Patterns

```php
// tests/Feature/MoviesTest.php

test('can list movies', function () {
    $user = User::factory()->create();
    
    $response = $this->actingAs($user)
        ->getJson('/api/movies');
    
    expect($response)->toHaveStatus(200)
        ->json('data.0.title')->toBeString();
});
```
