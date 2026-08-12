<?php

namespace App\Http\Controllers\Api\User;

use App\Actions\User\CompleteOnboarding;
use App\Http\Controllers\Controller;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\Request;

class OnboardingController extends Controller
{
    public function __construct(private readonly CompleteOnboarding $completeOnboarding) {}

    public function __invoke(Request $request): UserResource
    {
        $user = $this->completeOnboarding->execute($request->user());

        return UserResource::make($user)
            ->additional(['status' => 'success']);
    }
}
