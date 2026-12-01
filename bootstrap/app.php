<?php

use App\Http\Middleware\JwtMiddleware;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'login',
            'api/*',
            'order/meja/*/checkout',
            'kasir/orders/*/pay',
            'dapur/orders/*',
        ]);

        $middleware->encryptCookies(except: [
            'jwt_token',
        ]);

        $middleware->web(append: [
            JwtMiddleware::class,
        ]);

        $middleware->prependToPriorityList(
            before: AuthenticatesRequests::class,
            prepend: JwtMiddleware::class,
        );

        // Middleware "guest" bawaan melempar pengguna yang sudah login ke "/".
        // Arahkan ke dashboard perannya supaya tidak berputar dengan route "/".
        $middleware->redirectUsersTo(
            fn (Request $request) => $request->user()?->dashboardUrl() ?? '/',
        );

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'jwt' => JwtMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
