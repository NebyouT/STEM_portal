<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends Model
{
    protected $fillable = [
        'practice_problem_id',
        'user_id',
        'answer',
        'score',
        'feedback',
        'status',
    ];

    protected $casts = [
        'score' => 'integer',
    ];

    public function practiceProblem(): BelongsTo
    {
        return $this->belongsTo(PracticeProblem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
