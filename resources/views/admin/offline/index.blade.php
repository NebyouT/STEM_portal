<x-app-layout title="In-Person Courses">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="font-serif text-3xl font-bold text-ddu-dark mb-2">In-Person Courses</h1>
        <p class="text-gray-600 mb-6">Manage offline courses, attendance, and lecturer progress tracking.</p>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($courses as $course)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-ddu-bronze hover:shadow-xl transition-all">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-medium text-ddu-bronze bg-amber-50 px-2 py-1 rounded">
                            {{ ucfirst($course->type) }}
                        </span>
                        @if($course->type === 'hybrid')
                            <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded">Hybrid</span>
                        @else
                            <span class="text-xs bg-orange-100 text-orange-700 px-2 py-1 rounded">📍 In-Person</span>
                        @endif
                    </div>
                    <h3 class="font-serif text-xl font-bold text-ddu-dark mb-2">{{ $course->title }}</h3>
                    @if($course->location)
                        <p class="text-sm text-gray-500 mb-1">📍 {{ $course->location }}</p>
                    @endif
                    @if($course->schedule)
                        <p class="text-sm text-gray-500 mb-2">🕐 {{ $course->schedule }}</p>
                    @endif
                    <div class="flex items-center text-sm text-gray-500 space-x-4">
                        <span>📖 {{ $course->lessons_count }} lessons</span>
                        <span>👥 {{ $course->enrollments_count }} enrolled</span>
                    </div>
                </div>
                <div class="bg-gray-50 px-6 py-3 border-t border-gray-100">
                    <a href="{{ route('admin.offline.course', $course) }}" class="block text-center bg-ddu-bronze text-white hover:bg-ddu-bronze-dark py-2 rounded-lg text-sm font-bold transition-all">
                        Manage →
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full bg-white rounded-xl shadow p-12 text-center">
                <div class="text-5xl mb-4">🏫</div>
                <h3 class="font-serif text-xl font-bold text-ddu-dark mb-2">No In-Person Courses</h3>
                <p class="text-gray-500">Create a course with type "Offline" or "Hybrid" to see it here.</p>
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
