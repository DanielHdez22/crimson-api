<?php

namespace App\Http\Controllers\Api\Movies;

use App\Actions\Movies\FetchNowPlayingMovies;
use App\Http\Controllers\Controller;
use App\Http\Resources\Tmdb\MovieCollection;

class NowPlayingController extends Controller
{
    public function __construct(private readonly FetchNowPlayingMovies $fetchNowPlayingMovies) {}

    public function __invoke(): MovieCollection
    {
        $movies = $this->fetchNowPlayingMovies->execute();

        return MovieCollection::fromTmdb($movies)->additional(['status' => 'success']);
    }
}
