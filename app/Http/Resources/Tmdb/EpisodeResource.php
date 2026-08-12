<?php

namespace App\Http\Resources\Tmdb;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EpisodeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'overview'       => $this->overview,
            'episode_number' => $this->episode_number,
            'season_number'  => $this->season_number,
            'air_date'       => $this->air_date,
            'runtime'        => $this->runtime,
            'still_path'     => $this->still_path,
            'vote_average'   => $this->vote_average,
            'vote_count'     => $this->vote_count,
        ];
    }
}
