@extends('arena.layout')
@section('title', 'World Map')

@php
    $modeIcon = ['quiz' => '🧠', 'blocks' => '🧩', 'predict' => '🔮', 'fill' => '✏️', 'code' => '💻', 'debug' => '🕵️'];
    $modeName = ['quiz' => 'Quiz', 'blocks' => 'Blocks', 'predict' => 'Predict', 'fill' => 'Fill', 'code' => 'Code', 'debug' => 'Debug'];
    $nextId = $next['id'] ?? null;
@endphp

@section('content')
<div class="grid lg:grid-cols-3 gap-5 mb-8">
    <div class="arena-panel arena-glow p-6 lg:col-span-2 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
        <div>
            <div class="text-slate-400 text-sm">Welcome back,</div>
            <div class="text-2xl font-extrabold text-white">{{ $arenaPlayer->name }} 👋</div>
            @if($next)
                <div class="mt-2 text-slate-300 text-sm">Next mission: <span class="text-white font-semibold">Level {{ $next['id'] }} — {{ $next['title'] }}</span></div>
            @else
                <div class="mt-2 text-[#ffd600] font-semibold">🏆 You cleared every unlocked level!</div>
            @endif
        </div>
        @if($next)
            <a href="{{ route('arena.level', $next['id']) }}" class="arena-btn arena-btn-go text-base px-6 py-3 justify-center">▶ Continue</a>
        @endif
    </div>
    <div class="arena-panel p-6 grid grid-cols-3 text-center">
        <div><div class="text-2xl font-extrabold text-white">{{ $totalDone }}</div><div class="text-xs text-slate-400">of {{ $totalLevels }} levels</div></div>
        <div><div class="text-2xl font-extrabold text-[#ffd600]">{{ $totalStars }}</div><div class="text-xs text-slate-400">stars</div></div>
        <div><div class="text-2xl font-extrabold text-green-400">{{ $arenaPlayer->xp }}</div><div class="text-xs text-slate-400">XP</div></div>
        <div class="col-span-3 mt-4 arena-bar"><span style="width: {{ round(100 * $totalDone / max(1, $totalLevels)) }}%"></span></div>
    </div>
</div>

<div class="space-y-6">
    @foreach($tiers as $tier)
        <section class="arena-panel p-5 sm:p-6 {{ $tier['unlocked'] ? '' : 'opacity-70' }}" x-data="{ notes: false }" id="tier-{{ $tier['number'] }}">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl" style="background: {{ $tier['color'] }}22; border: 1px solid {{ $tier['color'] }}66">{{ $tier['icon'] }}</div>
                    <div>
                        <div class="text-xs arena-mono" style="color: {{ $tier['color'] }}">TIER {{ $tier['number'] }} · {{ $tier['chapter'] }}</div>
                        <h2 class="text-xl font-extrabold text-white">{{ $tier['title'] }} @unless($tier['unlocked']) <span class="text-base">🔒</span> @endunless</h2>
                        <div class="text-xs text-slate-400 mt-0.5">{{ $tier['module'] }}</div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-sm text-slate-300 arena-mono">{{ $tier['completed'] }}/{{ count($tier['levels']) }}</div>
                    <button @click="notes = !notes" class="text-xs text-sky-400 hover:underline mt-1">📘 Module notes</button>
                </div>
            </div>

            <div x-show="notes" x-transition x-cloak class="mb-4 rounded-xl bg-black/30 border border-white/5 p-4">
                <div class="text-xs text-slate-400 mb-2">Games in this tier: {{ implode(' · ', $tier['games']) }}</div>
                <ul class="space-y-1.5 text-sm text-slate-200 list-disc pl-5">
                    @foreach($tier['summary'] as $point)
                        <li>{{ $point }}</li>
                    @endforeach
                </ul>
            </div>

            @unless($tier['unlocked'])
                <p class="text-sm text-slate-400 mb-3">Complete {{ $needed }} levels of Tier {{ $tier['number'] - 1 }} to unlock (or your teacher can open it).</p>
            @endunless

            <div class="grid grid-cols-5 sm:grid-cols-10 gap-2 sm:gap-3">
                @foreach($tier['levels'] as $l)
                    @php $cls = $l['done'] ? 'done' : ($l['id'] === $nextId ? 'next' : (! $l['unlocked'] ? 'locked' : '')); @endphp
                    <a @if($l['unlocked']) href="{{ route('arena.level', $l['id']) }}" @endif
                       class="arena-node {{ $cls }}" title="{{ $l['id'] }}. {{ $l['title'] }} ({{ $modeName[$l['mode']] }}{{ $l['game'] ? ' · '.$l['game'] : '' }})">
                        <span class="text-lg sm:text-xl">{{ $l['unlocked'] ? $modeIcon[$l['mode']] : '🔒' }}</span>
                        <span class="text-[10px] sm:text-xs font-bold text-slate-300 arena-mono">{{ $l['id'] }}</span>
                        @if($l['done'])
                            <span class="arena-stars text-[10px] sm:text-xs leading-none">{{ str_repeat('★', $l['stars']) }}{{ str_repeat('☆', 3 - $l['stars']) }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>
    @endforeach
</div>

<div class="mt-6 text-xs text-slate-500 flex flex-wrap gap-4">
    @foreach($modeIcon as $m => $i)
        <span>{{ $i }} {{ $modeName[$m] }}</span>
    @endforeach
</div>
@endsection
