<?php

namespace App\DataObjects\Tmdb;

use Spatie\LaravelData\Data;

class SeasonData extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?string $overview,
        public readonly int $season_number,
        public readonly ?string $air_date,
        public readonly ?string $poster_path,
        /** @var EpisodeData[] */
        public readonly array $episodes,
    ) {}
}
