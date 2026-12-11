<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetitionRegistrationAnswer extends Model
{
    protected $fillable = [
        'registration_id',
        'form_field_id',
        'answer',
        'original_filename',
    ];

    /**
     * Relasi ke pendaftaran peserta.
     */
    public function registration(): BelongsTo
    {
        return $this->belongsTo(
            CompetitionRegistration::class,
            'registration_id'
        );
    }

    /**
     * Relasi ke field formulir kompetisi.
     */
    public function formField(): BelongsTo
    {
        return $this->belongsTo(
            CompetitionFormField::class,
            'form_field_id'
        );
    }
}
