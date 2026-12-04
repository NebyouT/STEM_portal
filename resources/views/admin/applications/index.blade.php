<x-app-layout title="Manage Applications">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="font-serif text-3xl font-bold text-gray-900 mb-2">Applications</h1>
        <p class="text-gray-600 mb-6">Review and manage student applications.</p>

        {{-- Filters --}}
        <div class="bg-white rounded-xl shadow p-4 mb-6">
            <form method="GET" class="flex flex-wrap gap-3 items-end">
                <div>
                    <label class="text-xs text-gray-500 block mb-1">Status</label>
                    <select name="status" class="rounded-lg border-gray-300 text-sm">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Accepted</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs text-gray-500 block mb-1">Cohort</label>
                    <select name="cohort_id" class="rounded-lg border-gray-300 text-sm">
                        <option value="">All Cohorts</option>
                        @foreach($cohorts as $cohort)
                            <option value="{{ $cohort->id }}" {{ request('cohort_id') == $cohort->id ? 'selected' : '' }}>{{ $cohort->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs text-gray-500 block mb-1">School</label>
                    <input type="text" name="school" value="{{ request('school') }}" placeholder="Search school..."
                           class="rounded-lg border-gray-300 text-sm">
                </div>
                <button type="submit" class="bg-ddu-blue text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-ddu-blue-dark">Filter</button>
                <a href="{{ route('admin.applications.index') }}" class="text-gray-500 text-sm hover:underline">Clear</a>
            </form>
        </div>

        {{-- Applications Table --}}
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Applicant</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Email</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">School</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Grade</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Cohort</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Status</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($applications as $app)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $app->applicant_name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $app->email }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $app->school_name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $app->grade }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $app->cohort->name ?? '-' }}</td>
                            <td class="px-6 py-4">
                                @if($app->status === 'accepted')
                                    <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">Accepted</span>
                                @elseif($app->status === 'rejected')
                                    <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">Rejected</span>
                                @else
                                    <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">Pending</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.applications.show', $app) }}" class="text-ddu-blue hover:underline text-sm font-medium">View</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-400">No applications found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4">
                {{ $applications->withQueryString()->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
