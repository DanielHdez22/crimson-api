<?php

namespace App\Http\Resources\CustomList;

use Illuminate\Http\Resources\Json\ResourceCollection;

class CustomListItemCollection extends ResourceCollection
{
    public $collects = CustomListItemResource::class;
}
