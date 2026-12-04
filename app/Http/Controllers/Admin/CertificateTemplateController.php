<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\CertificateTemplate;
use App\Models\Course;
use App\Models\User;
use App\Models\Cohort;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CertificateTemplateController extends Controller
{
    public function index()
    {
        $templates = CertificateTemplate::with('course')->latest()->get();
        return view('admin.certificates.templates.index', compact('templates'));
    }

    /**
     * Gallery view - showcase all templates with live demo data rendering
     */
    public function gallery()
    {
        $templates = CertificateTemplate::with('course')->latest()->get();
        return view('admin.certificates.templates.gallery', compact('templates'));
    }

    public function create()
    {
        $courses = Course::orderBy('title')->get();
        return view('admin.certificates.templates.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'course_id' => 'nullable|exists:courses,id',
            'primary_color' => 'required|string',
            'secondary_color' => 'required|string',
            'accent_color' => 'required|string',
            'bg_style' => 'required|in:classic,modern,minimal,elegant',
            'header_text' => 'nullable|string',
            'body_text' => 'nullable|string',
            'footer_text' => 'nullable|string',
            'show_qr_code' => 'boolean',
            'show_seal' => 'boolean',
            'show_border' => 'boolean',
        ]);

        CertificateTemplate::create($validated);

        return redirect()->route('admin.certificates.templates.gallery')
            ->with('success', 'Certificate template created successfully!');
    }

    public function edit(CertificateTemplate $template)
    {
        $courses = Course::orderBy('title')->get();
        return view('admin.certificates.templates.edit', compact('template', 'courses'));
    }

    public function update(Request $request, CertificateTemplate $template)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'course_id' => 'nullable|exists:courses,id',
            'primary_color' => 'required|string',
            'secondary_color' => 'required|string',
            'accent_color' => 'required|string',
            'bg_style' => 'required|in:classic,modern,minimal,elegant',
            'header_text' => 'nullable|string',
            'body_text' => 'nullable|string',
            'footer_text' => 'nullable|string',
            'show_qr_code' => 'boolean',
            'show_seal' => 'boolean',
            'show_border' => 'boolean',
        ]);

        $template->update($validated);

        return redirect()->route('admin.certificates.templates.gallery')
            ->with('success', 'Template updated successfully!');
    }

    public function destroy(CertificateTemplate $template)
    {
        $template->delete();
        return back()->with('success', 'Template deleted.');
    }

    /**
     * Preview a template with sample data
     */
    public function preview(CertificateTemplate $template)
    {
        $sampleCert = (object) [
            'id' => 0,
            'certificate_number' => 'DDU-BC-2025-PREVIEW',
            'final_score' => 85,
            'lessons_completed' => 8,
            'total_lessons' => 10,
            'issued_at' => now(),
            'user' => (object) ['name' => 'Abebe Kebede'],
            'course' => (object) ['title' => 'Web Development Bootcamp'],
        ];

        $rendered = $template->renderFor($sampleCert);

        // Generate real QR code as SVG
        $qrSvg = null;
        if ($template->show_qr_code) {
            $verifyUrl = url('/verify/' . $sampleCert->certificate_number);
            $qrSvg = QrCode::size(120)->generate($verifyUrl);
        }
        $rendered['qr_svg'] = $qrSvg;

        return view('admin.certificates.templates.preview', ['data' => $rendered, 'template' => $template]);
    }
}
