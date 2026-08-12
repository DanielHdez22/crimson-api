<?php

namespace App\Http\Controllers\Api\Movies;

use App\Actions\Movies\GetMovieGenres;
use App\Http\Controllers\Controller;
use App\Http\Resources\Tmdb\GenreCollection;

class GenreController extends Controller
{
    public function __construct(private readonly GetMovieGenres $getMovieGenres) {}

    public function __invoke(): GenreCollection
    {
        $genres = $this->getMovieGenres->execute();

        return GenreCollection::fromTmdb($genres)->additional(['status' => 'success']);
    }
}
