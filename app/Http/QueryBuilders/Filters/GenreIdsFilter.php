<?php

namespace App\Http\QueryBuilders\Filters;

use App\Enums\TmdbGenre;
use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Filters\Filter;

class GenreIdsFilter implements Filter
{
    /**
     * Assumes `library_items` is already reachable on the query — either as the
     * base table (Library) or already joined by the caller's getBaseQuery() (Watchlist).
     * Joining it here too would produce a "Not unique table/alias" SQL error.
     */
    public function __invoke(Builder $query, mixed $value, string $property): void
    {
        $ids = is_array($value) ? $value : [$value];

        foreach ($ids as $id) {
            $genreName = TmdbGenre::getNameById((int) $id);
            if ($genreName) {
                $query->whereRaw('JSON_CONTAINS(library_items.genre_names, ?)', [json_encode($genreName)]);
            }
        }
    }
}
