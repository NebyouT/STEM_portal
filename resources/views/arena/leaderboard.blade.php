@extends('arena.layout')
@section('title', 'Leaderboard')

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-extrabold text-white mb-5">🏆 Leaderboard</h1>
    <div class="arena-panel overflow-hidden">
        <table class="w-full text-sm">
            <thead class="text-slate-400 text-xs uppercase">
                <tr class="border-b border-white/5">
                    <th class="text-left p-3 w-12">#</th>
                    <th class="text-left p-3">Coder</th>
                    <th class="text-right p-3">Levels</th>
                    <th class="text-right p-3">Stars</th>
                    <th class="text-right p-3">XP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($players as $i => $p)
                    <tr class="border-b border-white/5 {{ $p->id === $arenaPlayer->id ? 'bg-sky-500/10' : '' }}">
                        <td class="p-3 arena-mono text-slate-300">{{ [0 => '🥇', 1 => '🥈', 2 => '🥉'][$i] ?? $i + 1 }}</td>
                        <td class="p-3 text-white font-medium">{{ $p->name }} @if($p->id === $arenaPlayer->id)<span class="text-xs text-sky-300">(you)</span>@endif</td>
                        <td class="p-3 text-right arena-mono text-slate-300">{{ $p->completed_count }}</td>
                        <td class="p-3 text-right arena-mono text-[#ffd600]">{{ (int) $p->stars_sum }}</td>
                        <td class="p-3 text-right arena-mono text-green-400 font-bold">{{ $p->xp }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-400">No players yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
