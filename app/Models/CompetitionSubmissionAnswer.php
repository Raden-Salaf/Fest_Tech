<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetitionSubmissionAnswer extends Model
{
    // Kolom yang boleh diisi melalui mass assignment.
    protected $fillable = [
        'version_id',
        'field_id',
        'field_key',
        'field_label',
        'field_type',
        'answer_value',
        'original_file_name',
        'stored_file_path',
        'mime_type',
        'file_size',
    ];

    // Mengonversi ukuran file menjadi integer.
    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
        ];
    }

    /**
     * Mengambil versi pengumpulan pemilik jawaban.
     */
    public function version(): BelongsTo
    {
        return $this->belongsTo(CompetitionSubmissionVersion::class, 'version_id');
    }

    /**
     * Mengambil definisi field formulir jika masih tersedia.
     */
    public function field(): BelongsTo
    {
        return $this->belongsTo(CompetitionSubmissionField::class, 'field_id');
    }
}
