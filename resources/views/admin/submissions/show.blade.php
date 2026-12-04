<x-app-layout title="Review Submission">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('admin.submissions.index') }}" class="text-ddu-blue hover:underline text-sm mb-4 inline-block">← Back to Submissions</a>

        <div class="bg-white rounded-xl shadow-lg p-8 mb-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="font-serif text-2xl font-bold text-gray-900">{{ $submission->practiceProblem->title }}</h1>
                    <p class="text-gray-600 text-sm mt-1">{{ $submission->practiceProblem->course->title }}</p>
                </div>
                @if($submission->status === 'reviewed')
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">Reviewed</span>
                @else
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-sm font-medium">Pending Review</span>
                @endif
            </div>

            <div class="bg-gray-50 rounded-lg p-4 mb-4">
                <div class="flex items-center mb-2">
                    <div class="w-8 h-8 bg-ddu-blue rounded-full flex items-center justify-center text-white text-sm font-bold mr-3">
                        {{ substr($submission->user->name, 0, 1) }}
                    </div>
                    <div>
                        <span class="font-medium text-gray-900">{{ $submission->user->name }}</span>
                        <span class="text-xs text-gray-500 ml-2">{{ $submission->user->email }}</span>
                    </div>
                </div>
            </div>

            <h3 class="font-bold text-gray-900 mb-2">Student's Answer:</h3>
            <pre class="bg-gray-900 text-green-400 rounded-lg p-4 text-sm overflow-x-auto whitespace-pre-wrap">{{ $submission->answer }}</pre>

            @if($submission->status === 'reviewed' && $submission->feedback)
                <div class="mt-4 bg-blue-50 rounded-lg p-4 border border-blue-200">
                    <h4 class="font-bold text-sm text-gray-900">Feedback (Score: {{ $submission->score }}/{{ $submission->practiceProblem->max_score }})</h4>
                    <p class="text-gray-700 text-sm mt-1">{{ $submission->feedback }}</p>
                </div>
            @endif
        </div>

        @if($submission->status !== 'reviewed')
        <div class="bg-white rounded-xl shadow p-6 border-t-4 border-ddu-yellow">
            <h3 class="font-serif font-bold text-gray-900 mb-4">Review Submission</h3>
            <form method="POST" action="{{ route('admin.submissions.review', $submission) }}">
                @csrf
                @method('PATCH')
                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Score (0-{{ $submission->practiceProblem->max_score }})</label>
                        <input type="number" name="score" required min="0" max="{{ $submission->practiceProblem->max_score }}"
                               class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-green">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Feedback</label>
                    <textarea name="feedback" rows="3" placeholder="Provide constructive feedback..."
                              class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-green"></textarea>
                </div>
                <button type="submit" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-6 py-3 rounded-lg font-bold transition-all">
                    Submit Review
                </button>
            </form>
        </div>
        @endif
    </div>
</x-app-layout>
