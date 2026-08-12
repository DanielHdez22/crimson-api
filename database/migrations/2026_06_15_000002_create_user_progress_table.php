<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->cascadeOnDelete();
            $table->char('library_item_uuid', 36);
            $table->string('file_path', 1024);
            $table->unsignedSmallInteger('season')->nullable();
            $table->unsignedSmallInteger('episode')->nullable();
            $table->decimal('current_time', 10, 3)->default(0);
            $table->decimal('duration', 10, 3)->default(0);
            $table->timestamps();

            $table->foreign('library_item_uuid')->references('uuid')->on('library_items')->cascadeOnDelete();
        });

        // file_path(1024) × 4 bytes = 4096 bytes, exceeds the 3072-byte index limit.
        // Use a prefix of 700 chars (2800 bytes + 8 + 144 = 2952, within the limit).
        DB::statement('ALTER TABLE user_progress ADD UNIQUE INDEX user_progress_unique (profile_id, library_item_uuid, file_path(700))');
    }

    public function down(): void
    {
        Schema::dropIfExists('user_progress');
    }
};
