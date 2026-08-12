<?php

namespace Database\Seeders\Demo;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        $principalUser = User::where('uuid', 'aa1819fc-a0ff-494c-a232-c2dccc2312c7')->first();
        $testUser = User::where('uuid', '0d43180b-b873-48ca-83a7-7b037109d1f2')->first();

        // ── Principal user profiles ───────────────────────────────────────────
        $defaultProfile = Profile::create([
            'user_id'  => $principalUser->id,
            'name'     => 'Daniel',
            'is_kids'  => false,
            'settings' => null,
        ]);

        Profile::create([
            'user_id'  => $principalUser->id,
            'name'     => 'Kids',
            'is_kids'  => true,
            'settings' => null,
        ]);

        $principalUser->update(['default_profile_id' => $defaultProfile->id]);

        // ── Test user profile ─────────────────────────────────────────────────
        $testProfile = Profile::create([
            'user_id'  => $testUser->id,
            'name'     => 'Test User',
            'is_kids'  => false,
            'settings' => null,
        ]);

        $testUser->update(['default_profile_id' => $testProfile->id]);
    }
}
