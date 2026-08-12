<?php

namespace App\Http\Resources\Library;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LibraryItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid'             => $this->uuid,
            'tmdb_id'          => $this->tmdb_id,
            'media_type'       => $this->media_type,
            'folder_path'      => $this->folder_path,
            'disk_id'          => $this->disk_id,
            'match_confidence' => $this->match_confidence,
            'title'            => $this->title,
            'poster_path'      => $this->poster_path,
            'backdrop_path'    => $this->backdrop_path,
            'overview'         => $this->overview,
            'vote_average'     => $this->vote_average,
            'genre_names'      => $this->genre_names,
            'created_at'       => $this->created_at,
            'updated_at'       => $this->updated_at,
        ];
    }
}
