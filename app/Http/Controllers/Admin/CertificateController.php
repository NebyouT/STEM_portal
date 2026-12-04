<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\CertificateTemplate;
use App\Models\Cohort;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Imports\CertificateImport;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::with(['user', 'course', 'cohort', 'template'])
            ->latest()
            ->paginate(20);

        return view('admin.certificates.index', compact('certificates'));
    }

    public function generate(User $student, Course $course)
    {
        $cohort = $course->enrollments()->where('user_id', $student->id)->first()?->cohort;

        if (!$cohort) {
            return back()->with('error', 'Student is not enrolled in this course.');
        }

        // Check if certificate already exists
        $existing = Certificate::where('user_id', $student->id)
            ->where('course_id', $course->id)
            ->where('cohort_id', $cohort->id)
            ->first();

        if ($existing) {
            return redirect()->route('admin.certificates.show', $existing)
                ->with('info', 'Certificate already exists for this student/course.');
        }

        // Calculate progress
        $totalLessons = $course->lessons()->count();
        $completedLessons = LessonProgress::where('user_id', $student->id)
            ->whereIn('lesson_id', $course->lessons()->pluck('id'))
            ->where('completed', true)
            ->count();

        $enrollment = Enrollment::where('user_id', $student->id)
            ->where('course_id', $course->id)
            ->first();

        // Get active template (prefer course-specific, else latest general)
        $template = CertificateTemplate::where('course_id', $course->id)->first()
            ?? CertificateTemplate::latest()->first();

        $certNumber = Certificate::generateNumber();
        $certificate = Certificate::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'cohort_id' => $cohort->id,
            'template_id' => $template?->id,
            'certificate_number' => $certNumber,
            'qr_code_data' => url('/verify/' . $certNumber),
            'final_score' => $enrollment?->progress ?? 0,
            'lessons_completed' => $completedLessons,
            'total_lessons' => $totalLessons,
            'issued_at' => now(),
        ]);

        return redirect()->route('admin.certificates.show', $certificate)
            ->with('success', 'Certificate generated successfully!');
    }

    /**
     * Bulk generate: form to select course + template, then generate for all enrolled students
     */
    public function bulkForm()
    {
        $courses = Course::withCount('enrollments')->orderBy('title')->get();
        $templates = CertificateTemplate::orderBy('name')->get();
        return view('admin.certificates.bulk', compact('courses', 'templates'));
    }

    /**
     * Execute bulk generation for all enrolled students in a course
     */
    public function bulkGenerate(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'template_id' => 'required|exists:certificate_templates,id',
            'score_override' => 'nullable|integer|min:0|max:100',
        ]);

        $course = Course::find($validated['course_id']);
        $template = CertificateTemplate::find($validated['template_id']);
        $enrollments = Enrollment::where('course_id', $course->id)->with('user')->get();

        $totalLessons = $course->lessons()->count();
        $created = 0;
        $skipped = 0;

        foreach ($enrollments as $enrollment) {
            if (!$enrollment->user) continue;

            // Skip if already has cert
            $exists = Certificate::where('user_id', $enrollment->user_id)
                ->where('course_id', $course->id)
                ->first();
            if ($exists) {
                $skipped++;
                continue;
            }

            $completedLessons = LessonProgress::where('user_id', $enrollment->user_id)
                ->whereIn('lesson_id', $course->lessons()->pluck('id'))
                ->where('completed', true)
                ->count();

            $certNumber = Certificate::generateNumber();
            Certificate::create([
                'user_id' => $enrollment->user_id,
                'course_id' => $course->id,
                'cohort_id' => $enrollment->cohort_id,
                'template_id' => $template->id,
                'certificate_number' => $certNumber,
                'qr_code_data' => url('/verify/' . $certNumber),
                'final_score' => $validated['score_override'] ?? $enrollment->progress ?? 0,
                'lessons_completed' => $completedLessons,
                'total_lessons' => $totalLessons,
                'issued_at' => now(),
            ]);
            $created++;
        }

        return back()->with('success', "Bulk generation complete! Created: {$created}, Skipped (already exist): {$skipped}");
    }

    /**
     * Show Excel import form
     */
    public function importForm()
    {
        $courses = Course::orderBy('title')->get();
        $templates = CertificateTemplate::orderBy('name')->get();
        return view('admin.certificates.import', compact('courses', 'templates'));
    }

    /**
     * Download Excel template for import
     */
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="certificate_import_template.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            // Header row
            fputcsv($file, [
                'Student Name', 'Student Email', 'Course Title', 'Final Score (0-100)',
                'Lessons Completed', 'Total Lessons', 'Issued Date (YYYY-MM-DD)', 'Certificate Number (optional)'
            ]);
            // Example rows
            fputcsv($file, [
                'Abebe Kebede', 'abebe@example.com', 'Web Development Bootcamp',
                '85', '8', '10', '2025-08-15', ''
            ]);
            fputcsv($file, [
                'Almaz Tesfaye', 'almaz@example.com', 'Web Development Bootcamp',
                '92', '10', '10', '2025-08-15', ''
            ]);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Process Excel import
     */
    public function import(Request $request)
    {
        $request->validate([
            'import_file' => 'required|file|mimes:csv,xlsx,xls|max:5120',
            'template_id' => 'required|exists:certificate_templates,id',
        ]);

        $template = CertificateTemplate::find($request->template_id);
        $file = $request->file('import_file');
        $created = 0;
        $errors = [];

        // Parse CSV
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle); // skip header

        $rowNum = 1;
        while (($row = fgetcsv($handle)) !== false) {
            $rowNum++;
            if (count($row) < 5) {
                $errors[] = "Row {$rowNum}: Not enough columns";
                continue;
            }

            $name = trim($row[0] ?? '');
            $email = trim($row[1] ?? '');
            $courseTitle = trim($row[2] ?? '');
            $score = intval($row[3] ?? 0);
            $lessonsCompleted = intval($row[4] ?? 0);
            $totalLessons = intval($row[5] ?? $lessonsCompleted);
            $issuedDate = trim($row[6] ?? date('Y-m-d'));
            $certNumber = trim($row[7] ?? '');

            // Find or create user by email
            $user = User::where('email', $email)->first();
            if (!$user) {
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => bcrypt('password'),
                    'role' => 'student',
                ]);
            }

            // Find course
            $course = Course::where('title', 'LIKE', "%{$courseTitle}%")->first();
            if (!$course) {
                $errors[] = "Row {$rowNum}: Course '{$courseTitle}' not found";
                continue;
            }

            // Find cohort from enrollment or use latest
            $enrollment = Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->first();
            $cohortId = $enrollment?->cohort_id ?? Cohort::latest()->first()?->id;
            if (!$cohortId) {
                $errors[] = "Row {$rowNum}: No cohort found for this student/course";
                continue;
            }

            // Check duplicate
            if (Certificate::where('user_id', $user->id)->where('course_id', $course->id)->exists()) {
                $errors[] = "Row {$rowNum}: Certificate already exists for {$email} in {$courseTitle}";
                continue;
            }

            $certNum = $certNumber ?: Certificate::generateNumber();

            Certificate::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'cohort_id' => $cohortId,
                'template_id' => $template->id,
                'certificate_number' => $certNum,
                'qr_code_data' => url('/verify/' . $certNum),
                'final_score' => $score,
                'lessons_completed' => $lessonsCompleted,
                'total_lessons' => $totalLessons,
                'issued_at' => $issuedDate ?: now(),
            ]);
            $created++;
        }
        fclose($handle);

        $msg = "Import complete! Created: {$created} certificates.";
        if (!empty($errors)) {
            $msg .= " Errors: " . implode('; ', $errors);
        }

        return back()->with($created > 0 ? 'success' : 'error', $msg);
    }

    public function show(Certificate $certificate)
    {
        $certificate->load(['user', 'course', 'cohort', 'template']);

        // Generate real QR code SVG
        $qrSvg = null;
        $verifyUrl = url('/verify/' . $certificate->certificate_number);
        $qrSvg = QrCode::size(150)->generate($verifyUrl);

        return view('admin.certificates.show', compact('certificate', 'qrSvg'));
    }

    public function print(Certificate $certificate)
    {
        $certificate->load(['user', 'course', 'cohort', 'template']);

        // Generate real QR code SVG
        $qrSvg = null;
        if ($certificate->template?->show_qr_code) {
            $verifyUrl = url('/verify/' . $certificate->certificate_number);
            $qrSvg = QrCode::size(120)->generate($verifyUrl);
        }

        // Render template if available
        $rendered = null;
        if ($certificate->template) {
            $rendered = $certificate->template->renderFor($certificate);
            $rendered['qr_svg'] = $qrSvg;
        }

        return view('admin.certificates.print', compact('certificate', 'qrSvg', 'rendered'));
    }

    public function destroy(Certificate $certificate)
    {
        $certificate->delete();
        return back()->with('success', 'Certificate revoked.');
    }
}
