<?php

namespace App\Http\Resources\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionTokenResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'usable'     => $this->isUsable(),
            'status'     => $this->status->value,
            'expires_at' => $this->expires_at,
            'level'      => $this->whenLoaded('level', fn () => $this->level->name->value),
            'role'       => $this->whenLoaded('role', fn () => $this->role->name->value),
        ];
    }
}
