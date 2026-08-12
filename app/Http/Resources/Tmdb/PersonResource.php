<?php

namespace App\Http\Resources\Tmdb;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PersonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->id,
            'name'                 => $this->name,
            'profile_path'         => $this->profile_path,
            'biography'            => $this->biography,
            'birthday'             => $this->birthday,
            'place_of_birth'       => $this->place_of_birth,
            'known_for_department' => $this->known_for_department,
            'combined_credits'     => $this->when($this->combined_credits !== null, $this->combined_credits),
        ];
    }
}
