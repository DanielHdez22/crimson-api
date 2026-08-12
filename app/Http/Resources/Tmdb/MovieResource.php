<?php

namespace App\Http\Resources\Tmdb;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovieResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->id,
            'title'                => $this->title,
            'overview'             => $this->overview,
            'poster_path'          => $this->poster_path,
            'backdrop_path'        => $this->backdrop_path,
            'release_date'         => $this->release_date,
            'vote_average'         => $this->vote_average,
            'vote_count'           => $this->vote_count,
            'genre_ids'            => $this->genre_ids,
            'genres'               => $this->when($this->genres !== null, $this->genres),
            'popularity'           => $this->popularity,
            'adult'                => $this->adult,
            'original_language'    => $this->original_language,
            'original_title'       => $this->original_title,
            'video'                => $this->video,
            'runtime'              => $this->when($this->runtime !== null, $this->runtime),
            'status'               => $this->when($this->status !== null, $this->status),
            'tagline'              => $this->when($this->tagline !== null, $this->tagline),
            'credits'              => $this->when($this->credits !== null, $this->credits),
            'videos'               => $this->when($this->videos !== null, $this->videos),
            'similar'              => $this->when($this->similar !== null, $this->similar),
            'images'               => $this->when($this->images !== null, $this->images),
            'production_companies' => $this->when($this->production_companies !== null, $this->production_companies),
            'watch_providers'      => $this->when($this->watchProviders !== null, $this->watchProviders),
        ];
    }
}
