<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompetitionSubmissionField extends Model
{
    // Kolom yang boleh diisi melalui mass assignment.
    protected $fillable = [
        'setting_id',
        'field_key',
        'label',
        'type',
        'help_text',
        'is_required',
        'options',
        'allowed_file_types',
        'max_file_size_kb',
        'sort_order',
        'is_active',
    ];

    // Mengonversi tipe data database menjadi tipe PHP.
    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'options' => 'array',
            'allowed_file_types' => 'array',
            'max_file_size_kb' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Mengambil konfigurasi pengumpulan pemilik field.
     */
    public function setting(): BelongsTo
    {
        return $this->belongsTo(CompetitionSubmissionSetting::class, 'setting_id');
    }

    /**
     * Mengambil seluruh jawaban historis yang pernah menggunakan field ini.
     */
    public function answers(): HasMany
    {
        return $this->hasMany(CompetitionSubmissionAnswer::class, 'field_id');
    }
}
