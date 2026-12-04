<?php

namespace App\Arena;

/**
 * Grades one answer for one level. Every C++ answer is checked by
 * really compiling it with g++ and running the level's tests.
 */
class Checker
{
    public function __construct(
        private LevelRepository $levels,
        private CppRunner $runner,
    ) {}

    public function check(array $level, array $input): array
    {
        return match ($level['mode']) {
            'blocks' => $this->checkBlocks($level, $input['order'] ?? []),
            'predict' => $this->checkPredict($level, $input['answer'] ?? ''),
            'quiz' => $this->checkQuiz($level, $input['answers'] ?? []),
            'fill' => $this->checkFill($level, $input['slots'] ?? []),
            'code', 'debug' => $this->checkCode($level, (string) ($input['code'] ?? '')),
            default => ['pass' => false, 'message' => 'Unknown level type.'],
        };
    }

    /* ------------------------------------------------------------------ */

    private function checkBlocks(array $level, array $order): array
    {
        $lines = collect($this->levels->blockLines($level))->keyBy('id');
        $chosen = [];
        foreach ($order as $id) {
            if (isset($lines[$id])) {
                $chosen[] = $lines[$id]['text'];
            }
        }
        $solution = collect($this->levels->blockLines($level))->where('decoy', false)->pluck('text')->all();

        if ($chosen === $solution) {
            return ['pass' => true, 'message' => 'Perfect order! 🎉'];
        }
        foreach ($level['alternatives'] ?? [] as $alt) {
            if ($chosen === array_map('trim', $alt)) {
                return ['pass' => true, 'message' => 'Correct — that order works too! 🎉'];
            }
        }
        if (! $chosen) {
            return ['pass' => false, 'message' => 'Drag blocks into the program area first.', 'error_key' => 'empty'];
        }

        $usedDecoy = $lines->whereIn('id', $order)->where('decoy', true)->isNotEmpty();

        // C++ blocks: a different order can still be a correct program — let g++ decide.
        if (($level['lang'] ?? 'cpp') === 'cpp' && ! empty($level['tests'])) {
            $prefix = isset($level['fixed_top']) ? trim($level['fixed_top'])."\n" : '';
            $result = $this->runTests($level, $prefix.implode("\n", $chosen));
            if ($result['pass']) {
                $result['message'] = 'It compiles and passes every test — a valid order! 🎉';

                return $result;
            }
            $result['message'] = $usedDecoy
                ? 'Not yet. Careful: at least one block you used is a trap (a decoy that does not belong).'
                : ($result['message'] ?? 'Not yet — check the order of the blocks.');
            $result['first_wrong'] = $this->firstWrong($chosen, $solution);

            return $result;
        }

        return [
            'pass' => false,
            'message' => $usedDecoy
                ? 'Not yet. At least one block you used does not belong in this solution.'
                : (count($chosen) < count($solution) ? 'Some blocks are still missing.' : 'The order is not right yet.'),
            'first_wrong' => $this->firstWrong($chosen, $solution),
            'error_key' => $usedDecoy ? 'decoy_used' : 'wrong_order',
        ];
    }

    private function firstWrong(array $chosen, array $solution): ?int
    {
        foreach ($chosen as $i => $text) {
            if (($solution[$i] ?? null) !== $text) {
                return $i;
            }
        }

        return count($chosen) < count($solution) ? count($chosen) : null;
    }

    private function checkPredict(array $level, mixed $answer): array
    {
        if (isset($level['options'])) {
            $ok = (int) $answer === (int) $level['answer'];

            return [
                'pass' => $ok,
                'message' => $ok ? 'Correct prediction! 🔮' : 'Not that one. Trace the code line by line and keep track of every variable.',
                'error_key' => $ok ? null : 'wrong_trace',
            ];
        }

        $given = $this->tokens((string) $answer);
        foreach (array_merge([$level['answer']], $level['accept'] ?? []) as $expected) {
            if ($given === $this->tokens((string) $expected)) {
                return ['pass' => true, 'message' => 'Exactly what the program prints! 🔮'];
            }
        }

        return ['pass' => false, 'message' => 'That is not what the program prints. Trace it step by step — write each variable value on paper.', 'error_key' => 'wrong_trace'];
    }

    private function checkQuiz(array $level, array $answers): array
    {
        $wrong = [];
        foreach ($level['questions'] as $i => $q) {
            if (! isset($answers[$i]) || (int) $answers[$i] !== (int) $q['answer']) {
                $wrong[] = $i;
            }
        }
        $total = count($level['questions']);

        return [
            'pass' => ! $wrong,
            'wrong' => $wrong,
            'message' => ! $wrong
                ? "All $total correct! 🧠"
                : (count($wrong) === 1 ? '1 answer is not right yet — it is marked.' : count($wrong).' answers are not right yet — they are marked.'),
            'error_key' => $wrong ? 'quiz_wrong' : null,
        ];
    }

