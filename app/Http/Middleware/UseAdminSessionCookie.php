<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UseAdminSessionCookie
{
    // Must run before StartSession so Filament gets its own session cookie/store, isolated from the SPA's.
    // Also matched by Referer: Livewire's update endpoint (where the login form actually submits to) is a
    // single global route shared by the whole app, not one of the panel's own registered routes, so path
    // matching alone would miss it and the login POST would land back on the SPA's session cookie.
    public function handle(Request $request, Closure $next): Response
    {
        $isAdminRequest = $request->is('admin*')
            || str_contains((string) $request->headers->get('referer'), '/admin');

        if ($isAdminRequest) {
            config(['session.cookie' => 'crimson-admin-session']);
        }

        return $next($request);
    }
}
