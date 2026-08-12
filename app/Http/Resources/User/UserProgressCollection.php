<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Resources\Json\ResourceCollection;

class UserProgressCollection extends ResourceCollection
{
    public $collects = UserProgressResource::class;
}
