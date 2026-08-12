<?php

namespace App\Models;

use App\Enums\Watchlist\WatchlistStatus;
use App\Models\Traits\HasUuid;
use App\Models\Traits\RouteByUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Nicolaslopezj\Searchable\SearchableTrait;

class Watchlist extends Model
{
    use HasUuid, RouteByUuid, SearchableTrait;

    protected $fillable = [
        'uuid',
        'profile_id',
        'tmdb_id',
        'media_type',
        'library_items_id',
        'status',
    ];

    protected $searchable = [
        'columns' => [
            'library_items.title' => 10,
        ],
    ];

    protected function casts(): array
    {
        return [
            'status' => WatchlistStatus::class,
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function libraryItem(): BelongsTo
    {
        return $this->belongsTo(LibraryItem::class, 'library_items_id');
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }
}
