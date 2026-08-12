<?php

namespace App\Models;

use App\Models\Traits\HasUuid;
use App\Models\Traits\RouteByUuid;
use Illuminate\Database\Eloquent\Model;

class LibraryItem extends Model
{
    use HasUuid, RouteByUuid;

    protected $fillable = [
        'uuid',
        'tmdb_id',
        'media_type',
        'folder_path',
        'disk_id',
        'match_confidence',
        'title',
        'poster_path',
        'backdrop_path',
        'overview',
        'vote_average',
        'genre_names',
    ];

    protected $casts = [
        'genre_names' => 'array',
    ];
}
