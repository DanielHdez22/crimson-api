<?php

namespace Database\Seeders\Demo;

use App\Enums\Level;
use App\Enums\RoleName;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $administratorRoleId = DB::table('roles')->where('name', RoleName::ADMINISTRATOR->value)->value('id');
        $subscriberRoleId = DB::table('roles')->where('name', RoleName::SUBSCRIBER->value)->value('id');
        $diamondLevelId = DB::table('levels')->where('name', Level::DIAMOND->value)->value('id');
        $rubyLevelId = DB::table('levels')->where('name', Level::RUBY->value)->value('id');

        DB::table('users')->insert([
            [
                'uuid'              => 'aa1819fc-a0ff-494c-a232-c2dccc2312c7',
                'name'              => 'Daniel Hernández',
                'email'             => 'admin@example.com',
                'email_verified_at' => now(),
                'password'          => Hash::make('password'),
                'birth_date'        => '1996-08-22',
                'settings'          => json_encode([
                    'player'     => ['default_audio_language' => 'jpn', 'default_subtitle_language' => 'spa'],
                    'content'    => ['region' => 'US', 'language' => 'en-US', 'include_adult' => true],
                    'appearance' => ['ui_font' => 'quicksand', 'ui_scale' => 'md', 'nav_layout' => 'navbar', 'reduced_motion' => false],
                    'experience' => ['default_landing' => 'home', 'autoplay_trailers' => true],
                ]),
                'always_ask' => true,
                'role_id'    => $administratorRoleId,
                'level_id'   => $diamondLevelId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'uuid'              => '0d43180b-b873-48ca-83a7-7b037109d1f2',
                'name'              => 'Test User',
                'email'             => 'test@example.com',
                'email_verified_at' => now(),
                'password'          => Hash::make('password'),
                'birth_date'        => null,
                'settings'          => null,
                'always_ask'        => true,
                'role_id'           => $subscriberRoleId,
                'level_id'          => $rubyLevelId,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
        ]);
    }
}
