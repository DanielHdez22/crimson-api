<?php

use App\Enums\Level;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('levels', function (Blueprint $table) {
            $table->id();
            $table->enum('name', Level::values())->unique();
            $table->unsignedTinyInteger('rank')->unique();
            $table->timestamps();
        });

        $now = now();

        DB::table('levels')->insert(array_map(
            fn (Level $level) => [
                'name'       => $level->value,
                'rank'       => $level->rank(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            Level::cases(),
        ));
    }

    public function down(): void
    {
        Schema::dropIfExists('levels');
    }
};
