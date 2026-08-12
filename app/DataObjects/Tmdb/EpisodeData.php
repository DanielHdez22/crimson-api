<?php

namespace App\DataObjects\Tmdb;

use Spatie\LaravelData\Data;

class EpisodeData extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?string $overview,
        public readonly int $episode_number,
        public readonly int $season_number,
        public readonly ?string $air_date,
        public readonly ?int $runtime,
        public readonly ?string $still_path,
        public readonly float $vote_average,
        public readonly int $vote_count,
    ) {}
}
