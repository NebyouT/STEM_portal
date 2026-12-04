<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Cohort;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalStudents' => User::where('role', 'student')->count(),
            'totalApplications' => Application::count(),
            'pendingApplications' => Application::where('status', 'pending')->count(),
            'totalCourses' => Course::count(),
            'activeCohorts' => Cohort::where('status', 'active')->count(),
            'totalEnrollments' => Enrollment::count(),
        ];

        $recentApplications = Application::with('cohort')
            ->latest()
            ->limit(10)
            ->get();

        $activeCohort = Cohort::where('status', 'active')->first();

        return view('admin.dashboard', compact('stats', 'recentApplications', 'activeCohort'));
    }
}