    private function checkFill(array $level, array $slots): array
    {
        $wrong = [];
        foreach ($level['slots'] as $i => $slot) {
            $given = $this->squash((string) ($slots[$i] ?? ''));
            $accepted = array_map(fn ($a) => $this->squash((string) $a), (array) $slot['answer']);
            if (! in_array($given, $accepted, true)) {
                $wrong[] = $i;
            }
        }

        return [
            'pass' => ! $wrong,
            'wrong' => $wrong,
            'message' => ! $wrong ? 'Every slot is correct! 🧩' : 'Some slots are not right yet — they are marked in red.',
            'error_key' => $wrong ? 'fill_wrong' : null,
        ];
    }

    private function checkCode(array $level, string $code): array
    {
        if (trim($code) === '') {
            return ['pass' => false, 'message' => 'Write some code first.', 'error_key' => 'empty'];
        }
        $rules = SourceGuard::ruleViolations($code, $level);
        $result = $this->runTests($level, $code);
        if ($rules && ($result['pass'] ?? false)) {
            return [
                'pass' => false,
                'message' => 'The output is right, but this level has a rule: '.implode(' ', $rules),
                'tests' => $result['tests'] ?? [],
                'notes' => $result['notes'] ?? [],
                'error_key' => 'rule',
            ];
        }

        return $result;
    }

    /* ------------------------------------------------------------------ */

    /** Compile once and run every test of the level. */
    public function runTests(array $level, string $code): array
    {
        if ($blocked = SourceGuard::blocked($code)) {
            return ['pass' => false, 'message' => $blocked, 'error_key' => 'blocked'];
        }

        $tests = $level['tests'] ?? [];
        $jobs = array_map(fn ($t) => [
            'in' => $t['in'] ?? '',
            'files' => $t['files'] ?? [],
            'args' => $t['args'] ?? [],
            'collect' => array_keys($t['expect_files'] ?? []),
        ], $tests);

        $out = $this->runner->compileAndRun($code, $jobs);
        $compile = $out['compile'];

        if ($compile['system_error']) {
            return ['pass' => false, 'message' => $compile['system_error'], 'error_key' => 'system'];
        }
        if (! $compile['ok']) {
            $first = collect($compile['diagnostics'])->firstWhere('type', 'error');

            return [
                'pass' => false,
                'message' => '🛠 Compile error — g++ could not build your program. Read the first error below.',
                'compile' => $this->publicCompile($compile),
                'notes' => $compile['notes'],
                'error_key' => $first['key'] ?? 'compile_error',
            ];
        }

        $results = [];
        $allPass = true;
        $errorKey = null;
        foreach ($tests as $i => $t) {
            $run = $out['runs'][$i];
            $hidden = ! empty($t['hidden']);
            $item = [
                'name' => $t['name'] ?? ($hidden ? 'Hidden test '.($i + 1) : 'Test '.($i + 1)),
                'hidden' => $hidden,
                'ms' => $run['ms'],
            ];

            if (in_array($run['status'], ['timeout', 'crash', 'output_limit'], true)) {
                [$key, $text] = ErrorExplainer::runtime($run);
                $item += ['pass' => false, 'message' => $text];
                $errorKey ??= $key;
            } else {
                $match = $this->matches($run['stdout'], (string) ($t['out'] ?? ''), $t['match'] ?? $level['match'] ?? 'tokens');
                $fileProblem = null;
                foreach ($t['expect_files'] ?? [] as $name => $expected) {
                    $got = $run['files'][$name] ?? null;
                    if ($got === null) {
                        $fileProblem = "The file \"$name\" was not created.";
                    } elseif (! $this->matches($got, $expected, 'tokens')) {
                        $fileProblem = "The file \"$name\" does not contain the expected text.";
                    }
                }
                $pass = $match && $fileProblem === null;
                $item += [
                    'pass' => $pass,
                    'message' => $pass ? null : ($fileProblem ?? $this->diffHint($run['stdout'], (string) ($t['out'] ?? ''))),
                ];
                if (! $pass) {
                    $errorKey ??= $fileProblem ? 'file_output' : 'wrong_output';
                }
                if ($run['status'] === 'exit_code' && ! $pass) {
                    $item['message'] .= ' (Your program also ended with exit code '.$run['exit'].'.)';
                }
            }

            if (! $hidden) {
                $item += [
                    'input' => $t['in'] ?? '',
                    'expected' => (string) ($t['out'] ?? ''),
                    'got' => $run['stdout'],
                    'stderr' => $run['stderr'] ?: null,
                ];
            }
            $allPass = $allPass && $item['pass'];
            $results[] = $item;
        }

        $passed = count(array_filter($results, fn ($r) => $r['pass']));

        return [
            'pass' => $allPass,
            'message' => $allPass
                ? '✅ Compiled with g++ and passed all '.count($results).' tests!'
                : "Compiled ✔ — passed $passed of ".count($results).' tests.',
            'compile' => $this->publicCompile($compile),
            'tests' => $results,
            'notes' => $compile['notes'],
            'error_key' => $allPass ? null : $errorKey,
        ];
    }

