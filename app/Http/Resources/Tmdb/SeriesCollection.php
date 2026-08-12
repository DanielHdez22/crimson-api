<?php

namespace App\Http\Resources\Tmdb;

use App\DataObjects\Tmdb\SeriesData;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class SeriesCollection extends ResourceCollection
{
    public $collects = SeriesResource::class;

    private int $page;

    private int $totalPages;

    private int $totalResults;

    public static function fromTmdb(array $response): static
    {
        $items = collect($response['results'])->map(fn ($item) => SeriesData::from($item));
        $instance = new static($items);
        $instance->page = $response['page'];
        $instance->totalPages = $response['total_pages'];
        $instance->totalResults = $response['total_results'];

        return $instance;
    }

    public function toArray(Request $request): array
    {
        return [
            'page'          => $this->page,
            'results'       => $this->collection,
            'total_pages'   => $this->totalPages,
            'total_results' => $this->totalResults,
        ];
    }
}
