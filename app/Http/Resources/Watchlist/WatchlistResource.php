<?php

namespace App\Http\Resources\Watchlist;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WatchlistResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid'         => $this->uuid,
            'tmdb_id'      => $this->tmdb_id,
            'media_type'   => $this->media_type,
            'status'       => $this->status,
            'title'        => $this->libraryItem?->title,
            'poster_path'  => $this->libraryItem?->poster_path,
            'vote_average' => $this->libraryItem?->vote_average,
            'created_at'   => $this->created_at,
            'updated_at'   => $this->updated_at,
        ];
    }
}
