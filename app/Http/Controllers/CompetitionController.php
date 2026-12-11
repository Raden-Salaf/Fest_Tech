<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\CompetitionRegistration;

class CompetitionController extends Controller
{
    public function index()
    {
        // Ambil kompetisi aktif untuk halaman daftar kompetisi.
        $competitions = Competition::where('is_active', true)
            ->latest()
            ->get();

        return view('public.kompetisi.index', compact('competitions'));
    }

    public function show(string $slug)
    {
        // Ambil kompetisi beserta seluruh relasi yang dibutuhkan halaman detail.
        $competition = Competition::with([
            'judges' => function ($query) {
                $query->where('judges.is_active', true)
                    ->orderBy('judges.sort_order')
                    ->orderBy('judges.name');
            },

            'personInCharge',

            // Ambil jadwal pengumpulan karya untuk kebutuhan countdown.
            'submissionSetting',
        ])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Hitung hanya peserta yang sudah disetujui.
        $totalRegistrations = CompetitionRegistration::query()
            ->where('competition_id', $competition->id)
            ->where('verification_status', 'approved')
            ->count();

        // Periksa apakah kuota sudah terpenuhi.
        $isQuotaFull = $competition->quota !== null
            && $totalRegistrations >= $competition->quota;

        // Pendaftaran hanya tersedia jika jadwal terbuka dan kuota belum penuh.
        $canRegister = $competition->isRegistrationOpen()
            && ! $isQuotaFull;

        return view('public.kompetisi.show', compact(
            'competition',
            'canRegister',
            'totalRegistrations',
            'isQuotaFull'
        ));
    }
}
