<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Cohort;
use App\Models\Enrollment;
use App\Models\Notification;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::with('cohort', 'user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('cohort_id')) {
            $query->where('cohort_id', $request->cohort_id);
        }
        if ($request->filled('school')) {
            $query->where('school_name', 'like', '%' . $request->school . '%');
        }

        $applications = $query->latest()->paginate(20);
        $cohorts = Cohort::orderByDesc('year')->get();

        return view('admin.applications.index', compact('applications', 'cohorts'));
    }

    public function show(Application $application)
    {
        $application->load(['cohort', 'user']);
        return view('admin.applications.show', compact('application'));
    }

    public function update(Request $request, Application $application)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
            'admin_notes' => 'nullable|string',
        ]);

        $oldStatus = $application->status;
        $application->update($validated);

        // --- Notify the applicant ---
        if ($application->user_id) {
            if ($validated['status'] === 'accepted' && $oldStatus !== 'accepted') {
                // Notify acceptance
                Notification::createFor(
                    $application->user_id,
                    'application_accepted',
                    '🎉 Application Accepted!',
                    "Congratulations! Your application for {$application->cohort->name} has been accepted. You are now enrolled!",
                    route('student.dashboard')
                );

                // Auto-create enrollment in the active courses for this cohort
                $courses = \App\Models\Course::whereHas('enrollments', function ($q) use ($application) {
                    // Only enroll if the cohort matches
                })->orWhere('cohort_id', $application->cohort_id)->get();

                // Simpler: enroll student in all courses belonging to the accepted cohort
                $cohortCourses = \App\Models\Course::where('cohort_id', $application->cohort_id)->get();
                foreach ($cohortCourses as $course) {
                    Enrollment::firstOrCreate([
                        'user_id' => $application->user_id,
                        'course_id' => $course->id,
                    ], [
                        'cohort_id' => $application->cohort_id,
                        'progress' => 0,
                        'status' => 'active',
                    ]);
                }

                // Also set the user as a student role if they aren't already
                if ($application->user && $application->user->role === 'pending') {
                    $application->user->update(['role' => 'student']);
                }

            } elseif ($validated['status'] === 'rejected' && $oldStatus !== 'rejected') {
                Notification::createFor(
                    $application->user_id,
                    'application_rejected',
                    'Application Update',
                    "Your application for {$application->cohort->name} was not accepted at this time. " . ($validated['admin_notes'] ?? ''),
                    route('public.status-check')
                );
            }
        }

        return back()->with('success', "Application {$validated['status']} successfully! " .
            ($validated['status'] === 'accepted' ? 'Student has been notified and enrolled.' : ''));
    }
}
