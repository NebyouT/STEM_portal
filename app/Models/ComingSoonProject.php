<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ComingSoonProject extends Model
{
    protected $fillable = [
        'title',
        'description',
        'type',
        'expected_date',
        'image_url',
        'accepting_registrations',
        'registrations_count',
        'visible',
        'sort_order',
    ];

    protected $casts = [
        'expected_date' => 'date',
        'accepting_registrations' => 'boolean',
        'visible' => 'boolean',
        'registrations_count' => 'integer',
        'sort_order' => 'integer',
    ];

    public function registrations(): HasMany
    {
        return $this->hasMany(ComingSoonRegistration::class);
    }
}
