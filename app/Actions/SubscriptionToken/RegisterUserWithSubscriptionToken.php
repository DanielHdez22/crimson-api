<?php

namespace App\Actions\SubscriptionToken;

use App\Actions\Profile\CreateProfile;
use App\Actions\User\CreateUser;
use App\Actions\User\UpdateUser;
use App\DataObjects\Profile\ProfileData;
use App\Enums\TokenStatus;
use App\Models\SubscriptionToken;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RegisterUserWithSubscriptionToken
{
    public function __construct(
        private readonly CreateUser $createUser,
        private readonly CreateProfile $createProfile,
        private readonly UpdateUser $updateUser,
    ) {}

    public function execute(array $userData, string $token): User
    {
        return DB::transaction(function () use ($userData, $token) {
            $subscriptionToken = $this->lockUsableSubscriptionToken($token);

            $user = $this->createUserFromToken($userData, $subscriptionToken);

            $this->markSubscriptionTokenUsed($subscriptionToken, $user);

            return $user;
        });
    }

    private function lockUsableSubscriptionToken(string $token): SubscriptionToken
    {
        $subscriptionToken = SubscriptionToken::where('token', $token)
            ->lockForUpdate()
            ->first();

        // Re-check usability inside the lock: a pre-check outside the transaction could pass,
        // then lose the race to a concurrent claim of the same token before this row lock
        // is acquired. Locking first and re-checking here is what makes the claim atomic.
        if (! $subscriptionToken || ! $subscriptionToken->isUsable()) {
            abort(409, 'Subscription token is no longer usable.');
        }

        return $subscriptionToken;
    }

    private function createUserFromToken(array $userData, SubscriptionToken $subscriptionToken): User
    {
        $user = $this->createUser->execute([
            ...$userData,
            'role_id'  => $subscriptionToken->role_id,
            'level_id' => $subscriptionToken->level_id,
        ]);

        $profile = $this->createProfile->execute($user, new ProfileData(
            name: $user->name,
            is_kids: false,
            avatar_path: null,
            settings: null,
        ));

        return $this->updateUser->execute($user, ['default_profile_id' => $profile->id]);
    }

    private function markSubscriptionTokenUsed(SubscriptionToken $subscriptionToken, User $user): void
    {
        $subscriptionToken->update([
            'status'  => TokenStatus::USED,
            'used_by' => $user->id,
            'used_at' => now(),
        ]);
    }
}
