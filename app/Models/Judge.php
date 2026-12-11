<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Judge extends Model
{
    // Kolom yang boleh diisi melalui mass assignment.
    protected $fillable = [
        'name',
        'photo',
        'position',
        'institution',
        'expertise',
        'bio',
        'is_active',
        'sort_order',
    ];

    // Satu juri dapat menangani beberapa kompetisi.
    public function competitions(): BelongsToMany
    {
        return $this->belongsToMany(Competition::class)
            ->withTimestamps();
    }
}
