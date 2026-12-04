<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PracticeProblem extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'expected_output',
        'hints',
        'difficulty',
        'max_score',
        'deadline',
    ];

    protected $casts = [
        'difficulty' => 'integer',
        'max_score' => 'integer',
        'deadline' => 'date',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }
}
