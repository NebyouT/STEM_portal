<?php

namespace App\Http\Middleware;

use App\Models\ArenaPlayer;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class EnsureArenaPlayer
{
    public function handle(Request $request, Closure $next): Response
    {
        $id = $request->session()->get('arena_player_id');
        $player = $id ? ArenaPlayer::find($id) : null;

        if (! $player) {
            $request->session()->forget('arena_player_id');
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Your session ended. Please log in to the Arena again.'], 401);
            }

            return redirect()->route('arena.login');
        }

        if (! $player->last_seen_at || $player->last_seen_at->lt(now()->subMinutes(5))) {
            $player->forceFill(['last_seen_at' => now()])->saveQuietly();
        }

        $request->attributes->set('arenaPlayer', $player);
        View::share('arenaPlayer', $player);

        return $next($request);
    }
}
