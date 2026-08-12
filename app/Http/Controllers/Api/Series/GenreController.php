<?php

namespace App\Http\Controllers\Api\Series;

use App\Actions\Series\GetSeriesGenres;
use App\Http\Controllers\Controller;
use App\Http\Resources\Tmdb\GenreCollection;

class GenreController extends Controller
{
    public function __construct(private readonly GetSeriesGenres $getSeriesGenres) {}

    public function __invoke(): GenreCollection
    {
        $genres = $this->getSeriesGenres->execute();

        return GenreCollection::fromTmdb($genres)->additional(['status' => 'success']);
    }
}
