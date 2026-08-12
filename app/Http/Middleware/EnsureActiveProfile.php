<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveProfile
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user, 401, 'Unauthenticated.');

        $profile = $user->activeProfile();

        abort_unless($profile, 422, 'No active profile.');

        $request->session()->put('active_profile_uuid', $profile->uuid);
        $request->attributes->set('active_profile', $profile);

        return $next($request);
    }
}
