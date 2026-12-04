<x-app-layout title="Summer Programs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-12">
            <h1 class="font-serif text-3xl md:text-4xl font-bold text-ddu-dark mb-3">Summer Coding Programs</h1>
            <p class="text-gray-600 max-w-2xl mx-auto">Explore our online and in-person coding courses designed for students in grades 8–12.</p>
            <div class="w-24 h-1 bg-ddu-yellow mx-auto mt-4"></div>
        </div>

        {{-- Online Courses --}}
        @if($onlineCourses->count())
        <div class="mb-16">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-ddu-blue rounded-lg flex items-center justify-center mr-3">
                    <span class="text-white text-lg">💻</span>
                </div>
                <h2 class="font-serif text-2xl font-bold text-ddu-dark">Online Courses</h2>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($onlineCourses as $course)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-ddu-blue hover:shadow-xl transition-all">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-medium text-ddu-blue bg-blue-50 px-3 py-1 rounded-full">{{ ucfirst(str_replace('_', ' ', $course->track)) }}</span>
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">Online</span>
                        </div>
                        <h3 class="font-serif text-xl font-bold text-ddu-dark mb-2">{{ $course->title }}</h3>
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($course->description, 120) }}</p>
                        <div class="flex items-center text-sm text-gray-500 space-x-4">
                            <span>📖 {{ $course->lessons_count }} lessons</span>
                            <span>💻 {{ $course->practice_problems_count }} exercises</span>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-3 border-t border-gray-100">
                        <a href="{{ route('public.apply') }}" class="block text-center bg-ddu-blue text-white hover:bg-ddu-blue-dark py-2 rounded-lg text-sm font-bold transition-all">
                            Enroll Now →
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Offline / In-Person Courses --}}
        @if($offlineCourses->count())
        <div class="mb-16">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-ddu-bronze rounded-lg flex items-center justify-center mr-3">
                    <span class="text-white text-lg">🏫</span>
                </div>
                <h2 class="font-serif text-2xl font-bold text-ddu-dark">In-Person Courses</h2>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($offlineCourses as $course)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-ddu-bronze hover:shadow-xl transition-all">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-medium text-ddu-bronze bg-amber-50 px-3 py-1 rounded-full">{{ ucfirst(str_replace('_', ' ', $course->track)) }}</span>
                            <span class="text-xs bg-orange-100 text-orange-700 px-2 py-1 rounded-full">📍 In-Person</span>
                        </div>
                        <h3 class="font-serif text-xl font-bold text-ddu-dark mb-2">{{ $course->title }}</h3>
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($course->description, 120) }}</p>
                        @if($course->location)
                            <div class="flex items-center text-sm text-gray-500 mb-1">
                                <span class="mr-2">📍</span> {{ $course->location }}
                            </div>
                        @endif
                        @if($course->schedule)
                            <div class="flex items-center text-sm text-gray-500 mb-1">
                                <span class="mr-2">🕐</span> {{ $course->schedule }}
                            </div>
                        @endif
                        <div class="flex items-center text-sm text-gray-500 space-x-4 mt-2">
                            <span>📖 {{ $course->lessons_count }} lessons</span>
                            @if($course->max_students)
                                <span>👥 Max {{ $course->max_students }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-3 border-t border-gray-100">
                        <a href="{{ route('public.apply') }}" class="block text-center bg-ddu-bronze text-white hover:bg-ddu-bronze-dark py-2 rounded-lg text-sm font-bold transition-all">
                            Register →
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($onlineCourses->isEmpty() && $offlineCourses->isEmpty())
        <div class="bg-white rounded-xl shadow p-12 text-center">
            <div class="text-5xl mb-4">📚</div>
            <h3 class="font-serif text-xl font-bold text-ddu-dark mb-2">Programs Coming Soon</h3>
            <p class="text-gray-500">Check back later for available courses!</p>
        </div>
        @endif
    </div>
</x-app-layout>
