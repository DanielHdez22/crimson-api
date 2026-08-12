<?php

namespace App\Http\Resources\Backdrop;

use Illuminate\Http\Resources\Json\ResourceCollection;

class BackdropCollection extends ResourceCollection
{
    public $collects = BackdropResource::class;
}
