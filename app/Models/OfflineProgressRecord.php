<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfflineProgressRecord extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'lesson_id',
        'status',
        'lecturer_notes',
        'session_date',
    ];

    protected $casts = [
        'session_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }
}
