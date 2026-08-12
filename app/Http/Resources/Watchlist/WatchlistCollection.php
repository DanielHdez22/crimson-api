<?php

namespace App\Http\Resources\Watchlist;

use Illuminate\Http\Resources\Json\ResourceCollection;

class WatchlistCollection extends ResourceCollection
{
    public $collects = WatchlistResource::class;
}
