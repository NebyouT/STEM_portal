<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('api')->group(base_path('routes/runner.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Render and Vercel sit behind a proxy that terminates HTTPS.
        $middleware->trustProxies(at: '*');
        // The runner API must get stdin, files and code byte-for-byte.
        $middleware->trimStrings(except: [fn (Request $r) => $r->is('runner/*')]);
        $middleware->convertEmptyStringsToNull(except: [fn (Request $r) => $r->is('runner/*')]);
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'arena.player' => \App\Http\Middleware\EnsureArenaPlayer::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
