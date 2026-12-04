@extends('arena.layout')
@section('title', 'Playground')

@section('content')
<div x-data="arenaPlayground(@js(['examples' => $examples, 'manual' => $manual, 'url' => route('arena.playground.run')]))" class="space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-white">🧪 Playground</h1>
            <p class="text-sm text-slate-400">Type any C++ program from the module and run it with the real g++ compiler. Old Turbo C++ code (void main, iostream.h, getch) works too.</p>
        </div>
        <div class="flex gap-2 items-center">
            <select x-model="selected" @change="load()" class="arena-input !w-auto text-sm">
                <option value="">📚 Load a module example…</option>
                @foreach($examples as $i => $ex)
                    <option value="{{ $i }}">{{ $ex['chapter'] }} — {{ $ex['title'] }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 arena-panel p-3">
            <div class="text-xs arena-mono text-slate-400 px-1 pb-2">📄 main.cpp</div>
            <div x-ref="editor" class="arena-editor" style="height: 520px"></div>
            <div class="flex items-center gap-3 mt-3">
                <button class="arena-btn arena-btn-go" @click="run()" :disabled="busy">▶ Compile & Run <span class="text-[10px] opacity-60">Ctrl+Enter</span></button>
                <span x-show="busy" class="text-sm text-slate-400 arena-mono">⚙ g++ is working…</span>
            </div>
        </div>
        <div class="space-y-5">
            <div class="arena-panel p-4">
                <div class="text-sm font-semibold text-slate-200 mb-2">⌨ Input (stdin)</div>
                <textarea x-model="stdin" rows="4" class="arena-input arena-mono text-sm" placeholder="Values your program reads with cin…" spellcheck="false"></textarea>
            </div>
            <div class="arena-panel p-4">
                <div class="flex justify-between items-center mb-2">
                    <div class="text-sm font-semibold text-slate-200">🖥 Output</div>
                    <button class="text-xs text-slate-400 hover:text-white" @click="term = []">clear</button>
                </div>
                <div x-ref="term" class="arena-term"><template x-for="(l, i) in term" :key="i"><div :class="'t-' + l.kind" x-text="l.text"></div></template></div>
            </div>
            <div class="arena-panel p-4">
                <div class="text-sm font-semibold text-slate-200 mb-2">📖 Quick manual</div>
                <select x-model="manTopic" class="arena-input text-sm">
                    <option value="">Choose a topic…</option>
                    @foreach(array_keys($manual) as $topic)
                        <option value="{{ $topic }}">{{ $topic }}</option>
                    @endforeach
                </select>
                <pre x-show="manTopic" class="mt-2 text-xs arena-mono text-violet-200 whitespace-pre-wrap" x-text="manual[manTopic]"></pre>
            </div>
        </div>
    </div>
</div>
@endsection
