<?php

namespace App\Http\Resources\SystemSetting;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SystemSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'max_profiles_per_account'      => $this->max_profiles_per_account,
            'max_kids_profiles_per_account' => $this->max_kids_profiles_per_account,
            'maintenance_mode'              => $this->maintenance_mode,
            'maintenance_message'           => $this->maintenance_message,
        ];
    }
}
