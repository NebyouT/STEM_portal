<?php

namespace App\Arena;

use App\Models\ArenaAttempt;
use App\Models\ArenaPlayer;
use App\Models\ArenaProgress;
use App\Models\ArenaSetting;
use Illuminate\Support\Collection;

/**
 * Unlock rules, stars/XP, concept mastery and recommendations.
 */
class Progression
{
    public function __construct(private LevelRepository $levels) {}

    /** @return Collection<int, ArenaProgress> keyed by level_id */
    public function progressMap(ArenaPlayer $player): Collection
    {
        return $player->progress()->get()->keyBy('level_id');
    }

    public function freePlay(): bool
    {
        return (bool) ArenaSetting::get('free_play', false);
    }

    public function openTier(): int
    {
        return (int) ArenaSetting::get('open_tier', 1);
    }

    public function completedInTier(int $tier, Collection $map): int
    {
        return collect($this->levels->byTier($tier))
            ->filter(fn ($l) => optional($map->get($l['id']))->isCompleted())
            ->count();
    }

    public function tierUnlocked(ArenaPlayer $player, int $tier, Collection $map): bool
    {
        if ($tier <= 1 || $this->freePlay() || $tier <= max($player->start_tier, $this->openTier())) {
            return true;
        }
        $needed = min(config('arena.tier_unlock_threshold', 7), count($this->levels->byTier($tier - 1)));

        return $this->tierUnlocked($player, $tier - 1, $map) && $this->completedInTier($tier - 1, $map) >= $needed;
    }

    public function levelUnlocked(ArenaPlayer $player, array $level, Collection $map): bool
    {
        if (! $this->tierUnlocked($player, $level['tier'], $map)) {
            return false;
        }
        if ($this->freePlay() || $level['position'] === 1) {
            return true;
        }
        $prev = $this->levels->previous($level);
        if (! $prev || $prev['tier'] !== $level['tier']) {
            return true;
        }
        $p = $map->get($prev['id']);
        // Completed — or really tried (3+ attempts and every hint) so nobody gets stuck forever.
        return $p && ($p->isCompleted() || ($p->attempts >= 3 && $p->hints_used >= count($prev['hints'])));
    }

    /** 3 stars, minus one for the 2nd hint, one for the 3rd hint and one for 5+ failed tries. */
    public function stars(int $hintsUsed, int $failedAttempts): int
    {
        $stars = 3 - max(0, $hintsUsed - 1);
        if ($failedAttempts >= 5) {
            $stars--;
        }

        return max(1, $stars);
    }

    /**
     * Save the result of a check. Returns what changed (stars, xp gained, first completion).
     */
    public function record(ArenaPlayer $player, array $level, bool $pass, ?int $elapsedMs, ?string $code): array
    {
        $progress = ArenaProgress::firstOrNew(['player_id' => $player->id, 'level_id' => $level['id']]);
        $progress->attempts = ($progress->attempts ?? 0) + 1;
        if ($code !== null) {
            $progress->last_code = mb_substr($code, 0, 20000);
        }

        $gained = 0;
        $firstClear = false;
        $stars = $progress->stars ?? 0;

        if ($pass) {
            $newStars = $this->stars((int) $progress->hints_used, (int) $progress->failed_attempts);
            $firstClear = $progress->status !== 'completed';
            if ($newStars > $stars) {
                $newXp = (int) round($level['xp'] * $newStars / 3);
                $gained = max(0, $newXp - (int) $progress->xp_earned);
                $progress->xp_earned = $newXp;
                $progress->stars = $newStars;
                $stars = $newStars;
            }
            $progress->status = 'completed';
            $progress->completed_at ??= now();
            if ($elapsedMs && (! $progress->best_time_ms || $elapsedMs < $progress->best_time_ms)) {
                $progress->best_time_ms = $elapsedMs;
            }
        } else {
            $progress->failed_attempts = ($progress->failed_attempts ?? 0) + ($progress->status === 'completed' ? 0 : 1);
            $progress->status ??= 'started';
        }
        $progress->save();

        if ($gained) {
            $player->increment('xp', $gained);
        }

        return ['stars' => $stars, 'xp_gained' => $gained, 'first_clear' => $firstClear, 'total_xp' => $player->xp];
    }

