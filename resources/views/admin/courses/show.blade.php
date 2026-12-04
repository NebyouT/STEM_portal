<x-app-layout title="{{ $course->title }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('admin.courses.index') }}" class="text-ddu-blue hover:underline text-sm mb-4 inline-block">← Back to Courses</a>

        <div class="bg-white rounded-xl shadow-lg p-8 mb-8 border-t-4 border-ddu-blue">
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="font-serif text-3xl font-bold text-gray-900">{{ $course->title }}</h1>
                    <p class="text-gray-600 mt-2">{{ $course->description }}</p>
                    <div class="flex items-center mt-3 space-x-3">
                        <span class="text-xs font-medium text-ddu-blue bg-green-50 px-2 py-1 rounded">{{ ucfirst(str_replace('_', ' ', $course->track)) }}</span>
                        @if($course->published)
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded">Published</span>
                        @else
                            <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded">Draft</span>
                        @endif
                    </div>
                </div>
                <a href="{{ route('admin.courses.edit', $course) }}" class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg text-sm font-medium">Edit</a>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-8">
            {{-- Lessons --}}
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-serif text-xl font-bold text-gray-900">📖 Lessons ({{ $course->lessons->count() }})</h2>
                </div>

                @if($course->lessons->count())
                    <div class="space-y-2 mb-4">
                        @foreach($course->lessons as $lesson)
                        <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50">
                            <div class="flex items-center">
                                <span class="w-6 h-6 bg-ddu-blue text-white rounded-full flex items-center justify-center text-xs font-bold mr-3">{{ $lesson->sort_order }}</span>
                                <div>
                                    <h4 class="font-medium text-gray-900 text-sm">{{ $lesson->title }}</h4>
                                    <span class="text-xs text-gray-500">{{ $lesson->duration_minutes }} min</span>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('admin.courses.lessons.destroy', ['course' => $course, 'lesson' => $lesson]) }}" onsubmit="return confirm('Delete this lesson?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs">Delete</button>
                            </form>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-400 text-sm mb-4">No lessons yet.</p>
                @endif

                {{-- Add Lesson Form --}}
                <div class="border-t pt-4">
                    <h4 class="font-bold text-sm text-gray-900 mb-3">Add New Lesson</h4>
                    <form method="POST" action="{{ route('admin.courses.lessons.store', $course) }}">
                        @csrf
                        <input type="text" name="title" required placeholder="Lesson title"
                               class="w-full rounded-lg border-gray-300 text-sm mb-2 focus:border-ddu-blue focus:ring-ddu-green">
                        <textarea name="content" rows="3" placeholder="Lesson content (supports markdown)"
                                  class="w-full rounded-lg border-gray-300 text-sm mb-2 focus:border-ddu-blue focus:ring-ddu-green"></textarea>
                        <div class="flex gap-3">
                            <input type="number" name="duration_minutes" placeholder="Minutes" min="0"
                                   class="w-24 rounded-lg border-gray-300 text-sm focus:border-ddu-blue focus:ring-ddu-green">
                            <button type="submit" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-4 py-2 rounded-lg text-sm font-bold flex-1">
                                + Add Lesson
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Practice Problems --}}
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-serif text-xl font-bold text-gray-900">💻 Practice Problems ({{ $course->practiceProblems->count() }})</h2>
                </div>

                @if($course->practiceProblems->count())
                    <div class="space-y-2 mb-4">
                        @foreach($course->practiceProblems as $problem)
                        <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50">
                            <div>
                                <h4 class="font-medium text-gray-900 text-sm">{{ $problem->title }}</h4>
                                <span class="text-xs text-gray-500">Difficulty: {{ $problem->difficulty }}/5 • {{ $problem->max_score }} pts</span>
                            </div>
                            <form method="POST" action="{{ route('admin.courses.practice.destroy', ['course' => $course, 'problem' => $problem]) }}" onsubmit="return confirm('Delete this problem?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs">Delete</button>
                            </form>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-400 text-sm mb-4">No practice problems yet.</p>
                @endif

                {{-- Add Practice Problem Form --}}
                <div class="border-t pt-4">
                    <h4 class="font-bold text-sm text-gray-900 mb-3">Add New Practice Problem</h4>
                    <form method="POST" action="{{ route('admin.courses.practice.store', $course) }}">
                        @csrf
                        <input type="text" name="title" required placeholder="Problem title"
                               class="w-full rounded-lg border-gray-300 text-sm mb-2 focus:border-ddu-blue focus:ring-ddu-green">
                        <textarea name="description" rows="3" required placeholder="Problem description"
                                  class="w-full rounded-lg border-gray-300 text-sm mb-2 focus:border-ddu-blue focus:ring-ddu-green"></textarea>
                        <textarea name="expected_output" rows="2" placeholder="Expected output (optional)"
                                  class="w-full rounded-lg border-gray-300 text-sm mb-2 focus:border-ddu-blue focus:ring-ddu-green"></textarea>
                        <textarea name="hints" rows="1" placeholder="Hints (optional)"
                                  class="w-full rounded-lg border-gray-300 text-sm mb-2 focus:border-ddu-blue focus:ring-ddu-green"></textarea>
                        <div class="flex gap-3">
                            <div>
                                <label class="text-xs text-gray-500">Difficulty (1-5)</label>
                                <input type="number" name="difficulty" value="1" min="1" max="5"
                                       class="w-20 rounded-lg border-gray-300 text-sm focus:border-ddu-blue focus:ring-ddu-green">
                            </div>
                            <div>
                                <label class="text-xs text-gray-500">Max Score</label>
                                <input type="number" name="max_score" value="100" min="1"
                                       class="w-20 rounded-lg border-gray-300 text-sm focus:border-ddu-blue focus:ring-ddu-green">
                            </div>
                            <div class="flex-1">
                                <label class="text-xs text-gray-500">Deadline</label>
                                <input type="date" name="deadline"
                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-ddu-blue focus:ring-ddu-green">
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-ddu-yellow text-green-900 hover:bg-yellow-400 mt-3 px-4 py-2 rounded-lg text-sm font-bold">
                            + Add Practice Problem
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
