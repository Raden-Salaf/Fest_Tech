<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompetitionFormField extends Model
{
    protected $fillable = [
        'competition_id',
        'label',
        'name',
        'type',
        'placeholder',
        'options',
        'allowed_file_types',
        'max_file_size_kb',
        'is_required',
        'sort_order',
        'is_active',
    ];

    /**
     * Mengubah tipe data kolom agar sesuai saat digunakan di Laravel.
     */
    protected function casts(): array
    {
        return [
            'options' => 'array',
            'allowed_file_types' => 'array',
            'max_file_size_kb' => 'integer',
            'is_required' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Field ini dimiliki oleh satu kompetisi.
     */
    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    /**
     * Field ini dapat memiliki banyak jawaban pendaftaran.
     */
    public function answers(): HasMany
    {
        return $this->hasMany(
            CompetitionRegistrationAnswer::class,
            'form_field_id'
        );
    }
}
