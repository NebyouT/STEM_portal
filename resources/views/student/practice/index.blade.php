<x-app-layout title="Practice Problems">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="font-serif text-3xl font-bold text-ddu-dark mb-2">Practice Problems</h1>
        <p class="text-gray-600 mb-8">Sharpen your skills with hands-on exercises.</p>

        @if($problems->count())
            <div class="grid md:grid-cols-2 gap-6">
                @foreach($problems as $problem)
                    @php
                        $submitted = $problem->submissions->count() > 0;
                        $lastSubmission = $problem->submissions->first();
                    @endphp
                    <a href="{{ route('student.practice.show', $problem) }}"
                       class="block bg-white rounded-xl shadow p-6 hover:shadow-md transition-all {{ $submitted ? 'border-l-4 border-ddu-green' : 'border-l-4 border-ddu-bronze' }}">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <span class="text-xs text-gray-500">{{ $problem->course->title }}</span>
                                <h3 class="font-serif text-lg font-bold text-ddu-dark mt-1">{{ $problem->title }}</h3>
                                <p class="text-gray-600 text-sm mt-2">{{ Str::limit($problem->description, 100) }}</p>
                            </div>
                        </div>
                        <div class="flex items-center mt-4 space-x-3">
                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded">
                                ⭐ {{ $problem->difficulty }}/5
                            </span>
                            <span class="text-xs text-gray-500">{{ $problem->max_score }} pts</span>
                            @if($submitted)
                                <span class="text-xs text-ddu-green font-medium">✓ Submitted ({{ $problem->submissions->count() }}x)</span>
                                @if($lastSubmission?->score !== null)
                                    <span class="text-xs font-bold text-ddu-bronze">Score: {{ $lastSubmission->score }}/{{ $problem->max_score }}</span>
                                @endif
                            @else
                                <span class="text-xs text-ddu-bronze font-medium">Not submitted</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-xl shadow p-12 text-center">
                <div class="text-5xl mb-4">💻</div>
                <h3 class="font-serif text-xl font-bold text-ddu-dark mb-2">No Practice Problems Yet</h3>
                <p class="text-gray-500">Check back later for new exercises!</p>
            </div>
        @endif
    </div>
</x-app-layout>
