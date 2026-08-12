<?php

namespace App\Models;

use App\Models\Traits\HasUuid;
use App\Models\Traits\RouteByUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profile extends Model
{
    use HasFactory, HasUuid, RouteByUuid;

    protected $fillable = ['uuid', 'user_id', 'name', 'is_kids', 'avatar_path', 'settings'];

    protected $casts = [
        'is_kids'  => 'boolean',
        'settings' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function watchlists(): HasMany
    {
        return $this->hasMany(Watchlist::class);
    }

    public function customLists(): HasMany
    {
        return $this->hasMany(CustomList::class);
    }

    public function userProgress(): HasMany
    {
        return $this->hasMany(UserProgress::class);
    }
}
