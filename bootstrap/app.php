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
        // No database connection (e.g. a cloud deploy still pointing at 127.0.0.1):
        // show the fix instead of a stack trace.
        $exceptions->render(function (\Throwable $e, Request $request) {
            if (! $e instanceof \Illuminate\Database\QueryException && ! $e instanceof \PDOException) {
                return null;
            }
            $unreachable = '/SQLSTATE\[(HY000|08006|08001|08004)\].*(\[200[2-6]\]|\[1045\]|\[1049\]|refused|could not connect|could not translate host|timed out|authentication failed|Unknown (MySQL server host|database)|getaddrinfo|No such file or directory)/is';
            if (! preg_match($unreachable, $e->getMessage())) {
                return null;
            }
            $connection = (string) config('database.default');
            $host = (string) config("database.connections.$connection.host", '');
            if ($request->expectsJson()) {
                return response()->json(['message' => 'The website cannot reach its database right now.'], 503);
            }

            return response()->view('errors.database', [
                'connection' => $connection,
                'host' => $host,
                'local' => in_array($host, ['127.0.0.1', 'localhost', '::1'], true),
            ], 503);
        });
    })->create();
