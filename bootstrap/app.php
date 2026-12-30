<?php

use App\Http\Middleware\EnsureUserRole;
use App\Http\Middleware\SecurityShieldMiddleware;
use App\Http\Middleware\TrackVisitorMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Session\TokenMismatchException;
use App\Support\SecurityMonitor;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            SecurityShieldMiddleware::class,
            TrackVisitorMiddleware::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'donasi/webhook',
        ]);
        $middleware->alias([
            'role' => EnsureUserRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // XSRF/CSRF: token mismatch dicatat tanpa menyimpan token apa pun.
        $exceptions->renderable(function (TokenMismatchException $e, $request) {
            SecurityMonitor::record($request, 'csrf_mismatch', 'Token CSRF/XSRF tidak cocok atau kedaluwarsa', 'blocked', 'high');
            return response()->view('errors.csrf', [], 419);
        });
    })->create();
