@extends('arena.layout')
@section('title', 'Level '.$level['id'].' · '.$level['title'])

@php
    $modeLabel = [
        'quiz' => ['🧠', 'Concept Check'], 'blocks' => ['🧩', 'Block Builder'], 'predict' => ['🔮', 'Output Oracle'],
        'fill' => ['✏️', 'Fill the Gap'], 'code' => ['💻', 'Hacker Terminal'], 'debug' => ['🕵️', 'Error Detective'],
    ][$level['mode']];
    $isCode = in_array($level['mode'], ['code', 'debug'], true);
@endphp

@section('content')
<div x-data="arenaLevel(@js($payload))" class="space-y-5">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ route('arena.map') }}#tier-{{ $level['tier'] }}" class="arena-btn arena-btn-ghost !px-3" title="Back to map">←</a>
            <div class="min-w-0">
                <div class="text-xs arena-mono" style="color: {{ $tier['color'] }}">
                    TIER {{ $level['tier'] }} · {{ strtoupper($tier['title']) }} · LEVEL {{ $level['position'] }}/10 · MODULE {{ $level['chapter'] }}
                </div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-white truncate">{{ $level['id'] }}. {{ $level['title'] }}</h1>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/5 text-slate-200">{{ $modeLabel[0] }} {{ $level['game'] ?? $modeLabel[1] }}</span>
            <span class="px-3 py-1 rounded-full text-sm arena-stars bg-white/5" x-text="starsLine(progress.stars)"></span>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-5">
        {{-- Main column --}}
        <div class="lg:col-span-2 space-y-5">
            <div class="arena-panel p-5">
                @if(!empty($level['story']))
                    <p class="text-slate-400 text-sm italic mb-2">{{ $level['story'] }}</p>
                @endif
                <div class="text-white whitespace-pre-line leading-relaxed">{{ $level['task'] }}</div>
            </div>

            {{-- ================= QUIZ ================= --}}
            @if($level['mode'] === 'quiz')
                <template x-for="(q, qi) in level.questions" :key="qi">
                    <div class="arena-panel p-5">
                        <div class="text-xs text-slate-500 arena-mono mb-1" x-text="'Question ' + (qi + 1)"></div>
                        <div class="font-semibold text-white" x-text="q.q"></div>
                        <pre x-show="q.code" class="arena-code-view mt-3" x-text="q.code"></pre>
                        <div class="grid sm:grid-cols-2 gap-2 mt-3">
                            <template x-for="(opt, oi) in q.options" :key="oi">
                                <div class="arena-opt arena-mono text-sm text-slate-200 whitespace-pre-wrap"
                                     :class="{ sel: answers[qi] === oi, bad: answers[qi] === oi && result && !result.pass && (result.wrong || []).includes(qi) }"
                                     @click="answers[qi] = oi; touched(); result = null" x-text="opt"></div>
                            </template>
                        </div>
                    </div>
                </template>
            @endif

            {{-- ================= PREDICT ================= --}}
            @if($level['mode'] === 'predict')
                <div class="arena-panel p-5">
                    <div class="text-xs text-slate-400 mb-2 arena-mono">main.cpp — read it, don't run it 🙂</div>
                    <div class="arena-code-view" x-text="level.code"></div>
                    <template x-if="level.stdin"><div class="mt-2 text-sm text-slate-400">Input: <code class="text-slate-200" x-text="level.stdin"></code></div></template>
                </div>
                <div class="arena-panel p-5">
                    <template x-if="level.options">
                        <div class="grid sm:grid-cols-2 gap-2">
                            <template x-for="(opt, oi) in level.options" :key="oi">
                                <div class="arena-opt arena-mono text-sm text-slate-100 whitespace-pre" :class="{ sel: option === oi }" @click="option = oi; touched(); result = null" x-text="opt"></div>
                            </template>
                        </div>
                    </template>
                    <template x-if="!level.options">
                        <div>
                            <label class="text-sm text-slate-300">The program prints:</label>
                            <textarea x-model="answer" @input="touched(); result = null" rows="3" class="arena-input arena-mono mt-1" placeholder="Type the exact output…" spellcheck="false"></textarea>
                        </div>
                    </template>
                </div>
            @endif

            {{-- ================= FILL ================= --}}
            @if($level['mode'] === 'fill')
                <div class="arena-panel p-5">
                    <div class="arena-code-view"><template x-for="(part, pi) in fillParts()" :key="pi"><span><span x-show="part.text !== undefined" x-text="part.text"></span><template x-if="part.slot !== undefined"><span><template x-if="level.slots[part.slot].options"><select class="arena-slot" :class="slotWrong(part.slot) && 'bad'" x-model="slots[part.slot]" @change="touched(); result = null"><option value="">▾ ?</option><template x-for="o in level.slots[part.slot].options" :key="o"><option :value="o" x-text="o === '' ? '(nothing)' : o"></option></template></select></template><template x-if="!level.slots[part.slot].options"><input class="arena-slot w-24" :class="slotWrong(part.slot) && 'bad'" x-model="slots[part.slot]" @input="touched(); result = null"></template></span></template></span></template></div>
                </div>
            @endif

            {{-- ================= BLOCKS ================= --}}
            @if($level['mode'] === 'blocks')
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="arena-panel p-4">
                        <div class="flex items-center justify-between mb-2">
                            <div class="text-sm font-semibold text-slate-200">🧰 Blocks</div>
                            <div class="text-xs text-slate-500">drag → or tap</div>
                        </div>
                        <div x-ref="pool" class="arena-dropzone" data-empty="All blocks used"></div>
                    </div>
                    <div class="arena-panel p-4">
                        <div class="flex items-center justify-between mb-2">
                            <div class="text-sm font-semibold text-slate-200">{{ ($level['lang'] ?? 'cpp') === 'cpp' ? '📄 main.cpp' : '📝 Algorithm' }}</div>
                            <button class="text-xs text-slate-400 hover:text-white" @click="resetBlocks()">↺ reset</button>
                        </div>
                        <template x-if="level.fixedTop"><pre class="arena-code-view !py-2 !text-xs opacity-70 mb-1" x-text="level.fixedTop + '   // (given)'"></pre></template>
                        <div x-ref="program" class="arena-dropzone" data-empty="Drag blocks here in the right order"></div>
                    </div>
                </div>
                <template x-if="level.tests && level.tests.length">
                    <div class="text-xs text-slate-400">
                        g++ will compile your arrangement and test it:
                        <template x-for="t in level.tests"><span class="arena-mono ml-2 px-2 py-0.5 rounded bg-white/5"><span x-text="t.in ? 'in: ' + t.in + ' → ' : ''"></span>out: <span x-text="t.out"></span></span></template>
                    </div>
                </template>
            @endif

            {{-- ================= CODE / DEBUG ================= --}}
            @if($isCode)
                <div class="arena-panel p-3">
                    <div class="flex items-center justify-between px-1 pb-2">
                        <div class="text-xs arena-mono text-slate-400">📄 main.cpp</div>
                        <div class="flex gap-2">
                            <button class="text-xs text-slate-400 hover:text-white" @click="resetCode()">↺ starter code</button>
                        </div>
                    </div>
                    <div x-ref="editor" class="arena-editor"></div>
                    <div class="flex flex-wrap items-center gap-2 mt-3">
                        <button class="arena-btn arena-btn-ghost" @click="run()" :disabled="busy">▶ Run <span class="text-[10px] opacity-60">Ctrl+Enter</span></button>
                        <button class="arena-btn arena-btn-go" @click="check()" :disabled="busy">✔ Submit <span class="text-[10px] opacity-60">Ctrl+S</span></button>
                        <span x-show="busy" class="text-sm text-slate-400 arena-mono">⚙ compiling with g++…</span>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-4">
                    <div class="arena-panel p-4 md:col-span-1">
                        <div class="text-sm font-semibold text-slate-200 mb-2">⌨ Input (stdin) for Run</div>
                        <textarea x-model="stdin" rows="6" class="arena-input arena-mono text-sm" placeholder="Type input here…" spellcheck="false"></textarea>
                        <template x-if="level.tests.length">
                            <div class="mt-2 flex flex-wrap gap-1">
                                <template x-for="t in level.tests"><button class="text-xs px-2 py-1 rounded bg-white/5 text-slate-300 hover:bg-white/10" @click="useTestInput(t)" x-text="'use ' + t.name"></button></template>
                            </div>
                        </template>
                    </div>
                    <div class="arena-panel p-4 md:col-span-2">
                        <div class="flex gap-2 mb-2 text-sm">
                            <button @click="tab = 'output'" :class="tab === 'output' ? 'text-white bg-white/10' : 'text-slate-400'" class="px-3 py-1 rounded-lg">🖥 Terminal</button>
                            <button @click="tab = 'tests'" :class="tab === 'tests' ? 'text-white bg-white/10' : 'text-slate-400'" class="px-3 py-1 rounded-lg">🧪 Tests <span x-show="result && result.tests" x-text="result && result.tests ? '(' + result.tests.filter(t => t.pass).length + '/' + result.tests.length + ')' : ''"></span></button>
                        </div>
                        <div x-show="tab === 'output'">
                            <div x-ref="term" class="arena-term"><template x-for="(l, i) in term" :key="i"><div :class="'t-' + l.kind" x-text="l.text"></div></template></div>
                            <form @submit.prevent="runCommand()" class="flex items-center gap-2 mt-2 arena-mono text-sm">
                                <span class="text-green-400">coder@arena:~$</span>
                                <input x-model="cmd" class="flex-1 bg-transparent border-0 border-b border-white/10 focus:ring-0 focus:border-sky-500 text-slate-100 px-1 py-1" placeholder="help, run, submit, hint, man cout …" autocomplete="off" spellcheck="false">
                            </form>
                        </div>
                        <div x-show="tab === 'tests'" class="space-y-2 max-h-[300px] overflow-auto">
                            <template x-if="!result || !result.tests">
                                <div class="space-y-2">
                                    <template x-for="t in level.tests">
                                        <div class="rounded-lg bg-black/30 p-3 text-xs arena-mono">
                                            <div class="text-slate-300 font-semibold" x-text="t.name"></div>
                                            <template x-if="t.args"><div class="text-slate-400">args: <span x-text="JSON.stringify(t.args)"></span></div></template>
                                            <template x-if="t.files"><div class="text-slate-400">files: <span x-text="Object.keys(t.files).join(', ')"></span></div></template>
                                            <div class="grid grid-cols-2 gap-2 mt-1"><div><div class="text-slate-500">input</div><pre class="text-slate-200 whitespace-pre-wrap" x-text="t.in || '(none)'"></pre></div><div><div class="text-slate-500">expected output</div><pre class="text-green-300 whitespace-pre-wrap" x-text="t.out"></pre></div></div>
                                        </div>
                                    </template>
                                    <div class="text-xs text-slate-500" x-show="level.hiddenTests" x-text="'+ ' + level.hiddenTests + ' hidden test(s) check edge cases.'"></div>
                                </div>
                            </template>
                            <template x-if="result && result.tests">
                                <div class="space-y-2">
                                    <template x-for="t in result.tests">
                                        <div class="rounded-lg p-3 text-xs arena-mono" :class="t.pass ? 'bg-green-500/10' : 'bg-rose-500/10'">
                                            <div class="font-semibold" :class="t.pass ? 'text-green-300' : 'text-rose-300'" x-text="(t.pass ? '✔ ' : '✖ ') + t.name + '  (' + t.ms + ' ms)'"></div>
                                            <div class="text-slate-300 mt-1" x-show="t.message" x-text="t.message"></div>
                                            <template x-if="!t.hidden && !t.pass">
                                                <div class="grid grid-cols-3 gap-2 mt-2">
                                                    <div><div class="text-slate-500">input</div><pre class="whitespace-pre-wrap text-slate-200" x-text="t.input || '(none)'"></pre></div>
                                                    <div><div class="text-slate-500">expected</div><pre class="whitespace-pre-wrap text-green-300" x-text="t.expected"></pre></div>
                                                    <div><div class="text-slate-500">your output</div><pre class="whitespace-pre-wrap text-rose-200" x-text="t.got || '(nothing)'"></pre></div>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Check button + result (non-code modes) --}}
            @unless($isCode)
                <div class="flex flex-wrap items-center gap-3">
                    <button class="arena-btn arena-btn-go text-base px-6 py-3" @click="check()" :disabled="busy">
                        <span x-show="!busy">✔ Check</span><span x-show="busy">⚙ Checking…</span>
                    </button>
                </div>
            @endunless

            <template x-if="result">
                <div class="arena-panel p-4 border-l-4" :class="result.pass ? '!border-l-green-500' : '!border-l-rose-500'">
                    <div class="font-semibold" :class="result.pass ? 'text-green-300' : 'text-rose-300'" x-text="result.message"></div>
                    <template x-for="n in (result.notes || [])"><div class="text-sm text-cyan-300 mt-1" x-text="'ℹ ' + n"></div></template>
                    @unless($isCode)
                        <template x-if="result.compile && !result.compile.ok">
                            <div class="mt-3 space-y-1 text-sm arena-mono">
                                <template x-for="d in result.compile.diagnostics.slice(0, 4)">
                                    <div><span class="text-rose-300" x-text="'line ' + d.line + ': ' + d.message"></span><div class="text-indigo-300 text-xs" x-text="'💡 ' + d.help"></div></div>
                                </template>
                            </div>
                        </template>
                        <template x-if="result.tests && !result.pass">
                            <div class="mt-2 text-sm text-slate-300 space-y-1">
                                <template x-for="t in result.tests.filter(t => !t.pass)"><div x-text="'✖ ' + t.name + ': ' + (t.message || '')"></div></template>
                            </div>
                        </template>
                    @endunless
                    <template x-if="result.pass && explain"><div class="mt-2 text-sm text-slate-200" x-text="'📘 ' + explain"></div></template>
                    <template x-if="result.pass && urls.next">
                        <a :href="urls.next" class="arena-btn arena-btn-primary mt-3">Next level →</a>
                    </template>
                </div>
            </template>
        </div>

        {{-- Side column --}}
        <aside class="space-y-5">
            <div class="arena-panel p-5">
                <div class="flex items-center justify-between">
                    <div class="font-semibold text-white">💡 Hints</div>
                    <div class="text-xs text-slate-400" x-text="hints.length + ' / ' + level.hintCount"></div>
                </div>
                <p class="text-xs text-slate-400 mt-1">Hint 1 is free. Hints 2 and 3 cost a star each — try first!</p>
                <div class="space-y-2 mt-3">
                    <template x-for="(h, i) in hints" :key="i">
                        <div class="rounded-lg p-3 text-sm" :class="['bg-sky-500/10 text-sky-100', 'bg-amber-500/10 text-amber-100', 'bg-rose-500/10 text-rose-100'][i] || 'bg-white/5'">
                            <div class="text-[10px] uppercase tracking-wider opacity-70" x-text="['Nudge', 'Diagnostic', 'Scaffold'][i] || 'Hint'"></div>
                            <div x-text="h"></div>
                        </div>
                    </template>
                </div>
                <button class="arena-btn arena-btn-warn w-full justify-center mt-3" @click="hint()" x-show="hints.length < level.hintCount">
                    <span x-text="hints.length === 0 ? 'Show a nudge' : (hints.length === 1 ? 'Show diagnostic hint (−1★)' : 'Show scaffold (−1★)')"></span>
                </button>
                <div class="text-xs text-amber-300 mt-2" x-show="maxStars" x-text="'Max stars for this level now: ' + '★'.repeat(maxStars || 0)"></div>
            </div>

            {{-- Visual helpers --}}
            @if(($level['visual']['type'] ?? null) === 'stack')
                <div class="arena-panel p-5">
                    <div class="font-semibold text-white mb-1">🗼 Recursion Tower</div>
                    <p class="text-xs text-slate-400 mb-3">Solve the level to watch the call stack grow and shrink.</p>
                    <div class="flex flex-col-reverse gap-1 min-h-[140px] justify-start">
                        <template x-for="(f, i) in stackShown" :key="f + i"><div class="arena-frame" x-text="f"></div></template>
                    </div>
                    <div class="mt-3 space-y-1">
                        <template x-for="(r, i) in stackReturns" :key="i"><div class="text-xs arena-mono text-green-300" x-text="'return ' + r"></div></template>
                    </div>
                    <button class="text-xs text-sky-400 mt-2" x-show="progress.done" @click="playVisual()">▶ replay</button>
                </div>
            @endif
            @if(($level['visual']['type'] ?? null) === 'memory')
                <div class="arena-panel p-5">
                    <div class="font-semibold text-white mb-3">🩺 Memory Map</div>
                    <table class="w-full text-xs arena-mono">
                        <thead class="text-slate-500"><tr><th class="text-left">name</th><th class="text-left">address</th><th class="text-left">value</th></tr></thead>
                        <tbody>
                            @foreach($level['visual']['cells'] as $cell)
                                <tr class="border-t border-white/5">
                                    <td class="py-1.5 text-sky-300">{{ $cell['name'] }}</td>
                                    <td class="text-slate-400">{{ $cell['addr'] }}</td>
                                    <td class="text-slate-100">{{ $cell['value'] }} @isset($cell['points'])<span class="text-amber-300">→ {{ $cell['points'] }}</span>@endisset</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <p class="text-xs text-slate-500 mt-2">Addresses are examples — real ones change every run.</p>
                </div>
            @endif
            @if(($level['visual']['type'] ?? null) === 'grid')
                <div class="arena-panel p-5">
                    <div class="font-semibold text-white mb-1">🗺 Rover view</div>
                    <p class="text-xs text-slate-400 mb-3">Press Run — your output is drawn as a map.</p>
                    <div class="arena-grid" :style="'grid-template-columns: repeat(' + (gridRows[0] ? gridRows[0].length : 1) + ', 24px)'">
                        <template x-for="(row, r) in gridRows"><template x-for="(ch, c) in row"><div class="arena-cell" :class="cellClass(ch)" x-text="ch === 'S' || ch === 'E' ? ch : ''"></div></template></template>
                    </div>
                </div>
            @endif
            @if(($level['visual']['type'] ?? null) === 'maze')
                <div class="arena-panel p-5">
                    <div class="font-semibold text-white mb-3">🗺 Example maze</div>
                    <div class="arena-grid" :style="'grid-template-columns: repeat(' + (mazeRows(level.tests[0].in)[0] || []).length + ', 24px)'">
                        <template x-for="(row, r) in mazeRows(level.tests[0].in)"><template x-for="(ch, c) in row"><div class="arena-cell" :class="cellClass(ch)" x-text="ch === 'S' || ch === 'E' ? ch : ''"></div></template></template>
                    </div>
                </div>
            @endif

            <div class="arena-panel p-5 text-sm">
                <div class="font-semibold text-white mb-2">📘 From the module</div>
                <ul class="space-y-1.5 text-slate-300 list-disc pl-5">
                    @foreach(array_slice($tier['summary'], 0, 3) as $point)
                        <li>{{ $point }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="flex justify-between text-sm">
                @if($prevLevel)<a href="{{ route('arena.level', $prevLevel['id']) }}" class="text-slate-400 hover:text-white">← Level {{ $prevLevel['id'] }}</a>@else<span></span>@endif
                @if($nextLevel)<a href="{{ route('arena.level', $nextLevel['id']) }}" class="text-slate-400 hover:text-white">Level {{ $nextLevel['id'] }} →</a>@endif
            </div>
        </aside>
    </div>

    {{-- Win overlay --}}
    <div class="arena-win" x-show="showWin" x-cloak x-transition.opacity @keydown.escape.window="showWin = false">
        <div class="arena-panel arena-glow arena-win-card p-8 max-w-md w-full text-center" @click.outside="showWin = false">
            <div class="text-sm arena-mono text-green-400">LEVEL CLEARED</div>
            <div class="arena-big-stars my-3" x-text="starsLine(result?.reward?.stars ?? progress.stars)"></div>
            <div class="text-white text-xl font-extrabold">{{ $level['title'] }}</div>
            <div class="mt-2 text-[#ffd600] font-bold arena-mono" x-show="result?.reward?.xp_gained" x-text="'+' + (result?.reward?.xp_gained || 0) + ' XP'"></div>
            <p class="mt-3 text-sm text-slate-300" x-show="explain" x-text="explain"></p>
            <div class="mt-6 flex justify-center gap-3">
                <button class="arena-btn arena-btn-ghost" @click="showWin = false">Stay</button>
                <a x-show="urls.next" :href="urls.next" class="arena-btn arena-btn-go">Next level →</a>
                <a x-show="!urls.next" :href="urls.map" class="arena-btn arena-btn-go">Back to map 🏆</a>
            </div>
        </div>
    </div>
</div>
@endsection
