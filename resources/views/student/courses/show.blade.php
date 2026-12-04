<x-app-layout title="{{ $course->title }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Breadcrumb --}}
        <div class="text-sm text-gray-500 mb-4">
            <a href="{{ route('student.courses.index') }}" class="hover:text-ddu-blue">Courses</a>
            <span class="mx-1">›</span>
            <span class="text-ddu-dark">{{ $course->title }}</span>
        </div>

        {{-- Course Header --}}
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8 border-t-4 border-ddu-blue">
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="font-serif text-3xl font-bold text-ddu-dark">{{ $course->title }}</h1>
                    <p class="text-gray-600 mt-2">{{ $course->description }}</p>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-ddu-blue">{{ $enrollment->progress }}%</div>
                    <div class="text-sm text-gray-500">Complete</div>
                </div>
            </div>
            <div class="mt-4">
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div class="bg-ddu-blue h-3 rounded-full transition-all" style="width: {{ $enrollment->progress }}%"></div>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            {{-- Lessons List --}}
            <div class="lg:col-span-2">
                <h2 class="font-serif text-xl font-bold text-ddu-dark mb-4">📚 Lessons</h2>
                <div class="space-y-3">
                    @foreach($lessons as $lesson)
                        @php
                            $isCompleted = in_array($lesson->id, $completedLessonIds);
                        @endphp
                        <a href="{{ route('student.courses.lesson', ['course' => $course, 'lessonId' => $lesson->id]) }}"
                           class="block bg-white rounded-lg shadow p-4 hover:shadow-md transition-all {{ $isCompleted ? 'border-l-4 border-ddu-green' : 'border-l-4 border-gray-200' }}">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3 {{ $isCompleted ? 'bg-ddu-green text-white' : 'bg-gray-100 text-gray-500' }}">
                                        @if($isCompleted)
                                            ✓
                                        @else
                                            {{ $lesson->sort_order }}
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="font-medium text-ddu-dark">{{ $lesson->title }}</h3>
                                        <span class="text-xs text-gray-500">{{ $lesson->duration_minutes }} min</span>
                                    </div>
                                </div>
                                <span class="text-xs {{ $isCompleted ? 'text-ddu-green font-medium' : 'text-gray-400' }}">
                                    {{ $isCompleted ? 'Completed' : 'Not started' }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Sidebar: Practice Problems --}}
            <div>
                <h2 class="font-serif text-xl font-bold text-ddu-dark mb-4">💻 Practice Problems</h2>
                @if($practiceProblems->count())
                    <div class="space-y-3">
                        @foreach($practiceProblems as $problem)
                        <div class="bg-white rounded-lg shadow p-4">
                            <h3 class="font-medium text-ddu-dark text-sm">{{ $problem->title }}</h3>
                            <div class="flex items-center mt-2 space-x-2">
                                <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">
                                    Difficulty: {{ $problem->difficulty }}/5
                                </span>
                                <span class="text-xs text-gray-500">{{ $problem->max_score }} pts</span>
                            </div>
                            <a href="{{ route('student.practice.show', $problem) }}" class="text-ddu-blue text-sm font-medium hover:underline mt-2 inline-block">
                                View Problem →
                            </a>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white rounded-lg shadow p-4 text-center text-gray-400 text-sm">
                        No practice problems yet.
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
