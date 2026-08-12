# Examples — Implementation Guides

## Creating a Complete CRUD Feature

This guide walks you through creating a new feature from scratch, using `CustomList` as the example.

### Step 1: Create the Model

```php
// app/Models/CustomList.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CustomList extends Model
{
    protected $fillable = ['user_id', 'name', 'description', 'color', 'is_public'];
    protected $casts = ['is_public' => 'boolean'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(
            Media::class,
            'custom_list_items',
            'custom_list_id',
            'media_id'
        );
    }

    public function scopeForUser($query, User $user)
    {
        return $query->where('user_id', $user->id);
    }
}
```

### Step 2: Create Database Migration

```bash
./vendor/bin/sail artisan make:migration create_custom_lists_table
```

```php
// database/migrations/YYYY_MM_DD_HHMMSS_create_custom_lists_table.php
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_lists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('color', 7)->default('#FF6B6B'); // hex color
            $table->boolean('is_public')->default(false);
            $table->timestamps();

            $table->unique(['user_id', 'name']);
            $table->index('user_id');
        });

        Schema::create('custom_list_items', function (Blueprint $table) {
            $table->foreignId('custom_list_id')->constrained()->cascadeOnDelete();
            $table->foreignId('media_id')->constrained();
            $table->primary(['custom_list_id', 'media_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_list_items');
        Schema::dropIfExists('custom_lists');
    }
};
```

### Step 3: Create FormRequest

```php
// app/Http/Requests/CustomList/StoreCustomListRequest.php
<?php

namespace App\Http\Requests\CustomList;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:custom_lists,name,null,id,user_id,' . auth()->id(),
            'description' => 'nullable|string|max:1000',
            'color' => 'nullable|regex:/^#[0-9A-F]{6}$/i',
            'is_public' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'You already have a list with this name.',
            'color.regex' => 'Color must be a valid hex code (e.g., #FF6B6B).',
        ];
    }
}
```

### Step 4: Create JsonResource

```php
// app/Http/Resources/CustomListResource.php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'color' => $this->color,
            'is_public' => $this->is_public,
            'item_count' => $this->items_count ?? $this->items()->count(),
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ],
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
```

### Step 5: Create Actions

```php
// app/Actions/CustomList/CreateCustomList.php
<?php

namespace App\Actions\CustomList;

use App\Models\CustomList;
use App\Models\User;

class CreateCustomList
{
    public function execute(User $user, array $data): CustomList
    {
        return CustomList::create([
            'user_id' => $user->id,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'color' => $data['color'] ?? '#FF6B6B',
            'is_public' => $data['is_public'] ?? false,
        ]);
    }
}

// app/Actions/CustomList/UpdateCustomList.php
class UpdateCustomList
{
    public function execute(CustomList $list, array $data): CustomList
    {
        $list->update($data);
        return $list;
    }
}

// app/Actions/CustomList/DeleteCustomList.php
class DeleteCustomList
{
    public function execute(CustomList $list): bool
    {
        return $list->delete();
    }
}

// app/Actions/CustomList/ListCustomLists.php
class ListCustomLists
{
    public function execute(User $user)
    {
        return CustomList::forUser($user)
            ->withCount('items')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
    }
}
```

### Step 6: Create Controller

