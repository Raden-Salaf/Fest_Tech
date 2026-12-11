<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\CompetitionSubmissionSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CompetitionSubmissionSettingController extends Controller
{
    /**
     * Menampilkan halaman pengaturan pengumpulan karya.
     */
    public function edit(Competition $competition): View
    {
        $setting = $competition->submissionSetting;

        return view(
            'admin.competitions.submission.edit',
            compact('competition', 'setting')
        );
    }

    /**
     * Menyimpan pengaturan pengumpulan karya.
     */
    public function update(
        Request $request,
        Competition $competition
    ): RedirectResponse {
        // Validasi dasar input dari form admin.
        $validated = $request->validate([
            'is_enabled' => ['required', 'boolean'],
            'opens_at' => [
                'nullable',
                'required_if:is_enabled,1',
                'date',
            ],
            'deadline_at' => [
                'nullable',
                'required_if:is_enabled,1',
                'date',
            ],
            'allow_revisions' => ['required', 'boolean'],
        ], [
            'opens_at.required_if' => 'Tanggal mulai pengumpulan wajib diisi jika fitur diaktifkan.',
            'opens_at.date' => 'Format tanggal mulai pengumpulan tidak valid.',
            'deadline_at.required_if' => 'Deadline pengumpulan wajib diisi jika fitur diaktifkan.',
            'deadline_at.date' => 'Format deadline pengumpulan tidak valid.',
        ]);

        // Validasi batas jadwal hanya diperlukan ketika pengumpulan diaktifkan.
        if ($validated['is_enabled']) {
            // Kompetisi wajib memiliki jadwal mulai dan berakhir.
            if (
                !$competition->competition_start
                || !$competition->competition_end
            ) {
                throw ValidationException::withMessages([
                    'is_enabled' => 'Isi jadwal mulai dan berakhir kompetisi terlebih dahulu sebelum mengaktifkan pengumpulan karya.',
                ]);
            }

            $competitionStart = Carbon::parse(
                $competition->competition_start
            );

            $competitionEnd = Carbon::parse(
                $competition->competition_end
            );

            $submissionStart = Carbon::parse(
                $validated['opens_at']
            );

            $submissionDeadline = Carbon::parse(
                $validated['deadline_at']
            );

            // Pengumpulan tidak boleh dimulai sebelum kompetisi dimulai.
            if ($submissionStart->lt($competitionStart)) {
                throw ValidationException::withMessages([
                    'opens_at' => 'Tanggal mulai pengumpulan tidak boleh lebih awal dari tanggal mulai kompetisi.',
                ]);
            }

            // Pengumpulan tidak boleh berakhir setelah kompetisi berakhir.
            if ($submissionDeadline->gt($competitionEnd)) {
                throw ValidationException::withMessages([
                    'deadline_at' => 'Deadline pengumpulan tidak boleh melewati tanggal berakhir kompetisi.',
                ]);
            }

            // Deadline tidak boleh lebih awal dari waktu mulai pengumpulan.
            if ($submissionDeadline->lt($submissionStart)) {
                throw ValidationException::withMessages([
                    'deadline_at' => 'Deadline pengumpulan tidak boleh lebih awal dari waktu mulai pengumpulan.',
                ]);
            }
        }

        // Simpan pengaturan untuk kompetisi ini.
        CompetitionSubmissionSetting::updateOrCreate(
            ['competition_id' => $competition->id],
            $validated
        );

        return redirect()
            ->route('admin.competitions.submission.edit', $competition)
            ->with('success', 'Pengaturan pengumpulan karya berhasil disimpan.');
    }
}
