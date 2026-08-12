<?php

namespace App\Http\Resources\CustomList;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CustomListCollection extends ResourceCollection
{
    public $collects = CustomListResource::class;

    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection,
        ];
    }
}
