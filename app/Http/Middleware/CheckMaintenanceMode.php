<?php

namespace App\Http\Middleware;

use App\Models\SystemSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        $settings = SystemSetting::current();

        if ($settings->maintenance_mode) {
            return response()->json([
                'status'  => 'maintenance',
                'message' => $settings->maintenance_message,
            ], 503);
        }

        return $next($request);
    }
}
