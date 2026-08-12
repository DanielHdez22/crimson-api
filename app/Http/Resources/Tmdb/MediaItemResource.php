<?php

namespace App\Http\Resources\Tmdb;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'media_type'        => $this->media_type,
            'overview'          => $this->overview,
            'poster_path'       => $this->poster_path,
            'backdrop_path'     => $this->backdrop_path,
            'vote_average'      => $this->vote_average,
            'vote_count'        => $this->vote_count,
            'genre_ids'         => $this->genre_ids,
            'popularity'        => $this->popularity,
            'adult'             => $this->adult,
            'original_language' => $this->original_language,
            'title'             => $this->when($this->title !== null, $this->title),
            'original_title'    => $this->when($this->original_title !== null, $this->original_title),
            'release_date'      => $this->when($this->release_date !== null, $this->release_date),
            'name'              => $this->when($this->name !== null, $this->name),
            'original_name'     => $this->when($this->original_name !== null, $this->original_name),
            'first_air_date'    => $this->when($this->first_air_date !== null, $this->first_air_date),
        ];
    }
}
