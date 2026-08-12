<?php

namespace App\Http\Controllers\Api\Movies;

use App\Actions\Movies\FetchTrendingMovies;
use App\Http\Controllers\Controller;
use App\Http\Resources\Tmdb\MovieCollection;

class TrendingController extends Controller
{
    public function __construct(private readonly FetchTrendingMovies $fetchTrendingMovies) {}

    public function __invoke(): MovieCollection
    {
        $movies = $this->fetchTrendingMovies->execute();

        return MovieCollection::fromTmdb($movies)->additional(['status' => 'success']);
    }
}
