<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Models\Post;
use App\Models\Announcement;
use App\Models\Message;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $enrollments = Enrollment::where('user_id', $user->id)
            ->with(['course', 'cohort'])
            ->get();

        $totalLessonsCompleted = LessonProgress::where('user_id', $user->id)
            ->where('completed', true)
            ->count();

        $recentAnnouncements = Announcement::where(function ($q) use ($user) {
            $q->where('public', true)
              ->orWhere('cohort_id', null);
        })->latest()->limit(5)->get();

        $unreadMessages = Message::where('receiver_id', $user->id)
            ->where('read', false)
            ->count();

        return view('student.dashboard', compact(
            'enrollments',
            'totalLessonsCompleted',
            'recentAnnouncements',
            'unreadMessages'
        ));
    }
}
