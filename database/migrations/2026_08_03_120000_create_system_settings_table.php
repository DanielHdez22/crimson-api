<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('max_profiles_per_account')->default(5);
            $table->unsignedTinyInteger('max_kids_profiles_per_account')->default(1);
            $table->boolean('maintenance_mode')->default(false);
            $table->text('maintenance_message')->nullable();
            $table->unsignedSmallInteger('invite_token_default_expiry_days')->nullable();
            $table->timestamps();
        });

        DB::table('system_settings')->insert([
            'max_profiles_per_account'         => 5,
            'max_kids_profiles_per_account'    => 1,
            'maintenance_mode'                 => false,
            'maintenance_message'              => null,
            'invite_token_default_expiry_days' => null,
            'created_at'                       => now(),
            'updated_at'                       => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
