<x-app-layout title="Student - {{ $student->name }}">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('admin.students.index') }}" class="text-ddu-blue hover:underline text-sm mb-4 inline-block">← Back to Students</a>

        <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
            <div class="flex items-center mb-6">
                <div class="w-16 h-16 bg-ddu-blue rounded-full flex items-center justify-center text-white font-bold text-2xl mr-4">
                    {{ substr($student->name, 0, 1) }}
                </div>
                <div>
                    <h1 class="font-serif text-2xl font-bold text-gray-900">{{ $student->name }}</h1>
                    <p class="text-gray-600">{{ $student->email }}</p>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-4 mb-6">
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-xs text-gray-500">School</div>
                    <div class="font-medium text-gray-900">{{ $student->school_name ?: 'Not specified' }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-xs text-gray-500">Grade</div>
                    <div class="font-medium text-gray-900">{{ $student->grade ?: 'Not specified' }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-xs text-gray-500">Phone</div>
                    <div class="font-medium text-gray-900">{{ $student->phone ?: 'Not specified' }}</div>
                </div>
            </div>
        </div>

        {{-- Enrollments --}}
        <div class="bg-white rounded-xl shadow p-6 mb-8">
            <h2 class="font-serif text-xl font-bold text-gray-900 mb-4">📚 Course Enrollments</h2>
            @if($student->enrollments->count())
                <div class="space-y-3">
                    @foreach($student->enrollments as $enrollment)
                    <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50">
                        <div>
                            <h4 class="font-medium text-gray-900">{{ $enrollment->course->title ?? 'Unknown' }}</h4>
                            <span class="text-xs text-gray-500">{{ $enrollment->cohort->name ?? 'N/A' }} • {{ ucfirst($enrollment->status) }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="text-right">
                                <div class="font-bold text-ddu-blue">{{ $enrollment->progress }}%</div>
                                <div class="w-24 bg-gray-200 rounded-full h-1.5 mt-1">
                                    <div class="bg-ddu-blue h-1.5 rounded-full" style="width: {{ $enrollment->progress }}%"></div>
                                </div>
                            </div>
                            @if($enrollment->progress >= 50)
                                <form method="POST" action="{{ route('admin.certificates.generate', ['student' => $student, 'course' => $enrollment->course]) }}">
                                    @csrf
                                    <button type="submit" class="bg-ddu-green text-white text-xs px-3 py-1 rounded-lg hover:bg-ddu-green-dark transition-all font-bold">
                                        🎓 Generate Certificate
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-400 text-sm">No enrollments.</p>
            @endif
        </div>

        {{-- Submissions --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="font-serif text-xl font-bold text-gray-900 mb-4">💻 Practice Submissions</h2>
            @if($student->submissions->count())
                <div class="space-y-2">
                    @foreach($student->submissions as $submission)
                    <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50">
                        <div>
                            <h4 class="font-medium text-gray-900 text-sm">{{ $submission->practiceProblem->title ?? 'Deleted' }}</h4>
                            <span class="text-xs text-gray-500">{{ $submission->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-right">
                            @if($submission->score !== null)
                                <span class="font-bold text-ddu-blue">{{ $submission->score }}/{{ $submission->practiceProblem->max_score }}</span>
                            @else
                                <span class="text-xs text-yellow-600">Pending review</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-400 text-sm">No submissions yet.</p>
            @endif
        </div>
    </div>
</x-app-layout>
