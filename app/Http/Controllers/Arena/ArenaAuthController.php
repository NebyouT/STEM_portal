<?php

namespace App\Http\Controllers\Arena;

use App\Http\Controllers\Controller;
use App\Models\ArenaPlayer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * Students enter the Code Arena with just their name and a simple password.
 */
class ArenaAuthController extends Controller
{
    public function show(Request $request)
    {
        if ($request->session()->has('arena_player_id') && ArenaPlayer::find($request->session()->get('arena_player_id'))) {
            return redirect()->route('arena.map');
        }

        return view('arena.login', [
            'players' => ArenaPlayer::count(),
        ]);
    }

    public function login(Request $request)
    {
        $data = $request->validateWithBag('login', [
            'name' => 'required|string|max:60',
            'password' => 'required|string|max:60',
        ]);

        $player = ArenaPlayer::where('username', ArenaPlayer::normalizeUsername($data['name']))->first();

        if (! $player || ! Hash::check($data['password'], $player->password)) {
            throw ValidationException::withMessages([
                'name' => 'Name or password is wrong. New here? Use "Create my player" instead.',
            ])->errorBag('login');
        }

        return $this->enter($request, $player);
    }

    public function join(Request $request)
    {
        $data = $request->validateWithBag('join', [
            'name' => ['required', 'string', 'min:2', 'max:60', 'regex:/^[\pL\pM\s\.\'\-0-9]+$/u'],
            'password' => 'required|string|min:4|max:60|confirmed',
        ], [
            'name.regex' => 'Use only letters, numbers and spaces in your name.',
            'password.min' => 'Choose a password with at least 4 characters.',
            'password.confirmed' => 'The two passwords are not the same.',
        ]);

        $username = ArenaPlayer::normalizeUsername($data['name']);
        if (ArenaPlayer::where('username', $username)->exists()) {
            throw ValidationException::withMessages([
                'name' => 'This name is already used. Add your father\'s name or a number (e.g. "Abebe Kebede 2").',
            ])->errorBag('join');
        }

        $player = ArenaPlayer::create([
            'name' => trim(preg_replace('/\s+/u', ' ', $data['name'])),
            'username' => $username,
            'password' => $data['password'],
            'user_id' => auth()->check() ? auth()->id() : null,
        ]);

        return $this->enter($request, $player, true);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('arena_player_id');

        return redirect()->route('arena.login')->with('arena_status', 'See you next time! 👋');
    }

    private function enter(Request $request, ArenaPlayer $player, bool $new = false)
    {
        $request->session()->regenerate();
        $request->session()->put('arena_player_id', $player->id);
        $player->forceFill(['last_seen_at' => now()])->saveQuietly();

        return $new && ! $player->placement_done
            ? redirect()->route('arena.placement')
            : redirect()->route('arena.map');
    }
}
