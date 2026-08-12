<?php

namespace App\Http\Controllers\Api\Backdrop;

use App\Actions\Backdrop\BuildBackdropFeed;
use App\Http\Controllers\Controller;
use App\Http\Resources\Backdrop\BackdropCollection;

class BackdropController extends Controller
{
    public function __construct(private readonly BuildBackdropFeed $buildBackdropFeed) {}

    public function __invoke(): BackdropCollection
    {
        $backdrops = $this->buildBackdropFeed->execute();

        return BackdropCollection::make($backdrops)
            ->additional(['status' => 'success']);
    }
}
