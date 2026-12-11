<?php

namespace App\Http\Controllers;

use App\Mail\FestivalNotificationMail;
use App\Models\CompetitionRegistration;
use App\Models\CompetitionSubmissionAnswer;
use App\Services\CompetitionSubmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class CompetitionSubmissionController extends Controller
{
    /**
     * Menampilkan halaman pengumpulan karya milik peserta.
     */
    public function create(
        CompetitionRegistration $registration
    ): View {
        // Pastikan pendaftaran benar-benar milik akun yang sedang login.
        abort_unless(
            (int) $registration->user_id === (int) auth()->id(),
            403
        );

        // Hanya pendaftaran yang disetujui yang boleh mengakses pengumpulan karya.
        abort_unless(
            $registration->verification_status === 'approved',
            403,
            'Pendaftaranmu belum disetujui.'
        );

        $registration->load('competition.submissionSetting');

        $setting = $registration->competition->submissionSetting;

        abort_unless(
            $setting,
            404,
            'Pengaturan pengumpulan karya belum tersedia.'
        );

        // Ambil field aktif sesuai konfigurasi admin.
        $fields = $setting->fields()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // Ambil seluruh riwayat dan jawaban versi terakhir.
        $submission = $registration->submission()
            ->with([
                'versions.answers',
                'latestVersionRecord.answers',
            ])
            ->first();

        $latestAnswers = $submission?->latestVersionRecord?->answers
            ->keyBy('field_key') ?? collect();

        // Pengiriman hanya aktif jika jadwal terbuka dan revisi diizinkan.
        $canSubmit = $setting->isSubmissionOpen()
            && (! $submission || $setting->allow_revisions);

        return view('public.pendaftaran.submission', compact(
            'registration',
            'setting',
            'fields',
            'submission',
            'latestAnswers',
            'canSubmit'
        ));
    }

    /**
     * Menyimpan pengumpulan pertama atau revisi karya.
     */
    public function store(
        Request $request,
        CompetitionRegistration $registration,
        CompetitionSubmissionService $service
    ): RedirectResponse {
        // Cegah peserta mengirim karya menggunakan pendaftaran orang lain.
        abort_unless(
            (int) $registration->user_id === (int) auth()->id(),
            403
        );

        // Hanya peserta yang sudah disetujui yang boleh mengirim karya.
        abort_unless(
            $registration->verification_status === 'approved',
            403,
            'Pendaftaranmu belum disetujui.'
        );

        $registration->load('competition.submissionSetting');

        $setting = $registration->competition->submissionSetting;

        abort_unless(
            $setting,
            404,
            'Pengaturan pengumpulan karya belum tersedia.'
        );

        // Validasi catatan peserta. Validasi field dinamis dilakukan oleh service.
        $validated = $request->validate([
            'participant_note' => ['nullable', 'string', 'max:2000'],
        ]);

        // Ambil jawaban teks dari input biasa.
        $answers = $request->input('answers', []);

        // Pastikan struktur jawaban teks berbentuk array.
        if (! is_array($answers)) {
            throw ValidationException::withMessages([
                'answers' => 'Format jawaban pengumpulan karya tidak valid.',
            ]);
        }

        // Ambil file upload secara terpisah dari input teks.
        $uploadedFiles = $request->file('answers', []);

        // Pastikan struktur file upload juga berbentuk array.
        if (! is_array($uploadedFiles)) {
            throw ValidationException::withMessages([
                'answers' => 'Format file pengumpulan karya tidak valid.',
            ]);
        }

        // Gabungkan jawaban teks dan file berdasarkan field_key.
        // Jika sebuah field memiliki file baru, file tersebut menggantikan nilai input biasa.
        $answers = array_replace($answers, $uploadedFiles);

        // Service menangani validasi field dinamis, jadwal, revisi,
        // penyimpanan file, dan pembuatan snapshot versi.
        $version = $service->submit(
            $registration,
            $setting,
            $answers,
            $validated['participant_note'] ?? null
        );

        // Muat data peserta dan kompetisi untuk kebutuhan email.
        $registration->loadMissing([
            'user',
            'competition',
        ]);

        $participant = $registration->user;
        $competitionName = $registration->competition->name;
        $participantName = $participant?->name ?? 'Peserta';
        $registrationCode = $registration->registration_code;
        $versionNumber = $version->version_number;

        // Versi pertama merupakan pengumpulan awal, versi berikutnya merupakan revisi.
        $isRevision = $versionNumber > 1;

        $submissionType = $isRevision
            ? 'revisi karya'
            : 'pengumpulan karya';

        $participantSubject = $isRevision
            ? 'Revisi Karya Berhasil Dikirim - FEST.TECH'
            : 'Pengumpulan Karya Berhasil - FEST.TECH';

        $participantHeading = $isRevision
            ? 'Revisi Karya Berhasil Dikirim!'
            : 'Karya Berhasil Dikirim!';

        $participantMessage = $isRevision
            ? "Halo {$participantName},\n\nRevisi karya kamu untuk kompetisi {$competitionName} dalam Festival Teknologi UNUSIA telah berhasil kami terima.\n\nRevisi tersebut tercatat sebagai versi {$versionNumber}.\n\nSilakan pantau riwayat pengumpulan karya melalui halaman pengumpulan karya kamu."
            : "Halo {$participantName},\n\nTerima kasih telah mengumpulkan karya untuk kompetisi {$competitionName} dalam Festival Teknologi UNUSIA.\n\nKarya kamu telah berhasil kami terima dan tercatat sebagai versi pertama.\n\nSilakan pantau informasi selanjutnya melalui halaman pengumpulan karya kamu.";

        $participantPreheader = $isRevision
            ? 'Revisi karya kamu berhasil diterima oleh sistem FEST.TECH.'
            : 'Pengumpulan karya kamu berhasil diterima oleh sistem FEST.TECH.';

        // Kirim notifikasi peserta melalui database queue.
        if (
            $participant
            && filter_var($participant->email, FILTER_VALIDATE_EMAIL)
        ) {
            try {
                Mail::to($participant->email)->queue(
                    new FestivalNotificationMail(
                        heading: $participantHeading,
                        messageText: $participantMessage,
                        emailSubject: $participantSubject,
                        preheader: $participantPreheader,
                        statusLabel: $isRevision
                            ? 'REVISI BERHASIL DITERIMA'
                            : 'KARYA BERHASIL DITERIMA',
                        statusColor: '#dcfce7',
                        actionUrl: route(
                            'pendaftaran.submission.create',
                            $registration
                        ),
                        actionLabel: 'Lihat Pengumpulan Karya',
                        additional: "Kode registrasi: {$registrationCode}\nVersi karya: {$versionNumber}"
                    )
                );
            } catch (Throwable $exception) {
                // Kegagalan antrean email tidak membatalkan submission yang sudah tersimpan.
                Log::warning('Email pengumpulan karya kepada peserta gagal dimasukkan ke antrean.', [
                    'registration_id' => $registration->id,
                    'version_number' => $versionNumber,
                    'recipient' => $participant->email,
                    'error' => $exception->getMessage(),
                ]);
            }
        } else {
            Log::warning('Email pengumpulan karya tidak dikirim karena email peserta tidak valid.', [
                'registration_id' => $registration->id,
                'version_number' => $versionNumber,
            ]);
        }

        // Ambil alamat email admin resmi dari konfigurasi aplikasi.
        $adminEmail = config('mail.admin.address');

        // Kirim pemberitahuan kepada admin jika alamat email tersedia dan valid.
        if (
            is_string($adminEmail)
            && filter_var($adminEmail, FILTER_VALIDATE_EMAIL)
        ) {
            $adminSubject = $isRevision
                ? 'Revisi Karya Peserta Masuk - FEST.TECH'
                : 'Pengumpulan Karya Peserta Baru - FEST.TECH';

            $adminHeading = $isRevision
                ? 'Ada Revisi Karya Peserta'
                : 'Ada Pengumpulan Karya Baru';

            $adminMessage = "Halo Admin,\n\nPeserta telah mengirimkan {$submissionType} untuk kompetisi {$competitionName}.\n\nNama peserta: {$participantName}\nKode registrasi: {$registrationCode}\nKompetisi: {$competitionName}\nVersi karya: {$versionNumber}\n\nSilakan periksa pengumpulan karya melalui dashboard admin FEST.TECH.";

            try {
                Mail::to($adminEmail)->queue(
                    new FestivalNotificationMail(
                        heading: $adminHeading,
                        messageText: $adminMessage,
                        emailSubject: $adminSubject,
                        preheader: 'Terdapat pengumpulan karya yang perlu diperiksa.',
                        statusLabel: 'PERLU DIPERIKSA',
                        statusColor: '#fef3c7',
                        additional: "Kode registrasi: {$registrationCode}\nVersi karya: {$versionNumber}"
                    )
                );
            } catch (Throwable $exception) {
                // Submission tetap berhasil meskipun antrean email admin gagal.
                Log::warning('Email notifikasi pengumpulan karya kepada admin gagal dimasukkan ke antrean.', [
                    'registration_id' => $registration->id,
                    'version_number' => $versionNumber,
                    'recipient' => $adminEmail,
                    'error' => $exception->getMessage(),
                ]);
            }
        } else {
            Log::warning('Email notifikasi pengumpulan karya admin tidak dikirim karena alamat email admin tidak valid.', [
                'registration_id' => $registration->id,
                'version_number' => $versionNumber,
            ]);
        }

        return redirect()
            ->route('pendaftaran.submission.create', $registration)
            ->with(
                'success',
                "Karya berhasil dikirim sebagai versi {$version->version_number}."
            );
    }

    /**
     * Mengunduh file karya secara privat.
     */
    public function download(
        CompetitionRegistration $registration,
        CompetitionSubmissionAnswer $answer
    ): StreamedResponse {
        // Peserta hanya boleh mengunduh file dari pendaftarannya sendiri.
        abort_unless(
            (int) $registration->user_id === (int) auth()->id(),
            403
        );

        // Pastikan jawaban benar-benar bagian dari submission pendaftaran ini.
        $answer = CompetitionSubmissionAnswer::query()
            ->whereKey($answer->id)
            ->whereHas('version.submission', function ($query) use ($registration) {
                $query->where('registration_id', $registration->id);
            })
            ->firstOrFail();

        // Pastikan jawaban memang berupa file dan memiliki lokasi penyimpanan.
        abort_unless(
            $answer->field_type === 'file'
            && filled($answer->stored_file_path),
            404
        );

        // File disimpan di disk lokal agar tidak dapat diakses langsung secara publik.
        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($answer->stored_file_path),
            404
        );

        return $disk->download(
            $answer->stored_file_path,
            $answer->original_file_name ?: 'file-karya'
        );
    }
}
