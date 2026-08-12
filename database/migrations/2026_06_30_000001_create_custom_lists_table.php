<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_lists', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('color', 7)->default('#ff0000');
            $table->json('tags')->nullable();
            $table->timestamps();

            $table->unique(['profile_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_lists');
    }
};
