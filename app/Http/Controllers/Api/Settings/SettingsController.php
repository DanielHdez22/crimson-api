<?php

namespace App\Http\Controllers\Api\Settings;

use App\Actions\Settings\UpdateProfileSettings;
use App\Actions\Settings\UpdateUserSettings;
use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\UpdateSettingsRequest;
use App\Http\Resources\User\UserResource;

class SettingsController extends Controller
{
    public function __invoke(
        UpdateSettingsRequest $request,
        UpdateUserSettings $updateUserSettings,
        UpdateProfileSettings $updateProfileSettings,
    ): UserResource {
        $settings = $request->validated();
        $activeProfile = $request->attributes->get('active_profile');

        $user = $updateUserSettings->execute($request->user(), $settings);

        if ($activeProfile) {
            $updateProfileSettings->execute($activeProfile, $settings);
        }

        return UserResource::make($user->load('profiles', 'defaultProfile', 'level', 'role'))
            ->additional(['status' => 'success']);
    }
}
