<?php

namespace Tests\Feature\Auth;

use App\Enums\TokenStatus;
use App\Models\SubscriptionToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionTokenTest extends TestCase
{
    use RefreshDatabase;

    public function test_validate_returns_usable_token_details(): void
    {
        $subscriptionToken = SubscriptionToken::factory()->create();

        $response = $this->postJson('/subscription-tokens/validate', [
            'token' => $subscriptionToken->token,
        ]);

        $response->assertOk()
            ->assertJson([
                'status' => 'success',
                'data'   => [
                    'usable' => true,
                    'status' => TokenStatus::PENDING->value,
                ],
            ])
            ->assertJsonMissing(['created_by'])
            ->assertJsonMissing(['used_by'])
            ->assertJsonMissing(['id']);
    }

    public function test_validate_returns_not_found_for_unknown_token(): void
    {
        $response = $this->postJson('/subscription-tokens/validate', [
            'token' => 'ZZZZ-ZZZZ-ZZZZ-ZZZZ',
        ]);

        $response->assertNotFound();
    }

    public function test_register_with_token_creates_user_and_marks_token_used(): void
    {
        $subscriptionToken = SubscriptionToken::factory()->create();

        $response = $this->postJson('/register/with-token', [
            'token'                 => $subscriptionToken->token,
            'name'                  => 'New Subscriber',
            'email'                 => 'subscriber@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.email', 'subscriber@example.com');

        $this->assertDatabaseHas('users', [
            'email'    => 'subscriber@example.com',
            'role_id'  => $subscriptionToken->role_id,
            'level_id' => $subscriptionToken->level_id,
        ]);

        $subscriptionToken->refresh();

        $this->assertSame(TokenStatus::USED, $subscriptionToken->status);
        $this->assertNotNull($subscriptionToken->used_by);
        $this->assertNotNull($subscriptionToken->used_at);
        $this->assertGuest();
    }

    public function test_register_with_token_ignores_client_supplied_role_and_level(): void
    {
        $subscriptionToken = SubscriptionToken::factory()->create();
        $otherLevelId = \App\Models\Level::query()->where('id', '!=', $subscriptionToken->level_id)->value('id');

        $response = $this->postJson('/register/with-token', [
            'token'                 => $subscriptionToken->token,
            'name'                  => 'New Subscriber',
            'email'                 => 'subscriber@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'role_id'               => 999,
            'level_id'              => $otherLevelId,
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('users', [
            'email'    => 'subscriber@example.com',
            'level_id' => $subscriptionToken->level_id,
        ]);
    }

    public function test_register_with_token_rejects_used_token(): void
    {
        $subscriptionToken = SubscriptionToken::factory()->used()->create();

        $response = $this->postJson('/register/with-token', [
            'token'                 => $subscriptionToken->token,
            'name'                  => 'New Subscriber',
            'email'                 => 'subscriber@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(409);
        $this->assertDatabaseMissing('users', ['email' => 'subscriber@example.com']);
    }

    public function test_register_with_token_rejects_revoked_token(): void
    {
        $subscriptionToken = SubscriptionToken::factory()->revoked()->create();

        $response = $this->postJson('/register/with-token', [
            'token'                 => $subscriptionToken->token,
            'name'                  => 'New Subscriber',
            'email'                 => 'subscriber@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(409);
    }

    public function test_register_with_token_rejects_expired_token(): void
    {
        $subscriptionToken = SubscriptionToken::factory()->expired()->create();

        $response = $this->postJson('/register/with-token', [
            'token'                 => $subscriptionToken->token,
            'name'                  => 'New Subscriber',
            'email'                 => 'subscriber@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(409);
    }

    public function test_register_with_token_rejects_unknown_token(): void
    {
        $response = $this->postJson('/register/with-token', [
            'token'                 => 'ZZZZ-ZZZZ-ZZZZ-ZZZZ',
            'name'                  => 'New Subscriber',
            'email'                 => 'subscriber@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(409);
    }

    public function test_decline_revokes_pending_token(): void
    {
        $subscriptionToken = SubscriptionToken::factory()->create();

        $response = $this->postJson('/subscription-tokens/decline', [
            'token' => $subscriptionToken->token,
        ]);

        $response->assertOk()->assertJsonPath('status', 'success');

        $this->assertSame(TokenStatus::REVOKED, $subscriptionToken->fresh()->status);
    }

    public function test_decline_is_idempotent_for_already_used_token(): void
    {
        $subscriptionToken = SubscriptionToken::factory()->used()->create();

        $response = $this->postJson('/subscription-tokens/decline', [
            'token' => $subscriptionToken->token,
        ]);

        $response->assertOk()->assertJsonPath('status', 'success');

        $this->assertSame(TokenStatus::USED, $subscriptionToken->fresh()->status);
    }

    public function test_decline_returns_not_found_for_unknown_token(): void
    {
        $response = $this->postJson('/subscription-tokens/decline', [
            'token' => 'ZZZZ-ZZZZ-ZZZZ-ZZZZ',
        ]);

        $response->assertNotFound();
    }

    /**
     * Only the isUsable() re-check under the row lock is exercised here, not true concurrent
     * requests: the test suite's sqlite/testing connection does not reliably reproduce two
     * overlapping transactions racing for the same row the way a real MySQL connection pool
     * would. This still proves the guard that closes the race window behaves correctly.
     */
    public function test_second_registration_attempt_fails_once_token_is_already_used(): void
    {
        $subscriptionToken = SubscriptionToken::factory()->create();

        $first = $this->postJson('/register/with-token', [
            'token'                 => $subscriptionToken->token,
            'name'                  => 'First Subscriber',
            'email'                 => 'first@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $first->assertCreated();

        $this->app['auth']->guard()->logout();
        $this->flushSession();

        $second = $this->postJson('/register/with-token', [
            'token'                 => $subscriptionToken->token,
            'name'                  => 'Second Subscriber',
            'email'                 => 'second@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $second->assertStatus(409);
        $this->assertDatabaseMissing('users', ['email' => 'second@example.com']);
    }
}
