@extends('arena.layout')
@section('title', 'Placement Check')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="arena-panel arena-glow p-6 mb-6">
        <div class="text-xs arena-mono text-sky-400">DIAGNOSTIC · ABOUT 5 MINUTES</div>
        <h1 class="text-2xl font-extrabold text-white mt-1">Where should you start?</h1>
        <p class="text-slate-300 mt-2 text-sm">
            Answer these {{ count($questions) }} quick questions. If you already know some chapters, the Arena lets you start further up.
            Never seen C++ before? No problem — just press <b>Start from Level 1</b>.
        </p>
        <form method="POST" action="{{ route('arena.placement.submit') }}" class="mt-4">
            @csrf
            <input type="hidden" name="skip" value="1">
            <button class="arena-btn arena-btn-ghost">I'm new — start from Level 1</button>
        </form>
    </div>

    <form method="POST" action="{{ route('arena.placement.submit') }}" class="space-y-4" x-data="{ answers: {} }">
        @csrf
        @foreach($questions as $i => $q)
            <div class="arena-panel p-5">
                <div class="text-xs text-slate-500 arena-mono mb-1">Question {{ $i + 1 }}</div>
                <div class="font-semibold text-white">{{ $q['q'] }}</div>
                @if($q['code'])
                    <pre class="arena-code-view mt-3">{{ $q['code'] }}</pre>
                @endif
                <div class="grid sm:grid-cols-2 gap-2 mt-3">
                    @foreach($q['options'] as $o => $opt)
                        <label class="arena-opt flex items-start gap-2" :class="answers[{{ $i }}] == {{ $o }} && 'sel'">
                            <input type="radio" name="answers[{{ $i }}]" value="{{ $o }}" x-model="answers[{{ $i }}]" class="mt-1">
                            <span class="arena-mono text-sm whitespace-pre-wrap text-slate-200">{{ $opt }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach
        <button class="arena-btn arena-btn-go w-full justify-center py-3">✔ Finish placement</button>
    </form>
</div>
@endsection
