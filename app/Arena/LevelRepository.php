<?php

namespace App\Arena;

/**
 * Loads the level files in resources/arena and prepares the
 * "public" version of a level that is safe to send to the browser
 * (no answers, no reference solutions, no hidden tests).
 */
class LevelRepository
{
    private static ?array $levels = null;

    private static ?array $tiers = null;

    public function tiers(): array
    {
        return self::$tiers ??= require resource_path('arena/tiers.php');
    }

    public function tier(int $number): ?array
    {
        return $this->tiers()[$number] ?? null;
    }

    /** @return array<int, array> id => level */
    public function all(): array
    {
        if (self::$levels !== null) {
            return self::$levels;
        }
        $levels = [];
        foreach (array_keys($this->tiers()) as $tier) {
            $file = resource_path(sprintf('arena/levels/tier-%02d.php', $tier));
            if (! is_file($file)) {
                continue;
            }
            $position = 0;
            foreach (require $file as $level) {
                $level['tier'] = $tier;
                $level['position'] = ++$position;
                $level['xp'] = $level['xp'] ?? (10 + 2 * $tier);
                $level['concepts'] = $level['concepts'] ?? [];
                $level['hints'] = $level['hints'] ?? [];
                $levels[$level['id']] = $level;
            }
        }
        ksort($levels);

        return self::$levels = $levels;
    }

    public function find(int $id): ?array
    {
        return $this->all()[$id] ?? null;
    }

    public function byTier(int $tier): array
    {
        return array_values(array_filter($this->all(), fn ($l) => $l['tier'] === $tier));
    }

    public function next(array $level): ?array
    {
        $ids = array_keys($this->all());
        $i = array_search($level['id'], $ids, true);

        return $i !== false && isset($ids[$i + 1]) ? $this->find($ids[$i + 1]) : null;
    }

    public function previous(array $level): ?array
    {
        $ids = array_keys($this->all());
        $i = array_search($level['id'], $ids, true);

        return $i ? $this->find($ids[$i - 1]) : null;
    }

    public function placement(): array
    {
        return require resource_path('arena/placement.php');
    }

    public function manual(): array
    {
        return require resource_path('arena/manual.php');
    }

    public function playgroundExamples(): array
    {
        return require resource_path('arena/examples.php');
    }

    public function concepts(): array
    {
        return require resource_path('arena/concepts.php');
    }

    /* ------------------------------------------------------------------ */

    /** Lines of a blocks level, in solution order: [ ['id'=>..., 'text'=>...], ... ] */
    public function blockLines(array $level): array
    {
        $lines = [];
        $i = 0;
        foreach (preg_split('/\R/', trim($level['solution'])) as $line) {
            if (trim($line) === '') {
                continue;
            }
            $lines[] = ['id' => $this->blockId($level, $i++), 'text' => trim($line), 'decoy' => false];
        }
        foreach ($level['decoys'] ?? [] as $decoy) {
            $lines[] = ['id' => $this->blockId($level, $i++), 'text' => trim($decoy), 'decoy' => true];
        }

        return $lines;
    }

    private function blockId(array $level, int $index): string
    {
        return substr(hash_hmac('sha256', $level['id'].'|'.$index, (string) config('app.key')), 0, 10);
    }

    /** Everything the browser needs — and nothing that gives the answer away. */
    public function publicLevel(array $level, int $seed): array
    {
        $tier = $this->tier($level['tier']);
        $public = [
            'id' => $level['id'],
            'tier' => $level['tier'],
            'tierTitle' => $tier['title'] ?? '',
            'position' => $level['position'],
            'title' => $level['title'],
            'mode' => $level['mode'],
            'game' => $level['game'] ?? null,
            'chapter' => $level['chapter'] ?? null,
            'concepts' => $level['concepts'],
            'story' => $level['story'] ?? null,
            'task' => $level['task'] ?? '',
            'xp' => $level['xp'],
            'hintCount' => count($level['hints']),
            'lang' => $level['lang'] ?? 'cpp',
            'visual' => $level['visual'] ?? null,
        ];

        switch ($level['mode']) {
            case 'blocks':
                $blocks = array_map(fn ($b) => ['id' => $b['id'], 'text' => $b['text']], $this->blockLines($level));
                mt_srand($seed * 7919 + $level['id']);
                shuffle($blocks);
                mt_srand();
                $public['blocks'] = $blocks;
                $public['fixedTop'] = $level['fixed_top'] ?? null;
                $public['tests'] = $this->visibleTests($level);
                break;

            case 'predict':
                $public['code'] = trim($level['code']);
                $public['stdin'] = $level['stdin'] ?? null;
                $public['options'] = $level['options'] ?? null;
                break;

            case 'quiz':
                $public['questions'] = array_map(fn ($q) => [
                    'q' => $q['q'],
                    'code' => $q['code'] ?? null,
                    'options' => $q['options'],
                ], $level['questions']);
                break;

            case 'fill':
                $public['template'] = trim($level['template']);
                $public['slots'] = array_map(fn ($s) => [
                    'options' => $s['options'] ?? null,
                    'width' => $s['width'] ?? null,
                ], $level['slots']);
                break;

            case 'code':
            case 'debug':
                $public['starter'] = rtrim($level['starter'] ?? "#include <iostream>\nusing namespace std;\n\nint main() {\n    \n    return 0;\n}")."\n";
                $public['tests'] = $this->visibleTests($level);
                $public['hiddenTests'] = count(array_filter($level['tests'] ?? [], fn ($t) => ! empty($t['hidden'])));
                $public['rules'] = array_values(array_merge(
                    array_values($level['require'] ?? []),
                    array_values($level['forbid'] ?? [])
                ));
                $public['sampleInput'] = $level['tests'][0]['in'] ?? '';
                break;
        }

        return $public;
    }

    private function visibleTests(array $level): array
    {
        $out = [];
        foreach ($level['tests'] ?? [] as $i => $t) {
            if (! empty($t['hidden'])) {
                continue;
            }
            $out[] = [
                'name' => $t['name'] ?? 'Example '.($i + 1),
                'in' => $t['in'] ?? '',
                'out' => $t['out'] ?? '',
                'files' => $t['files'] ?? null,
                'args' => $t['args'] ?? null,
            ];
        }

        return $out;
    }
}
