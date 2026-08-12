<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserProgressResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'library_item_uuid' => $this->library_item_uuid,
            'file_path'         => $this->file_path,
            'season'            => $this->season,
            'episode'           => $this->episode,
            'current_time'      => (float) $this->current_time,
            'duration'          => (float) $this->duration,
            'progress_ratio'    => $this->progress_ratio,
            'updated_at'        => $this->updated_at,
            'tmdb_id'           => $this->whenLoaded('libraryItem', fn () => $this->libraryItem->tmdb_id),
            'title'             => $this->whenLoaded('libraryItem', fn () => $this->libraryItem->title),
            'poster_path'       => $this->whenLoaded('libraryItem', fn () => $this->libraryItem->poster_path),
            'backdrop_path'     => $this->whenLoaded('libraryItem', fn () => $this->libraryItem->backdrop_path),
            'media_type'        => $this->whenLoaded('libraryItem', fn () => $this->libraryItem->media_type),
        ];
    }
}
