<x-app-layout title="Admin Dashboard">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="font-serif text-3xl font-bold text-ddu-dark">Admin Dashboard</h1>
            <p class="text-gray-600 mt-1">Welcome back, {{ auth()->user()->name }}! Manage the bootcamp platform.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
            <div class="bg-white rounded-xl shadow p-4 border-l-4 border-ddu-blue">
                <div class="text-2xl font-bold text-ddu-blue">{{ $stats['totalStudents'] }}</div>
                <div class="text-xs text-gray-500">Students</div>
            </div>
            <div class="bg-white rounded-xl shadow p-4 border-l-4 border-ddu-yellow">
                <div class="text-2xl font-bold text-ddu-bronze">{{ $stats['totalApplications'] }}</div>
                <div class="text-xs text-gray-500">Applications</div>
            </div>
            <div class="bg-white rounded-xl shadow p-4 border-l-4 border-ddu-blue">
                <div class="text-2xl font-bold text-ddu-blue">{{ $stats['pendingApplications'] }}</div>
                <div class="text-xs text-gray-500">Pending</div>
            </div>
            <div class="bg-white rounded-xl shadow p-4 border-l-4 border-ddu-sand">
                <div class="text-2xl font-bold text-ddu-dark">{{ $stats['totalCourses'] }}</div>
                <div class="text-xs text-gray-500">Courses</div>
            </div>
            <div class="bg-white rounded-xl shadow p-4 border-l-4 border-ddu-bronze">
                <div class="text-2xl font-bold text-ddu-bronze">{{ $stats['activeCohorts'] }}</div>
                <div class="text-xs text-gray-500">Active Cohorts</div>
            </div>
            <div class="bg-white rounded-xl shadow p-4 border-l-4 border-ddu-blue">
                <div class="text-2xl font-bold text-ddu-blue">{{ $stats['totalEnrollments'] }}</div>
                <div class="text-xs text-gray-500">Enrollments</div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
            <a href="{{ route('admin.cohorts.create') }}" class="bg-ddu-blue text-white rounded-xl p-4 hover:bg-ddu-blue-dark transition-colors text-center">
                <div class="text-2xl mb-1">➕</div>
                <div class="text-sm font-bold">New Cohort</div>
            </a>
            <a href="{{ route('admin.applications.index') }}" class="bg-ddu-yellow text-ddu-blue rounded-xl p-4 hover:bg-yellow-400 transition-colors text-center">
                <div class="text-2xl mb-1">📋</div>
                <div class="text-sm font-bold">Review Applications</div>
            </a>
            <a href="{{ route('admin.courses.index') }}" class="bg-white border-2 border-ddu-blue text-ddu-blue rounded-xl p-4 hover:bg-blue-50 transition-colors text-center">
                <div class="text-2xl mb-1">📚</div>
                <div class="text-sm font-bold">Manage Courses</div>
            </a>
            <a href="{{ route('admin.certificates.templates.gallery') }}" class="bg-white border-2 border-ddu-green text-ddu-green rounded-xl p-4 hover:bg-green-50 transition-colors text-center">
                <div class="text-2xl mb-1">🏆</div>
                <div class="text-sm font-bold">Certificates</div>
            </a>
            <a href="{{ route('admin.certificates.bulk.form') }}" class="bg-ddu-green text-white rounded-xl p-4 hover:bg-ddu-green/90 transition-colors text-center">
                <div class="text-2xl mb-1">📦</div>
                <div class="text-sm font-bold">Bulk Generate</div>
            </a>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-serif text-xl font-bold text-ddu-dark">Recent Applications</h2>
                <a href="{{ route('admin.applications.index') }}" class="text-ddu-blue text-sm hover:underline">View All →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Name</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">School</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Grade</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Cohort</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Status</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($recentApplications as $app)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-ddu-dark">{{ $app->applicant_name }}</td>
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
                            <td class="px-6 py-4 text-gray-500">{{ $app->created_at->diffForHumans() }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-400">No applications yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
