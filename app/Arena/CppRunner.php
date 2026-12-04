<?php

namespace App\Arena;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\Process\Exception\ProcessTimedOutException;
use Symfony\Component\Process\Process;

/**
 * Compiles and runs untrusted student C++ code.
 *
 * Production (Docker on Render): every compile and run goes through
 * docker/arena-sandbox.sh as the unprivileged "sandbox" user with CPU, memory,
 * file-size and process limits, a cleared environment and (when the host
 * allows it) no network namespace.
 *
 * Local development (Windows/macOS): g++ is called directly with a timeout.
 */
class CppRunner
{
    private string $workDir;

    private ?string $mode = null;

    public function __construct()
    {
        $this->workDir = rtrim(config('arena.work_dir'), '/\\');
    }

    /* ------------------------------------------------------------------ */
    /*  Public API                                                         */
    /* ------------------------------------------------------------------ */

    /**
     * Compile the code and run it once per test.
     *
     * @param  array<int, array{in?:string, files?:array, args?:array, collect?:array}>  $tests
     * @return array{compile: array, runs: array<int, array>}
     */
    public function compileAndRun(string $code, array $tests): array
    {
        if ($this->isRemote()) {
            return $this->remoteExecute($code, $tests);
        }

        return $this->withSlot(function () use ($code, $tests) {
            $compile = $this->compile($code);
            $runs = [];
            if ($compile['ok']) {
                foreach ($tests as $test) {
                    $runs[] = $this->run(
                        $compile['binary'],
                        (string) ($test['in'] ?? ''),
                        $test['files'] ?? [],
                        $test['args'] ?? [],
                        $test['collect'] ?? []
                    );
                }
            }

            return ['compile' => $compile, 'runs' => $runs];
        });
    }

    /** Is a compiler reachable? Used by the admin status card. */
    public function status(): array
    {
        if ($this->isRemote()) {
            return $this->remoteStatus();
        }

        $mode = $this->mode();
        try {
            $p = new Process([config('arena.cxx'), '--version']);
            $p->setTimeout(10);
            $p->run();
            $version = $p->isSuccessful() ? strtok($p->getOutput(), "\n") : null;
        } catch (\Throwable $e) {
            $version = null;
        }

        return [
            'compiler' => $version,
            'mode' => $mode,
            'isolated' => $mode === 'sudo',
        ];
    }

    /* ------------------------------------------------------------------ */
    /*  Remote runner (the website on Vercel, g++ on a separate service)   */
    /* ------------------------------------------------------------------ */

    /** True when ARENA_RUNNER_URL is set: compiling happens on the runner service. */
    public function isRemote(): bool
    {
        return (string) config('arena.runner_url') !== '';
    }

    private function remoteExecute(string $code, array $tests): array
    {
        try {
            $response = $this->remoteRequest()->post('/runner/execute', ['code' => $code, 'tests' => array_values($tests)]);
        } catch (\Throwable $e) {
            Log::warning('arena remote runner unreachable', ['e' => $e->getMessage()]);

            return ['compile' => $this->systemError('The C++ runner is starting up or busy. Wait about 30 seconds and press Run again.'), 'runs' => []];
        }

        $data = $response->json();
        if (! $response->successful() || ! is_array($data) || ! isset($data['compile'])) {
            Log::error('arena remote runner error', ['status' => $response->status(), 'body' => mb_substr($response->body(), 0, 500)]);
            $msg = $response->status() === 401
                ? 'The C++ runner rejected this website (ARENA_RUNNER_TOKEN does not match). Please tell your teacher.'
                : 'The C++ runner had a problem. Please try again, or tell your teacher.';

            return ['compile' => $this->systemError($msg), 'runs' => []];
        }

        $data['compile'] += ['ok' => false, 'log' => '', 'diagnostics' => [], 'ms' => 0, 'system_error' => null, 'notes' => [], 'cached' => false];
        $data['compile']['binary'] = null;
        $data['runs'] = is_array($data['runs'] ?? null) ? $data['runs'] : [];

        return $data;
    }

