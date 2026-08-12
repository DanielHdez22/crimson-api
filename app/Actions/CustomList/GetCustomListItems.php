<?php

namespace App\Actions\CustomList;

use App\Actions\Abstracts\FilterableAction;
use App\Http\QueryBuilders\Filters\GenreIdsFilter;
use App\Models\CustomList;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class GetCustomListItems extends FilterableAction
{
    private ?CustomList $customList = null;

    public function setCustomList(CustomList $customList): self
    {
        $this->customList = $customList;

        return $this;
    }

    public function execute(?string $search = null): LengthAwarePaginator
    {
        return $this->buildQuery($search);
    }

    protected function getBaseQuery(): Builder
    {
        return $this->customList->items()->getQuery();
    }

    protected function applySorting(QueryBuilder $builder): void
    {
        $builder
            ->allowedSorts(
                AllowedSort::field('created_at', 'custom_list_items.created_at'),
                AllowedSort::field('title', 'library_items.title'),
                AllowedSort::field('vote_average', 'library_items.vote_average')
            )
            ->defaultSort('-custom_list_items.created_at');
    }

    protected function applyFilters(QueryBuilder $builder): void
    {
        $builder->allowedFilters(
            'media_type',
            AllowedFilter::custom('genre_ids', new GenreIdsFilter)
        );
    }

    protected function applySearch(QueryBuilder $builder, string $search): void
    {
        $builder->where('library_items.title', 'like', "%{$search}%");
    }
}
