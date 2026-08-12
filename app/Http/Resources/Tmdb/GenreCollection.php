<?php

namespace App\Http\Resources\Tmdb;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class GenreCollection extends ResourceCollection
{
    public $collects = GenreResource::class;

    public static function fromTmdb(array $response): static
    {
        $items = collect($response['genres']);

        return new static($items);
    }

    public function toArray(Request $request): array
    {
        return [
            'genres' => $this->collection,
        ];
    }
}
