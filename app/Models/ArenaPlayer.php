<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ArenaPlayer extends Model
{
    protected $fillable = [
        'name', 'username', 'password', 'user_id', 'start_tier', 'placement_done', 'xp', 'last_seen_at',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'hashed',
        'placement_done' => 'boolean',
        'last_seen_at' => 'datetime',
    ];

    /** "Abebe  Kebede" -> "abebe kebede" so login is case-insensitive. */
    public static function normalizeUsername(string $name): string
    {
        return Str::lower(trim(preg_replace('/\s+/u', ' ', $name)));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(ArenaProgress::class, 'player_id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(ArenaAttempt::class, 'player_id');
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/u', trim($this->name));
        $first = mb_substr($parts[0] ?? '?', 0, 1);
        $last = count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '';

        return mb_strtoupper($first.$last);
    }
}
