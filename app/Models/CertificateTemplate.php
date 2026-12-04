<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CertificateTemplate extends Model
{
    protected $fillable = [
        'name',
        'course_id',
        'primary_color',
        'secondary_color',
        'accent_color',
        'bg_style',
        'header_text',
        'body_text',
        'footer_text',
        'show_qr_code',
        'show_seal',
        'show_border',
        'is_active',
    ];

    protected $casts = [
        'show_qr_code' => 'boolean',
        'show_seal' => 'boolean',
        'show_border' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'template_id');
    }

    /**
     * Render certificate with variable substitution.
     * Accepts a Certificate model or a stdClass for previews.
     */
    public function renderFor($certificate): array
    {
        $studentName = $certificate->user->name ?? 'Student Name';
        $courseTitle = $certificate->course->title ?? 'Course Name';
        $completionDate = $certificate->issued_at
            ? (is_string($certificate->issued_at) ? $certificate->issued_at : $certificate->issued_at->format('F j, Y'))
            : date('F j, Y');
        $certificateNumber = $certificate->certificate_number ?? 'N/A';

        $body = str_replace(
            ['{student_name}', '{course_name}', '{completion_date}', '{score}', '{lessons}'],
            [$studentName, $courseTitle, $completionDate, $certificate->final_score . '%', $certificate->lessons_completed . ' / ' . $certificate->total_lessons],
            $this->body_text ?? "This certifies that {student_name} has successfully completed the {course_name} program."
        );

        return [
            'primary_color' => $this->primary_color,
            'secondary_color' => $this->secondary_color,
            'accent_color' => $this->accent_color,
            'bg_style' => $this->bg_style,
            'header_text' => $this->header_text ?? 'Certificate of Completion',
            'body_text' => $body,
            'footer_text' => $this->footer_text ?? 'Dire Dawa University Summer Bootcamp',
            'show_qr_code' => $this->show_qr_code,
            'show_seal' => $this->show_seal,
            'show_border' => $this->show_border,
            'certificate' => $certificate,
            'student_name' => $studentName,
            'course_name' => $courseTitle,
            'completion_date' => $completionDate,
            'certificate_number' => $certificateNumber,
        ];
    }
}
