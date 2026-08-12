<?php

namespace App\Http\Resources\Tmdb;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SeriesResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->id,
            'name'                 => $this->name,
            'overview'             => $this->overview,
            'poster_path'          => $this->poster_path,
            'backdrop_path'        => $this->backdrop_path,
            'first_air_date'       => $this->first_air_date,
            'vote_average'         => $this->vote_average,
            'vote_count'           => $this->vote_count,
            'genre_ids'            => $this->genre_ids,
            'genres'               => $this->when($this->genres !== null, $this->genres),
            'popularity'           => $this->popularity,
            'adult'                => $this->adult,
            'original_language'    => $this->original_language,
            'original_name'        => $this->original_name,
            'number_of_episodes'   => $this->when($this->number_of_episodes !== null, $this->number_of_episodes),
            'number_of_seasons'    => $this->when($this->number_of_seasons !== null, $this->number_of_seasons),
            'episode_run_time'     => $this->when($this->episode_run_time !== null, $this->episode_run_time),
            'created_by'           => $this->when($this->created_by !== null, $this->created_by),
            'status'               => $this->when($this->status !== null, $this->status),
            'tagline'              => $this->when($this->tagline !== null, $this->tagline),
            'credits'              => $this->when($this->credits !== null, $this->credits),
            'videos'               => $this->when($this->videos !== null, $this->videos),
            'similar'              => $this->when($this->similar !== null, $this->similar),
            'seasons'              => $this->when($this->seasons !== null, $this->seasons),
            'images'               => $this->when($this->images !== null, $this->images),
            'production_companies' => $this->when($this->production_companies !== null, $this->production_companies),
            'networks'             => $this->when($this->networks !== null, $this->networks),
            'watch_providers'      => $this->when($this->watchProviders !== null, $this->watchProviders),
        ];
    }
}
