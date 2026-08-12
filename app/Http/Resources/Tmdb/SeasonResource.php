<?php

namespace App\Http\Resources\Tmdb;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SeasonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'overview'      => $this->overview,
            'season_number' => $this->season_number,
            'air_date'      => $this->air_date,
            'poster_path'   => $this->poster_path,
            'episodes'      => EpisodeResource::collection($this->episodes),
        ];
    }
}
