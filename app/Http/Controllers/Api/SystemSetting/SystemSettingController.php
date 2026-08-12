<?php

namespace App\Http\Controllers\Api\SystemSetting;

use App\Http\Controllers\Controller;
use App\Http\Resources\SystemSetting\SystemSettingResource;
use App\Models\SystemSetting;

class SystemSettingController extends Controller
{
    public function __invoke(): SystemSettingResource
    {
        return SystemSettingResource::make(SystemSetting::current())
            ->additional(['status' => 'success']);
    }
}
