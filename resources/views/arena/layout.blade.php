<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Code Arena') · DDU Code Arena</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|jetbrains-mono:400,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/css/arena.css', 'resources/js/arena.js'])
</head>
<body class="arena-body antialiased" data-player="{{ isset($arenaPlayer) ? $arenaPlayer->name : '' }}">
    <header class="sticky top-0 z-40 border-b border-white/5 bg-[#070b16]/85 backdrop-blur">
        <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between gap-3">
            <a href="{{ isset($arenaPlayer) ? route('arena.map') : route('arena.login') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('ddu-logo.png') }}" alt="DDU" class="w-9 h-9 rounded-full ring-2 ring-white/10">
                <div class="leading-tight">
                    <div class="font-extrabold tracking-tight text-white">CODE <span class="text-[#ffd600]">ARENA</span></div>
                    <div class="text-[11px] text-slate-400">C++ · STEM Programming Module</div>
                </div>
            </a>

            @isset($arenaPlayer)
                <nav class="hidden md:flex items-center gap-1 text-sm">
                    @php $nav = [['arena.map', '🗺️ Map'], ['arena.playground', '🧪 Playground'], ['arena.progress', '📈 My Progress'], ['arena.leaderboard', '🏆 Leaderboard']]; @endphp
                    @foreach($nav as [$r, $label])
                        <a href="{{ route($r) }}" class="px-3 py-2 rounded-lg {{ request()->routeIs($r) ? 'bg-white/10 text-white' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">{{ $label }}</a>
                    @endforeach
                </nav>
                <div class="relative flex items-center gap-2" x-data="{ open: false, xp: {{ $arenaPlayer->xp }} }" @arena-xp.window="xp = $event.detail?.total_xp ?? xp">
                    <div class="hidden sm:flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#ffd600]/10 text-[#ffd600] text-sm font-bold arena-mono">⚡ <span x-text="xp"></span> XP</div>
                    <button @click="open = !open" class="flex items-center gap-2 px-2 py-1 rounded-full hover:bg-white/5">
                        <span class="w-8 h-8 rounded-full bg-gradient-to-br from-[#1b4da1] to-[#00a550] flex items-center justify-center text-xs font-bold text-white">{{ $arenaPlayer->initials() }}</span>
                        <span class="hidden sm:block text-sm text-slate-200 max-w-[140px] truncate">{{ $arenaPlayer->name }}</span>
                    </button>
                    <div x-show="open" x-cloak @click.outside="open = false" class="absolute right-0 top-12 w-56 arena-panel p-2 shadow-2xl">
                        <div class="md:hidden">
                            @foreach($nav as [$r, $label])
                                <a href="{{ route($r) }}" class="block px-3 py-2 rounded-lg text-sm text-slate-200 hover:bg-white/5">{{ $label }}</a>
                            @endforeach
                            <div class="border-t border-white/5 my-1"></div>
                        </div>
                        <form method="POST" action="{{ route('arena.logout') }}">
                            @csrf
                            <button class="w-full text-left px-3 py-2 rounded-lg text-sm text-slate-200 hover:bg-white/5">🚪 Log out</button>
                        </form>
                    </div>
                </div>
            @endisset
        </div>
    </header>

    @if(session('arena_status'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="arena-panel px-4 py-3 text-sm text-slate-200 border-l-4 !border-l-[#ffd600]">{{ session('arena_status') }}</div>
        </div>
    @endif

    <main class="max-w-7xl mx-auto px-4 py-6">
        @yield('content')
    </main>

    <footer class="max-w-7xl mx-auto px-4 pb-8 pt-4 text-xs text-slate-500 flex flex-wrap justify-between gap-2">
        <span>Dire Dawa University Summer Bootcamp · Code Arena</span>
        <span>Real g++ compiler · Based on the MoE STEM Computer Programming Module (Grade 9–11)</span>
    </footer>
</body>
</html>
