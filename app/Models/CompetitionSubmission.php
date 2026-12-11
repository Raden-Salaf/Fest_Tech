<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CompetitionSubmission extends Model
{
    // Kolom yang boleh diisi melalui mass assignment.
    protected $fillable = [
        'registration_id',
        'latest_version',
        'first_submitted_at',
        'last_submitted_at',
    ];

    // Mengonversi data waktu dan nomor versi.
    protected function casts(): array
    {
        return [
            'latest_version' => 'integer',
            'first_submitted_at' => 'datetime',
            'last_submitted_at' => 'datetime',
        ];
    }

    /**
     * Mengambil data pendaftaran tim pemilik pengumpulan.
     */
    public function registration(): BelongsTo
    {
        return $this->belongsTo(CompetitionRegistration::class, 'registration_id');
    }

    /**
     * Mengambil seluruh riwayat versi pengumpulan.
     */
    public function versions(): HasMany
    {
        return $this->hasMany(CompetitionSubmissionVersion::class, 'submission_id')
            ->orderBy('version_number');
    }

    /**
     * Mengambil satu versi pengumpulan paling baru.
     */
    public function latestVersionRecord(): HasOne
    {
        return $this->hasOne(
            CompetitionSubmissionVersion::class,
            'submission_id'
        )->latestOfMany('version_number');
    }
}
