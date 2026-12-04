<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComingSoonRegistration extends Model
{
    protected $fillable = [
        'coming_soon_project_id',
        'name',
        'email',
        'phone',
        'interest_note',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(ComingSoonProject::class, 'coming_soon_project_id');
    }
}
