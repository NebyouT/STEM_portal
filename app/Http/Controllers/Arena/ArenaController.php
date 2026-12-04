<?php

namespace App\Http\Controllers\Arena;

use App\Arena\Checker;
use App\Arena\LevelRepository;
use App\Arena\Progression;
use App\Http\Controllers\Controller;
use App\Models\ArenaAttempt;
use App\Models\ArenaPlayer;
use App\Models\ArenaProgress;
use Illuminate\Http\Request;

class ArenaController extends Controller
{
    public function __construct(
        private LevelRepository $levels,
        private Progression $progression,
    ) {}

    private function player(Request $request): ArenaPlayer
    {
        return $request->attributes->get('arenaPlayer');
    }

    /* ------------------------------------------------------------------ */
    /*  World map                                                          */
    /* ------------------------------------------------------------------ */

    public function map(Request $request)
    {
        $player = $this->player($request);
        $map = $this->progression->progressMap($player);

        $tiers = [];
        foreach ($this->levels->tiers() as $number => $tier) {
            $levels = [];
            foreach ($this->levels->byTier($number) as $level) {
                $p = $map->get($level['id']);
                $levels[] = [
                    'id' => $level['id'],
                    'title' => $level['title'],
                    'mode' => $level['mode'],
                    'game' => $level['game'] ?? null,
                    'stars' => $p?->stars ?? 0,
                    'done' => (bool) $p?->isCompleted(),
                    'started' => (bool) $p,
                    'unlocked' => $this->progression->levelUnlocked($player, $level, $map),
                ];
            }
            $tiers[$number] = $tier + [
                'number' => $number,
                'levels' => $levels,
                'unlocked' => $this->progression->tierUnlocked($player, $number, $map),
                'completed' => $this->progression->completedInTier($number, $map),
            ];
        }

        return view('arena.map', [
            'tiers' => $tiers,
            'next' => $this->progression->nextLevel($player, $map),
            'totalDone' => $map->filter->isCompleted()->count(),
            'totalStars' => $map->sum('stars'),
            'totalLevels' => count($this->levels->all()),
            'needed' => config('arena.tier_unlock_threshold'),
        ]);
    }

    /* ------------------------------------------------------------------ */
    /*  Placement check (diagnostic onboarding)                            */
    /* ------------------------------------------------------------------ */

    public function placement(Request $request)
    {
        $player = $this->player($request);
        if ($player->placement_done) {
            return redirect()->route('arena.map');
        }
        $questions = array_map(fn ($q) => [
            'tier' => $q['tier'], 'q' => $q['q'], 'code' => $q['code'] ?? null, 'options' => $q['options'],
        ], $this->levels->placement());

        return view('arena.placement', ['questions' => $questions]);
    }

    public function placementSubmit(Request $request)
    {
        $player = $this->player($request);
        if ($player->placement_done) {
            return redirect()->route('arena.map');
        }

        $start = 1;
        if (! $request->boolean('skip')) {
            $answers = (array) $request->input('answers', []);
            $correctByTier = [];
            foreach ($this->levels->placement() as $i => $q) {
                $ok = isset($answers[$i]) && (int) $answers[$i] === (int) $q['answer'];
                $correctByTier[$q['tier']] = ($correctByTier[$q['tier']] ?? true) && $ok;
            }
            ksort($correctByTier);
            // Start in the first tier whose questions were not all answered correctly.
            foreach ($correctByTier as $tier => $ok) {
                if (! $ok) {
                    $start = $tier;
                    break;
                }
                $start = min($tier + 1, count($this->levels->tiers()));
            }
            ArenaAttempt::create([
                'player_id' => $player->id, 'level_id' => 0, 'action' => 'placement',
                'result' => 'tier_'.$start, 'meta' => ['answers' => $answers],
            ]);
        }

        $player->update(['placement_done' => true, 'start_tier' => $start]);

        $tier = $this->levels->tier($start);

        return redirect()->route('arena.map')->with('arena_status', $start > 1
            ? "Great start! You can begin at Tier $start — {$tier['title']}. Earlier tiers stay open for practice."
            : 'Welcome to the Arena! Your journey starts at Tier 1. Have fun! 🚀');
    }

    /* ------------------------------------------------------------------ */
    /*  Playing a level                                                    */
    /* ------------------------------------------------------------------ */

