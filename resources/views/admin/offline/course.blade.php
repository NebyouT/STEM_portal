<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('admin.offline.index') }}" class="hover:text-ddu-blue">In-Person Courses</a>
            <span>›</span>
            <span class="text-ddu-dark font-medium">{{ $course->title }}</span>
        </div>

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-ddu-dark">🏫 {{ $course->title }}</h1>
                <p class="text-gray-500 mt-1">
                    {{ $course->location ?? 'No location set' }} •
                    {{ $course->schedule ?? 'Schedule TBD' }} •
                    {{ $students->count() }} students enrolled
                </p>
            </div>
            <span class="px-3 py-1 rounded-full text-sm font-bold bg-ddu-sand-50 text-ddu-bronze border border-ddu-bronze/20">
                {{ ucfirst($course->type) }}
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Left: Batch Attendance Form & Students --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Batch Attendance Form --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-serif text-lg font-bold text-ddu-dark mb-4">📝 Record Today's Attendance</h2>
                    <form method="POST" action="{{ route('admin.offline.batch', $course) }}">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-ddu-dark mb-1">Session Date *</label>
                                <input type="date" name="session_date" value="{{ date('Y-m-d') }}" required
                                       class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-ddu-dark mb-1">Lesson Covered</label>
                                <select name="lesson_id" class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
                                    <option value="">— None / General Session —</option>
                                    @foreach($lessons as $lesson)
                                        <option value="{{ $lesson->id }}">{{ $lesson->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Student attendance grid --}}
                        <div class="border border-gray-200 rounded-lg overflow-hidden mb-4">
                            <div class="bg-gray-50 px-4 py-2 grid grid-cols-12 gap-2 text-xs font-bold text-gray-600">
                                <div class="col-span-4">Student</div>
                                <div class="col-span-2 text-center">Present</div>
                                <div class="col-span-2 text-center">Late</div>
                                <div class="col-span-2 text-center">Absent</div>
                                <div class="col-span-2">Notes</div>
                            </div>
                            @foreach($students as $student)
                                <div class="px-4 py-3 grid grid-cols-12 gap-2 items-center border-t border-gray-100 hover:bg-gray-50">
                                    <div class="col-span-4">
                                        <p class="text-sm font-medium text-ddu-dark truncate">{{ $student->name }}</p>
                                        @php $stats = $studentStats[$student->id] ?? ['total' => 0, 'rate' => 0]; @endphp
                                        <p class="text-xs text-gray-400">{{ $stats['rate'] }}% attendance</p>
                                    </div>
                                    <div class="col-span-2 text-center">
                                        <input type="radio" name="attendance[{{ $student->id }}][status]" value="present" required
                                               class="w-4 h-4 text-ddu-green focus:ring-ddu-green"
                                               {{ $loop->first ? 'checked' : '' }}>
                                        <input type="hidden" name="attendance[{{ $student->id }}][user_id]" value="{{ $student->id }}">
                                    </div>
                                    <div class="col-span-2 text-center">
                                        <input type="radio" name="attendance[{{ $student->id }}][status]" value="late"
                                               class="w-4 h-4 text-ddu-bronze focus:ring-ddu-bronze">
                                    </div>
                                    <div class="col-span-2 text-center">
                                        <input type="radio" name="attendance[{{ $student->id }}][status]" value="absent"
                                               class="w-4 h-4 text-red-500 focus:ring-red-500">
                                    </div>
                                    <div class="col-span-2">
                                        <input type="text" name="attendance[{{ $student->id }}][notes]" placeholder="Optional"
                                               class="w-full text-xs rounded border-gray-200 focus:border-ddu-blue focus:ring-ddu-blue">
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <button type="submit" class="bg-ddu-green text-white hover:bg-ddu-green/90 px-6 py-3 rounded-lg font-bold transition-all">
                            ✅ Save All Attendance
                        </button>
                    </form>
                </div>

                {{-- Recent Session Records --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-serif text-lg font-bold text-ddu-dark mb-4">📋 Recent Records</h2>
                    @if($recentRecords->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-200">
                                        <th class="text-left py-2 text-gray-500 font-medium">Date</th>
                                        <th class="text-left py-2 text-gray-500 font-medium">Student</th>
                                        <th class="text-left py-2 text-gray-500 font-medium">Status</th>
                                        <th class="text-left py-2 text-gray-500 font-medium">Lesson</th>
                                        <th class="text-left py-2 text-gray-500 font-medium">Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentRecords as $record)
                                        <tr class="border-b border-gray-100">
                                            <td class="py-2 text-ddu-dark">{{ $record->session_date->format('M j') }}</td>
                                            <td class="py-2 text-gray-600">{{ $record->user->name }}</td>
                                            <td class="py-2">
                                                <span class="px-2 py-1 rounded-full text-xs font-bold
                                                    @if($record->status === 'present') bg-ddu-green-50 text-ddu-green
                                                    @elseif($record->status === 'late') bg-ddu-yellow-50 text-ddu-bronze
                                                    @else bg-red-50 text-red-500
                                                    @endif">
                                                    {{ ucfirst($record->status) }}
                                                </span>
                                            </td>
                                            <td class="py-2 text-gray-500 text-xs">{{ $record->lesson?->title ?? '—' }}</td>
                                            <td class="py-2 text-gray-400 text-xs">{{ Str::limit($record->lecturer_notes ?? '', 30) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-400 text-center py-4">No records yet.</p>
                    @endif
                </div>
            </div>

            {{-- Right: Session Summary & Student Stats --}}
            <div class="space-y-6">

                {{-- Session Dates Summary --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="font-serif text-lg font-bold text-ddu-dark mb-4">📅 Session Summaries</h3>
                    @if($sessionDates->count() > 0)
                        <div class="space-y-3">
                            @foreach($sessionDates as $session)
                                <div class="p-3 rounded-lg bg-gray-50 border border-gray-100">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="font-medium text-ddu-dark text-sm">{{ $session->session_date->format('M j, Y') }}</span>
                                        <span class="text-xs text-gray-400">{{ $session->total }} students</span>
                                    </div>
                                    <div class="flex gap-2 text-xs">
                                        <span class="text-ddu-green">✅ {{ $session->present_count }} present</span>
                                        <span class="text-ddu-bronze">⏰ {{ $session->late_count }} late</span>
                                        <span class="text-red-500">❌ {{ $session->absent_count }} absent</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-400 text-sm text-center py-4">No sessions recorded yet.</p>
                    @endif
                </div>

                {{-- Student Attendance Overview --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="font-serif text-lg font-bold text-ddu-dark mb-4">👥 Student Attendance</h3>
                    <div class="space-y-3">
                        @foreach($students as $student)
                            @php $stats = $studentStats[$student->id] ?? ['total' => 0, 'present' => 0, 'rate' => 0]; @endphp
                            <div class="flex items-center justify-between">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-ddu-dark truncate">{{ $student->name }}</p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <div class="flex-1 bg-gray-200 rounded-full h-1.5">
                                            <div class="h-1.5 rounded-full {{ $stats['rate'] >= 80 ? 'bg-ddu-green' : ($stats['rate'] >= 50 ? 'bg-ddu-bronze' : 'bg-red-500') }}"
                                                 style="width: {{ $stats['rate'] }}%"></div>
                                        </div>
                                        <span class="text-xs font-bold {{ $stats['rate'] >= 80 ? 'text-ddu-green' : ($stats['rate'] >= 50 ? 'text-ddu-bronze' : 'text-red-500') }}">
                                            {{ $stats['rate'] }}%
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Course Journey --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="font-serif text-lg font-bold text-ddu-dark mb-4">📚 Course Journey</h3>
                    <div class="space-y-2">
                        @foreach($lessons as $lesson)
                            <div class="flex items-center gap-3 p-2 rounded-lg {{ $lesson->lecturer_marked_complete ? 'bg-ddu-green-50' : 'bg-gray-50' }}">
                                <span class="text-lg">
                                    @if($lesson->lecturer_marked_complete) ✅
                                    @else ⭕
                                    @endif
                                </span>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-ddu-dark truncate">{{ $lesson->title }}</p>
                                    @if($lesson->lecturer_completed_at)
                                        <p class="text-xs text-gray-400">Completed {{ $lesson->lecturer_completed_at->diffForHumans() }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
