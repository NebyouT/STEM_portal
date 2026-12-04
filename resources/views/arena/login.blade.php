@extends('arena.layout')
@section('title', 'Enter the Arena')

@section('content')
<div class="grid lg:grid-cols-2 gap-8 items-center py-6">
    <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 text-xs text-slate-300 mb-5 arena-mono">
            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span> g++ compiler online
        </div>
        <h1 class="text-4xl sm:text-5xl font-extrabold text-white leading-tight">
            Learn C++ by <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#3b82f6] to-[#22c55e]">playing</span>.<br>
            From zero to <span class="text-[#ffd600]">hero</span>.
        </h1>
        <p class="mt-4 text-slate-300 max-w-xl">
            100 levels that follow your Computer Programming module chapter by chapter — algorithms, cout, loops,
            functions, arrays, pointers, structures and files. Drag blocks, predict output, hunt bugs and write real C++
            that is compiled on the server.
        </p>
        <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
            @foreach([['🧩', 'Block Builder'], ['🔮', 'Output Oracle'], ['🕵️', 'Error Detective'], ['💻', 'Hacker Terminal']] as [$i, $t])
                <div class="arena-panel p-3"><div class="text-2xl">{{ $i }}</div><div class="text-xs text-slate-300 mt-1">{{ $t }}</div></div>
            @endforeach
        </div>
        @if($players > 0)
            <p class="mt-5 text-sm text-slate-400">{{ $players }} {{ Str::plural('coder', $players) }} already in the Arena.</p>
        @endif
    </div>

    <div class="space-y-5" x-data="{ tab: '{{ $errors->join->any() ? 'join' : 'login' }}' }">
        <div class="flex gap-2 p-1 arena-panel w-fit">
            <button @click="tab = 'login'" :class="tab === 'login' ? 'bg-white/10 text-white' : 'text-slate-400'" class="px-4 py-2 rounded-xl text-sm font-semibold">I have a player</button>
            <button @click="tab = 'join'" :class="tab === 'join' ? 'bg-white/10 text-white' : 'text-slate-400'" class="px-4 py-2 rounded-xl text-sm font-semibold">Create my player</button>
        </div>

        <form x-show="tab === 'login'" method="POST" action="{{ route('arena.login.post') }}" class="arena-panel arena-glow p-6 space-y-4">
            @csrf
            <h2 class="text-xl font-bold text-white">Enter the Arena</h2>
            <div>
                <label class="text-sm text-slate-300">Your name</label>
                <input name="name" value="{{ old('name') }}" required maxlength="60" autocomplete="username" class="arena-input mt-1" placeholder="e.g. Hanna Tesfaye">
            </div>
            <div>
                <label class="text-sm text-slate-300">Password</label>
                <input name="password" type="password" required maxlength="60" autocomplete="current-password" class="arena-input mt-1">
            </div>
            @if($errors->login->any())
                <p class="text-sm text-rose-400">{{ $errors->login->first() }}</p>
            @endif
            <button class="arena-btn arena-btn-primary w-full justify-center">▶ Play</button>
        </form>

        <form x-show="tab === 'join'" x-cloak method="POST" action="{{ route('arena.join') }}" class="arena-panel arena-glow p-6 space-y-4">
            @csrf
            <h2 class="text-xl font-bold text-white">Create your player</h2>
            <p class="text-sm text-slate-400">Use your real name so your teacher can see your progress. Choose a simple password you will remember.</p>
            <div>
                <label class="text-sm text-slate-300">Full name</label>
                <input name="name" value="{{ old('name') }}" required minlength="2" maxlength="60" class="arena-input mt-1" placeholder="e.g. Hanna Tesfaye">
            </div>
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="text-sm text-slate-300">Password</label>
                    <input name="password" type="password" required minlength="4" maxlength="60" autocomplete="new-password" class="arena-input mt-1">
                </div>
                <div>
                    <label class="text-sm text-slate-300">Repeat password</label>
                    <input name="password_confirmation" type="password" required minlength="4" maxlength="60" autocomplete="new-password" class="arena-input mt-1">
                </div>
            </div>
            @if($errors->join->any())
                <p class="text-sm text-rose-400">{{ $errors->join->first() }}</p>
            @endif
            <button class="arena-btn arena-btn-go w-full justify-center">🚀 Create & start</button>
            <p class="text-xs text-slate-500">Forgot your password later? Your teacher can reset it.</p>
        </form>
    </div>
</div>
@endsection
