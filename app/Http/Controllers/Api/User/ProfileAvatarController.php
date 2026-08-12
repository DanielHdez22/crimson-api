<?php

namespace App\Http\Controllers\Api\User;

use App\Actions\Profile\UpdateProfileAvatar;
use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateProfileAvatarRequest;
use App\Http\Resources\Profile\ProfileResource;
use App\Models\Profile;

class ProfileAvatarController extends Controller
{
    public function __construct(private UpdateProfileAvatar $updateAvatar) {}

    public function __invoke(UpdateProfileAvatarRequest $request, Profile $profile): ProfileResource
    {
        $updated = $this->updateAvatar->execute($profile, $request->file('avatar'));

        return ProfileResource::make($updated)
            ->additional(['status' => 'success']);
    }
}
