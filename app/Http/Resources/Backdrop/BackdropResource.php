<?php

namespace App\Http\Resources\Backdrop;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BackdropResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'tmdb_id'       => $this->resource['id'],
            'title'         => $this->resource['title'],
            'media_type'    => $this->resource['media_type'] ?? null,
            'backdrop_path' => $this->resource['backdrop_path'],
            'release_date'  => $this->resource['release_date'] ?? null,
            'vote_average'  => (float) $this->resource['vote_average'] ?: null,
            'overview'      => $this->resource['overview'] ?? null,
            'genre_names'   => $this->resource['genre_names'] ?? [],
        ];
    }
}
