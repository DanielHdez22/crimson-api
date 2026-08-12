<?php

namespace App\DataObjects\Watchlist;

use App\Enums\Watchlist\WatchlistStatus;
use Spatie\LaravelData\Data;

/**
 * WatchlistData — DTO for adding/updating items in a profile's watchlist.
 *
 * Validates and transfers data for watchlist creation and updates,
 * including TMDB metadata (title, poster, rating) and watchlist status (watch-later, watching, completed).
 */
class WatchlistData extends Data
{
    public function __construct(
        public readonly int $tmdb_id,
        public readonly string $media_type,
        public readonly WatchlistStatus $status = WatchlistStatus::WATCH_LATER,
        public readonly ?string $title = null,
        public readonly ?string $poster_path = null,
        public readonly ?int $release_year = null,
        public readonly ?float $vote_average = null,
    ) {}
}
