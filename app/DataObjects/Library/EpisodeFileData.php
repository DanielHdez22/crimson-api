<?php

namespace App\DataObjects\Library;

use Spatie\LaravelData\Data;

class EpisodeFileData extends Data
{
    public function __construct(
        public readonly string $filename,
        public readonly string $path,
        public readonly string $label,
        public readonly ?int $season,
        public readonly ?int $episode,
        public readonly int $size,
        public readonly string $extension,
    ) {}
}
