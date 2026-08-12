<?php

namespace App\Http\Resources\Library;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LibraryAvailabilityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'available' => $this->resource['available'],
            'connected' => $this->resource['connected'],
            'item'      => $this->when(
                $this->resource['available'],
                fn () => LibraryItemResource::make($this->resource['item']),
            ),
        ];
    }
}
