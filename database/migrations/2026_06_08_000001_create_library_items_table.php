<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('library_items', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedInteger('tmdb_id');
            $table->string('media_type')->default('tv');
            $table->string('folder_path');
            $table->string('disk_id')->default('ssd');
            $table->unsignedTinyInteger('match_confidence')->default(100);
            $table->string('title')->nullable();
            $table->string('poster_path')->nullable();
            $table->string('backdrop_path')->nullable();
            $table->text('overview')->nullable();
            $table->decimal('vote_average', 4, 1)->nullable();
            $table->json('genre_names')->nullable();
            $table->timestamps();

            $table->unique(['disk_id', 'folder_path']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('library_items');
    }
};
