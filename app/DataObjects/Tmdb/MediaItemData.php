<?php

namespace App\DataObjects\Tmdb;

use Spatie\LaravelData\Data;

class MediaItemData extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly string $media_type,
        public readonly ?string $overview,
        public readonly ?string $poster_path,
        public readonly ?string $backdrop_path,
        public readonly ?float $vote_average = null,
        public readonly ?int $vote_count = null,
        public readonly ?float $popularity = null,
        public readonly ?bool $adult = null,
        public readonly ?string $original_language = null,
        public readonly ?array $genre_ids = null,
        public readonly ?string $title = null,
        public readonly ?string $original_title = null,
        public readonly ?string $release_date = null,
        public readonly ?string $name = null,
        public readonly ?string $original_name = null,
        public readonly ?string $first_air_date = null,
    ) {}
}
