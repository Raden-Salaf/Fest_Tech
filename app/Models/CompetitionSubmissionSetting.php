<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompetitionSubmissionSetting extends Model
{
    // Kolom yang boleh diisi melalui mass assignment.
    protected $fillable = [
        'competition_id',
        'is_enabled',
        'opens_at',
        'deadline_at',
        'allow_revisions',
    ];

    // Mengubah tipe data database menjadi tipe PHP.
    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'opens_at' => 'datetime',
            'deadline_at' => 'datetime',
            'allow_revisions' => 'boolean',
        ];
    }

    /**
     * Mengambil kompetisi pemilik konfigurasi pengumpulan.
     */
    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    /**
     * Mengambil seluruh field formulir pengumpulan.
     */
    public function fields(): HasMany
    {
        return $this->hasMany(CompetitionSubmissionField::class, 'setting_id')
            ->orderBy('sort_order');
    }

    /**
     * Memeriksa apakah pengumpulan karya sedang dibuka.
     */
    public function isSubmissionOpen(): bool
    {
        $now = now();

        return $this->is_enabled
            && $this->opens_at !== null
            && $this->deadline_at !== null
            && $now->greaterThanOrEqualTo($this->opens_at)
            && $now->lessThanOrEqualTo($this->deadline_at);
    }
}
