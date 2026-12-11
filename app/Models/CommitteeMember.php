<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommitteeMember extends Model
{
    // Kolom yang boleh diisi melalui create() dan update().
    protected $fillable = [
        'name',
        'photo',
        'position',
        'division',
        'email',
        'phone',
        'bio',
        'is_active',
        'sort_order',
    ];

    // Satu anggota panitia dapat menjadi PJ beberapa kompetisi.
    public function personInCharges(): HasMany
    {
        return $this->hasMany(CompetitionPersonInCharge::class);
    }
}
