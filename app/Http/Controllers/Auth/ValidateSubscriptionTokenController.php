<?php

namespace App\Http\Controllers\Auth;

use App\Actions\SubscriptionToken\GetSubscriptionTokenByToken;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ValidateSubscriptionTokenRequest;
use App\Http\Resources\Auth\SubscriptionTokenResource;
use Illuminate\Http\JsonResponse;

class ValidateSubscriptionTokenController extends Controller
{
    public function __construct(private readonly GetSubscriptionTokenByToken $getSubscriptionToken) {}

    public function __invoke(ValidateSubscriptionTokenRequest $request): JsonResponse|SubscriptionTokenResource
    {
        $subscriptionToken = $this->getSubscriptionToken->execute($request->validated('token'));

        if (! $subscriptionToken) {
            return response()->json(['status' => 'error', 'message' => 'Subscription token not found.'], 404);
        }

        return SubscriptionTokenResource::make($subscriptionToken)
            ->additional(['status' => 'success']);
    }
}