    private function remoteStatus(): array
    {
        try {
            $data = $this->remoteRequest()->get('/runner/status')->throw()->json();
        } catch (\Throwable $e) {
            return ['compiler' => null, 'mode' => 'remote (unreachable: '.Str::limit($e->getMessage(), 120).')', 'isolated' => false, 'remote' => true];
        }

        return [
            'compiler' => $data['compiler'] ?? null,
            'mode' => 'remote · '.($data['mode'] ?? '?'),
            'isolated' => (bool) ($data['isolated'] ?? false),
            'remote' => true,
        ];
    }

    private function remoteRequest(): \Illuminate\Http\Client\PendingRequest
    {
        return \Illuminate\Support\Facades\Http::baseUrl(rtrim((string) config('arena.runner_url'), '/'))
            ->withToken((string) config('arena.runner_token'))
            ->acceptJson()
            ->connectTimeout(15)
            ->timeout((int) config('arena.runner_timeout'));
    }

    /* ------------------------------------------------------------------ */
    /*  Compile                                                            */
    /* ------------------------------------------------------------------ */

    public function compile(string $code): array
    {
        [$code, $notes] = $this->prepareSource($code);

        $flags = $this->flags();
        $key = sha1(config('arena.cxx').'|'.implode(' ', $flags).'|'.$code);
        $dir = $this->workDir.DIRECTORY_SEPARATOR.'c-'.$key;
        $binary = $dir.DIRECTORY_SEPARATOR.$this->binaryName();

        // Cached result (same code compiled recently, e.g. "Run" then "Submit").
        if (is_file($dir.DIRECTORY_SEPARATOR.'result.json')) {
            $cached = json_decode((string) file_get_contents($dir.DIRECTORY_SEPARATOR.'result.json'), true);
            if (is_array($cached) && (! $cached['ok'] || is_file($binary))) {
                @touch($dir.DIRECTORY_SEPARATOR.'result.json');

                return $cached + ['binary' => $binary, 'notes' => $notes, 'cached' => true];
            }
        }

        $this->ensureDir($this->workDir);
        $this->cleanupOld();

        $tmp = $this->workDir.DIRECTORY_SEPARATOR.'t-'.Str::random(16);
        $this->ensureDir($tmp);
        file_put_contents($tmp.DIRECTORY_SEPARATOR.'main.cpp', $code);

        $start = microtime(true);
        $mode = $this->mode();
        $timeout = config('arena.compile_timeout');

        if ($mode === 'direct') {
            $cmd = array_merge([config('arena.cxx')], $flags, ['main.cpp', '-o', $this->binaryName()]);
            $p = new Process($cmd, $tmp);
            $p->setTimeout($timeout + 5);
            try {
                $p->run();
                $log = $p->getErrorOutput()."\n".$p->getOutput();
                $exit = $p->getExitCode();
            } catch (ProcessTimedOutException $e) {
                $log = 'Compilation took too long.';
                $exit = 124;
            } catch (\Throwable $e) {
                Log::error('arena compile failed to start', ['e' => $e->getMessage()]);

                return $this->systemError('The C++ compiler is not installed on this server. Ask your teacher to check the Arena setup.');
            }
        } else {
            $p = new Process(array_merge($this->sandboxPrefix(), ['compile', $tmp, config('arena.cxx')], $flags));
            $p->setTimeout($timeout + 10);
            try {
                $p->run();
            } catch (ProcessTimedOutException $e) {
                // handled below through the missing binary
            }
            $log = (string) @file_get_contents($tmp.DIRECTORY_SEPARATOR.'compile.log');
            $exitFile = $tmp.DIRECTORY_SEPARATOR.'compile.exit';
            $exit = is_file($exitFile) ? (int) trim((string) file_get_contents($exitFile)) : 1;
            if (! is_file($exitFile) && $log === '') {
                Log::error('arena sandbox compile failed', ['out' => $p->getOutput(), 'err' => $p->getErrorOutput()]);

                return $this->systemError('The code runner is not working right now. Please tell your teacher.');
            }
            if ($exit === 137 || $exit === 124) {
                $log .= "\nCompilation took too long.";
            }
        }

        // The compiler program itself is missing (cmd.exe 9009 / sh 127): a setup problem, not the student's.
        if ($exit === 9009 || ($exit === 127 && ! str_contains($log, 'main.cpp'))
            || preg_match('/is not recognized as an internal or external command|g\+\+: (command )?not found|No such file or directory.*g\+\+/i', $log)) {
            Log::error('arena compiler missing', ['log' => $log]);
            $this->removeDir($tmp);

            return $this->systemError('The C++ compiler is not installed on this server. Ask your teacher to check the Arena setup.');
        }

        $ms = (int) ((microtime(true) - $start) * 1000);
        $log = $this->cleanLog($log, $tmp);
        $ok = $exit === 0 && is_file($tmp.DIRECTORY_SEPARATOR.$this->binaryName());

        $result = [
            'ok' => $ok,
            'log' => mb_substr($log, 0, 8000),
            'diagnostics' => ErrorExplainer::parseDiagnostics($log),
            'ms' => $ms,
            'system_error' => null,
        ];
        file_put_contents($tmp.DIRECTORY_SEPARATOR.'result.json', json_encode($result));

        // Publish atomically so a parallel request never sees half a folder.
        if (! @rename($tmp, $dir)) {
            $this->removeDir($tmp);
            if (! is_file($binary) && $ok) {
                return $this->systemError('Please try again.');
            }
        }

        return $result + ['binary' => $binary, 'notes' => $notes, 'cached' => false];
    }

