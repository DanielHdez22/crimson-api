<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    protected $fillable = [
        'max_profiles_per_account',
        'max_kids_profiles_per_account',
        'maintenance_mode',
        'maintenance_message',
        'invite_token_default_expiry_days',
    ];

    protected function casts(): array
    {
        return [
            'maintenance_mode' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'max_profiles_per_account'         => 5,
            'max_kids_profiles_per_account'    => 1,
            'maintenance_mode'                 => false,
            'maintenance_message'              => null,
            'invite_token_default_expiry_days' => null,
        ]);
    }
}
