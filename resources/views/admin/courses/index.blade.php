<x-app-layout title="Manage Courses">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="font-serif text-3xl font-bold text-gray-900">Courses</h1>
                <p class="text-gray-600 mt-1">Manage curriculum tracks and content.</p>
            </div>
            <a href="{{ route('admin.courses.create') }}" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-6 py-3 rounded-lg font-bold transition-all">
                + New Course
            </a>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($courses as $course)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-ddu-blue hover:shadow-xl transition-all">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-2">
                        <span class="text-xs font-medium text-ddu-blue bg-green-50 px-2 py-1 rounded">
                            {{ ucfirst(str_replace('_', ' ', $course->track)) }}
                        </span>
                        @if($course->published)
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded">Published</span>
                        @else
                            <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded">Draft</span>
                        @endif
                    </div>
                    <h3 class="font-serif text-xl font-bold text-gray-900 mt-3">{{ $course->title }}</h3>
                    <p class="text-gray-600 text-sm mt-2">{{ Str::limit($course->description, 100) }}</p>

                    <div class="flex items-center mt-4 space-x-4 text-sm text-gray-500">
                        <span>📖 {{ $course->lessons_count }} lessons</span>
                        <span>💻 {{ $course->practice_problems_count }} exercises</span>
                        <span>👥 {{ $course->enrollments_count }} enrolled</span>
                    </div>
                </div>
                <div class="bg-gray-50 px-6 py-3 flex gap-2">
                    <a href="{{ route('admin.courses.show', $course) }}" class="flex-1 text-center bg-ddu-blue text-white py-2 rounded-lg text-sm font-bold hover:bg-ddu-blue-dark transition-all">
                        Manage
                    </a>
                    <a href="{{ route('admin.courses.edit', $course) }}" class="flex-1 text-center bg-gray-200 text-gray-700 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-all">
                        Edit
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full bg-white rounded-xl shadow p-12 text-center">
                <div class="text-5xl mb-4">📚</div>
                <h3 class="font-serif text-xl font-bold text-gray-900 mb-2">No Courses Yet</h3>
                <p class="text-gray-500 mb-4">Create your first course to start building curriculum.</p>
                <a href="{{ route('admin.courses.create') }}" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-6 py-3 rounded-lg font-bold">
                    + Create First Course
                </a>
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
