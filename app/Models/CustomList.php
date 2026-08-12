<?php

namespace App\Models;

use App\Models\Traits\HasRandomColor;
use App\Models\Traits\HasUuid;
use App\Models\Traits\RouteByUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CustomList extends Model
{
    use HasRandomColor, HasUuid, RouteByUuid;

    protected $fillable = ['uuid', 'name', 'description', 'color', 'tags'];

    protected $hidden = ['profile_id'];

    protected $casts = [
        'tags' => 'array',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(
            LibraryItem::class,
            'custom_list_items',
            'custom_list_id',
            'library_items_id'
        )->withTimestamps();
    }
}
