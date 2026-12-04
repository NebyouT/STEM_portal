<x-app-layout title="{{ $lesson->title }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="text-sm text-gray-500 mb-4">
            <a href="{{ route('student.courses.index') }}" class="hover:text-ddu-blue">Courses</a>
            <span class="mx-1">›</span>
            <a href="{{ route('student.courses.show', $course) }}" class="hover:text-ddu-blue">{{ $course->title }}</a>
            <span class="mx-1">›</span>
            <span class="text-ddu-dark">{{ $lesson->title }}</span>
        </div>

        <div class="grid lg:grid-cols-4 gap-8">
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow p-4 sticky top-4">
                    <h3 class="font-bold text-ddu-dark mb-3 text-sm uppercase tracking-wide">Lessons</h3>
                    <div class="space-y-1">
                        @foreach($lessons as $l)
                            <a href="{{ route('student.courses.lesson', ['course' => $course, 'lessonId' => $l->id]) }}"
                               class="block px-3 py-2 rounded-lg text-sm transition-colors {{ $l->id === $lesson->id ? 'bg-ddu-blue text-white font-medium' : 'hover:bg-gray-50 text-gray-700' }}">
                                {{ $l->sort_order }}. {{ $l->title }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-3">
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <span class="text-xs text-ddu-blue font-medium">Lesson {{ $lesson->sort_order }}</span>
                            <h1 class="font-serif text-2xl font-bold text-ddu-dark mt-1">{{ $lesson->title }}</h1>
                        </div>
                        @if($lesson->duration_minutes)
                            <span class="text-sm text-gray-500">⏱ {{ $lesson->duration_minutes }} min</span>
                        @endif
                    </div>

                    @if($lesson->video_url)
                        <div class="mb-6 bg-ddu-dark rounded-lg overflow-hidden aspect-video flex items-center justify-center">
                            <div class="text-center text-white">
                                <svg class="w-16 h-16 mx-auto mb-2 text-ddu-yellow" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                <p class="text-sm">Video Lesson</p>
                            </div>
                        </div>
                    @endif

                    <div class="prose max-w-none">
                        @php
                            $content = $lesson->content ?? '';
                            $content = preg_replace('/^## (.+)$/m', '<h2 class="font-serif text-xl font-bold text-ddu-dark mt-6 mb-3">$1</h2>', $content);
                            $content = preg_replace('/^### (.+)$/m', '<h3 class="font-serif text-lg font-bold text-gray-800 mt-4 mb-2">$1</h3>', $content);
                            $content = preg_replace('/```(\w+)?\n([\s\S]*?)```/', '<pre class="bg-ddu-dark text-ddu-green rounded-lg p-4 overflow-x-auto text-sm"><code>$2</code></pre>', $content);
                            $content = preg_replace('/`([^`]+)`/', '<code class="bg-gray-100 text-ddu-blue px-1 rounded text-sm">$1</code>', $content);
                            $content = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $content);
                            $content = preg_replace('/^- (.+)$/m', '<li class="ml-4">$1</li>', $content);
                            $content = nl2br($content);
                        @endphp
                        <div class="text-gray-700 leading-relaxed">{!! $content !!}</div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-200 flex items-center justify-between">
                        <a href="{{ route('student.courses.show', $course) }}" class="text-gray-500 hover:text-ddu-blue transition-colors">← Back to Course</a>
                        @if(!$progress?->completed)
                            <form method="POST" action="{{ route('student.courses.lesson.complete', ['course' => $course, 'lessonId' => $lesson->id]) }}">
                                @csrf
                                <button type="submit" class="bg-ddu-green text-white hover:bg-ddu-green-dark px-6 py-3 rounded-lg font-bold transition-all">
                                    ✓ Mark as Complete
                                </button>
                            </form>
                        @else
                            <span class="text-ddu-green font-medium flex items-center">
                                <svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                Completed
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
