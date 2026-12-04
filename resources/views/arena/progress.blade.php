@extends('arena.layout')
@section('title', 'My Progress')

@php
    $chapterNames = [1 => 'Chapter 1 · Introduction', 2 => 'Chapter 2 · Basics of programming', 3 => 'Chapter 3 · Control statements', 4 => 'Chapter 4 · Functions', 5 => 'Chapter 5 · Arrays, pointers & strings', 6 => 'Chapter 6 · Structures', 7 => 'Chapter 7 · Files', 8 => 'Hero challenges'];
@endphp

@section('content')
<h1 class="text-2xl font-extrabold text-white mb-5">📈 {{ $arenaPlayer->name }}'s progress</h1>

<div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-6">
    @foreach([
        ['Levels cleared', $totalDone.' / '.$totalLevels, 'text-white'],
        ['Stars', $totalStars.' / '.($totalLevels * 3), 'text-[#ffd600]'],
        ['XP', $arenaPlayer->xp, 'text-green-400'],
        ['Class rank', '#'.$rank, 'text-sky-300'],
        ['Runs & checks', $runs, 'text-slate-200'],
    ] as [$label, $value, $cls])
        <div class="arena-panel p-4">
            <div class="text-xs text-slate-400">{{ $label }}</div>
            <div class="text-2xl font-extrabold {{ $cls }} arena-mono">{{ $value }}</div>
        </div>
    @endforeach
</div>

<div class="grid lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 space-y-5">
        <div class="arena-panel p-5">
            <h2 class="font-bold text-white mb-4">🧠 Concept mastery (by module chapter)</h2>
            <div class="space-y-5">
                @foreach($chapters as $ch => $concepts)
                    <div>
                        <div class="text-xs arena-mono text-slate-400 mb-2">{{ $chapterNames[$ch] ?? 'Chapter '.$ch }}</div>
                        <div class="grid sm:grid-cols-2 gap-x-6 gap-y-2">
                            @foreach($concepts as $c)
                                <div>
                                    <div class="flex justify-between text-sm"><span class="text-slate-200">{{ $c['label'] }}</span><span class="text-slate-400 arena-mono">{{ $c['percent'] }}%</span></div>
                                    <div class="arena-bar mt-1"><span style="width: {{ $c['percent'] }}%"></span></div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="arena-panel p-5">
            <h2 class="font-bold text-white mb-4">🗺 Tiers</h2>
            <div class="space-y-2">
                @foreach($tiers as $n => $t)
                    <div class="flex items-center gap-3 text-sm">
                        <span class="w-6 text-center">{{ $t['icon'] }}</span>
                        <span class="w-56 truncate text-slate-200">Tier {{ $n }} · {{ $t['title'] }}</span>
                        <div class="flex-1 arena-bar"><span style="width: {{ $tierDone[$n] * 10 }}%"></span></div>
                        <span class="w-12 text-right arena-mono text-slate-400">{{ $tierDone[$n] }}/10</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="space-y-5">
        @if($next)
            <a href="{{ route('arena.level', $next['id']) }}" class="block arena-panel arena-glow p-5 hover:brightness-110">
                <div class="text-xs text-slate-400">Recommended next</div>
                <div class="font-bold text-white mt-1">Level {{ $next['id'] }} — {{ $next['title'] }}</div>
                <div class="text-sm text-green-400 mt-2">▶ Play now</div>
            </a>
        @endif

        <div class="arena-panel p-5">
            <h2 class="font-bold text-white mb-3">🎯 Focus on</h2>
            @forelse($weak as $w)
                <div class="flex justify-between text-sm py-1"><span class="text-slate-200">{{ $w['label'] }}</span><span class="text-amber-300 arena-mono">{{ $w['percent'] }}%</span></div>
            @empty
                <p class="text-sm text-slate-400">Play a few levels to see your focus areas.</p>
            @endforelse
        </div>

        <div class="arena-panel p-5">
            <h2 class="font-bold text-white mb-3">🐞 Your most common mistakes</h2>
            @forelse($mistakes as $m)
                <div class="flex justify-between text-sm py-1"><span class="text-slate-200">{{ $m['label'] }}</span><span class="text-rose-300 arena-mono">×{{ $m['count'] }}</span></div>
            @empty
                <p class="text-sm text-slate-400">No mistakes recorded yet. 😎</p>
            @endforelse
            <p class="text-xs text-slate-500 mt-3">Hints used so far: {{ $hintsUsed }}</p>
        </div>

        <div class="arena-panel p-5">
            <h2 class="font-bold text-white mb-3">✅ Recently cleared</h2>
            @forelse($recent as $r)
                <a href="{{ route('arena.level', $r['level']['id']) }}" class="flex justify-between text-sm py-1 hover:text-white text-slate-300">
                    <span class="truncate">{{ $r['level']['id'] }}. {{ $r['level']['title'] }}</span>
                    <span class="arena-stars">{{ str_repeat('★', $r['progress']->stars) }}</span>
                </a>
            @empty
                <p class="text-sm text-slate-400">Nothing yet — go clear Level 1!</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
