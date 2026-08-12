<?php

namespace App\Actions\User;

use App\Actions\Abstracts\FilterableAction;
use App\Models\Profile;
use App\Models\UserProgress;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class GetContinueWatchingItems extends FilterableAction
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
        return UserProgress::where('profile_id', $this->profile->id)
            ->with('libraryItem')
            ->whereRaw('duration > 0 AND (`current_time` / duration) > 0.05 AND (`current_time` / duration) < 0.95')
            ->distinct('library_item_uuid');
    }

    protected function applySorting(QueryBuilder $builder): void
    {
        $builder
            ->allowedSorts(
                AllowedSort::field('updated_at'),
                AllowedSort::field('created_at'),
                AllowedSort::field('progress', 'current_time')
            )
            ->defaultSort('-updated_at');
    }

    protected function applyFilters(QueryBuilder $builder): void
    {
        $builder->allowedFilters(
            'media_type'
        );
    }

    protected function applySearch(QueryBuilder $builder, string $search): void
    {
        $builder->whereHas('libraryItem', function (Builder $query) use ($search) {
            $query->where('title', 'like', "%{$search}%");
        });
    }
}
