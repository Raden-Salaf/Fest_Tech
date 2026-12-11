<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetitionPersonInCharge extends Model
{
    // Kolom yang boleh diisi melalui create() dan update().
    protected $fillable = [
        'competition_id',
        'committee_member_id',
        'name',
        'position',
        'institution',
        'email',
        'phone',
        'bio',
        'photo',
    ];

    // Penugasan ini hanya dimiliki oleh satu kompetisi.
    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    // PJ bisa berasal dari anggota panitia atau orang eksternal.
    // Relasi bernilai null jika PJ diinput secara manual.
    public function committeeMember(): BelongsTo
    {
        return $this->belongsTo(CommitteeMember::class);
    }
}
