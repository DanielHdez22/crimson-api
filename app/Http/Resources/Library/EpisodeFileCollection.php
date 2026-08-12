<?php

namespace App\Http\Resources\Library;

use Illuminate\Http\Resources\Json\ResourceCollection;

class EpisodeFileCollection extends ResourceCollection
{
    public $collects = EpisodeFileResource::class;
}
