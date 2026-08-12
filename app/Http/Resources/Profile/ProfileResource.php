<?php

namespace App\Http\Resources\Profile;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid'       => $this->uuid,
            'name'       => $this->name,
            'avatar'     => $this->avatar_path,
            'is_kids'    => $this->is_kids,
            'is_default' => $request->user()?->default_profile_id == $this->id,
            'settings'   => $this->settings,
            'created_at' => $this->created_at,
        ];
    }
}
