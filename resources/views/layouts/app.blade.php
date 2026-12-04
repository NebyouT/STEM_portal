<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'DDU Summer Bootcamp') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,600,700|inter:300,400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .bg-ddu-blue { background-color: #1B4DA1; }
        .bg-ddu-blue-dark { background-color: #153D80; }
        .bg-ddu-blue-50 { background-color: #EBF1FA; }
        .bg-ddu-yellow { background-color: #FFD600; }
        .bg-ddu-yellow-50 { background-color: #FFF8CC; }
        .bg-ddu-sand { background-color: #D8B283; }
        .bg-ddu-sand-50 { background-color: #F5EDE0; }
        .bg-ddu-green { background-color: #00A550; }
        .bg-ddu-green-50 { background-color: #E6F7ED; }
        .bg-ddu-bronze { background-color: #C28E38; }
        .text-ddu-blue { color: #1B4DA1; }
        .text-ddu-yellow { color: #FFD600; }
        .text-ddu-sand { color: #D8B283; }
        .text-ddu-green { color: #00A550; }
        .text-ddu-bronze { color: #C28E38; }
        .text-ddu-dark { color: #221F1F; }
        .border-ddu-blue { border-color: #1B4DA1; }
        .border-ddu-yellow { border-color: #FFD600; }
        .border-ddu-green { border-color: #00A550; }
        .border-ddu-bronze { border-color: #C28E38; }
        .hover\:bg-ddu-blue-dark:hover { background-color: #153D80; }
        .hover\:bg-ddu-blue:hover { background-color: #1B4DA1; }
        .hover\:bg-ddu-yellow:hover { background-color: #FFD600; }
        .hover\:bg-ddu-green:hover { background-color: #00A550; }
        .hover\:bg-ddu-bronze:hover { background-color: #C28E38; }
        .hover\:text-ddu-blue:hover { color: #1B4DA1; }
        .ethiopian-border { border-left: 4px solid #1B4DA1; }
        .ddu-stripe { background: linear-gradient(90deg, #1B4DA1 33%, #FFD600 33%, #FFD600 66%, #00A550 66%); }
    </style>
</head>
<body class="h-full bg-white antialiased">
    <div class="min-h-full">
        {{-- Navigation --}}
        <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ route('public.landing') }}" class="flex items-center space-x-3">
                            <img src="{{ asset('ddu-logo.png') }}" alt="DDU Logo" class="w-10 h-10 rounded-full shadow-sm">
                            <div class="hidden sm:block">
                                <span class="text-ddu-blue font-serif font-bold text-base leading-tight block">Dire Dawa University</span>
                                <span class="text-ddu-bronze text-xs">Summer Bootcamp</span>
                            </div>
                        </a>
                    </div>

                    <div class="hidden md:flex items-center space-x-1">
                        <a href="{{ route('public.landing') }}" class="text-ddu-dark hover:text-ddu-blue px-3 py-2 rounded-md text-sm font-medium transition-colors">Home</a>
                        <a href="{{ route('public.programs') }}" class="text-ddu-dark hover:text-ddu-blue px-3 py-2 rounded-md text-sm font-medium transition-colors">Programs</a>

                        @auth
                            @if(auth()->user()->isStudent())
                                {{-- Student: only quick links, dashboard is in dropdown --}}
                                <a href="{{ route('student.courses.index') }}" class="text-ddu-dark hover:text-ddu-blue px-3 py-2 rounded-md text-sm font-medium transition-colors">My Courses</a>
                                <a href="{{ route('student.community.index') }}" class="text-ddu-dark hover:text-ddu-blue px-3 py-2 rounded-md text-sm font-medium transition-colors">Community</a>
                                <a href="{{ route('student.messages.index') }}" class="text-ddu-dark hover:text-ddu-blue px-3 py-2 rounded-md text-sm font-medium transition-colors">Messages</a>
                                <a href="{{ route('arena.login') }}" class="text-ddu-dark hover:text-ddu-blue px-3 py-2 rounded-md text-sm font-medium transition-colors">💻 Code Arena</a>
                            @elseif(auth()->user()->isAdmin() || auth()->user()->isLecturer())
                                {{-- Admin/Lecturer: only quick links, dashboard is in dropdown --}}
                                <a href="{{ route('admin.cohorts.index') }}" class="text-ddu-dark hover:text-ddu-blue px-3 py-2 rounded-md text-sm font-medium transition-colors">Cohorts</a>
                                <a href="{{ route('admin.courses.index') }}" class="text-ddu-dark hover:text-ddu-blue px-3 py-2 rounded-md text-sm font-medium transition-colors">Courses</a>
                                <a href="{{ route('admin.applications.index') }}" class="text-ddu-dark hover:text-ddu-blue px-3 py-2 rounded-md text-sm font-medium transition-colors">Applications</a>
                                <a href="{{ route('admin.certificates.index') }}" class="text-ddu-dark hover:text-ddu-blue px-3 py-2 rounded-md text-sm font-medium transition-colors">Certificates</a>
                                <a href="{{ route('admin.arena.index') }}" class="text-ddu-dark hover:text-ddu-blue px-3 py-2 rounded-md text-sm font-medium transition-colors">💻 Code Arena</a>
                            @endif

                            <div class="flex items-center ml-4">
                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open = !open" class="flex items-center hover:bg-gray-50 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                        <span class="w-8 h-8 bg-ddu-blue rounded-full flex items-center justify-center text-white font-bold text-sm mr-2">
                                            {{ substr(auth()->user()->name, 0, 1) }}
                                        </span>
                                        <span class="text-ddu-dark">{{ auth()->user()->name }}</span>
                                        <svg class="ml-1 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                    <div x-show="open" @click.away="open = false" x-transition
                                         class="absolute right-0 mt-2 w-56 bg-white rounded-md shadow-lg border border-gray-100 py-1 z-50">
                                        <div class="px-4 py-2 text-xs text-gray-500 uppercase tracking-wide border-b border-gray-100">
                                            {{ ucfirst(auth()->user()->role) }} Account
                                        </div>
                                        @if(auth()->user()->isStudent())
                                            <a href="{{ route('student.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">📊 Dashboard</a>
                                            <a href="{{ route('student.profile.show') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">👤 My Profile</a>
                                            <a href="{{ route('student.courses.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">📚 My Courses</a>
                                            @php $unreadCount = \App\Models\Message::where('receiver_id', auth()->id())->where('read', false)->count(); @endphp
                                            <a href="{{ route('student.messages.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                                💬 Messages
                                                @if($unreadCount > 0)
                                                    <span class="ml-1 inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-red-500 rounded-full">{{ $unreadCount }}</span>
                                                @endif
                                            </a>
                                            @php $notifCount = \App\Models\Notification::where('user_id', auth()->id())->where('read', false)->count(); @endphp
                                            <a href="{{ route('student.notifications.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                                🔔 Notifications
                                                @if($notifCount > 0)
                                                    <span class="ml-1 inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-red-500 rounded-full">{{ $notifCount }}</span>
                                                @endif
                                            </a>
                                        @elseif(auth()->user()->isAdmin() || auth()->user()->isLecturer())
                                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">📊 Dashboard</a>
                                            <a href="{{ route('admin.cohorts.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">🎓 Cohorts</a>
                                            <a href="{{ route('admin.applications.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">📋 Applications</a>
                                            <a href="{{ route('admin.offline.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">🏫 In-Person Sessions</a>
                                            <a href="{{ route('admin.arena.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">💻 Code Arena (C++ games)</a>
                                            <a href="{{ route('admin.certificates.templates.gallery') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">🎨 Certificate Gallery</a>
                                            <a href="{{ route('admin.certificates.bulk.form') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">📦 Bulk Generate</a>
                                            <a href="{{ route('admin.certificates.import.form') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">📊 Import Excel</a>
                                            <a href="{{ route('admin.coming-soon.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">🚀 Coming Soon</a>
                                        @endif
                                        <div class="border-t border-gray-100 mt-1 pt-1">
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">🚪 Logout</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="text-ddu-dark hover:text-ddu-blue px-3 py-2 rounded-md text-sm font-medium transition-colors">Login</a>
                            <a href="{{ route('register') }}" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-4 py-2 rounded-md text-sm font-bold transition-colors">Register</a>
                        @endauth
                    </div>

                    {{-- Mobile hamburger --}}
                    <div class="md:hidden flex items-center">
                        <div x-data="{ mobileOpen: false }">
                            <button @click="mobileOpen = !mobileOpen" class="text-ddu-dark hover:bg-gray-50 p-2 rounded-md">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                            </button>
                            <div x-show="mobileOpen" @click.away="mobileOpen = false" x-transition
                                 class="absolute right-0 mt-2 w-64 bg-white rounded-md shadow-lg border border-gray-100 py-2 z-50">
                                <a href="{{ route('public.landing') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">🏠 Home</a>
                                <a href="{{ route('public.programs') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">📚 Programs</a>
                                @auth
                                    @if(auth()->user()->isStudent())
                                        <div class="border-t border-gray-100 mt-1 pt-1">
                                            <a href="{{ route('student.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">📊 Dashboard</a>
                                            <a href="{{ route('student.profile.show') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">👤 My Profile</a>
                                            <a href="{{ route('student.courses.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">📚 My Courses</a>
                                            <a href="{{ route('arena.login') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">💻 Code Arena</a>
                                            <a href="{{ route('student.community.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">💬 Community</a>
                                            <a href="{{ route('student.messages.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">✉️ Messages</a>
                                        </div>
                                    @elseif(auth()->user()->isAdmin() || auth()->user()->isLecturer())
                                        <div class="border-t border-gray-100 mt-1 pt-1">
                                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">📊 Dashboard</a>
                                            <a href="{{ route('admin.cohorts.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">🎓 Cohorts</a>
                                            <a href="{{ route('admin.courses.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">📚 Courses</a>
                                            <a href="{{ route('admin.arena.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">💻 Code Arena</a>
                                            <a href="{{ route('admin.applications.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">📋 Applications</a>
                                            <a href="{{ route('admin.certificates.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">🏆 Certificates</a>
                                        </div>
                                    @endif
                                    <div class="border-t border-gray-100 mt-1 pt-1">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">🚪 Logout</button>
                                        </form>
                                    </div>
                                @else
                                    <div class="border-t border-gray-100 mt-1 pt-1">
                                        <a href="{{ route('login') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">🔑 Login</a>
                                        <a href="{{ route('register') }}" class="block px-4 py-2 text-sm text-white bg-ddu-blue hover:bg-ddu-blue-dark rounded-md mx-4 my-1 text-center font-bold">Register</a>
                                    </div>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        {{-- Page Content --}}
        <main>
            @if(session('success'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                    <div class="bg-ddu-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center">
                        <span class="mr-2">✅</span> {{ session('success') }}
                    </div>
                </div>
            @endif
            @if(session('error'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center">
                        <span class="mr-2">❌</span> {{ session('error') }}
                    </div>
                </div>
            @endif
            {{ $slot }}
        </main>

        {{-- Footer --}}
        <footer class="bg-gray-50 border-t border-gray-200 mt-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <div class="flex items-center space-x-3 mb-4">
                            <img src="{{ asset('ddu-logo.png') }}" alt="DDU Logo" class="w-12 h-12 rounded-full">
                            <div>
                                <h3 class="text-ddu-dark font-serif font-bold text-lg">Dire Dawa University</h3>
                                <p class="text-ddu-blue text-xs">Summer Bootcamp Program</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm">Empowering the next generation of tech leaders in Eastern Ethiopia.</p>
                    </div>
                    <div>
                        <h3 class="text-ddu-dark font-serif font-bold text-lg mb-4">Quick Links</h3>
                        <ul class="space-y-2 text-sm">
                            <li><a href="{{ route('public.landing') }}" class="text-gray-600 hover:text-ddu-blue transition-colors">Home</a></li>
                            <li><a href="{{ route('public.programs') }}" class="text-gray-600 hover:text-ddu-blue transition-colors">Programs</a></li>
                            <li><a href="{{ route('public.apply') }}" class="text-gray-600 hover:text-ddu-blue transition-colors">Apply Now</a></li>
                            <li><a href="{{ route('public.status-check') }}" class="text-gray-600 hover:text-ddu-blue transition-colors">Check Application Status</a></li>
                            <li><a href="{{ route('arena.login') }}" class="text-gray-600 hover:text-ddu-blue transition-colors">💻 Code Arena (C++ games)</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-ddu-dark font-serif font-bold text-lg mb-4">Contact</h3>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-center"><span class="mr-2">📍</span> Dire Dawa, Ethiopia</li>
                            <li class="flex items-center"><span class="mr-2">📧</span> bootcamp@ddu.edu.et</li>
                            <li class="flex items-center"><span class="mr-2">📞</span> +251-91-123-4567</li>
                        </ul>
                    </div>
                </div>
                <div class="ddu-stripe h-1 rounded-full mt-8 mb-4"></div>
                <p class="text-center text-gray-500 text-sm">© {{ date('Y') }} Dire Dawa University Summer Bootcamp. All rights reserved.</p>
            </div>
        </footer>
    </div>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
