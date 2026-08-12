<?php

namespace App\DataObjects\Tmdb;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

/**
 * MovieData — Type-safe DTO for TMDB movie responses.
 *
 * Transforms raw TMDB API responses into typed objects. Includes basic movie info
 * (title, overview, dates), media metadata (genres, ratings, runtime), and optional
 * nested data (credits, videos, images, watch providers).
 */
class MovieData extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly ?string $overview,
        public readonly ?string $poster_path,
        public readonly ?string $backdrop_path,
        public readonly ?string $release_date,
        public readonly float $vote_average,
        public readonly int $vote_count,
        public readonly float $popularity,
        public readonly bool $adult,
        public readonly string $original_language,
        public readonly ?array $genre_ids = null,
        public readonly ?array $genres = null,
        public readonly ?string $original_title = null,
        public readonly ?bool $video = null,
        public readonly ?int $runtime = null,
        public readonly ?string $status = null,
        public readonly ?string $tagline = null,
        public readonly ?array $credits = null,
        public readonly ?array $videos = null,
        public readonly ?array $similar = null,
        public readonly ?array $images = null,
        public readonly ?array $production_companies = null,
        #[MapInputName('watch/providers')]
        public readonly ?array $watchProviders = null,
    ) {}
}
