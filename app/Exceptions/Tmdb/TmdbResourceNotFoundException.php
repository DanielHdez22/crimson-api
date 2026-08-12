<?php

namespace App\Exceptions\Tmdb;

use Exception;

class TmdbResourceNotFoundException extends Exception
{
    public function __construct(public readonly int $status)
    {
        parent::__construct('TMDB resource not found.');
    }
}