    public function level(Request $request, int $id)
    {
        $player = $this->player($request);
        $level = $this->levels->find($id) ?? abort(404);
        $map = $this->progression->progressMap($player);

        if (! $this->progression->levelUnlocked($player, $level, $map)) {
            return redirect()->route('arena.map')->with('arena_status', '🔒 That level is still locked. Finish the levels before it first.');
        }

        $progress = $map->get($id);
        $hintsShown = array_slice($level['hints'], 0, $progress?->hints_used ?? 0);
        $next = $this->levels->next($level);

        return view('arena.level', [
            'level' => $level,
            'tier' => $this->levels->tier($level['tier']),
            'payload' => [
                'level' => $this->levels->publicLevel($level, $player->id),
                'progress' => [
                    'stars' => $progress?->stars ?? 0,
                    'done' => (bool) $progress?->isCompleted(),
                    'attempts' => $progress?->attempts ?? 0,
                    'lastCode' => in_array($level['mode'], ['code', 'debug'], true) ? $progress?->last_code : null,
                ],
                'hints' => $hintsShown,
                'explain' => $progress?->isCompleted() ? ($level['explain'] ?? null) : null,
                'manual' => in_array($level['mode'], ['code', 'debug'], true) ? $this->levels->manual() : null,
                'urls' => [
                    'check' => route('arena.check', $id),
                    'run' => route('arena.run', $id),
                    'hint' => route('arena.hint', $id),
                    'save' => route('arena.save', $id),
                    'next' => $next ? route('arena.level', $next['id']) : null,
                    'map' => route('arena.map'),
                ],
            ],
            'nextLevel' => $next,
            'prevLevel' => $this->levels->previous($level),
        ]);
    }

    public function check(Request $request, int $id, Checker $checker)
    {
        $player = $this->player($request);
        $level = $this->levels->find($id) ?? abort(404);
        $map = $this->progression->progressMap($player);
        abort_unless($this->progression->levelUnlocked($player, $level, $map), 403, 'Level locked');

        $request->validate([
            'code' => 'nullable|string|max:'.config('arena.max_code'),
            'order' => 'nullable|array|max:80',
            'answers' => 'nullable|array|max:40',
            'slots' => 'nullable|array|max:40',
            'answer' => 'nullable',
            'meta' => 'nullable|array',
        ]);

        $result = $checker->check($level, $request->only(['code', 'order', 'answers', 'slots', 'answer']));
        $pass = (bool) ($result['pass'] ?? false);
        $meta = $this->meta($request);

        $code = $request->input('code');
        if ($level['mode'] === 'blocks') {
            $code = implode("\n", (array) $request->input('order', []));
        }

        ArenaAttempt::create([
            'player_id' => $player->id,
            'level_id' => $id,
            'action' => 'check',
            'result' => $pass ? 'pass' : ($result['error_key'] ?? 'fail'),
            'error_key' => $pass ? null : ($result['error_key'] ?? null),
            'elapsed_ms' => $meta['elapsed_ms'] ?? null,
            'meta' => $meta + (isset($result['tests']) ? ['tests_passed' => collect($result['tests'])->where('pass', true)->count(), 'tests_total' => count($result['tests'])] : []),
            'code' => is_string($code) ? mb_substr($code, 0, 20000) : null,
        ]);

        // System problems (server busy, compiler missing) are not the student's fault.
        if (($result['error_key'] ?? null) === 'system') {
            return response()->json($result);
        }

        $reward = $this->progression->record($player, $level, $pass, $meta['elapsed_ms'] ?? null, is_string($request->input('code')) ? $request->input('code') : null);

        if ($pass) {
            $result['explain'] = $level['explain'] ?? null;
            $next = $this->levels->next($level);
            $result['next'] = $next ? route('arena.level', $next['id']) : null;
        }

        return response()->json($result + ['reward' => $reward]);
    }

    /** "Run" button: compile and run with the student's own input (not graded). */
    public function run(Request $request, int $id, Checker $checker)
    {
        $player = $this->player($request);
        $level = $this->levels->find($id) ?? abort(404);
        abort_unless(in_array($level['mode'], ['code', 'debug'], true), 404);

        $data = $request->validate([
            'code' => 'required|string|max:'.config('arena.max_code'),
            'stdin' => 'nullable|string|max:10000',
        ]);

        $files = $level['tests'][0]['files'] ?? [];
        $args = $level['tests'][0]['args'] ?? [];
        $result = $checker->runOnce($data['code'], $data['stdin'] ?? '', $files, $args);

        ArenaAttempt::create([
            'player_id' => $player->id, 'level_id' => $id, 'action' => 'run',
            'result' => $result['ok'] ? 'ran' : ($result['error_key'] ?? 'error'),
            'error_key' => $result['ok'] ? null : ($result['error_key'] ?? null),
            'elapsed_ms' => $this->meta($request)['elapsed_ms'] ?? null,
            'meta' => $this->meta($request),
        ]);

        ArenaProgress::updateOrCreate(
            ['player_id' => $player->id, 'level_id' => $id],
            ['last_code' => mb_substr($data['code'], 0, 20000)]
        );

        return response()->json($result);
    }

