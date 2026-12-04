<x-app-layout title="My Courses">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="font-serif text-3xl font-bold text-ddu-dark mb-2">My Courses</h1>
        <p class="text-gray-600 mb-8">Continue learning where you left off.</p>

        @if($enrolledCourses->count())
            <div class="grid md:grid-cols-2 gap-6">
                @foreach($enrolledCourses as $course)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-ddu-blue hover:shadow-xl transition-all">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-medium text-ddu-blue bg-blue-50 px-2 py-1 rounded">{{ ucfirst(str_replace('_', ' ', $course->track)) }}</span>
                            @php
                                $enrollment = $course->enrollments->first();
                                $progress = $enrollment?->progress ?? 0;
                            @endphp
                            <span class="text-sm font-bold text-ddu-blue">{{ $progress }}%</span>
                        </div>
                        <h3 class="font-serif text-xl font-bold text-ddu-dark mb-2">{{ $course->title }}</h3>
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($course->description, 120) }}</p>

                        <div class="flex items-center text-sm text-gray-500 mb-4 space-x-4">
                            <span>📖 {{ $course->lessons->count() }} lessons</span>
                            <span>💻 {{ $course->practiceProblems->count() }} exercises</span>
                        </div>

                        <div class="mb-4">
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-ddu-blue h-2 rounded-full" style="width: {{ $progress }}%"></div>
                            </div>
                        </div>

                        <a href="{{ route('student.courses.show', $course) }}"
                           class="block w-full text-center bg-ddu-blue text-white hover:bg-ddu-blue-dark py-3 rounded-lg font-bold transition-all">
                            Continue Learning →
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-xl shadow p-12 text-center">
                <div class="text-5xl mb-4">📚</div>
                <h3 class="font-serif text-xl font-bold text-ddu-dark mb-2">No Courses Yet</h3>
                <p class="text-gray-500">You haven't been enrolled in any courses yet. Contact your administrator.</p>
            </div>
        @endif
    </div>
</x-app-layout>
