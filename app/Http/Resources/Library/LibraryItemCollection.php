<?php

namespace App\Http\Resources\Library;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class LibraryItemCollection extends ResourceCollection
{
    public $collects = LibraryItemResource::class;

    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection,
        ];
    }
}
