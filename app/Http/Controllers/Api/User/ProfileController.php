<?php

namespace App\Http\Controllers\Api\User;

use App\Actions\Profile\CreateProfile;
use App\Actions\Profile\DeleteProfile;
use App\Actions\Profile\UpdateProfile;
use App\DataObjects\Profile\ProfileData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\StoreProfileRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Http\Resources\Profile\ProfileCollection;
use App\Http\Resources\Profile\ProfileResource;
use App\Models\Profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct(
        private readonly CreateProfile $createProfile,
        private readonly UpdateProfile $updateProfile,
        private readonly DeleteProfile $deleteProfile,
    ) {}

    public function index(Request $request): ProfileCollection
    {
        $profiles = $request->user()->profiles;

        return ProfileCollection::make($profiles)
            ->additional(['status' => 'success']);
    }

    public function store(StoreProfileRequest $request): ProfileResource|JsonResponse
    {
        $profile = $this->createProfile->execute(
            $request->user(),
            ProfileData::from($request->validated()),
        );

        return ProfileResource::make($profile)
            ->additional(['status' => 'success'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, Profile $profile): ProfileResource
    {
        abort_unless($profile->user_id === $request->user()->id, 403);

        return ProfileResource::make($profile)
            ->additional(['status' => 'success']);
    }

    public function update(UpdateProfileRequest $request, Profile $profile): ProfileResource
    {
        $updated = $this->updateProfile->execute(
            $request->user(),
            $profile,
            ProfileData::from($request->validated()),
        );

        return ProfileResource::make($updated)
            ->additional(['status' => 'success']);
    }

    public function destroy(Request $request, Profile $profile): JsonResponse
    {
        $this->deleteProfile->execute($request->user(), $profile);

        return response()->json(['status' => 'success']);
    }
}
