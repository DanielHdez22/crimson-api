# Conventions — Code Standards

## PHP Conventions

### Naming

| Type | Convention | Example |
|---|---|---|
| Classes | PascalCase | `MovieController`, `DiscoverMovies`, `MovieData` |
| Methods | camelCase | `getMovies()`, `addToWatchlist()` |
| Properties | camelCase | `$movieId`, `$userName` |
| Constants | SCREAMING_SNAKE_CASE | `MAX_RESULTS`, `DEFAULT_PAGE_SIZE` |
| Variables | camelCase | `$movies`, `$userId`, `$isActive` |
| Booleans | prefix: `is`, `has`, `should`, `can` | `$isActive`, `$hasPermission`, `$shouldRetry` |

### File & Folder Naming

- **Controllers:** `{Resource}Controller.php` (e.g., `MovieController.php`)
- **Models:** `{Model}.php` (e.g., `Movie.php`)
- **Actions:** `{Verb}{Noun}.php` (e.g., `DiscoverMovies.php`, `AddToWatchlist.php`)
- **Requests:** `{Action}{Request}.php` (e.g., `StoreMovieRequest.php`)
- **Resources:** `{Model}Resource.php` (e.g., `MovieResource.php`)
- **DataObjects:** `{Entity}Data.php` (e.g., `MovieData.php`)
- **Folders:** `lowercase` (e.g., `app/Actions/Movies/`)

### Type Declarations

**Always declare parameter and return types:**

```php
// ✅ Correct
public function store(StoreMovieRequest $request): MovieResource
{
    $movie = $this->action->execute($request->user(), $request->validated());
    return MovieResource::make($movie);
}

// ❌ Incorrect — missing types
public function store($request)
{
    $movie = $this->action->execute($request->user(), $request->validated());
    return MovieResource::make($movie);
}
```

**Nullable types:**

```php
// ✅ Correct
public function findMovie(int $id): ?Movie {
    return Movie::find($id);
}

// Use union for multiple types
public function process(Movie|Series $media): void {
    // ...
}
```

### Access Control

Always declare visibility (`public`, `protected`, `private`):

```php
class MovieController extends Controller
{
    public function __construct(private DiscoverMovies $discover) {}

    public function index(): Response { ... }
    protected function validateRequest(array $data): bool { ... }
    private function transformData(array $data): array { ... }
}
```

**Rules:**
- Classes and methods are `public` by default
- Injected dependencies are `private` properties
- Helper methods are `protected` or `private`

### Comments

Only comment the **WHY**, not the **WHAT**:

```php
// ✅ Good — explains why
public function fetchTrending(int $limit = 10): Collection
{
    // Cache TMDB trending results for 1 hour to reduce API quota usage
    return Cache::remember('trending.movies', 3600, function () {
        return TmdbConnector::get('trending/movie/day');
    });
}

// ❌ Bad — explains what (code is self-explanatory)
public function fetchTrending(int $limit = 10): Collection
{
    // Get trending movies from TMDB
    return TmdbConnector::get('trending/movie/day');
}
```

### Classes & Inheritance

```php
// Actions
class DiscoverMovies
{
    public function execute(array $filters = []): LengthAwarePaginator
    {
        // Business logic here
    }
}

// Controllers
class MovieController extends Controller
{
    public function __construct(private DiscoverMovies $discover) {}

    public function index(): Response { ... }
}

// Models
class Movie extends Model
{
    protected $fillable = ['tmdb_id', 'title', 'description'];
    
    public function seasons(): HasMany {
        return $this->hasMany(Season::class);
    }
}

// DataObjects
class MovieData extends Data
{
    public function __construct(
        public int $id,
        public string $title,
        public string|null $overview,
    ) {}
}
```

## Controller Conventions

### Thin Controllers

Controllers should **ONLY**:
1. Extract request data
2. Validate via FormRequest
3. Call Action (via dependency injection)
4. Return Resource

```php
class MovieController extends Controller
{
    public function __construct(private DiscoverMovies $discover) {}

    public function index(Request $request): Response
    {
        // 1. Extract data
        $page = $request->input('page', 1);
        $genres = $request->input('genres', []);

        // 2. Call action (validation done by FormRequest)
        $movies = $this->discover->execute($page, $genres);

        // 3. Return resource
        return MovieResource::collection($movies)
            ->response()
            ->setStatusCode(200);
    }
}
```

### HTTP Status Codes

| Action | Code | Return |
|---|---|---|
| GET (list or detail) | 200 | `Resource` or `ResourceCollection` |
| POST (create) | 201 | `Resource` with `.response()->setStatusCode(201)` |
| PATCH/PUT (update) | 200 | `Resource` |
| DELETE | 204 | `response()->noContent()` |
| Validation error | 422 | FormRequest throws automatically |
| Not found | 404 | `abort(404)` |
| Unauthorized | 401 | Sanctum middleware |
| Forbidden | 403 | Policy/authorization fails |

## Action Conventions

