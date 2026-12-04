<x-app-layout title="{{ $problem->title }}">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('student.practice.index') }}" class="text-ddu-blue hover:underline text-sm mb-4 inline-block">← Back to Practice</a>

        <div class="bg-white rounded-xl shadow-lg p-8 mb-6">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">{{ $problem->course->title }}</span>
                <div class="flex items-center space-x-2">
                    <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">⭐ Difficulty: {{ $problem->difficulty }}/5</span>
                    <span class="text-xs text-gray-500">{{ $problem->max_score }} pts</span>
                </div>
            </div>

            <h1 class="font-serif text-2xl font-bold text-ddu-dark mb-4">{{ $problem->title }}</h1>
            <div class="text-gray-700 whitespace-pre-line leading-relaxed">{{ $problem->description }}</div>

            @if($problem->expected_output)
                <div class="mt-4 bg-gray-50 rounded-lg p-4">
                    <h4 class="font-bold text-sm text-ddu-dark mb-2">Expected Output:</h4>
                    <pre class="text-sm text-gray-600">{{ $problem->expected_output }}</pre>
                </div>
            @endif

            @if($problem->hints)
                <div class="mt-4 bg-yellow-50 rounded-lg p-4 border border-yellow-200">
                    <h4 class="font-bold text-sm text-ddu-dark mb-2">💡 Hints:</h4>
                    <p class="text-sm text-gray-600">{{ $problem->hints }}</p>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow p-6 mb-6 border-t-4 border-ddu-yellow">
            <h3 class="font-bold text-ddu-dark mb-3">Submit Your Solution</h3>
            <form method="POST" action="{{ route('student.practice.submit', $problem) }}">
                @csrf
                <textarea name="answer" rows="8" required
                          class="w-full rounded-lg border-gray-300 font-mono text-sm focus:border-ddu-blue focus:ring-ddu-blue"
                          placeholder="Paste your code or answer here...">{{ old('answer') }}</textarea>
                <button type="submit" class="mt-3 bg-ddu-blue text-white hover:bg-ddu-blue-dark px-6 py-3 rounded-lg font-bold transition-all">
                    Submit Solution →
                </button>
            </form>
        </div>

        @if($submissions->count())
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="font-bold text-ddu-dark mb-4">📝 Your Submissions</h3>
                <div class="space-y-3">
                    @foreach($submissions as $submission)
                    <div class="border rounded-lg p-4 {{ $submission->status === 'reviewed' ? 'border-green-200 bg-green-50' : 'border-gray-200' }}">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs text-gray-500">{{ $submission->created_at->diffForHumans() }}</span>
                            <div class="flex items-center space-x-2">
                                @if($submission->status === 'reviewed')
                                    <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded">Reviewed</span>
                                    <span class="font-bold text-ddu-green">{{ $submission->score }}/{{ $problem->max_score }}</span>
                                @else
                                    <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded">Awaiting Review</span>
                                @endif
                            </div>
                        </div>
                        <pre class="text-sm text-gray-600 bg-gray-50 rounded p-3 max-h-32 overflow-auto">{{ Str::limit($submission->answer, 200) }}</pre>
                        @if($submission->feedback)
                            <div class="mt-2 text-sm text-gray-700 bg-blue-50 rounded p-2">
                                <strong>Feedback:</strong> {{ $submission->feedback }}
                            </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
