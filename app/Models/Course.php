<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'track',
        'type',
        'location',
        'schedule',
        'max_students',
        'color_theme',
        'published',
        'created_by',
    ];

    protected $casts = [
        'published' => 'boolean',
        'max_students' => 'integer',
    ];

    public function isOffline(): bool
    {
        return $this->type === 'offline' || $this->type === 'hybrid';
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function offlineProgressRecords(): HasMany
    {
        return $this->hasMany(OfflineProgressRecord::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('sort_order');
    }

    public function practiceProblems(): HasMany
    {
        return $this->hasMany(PracticeProblem::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function students(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enrollments')
            ->withPivot(['progress', 'status', 'cohort_id'])
            ->withTimestamps();
    }
}
