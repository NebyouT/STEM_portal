<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\OfflineProgressRecord;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;

class OfflineController extends Controller
{
    public function index()
    {
        $courses = Course::where('type', '!=', 'online')
            ->withCount(['lessons', 'enrollments'])
            ->get();

        return view('admin.offline.index', compact('courses'));
    }

    public function course(Course $course)
    {
        $students = User::whereHas('enrollments', function ($q) use ($course) {
            $q->where('course_id', $course->id);
        })->with(['offlineProgressRecords' => function ($q) use ($course) {
            $q->where('course_id', $course->id)->latest();
        }])->get();

        $lessons = $course->lessons()->orderBy('sort_order')->get();

        $recentRecords = OfflineProgressRecord::where('course_id', $course->id)
            ->with(['user', 'lesson'])
            ->latest()
            ->limit(30)
            ->get();

        // Session dates summary
        $sessionDates = OfflineProgressRecord::where('course_id', $course->id)
            ->selectRaw("session_date, COUNT(*) as total, SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_count, SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_count, SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_count")
            ->groupBy('session_date')
            ->orderByDesc('session_date')
            ->get();

        // Per-student attendance stats
        $studentStats = [];
        foreach ($students as $student) {
            $totalSessions = OfflineProgressRecord::where('course_id', $course->id)
                ->where('user_id', $student->id)
                ->count();
            $presentCount = OfflineProgressRecord::where('course_id', $course->id)
                ->where('user_id', $student->id)
                ->where('status', 'present')
                ->count();
            $studentStats[$student->id] = [
                'total' => $totalSessions,
                'present' => $presentCount,
                'rate' => $totalSessions > 0 ? round(($presentCount / $totalSessions) * 100) : 0,
            ];
        }

        return view('admin.offline.course', compact('course', 'students', 'lessons', 'recentRecords', 'sessionDates', 'studentStats'));
    }

    /**
     * Record attendance for a single student
     */
    public function recordProgress(Request $request, Course $course)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'lesson_id' => 'nullable|exists:lessons,id',
            'status' => 'required|in:present,absent,late',
            'lecturer_notes' => 'nullable|string',
            'session_date' => 'required|date',
        ]);

        // Check for duplicate record same day same student
        $exists = OfflineProgressRecord::where('course_id', $course->id)
            ->where('user_id', $validated['user_id'])
            ->where('session_date', $validated['session_date'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'A record already exists for this student on this date.');
        }

        OfflineProgressRecord::create(array_merge($validated, ['course_id' => $course->id]));

        // Mark lesson as lecturer-complete if lesson_id provided
        if (!empty($validated['lesson_id']) && $validated['status'] === 'present') {
            Lesson::where('id', $validated['lesson_id'])
                ->update([
                    'lecturer_marked_complete' => true,
                    'lecturer_completed_at' => now(),
                ]);
        }

        return back()->with('success', 'Attendance recorded successfully!');
    }

    /**
     * Batch record attendance for all students in one session
     */
    public function batchRecord(Request $request, Course $course)
    {
        $validated = $request->validate([
            'session_date' => 'required|date',
            'lesson_id' => 'nullable|exists:lessons,id',
            'attendance' => 'required|array',
            'attendance.*.user_id' => 'required|exists:users,id',
            'attendance.*.status' => 'required|in:present,absent,late',
            'attendance.*.notes' => 'nullable|string',
        ]);

        $date = $validated['session_date'];
        $count = 0;

        foreach ($validated['attendance'] as $record) {
            // Skip duplicates
            $exists = OfflineProgressRecord::where('course_id', $course->id)
                ->where('user_id', $record['user_id'])
                ->where('session_date', $date)
                ->exists();

            if (!$exists) {
                OfflineProgressRecord::create([
                    'course_id' => $course->id,
                    'user_id' => $record['user_id'],
                    'lesson_id' => $validated['lesson_id'] ?? null,
                    'status' => $record['status'],
                    'lecturer_notes' => $record['notes'] ?? null,
                    'session_date' => $date,
                ]);
                $count++;

                // Notify absent students
                if ($record['status'] === 'absent') {
                    Notification::createFor(
                        $record['user_id'],
                        'attendance_absent',
                        'Attendance Alert',
                        "You were marked absent for {$course->title} on " . date('M j, Y', strtotime($date)) . ".",
                        route('student.dashboard')
                    );
                }
            }
        }

        // Mark lesson complete if provided
        if (!empty($validated['lesson_id'])) {
            Lesson::where('id', $validated['lesson_id'])
                ->update([
                    'lecturer_marked_complete' => true,
                    'lecturer_completed_at' => now(),
                ]);
        }

        return back()->with('success', "Recorded attendance for {$count} students!");
    }

    public function markLessonComplete(Course $course, Lesson $lesson)
    {
        $lesson->update([
            'lecturer_marked_complete' => true,
            'lecturer_completed_at' => now(),
        ]);

        return back()->with('success', 'Lesson marked as complete by lecturer.');
    }

    /**
     * API-style endpoint: student views their own attendance for a course
     */
    public function studentAttendance(Course $course)
    {
        $user = auth()->user();
        $records = OfflineProgressRecord::where('course_id', $course->id)
            ->where('user_id', $user->id)
            ->with('lesson')
            ->orderByDesc('session_date')
            ->get();

        $totalSessions = $records->count();
        $presentCount = $records->where('status', 'present')->count();
        $lateCount = $records->where('status', 'late')->count();
        $absentCount = $records->where('status', 'absent')->count();
        $attendanceRate = $totalSessions > 0 ? round(($presentCount / $totalSessions) * 100) : 0;

        return view('student.courses.attendance', compact(
            'course', 'records', 'totalSessions', 'presentCount',
            'lateCount', 'absentCount', 'attendanceRate'
        ));
    }
}
