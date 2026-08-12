<?php

use App\Enums\RoleName;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->enum('name', RoleName::values())->unique();
            $table->timestamps();
        });

        $now = now();

        DB::table('roles')->insert(array_map(
            fn (RoleName $role) => ['name' => $role->value, 'created_at' => $now, 'updated_at' => $now],
            RoleName::cases(),
        ));
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
