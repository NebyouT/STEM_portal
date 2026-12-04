<?php

/*
|--------------------------------------------------------------------------
| Code Arena (C++ learning games)
|--------------------------------------------------------------------------
| Settings for the student game section and the sandboxed g++ runner.
| Every value can be overridden from the environment (Render dashboard).
*/

return [

    // Remote runner. Hosts that cannot run g++ (Vercel) send every compile to a
    // runner service: the same Docker image deployed on Render (see render.yaml).
    // Leave ARENA_RUNNER_URL empty to compile on this server.
    'runner_url' => env('ARENA_RUNNER_URL', ''),
    // Shared secret. The website and the runner must use the same value.
    'runner_token' => env('ARENA_RUNNER_TOKEN', ''),
    // Seconds the website waits for the runner (a sleeping free runner needs ~50 s to wake).
    'runner_timeout' => (int) env('ARENA_RUNNER_TIMEOUT', 55),

    // Path to the C++ compiler. On Render (Docker) this is /usr/bin/g++.
    // On Windows for local development install MinGW-w64 and set the full path.
    'cxx' => env('ARENA_CXX', 'g++'),

    // Flags used for every compile. Keep "-std=c++17 -O0" in sync with the
    // precompiled header built in the Dockerfile (docker/build-pch.sh).
    'cxx_flags' => env('ARENA_CXX_FLAGS', '-std=c++17 -O0 -pipe -Wall -fdiagnostics-color=never'),

    // Old Turbo C++ headers used in the module (iostream.h, conio.h, fstream.h ...)
    // are mapped to modern C++ by the small shim headers in this folder.
    'compat_dir' => env('ARENA_COMPAT_DIR', resource_path('arena/compat')),

    // auto  : use "sudo -u sandbox" when the Docker sandbox is installed, else run directly
    // sudo  : always run as the unprivileged sandbox user (Docker image)
    // direct: run as the web-server user (local development only)
    'sandbox' => env('ARENA_SANDBOX', 'auto'),
    'sandbox_script' => env('ARENA_SANDBOX_SCRIPT', '/usr/local/bin/arena-sandbox'),
    'sandbox_user' => env('ARENA_SANDBOX_USER', 'sandbox'),

    // Working folder for compiles. Must match the path check in docker/arena-sandbox.sh
    'work_dir' => env('ARENA_WORK_DIR', PHP_OS_FAMILY === 'Windows' ? storage_path('app/arena-work') : '/tmp/arena'),

    'compile_timeout' => (int) env('ARENA_COMPILE_TIMEOUT', 25),   // seconds
    'run_timeout' => (int) env('ARENA_RUN_TIMEOUT', 2),            // seconds per test
    'memory_kb' => (int) env('ARENA_MEMORY_KB', 262144),           // 256 MB per program
    'max_output' => (int) env('ARENA_MAX_OUTPUT', 65536),          // bytes of stdout kept
    'max_code' => (int) env('ARENA_MAX_CODE', 20000),              // characters of source allowed

    // How many compiles may run at the same time (protects small servers).
    'max_parallel' => (int) env('ARENA_MAX_PARALLEL', 2),
    'queue_wait' => (int) env('ARENA_QUEUE_WAIT', 25),             // seconds a request waits for a free slot

    // Compile / run requests allowed per student per minute.
    'runs_per_minute' => (int) env('ARENA_RUNS_PER_MINUTE', 30),

    // Number of completed levels needed in a tier before the next tier opens.
    'tier_unlock_threshold' => (int) env('ARENA_TIER_UNLOCK', 7),
];