```php
// app/Http/Controllers/Api/CustomListController.php
<?php

namespace App\Http\Controllers\Api;

use App\Actions\CustomList\CreateCustomList;
use App\Actions\CustomList\DeleteCustomList;
use App\Actions\CustomList\ListCustomLists;
use App\Actions\CustomList\UpdateCustomList;
use App\Http\Requests\CustomList\StoreCustomListRequest;
use App\Http\Resources\CustomListResource;
use App\Models\CustomList;
use Illuminate\Http\Request;

class CustomListController extends Controller
{
    public function __construct(
        private CreateCustomList $create,
        private UpdateCustomList $update,
        private DeleteCustomList $delete,
        private ListCustomLists $list,
    ) {}

    public function index(Request $request)
    {
        $lists = $this->list->execute($request->user());
        return CustomListResource::collection($lists);
    }

    public function store(StoreCustomListRequest $request)
    {
        $list = $this->create->execute(
            $request->user(),
            $request->validated()
        );

        return CustomListResource::make($list)
            ->response()
            ->setStatusCode(201);
    }

    public function show(CustomList $list)
    {
        // Load items count
        $list->loadCount('items');
        return CustomListResource::make($list);
    }

    public function update(CustomList $list, StoreCustomListRequest $request)
    {
        $this->authorize('update', $list);
        $updated = $this->update->execute($list, $request->validated());
        return CustomListResource::make($updated);
    }

    public function destroy(CustomList $list)
    {
        $this->authorize('delete', $list);
        $this->delete->execute($list);
        return response()->noContent();
    }
}
```

### Step 7: Create Policy

```php
// app/Policies/CustomListPolicy.php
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

### Step 8: Register Routes

```php
// routes/api/custom-lists.php
<?php

use App\Http\Controllers\Api\CustomListController;

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('custom-lists', CustomListController::class);
});
```

### Step 9: Load Routes

```php
// routes/api.php
Route::prefix('api')->group(function () {
    require 'routes/api/custom-lists.php';
    // ... other routes
});
```

### Step 10: Run Migration

```bash
./vendor/bin/sail artisan migrate
```

---

## Creating a TMDB Integration Endpoint

### Step 1: Create Saloon Request

```php
// app/Http/Integrations/Tmdb/Requests/Movies/GetTrendingMoviesRequest.php
<?php

namespace App\Http\Integrations\Tmdb\Requests\Movies;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetTrendingMoviesRequest extends Request
{
    protected Method $method = Method::GET;
    protected int $page = 1;

    public function __construct(int $page = 1)
    {
        $this->page = $page;
    }

    public function resolveEndpoint(): string
    {
        return '/trending/movie/day';
    }

    public function defaultQuery(): array
    {
        return [
            'language' => 'en-US',
            'page' => $this->page,
        ];
    }
}
```

### Step 2: Create DataObject (DTO)

```php
// app/DataObjects/Tmdb/MovieDataObject.php
<?php

namespace App\DataObjects\Tmdb;

use Spatie\LaravelData\Data;

class MovieDataObject extends Data
{
    public function __construct(
        public int $id,
        public string $title,
        public string|null $overview,
        public float $vote_average,
        public string|null $poster_path,
        public string|null $backdrop_path,
        public string $release_date,
    ) {}
}
```

### Step 3: Create Action

```php
// app/Actions/Movies/FetchTrendingMovies.php
<?php

namespace App\Actions\Movies;

use App\DataObjects\Tmdb\MovieDataObject;
use App\Http\Integrations\Tmdb\TmdbConnector;
use App\Http\Integrations\Tmdb\Requests\Movies\GetTrendingMoviesRequest;
use Illuminate\Support\Collection;

class FetchTrendingMovies
{
    public function execute(int $page = 1): Collection
    {
        $connector = new TmdbConnector();
        $response = $connector->send(new GetTrendingMoviesRequest($page));
        
        return MovieDataObject::collection($response->json('results'));
    }
}
```

### Step 4: Create Resource

```php
// app/Http/Resources/Api/MovieResource.php
<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class MovieResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'overview' => $this->overview,
            'vote_average' => $this->vote_average,
            'poster' => "https://image.tmdb.org/t/p/w300{$this->poster_path}",
            'backdrop' => "https://image.tmdb.org/t/p/w780{$this->backdrop_path}",
            'release_date' => $this->release_date,
        ];
    }
}
```

### Step 5: Create Controller Method

```php
// app/Http/Controllers/Api/MovieController.php
public function trending(Request $request)
{
    $page = $request->input('page', 1);
    $movies = FetchTrendingMovies::dispatch($page);
    
    return MovieResource::collection($movies);
}
```

### Step 6: Register Route

```php
// routes/api/movies.php
Route::get('movies/trending', [MovieController::class, 'trending']);
```

---

## Creating a Searchable Feature

### Step 1: Add SearchableTrait to Model

```php
// app/Models/Watchlist.php
<?php

