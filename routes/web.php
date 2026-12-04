<?php

use App\Http\Controllers\PublicController;
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Student\CourseController as StudentCourse;
use App\Http\Controllers\Student\CommunityController as StudentCommunity;
use App\Http\Controllers\Student\MessageController as StudentMessage;
use App\Http\Controllers\Student\PracticeController as StudentPractice;
use App\Http\Controllers\Student\ProfileController as StudentProfile;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ApplicationController as AdminApplication;
use App\Http\Controllers\Admin\CohortController as AdminCohort;
use App\Http\Controllers\Admin\CourseController as AdminCourse;
use App\Http\Controllers\Admin\SubmissionController as AdminSubmission;
use App\Http\Controllers\Admin\StudentController as AdminStudent;
use App\Http\Controllers\Admin\CertificateController as AdminCertificate;
use App\Http\Controllers\Admin\ComingSoonController as AdminComingSoon;
use App\Http\Controllers\Admin\OfflineController as AdminOffline;
use App\Http\Controllers\Admin\ArenaController as AdminArena;
use App\Http\Controllers\Arena\ArenaAuthController;
use App\Http\Controllers\Arena\ArenaController;
use App\Http\Controllers\Admin\CertificateTemplateController as AdminCertTemplate;
use App\Http\Controllers\Student\NotificationController as StudentNotification;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'landing'])->name('public.landing');

// Application
Route::get('/apply/{cohortId?}', [PublicController::class, 'applyForm'])->name('public.apply');
Route::post('/apply', [PublicController::class, 'submitApplication'])->name('public.apply.submit');

// Status Check
Route::get('/check-status', [PublicController::class, 'statusCheckForm'])->name('public.status-check');
Route::post('/check-status', [PublicController::class, 'checkStatus'])->name('public.status-check.post');

// Summer Programs
Route::get('/programs', [PublicController::class, 'summerPrograms'])->name('public.programs');

// Coming Soon Registration
Route::post('/register-interest', [PublicController::class, 'registerInterest'])->name('public.register-interest');

