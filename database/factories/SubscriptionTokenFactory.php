<?php

namespace Database\Factories;

use App\Enums\TokenStatus;
use App\Models\Level;
use App\Models\Role;
use App\Models\SubscriptionToken;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SubscriptionToken>
 */
class SubscriptionTokenFactory extends Factory
{
    protected $model = SubscriptionToken::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'token'      => SubscriptionToken::generateToken(),
            'status'     => TokenStatus::PENDING,
            'role_id'    => Role::query()->inRandomOrder()->value('id'),
            'level_id'   => Level::query()->inRandomOrder()->value('id'),
            'used_by'    => null,
            'used_at'    => null,
            'expires_at' => null,
        ];
    }

    public function used(): static
    {
        return $this->state(fn (array $attributes) => [
            'status'  => TokenStatus::USED,
            'used_at' => now(),
        ]);
    }

    public function revoked(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TokenStatus::REVOKED,
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'expires_at' => now()->subDay(),
        ]);
    }
}
