<?php

namespace App\Http\Controllers\Api\Movies;

use App\Actions\Movies\DiscoverMovies;
use App\Http\Controllers\Controller;
use App\Http\Requests\Movies\DiscoverMoviesRequest;
use App\Http\Resources\Tmdb\MovieCollection;

class DiscoverController extends Controller
{
    public function __construct(private readonly DiscoverMovies $discoverMovies) {}

    public function __invoke(DiscoverMoviesRequest $request): MovieCollection
    {
        $movies = $this->discoverMovies->execute(
            withGenres: $request->input('with_genres'),
            sortBy: $request->input('sort_by', 'popularity.desc'),
            page: (int) $request->input('page', 1),
        );

        return MovieCollection::fromTmdb($movies)->additional(['status' => 'success']);
    }
}
