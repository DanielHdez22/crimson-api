<?php

namespace App\Http\Controllers\Api\Library;

use App\Actions\Library\ScanLibrary;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class ScanController extends Controller
{
    public function __construct(private readonly ScanLibrary $scanLibrary) {}

    public function __invoke(): JsonResponse
    {
        $summary = $this->scanLibrary->execute();

        return response()->json(['status' => 'success', 'data' => $summary]);
    }
}
