<x-app-layout title="Students">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="font-serif text-3xl font-bold text-gray-900 mb-2">Students</h1>
        <p class="text-gray-600 mb-6">View and manage all enrolled students.</p>

        {{-- Search --}}
        <div class="bg-white rounded-xl shadow p-4 mb-6">
            <form method="GET" class="flex gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, or school..."
                       class="flex-1 rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-green">
                <button type="submit" class="bg-ddu-blue text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-ddu-blue-dark">Search</button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Name</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Email</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">School</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Grade</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Enrollments</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($students as $student)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-ddu-blue rounded-full flex items-center justify-center text-white text-sm font-bold mr-3">
                                        {{ substr($student->name, 0, 1) }}
                                    </div>
                                    <span class="font-medium text-gray-900">{{ $student->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $student->email }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $student->school_name ?: '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $student->grade ?: '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $student->enrollments_count }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.students.show', $student) }}" class="text-ddu-blue hover:underline text-sm font-medium">View</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-400">No students found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4">{{ $students->withQueryString()->links() }}</div>
        </div>
    </div>
</x-app-layout>
