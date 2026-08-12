<?php

namespace Database\Seeders\Demo;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class LibrarySeeder extends Seeder
{
    public function run(): void
    {
        Artisan::call('library:scan');
    }
}
