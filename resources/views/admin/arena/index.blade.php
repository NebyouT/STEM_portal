<x-app-layout title="Code Arena — Students">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
            <div>
                <h1 class="font-serif text-3xl font-bold text-ddu-dark">💻 Code Arena</h1>
                <p class="text-gray-600 mt-1">C++ learning games based on the STEM Computer Programming Module — student progress and settings.</p>
            </div>
            <a href="{{ route('arena.login') }}" target="_blank" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-4 py-2 rounded-lg text-sm font-bold">Open the Arena ↗</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl border border-gray-200 p-5"><div class="text-sm text-gray-500">Players</div><div class="text-3xl font-bold text-ddu-blue">{{ $players->total() }}</div></div>
            <div class="bg-white rounded-xl border border-gray-200 p-5"><div class="text-sm text-gray-500">Active today</div><div class="text-3xl font-bold text-ddu-green">{{ $activeToday }}</div></div>
            <div class="bg-white rounded-xl border border-gray-200 p-5"><div class="text-sm text-gray-500">Compiles today</div><div class="text-3xl font-bold text-ddu-bronze">{{ $runsToday }}</div></div>
            <div class="bg-white rounded-xl border border-gray-200 p-5" x-data="{ s: null, loading: false }">
                <div class="text-sm text-gray-500">C++ compiler</div>
                <template x-if="!s"><button @click="loading = true; fetch('{{ route('admin.arena.runner') }}', {headers: {Accept: 'application/json'}}).then(r => r.json()).then(d => { s = d; loading = false }).catch(() => { s = {self_test: 'failed', self_test_detail: 'request failed'}; loading = false })" class="mt-2 text-sm text-ddu-blue hover:underline" x-text="loading ? 'Testing…' : 'Run self-test'"></button></template>
                <template x-if="s">
                    <div class="text-sm mt-1">
                        <div :class="s.self_test === 'passed' ? 'text-green-700 font-bold' : 'text-red-700 font-bold'" x-text="s.self_test === 'passed' ? '✅ Working' : '❌ Not working'"></div>
                        <div class="text-xs text-gray-500" x-text="s.compiler || s.self_test_detail"></div>
                        <div class="text-xs text-gray-500" x-text="'Sandbox: ' + (s.isolated ? 'isolated user ✓' : s.mode) + (s.compile_ms ? ' · compile ' + s.compile_ms + ' ms' : '')"></div>
                    </div>
                </template>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h2 class="font-serif text-lg font-bold text-ddu-dark mb-3">⚙️ Unlock settings</h2>
                <form method="POST" action="{{ route('admin.arena.settings') }}" class="space-y-3">
                    @csrf
                    <label class="block text-sm text-gray-700">Open tiers for everyone up to
                        <select name="open_tier" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                            @foreach($tiers as $n => $t)
                                <option value="{{ $n }}" @selected($openTier == $n)>Tier {{ $n }} — {{ $t['title'] }} ({{ $t['chapter'] }})</option>
                            @endforeach
                        </select>
                    </label>
                    <p class="text-xs text-gray-500">Use this when you start teaching a new chapter. Levels inside a tier still unlock one by one.</p>
                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="free_play" value="1" @checked($freePlay) class="rounded border-gray-300"> Free play (every level open)
                    </label>
                    <button class="bg-ddu-blue text-white px-4 py-2 rounded-lg text-sm font-bold">Save</button>
                </form>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h2 class="font-serif text-lg font-bold text-ddu-dark mb-3">🧗 Hardest levels (class)</h2>
                @forelse($hardest as $h)
                    <div class="flex justify-between text-sm py-1.5 border-b border-gray-100">
                        <span class="truncate pr-2">#{{ $h->level_id }} {{ $h->level['title'] }}</span>
                        <span class="text-gray-500 whitespace-nowrap">{{ (int) $h->fails }} fails · {{ (int) $h->cleared }}/{{ $h->players }} cleared</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No data yet.</p>
                @endforelse
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h2 class="font-serif text-lg font-bold text-ddu-dark mb-3">🐞 Most common mistakes (14 days)</h2>
                @forelse($mistakes as $e)
                    <div class="flex justify-between text-sm py-1.5 border-b border-gray-100"><span>{{ $e['label'] }}</span><span class="text-gray-500">{{ $e['total'] }}</span></div>
                @empty
                    <p class="text-sm text-gray-500">No data yet.</p>
                @endforelse
                <p class="text-xs text-gray-500 mt-3">Use this to decide what to re-teach in class.</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="p-4 flex flex-wrap items-center justify-between gap-3 border-b border-gray-100">
                <h2 class="font-serif text-lg font-bold text-ddu-dark">Players</h2>
                <form method="GET" class="flex gap-2">
                    <input name="q" value="{{ $search }}" placeholder="Search name…" class="rounded-lg border-gray-300 text-sm">
                    <button class="bg-gray-100 px-3 rounded-lg text-sm">Search</button>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                        <tr>
                            <th class="text-left p-3">Name</th>
                            <th class="text-left p-3">Levels</th>
                            <th class="text-right p-3">Stars</th>
                            <th class="text-right p-3">XP</th>
                            <th class="text-right p-3">Hints</th>
                            <th class="text-right p-3">Attempts</th>
                            <th class="text-left p-3">Start tier</th>
                            <th class="text-left p-3">Last seen</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($players as $p)
                            <tr class="border-t border-gray-100 hover:bg-gray-50">
                                <td class="p-3 font-medium text-ddu-dark">{{ $p->name }}</td>
                                <td class="p-3">
                                    <div class="flex items-center gap-2">
                                        <div class="w-28 h-2 bg-gray-100 rounded-full overflow-hidden"><div class="h-full bg-ddu-green" style="width: {{ round(100 * $p->completed_count / max(1, $totalLevels)) }}%"></div></div>
                                        <span class="text-gray-600">{{ $p->completed_count }}/{{ $totalLevels }}</span>
                                    </div>
                                </td>
                                <td class="p-3 text-right">{{ (int) $p->stars_sum }}</td>
                                <td class="p-3 text-right font-bold text-ddu-blue">{{ $p->xp }}</td>
                                <td class="p-3 text-right">{{ (int) $p->hints_sum }}</td>
                                <td class="p-3 text-right">{{ $p->attempts_count }}</td>
                                <td class="p-3">{{ $p->start_tier }}</td>
                                <td class="p-3 text-gray-500">{{ $p->last_seen_at?->diffForHumans() ?? '—' }}</td>
                                <td class="p-3 text-right"><a href="{{ route('admin.arena.show', $p) }}" class="text-ddu-blue hover:underline">Details →</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="p-6 text-center text-gray-500">No players yet. Students create their player at <b>{{ route('arena.login') }}</b></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4">{{ $players->links() }}</div>
        </div>
    </div>
</x-app-layout>
