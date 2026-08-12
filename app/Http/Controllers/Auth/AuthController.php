<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Profile\CreateProfile;
use App\Actions\User\CreateUser;
use App\Actions\User\UpdateUser;
use App\DataObjects\Profile\ProfileData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(
        private readonly CreateProfile $createProfile,
        private readonly CreateUser $createUser,
        private readonly UpdateUser $updateUser,
    ) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        $user = $this->createUser->execute($request->validated());

        $profile = $this->createProfile->execute($user, new ProfileData(
            name: $user->name,
            is_kids: false,
            avatar_path: null,
            settings: null,
        ));

        $this->updateUser->execute($user, ['default_profile_id' => $profile->id]);

        Auth::login($user);

        $request->session()->regenerate();
        $request->session()->put('active_profile_uuid', $profile->uuid);

        return UserResource::make($user->load('profiles', 'defaultProfile', 'level', 'role'))
            ->additional(['status' => 'success'])
            ->response()
            ->setStatusCode(201);
    }

    public function login(LoginRequest $request): UserResource|JsonResponse
    {
        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return response()->json(['status' => 'error', 'message' => 'Invalid credentials.'], 401);
        }

        $request->session()->regenerate();

        $user = Auth::user()->load(['profiles', 'defaultProfile', 'level', 'role']);
        $profile = $user->defaultProfile ?? $user->profiles->first();

        if ($profile) {
            $request->session()->put('active_profile_uuid', $profile->uuid);
        }

        return UserResource::make($user)
            ->additional(['status' => 'success']);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['status' => 'success', 'message' => 'Logged out.']);
    }
}
