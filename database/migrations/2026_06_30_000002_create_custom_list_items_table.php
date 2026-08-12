<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_list_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('custom_list_id')->constrained('custom_lists')->cascadeOnDelete();
            $table->foreignId('library_items_id')->constrained('library_items')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['custom_list_id', 'library_items_id']);
            $table->index('custom_list_id');
            $table->index('library_items_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_list_items');
    }
};
