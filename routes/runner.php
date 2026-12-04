<?php

use App\Http\Controllers\Arena\RunnerController;
use Illuminate\Support\Facades\Route;

/*
| C++ runner API (no sessions, no CSRF). Used by a website hosted on Vercel.
| Disabled unless ARENA_RUNNER_TOKEN is set on this server.
*/

Route::get('/runner/status', [RunnerController::class, 'status']);
Route::post('/runner/execute', [RunnerController::class, 'execute'])->middleware('throttle:600,1');
