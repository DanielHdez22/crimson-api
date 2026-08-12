<?php

namespace App\Http\Controllers\Api\Search;

use App\Actions\Search\SearchMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Search\SearchRequest;
use App\Http\Resources\Tmdb\MediaItemCollection;

class SearchController extends Controller
{
    public function __construct(private readonly SearchMedia $searchMedia) {}

    public function __invoke(SearchRequest $request): MediaItemCollection
    {
        $results = $this->searchMedia->execute(
            query: $request->input('query'),
            page: (int) $request->input('page', 1),
        );

        return MediaItemCollection::fromTmdb($results)->additional(['status' => 'success']);
    }
}