### Single Responsibility

One action = one operation. Never combine multiple operations in a single action.

```php
// ✅ Good — single operation
class AddToWatchlist
{
    public function execute(User $user, int $tmdbId, string $mediaType): Watchlist
    {
        return Watchlist::create([
            'user_id' => $user->id,
            'tmdb_id' => $tmdbId,
            'media_type' => $mediaType,
        ]);
    }
}

// ❌ Bad — multiple operations
class ManageWatchlist
{
    public function addToWatchlist(...) { /* ... */ }
    public function removeFromWatchlist(...) { /* ... */ }
    public function updateStatus(...) { /* ... */ }
}
```

### Error Handling in Actions

Let exceptions propagate — let the controller or middleware handle them:

```php
// ✅ Good — exceptions bubble up
class CreateCustomList
{
    public function execute(User $user, array $data): CustomList
    {
        // Validation happens in FormRequest, not here
        // If database fails, exception bubbles to error handler
        return CustomList::create([
            'user_id' => $user->id,
            'name' => $data['name'],
            'description' => $data['description'],
        ]);
    }
}

// ❌ Bad — swallowing exceptions
class CreateCustomList
{
    public function execute(User $user, array $data): CustomList|null
    {
        try {
            return CustomList::create([...]);
        } catch (Exception $e) {
            return null; // ❌ Lost error context
        }
    }
}
```

## Model Conventions

### Relationships

Always type-hint relationships:

```php
class Movie extends Model
{
    // ✅ Type-hinted
    public function credits(): HasOne
    {
        return $this->hasOne(Credits::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }
}
```

### Scopes

Use scopes for common queries:

```php
class Movie extends Model
{
    public function scopePopular($query): Builder
    {
        return $query->where('vote_count', '>', 100);
    }

    public function scopeTopRated($query): Builder
    {
        return $query->orderBy('vote_average', 'desc');
    }

    public function scopeByGenre($query, int $genreId): Builder
    {
        return $query->whereHas('genres', fn($q) => $q->where('id', $genreId));
    }
}

// Usage
$movies = Movie::popular()->topRated()->paginate();
```

### Casts

Use Laravel's cast feature for type conversion:

```php
class Watchlist extends Model
{
    protected $casts = [
        'status' => WatchlistStatus::class,  // Cast to enum
        'watched_at' => 'datetime',           // Cast to Carbon
        'is_favorite' => 'boolean',
        'metadata' => 'json',
    ];
}
```

## DataObject Conventions

Use Spatie Data for serialization:

```php
class MovieData extends Data
{
    public function __construct(
        public int $id,
        public string $title,
        public string|null $overview,
        public float $vote_average,
        public ?Lazy $credits = null,  // Lazy-load expensive relationships
    ) {}

    public static function collect(mixed $items): array|Lazy
    {
        return Lazy::create(fn () => parent::collect($items, multiple: true));
    }
}

// Usage
MovieData::from($movie);           // Single
MovieData::collect($movies);       // Collection (lazy-loaded)
```

## Route Conventions

### Route Files

```php
// routes/api/movies.php
use App\Http\Controllers\MovieController;

Route::middleware('auth:sanctum')->group(function () {
    // Resource routes
    Route::apiResource('movies', MovieController::class)->only(['index', 'show']);
    
    // Custom routes
    Route::get('movies/trending', [MovieController::class, 'trending']);
});
```

### Route Loading

```php
// routes/api.php
Route::prefix('api')->group(function () {
    Route::include('routes/api/movies.php');
    Route::include('routes/api/series.php');
    Route::include('routes/api/search.php');
    // ...
});
```

## API Response Format

### Standard Response

```json
{
  "data": {
    "id": 1,
    "title": "Inception",
    "overview": "A thief who steals corporate secrets...",
    "created_at": "2024-01-15T10:30:00Z"
  }
}
```

### Collection Response

```json
{
  "data": [
    { "id": 1, "title": "Inception", ... },
    { "id": 2, "title": "Interstellar", ... }
  ],
  "links": {
    "first": "http://localhost/api/movies?page=1",
    "last": "http://localhost/api/movies?page=5",
    "prev": null,
    "next": "http://localhost/api/movies?page=2"
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 5,
    "per_page": 20,
    "to": 20,
    "total": 100
  }
}
```

### Error Response

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email has already been taken."],
    "password": ["The password must be at least 8 characters."]
  }
}
```

## Validation Conventions

### FormRequests

One FormRequest per feature:

```php
// ✅ Good
class StoreMovieRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'overview' => 'nullable|string',
            'release_date' => 'required|date',
            'genres' => 'required|array|min:1',
            'genres.*' => 'integer|exists:genres,id',
        ];
    }

    public function messages(): array
    {
        return [
            'genres.required' => 'At least one genre is required.',
        ];
    }
}

