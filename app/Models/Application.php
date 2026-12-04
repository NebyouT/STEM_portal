<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    protected $fillable = [
        'cohort_id',
        'applicant_name',
        'email',
        'school_name',
        'grade',
        'phone',
        'guardian_name',
        'guardian_phone',
        'motivation',
        'status',
        'admin_notes',
        'user_id',
    ];

    protected $casts = [
        'grade' => 'integer',
    ];

    public function cohort(): BelongsTo
    {
        return $this->belongsTo(Cohort::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