namespace App\Models;

use Nicolaslopezj\Searchable\SearchableTrait;

class Watchlist extends Model
{
    use SearchableTrait;

    protected $searchable = [
        'columns' => [
            'title' => 10,           // Weight = 10
            'description' => 5,
        ],
        'joins' => [
            'users' => ['watchlists.user_id', 'users.id'],
        ],
    ];
}
```

### Step 2: Create SearchAction

```php
// app/Actions/Search/SearchMedia.php
<?php

namespace App\Actions\Search;

use App\Models\Media;
use Illuminate\Pagination\LengthAwarePaginator;

class SearchMedia
{
    public function execute(User $user, string $query, int $page = 1): LengthAwarePaginator
    {
        return Media::search($query)
            ->paginate(20, 'page', $page);
    }
}
```

### Step 3: Create Controller

```php
// app/Http/Controllers/Api/SearchController.php
public function index(SearchRequest $request)
{
    $results = SearchMedia::dispatch(
        $request->user(),
        $request->input('q'),
        $request->input('page', 1)
    );

    return MediaResource::collection($results);
}
```

---

## Error Handling Example

### Proper Error Handling

```php
// ✅ Correct — exceptions bubble up, handled by middleware
class MovieController extends Controller
{
    public function show(int $id)
    {
        // If not found, abort(404) is automatic via implicit binding
        $movie = Movie::findOrFail($id); // throws ModelNotFoundException
        return MovieResource::make($movie);
    }
}

// Exception handler catches it and returns 404 JSON response
// (Laravel handles this automatically in API mode)
```

### Custom Error Response

```php
// app/Exceptions/Handler.php
public function register(): void
{
    $this->renderable(function (ModelNotFoundException $e, $request) {
        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Not found.',
                'status' => 404,
            ], 404);
        }
    });

    $this->renderable(function (AuthorizationException $e, $request) {
        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Not authorized.',
                'status' => 403,
            ], 403);
        }
    });
}
```

---

## Testing Example

```php
// tests/Feature/CustomListTest.php
<?php

namespace Tests\Feature;

use App\Models\CustomList;
use App\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TestCase;

class CustomListTest extends TestCase
{
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    #[Test]
    public function can_create_custom_list(): void
    {
        $response = $this->actingAs($this->user)
            ->postJson('/api/custom-lists', [
                'name' => 'My Favorites',
                'description' => 'My favorite movies',
                'color' => '#FF6B6B',
            ]);

        expect($response)
            ->toHaveStatus(201)
            ->json('data', function (AssertableJson $json) {
                $json->where('name', 'My Favorites')
                    ->where('color', '#FF6B6B')
                    ->has('id')
                    ->has('created_at');
            });
    }

    #[Test]
    public function cannot_create_duplicate_list_name(): void
    {
        CustomList::factory()->for($this->user)->create(['name' => 'Favorites']);

        $response = $this->actingAs($this->user)
            ->postJson('/api/custom-lists', [
                'name' => 'Favorites',
            ]);

        expect($response)
            ->toHaveStatus(422)
            ->json('errors.name.0', 'You already have a list with this name.');
    }

    #[Test]
    public function only_owner_can_update_list(): void
    {
        $otherUser = User::factory()->create();
        $list = CustomList::factory()->for($this->user)->create();

        $response = $this->actingAs($otherUser)
            ->patchJson("/api/custom-lists/{$list->id}", [
                'name' => 'Hacked!',
            ]);

        expect($response)->toHaveStatus(403);
    }

    #[Test]
    public function can_delete_own_list(): void
    {
        $list = CustomList::factory()->for($this->user)->create();

        $response = $this->actingAs($this->user)
            ->deleteJson("/api/custom-lists/{$list->id}");

        expect($response)->toHaveStatus(204);
        expect(CustomList::find($list->id))->toBeNull();
    }
}
```
