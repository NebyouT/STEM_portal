<x-app-layout title="{{ $cohort->name }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('admin.cohorts.index') }}" class="text-ddu-blue hover:underline text-sm mb-4 inline-block">← Back to Cohorts</a>

        {{-- Cohort Header --}}
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8 border-t-4
            {{ $cohort->status === 'active' ? 'border-ddu-blue' : 'border-ddu-yellow' }}">
            <div class="flex items-start justify-between">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <h1 class="font-serif text-3xl font-bold text-gray-900">{{ $cohort->name }}</h1>
                        @if($cohort->status === 'active')
                            <span class="px-3 py-1 text-sm bg-green-100 text-green-700 rounded-full font-medium">🟢 Active</span>
                        @elseif($cohort->status === 'completed')
                            <span class="px-3 py-1 text-sm bg-yellow-100 text-yellow-700 rounded-full font-medium">✅ Completed</span>
                        @elseif($cohort->status === 'archived')
                            <span class="px-3 py-1 text-sm bg-gray-100 text-gray-600 rounded-full font-medium">📦 Archived</span>
                        @else
                            <span class="px-3 py-1 text-sm bg-blue-100 text-blue-700 rounded-full font-medium">🔵 Upcoming</span>
                        @endif
                    </div>
                    <p class="text-gray-600">{{ $cohort->description }}</p>
                </div>
                <a href="{{ route('admin.cohorts.edit', $cohort) }}" class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg text-sm font-medium">
                    Edit Cohort
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-xs text-gray-500">Year</div>
                    <div class="font-bold text-gray-900">{{ $cohort->year }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-xs text-gray-500">Duration</div>
                    <div class="font-bold text-gray-900">{{ $cohort->start_date?->format('M j') ?? 'TBD' }} – {{ $cohort->end_date?->format('M j') ?? 'TBD' }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-xs text-gray-500">Applications</div>
                    <div class="font-bold text-ddu-blue">{{ $cohort->applications_count }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-xs text-gray-500">Enrolled Students</div>
                    <div class="font-bold text-ddu-yellow-dark">{{ $cohort->enrollments_count }}</div>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-8">
            {{-- Course Progress --}}
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="font-serif text-xl font-bold text-gray-900 mb-4">📊 Course Progress</h2>
                @if($courseProgress->count())
                    <div class="space-y-4">
                        @foreach($courseProgress as $cp)
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-medium text-gray-900 text-sm">{{ $cp['course']->title ?? 'Unknown' }}</span>
                                <span class="text-sm text-ddu-blue font-bold">{{ $cp['avg_progress'] }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-ddu-blue h-2 rounded-full" style="width: {{ $cp['avg_progress'] }}%"></div>
                            </div>
                            <span class="text-xs text-gray-500">{{ $cp['enrolled'] }} students enrolled</span>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-400 text-sm">No enrollment data for this cohort.</p>
                @endif
            </div>

            {{-- Students List --}}
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="font-serif text-xl font-bold text-gray-900 mb-4">👥 Students ({{ $students->count() }})</h2>
                @if($students->count())
                    <div class="space-y-2 max-h-96 overflow-y-auto">
                        @foreach($students as $student)
                        <div class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-ddu-blue rounded-full flex items-center justify-center text-white text-sm font-bold mr-3">
                                    {{ substr($student->name, 0, 1) }}
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900 text-sm">{{ $student->name }}</h4>
                                    <span class="text-xs text-gray-500">{{ $student->school_name ?? '' }} {{ $student->grade ? 'Grade ' . $student->grade : '' }}</span>
                                </div>
                            </div>
                            @php
                                $studentAvg = $enrollments->where('user_id', $student->id)->avg('progress');
                            @endphp
                            <span class="text-sm font-bold {{ $studentAvg >= 50 ? 'text-ddu-blue' : 'text-ddu-green' }}">
                                {{ round($studentAvg) }}%
                            </span>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-400 text-sm">No students enrolled in this cohort.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
