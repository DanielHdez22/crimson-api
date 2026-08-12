<?php

namespace App\Models;

use App\Enums\Level as LevelEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Level extends Model
{
    protected $fillable = ['name', 'rank'];

    protected function casts(): array
    {
        return [
            'name' => LevelEnum::class,
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
