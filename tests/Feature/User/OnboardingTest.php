<?php

namespace Tests\Feature\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_complete_onboarding(): void
    {
        $user = User::factory()->create(['onboarded_at' => null]);

        $response = $this->actingAs($user)->postJson('/api/user/onboarding/complete');

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.email', $user->email);

        $this->assertNotNull($response->json('data.onboarded_at'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
        ]);

        $this->assertNotNull($user->fresh()->onboarded_at);
    }

    public function test_guest_cannot_complete_onboarding(): void
    {
        $response = $this->postJson('/api/user/onboarding/complete');

        $response->assertUnauthorized();
    }
}
