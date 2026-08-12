<?php

namespace App\Http\Resources\User;

use App\DataObjects\Profile\ProfileSettings;
use App\DataObjects\User\UserSettings;
use App\Http\Resources\Profile\ProfileResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $activeProfile = $this->activeProfile();

        return [
            'uuid'           => $this->uuid,
            'name'           => $this->name,
            'email'          => $this->email,
            'birth_date'     => $this->birth_date?->format('Y-m-d'),
            'is_adult'       => $this->is_adult,
            'always_ask'     => $this->always_ask,
            'ask_to_logout'  => $this->ask_to_logout,
            'level'          => $this->whenLoaded('level', fn () => $this->level->name->value),
            'role'           => $this->whenLoaded('role', fn () => $this->role->name->value),
            'settings'       => $this->buildMergedSettings(),
            'profiles'       => ProfileResource::collection($this->whenLoaded('profiles')),
            'active_profile' => $this->when(
                $activeProfile !== null,
                fn () => ProfileResource::make($activeProfile),
            ),
            'onboarded_at' => $this->onboarded_at,
            'created_at'   => $this->created_at,
        ];
    }

    private function buildMergedSettings(): array
    {
        $settings = UserSettings::fromArray($this->settings)->toArray();
        $activeProfile = $this->activeProfile();

        if ($activeProfile) {
            $profileSettings = ProfileSettings::fromArray($activeProfile->settings)->toArray();
            $settings = array_replace_recursive($settings, $profileSettings);
        }

        return $settings;
    }
}
