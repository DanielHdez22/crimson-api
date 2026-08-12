<?php

namespace App\Http\Controllers\Api\Movies;

use App\Actions\Movies\FetchTopRatedMovies;
use App\Http\Controllers\Controller;
use App\Http\Resources\Tmdb\MovieCollection;

class TopRatedController extends Controller
{
    public function __construct(private readonly FetchTopRatedMovies $fetchTopRatedMovies) {}

    public function __invoke(): MovieCollection
    {
        $movies = $this->fetchTopRatedMovies->execute();

        return MovieCollection::fromTmdb($movies)->additional(['status' => 'success']);
    }
}