// Usage in Controller
public function store(StoreMovieRequest $request)
{
    // $request->validated() already contains clean, validated data
    $movie = Movie::create($request->validated());
    return MovieResource::make($movie);
}
```

## Testing Conventions

### Feature Tests

```php
// tests/Feature/MovieTest.php
class MovieTest extends TestCase
{
    #[Test]
    public function can_list_movies(): void
    {
        $user = User::factory()->create();
        $movies = Movie::factory(3)->create();

        $response = $this->actingAs($user)
            ->getJson('/api/movies');

        expect($response)
            ->toHaveStatus(200)
            ->json('data')
            ->toHaveCount(3);
    }

    #[Test]
    public function requires_auth_to_create_watchlist(): void
    {
        $response = $this->postJson('/api/watchlist', [...]);

        expect($response)->toHaveStatus(401);
    }
}
```

## Database Conventions

### Migrations

```php
// database/migrations/YYYY_MM_DD_HHMMSS_create_movies_table.php
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tmdb_id')->unique();
            $table->string('title');
            $table->text('overview')->nullable();
            $table->float('vote_average')->default(0);
            $table->string('poster_path')->nullable();
            $table->string('backdrop_path')->nullable();
            $table->date('release_date')->nullable();
            $table->timestamps();

            $table->index('tmdb_id');
            $table->index('release_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
```

### Seeders

```php
class MovieSeeder extends Seeder
{
    public function run(): void
    {
        Movie::factory(50)->create();
    }
}
```

## Code Style

### Formatting

- **PSR-12** — Laravel's default coding standard
- **Line length:** 120 characters
- **Indentation:** 4 spaces (no tabs)
- **Run Pint:** `./vendor/bin/pint` before committing

### Imports

Group imports in this order:
1. PHP built-ins
2. Laravel classes
3. Package classes
4. App classes

```php
<?php

namespace App\Http\Controllers;

use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Saloon\Contracts\Response;
use App\Actions\Movies\DiscoverMovies;
use App\Http\Resources\MovieResource;
```

### No Code Smells

- **No `dd()` or `dump()`** in committed code
- **No commented-out code** (remove or commit it)
- **No TODO comments without context** (create an issue instead)
- **No magic strings/numbers** (use constants)
- **No deep nesting** (use early returns)

```php
// ✅ Good — early returns
public function process(User $user): bool
{
    if (!$user->isActive()) return false;
    if ($user->isBlocked()) return false;
    
    // Process...
    return true;
}

// ❌ Bad — deep nesting
public function process(User $user): bool
{
    if ($user->isActive()) {
        if (!$user->isBlocked()) {
            // Process...
            return true;
        }
    }
    return false;
}
```

## Git Conventions

### Commit Messages

Use conventional commits format:

```
feat: add movie search endpoint with genre filtering
^--^  ^------------------------------------^
|     Description (present tense, lowercase)
Type

Available types:
  feat     — new feature
  fix      — bug fix
  refactor — code restructuring (no logic change)
  perf     — performance optimization
  test     — test additions or modifications
  docs     — documentation
  chore    — dependencies, tooling, config
  style    — formatting (no logic change)
```

### Branch Naming

```
feature/{kebab-case-description}
bugfix/{kebab-case-description}
docs/{kebab-case-description}
```

Examples:
- `feature/movie-search-filter`
- `bugfix/watchlist-duplication`
- `docs/api-endpoints`

## Security Conventions

### Input Validation

**Always validate at the API boundary** (FormRequest):

```php
// ✅ Correct — validation at entry point
class StoreWatchlistRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'tmdb_id' => 'required|integer',
            'media_type' => 'required|in:movie,tv',
        ];
    }
}

// ❌ Incorrect — trusting user input
public function store(Request $request)
{
    $watchlist = Watchlist::create($request->all());
}
```

### SQL Injection Prevention

Always use parameter binding:

```php
// ✅ Correct — parameter binding
$movies = Movie::where('title', '=', $search)->get();

// ✅ Correct — query builder escapes automatically
$movies = Movie::search($search)->get();

// ❌ Incorrect — string interpolation
$movies = Movie::whereRaw("title LIKE '%$search%'")->get(); // Vulnerable!
```

### Mass Assignment Protection

Always define `$fillable` or `$guarded` on models:

```php
// ✅ Correct
class Watchlist extends Model
{
    protected $fillable = ['user_id', 'tmdb_id', 'media_type', 'status'];
}

// ❌ Incorrect — no mass assignment protection
class Watchlist extends Model
{
    // User could set any attribute, including is_admin, etc.
}
```

### Authorization

Use policies for model-level authorization:

```php
// ✅ Correct — policy-based
$this->authorize('update', $customList);

// ❌ Incorrect — manual checks scattered
if ($customList->user_id !== auth()->id()) {
    abort(403);
}
```

## Documentation Standards

No credentials or sensitive data in code or docs:

- ✅ Use environment variables for tokens
- ✅ Reference ENV vars in documentation
- ✅ Use fictional data in examples
- ❌ No hardcoded API keys
- ❌ No real user credentials
- ❌ No production database credentials
