<?php

namespace App\Http\Resources\CustomList;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomListItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid'         => $this->uuid,
            'tmdb_id'      => $this->tmdb_id,
            'media_type'   => $this->media_type,
            'title'        => $this->title,
            'poster_path'  => $this->poster_path,
            'vote_average' => $this->vote_average,
            'genre_names'  => $this->genre_names ?? [],
            'created_at'   => $this->pivot?->created_at,
        ];
    }
}
