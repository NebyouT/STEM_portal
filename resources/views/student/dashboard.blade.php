<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Welcome Header --}}
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-bold text-ddu-dark">Welcome back, {{ auth()->user()->name }}! 👋</h1>
            <p class="text-gray-500 mt-1">Here's what's happening with your bootcamp journey.</p>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">My Courses</p>
                        <p class="text-2xl font-bold text-ddu-blue">{{ $enrollments->count() }}</p>
                    </div>
                    <span class="text-3xl">📚</span>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Lessons Done</p>
                        <p class="text-2xl font-bold text-ddu-green">{{ $totalLessonsCompleted }}</p>
                    </div>
                    <span class="text-3xl">✅</span>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Messages</p>
                        <p class="text-2xl font-bold text-ddu-bronze">{{ $unreadMessages }}</p>
                    </div>
                    <span class="text-3xl">💬</span>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Notifications</p>
                        @php $notifCount = \App\Models\Notification::where('user_id', auth()->id())->where('read', false)->count(); @endphp
                        <p class="text-2xl font-bold text-ddu-yellow">{{ $notifCount }}</p>
                    </div>
                    <span class="text-3xl">🔔</span>
                </div>
            </div>
        </div>

        {{-- Profile Completion Reminder --}}
        @php
            $user = auth()->user();
            $missing = !$user->phone || !$user->school_name || !$user->grade || !$user->father_name;
        @endphp
        @if($missing)
            <div class="bg-ddu-yellow-50 border border-ddu-yellow/30 rounded-xl p-4 mb-6 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="text-2xl">📝</span>
                    <div>
                        <p class="font-medium text-ddu-dark">Complete your profile</p>
                        <p class="text-sm text-gray-600">Fill in your details for a smoother application experience.</p>
                    </div>
                </div>
                <a href="{{ route('student.profile.edit') }}" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-4 py-2 rounded-lg text-sm font-bold transition-all whitespace-nowrap">
                    Edit Profile
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Left Column: Enrollments & Courses --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Application Status --}}
                @php
                    $applications = \App\Models\Application::where('user_id', auth()->id())
                        ->with('cohort')
                        ->latest()
                        ->get();
                @endphp
                @if($applications->count() > 0)
                    <div class="bg-white rounded-xl border border-gray-200 p-6">
                        <h2 class="font-serif text-lg font-bold text-ddu-dark mb-4">📋 My Applications</h2>
                        <div class="space-y-3">
                            @foreach($applications as $app)
                                <div class="flex items-center justify-between p-3 rounded-lg {{ $app->status === 'pending' ? 'bg-ddu-yellow-50' : ($app->status === 'accepted' ? 'bg-ddu-green-50' : 'bg-red-50') }} border {{ $app->status === 'pending' ? 'border-ddu-yellow/30' : ($app->status === 'accepted' ? 'border-ddu-green/30' : 'border-red-200') }}">
                                    <div class="flex items-center gap-3">
                                        <span class="text-xl">
                                            @if($app->status === 'pending') ⏳
                                            @elseif($app->status === 'accepted') ✅
                                            @else ❌
                                            @endif
                                        </span>
                                        <div>
                                            <p class="font-medium text-ddu-dark text-sm">{{ $app->cohort->name ?? 'Cohort' }}</p>
                                            <p class="text-xs text-gray-500">Applied {{ $app->created_at->format('M j, Y') }}</p>
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                                        @if($app->status === 'pending') bg-ddu-yellow text-ddu-dark
                                        @elseif($app->status === 'accepted') bg-ddu-green text-white
                                        @else bg-red-500 text-white
                                        @endif">
                                        {{ ucfirst($app->status) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- My Enrolled Courses --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-serif text-lg font-bold text-ddu-dark">📚 My Enrolled Courses</h2>
                        <a href="{{ route('student.courses.index') }}" class="text-sm text-ddu-blue hover:underline">View All →</a>
                    </div>

                    @if($enrollments->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($enrollments as $enrollment)
                                <a href="{{ route('student.courses.show', $enrollment->course) }}"
                                   class="block p-4 rounded-xl border border-gray-200 hover:border-ddu-blue hover:shadow-md transition-all group">
                                    <div class="flex items-center gap-3 mb-3">
                                        <span class="text-2xl">
                                            @if($enrollment->course->type === 'offline') 🏫
                                            @elseif($enrollment->course->type === 'hybrid') 🔄
                                            @else 💻
                                            @endif
                                        </span>
                                        <div class="flex-1 min-w-0">
                                            <h3 class="font-semibold text-ddu-dark text-sm group-hover:text-ddu-blue transition-colors truncate">
                                                {{ $enrollment->course->title }}
                                            </h3>
                                            <span class="text-xs px-2 py-0.5 rounded-full
                                                @if($enrollment->status === 'active') bg-ddu-green-50 text-ddu-green
                                                @else bg-gray-100 text-gray-500
                                                @endif">
                                                {{ ucfirst($enrollment->status) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                                            <div class="bg-ddu-blue h-2 rounded-full transition-all" style="width: {{ $enrollment->progress }}%"></div>
                                        </div>
                                        <span class="text-xs text-gray-500 font-medium">{{ $enrollment->progress }}%</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <span class="text-4xl block mb-3">📭</span>
                            <p class="text-gray-500 mb-3">You're not enrolled in any courses yet.</p>
                            @if($applications->count() === 0)
                                <a href="{{ route('public.apply') }}" class="inline-block bg-ddu-blue text-white hover:bg-ddu-blue-dark px-5 py-2 rounded-lg text-sm font-bold transition-all">
                                    Apply Now →
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- Right Column: Notifications & Announcements --}}
            <div class="space-y-6">

                {{-- Quick Actions --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-serif text-lg font-bold text-ddu-dark mb-4">⚡ Quick Actions</h2>
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('student.profile.show') }}" class="flex items-center gap-2 p-3 rounded-lg bg-ddu-blue-50 hover:bg-ddu-blue-100 transition-colors text-sm font-medium text-ddu-blue">
                            👤 Profile
                        </a>
                        <a href="{{ route('student.courses.index') }}" class="flex items-center gap-2 p-3 rounded-lg bg-ddu-green-50 hover:bg-ddu-green-100 transition-colors text-sm font-medium text-ddu-green">
                            📚 Courses
                        </a>
                        <a href="{{ route('student.practice.index') }}" class="flex items-center gap-2 p-3 rounded-lg bg-ddu-yellow-50 hover:bg-ddu-yellow-100 transition-colors text-sm font-medium text-ddu-bronze">
                            💪 Practice
                        </a>
                        <a href="{{ route('arena.login') }}" class="col-span-2 flex items-center gap-2 p-3 rounded-lg bg-ddu-blue text-white hover:bg-ddu-blue-dark transition-colors text-sm font-bold">
                            💻 Code Arena — C++ games
                        </a>
                        <a href="{{ route('student.community.index') }}" class="flex items-center gap-2 p-3 rounded-lg bg-ddu-sand-50 hover:bg-ddu-sand/20 transition-colors text-sm font-medium text-ddu-dark">
                            💬 Community
                        </a>
                    </div>
                </div>

                {{-- Recent Notifications --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-serif text-lg font-bold text-ddu-dark">🔔 Notifications</h2>
                        <a href="{{ route('student.notifications.index') }}" class="text-sm text-ddu-blue hover:underline">See All →</a>
                    </div>
                    @php
                        $recentNotifs = \App\Models\Notification::where('user_id', auth()->id())
                            ->latest()->limit(5)->get();
                    @endphp
                    @if($recentNotifs->count() > 0)
                        <div class="space-y-2">
                            @foreach($recentNotifs as $notif)
                                <div class="flex items-start gap-2 p-2 rounded-lg {{ $notif->read ? '' : 'bg-ddu-blue-50' }}">
                                    <span class="text-lg flex-shrink-0">
                                        @if($notif->type === 'application_accepted') 🎉
                                        @elseif($notif->type === 'application_rejected') 📋
                                        @elseif($notif->type === 'certificate_issued') 🏆
                                        @else 🔔
                                        @endif
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-medium text-ddu-dark {{ $notif->read ? 'text-gray-500' : '' }}">{{ $notif->title }}</p>
                                        <p class="text-xs text-gray-400">{{ $notif->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-400 text-sm text-center py-4">No notifications yet.</p>
                    @endif
                </div>

                {{-- Recent Announcements --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-serif text-lg font-bold text-ddu-dark mb-4">📢 Announcements</h2>
                    @if($recentAnnouncements->count() > 0)
                        <div class="space-y-3">
                            @foreach($recentAnnouncements as $announcement)
                                <div class="p-3 rounded-lg bg-gray-50 border-l-4 border-ddu-blue">
                                    <h4 class="font-medium text-ddu-dark text-sm">{{ $announcement->title }}</h4>
                                    <p class="text-xs text-gray-500 mt-1">{{ Str::limit($announcement->content, 80) }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ $announcement->created_at->diffForHumans() }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-400 text-sm text-center py-4">No announcements yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
