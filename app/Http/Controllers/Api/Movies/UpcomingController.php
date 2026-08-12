<?php

namespace App\Http\Controllers\Api\Movies;

use App\Actions\Movies\FetchUpcomingMovies;
use App\Http\Controllers\Controller;
use App\Http\Resources\Tmdb\MovieCollection;

class UpcomingController extends Controller
{
    public function __construct(private readonly FetchUpcomingMovies $fetchUpcomingMovies) {}

    public function __invoke(): MovieCollection
    {
        $movies = $this->fetchUpcomingMovies->execute();

        return MovieCollection::fromTmdb($movies)->additional(['status' => 'success']);
    }
}
