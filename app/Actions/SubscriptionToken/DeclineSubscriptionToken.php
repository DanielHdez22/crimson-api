<?php

namespace App\Actions\SubscriptionToken;

use App\Enums\TokenStatus;
use App\Models\SubscriptionToken;

class DeclineSubscriptionToken
{
    public function execute(SubscriptionToken $subscriptionToken): SubscriptionToken
    {
        if ($subscriptionToken->status === TokenStatus::PENDING && ! $subscriptionToken->isExpired()) {
            $subscriptionToken->update(['status' => TokenStatus::REVOKED]);
        }

        return $subscriptionToken->fresh();
    }
}