    /* ------------------------------------------------------------------ */
    /*  Run                                                                */
    /* ------------------------------------------------------------------ */

    /**
     * @param  array<string,string>  $files  files to create in the working folder before the run
     * @param  array<int,string>  $args  command-line arguments (Chapter 7.5)
     * @param  array<int,string>  $collect  files to read back after the run
     */
    public function run(string $binary, string $stdin = '', array $files = [], array $args = [], array $collect = []): array
    {
        $runDir = $this->workDir.DIRECTORY_SEPARATOR.'r-'.Str::random(16);
        $this->ensureDir($runDir);

        foreach ($files as $name => $content) {
            $safe = basename((string) $name);
            file_put_contents($runDir.DIRECTORY_SEPARATOR.$safe, (string) $content);
            @chmod($runDir.DIRECTORY_SEPARATOR.$safe, 0666);
        }

        $limit = (int) config('arena.run_timeout');
        $maxOut = (int) config('arena.max_output');
        $start = microtime(true);
        $mode = $this->mode();
        $timedOut = false;
        $outputLimited = false;

        if ($mode === 'direct') {
            $p = new Process(array_merge([$binary], array_map('strval', $args)), $runDir);
            $p->setInput($stdin);
            $p->setTimeout($limit + 0.5);
            $stdout = '';
            try {
                $p->run(function ($type, $buffer) use (&$stdout, $maxOut, &$outputLimited, $p) {
                    if ($type === Process::OUT) {
                        $stdout .= $buffer;
                        if (strlen($stdout) > $maxOut) {
                            $outputLimited = true;
                            $p->stop(0);
                        }
                    }
                });
                $exit = $p->getExitCode() ?? 1;
            } catch (ProcessTimedOutException $e) {
                $timedOut = true;
                $exit = 137;
            }
            $stderr = $p->getErrorOutput();
        } else {
            file_put_contents($runDir.DIRECTORY_SEPARATOR.'in.txt', $stdin);
            @chmod($runDir.DIRECTORY_SEPARATOR.'in.txt', 0644);
            $p = new Process(array_merge(
                $this->sandboxPrefix(),
                ['run', $runDir, $binary, (string) $limit, (string) config('arena.memory_kb')],
                array_map('strval', $args)
            ));
            $p->setTimeout($limit + 10);
            try {
                $p->run();
            } catch (ProcessTimedOutException $e) {
                $timedOut = true;
            }
            $stdout = (string) @file_get_contents($runDir.'/out.txt', false, null, 0, $maxOut + 1);
            $stderr = (string) @file_get_contents($runDir.'/err.txt', false, null, 0, 4000);
            $exit = is_file($runDir.'/exit.txt') ? (int) trim((string) file_get_contents($runDir.'/exit.txt')) : 137;
            if (strlen($stdout) > $maxOut || $exit === 153) {
                $outputLimited = true;
            }
        }

        $ms = (int) ((microtime(true) - $start) * 1000);

        $collected = [];
        foreach ($collect as $name) {
            $path = $runDir.DIRECTORY_SEPARATOR.basename($name);
            $collected[$name] = is_file($path) ? (string) file_get_contents($path, false, null, 0, $maxOut) : null;
        }

        $this->removeDir($runDir);

        if ($exit === 137 && $ms >= $limit * 900) {
            $timedOut = true;
        }

        [$status, $signal] = $this->classifyExit($exit, $timedOut, $outputLimited);

        return [
            'status' => $status,          // ok | exit_code | timeout | output_limit | crash
            'signal' => $signal,          // segfault | fpe | abort | memory | null
            'exit' => $exit,
            'stdout' => mb_substr($stdout, 0, $maxOut),
            'stderr' => mb_substr($this->cleanLog($stderr, $runDir), 0, 2000),
            'files' => $collected,
            'ms' => $ms,
        ];
    }

