<?php

namespace App\Actions\SubscriptionToken;

use App\Models\SubscriptionToken;

class GetSubscriptionTokenByToken
{
    public function execute(string $token): ?SubscriptionToken
    {
        return SubscriptionToken::where('token', $token)
            ->with(['level', 'role'])
            ->first();
    }
}
