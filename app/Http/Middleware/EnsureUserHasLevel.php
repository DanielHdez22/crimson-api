<?php

namespace App\Http\Middleware;

use App\Enums\Level;
use App\Enums\RoleName;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasLevel
{
    public function handle(Request $request, Closure $next, string $minimumLevel): Response
    {
        $user = $request->user();
        abort_unless($user, 401, 'Unauthenticated.');

        // Administrators manage the whole catalog from the panel — they should never be
        // blocked by a subscriber-facing content tier they may not personally hold.
        if ($user->role->name === RoleName::ADMINISTRATOR) {
            return $next($request);
        }

        $requiredRank = Level::from($minimumLevel)->rank();

        abort_unless($user->level->rank >= $requiredRank, 403, 'Your subscription level does not allow this action.');

        return $next($request);
    }
}
