<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(\App\Arena\LevelRepository::class);
        $this->app->singleton(\App\Arena\CppRunner::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Render / other proxies terminate HTTPS before the container.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Compile/run requests per Arena player per minute.
        RateLimiter::for('arena-run', function (Request $request) {
            $key = $request->session()->get('arena_player_id') ?: $request->ip();

            return Limit::perMinute(config('arena.runs_per_minute', 30))->by('arena:'.$key)
                ->response(fn () => response()->json([
                    'pass' => false, 'ok' => false, 'error_key' => 'system',
                    'message' => '⏳ Slow down a little — too many runs in one minute. Read your code, then try again in a few seconds.',
                ], 429));
        });
    }
}
