<?php

namespace App\Http\Middleware;

use App\Enums\RoleName;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        abort_unless($user, 401, 'Unauthenticated.');

        $allowedRoles = array_map(fn (string $role) => RoleName::from($role), $roles);

        abort_unless(in_array($user->role->name, $allowedRoles, true), 403, 'You do not have permission to access this resource.');

        return $next($request);
    }
}
