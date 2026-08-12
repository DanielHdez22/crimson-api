<?php

namespace App\Actions\Abstracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\QueryBuilder;

abstract class FilterableAction
{
    public function __construct(private ?int $perPage = null) {}

    abstract protected function getBaseQuery(): Builder;

    abstract protected function applySorting(QueryBuilder $builder): void;

    abstract protected function applyFilters(QueryBuilder $builder): void;

    protected function buildQuery(?string $search = null): LengthAwarePaginator
    {
        $query = $this->getBaseQuery();
        $builder = QueryBuilder::for($query);

        $this->applySorting($builder);
        $this->applyFilters($builder);

        if ($search) {
            $this->applySearch($builder, $search);
        }

        return $builder->paginate($this->getPerPage())->withQueryString();
    }

    protected function applySearch(QueryBuilder $builder, string $search): void
    {
        // Override this method if search is needed
    }

    protected function getPerPage(): int
    {
        return $this->perPage ?? request()->integer('per_page', 24);
    }
}
