<?php

namespace App\Http\Controllers\Api\Movies;

use App\Actions\Movies\FetchPopularMovies;
use App\Actions\Movies\GetMovieDetails;
use App\Exceptions\Tmdb\TmdbResourceNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Resources\Tmdb\MovieCollection;
use App\Http\Resources\Tmdb\MovieResource;
use Illuminate\Http\JsonResponse;

class MovieController extends Controller
{
    public function __construct(
        private readonly FetchPopularMovies $fetchPopularMovies,
        private readonly GetMovieDetails $getMovieDetails,
    ) {}

    public function index(): MovieCollection
    {
        $movies = $this->fetchPopularMovies->execute();

        return MovieCollection::fromTmdb($movies)->additional(['status' => 'success']);
    }

    public function show(int $id): MovieResource|JsonResponse
    {
        try {
            $movie = $this->getMovieDetails->execute($id);
        } catch (TmdbResourceNotFoundException $exception) {
            return response()->json(['status' => 'error', 'message' => 'Not found.'], $exception->status);
        }

        return MovieResource::make($movie)->additional(['status' => 'success']);
    }
}
