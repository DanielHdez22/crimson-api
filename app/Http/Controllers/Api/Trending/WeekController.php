<?php

namespace App\Http\Controllers\Api\Trending;

use App\Actions\Trending\FetchTrending;
use App\Http\Controllers\Controller;
use App\Http\Resources\Tmdb\MediaItemCollection;

class WeekController extends Controller
{
    public function __construct(private readonly FetchTrending $fetchTrending) {}

    public function __invoke(): MediaItemCollection
    {
        $trending = $this->fetchTrending->execute('week');

        return MediaItemCollection::fromTmdb($trending)->additional(['status' => 'success']);
    }
}
