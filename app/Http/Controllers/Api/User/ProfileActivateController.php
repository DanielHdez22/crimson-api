<?php

namespace App\Http\Controllers\Api\User;

use App\Actions\Profile\SwitchActiveProfile;
use App\Http\Controllers\Controller;
use App\Http\Resources\Profile\ProfileResource;
use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileActivateController extends Controller
{
    public function __construct(private readonly SwitchActiveProfile $switchActiveProfile) {}

    public function __invoke(Request $request, Profile $profile): ProfileResource
    {
        $profile = $this->switchActiveProfile->execute($request->user(), $profile);

        $request->session()->put('active_profile_uuid', $profile->uuid);

        return ProfileResource::make($profile)
            ->additional(['status' => 'success']);
    }
}
