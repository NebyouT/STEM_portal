<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Cohort;
use App\Models\ComingSoonProject;
use App\Models\ComingSoonRegistration;
use App\Models\Course;
use App\Models\Certificate;
use App\Models\ProjectShowcase;
use App\Models\Post;
use App\Models\Announcement;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function landing()
    {
        $activeCohort = Cohort::where('status', 'active')->first();
        $upcomingCohort = Cohort::where('status', 'upcoming')->first();
        $showcases = ProjectShowcase::where('featured', true)->orderBy('sort_order')->limit(6)->get();
        $announcements = Announcement::where('public', true)->latest()->limit(5)->get();
        $pastCohorts = Cohort::whereIn('status', ['completed', 'archived'])->orderByDesc('year')->get();
        $comingSoonProjects = ComingSoonProject::where('visible', true)->orderBy('sort_order')->get();
        $courses = Course::where('published', true)->withCount('lessons')->get();

        return view('public.landing', compact(
            'activeCohort', 'upcomingCohort', 'showcases', 'announcements',
            'pastCohorts', 'comingSoonProjects', 'courses'
        ));
    }

    public function applyForm(?int $cohortId = null)
    {
        $cohort = $cohortId
            ? Cohort::findOrFail($cohortId)
            : Cohort::where('status', 'active')->orWhere('status', 'upcoming')->first();

        // Auto-fill from logged-in user's profile
        $user = auth()->user();
        $previousApplication = null;
        $existingApplication = null;
        if ($user) {
            $previousApplication = $user->applications()->latest()->first();
            // Check if user already has a pending/accepted application for this cohort
            if ($cohort) {
                $existingApplication = $user->applications()
                    ->where('cohort_id', $cohort->id)
                    ->whereIn('status', ['pending', 'accepted'])
                    ->first();
            }
        }

        return view('public.apply', compact('cohort', 'user', 'previousApplication', 'existingApplication'));
    }

    public function submitApplication(Request $request)
    {
        $validated = $request->validate([
            'cohort_id' => 'required|exists:cohorts,id',
            'applicant_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'school_name' => 'required|string|max:255',
            'grade' => 'required|integer|between:8,12',
            'phone' => 'nullable|string|max:20',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:20',
            'motivation' => 'required|string|min:20',
        ]);

        // --- Block re-enrollment ---
        $userId = auth()->id();
        if ($userId) {
            $existing = Application::where('user_id', $userId)
                ->where('cohort_id', $validated['cohort_id'])
                ->whereIn('status', ['pending', 'accepted'])
                ->exists();

            if ($existing) {
                return back()->with('error', 'You already have a pending or accepted application for this cohort. You cannot apply again.')->withInput();
            }
        } else {
            // Also check by email for non-logged-in users
            $existing = Application::where('email', $validated['email'])
                ->where('cohort_id', $validated['cohort_id'])
                ->whereIn('status', ['pending', 'accepted'])
                ->exists();

            if ($existing) {
                return back()->with('error', 'An application with this email already exists for this cohort.')->withInput();
            }
        }

        // Link to user if logged in
        $validated['user_id'] = $userId;

        Application::create($validated);

        return redirect()->route('public.status-check')
            ->with('success', 'Your application has been submitted successfully! You can check your status below.');
    }

    public function statusCheckForm()
    {
        return view('public.status-check');
    }

    public function checkStatus(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $applications = Application::where('email', $request->email)
            ->with('cohort')
            ->orderByDesc('created_at')
            ->get();

        return view('public.status-check', compact('applications'));
    }

    // Coming Soon Registration
    public function registerInterest(Request $request)
    {
        $validated = $request->validate([
            'coming_soon_project_id' => 'required|exists:coming_soon_projects,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'interest_note' => 'nullable|string',
        ]);

        // Check duplicate
        $exists = ComingSoonRegistration::where('coming_soon_project_id', $validated['coming_soon_project_id'])
            ->where('email', $validated['email'])
            ->exists();

        if ($exists) {
            return back()->with('info', 'You have already registered interest for this!');
        }

        ComingSoonRegistration::create($validated);

        ComingSoonProject::where('id', $validated['coming_soon_project_id'])
            ->increment('registrations_count');

        return back()->with('success', 'Registration interest recorded! We will notify you when it launches.');
    }

    // Summer Programs Listing
    public function summerPrograms()
    {
        $courses = Course::where('published', true)
            ->withCount(['lessons', 'practiceProblems'])
            ->get();

        $onlineCourses = $courses->where('type', 'online');
        $offlineCourses = $courses->where('type', '!=', 'online');

        return view('public.programs', compact('onlineCourses', 'offlineCourses'));
    }

    // Certificate Verification
    public function verifyCertificate(string $number)
    {
        $certificate = Certificate::where('certificate_number', $number)
            ->with(['user', 'course', 'cohort', 'template'])
            ->first();

        $qrSvg = null;
        if ($certificate && $certificate->template?->show_qr_code) {
            $qrSvg = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(120)->generate(url('/verify/' . $number));
        }

        $rendered = null;
        if ($certificate?->template) {
            $rendered = $certificate->template->renderFor($certificate);
            $rendered['qr_svg'] = $qrSvg;
        }

        return view('public.verify-certificate', compact('certificate', 'qrSvg', 'rendered'));
    }
}
