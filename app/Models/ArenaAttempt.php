<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArenaAttempt extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'player_id', 'level_id', 'action', 'result', 'error_key', 'elapsed_ms', 'meta', 'code',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function player(): BelongsTo
    {
        return $this->belongsTo(ArenaPlayer::class, 'player_id');
    }
}