    /** Free run with custom input (the "Run" button and the Playground). */
    public function runOnce(string $code, string $stdin, array $files = [], array $args = []): array
    {
        if ($blocked = SourceGuard::blocked($code)) {
            return ['ok' => false, 'message' => $blocked, 'error_key' => 'blocked'];
        }
        $out = $this->runner->compileAndRun($code, [['in' => $stdin, 'files' => $files, 'args' => $args]]);
        $compile = $out['compile'];
        if ($compile['system_error']) {
            return ['ok' => false, 'message' => $compile['system_error'], 'error_key' => 'system'];
        }
        if (! $compile['ok']) {
            $first = collect($compile['diagnostics'])->firstWhere('type', 'error');

            return [
                'ok' => false,
                'message' => '🛠 Compile error',
                'compile' => $this->publicCompile($compile),
                'notes' => $compile['notes'],
                'error_key' => $first['key'] ?? 'compile_error',
            ];
        }
        $run = $out['runs'][0];
        $runtime = in_array($run['status'], ['timeout', 'crash', 'output_limit'], true) ? ErrorExplainer::runtime($run) : null;

        return [
            'ok' => $runtime === null,
            'message' => $runtime[1] ?? ($run['status'] === 'exit_code' ? 'Program ended with exit code '.$run['exit'].'.' : 'Program finished.'),
            'stdout' => $run['stdout'],
            'stderr' => $run['stderr'],
            'ms' => $run['ms'],
            'compile' => $this->publicCompile($compile),
            'notes' => $compile['notes'],
            'error_key' => $runtime[0] ?? null,
        ];
    }

    private function publicCompile(array $compile): array
    {
        return [
            'ok' => $compile['ok'],
            'log' => $compile['log'],
            'diagnostics' => $compile['diagnostics'],
            'ms' => $compile['ms'],
            'cached' => $compile['cached'] ?? false,
        ];
    }

    /* ------------------------------------------------------------------ */

    public function matches(string $got, string $expected, string $mode): bool
    {
        return match ($mode) {
            'exact' => $this->lines($got) === $this->lines($expected),
            'tail' => $this->endsWith($this->tokens($got), $this->tokens($expected)),
            'ci' => $this->tokens(mb_strtolower($got)) === $this->tokens(mb_strtolower($expected)),
            default => $this->tokens($got) === $this->tokens($expected),
        };
    }

    private function endsWith(array $haystack, array $needle): bool
    {
        if (! $needle) {
            return true;
        }

        return array_slice($haystack, -count($needle)) === $needle;
    }

    private function lines(string $s): array
    {
        $lines = array_map('rtrim', preg_split('/\R/', str_replace("\r", '', $s)));
        while ($lines && end($lines) === '') {
            array_pop($lines);
        }

        return $lines;
    }

    private function tokens(string $s): array
    {
        $s = trim(str_replace("\r", '', $s));

        return $s === '' ? [] : preg_split('/\s+/u', $s);
    }

    private function squash(string $s): string
    {
        return preg_replace('/\s+/', '', $s);
    }

    private function diffHint(string $got, string $expected): string
    {
        if (trim($got) === '') {
            return 'Your program printed nothing.';
        }
        $g = $this->lines($got);
        $e = $this->lines($expected);
        foreach ($e as $i => $line) {
            $gl = $g[$i] ?? null;
            if ($gl === null) {
                return 'Your output is too short — line '.($i + 1).' is missing.';
            }
            if (preg_replace('/\s+/', ' ', trim($gl)) !== preg_replace('/\s+/', ' ', trim($line))) {
                return 'First difference on line '.($i + 1).': expected "'.mb_strimwidth(trim($line), 0, 60, '…').'" but got "'.mb_strimwidth(trim($gl), 0, 60, '…').'".';
            }
        }

        return count($g) > count($e) ? 'Your output has extra lines at the end.' : 'The output is different from what was expected.';
    }
}
