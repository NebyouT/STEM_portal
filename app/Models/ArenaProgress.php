<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArenaProgress extends Model
{
    protected $table = 'arena_progress';

    protected $fillable = [
        'player_id', 'level_id', 'status', 'stars', 'attempts', 'failed_attempts',
        'hints_used', 'xp_earned', 'best_time_ms', 'last_code', 'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public function player(): BelongsTo
    {
        return $this->belongsTo(ArenaPlayer::class, 'player_id');
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}
