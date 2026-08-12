<?php

namespace App\Http\Controllers\Auth;

use App\Actions\SubscriptionToken\DeclineSubscriptionToken;
use App\Actions\SubscriptionToken\GetSubscriptionTokenByToken;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\DeclineSubscriptionTokenRequest;
use Illuminate\Http\JsonResponse;

class DeclineSubscriptionTokenController extends Controller
{
    public function __construct(
        private readonly GetSubscriptionTokenByToken $getSubscriptionToken,
        private readonly DeclineSubscriptionToken $declineSubscriptionToken,
    ) {}

    public function __invoke(DeclineSubscriptionTokenRequest $request): JsonResponse
    {
        $subscriptionToken = $this->getSubscriptionToken->execute($request->validated('token'));

        if (! $subscriptionToken) {
            return response()->json(['status' => 'error', 'message' => 'Subscription token not found.'], 404);
        }

        $wasPending = $subscriptionToken->isUsable();

        $this->declineSubscriptionToken->execute($subscriptionToken);

        return response()->json([
            'status'  => 'success',
            'message' => $wasPending ? 'Subscription token declined.' : 'Subscription token was already unusable.',
        ]);
    }
}
