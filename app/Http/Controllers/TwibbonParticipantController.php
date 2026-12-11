<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\CompetitionRegistration;
use Illuminate\Support\Facades\Auth;

class TwibbonParticipantController extends Controller
{
    /**
     * Menampilkan halaman Twibbon untuk peserta yang sudah diterima.
     */
    public function show(string $slug)
    {
        // Cari kompetisi berdasarkan slug.
        $competition = Competition::query()
            ->where('slug', $slug)
            ->firstOrFail();

        // Pastikan peserta memiliki pendaftaran pada kompetisi ini
        // dan pendaftarannya sudah disetujui oleh panitia.
        $registration = CompetitionRegistration::query()
            ->where('user_id', Auth::id())
            ->where('competition_id', $competition->id)
            ->where('verification_status', 'approved')
            ->first();

        // Peserta yang belum diterima tidak boleh menggunakan Twibbon.
        abort_unless($registration, 403, 'Twibbon hanya tersedia untuk peserta yang pendaftarannya telah diterima.');

        // Ambil konfigurasi Twibbon milik kompetisi.
        $twibbon = $competition->twibbonTemplate;

        // Pastikan Twibbon tersedia dan sedang aktif.
        abort_unless(
            $twibbon && $twibbon->is_active,
            404,
            'Twibbon untuk kompetisi ini belum tersedia.'
        );

        // Kirim data ke halaman Twibbon peserta.
        return view('public.twibbons.show', compact(
            'competition',
            'registration',
            'twibbon'
        ));
    }
}
