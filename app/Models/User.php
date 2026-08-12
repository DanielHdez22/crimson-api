<?php

namespace App\Models;

use App\Enums\RoleName;
use App\Models\Traits\HasUuid;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasUuid, Notifiable;

    protected $fillable = [
        'uuid',
        'name',
        'email',
        'password',
        'birth_date',
        'settings',
        'always_ask',
        'ask_to_logout',
        'default_profile_id',
        'role_id',
        'level_id',
    ];

    protected $hidden = ['id', 'password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'onboarded_at'      => 'datetime',
            'password'          => 'hashed',
            'birth_date'        => 'date:Y-m-d',
            'settings'          => 'array',
            'always_ask'        => 'boolean',
            'ask_to_logout'     => 'boolean',
        ];
    }

    public function profiles(): HasMany
    {
        return $this->hasMany(Profile::class);
    }

    public function defaultProfile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'default_profile_id');
    }

    public function activeProfile(): ?Profile
    {
        $uuid = session('active_profile_uuid');

        $profile = $uuid
            ? $this->profiles()->where('uuid', $uuid)->first()
            : null;

        return $profile ?? $this->defaultProfile;
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function getIsAdultAttribute(): bool
    {
        return $this->birth_date !== null && $this->birth_date->age >= 18;
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role->name === RoleName::ADMINISTRATOR;
    }
}
