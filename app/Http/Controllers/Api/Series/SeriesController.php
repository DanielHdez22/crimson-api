<?php

namespace App\Http\Controllers\Api\Series;

use App\Actions\Series\FetchPopularSeries;
use App\Actions\Series\GetSeriesDetails;
use App\Exceptions\Tmdb\TmdbResourceNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Resources\Tmdb\SeriesCollection;
use App\Http\Resources\Tmdb\SeriesResource;
use Illuminate\Http\JsonResponse;

class SeriesController extends Controller
{
    public function __construct(
        private readonly FetchPopularSeries $fetchPopularSeries,
        private readonly GetSeriesDetails $getSeriesDetails,
    ) {}

    public function index(): SeriesCollection
    {
        $series = $this->fetchPopularSeries->execute();

        return SeriesCollection::fromTmdb($series)->additional(['status' => 'success']);
    }

    public function show(int $id): SeriesResource|JsonResponse
    {
        try {
            $seriesDetails = $this->getSeriesDetails->execute($id);
        } catch (TmdbResourceNotFoundException $exception) {
            return response()->json(['status' => 'error', 'message' => 'Not found.'], $exception->status);
        }

        return SeriesResource::make($seriesDetails)->additional(['status' => 'success']);
    }
}
