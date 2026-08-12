<?php

namespace App\Models\Traits;

trait RouteByUuid
{
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