    /* ------------------------------------------------------------------ */
    /*  Helpers                                                            */
    /* ------------------------------------------------------------------ */

    /**
     * Turbo C++ compatibility: the module uses void main() and iostream.h.
     *
     * @return array{0:string,1:array<int,string>}
     */
    public function prepareSource(string $code): array
    {
        $notes = [];
        $code = str_replace("\r\n", "\n", $code);

        if (preg_match('/\bvoid\s+main\s*\(/', $code)) {
            $code = preg_replace('/\bvoid\s+main\s*\(/', 'int main(', $code);
            $notes[] = 'Your code uses "void main()" (old Turbo C++ style from the module). Modern C++ requires "int main()", so the Arena changed it for you.';
        }
        if (preg_match('/#\s*include\s*<\s*(iostream|fstream|iomanip)\.h\s*>/', $code)) {
            $notes[] = 'Old header detected (e.g. <iostream.h>). It still works here, but modern C++ writes "#include <iostream>" plus "using namespace std;".';
        }
        if (preg_match('/\bsystem\s*\(\s*"(pause|cls|clear)"\s*\)/i', $code)) {
            $code = preg_replace('/\bsystem\s*\(\s*"(pause|cls|clear)"\s*\)/i', '0', $code);
            $notes[] = 'system("pause") / system("cls") only work on a Windows desktop, so the Arena skips them.';
        }
        if (preg_match('/#\s*include\s*<\s*conio\.h\s*>/', $code)) {
            $notes[] = '<conio.h> (getch, clrscr) is Turbo C++ only. Here getch() and clrscr() do nothing.';
        }

        return [$code, $notes];
    }

    private function flags(): array
    {
        $flags = preg_split('/\s+/', trim((string) config('arena.cxx_flags'))) ?: [];
        $compat = config('arena.compat_dir');
        if ($compat && is_dir($compat)) {
            // -idirafter: only used when the real header doesn't exist (iostream.h, conio.h ...)
            $flags[] = '-idirafter';
            $flags[] = $compat;
        }
        if (is_dir('/opt/arena-pch')) {
            $flags[] = '-I/opt/arena-pch';
        }

        return array_values(array_filter($flags, fn ($f) => $f !== ''));
    }

    private function classifyExit(int $exit, bool $timedOut, bool $outputLimited): array
    {
        if ($timedOut) {
            return ['timeout', null];
        }
        if ($outputLimited) {
            return ['output_limit', null];
        }
        if ($exit === 0) {
            return ['ok', null];
        }

        // Linux: 128 + signal number
        $linux = [139 => 'segfault', 136 => 'fpe', 134 => 'abort', 137 => 'memory', 152 => 'timeout', 135 => 'segfault'];
        if (isset($linux[$exit])) {
            return $linux[$exit] === 'timeout' ? ['timeout', null] : ['crash', $linux[$exit]];
        }
        // Windows NTSTATUS codes (local development)
        $windows = [
            3221225477 => 'segfault', -1073741819 => 'segfault',
            3221225620 => 'fpe', -1073741676 => 'fpe',
            3221225725 => 'segfault', -1073741571 => 'segfault', // stack overflow
            3 => 'abort', 3221226505 => 'abort', -1073740791 => 'abort',
        ];
        if (isset($windows[$exit])) {
            return ['crash', $windows[$exit]];
        }

        return ['exit_code', null];
    }

