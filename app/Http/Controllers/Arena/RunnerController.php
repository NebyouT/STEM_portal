<?php

namespace App\Http\Controllers\Arena;

use App\Arena\CppRunner;
use App\Arena\SourceGuard;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Runner API: the g++ service the website calls when it is hosted somewhere
 * that cannot compile C++ (Vercel). Protected by ARENA_RUNNER_TOKEN.
 */
class RunnerController extends Controller
{
    public function status(Request $request, CppRunner $runner): JsonResponse
    {
        $this->authorizeRunner($request, $runner);

        return response()->json($runner->status());
    }

    public function execute(Request $request, CppRunner $runner): JsonResponse
    {
        $this->authorizeRunner($request, $runner);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:'.config('arena.max_code')],
            'tests' => ['present', 'array', 'max:25'],
            'tests.*.in' => ['nullable', 'string', 'max:65536'],
            'tests.*.files' => ['nullable', 'array', 'max:10'],
            'tests.*.files.*' => ['nullable', 'string', 'max:65536'],
            'tests.*.args' => ['nullable', 'array', 'max:20'],
            'tests.*.args.*' => ['nullable', 'string', 'max:200'],
            'tests.*.collect' => ['nullable', 'array', 'max:10'],
            'tests.*.collect.*' => ['string', 'max:60'],
        ]);

        // The website already checks this; the runner checks again because it is reachable from the internet.
        if ($blocked = SourceGuard::blocked($data['code'])) {
            return response()->json(['compile' => [
                'ok' => false, 'log' => $blocked, 'diagnostics' => [], 'ms' => 0,
                'system_error' => $blocked, 'notes' => [], 'cached' => false,
            ], 'runs' => []]);
        }

        $tests = array_map(function ($t) {
            $files = [];
            foreach ((array) ($t['files'] ?? []) as $name => $content) {
                $files[$this->safeName((string) $name)] = (string) $content;
            }

            return [
                'in' => (string) ($t['in'] ?? ''),
                'files' => $files,
                'args' => array_map('strval', (array) ($t['args'] ?? [])),
                'collect' => array_map(fn ($n) => $this->safeName((string) $n), (array) ($t['collect'] ?? [])),
            ];
        }, $data['tests']);

        $out = $runner->compileAndRun($data['code'], $tests);
        unset($out['compile']['binary']);

        return response()->json($out);
    }

    private function authorizeRunner(Request $request, CppRunner $runner): void
    {
        $token = (string) config('arena.runner_token');
        // A website that forwards to another runner must not act as a runner itself.
        abort_if($token === '' || $runner->isRemote(), 404);
        abort_unless(hash_equals($token, (string) $request->bearerToken()), 401, 'Bad runner token');
    }

    private function safeName(string $name): string
    {
        $name = basename(str_replace('\\', '/', $name));
        abort_unless(preg_match('/^[A-Za-z0-9_][A-Za-z0-9_.\-]{0,59}$/', $name) === 1, 422, 'Bad file name');

        return $name;
    }
}
