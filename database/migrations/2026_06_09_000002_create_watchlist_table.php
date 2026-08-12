<?php

use App\Enums\Watchlist\WatchlistStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('watchlists', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('profile_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('tmdb_id');
            $table->string('media_type'); // 'movie' | 'tv'
            $table->foreignId('library_items_id')->nullable()->constrained('library_items')->cascadeOnDelete();
            $table->enum('status', WatchlistStatus::values())->default(WatchlistStatus::WATCH_LATER->value);
            $table->timestamps();

            $table->unique(['profile_id', 'tmdb_id', 'media_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('watchlists');
    }
};