    private function mode(): string
    {
        if ($this->mode !== null) {
            return $this->mode;
        }
        $configured = config('arena.sandbox');
        $script = config('arena.sandbox_script');

        if ($configured === 'direct' || PHP_OS_FAMILY === 'Windows' || ! is_file($script)) {
            return $this->mode = 'direct';
        }
        if ($configured === 'sudo') {
            return $this->mode = 'sudo';
        }

        // auto: check once whether sudo to the sandbox user works on this host
        return $this->mode = Cache::remember('arena.sandbox_mode', 600, function () use ($script) {
            try {
                $p = new Process(['sudo', '-n', '-u', config('arena.sandbox_user'), $script, 'selftest']);
                $p->setTimeout(10);
                $p->run();
                if ($p->isSuccessful() && str_contains($p->getOutput(), 'sandbox-ok')) {
                    return 'sudo';
                }
                Log::warning('arena: sudo sandbox unavailable, running student code as web user', ['err' => $p->getErrorOutput()]);
            } catch (\Throwable $e) {
                Log::warning('arena: sudo sandbox check failed', ['e' => $e->getMessage()]);
            }

            return 'script';
        });
    }

    private function sandboxPrefix(): array
    {
        $script = config('arena.sandbox_script');

        return $this->mode() === 'sudo'
            ? ['sudo', '-n', '-u', config('arena.sandbox_user'), $script]
            : [$script];
    }

    private function binaryName(): string
    {
        return PHP_OS_FAMILY === 'Windows' ? 'prog.exe' : 'prog';
    }

    private function cleanLog(string $log, string $dir): string
    {
        $log = str_replace([$dir.DIRECTORY_SEPARATOR, $dir.'/', $dir], '', $log);
        $log = preg_replace('#(/opt/arena-pch/|'.preg_quote((string) config('arena.compat_dir'), '#').'[/\\\\]?)#', '', $log);

        return trim((string) $log);
    }

    private function systemError(string $message): array
    {
        return ['ok' => false, 'log' => '', 'diagnostics' => [], 'ms' => 0, 'system_error' => $message, 'binary' => null, 'notes' => [], 'cached' => false];
    }

    /** Only a few compiles at a time, so a classroom of 40 students can't overload a small server. */
    private function withSlot(callable $fn): mixed
    {
        $lockDir = $this->workDir.DIRECTORY_SEPARATOR.'locks';
        $this->ensureDir($lockDir);
        $slots = max(1, (int) config('arena.max_parallel'));
        $deadline = microtime(true) + (int) config('arena.queue_wait');

        do {
            for ($i = 0; $i < $slots; $i++) {
                $h = fopen($lockDir.DIRECTORY_SEPARATOR."slot-$i.lock", 'c');
                if ($h && flock($h, LOCK_EX | LOCK_NB)) {
                    try {
                        return $fn();
                    } finally {
                        flock($h, LOCK_UN);
                        fclose($h);
                    }
                }
                if ($h) {
                    fclose($h);
                }
            }
            usleep(150000);
        } while (microtime(true) < $deadline);

        return [
            'compile' => $this->systemError('The Arena is very busy right now (many students are compiling). Wait a few seconds and press Run again.'),
            'runs' => [],
        ];
    }

    private function ensureDir(string $dir): void
    {
        if (! is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        @chmod($dir, 0777);
    }

    /** Delete cached compiles older than 20 minutes (checked at most once a minute). */
    private function cleanupOld(): void
    {
        if (! Cache::add('arena.cleanup', 1, 60)) {
            return;
        }
        foreach (['c', 't', 'r'] as $prefix) {
            foreach (glob($this->workDir.DIRECTORY_SEPARATOR.$prefix.'-*', GLOB_ONLYDIR) ?: [] as $d) {
                $touched = max((int) @filemtime($d.DIRECTORY_SEPARATOR.'result.json'), (int) @filemtime($d));
                if ($touched < time() - 1200) {
                    $this->removeDir($d);
                }
            }
        }
    }

    private function removeDir(string $dir): void
    {
        if (! is_dir($dir)) {
            return;
        }
        $items = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($items as $item) {
            $item->isDir() ? @rmdir($item->getPathname()) : @unlink($item->getPathname());
        }
        @rmdir($dir);

        if (is_dir($dir) && $this->mode() !== 'direct') {
            // Files created by the student program belong to the sandbox user.
            (new Process(array_merge($this->sandboxPrefix(), ['clean', $dir])))->run();
        }
    }
}
