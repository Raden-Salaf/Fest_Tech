<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetitionPersonInChargeHistory extends Model
{
    // Kolom yang boleh diisi saat menyimpan riwayat pergantian PJ.
    protected $fillable = [
        'competition_id',
        'previous_committee_member_id',
        'previous_name',
        'previous_position',
        'previous_institution',
        'previous_email',
        'previous_phone',
        'new_committee_member_id',
        'new_name',
        'new_position',
        'new_institution',
        'new_email',
        'new_phone',
        'changed_by',
        'reason',
        'changed_at',
    ];

    // Mengubah waktu pergantian menjadi objek Carbon.
    protected function casts(): array
    {
        return [
            'changed_at' => 'datetime',
        ];
    }

    // Riwayat ini milik satu kompetisi.
    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    // Mengambil referensi anggota panitia yang sebelumnya menjadi PJ.
    public function previousCommitteeMember(): BelongsTo
    {
        return $this->belongsTo(
            CommitteeMember::class,
            'previous_committee_member_id'
        );
    }

    // Mengambil referensi anggota panitia yang baru menjadi PJ.
    public function newCommitteeMember(): BelongsTo
    {
        return $this->belongsTo(
            CommitteeMember::class,
            'new_committee_member_id'
        );
    }

    // Mengambil akun admin yang melakukan pergantian.
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
