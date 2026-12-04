<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Models\OfflineProgressRecord;
use App\Models\PracticeProblem;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $enrolledCourses = Course::whereHas('enrollments', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with(['lessons', 'practiceProblems'])->get();

        return view('student.courses.index', compact('enrolledCourses'));
    }

    public function show(Course $course)
    {
        $user = auth()->user();

        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            return redirect()->route('student.courses.index')
                ->with('error', 'You are not enrolled in this course.');
        }

        $lessons = $course->lessons()->orderBy('sort_order')->get();

        $completedLessonIds = LessonProgress::where('user_id', $user->id)
            ->where('completed', true)
            ->pluck('lesson_id')
            ->toArray();

        $practiceProblems = $course->practiceProblems()->get();

        return view('student.courses.show', compact(
            'course',
            'enrollment',
            'lessons',
            'completedLessonIds',
            'practiceProblems'
        ));
    }

    public function lesson(Course $course, int $lessonId)
    {
        $user = auth()->user();

        $lesson = $course->lessons()->findOrFail($lessonId);
        $lessons = $course->lessons()->orderBy('sort_order')->get();

        $progress = LessonProgress::where('user_id', $user->id)
            ->where('lesson_id', $lesson->id)
            ->first();

        return view('student.courses.lesson', compact('course', 'lesson', 'lessons', 'progress'));
    }

    public function completeLesson(Request $request, Course $course, int $lessonId)
    {
        $user = auth()->user();

        LessonProgress::updateOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lessonId],
            ['completed' => true, 'completed_at' => now()]
        );

        // Update enrollment progress
        $totalLessons = $course->lessons()->count();
        $completedLessons = LessonProgress::where('user_id', $user->id)
            ->whereIn('lesson_id', $course->lessons()->pluck('id'))
            ->where('completed', true)
            ->count();

        $progress = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;

        Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->update(['progress' => $progress]);

        return back()->with('success', 'Lesson marked as complete!');
    }

    /**
     * Show student attendance for an offline/hybrid course
     */
    public function attendance(Course $course)
    {
        $user = auth()->user();

        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            return redirect()->route('student.courses.index')
                ->with('error', 'You are not enrolled in this course.');
        }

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
            'lateCount', 'absentCount', 'attendanceRate', 'enrollment'
        ));
    }
}
