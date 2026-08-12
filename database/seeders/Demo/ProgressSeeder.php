<?php

namespace Database\Seeders\Demo;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProgressSeeder extends Seeder
{
    public function run(): void
    {
        $userId = DB::table('users')->where('email', 'admin@example.com')->value('id');
        $profileId = DB::table('profiles')->where('user_id', $userId)->where('name', 'Daniel')->value('id');

        foreach ($this->entries() as $entry) {
            $libraryItemExists = DB::table('library_items')
                ->where('uuid', $entry['library_item_uuid'])
                ->exists();

            if (! $libraryItemExists) {
                continue;
            }

            DB::table('user_progress')->insert(array_merge($entry, [
                'profile_id' => $profileId,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    private function entries(): array
    {
        return [
            ['library_item_uuid' => '05b70f42-e951-434b-967b-f7d323f6ea88', 'file_path' => 'Vinland Saga/Vinland Saga S1/1.mkv',      'season' => 1, 'episode' => 1,  'current_time' => 484.766, 'duration' => 1728.000],
            ['library_item_uuid' => '10b90c10-73fe-4b5a-b41b-6aa52eabdba3', 'file_path' => 'Anime/Danmachi/Danmachi S4/21.mkv', 'season' => 4, 'episode' => 21, 'current_time' => 431.019, 'duration' => 1422.830],
        ];
    }
}
