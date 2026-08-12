<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProgress extends Model
{
    protected $fillable = [
        'profile_id',
        'library_item_uuid',
        'file_path',
        'season',
        'episode',
        'current_time',
        'duration',
    ];

    protected $casts = [
        'current_time' => 'float',
        'duration'     => 'float',
    ];

    protected $appends = ['progress_ratio'];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function libraryItem(): BelongsTo
    {
        return $this->belongsTo(LibraryItem::class, 'library_item_uuid', 'uuid');
    }

    public function getProgressRatioAttribute(): float
    {
        if ($this->duration <= 0) {
            return 0.0;
        }

        return round($this->current_time / $this->duration, 4);
    }
}
