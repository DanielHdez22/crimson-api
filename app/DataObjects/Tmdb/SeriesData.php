<?php

namespace App\DataObjects\Tmdb;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class SeriesData extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?string $overview,
        public readonly ?string $poster_path,
        public readonly ?string $backdrop_path,
        public readonly ?string $first_air_date,
        public readonly float $vote_average,
        public readonly int $vote_count,
        public readonly float $popularity,
        public readonly bool $adult,
        public readonly string $original_language,
        public readonly ?array $genre_ids = null,
        public readonly ?array $genres = null,
        public readonly ?string $original_name = null,
        public readonly ?int $number_of_episodes = null,
        public readonly ?int $number_of_seasons = null,
        public readonly ?array $episode_run_time = null,
        public readonly ?array $created_by = null,
        public readonly ?string $status = null,
        public readonly ?string $tagline = null,
        public readonly ?array $credits = null,
        public readonly ?array $videos = null,
        public readonly ?array $similar = null,
        public readonly ?array $seasons = null,
        public readonly ?array $images = null,
        public readonly ?array $production_companies = null,
        public readonly ?array $networks = null,
        #[MapInputName('watch/providers')]
        public readonly ?array $watchProviders = null,
    ) {}
}