    /* ------------------------------------------------------------------ */

    /** concept key => ['label', 'chapter', 'percent', 'done', 'total'] */
    public function mastery(Collection $map): array
    {
        $concepts = $this->levels->concepts();
        $stats = [];
        foreach ($this->levels->all() as $level) {
            foreach ($level['concepts'] as $c) {
                $stats[$c] ??= ['score' => 0, 'done' => 0, 'total' => 0];
                $stats[$c]['total']++;
                $p = $map->get($level['id']);
                if ($p && $p->isCompleted()) {
                    $stats[$c]['done']++;
                    $stats[$c]['score'] += $p->stars / 3;
                }
            }
        }
        $out = [];
        foreach ($concepts as $key => $info) {
            if (! isset($stats[$key])) {
                continue;
            }
            $s = $stats[$key];
            $out[$key] = [
                'label' => $info['label'],
                'chapter' => $info['chapter'],
                'percent' => (int) round(100 * $s['score'] / max(1, $s['total'])),
                'done' => $s['done'],
                'total' => $s['total'],
            ];
        }

        return $out;
    }

    /** Most frequent mistake types of a player (from telemetry). */
    public function commonMistakes(ArenaPlayer $player, int $limit = 5): array
    {
        return ArenaAttempt::where('player_id', $player->id)
            ->whereNotNull('error_key')
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw('error_key, count(*) as total')
            ->groupBy('error_key')
            ->orderByDesc('total')
            ->limit($limit)
            ->pluck('total', 'error_key')
            ->all();
    }

    public static function mistakeLabel(string $key): string
    {
        return [
            'missing_semicolon' => 'Missing semicolons ;',
            'missing_include' => 'Missing #include / using namespace std',
            'missing_header' => 'Wrong header name',
            'undeclared' => 'Using undeclared / misspelled names',
            'missing_brace' => 'Unbalanced { }',
            'missing_paren' => 'Unbalanced ( )',
            'unclosed_string' => 'Unclosed quotes',
            'type_mismatch' => 'Wrong data types',
            'wrong_args' => 'Wrong function arguments',
            'no_return' => 'Missing return',
            'wrong_output' => 'Output format / logic',
            'timeout' => 'Infinite loops',
            'segfault' => 'Out-of-range arrays / bad pointers',
            'division_by_zero' => 'Division by zero',
            'wrong_order' => 'Order of statements',
            'decoy_used' => 'Picking trap blocks',
            'wrong_trace' => 'Tracing code by hand',
            'quiz_wrong' => 'Theory questions',
            'fill_wrong' => 'Fill-in syntax',
            'case_label' => 'switch / case rules',
            'stream_operator' => 'cin >> / cout << arrows',
            'rule' => 'Level rules (required construct)',
            'redeclared' => 'Declaring a variable twice',
            'bad_syntax' => 'Code outside main / stray symbols',
            'syntax' => 'General syntax',
            'compile_error' => 'Other compile errors',
            'file_output' => 'Writing files',
            'stray_char' => 'Copied “smart quotes”',
        ][$key] ?? ucfirst(str_replace('_', ' ', $key));
    }

    /** Suggest the next level to play: first unlocked, not completed. */
    public function nextLevel(ArenaPlayer $player, Collection $map): ?array
    {
        foreach ($this->levels->all() as $level) {
            $p = $map->get($level['id']);
            if ((! $p || ! $p->isCompleted()) && $this->levelUnlocked($player, $level, $map)) {
                return $level;
            }
        }

        return null;
    }
}
