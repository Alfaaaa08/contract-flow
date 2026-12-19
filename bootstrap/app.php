<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
            \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
        ]);

        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
            'tenant.admin' => \App\Http\Middleware\EnsureTenantAdmin::class,
        ]);

        // Redirect unauthenticated users based on context
        $middleware->redirectGuestsTo(function (Request $request) {
            if (tenancy()->initialized) {
                return route('tenant.login');
            }

            return route('admin.login');
        });

        // Redirect authenticated users away from guest routes (login, register)
        $middleware->redirectUsersTo(function (Request $request) {
            if (tenancy()->initialized) {
                return route('tenant.dashboard');
            }

            return route('admin.dashboard');
        });

        $middleware->alias([
            'jwt.auth' => \Tymon\JWTAuth\Http\Middleware\Authenticate::class,
            'jwt.refresh' => \Tymon\JWTAuth\Http\Middleware\RefreshToken::class,
            'tenant.jwt' => \App\Http\Middleware\InitializeTenancyFromJWT::class,
        ]);

        // Authenticate and resolve the tenant before route model binding,
        // so {contract}, {client}, ... are always looked up inside the tenant.
        $middleware->prependToPriorityList(
            before: \Illuminate\Routing\Middleware\SubstituteBindings::class,
            prepend: \Tymon\JWTAuth\Http\Middleware\Authenticate::class,
        );
        $middleware->prependToPriorityList(
            before: \Illuminate\Routing\Middleware\SubstituteBindings::class,
            prepend: \App\Http\Middleware\InitializeTenancyFromJWT::class,
        );
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
