<x-app-layout title="Review Submissions">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="font-serif text-3xl font-bold text-gray-900 mb-2">Submissions</h1>
        <p class="text-gray-600 mb-6">Review student practice problem submissions.</p>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Student</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Problem</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Course</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Status</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Score</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Submitted</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($submissions as $submission)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $submission->user->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $submission->practiceProblem->title }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $submission->practiceProblem->course->title }}</td>
                            <td class="px-6 py-4">
                                @if($submission->status === 'reviewed')
                                    <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">Reviewed</span>
                                @else
                                    <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">Pending</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-bold {{ $submission->score !== null ? 'text-ddu-blue' : 'text-gray-400' }}">
                                {{ $submission->score !== null ? $submission->score . '/' . $submission->practiceProblem->max_score : '-' }}
                            </td>
                            <td class="px-6 py-4 text-gray-500">{{ $submission->created_at->diffForHumans() }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.submissions.show', $submission) }}" class="text-ddu-blue hover:underline text-sm font-medium">Review</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-400">No submissions yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4">{{ $submissions->links() }}</div>
        </div>
    </div>
</x-app-layout>
