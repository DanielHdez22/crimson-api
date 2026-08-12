<?php

namespace App\Http\Controllers\Auth;

use App\Actions\SubscriptionToken\RegisterUserWithSubscriptionToken;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterWithTokenRequest;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\JsonResponse;

class RegisterWithTokenController extends Controller
{
    public function __construct(private readonly RegisterUserWithSubscriptionToken $registerUserWithSubscriptionToken) {}

    public function __invoke(RegisterWithTokenRequest $request): JsonResponse
    {
        $userData = $request->safe()->except(['token', 'password_confirmation']);

        $user = $this->registerUserWithSubscriptionToken->execute($userData, $request->validated('token'));

        return UserResource::make($user->load('profiles', 'defaultProfile', 'level', 'role'))
            ->additional(['status' => 'success'])
            ->response()
            ->setStatusCode(201);
    }
}
