<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('student.courses.index') }}" class="hover:text-ddu-blue">My Courses</a>
            <span>›</span>
            <a href="{{ route('student.courses.show', $course) }}" class="hover:text-ddu-blue">{{ $course->title }}</a>
            <span>›</span>
            <span class="text-ddu-dark font-medium">Attendance</span>
        </div>

        <h1 class="text-2xl font-bold text-ddu-dark mb-2">🏫 Attendance Record</h1>
        <p class="text-gray-500 mb-8">{{ $course->title }}</p>

        {{-- Attendance Stats --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-xl border border-gray-200 p-4 text-center">
                <p class="text-3xl font-bold text-ddu-dark">{{ $totalSessions }}</p>
                <p class="text-sm text-gray-500">Total Sessions</p>
            </div>
            <div class="bg-ddu-green-50 rounded-xl border border-ddu-green/20 p-4 text-center">
                <p class="text-3xl font-bold text-ddu-green">{{ $presentCount }}</p>
                <p class="text-sm text-ddu-green">Present</p>
            </div>
            <div class="bg-ddu-yellow-50 rounded-xl border border-ddu-yellow/30 p-4 text-center">
                <p class="text-3xl font-bold text-ddu-bronze">{{ $lateCount }}</p>
                <p class="text-sm text-ddu-bronze">Late</p>
            </div>
            <div class="bg-red-50 rounded-xl border border-red-200 p-4 text-center">
                <p class="text-3xl font-bold text-red-500">{{ $absentCount }}</p>
                <p class="text-sm text-red-500">Absent</p>
            </div>
        </div>

        {{-- Attendance Rate Bar --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 mb-8">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold text-ddu-dark">Overall Attendance Rate</h3>
                <span class="text-2xl font-bold {{ $attendanceRate >= 80 ? 'text-ddu-green' : ($attendanceRate >= 50 ? 'text-ddu-bronze' : 'text-red-500') }}">
                    {{ $attendanceRate }}%
                </span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-4">
                <div class="h-4 rounded-full transition-all {{ $attendanceRate >= 80 ? 'bg-ddu-green' : ($attendanceRate >= 50 ? 'bg-ddu-bronze' : 'bg-red-500') }}"
                     style="width: {{ $attendanceRate }}%"></div>
            </div>
            @if($attendanceRate < 80)
                <p class="text-sm text-gray-500 mt-2">⚠️ You need at least 80% attendance to receive a certificate.</p>
            @endif
        </div>

        {{-- Session History --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-ddu-dark mb-4">📅 Session History</h3>

            @if($records->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-3 px-3 text-gray-500 font-medium">Date</th>
                                <th class="text-left py-3 px-3 text-gray-500 font-medium">Lesson</th>
                                <th class="text-left py-3 px-3 text-gray-500 font-medium">Status</th>
                                <th class="text-left py-3 px-3 text-gray-500 font-medium">Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($records as $record)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-3 px-3 font-medium text-ddu-dark">
                                        {{ $record->session_date->format('M j, Y') }}
                                    </td>
                                    <td class="py-3 px-3 text-gray-600">
                                        {{ $record->lesson?->title ?? '—' }}
                                    </td>
                                    <td class="py-3 px-3">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                                            @if($record->status === 'present') bg-ddu-green-50 text-ddu-green
                                            @elseif($record->status === 'late') bg-ddu-yellow-50 text-ddu-bronze
                                            @else bg-red-50 text-red-500
                                            @endif">
                                            @if($record->status === 'present') ✅ Present
                                            @elseif($record->status === 'late') ⏰ Late
                                            @else ❌ Absent
                                            @endif
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-gray-500 text-xs">
                                        {{ $record->lecturer_notes ?? '—' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-8">
                    <span class="text-4xl block mb-3">📋</span>
                    <p class="text-gray-500">No attendance records yet.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
