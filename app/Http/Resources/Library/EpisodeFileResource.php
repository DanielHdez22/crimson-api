<?php

namespace App\Http\Resources\Library;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EpisodeFileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'filename'  => $this->filename,
            'path'      => $this->path,
            'label'     => $this->label,
            'season'    => $this->season,
            'episode'   => $this->episode,
            'size'      => $this->size,
            'extension' => $this->extension,
        ];
    }
}
