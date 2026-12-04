<x-app-layout title="Code Arena — {{ $player->name }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('admin.arena.index') }}" class="text-ddu-blue hover:underline text-sm mb-4 inline-block">← Back to Code Arena</a>

        <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-ddu-blue rounded-full flex items-center justify-center text-white font-bold text-xl">{{ $player->initials() }}</div>
                <div>
                    <h1 class="font-serif text-2xl font-bold text-gray-900">{{ $player->name }}</h1>
                    <p class="text-gray-600 text-sm">
                        {{ $completed }} levels · {{ $player->xp }} XP · started at Tier {{ $player->start_tier }} ·
                        joined {{ $player->created_at->format('M j, Y') }} · last seen {{ $player->last_seen_at?->diffForHumans() ?? 'never' }}
                        @if($player->user) · linked to account <b>{{ $player->user->name }}</b>@endif
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap gap-2" x-data="{ open: false }">
                <button @click="open = !open" class="bg-ddu-yellow text-ddu-dark px-4 py-2 rounded-lg text-sm font-bold">🔑 Reset password</button>
                <form method="POST" action="{{ route('admin.arena.destroy', $player) }}" onsubmit="return confirm('Delete {{ addslashes($player->name) }} and ALL their Arena progress? This cannot be undone.')">
                    @csrf @method('DELETE')
                    <button class="bg-red-50 text-red-700 px-4 py-2 rounded-lg text-sm font-bold">Delete player</button>
                </form>
                <form x-show="open" x-cloak method="POST" action="{{ route('admin.arena.password', $player) }}" class="w-full flex gap-2 mt-2">
                    @csrf @method('PATCH')
                    <input name="password" required minlength="4" placeholder="New password (min 4)" class="rounded-lg border-gray-300 text-sm flex-1">
                    <button class="bg-ddu-blue text-white px-4 rounded-lg text-sm font-bold">Save</button>
                </form>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-serif text-lg font-bold text-ddu-dark mb-4">Levels</h2>
                    <div class="space-y-4">
                        @foreach($tiers as $n => $tier)
                            <div>
                                <div class="text-xs font-semibold text-gray-500 mb-1">Tier {{ $n }} · {{ $tier['title'] }} ({{ $tier['chapter'] }})</div>
                                <div class="grid grid-cols-5 sm:grid-cols-10 gap-1.5">
                                    @foreach($tier['levels'] as $row)
                                        @php $p = $row['progress']; $l = $row['level']; @endphp
                                        <div title="{{ $l['id'] }}. {{ $l['title'] }}{{ $p ? ' — attempts: '.$p->attempts.', hints: '.$p->hints_used : '' }}"
                                             class="rounded-lg text-center py-1.5 text-xs border
                                             {{ $p && $p->status === 'completed' ? 'bg-green-50 border-green-300 text-green-800' : ($p ? 'bg-yellow-50 border-yellow-300 text-yellow-800' : 'bg-gray-50 border-gray-200 text-gray-400') }}">
                                            <div class="font-bold">{{ $l['id'] }}</div>
                                            <div>{{ $p && $p->status === 'completed' ? str_repeat('★', $p->stars) : ($p ? $p->attempts.'×' : '·') }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-500 mt-4">Green = cleared (stars) · Yellow = started (number of attempts) · hover for details.</p>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-serif text-lg font-bold text-ddu-dark mb-4">Recent activity</h2>
                    <table class="w-full text-sm">
                        <thead class="text-xs text-gray-500 uppercase"><tr><th class="text-left py-1">When</th><th class="text-left">Level</th><th class="text-left">Action</th><th class="text-left">Result</th><th class="text-right">Time on level</th><th></th></tr></thead>
                        <tbody>
                            @forelse($recent as $a)
                                @php $lv = $a->level_id ? $levels->find($a->level_id) : null; @endphp
                                <tr class="border-t border-gray-100">
                                    <td class="py-1.5 text-gray-500">{{ $a->created_at?->diffForHumans() }}</td>
                                    <td class="truncate max-w-[200px]">{{ $lv ? $lv['id'].'. '.$lv['title'] : ($a->action === 'playground' ? 'Playground' : '—') }}</td>
                                    <td>{{ $a->action }}</td>
                                    <td class="{{ $a->result === 'pass' ? 'text-green-700 font-semibold' : 'text-gray-700' }}">{{ $a->error_key ? \App\Arena\Progression::mistakeLabel($a->error_key) : $a->result }}</td>
                                    <td class="text-right text-gray-500">{{ $a->elapsed_ms ? gmdate('i:s', intdiv($a->elapsed_ms, 1000)) : '' }}</td>
                                    <td class="text-right">@if($a->code)<a target="_blank" href="{{ route('admin.arena.attempt', [$player, $a]) }}" class="text-ddu-blue hover:underline text-xs">code</a>@endif</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-4 text-gray-500">No activity yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-serif text-lg font-bold text-ddu-dark mb-4">Concept mastery</h2>
                    @foreach($mastery as $m)
                        <div class="mb-2">
                            <div class="flex justify-between text-sm"><span>{{ $m['label'] }}</span><span class="text-gray-500">{{ $m['percent'] }}%</span></div>
                            <div class="h-2 bg-gray-100 rounded-full overflow-hidden mt-1"><div class="h-full {{ $m['percent'] >= 70 ? 'bg-ddu-green' : ($m['percent'] >= 35 ? 'bg-ddu-yellow' : 'bg-red-400') }}" style="width: {{ $m['percent'] }}%"></div></div>
                        </div>
                    @endforeach
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-serif text-lg font-bold text-ddu-dark mb-4">Common mistakes (30 days)</h2>
                    @forelse($mistakes as $m)
                        <div class="flex justify-between text-sm py-1 border-b border-gray-100"><span>{{ $m['label'] }}</span><span class="text-gray-500">×{{ $m['count'] }}</span></div>
                    @empty
                        <p class="text-sm text-gray-500">None recorded.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
