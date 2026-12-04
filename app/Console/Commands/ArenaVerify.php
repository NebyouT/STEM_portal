<?php

namespace App\Console\Commands;

use App\Arena\Checker;
use App\Arena\CppRunner;
use App\Arena\LevelRepository;
use Illuminate\Console\Command;

/**
 * Checks every Code Arena level with the real compiler:
 *  - reference solutions of code/debug levels pass all tests
 *  - the broken starter of debug levels does NOT pass
 *  - block levels compile and pass in solution order
 *  - predict answers equal the real program output
 *  - playground examples compile and run
 */
class ArenaVerify extends Command
{
    protected $signature = 'arena:verify {--level= : only this level id} {--no-compile : structure checks only}';

    protected $description = 'Validate all Code Arena levels (compiles every solution with g++)';

    public function handle(LevelRepository $repo, Checker $checker, CppRunner $runner): int
    {
        $failures = 0;
        $ids = [];
        $levels = $repo->all();
        $compile = ! $this->option('no-compile');

        if ($compile) {
            $status = $runner->status();
            $this->info('Compiler: '.($status['compiler'] ?? 'NOT FOUND').' | sandbox mode: '.$status['mode']);
            if (! $status['compiler']) {
                $this->error('g++ not found. Set ARENA_CXX or run with --no-compile.');

                return self::FAILURE;
            }
        }

        foreach ($levels as $id => $level) {
            if ($this->option('level') && (int) $this->option('level') !== $id) {
                continue;
            }
            $problems = $this->structure($level, $ids);
            $ids[] = $id;

            if ($compile && ! $problems) {
                $problems = array_merge($problems, $this->compileChecks($level, $repo, $checker));
            }

            if ($problems) {
                $failures++;
                $this->error("✗ #$id {$level['title']}");
                foreach ($problems as $p) {
                    $this->line("    - $p");
                }
            } else {
                $this->line("<info>✓</info> #$id [{$level['mode']}] {$level['title']}");
            }
        }

        if ($compile && ! $this->option('level')) {
            foreach ($repo->playgroundExamples() as $ex) {
                $r = $checker->runOnce($ex['code'], $ex['stdin'] ?? '');
                if (! ($r['ok'] ?? false)) {
                    $failures++;
                    $this->error("✗ Example: {$ex['title']} — ".($r['message'] ?? '').' '.($r['compile']['log'] ?? ''));
                } else {
                    $this->line("<info>✓</info> Example: {$ex['title']}");
                }
            }
            foreach ($repo->placement() as $i => $q) {
                if (! isset($q['options'][$q['answer']])) {
                    $failures++;
                    $this->error('✗ Placement question '.($i + 1).' has no valid answer index');
                }
            }
        }

        $this->newLine();
        if ($failures) {
            $this->error("$failures problem(s) found in ".count($levels).' levels.');

            return self::FAILURE;
        }
        $this->info('All '.count($levels).' levels are valid.');

        return self::SUCCESS;
    }

    private function structure(array $level, array $seen): array
    {
        $p = [];
        foreach (['id', 'title', 'mode', 'task'] as $key) {
            if (empty($level[$key])) {
                $p[] = "missing '$key'";
            }
        }
        if (in_array($level['id'], $seen, true)) {
            $p[] = 'duplicate id';
        }
        if (count($level['hints']) !== 3) {
            $p[] = 'needs exactly 3 hints (nudge, diagnostic, scaffold)';
        }
        switch ($level['mode']) {
            case 'quiz':
                foreach ($level['questions'] ?? [] as $i => $q) {
                    if (! isset($q['options'][$q['answer']])) {
                        $p[] = "question $i answer index invalid";
                    }
                }
                break;
            case 'fill':
                preg_match_all('/\[\[(\d+)\]\]/', $level['template'], $m);
                if (count(array_unique($m[1])) !== count($level['slots'])) {
                    $p[] = 'slot markers do not match slots';
                }
                foreach ($level['slots'] as $i => $s) {
                    foreach ((array) $s['answer'] as $a) {
                        if (isset($s['options']) && ! in_array($a, $s['options'], true) && $a === ((array) $s['answer'])[0]) {
                            $p[] = "slot $i: answer '$a' not among options";
                        }
                    }
                }
                break;
            case 'predict':
                if (isset($level['options']) && ! isset($level['options'][$level['answer']])) {
                    $p[] = 'answer index invalid';
                }
                break;
            case 'code':
            case 'debug':
                if (empty($level['solution']) || empty($level['tests'])) {
                    $p[] = 'needs solution and tests';
                }
                if ($level['mode'] === 'debug' && empty($level['starter'])) {
                    $p[] = 'debug level needs a broken starter';
                }
                break;
            case 'blocks':
                if (empty($level['solution'])) {
                    $p[] = 'needs solution';
                }
                break;
            default:
                $p[] = 'unknown mode';
        }

        return $p;
    }

    private function compileChecks(array $level, LevelRepository $repo, Checker $checker): array
    {
        $p = [];
        switch ($level['mode']) {
            case 'code':
            case 'debug':
                $r = $checker->check($level, ['code' => $level['solution']]);
                if (! $r['pass']) {
                    $p[] = 'reference solution fails: '.$this->why($r);
                }
                if ($level['mode'] === 'debug') {
                    $r = $checker->check($level, ['code' => $level['starter']]);
                    if ($r['pass']) {
                        $p[] = 'broken starter already passes';
                    }
                }
                break;

            case 'blocks':
                if (($level['lang'] ?? 'cpp') === 'cpp') {
                    $order = collect($repo->blockLines($level))->where('decoy', false)->pluck('id')->all();
                    $prefix = isset($level['fixed_top']) ? $level['fixed_top']."\n" : '';
                    $code = $prefix.collect($repo->blockLines($level))->where('decoy', false)->pluck('text')->implode("\n");
                    $r = $checker->runTests($level, $code);
                    if (! $r['pass']) {
                        $p[] = 'block solution fails: '.$this->why($r);
                    }
                    if (! $checker->check($level, ['order' => $order])['pass']) {
                        $p[] = 'exact order check fails';
                    }
                }
                break;

            case 'predict':
                $r = $checker->runOnce($level['code'], $level['stdin'] ?? '');
                if (! ($r['ok'] ?? false)) {
                    $p[] = 'predict code does not run: '.$this->why($r);
                    break;
                }
                $expected = isset($level['options']) ? $level['options'][$level['answer']] : $level['answer'];
                $mode = isset($level['options']) ? 'exact' : 'tokens';
                if (! $checker->matches($r['stdout'], (string) $expected, $mode)) {
                    $p[] = 'predicted answer is wrong. Real output: '.json_encode($r['stdout']);
                }
                break;
        }

        return $p;
    }

    private function why(array $r): string
    {
        $parts = [$r['message'] ?? ''];
        if (! empty($r['compile']['log']) && ! ($r['compile']['ok'] ?? true)) {
            $parts[] = mb_substr($r['compile']['log'], 0, 400);
        }
        foreach ($r['tests'] ?? [] as $t) {
            if (! $t['pass']) {
                $parts[] = $t['name'].': '.($t['message'] ?? '').(isset($t['got']) ? ' got='.json_encode($t['got']) : '');
            }
        }

        return implode(' | ', array_filter($parts));
    }
}
