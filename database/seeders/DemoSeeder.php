<?php

namespace Database\Seeders;

use Database\Seeders\Demo\LibrarySeeder;
use Database\Seeders\Demo\ProfileSeeder;
use Database\Seeders\Demo\ProgressSeeder;
use Database\Seeders\Demo\UserSeeder;
use Database\Seeders\Demo\WatchlistSeeder;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProfileSeeder::class,
            LibrarySeeder::class,
            WatchlistSeeder::class,
            ProgressSeeder::class,
        ]);
    }
}
