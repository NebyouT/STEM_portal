<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'cohort_id',
        'template_id',
        'certificate_number',
        'qr_code_data',
        'final_score',
        'lessons_completed',
        'total_lessons',
        'issued_at',
    ];

    protected $casts = [
        'final_score' => 'integer',
        'lessons_completed' => 'integer',
        'total_lessons' => 'integer',
        'issued_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function cohort(): BelongsTo
    {
        return $this->belongsTo(Cohort::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(CertificateTemplate::class);
    }

    public static function generateNumber(): string
    {
        $year = date('Y');
        $random = strtoupper(bin2hex(random_bytes(4)));
        return "DDU-BC-{$year}-{$random}";
    }
}
