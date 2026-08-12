<?php

namespace App\Actions\Library;

use App\Actions\Abstracts\FilterableAction;
use App\Http\QueryBuilders\Filters\GenreIdsFilter;
use App\Models\LibraryItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class ListLibraryItems extends FilterableAction
{
    public function execute(?string $search = null): LengthAwarePaginator
    {
        return $this->buildQuery($search);
    }

    protected function getBaseQuery(): Builder
    {
        return LibraryItem::query();
    }

    protected function applySorting(QueryBuilder $builder): void
    {
        $builder
            ->allowedSorts(
                AllowedSort::field('title'),
                AllowedSort::field('vote_average'),
                AllowedSort::field('created_at'),
                AllowedSort::field('match_confidence'),
            )
            ->defaultSort('title');
    }

    protected function applyFilters(QueryBuilder $builder): void
    {
        $builder->allowedFilters(
            'media_type',
            AllowedFilter::custom('genre_ids', new GenreIdsFilter),
        );
    }

    protected function applySearch(QueryBuilder $builder, string $search): void
    {
        $builder->where('title', 'like', "%{$search}%");
    }
}
