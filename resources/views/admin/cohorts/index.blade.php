<x-app-layout title="Manage Cohorts">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="font-serif text-3xl font-bold text-gray-900">Cohorts</h1>
                <p class="text-gray-600 mt-1">Manage all bootcamp cohorts — past, current, and upcoming.</p>
            </div>
            <a href="{{ route('admin.cohorts.create') }}" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-6 py-3 rounded-lg font-bold transition-all">
                + New Cohort
            </a>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($cohorts as $cohort)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all
                {{ $cohort->status === 'active' ? 'border-t-4 border-ddu-blue' : '' }}
                {{ $cohort->status === 'completed' ? 'border-t-4 border-ddu-yellow' : '' }}
                {{ $cohort->status === 'archived' ? 'border-t-4 border-gray-400' : '' }}
                {{ $cohort->status === 'upcoming' ? 'border-t-4 border-blue-500' : '' }}">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-3">
                        <h3 class="font-serif text-xl font-bold text-gray-900">{{ $cohort->name }}</h3>
                        @if($cohort->status === 'active')
                            <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full font-medium">🟢 Active</span>
                        @elseif($cohort->status === 'completed')
                            <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full font-medium">✅ Completed</span>
                        @elseif($cohort->status === 'archived')
                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded-full font-medium">📦 Archived</span>
                        @else
                            <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded-full font-medium">🔵 Upcoming</span>
                        @endif
                    </div>

                    <div class="space-y-2 text-sm text-gray-600 mb-4">
                        <div class="flex justify-between">
                            <span>Year:</span>
                            <span class="font-medium">{{ $cohort->year }}</span>
                        </div>
                        @if($cohort->start_date)
                            <div class="flex justify-between">
                                <span>Duration:</span>
                                <span class="font-medium">{{ $cohort->start_date->format('M j') }} – {{ $cohort->end_date?->format('M j, Y') ?? 'TBD' }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span>Applications:</span>
                            <span class="font-medium">{{ $cohort->applications_count }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Students Enrolled:</span>
                            <span class="font-medium">{{ $cohort->enrollments_count }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Max Students:</span>
                            <span class="font-medium">{{ $cohort->max_students }}</span>
                        </div>
                    </div>

                    @if($cohort->description)
                        <p class="text-sm text-gray-500 mb-4">{{ Str::limit($cohort->description, 100) }}</p>
                    @endif

                    <div class="flex gap-2">
                        <a href="{{ route('admin.cohorts.show', $cohort) }}" class="flex-1 text-center bg-ddu-blue text-white hover:bg-ddu-blue-dark py-2 rounded-lg text-sm font-bold transition-all">
                            View Details
                        </a>
                        <a href="{{ route('admin.cohorts.edit', $cohort) }}" class="flex-1 text-center bg-gray-100 text-gray-700 hover:bg-gray-200 py-2 rounded-lg text-sm font-medium transition-all">
                            Edit
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full bg-white rounded-xl shadow p-12 text-center">
                <div class="text-5xl mb-4">📅</div>
                <h3 class="font-serif text-xl font-bold text-gray-900 mb-2">No Cohorts Yet</h3>
                <p class="text-gray-500 mb-4">Create your first bootcamp cohort to get started.</p>
                <a href="{{ route('admin.cohorts.create') }}" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-6 py-3 rounded-lg font-bold">
                    + Create First Cohort
                </a>
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
