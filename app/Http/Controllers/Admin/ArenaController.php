<?php

namespace App\Http\Controllers\Admin;

use App\Arena\CppRunner;
use App\Arena\LevelRepository;
use App\Arena\Progression;
use App\Http\Controllers\Controller;
use App\Models\ArenaAttempt;
use App\Models\ArenaPlayer;
use App\Models\ArenaProgress;
use App\Models\ArenaSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Teacher view of the Code Arena: every student's progress, class-wide
 * struggle points, password resets and unlock settings.
 */
class ArenaController extends Controller
{
    public function __construct(
        private LevelRepository $levels,
        private Progression $progression,
    ) {}

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));
        $players = ArenaPlayer::query()
            ->when($search, fn ($q) => $q->where('username', 'like', '%'.mb_strtolower($search).'%'))
            ->withCount(['progress as completed_count' => fn ($q) => $q->where('status', 'completed')])
            ->withSum('progress as stars_sum', 'stars')
            ->withSum('progress as hints_sum', 'hints_used')
            ->withCount('attempts')
            ->orderByDesc('xp')
            ->paginate(40)
            ->withQueryString();

        // Where does the whole class struggle?
        $hardest = ArenaProgress::select('level_id',
            DB::raw('count(*) as players'),
            DB::raw('sum(failed_attempts) as fails'),
            DB::raw("sum(case when status = 'completed' then 1 else 0 end) as cleared"))
            ->groupBy('level_id')
            ->orderByDesc('fails')
            ->limit(8)
            ->get()
            ->map(fn ($r) => $r->setAttribute('level', $this->levels->find($r->level_id)))
            ->filter(fn ($r) => $r->level);

        $mistakes = ArenaAttempt::whereNotNull('error_key')
            ->where('created_at', '>=', now()->subDays(14))
            ->select('error_key', DB::raw('count(*) as total'))
            ->groupBy('error_key')
            ->orderByDesc('total')
            ->limit(8)
            ->get()
            ->map(fn ($r) => ['label' => Progression::mistakeLabel($r->error_key), 'total' => $r->total]);

        return view('admin.arena.index', [
            'players' => $players,
            'hardest' => $hardest,
            'mistakes' => $mistakes,
            'search' => $search,
            'totalLevels' => count($this->levels->all()),
            'tiers' => $this->levels->tiers(),
            'openTier' => $this->progression->openTier(),
            'freePlay' => $this->progression->freePlay(),
            'activeToday' => ArenaPlayer::where('last_seen_at', '>=', now()->startOfDay())->count(),
            'runsToday' => ArenaAttempt::whereIn('action', ['check', 'run', 'playground'])->where('created_at', '>=', now()->startOfDay())->count(),
        ]);
    }

    public function show(ArenaPlayer $player)
    {
        $map = $this->progression->progressMap($player);
        $mistakes = [];
        foreach ($this->progression->commonMistakes($player, 8) as $key => $count) {
            $mistakes[] = ['label' => Progression::mistakeLabel($key), 'count' => $count];
        }

        $tiers = [];
        foreach ($this->levels->tiers() as $n => $tier) {
            $tiers[$n] = $tier + ['levels' => array_map(fn ($l) => ['level' => $l, 'progress' => $map->get($l['id'])], $this->levels->byTier($n))];
        }

        $recent = ArenaAttempt::where('player_id', $player->id)->latest('created_at')->limit(30)->get();

        return view('admin.arena.show', [
            'player' => $player,
            'tiers' => $tiers,
            'mastery' => $this->progression->mastery($map),
            'mistakes' => $mistakes,
            'recent' => $recent,
            'levels' => $this->levels,
            'completed' => $map->filter->isCompleted()->count(),
        ]);
    }

    public function attempt(ArenaPlayer $player, ArenaAttempt $attempt)
    {
        abort_unless($attempt->player_id === $player->id, 404);

        return response($attempt->code ?? '(no code saved)', 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    public function resetPassword(Request $request, ArenaPlayer $player)
    {
        $data = $request->validate(['password' => 'required|string|min:4|max:60']);
        $player->update(['password' => $data['password']]);

        return back()->with('success', "Password for {$player->name} was changed.");
    }

    public function destroy(ArenaPlayer $player)
    {
        $name = $player->name;
        $player->delete();

        return redirect()->route('admin.arena.index')->with('success', "Player $name and all their progress were deleted.");
    }

    public function settings(Request $request)
    {
        $data = $request->validate([
            'open_tier' => 'required|integer|min:1|max:'.count($this->levels->tiers()),
            'free_play' => 'nullable|boolean',
        ]);
        ArenaSetting::put('open_tier', $data['open_tier']);
        ArenaSetting::put('free_play', $request->boolean('free_play') ? 1 : 0);

        return back()->with('success', 'Arena settings saved.');
    }

    public function runnerStatus(CppRunner $runner, \App\Arena\Checker $checker)
    {
        $status = $runner->status();
        $test = $checker->runOnce("#include <iostream>\nusing namespace std;\nint main(){int a,b;cin>>a>>b;cout<<a+b<<endl;return 0;}", "2 3\n");

        return response()->json($status + [
            'self_test' => ($test['ok'] ?? false) && trim($test['stdout'] ?? '') === '5' ? 'passed' : 'failed',
            'self_test_detail' => $test['message'] ?? null,
            'compile_ms' => $test['compile']['ms'] ?? null,
        ]);
    }
}
