<?php

namespace App\Http\Resources\CustomList;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid'        => $this->uuid,
            'name'        => $this->name,
            'description' => $this->description,
            'color'       => $this->color,
            'tags'        => $this->tags ?? [],
            'itemsCount'  => $this->items_count ?? $this->items()->count(),
            'created_at'  => $this->created_at,
            'updated_at'  => $this->updated_at,
        ];
    }
}
