<?php

use App\Http\Middleware\CheckMaintenanceMode;
use App\Http\Middleware\EnsureActiveProfile;
use App\Http\Middleware\EnsureUserHasLevel;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\UseAdminSessionCookie;
use App\Http\Middleware\VerifyCsrfToken;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Http\Request;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->replace(
            PreventRequestForgery::class,
            VerifyCsrfToken::class,
        );

        $middleware->api(prepend: [
            EnsureFrontendRequestsAreStateful::class,
            CheckMaintenanceMode::class,
        ]);

        // Livewire's update endpoint (where Filament's login form actually submits) is a single
        // route shared globally by the whole app under the 'web' group — not one of the panel's
        // own routes — so the admin session-cookie swap has to be applied here too, not only in
        // AdminPanelProvider's middleware list.
        $middleware->web(prepend: [
            UseAdminSessionCookie::class,
        ]);

        $middleware->alias([
            'active.profile' => EnsureActiveProfile::class,
            'role'           => EnsureUserHasRole::class,
            'level'          => EnsureUserHasLevel::class,
            'maintenance'    => CheckMaintenanceMode::class,
        ]);

        $middleware->preventRequestForgery(except: [
            'login',
            'register',
            'logout',
            'subscription-tokens/*',
            'register/with-token',
            'api/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
