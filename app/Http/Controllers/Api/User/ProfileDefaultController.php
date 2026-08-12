<?php

namespace App\Http\Controllers\Api\User;

use App\Actions\Profile\SetDefaultProfile;
use App\Http\Controllers\Controller;
use App\Http\Resources\Profile\ProfileResource;
use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileDefaultController extends Controller
{
    public function __construct(private readonly SetDefaultProfile $setDefaultProfile) {}

    public function __invoke(Request $request, Profile $profile): ProfileResource
    {
        $profile = $this->setDefaultProfile->execute($request->user(), $profile);

        return ProfileResource::make($profile)
            ->additional(['status' => 'success']);
    }
}