    public function hint(Request $request, int $id)
    {
        $player = $this->player($request);
        $level = $this->levels->find($id) ?? abort(404);

        $progress = ArenaProgress::firstOrNew(['player_id' => $player->id, 'level_id' => $id]);
        $progress->status ??= 'started';
        $used = (int) $progress->hints_used;

        if ($used >= count($level['hints'])) {
            return response()->json(['hints' => $level['hints'], 'done' => true]);
        }

        $progress->hints_used = $used + 1;
        $progress->save();

        ArenaAttempt::create([
            'player_id' => $player->id, 'level_id' => $id, 'action' => 'hint',
            'result' => 'hint_'.($used + 1), 'elapsed_ms' => $this->meta($request)['elapsed_ms'] ?? null,
        ]);

        $completed = $progress->status === 'completed';

        return response()->json([
            'hints' => array_slice($level['hints'], 0, $used + 1),
            'done' => $used + 1 >= count($level['hints']),
            'maxStars' => $completed ? null : $this->progression->stars($used + 1, (int) $progress->failed_attempts),
        ]);
    }

    public function save(Request $request, int $id)
    {
        $player = $this->player($request);
        $this->levels->find($id) ?? abort(404);
        $data = $request->validate(['code' => 'required|string|max:'.config('arena.max_code')]);

        ArenaProgress::updateOrCreate(
            ['player_id' => $player->id, 'level_id' => $id],
            ['last_code' => $data['code']]
        );

        return response()->json(['saved' => true]);
    }

    /* ------------------------------------------------------------------ */
    /*  Progress, leaderboard, playground                                  */
    /* ------------------------------------------------------------------ */

    public function progress(Request $request)
    {
        $player = $this->player($request);
        $map = $this->progression->progressMap($player);
        $mastery = $this->progression->mastery($map);

        $chapters = [];
        foreach ($mastery as $key => $m) {
            $chapters[$m['chapter']][$key] = $m;
        }
        ksort($chapters);

        $mistakes = [];
        foreach ($this->progression->commonMistakes($player) as $key => $count) {
            $mistakes[] = ['label' => Progression::mistakeLabel($key), 'count' => $count];
        }

        $weak = collect($mastery)->filter(fn ($m) => $m['done'] > 0 || $m['percent'] < 100)
            ->sortBy('percent')->take(3)->values();

        $recent = ArenaProgress::where('player_id', $player->id)->where('status', 'completed')
            ->orderByDesc('completed_at')->limit(8)->get()
            ->map(fn ($p) => ['level' => $this->levels->find($p->level_id), 'progress' => $p])
            ->filter(fn ($r) => $r['level']);

        return view('arena.progress', [
            'chapters' => $chapters,
            'mistakes' => $mistakes,
            'weak' => $weak,
            'recent' => $recent,
            'totalDone' => $map->filter->isCompleted()->count(),
            'totalStars' => $map->sum('stars'),
            'totalLevels' => count($this->levels->all()),
            'hintsUsed' => $map->sum('hints_used'),
            'runs' => ArenaAttempt::where('player_id', $player->id)->whereIn('action', ['check', 'run'])->count(),
            'rank' => ArenaPlayer::where('xp', '>', $player->xp)->count() + 1,
            'next' => $this->progression->nextLevel($player, $map),
            'tiers' => $this->levels->tiers(),
            'tierDone' => collect($this->levels->tiers())->keys()->mapWithKeys(fn ($t) => [$t => $this->progression->completedInTier($t, $map)]),
        ]);
    }

    public function leaderboard(Request $request)
    {
        $players = ArenaPlayer::orderByDesc('xp')->orderBy('created_at')->limit(50)
            ->withCount(['progress as completed_count' => fn ($q) => $q->where('status', 'completed')])
            ->withSum('progress as stars_sum', 'stars')
            ->get();

        return view('arena.leaderboard', ['players' => $players]);
    }

    public function playground(Request $request)
    {
        return view('arena.playground', [
            'examples' => $this->levels->playgroundExamples(),
            'manual' => $this->levels->manual(),
        ]);
    }

    public function playgroundRun(Request $request, Checker $checker)
    {
        $player = $this->player($request);
        $data = $request->validate([
            'code' => 'required|string|max:'.config('arena.max_code'),
            'stdin' => 'nullable|string|max:10000',
            'files' => 'nullable|array|max:5',
            'files.*' => 'nullable|string|max:10000',
        ]);

        $result = $checker->runOnce($data['code'], $data['stdin'] ?? '', $data['files'] ?? []);

        ArenaAttempt::create([
            'player_id' => $player->id, 'level_id' => 0, 'action' => 'playground',
            'result' => $result['ok'] ? 'ran' : ($result['error_key'] ?? 'error'),
            'error_key' => $result['ok'] ? null : ($result['error_key'] ?? null),
        ]);

        return response()->json($result);
    }

    private function meta(Request $request): array
    {
        $meta = (array) $request->input('meta', []);
        $clean = [];
        foreach (['elapsed_ms', 'first_edit_ms', 'moves', 'runs', 'edits'] as $k) {
            if (isset($meta[$k]) && is_numeric($meta[$k])) {
                $clean[$k] = (int) min(max(0, $meta[$k]), 86400000);
            }
        }

        return $clean;
    }
}
