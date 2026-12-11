<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompetitionSubmissionVersion extends Model
{
    // Kolom yang boleh diisi melalui mass assignment.
    protected $fillable = [
        'submission_id',
        'version_number',
        'revision_type',
        'submitted_at',
        'participant_note',
    ];

    // Mengonversi tipe data database.
    protected function casts(): array
    {
        return [
            'version_number' => 'integer',
            'submitted_at' => 'datetime',
        ];
    }

    /**
     * Mengambil identitas pengumpulan pemilik versi.
     */
    public function submission(): BelongsTo
    {
        return $this->belongsTo(CompetitionSubmission::class, 'submission_id');
    }

    /**
     * Mengambil seluruh jawaban pada versi ini.
     */
    public function answers(): HasMany
    {
        return $this->hasMany(CompetitionSubmissionAnswer::class, 'version_id');
    }
}
