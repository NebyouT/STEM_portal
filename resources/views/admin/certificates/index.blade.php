<x-app-layout title="Certificates">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="font-serif text-3xl font-bold text-ddu-dark mb-2">Certificates</h1>
        <p class="text-gray-600 mb-6">Manage student completion certificates.</p>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Student</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Course</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Certificate #</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Score</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Issued</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($certificates as $cert)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-ddu-dark">{{ $cert->user->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $cert->course->title }}</td>
                            <td class="px-6 py-4 font-mono text-xs text-ddu-blue">{{ $cert->certificate_number }}</td>
                            <td class="px-6 py-4 font-bold text-ddu-green">{{ $cert->final_score }}%</td>
                            <td class="px-6 py-4 text-gray-500">{{ $cert->issued_at?->format('M j, Y') }}</td>
                            <td class="px-6 py-4 space-x-2">
                                <a href="{{ route('admin.certificates.show', $cert) }}" class="text-ddu-blue hover:underline text-sm">View</a>
                                <a href="{{ route('admin.certificates.print', $cert) }}" target="_blank" class="text-ddu-green hover:underline text-sm">Print</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-400">No certificates generated yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4">{{ $certificates->links() }}</div>
        </div>
    </div>
</x-app-layout>
