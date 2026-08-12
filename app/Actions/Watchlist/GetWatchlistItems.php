<?php

namespace App\Actions\Watchlist;

use App\Actions\Abstracts\FilterableAction;
use App\Http\QueryBuilders\Filters\GenreIdsFilter;
use App\Models\Profile;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class GetWatchlistItems extends FilterableAction
{
    private ?Profile $profile = null;

    public function setProfile(Profile $profile): self
    {
        $this->profile = $profile;

        return $this;
    }

    public function execute(?string $search = null): LengthAwarePaginator
    {
        return $this->buildQuery($search);
    }

    protected function getBaseQuery(): Builder
    {
        return $this->profile->watchlists()
            ->join('library_items', 'watchlists.library_items_id', '=', 'library_items.id')
            ->with('libraryItem')
            ->getQuery();
    }

    protected function applySorting(QueryBuilder $builder): void
    {
        $builder
            ->allowedSorts(
                AllowedSort::field('created_at', 'watchlists.created_at'),
                AllowedSort::field('title', 'library_items.title'),
                AllowedSort::field('vote_average', 'library_items.vote_average')
            )
            ->defaultSort('-watchlists.created_at');
    }

    protected function applyFilters(QueryBuilder $builder): void
    {
        $builder->allowedFilters(
            'status',
            'media_type',
            AllowedFilter::custom('genre_ids', new GenreIdsFilter)
        );
    }

    protected function applySearch(QueryBuilder $builder, string $search): void
    {
        $builder->search($search);
    }
}