// Certificate Verification
Route::get('/verify/{number}', [PublicController::class, 'verifyCertificate'])->name('public.verify-certificate');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Role-based redirect after login
    Route::get('/dashboard', function () {
        $user = auth()->user();
        return match ($user->role) {
            'admin', 'lecturer' => redirect()->route('admin.dashboard'),
            default => redirect()->route('student.dashboard'),
        };
    })->name('dashboard');

    /*
    | Student Profile
    */
    Route::prefix('student/profile')->name('student.profile.')->middleware('role:student')->group(function () {
        Route::get('/', [StudentProfile::class, 'show'])->name('show');
        Route::get('/edit', [StudentProfile::class, 'edit'])->name('edit');
        Route::patch('/', [StudentProfile::class, 'update'])->name('update');
        Route::patch('/password', [StudentProfile::class, 'changePassword'])->name('password');
    });

    /*
    | Student Routes
    */
    Route::prefix('student')->name('student.')->middleware('role:student')->group(function () {
        Route::get('/dashboard', [StudentDashboard::class, 'index'])->name('dashboard');

        // Courses
        Route::get('/courses', [StudentCourse::class, 'index'])->name('courses.index');
        Route::get('/courses/{course}', [StudentCourse::class, 'show'])->name('courses.show');
        Route::get('/courses/{course}/lesson/{lessonId}', [StudentCourse::class, 'lesson'])->name('courses.lesson');
        Route::post('/courses/{course}/lesson/{lessonId}/complete', [StudentCourse::class, 'completeLesson'])->name('courses.lesson.complete');

        // Practice
        Route::get('/practice', [StudentPractice::class, 'index'])->name('practice.index');
        Route::get('/practice/{problem}', [StudentPractice::class, 'show'])->name('practice.show');
        Route::post('/practice/{problem}/submit', [StudentPractice::class, 'submit'])->name('practice.submit');

        // Community
        Route::get('/community', [StudentCommunity::class, 'index'])->name('community.index');
        Route::post('/community', [StudentCommunity::class, 'store'])->name('community.store');
        Route::get('/community/{post}', [StudentCommunity::class, 'show'])->name('community.show');
        Route::post('/community/{post}/comment', [StudentCommunity::class, 'storeComment'])->name('community.comment');

        // Messages
        Route::get('/messages', [StudentMessage::class, 'index'])->name('messages.index');
        Route::get('/messages/{userId}', [StudentMessage::class, 'show'])->name('messages.show');
        Route::post('/messages/{userId}', [StudentMessage::class, 'send'])->name('messages.send');

        // Attendance (for offline courses)
        Route::get('/courses/{course}/attendance', [StudentCourse::class, 'attendance'])->name('courses.attendance');

        // Notifications
        Route::get('/notifications', [StudentNotification::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{notification}/read', [StudentNotification::class, 'markRead'])->name('notifications.mark-read');
        Route::post('/notifications/read-all', [StudentNotification::class, 'markAllRead'])->name('notifications.mark-all-read');
    });

    /*
    | Admin & Lecturer Routes
    */
    Route::prefix('admin')->name('admin.')->middleware('role:admin,lecturer')->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        // Applications
        Route::get('/applications', [AdminApplication::class, 'index'])->name('applications.index');
        Route::get('/applications/{application}', [AdminApplication::class, 'show'])->name('applications.show');
        Route::patch('/applications/{application}', [AdminApplication::class, 'update'])->name('applications.update');

        // Cohorts
        Route::get('/cohorts', [AdminCohort::class, 'index'])->name('cohorts.index');
        Route::get('/cohorts/create', [AdminCohort::class, 'create'])->name('cohorts.create');
        Route::post('/cohorts', [AdminCohort::class, 'store'])->name('cohorts.store');
        Route::get('/cohorts/{cohort}', [AdminCohort::class, 'show'])->name('cohorts.show');
        Route::get('/cohorts/{cohort}/edit', [AdminCohort::class, 'edit'])->name('cohorts.edit');
        Route::patch('/cohorts/{cohort}', [AdminCohort::class, 'update'])->name('cohorts.update');

        // Courses
        Route::get('/courses', [AdminCourse::class, 'index'])->name('courses.index');
        Route::get('/courses/create', [AdminCourse::class, 'create'])->name('courses.create');
        Route::post('/courses', [AdminCourse::class, 'store'])->name('courses.store');
        Route::get('/courses/{course}', [AdminCourse::class, 'show'])->name('courses.show');
        Route::get('/courses/{course}/edit', [AdminCourse::class, 'edit'])->name('courses.edit');
        Route::patch('/courses/{course}', [AdminCourse::class, 'update'])->name('courses.update');

        // Course Lessons & Practice
        Route::post('/courses/{course}/lessons', [AdminCourse::class, 'storeLesson'])->name('courses.lessons.store');
        Route::delete('/courses/{course}/lessons/{lesson}', [AdminCourse::class, 'destroyLesson'])->name('courses.lessons.destroy');
        Route::post('/courses/{course}/practice', [AdminCourse::class, 'storePractice'])->name('courses.practice.store');
        Route::delete('/courses/{course}/practice/{problem}', [AdminCourse::class, 'destroyPractice'])->name('courses.practice.destroy');

        // Submissions
        Route::get('/submissions', [AdminSubmission::class, 'index'])->name('submissions.index');
        Route::get('/submissions/{submission}', [AdminSubmission::class, 'show'])->name('submissions.show');
        Route::patch('/submissions/{submission}/review', [AdminSubmission::class, 'review'])->name('submissions.review');

        // Students
        Route::get('/students', [AdminStudent::class, 'index'])->name('students.index');
        Route::get('/students/{student}', [AdminStudent::class, 'show'])->name('students.show');

        // Certificates
        Route::get('/certificates', [AdminCertificate::class, 'index'])->name('certificates.index');
        Route::post('/certificates/generate/{student}/{course}', [AdminCertificate::class, 'generate'])->name('certificates.generate');
        Route::get('/certificates/{certificate}', [AdminCertificate::class, 'show'])->name('certificates.show');
        Route::get('/certificates/{certificate}/print', [AdminCertificate::class, 'print'])->name('certificates.print');
        Route::delete('/certificates/{certificate}', [AdminCertificate::class, 'destroy'])->name('certificates.destroy');
        // Bulk generation
        Route::get('/certificates/bulk/form', [AdminCertificate::class, 'bulkForm'])->name('certificates.bulk.form');
        Route::post('/certificates/bulk/generate', [AdminCertificate::class, 'bulkGenerate'])->name('certificates.bulk.generate');
        // Excel import
        Route::get('/certificates/import/form', [AdminCertificate::class, 'importForm'])->name('certificates.import.form');
        Route::post('/certificates/import', [AdminCertificate::class, 'import'])->name('certificates.import');
        Route::get('/certificates/import/template', [AdminCertificate::class, 'downloadTemplate'])->name('certificates.import.template');

        // Certificate Templates
        Route::get('/certificate-templates', [AdminCertTemplate::class, 'index'])->name('certificates.templates.index');
        Route::get('/certificate-templates/gallery', [AdminCertTemplate::class, 'gallery'])->name('certificates.templates.gallery');
        Route::get('/certificate-templates/create', [AdminCertTemplate::class, 'create'])->name('certificates.templates.create');
        Route::post('/certificate-templates', [AdminCertTemplate::class, 'store'])->name('certificates.templates.store');
        Route::get('/certificate-templates/{template}', [AdminCertTemplate::class, 'edit'])->name('certificates.templates.edit');
        Route::patch('/certificate-templates/{template}', [AdminCertTemplate::class, 'update'])->name('certificates.templates.update');
        Route::delete('/certificate-templates/{template}', [AdminCertTemplate::class, 'destroy'])->name('certificates.templates.destroy');
        Route::get('/certificate-templates/{template}/preview', [AdminCertTemplate::class, 'preview'])->name('certificates.templates.preview');

        // Coming Soon
        Route::get('/coming-soon', [AdminComingSoon::class, 'index'])->name('coming-soon.index');
        Route::get('/coming-soon/create', [AdminComingSoon::class, 'create'])->name('coming-soon.create');
        Route::post('/coming-soon', [AdminComingSoon::class, 'store'])->name('coming-soon.store');
        Route::get('/coming-soon/{project}', [AdminComingSoon::class, 'show'])->name('coming-soon.show');
        Route::get('/coming-soon/{project}/edit', [AdminComingSoon::class, 'edit'])->name('coming-soon.edit');
        Route::patch('/coming-soon/{project}', [AdminComingSoon::class, 'update'])->name('coming-soon.update');
        Route::delete('/coming-soon/{project}', [AdminComingSoon::class, 'destroy'])->name('coming-soon.destroy');

        // Offline Courses
        Route::get('/offline', [AdminOffline::class, 'index'])->name('offline.index');
        Route::get('/offline/{course}', [AdminOffline::class, 'course'])->name('offline.course');
        Route::post('/offline/{course}/progress', [AdminOffline::class, 'recordProgress'])->name('offline.progress');
        Route::post('/offline/{course}/batch', [AdminOffline::class, 'batchRecord'])->name('offline.batch');
        Route::post('/offline/{course}/lessons/{lesson}/complete', [AdminOffline::class, 'markLessonComplete'])->name('offline.lesson-complete');

        // Code Arena (C++ games) — student progress & settings
        Route::get('/arena', [AdminArena::class, 'index'])->name('arena.index');
        Route::post('/arena/settings', [AdminArena::class, 'settings'])->name('arena.settings');
        Route::get('/arena/runner-status', [AdminArena::class, 'runnerStatus'])->name('arena.runner');
        Route::get('/arena/players/{player}', [AdminArena::class, 'show'])->name('arena.show');
        Route::get('/arena/players/{player}/attempts/{attempt}', [AdminArena::class, 'attempt'])->name('arena.attempt');
        Route::patch('/arena/players/{player}/password', [AdminArena::class, 'resetPassword'])->name('arena.password');
        Route::delete('/arena/players/{player}', [AdminArena::class, 'destroy'])->name('arena.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| Code Arena — C++ learning games (own name + password login)
|--------------------------------------------------------------------------
*/
Route::prefix('arena')->name('arena.')->group(function () {
    Route::get('/', fn () => redirect()->route('arena.map'))->name('home');
    Route::get('/login', [ArenaAuthController::class, 'show'])->name('login');
    Route::post('/login', [ArenaAuthController::class, 'login'])->middleware('throttle:15,1')->name('login.post');
    Route::post('/join', [ArenaAuthController::class, 'join'])->middleware('throttle:10,1')->name('join');
    Route::post('/logout', [ArenaAuthController::class, 'logout'])->name('logout');

    Route::middleware('arena.player')->group(function () {
        Route::get('/map', [ArenaController::class, 'map'])->name('map');
        Route::get('/placement', [ArenaController::class, 'placement'])->name('placement');
        Route::post('/placement', [ArenaController::class, 'placementSubmit'])->name('placement.submit');
        Route::get('/level/{id}', [ArenaController::class, 'level'])->whereNumber('id')->name('level');
        Route::post('/level/{id}/check', [ArenaController::class, 'check'])->whereNumber('id')->middleware('throttle:arena-run')->name('check');
        Route::post('/level/{id}/run', [ArenaController::class, 'run'])->whereNumber('id')->middleware('throttle:arena-run')->name('run');
        Route::post('/level/{id}/hint', [ArenaController::class, 'hint'])->whereNumber('id')->name('hint');
        Route::post('/level/{id}/save', [ArenaController::class, 'save'])->whereNumber('id')->name('save');
        Route::get('/progress', [ArenaController::class, 'progress'])->name('progress');
        Route::get('/leaderboard', [ArenaController::class, 'leaderboard'])->name('leaderboard');
        Route::get('/playground', [ArenaController::class, 'playground'])->name('playground');
        Route::post('/playground/run', [ArenaController::class, 'playgroundRun'])->middleware('throttle:arena-run')->name('playground.run');
    });
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
