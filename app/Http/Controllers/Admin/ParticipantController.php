<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ParticipantsExport;
use App\Http\Controllers\Controller;
use App\Mail\FestivalNotificationMail;
use App\Models\Competition;
use App\Models\CompetitionRegistration;
use App\Models\CompetitionRegistrationAnswer;
use App\Models\RegistrationSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class ParticipantController extends Controller
{
    /**
     * Menampilkan seluruh pendaftaran peserta.
     */
    public function index(Request $request)
    {
        $competitions = Competition::orderBy('name')->get();

        $registrationsQuery = CompetitionRegistration::with([
            'user',
            'competition',
            'members',
            'submissions',
        ])->latest('registered_at');

        // Filter berdasarkan kompetisi.
        if ($request->filled('competition_id')) {
            $registrationsQuery->where(
                'competition_id',
                $request->competition_id
            );
        }

        // Filter berdasarkan status verifikasi.
        if ($request->filled('verification_status')) {
            $registrationsQuery->where(
                'verification_status',
                $request->verification_status
            );
        }

        // Pencarian berdasarkan kode, tim, nama, atau email.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $registrationsQuery->where(function ($query) use ($search) {
                $query->where('registration_code', 'like', "%{$search}%")
                    ->orWhere('team_name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Halaman admin hanya menampilkan 15 data per halaman.
        $registrations = $registrationsQuery
            ->paginate(15)
            ->withQueryString();

        return view('admin.participants.index', compact(
            'competitions',
            'registrations'
        ));
    }

    /**
     * Mengekspor seluruh peserta ke file Excel.
     * Filter export mengikuti filter pada halaman daftar peserta.
     */
    public function export(Request $request)
    {
        // Ambil hanya parameter filter yang memang digunakan.
        $filters = $request->only([
            'search',
            'competition_id',
            'verification_status',
        ]);

        // Nama file menggunakan tanggal dan waktu export.
        $filename = 'data-peserta-festival-' . now()->format('Y-m-d_H-i-s') . '.xlsx';

        // Download seluruh hasil filter tanpa batas pagination.
        return Excel::download(
            new ParticipantsExport($filters),
            $filename
        );
    }

    /**
     * Menampilkan detail pendaftaran peserta.
     */
    public function show(CompetitionRegistration $registration)
    {
        $registration->load([
            'user',
            'competition.paymentSetting',
            'members' => fn ($query) => $query->orderBy('sort_order'),
            'answers.formField',
            'submissions.reviewer',
        ]);

        return view('admin.participants.show', compact('registration'));
    }

    /**
     * Membuka bukti pembayaran dari penyimpanan privat.
     */
    public function proof(RegistrationSubmission $submission)
    {
        abort_unless(
            $submission->payment_proof_path,
            404,
            'Bukti pembayaran tidak tersedia.'
        );

        abort_unless(
            str_starts_with(
                $submission->payment_proof_path,
                'registration-proofs/'
            ),
            404,
            'Lokasi bukti pembayaran tidak valid.'
        );

        abort_unless(
            Storage::disk('local')->exists($submission->payment_proof_path),
            404,
            'File bukti pembayaran tidak ditemukan.'
        );

        return Storage::disk('local')->response(
            $submission->payment_proof_path,
            null,
            [
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ],
            'inline'
        );
    }

    /**
     * Menampilkan preview file jawaban pendaftaran peserta.
     *
     * Preview hanya diperbolehkan untuk PDF dan gambar.
     * File lain harus diunduh melalui method downloadAnswer().
     */
    public function previewAnswer(
        CompetitionRegistration $registration,
        CompetitionRegistrationAnswer $answer
    ) {
        // Validasi kepemilikan jawaban dan keberadaan file.
        $path = $this->getRegistrationAnswerFilePath(
            $registration,
            $answer
        );

        // Format yang diperbolehkan untuk ditampilkan langsung di browser.
        $allowedPreviewTypes = [
            'pdf' => 'application/pdf',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
        ];

        // Ambil ekstensi file.
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        // Tolak format yang tidak aman atau tidak didukung untuk preview.
        abort_unless(
            array_key_exists($extension, $allowedPreviewTypes),
            415,
            'Format file ini tidak mendukung preview. Silakan unduh file.'
        );

        // Deteksi MIME type berdasarkan isi file yang tersimpan.
        $mimeType = Storage::disk('local')->mimeType($path);

        // Pastikan MIME type sesuai dengan ekstensi file.
        abort_unless(
            $mimeType === $allowedPreviewTypes[$extension],
            415,
            'Tipe file tidak sesuai dengan format yang diizinkan.'
        );

        // Tampilkan file secara inline tanpa membuka akses publik.
        return Storage::disk('local')->response(
            $path,
            null,
            [
                'Content-Type' => $mimeType,
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
                'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; sandbox",
            ],
            'inline'
        );
    }

    /**
     * Mengunduh file jawaban pendaftaran peserta.
     *
     * Seluruh format file yang diizinkan pada form builder
     * dapat diunduh melalui endpoint ini.
     */
    public function downloadAnswer(
        CompetitionRegistration $registration,
        CompetitionRegistrationAnswer $answer
    ) {
        // Validasi kepemilikan jawaban dan keberadaan file.
        $path = $this->getRegistrationAnswerFilePath(
            $registration,
            $answer
        );

        // Ambil nama asli file dari database.
        $filename = $answer->original_filename;

        // Gunakan nama file dari path sebagai fallback untuk data lama.
        if (! is_string($filename) || trim($filename) === '') {
            $filename = basename($path);
        }

        // Hilangkan separator path agar nama unduhan tidak memuat direktori.
        $filename = basename(str_replace('\\', '/', $filename));

        // Hilangkan karakter kontrol yang tidak diperlukan.
        $filename = preg_replace('/[\x00-\x1F\x7F]/u', '', $filename);

        // Pastikan nama file unduhan tidak kosong.
        if (! is_string($filename) || trim($filename) === '') {
            $filename = basename($path);
        }

        // Kirim file sebagai attachment, bukan file publik.
        return Storage::disk('local')->download(
            $path,
            $filename,
            [
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ]
        );
    }

    /**
     * Memvalidasi file jawaban pendaftaran.
     *
     * Pemeriksaan meliputi:
     * - Jawaban harus milik pendaftaran yang sedang dibuka.
     * - Field formulir harus bertipe file.
     * - Path harus sesuai folder penyimpanan pendaftaran tersebut.
     * - Path tidak boleh mengandung traversal.
     * - File harus benar-benar tersedia di private storage.
     *
     * Method ini digunakan bersama oleh preview dan download.
     */
    private function getRegistrationAnswerFilePath(
        CompetitionRegistration $registration,
        CompetitionRegistrationAnswer $answer
    ): string {
        // Pastikan jawaban benar-benar milik pendaftaran yang diminta.
        abort_unless(
            (int) $answer->registration_id === (int) $registration->id,
            404,
            'Jawaban file tidak ditemukan pada pendaftaran ini.'
        );

        // Pastikan relasi field tersedia dan jenis field adalah file.
        $answer->loadMissing('formField');

        abort_unless(
            $answer->formField
            && $answer->formField->type === 'file',
            404,
            'Jawaban ini bukan merupakan file upload.'
        );

        // Path file yang tersimpan di database.
        $path = $answer->answer;

        abort_unless(
            is_string($path) && $path !== '',
            404,
            'Lokasi file tidak tersedia.'
        );

        // Folder harus sesuai ID kompetisi dan ID pendaftaran.
        $expectedDirectory = sprintf(
            'registration-uploads/%s/%s/',
            $registration->competition_id,
            $registration->id
        );

        // Tolak path yang tidak sesuai dengan folder pendaftaran.
        abort_unless(
            str_starts_with($path, $expectedDirectory),
            404,
            'Lokasi file tidak sesuai dengan pendaftaran peserta.'
        );

        // Cegah path traversal dan separator yang tidak diharapkan.
        abort_unless(
            ! str_contains($path, '..')
            && ! str_contains($path, '\\')
            && ! str_contains($path, "\0"),
            404,
            'Lokasi file tidak valid.'
        );

        // Pastikan file benar-benar ada pada private local storage.
        abort_unless(
            Storage::disk('local')->exists($path),
            404,
            'File tidak ditemukan di penyimpanan.'
        );

        return $path;
    }

    /**
     * Mengambil pengajuan terbaru secara konsisten.
     */
    private function getLatestSubmission(CompetitionRegistration $registration)
    {
        return $registration->submissions()
            ->reorder()
            ->orderByDesc('submission_number')
            ->lockForUpdate()
            ->first();
    }

    /**
     * Menyetujui pendaftaran peserta.
     */
    public function approve(CompetitionRegistration $registration)
    {
        DB::transaction(function () use ($registration) {

            // 1. Kunci kompetisi terlebih dahulu.
            // Urutan ini harus konsisten dengan proses pendaftaran peserta.
            $competition = Competition::query()
                ->whereKey($registration->competition_id)
                ->lockForUpdate()
                ->firstOrFail();

            // 2. Kunci pendaftaran peserta.
            $lockedRegistration = CompetitionRegistration::query()
                ->whereKey($registration->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRegistration->competition_id !== $competition->id) {
                throw ValidationException::withMessages([
                    'verification' => 'Kompetisi pendaftaran tidak valid.',
                ]);
            }

            if ($lockedRegistration->verification_status === 'approved') {
                throw ValidationException::withMessages([
                    'verification' => 'Pendaftaran ini sudah disetujui.',
                ]);
            }

            // 3. Hitung hanya peserta yang sudah disetujui.
            $approvedRegistrations = CompetitionRegistration::query()
                ->where('competition_id', $competition->id)
                ->where('verification_status', 'approved')
                ->count();

            // 4. Periksa kuota sebelum menyetujui peserta.
            // Kuota null berarti tidak dibatasi.
            if (
                $competition->quota !== null
                && $approvedRegistrations >= $competition->quota
            ) {
                throw ValidationException::withMessages([
                    'verification' => 'Kuota kompetisi sudah penuh. Tambahkan kuota terlebih dahulu sebelum menyetujui peserta baru.',
                ]);
            }

            // 5. Ambil konfigurasi pembayaran kompetisi.
            $competition->load('paymentSetting');

            $paymentSetting = $competition->paymentSetting;
            $paymentRequired = $paymentSetting?->is_payment_required ?? false;

            $latestSubmission = $this->getLatestSubmission(
                $lockedRegistration
            );

            if ($paymentRequired) {
                if (
                    ! $latestSubmission
                    || $latestSubmission->status !== 'pending'
                ) {
                    throw ValidationException::withMessages([
                        'verification' => 'Tidak ada pengajuan pembayaran yang menunggu pemeriksaan.',
                    ]);
                }

                if (! $latestSubmission->payment_proof_path) {
                    throw ValidationException::withMessages([
                        'verification' => 'Bukti pembayaran belum tersedia.',
                    ]);
                }

                $latestSubmission->update([
                    'status' => 'approved',
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => now(),
                    'rejection_reason' => null,
                ]);
            } else {
                if (! $latestSubmission) {
                    $lockedRegistration->submissions()->create([
                        'submission_number' => 1,
                        'status' => 'approved',
                        'reviewed_by' => auth()->id(),
                        'reviewed_at' => now(),
                    ]);
                } else {
                    if ($latestSubmission->status !== 'pending') {
                        throw ValidationException::withMessages([
                            'verification' => 'Tidak ada pengajuan yang menunggu pemeriksaan.',
                        ]);
                    }

                    $latestSubmission->update([
                        'status' => 'approved',
                        'reviewed_by' => auth()->id(),
                        'reviewed_at' => now(),
                        'rejection_reason' => null,
                    ]);
                }
            }

            // 6. Setujui pendaftaran peserta.
            $lockedRegistration->update([
                'verification_status' => 'approved',
            ]);
        });

        // Kirim email setelah transaksi berhasil.
        $this->sendApprovalNotification($registration);

        return redirect()
            ->route('admin.participants.show', $registration)
            ->with('success', 'Pendaftaran peserta berhasil disetujui.');
    }

    /**
     * Menolak pendaftaran peserta dengan alasan wajib.
     */
    public function reject(
        Request $request,
        CompetitionRegistration $registration
    ) {
        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
            'rejection_reason.min' => 'Alasan penolakan minimal 5 karakter.',
            'rejection_reason.max' => 'Alasan penolakan maksimal 2000 karakter.',
        ]);

        DB::transaction(function () use ($registration, $validated) {
            $lockedRegistration = CompetitionRegistration::whereKey(
                $registration->id
            )->lockForUpdate()->firstOrFail();

            if ($lockedRegistration->verification_status === 'approved') {
                throw ValidationException::withMessages([
                    'verification' => 'Pendaftaran yang sudah disetujui tidak dapat ditolak.',
                ]);
            }

            $latestSubmission = $this->getLatestSubmission(
                $lockedRegistration
            );

            if ($latestSubmission && $latestSubmission->status !== 'pending') {
                throw ValidationException::withMessages([
                    'verification' => 'Pengajuan terbaru tidak sedang menunggu pemeriksaan.',
                ]);
            }

            if (! $latestSubmission) {
                $lockedRegistration->submissions()->create([
                    'submission_number' => 1,
                    'status' => 'rejected',
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => now(),
                    'rejection_reason' => $validated['rejection_reason'],
                ]);
            } else {
                $latestSubmission->update([
                    'status' => 'rejected',
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => now(),
                    'rejection_reason' => $validated['rejection_reason'],
                ]);
            }

            $lockedRegistration->update([
                'verification_status' => 'rejected',
            ]);
        });

        // Kirim email setelah transaksi berhasil.
        $this->sendRejectionNotification(
            $registration,
            $validated['rejection_reason']
        );

        return redirect()
            ->route('admin.participants.show', $registration)
            ->with('success', 'Pengajuan berhasil ditolak. Alasan penolakan telah disimpan dan notifikasi telah diproses.');
    }

    /**
     * Mengirim email pemberitahuan ketika pendaftaran disetujui.
     */
    private function sendApprovalNotification(
        CompetitionRegistration $registration
    ): void {
        try {
            $registration->load([
                'user',
                'competition',
            ]);

            $participant = $registration->user;

            if (! $participant || ! filter_var(
                $participant->email,
                FILTER_VALIDATE_EMAIL
            )) {
                Log::warning('Email persetujuan tidak dikirim karena email peserta tidak valid.', [
                    'registration_id' => $registration->id,
                ]);

                return;
            }

            $participantName = $participant->name;
            $competitionName = $registration->competition->name;
            $registrationCode = $registration->registration_code;

            $subject = 'Pendaftaran Disetujui - FEST.TECH';

            $message = "Halo {$participantName},\n\nSelamat! Pendaftaran kamu pada kompetisi {$competitionName} dalam Festival Teknologi UNUSIA telah DISETUJUI oleh panitia.\n\nKode registrasi: {$registrationCode}\n\nTerima kasih telah berpartisipasi. Silakan pantau informasi selanjutnya melalui halaman status pendaftaran kamu.";

            Mail::to($participant->email)->send(
                new FestivalNotificationMail(
                    heading: 'Pendaftaran Kamu Disetujui!',
                    messageText: $message,
                    emailSubject: $subject,
                    preheader: 'Selamat! Pendaftaran kompetisi kamu telah disetujui.',
                    statusLabel: 'PENDAFTARAN DISETUJUI',
                    statusColor: '#dcfce7',
                    actionUrl: route('pendaftaran.status', $registration),
                    actionLabel: 'Lihat Status Pendaftaran',
                    additional: "Kode registrasi: {$registrationCode}"
                )
            );

            Log::info('Email persetujuan pendaftaran berhasil dikirim.', [
                'registration_id' => $registration->id,
                'recipient' => $participant->email,
            ]);

        } catch (Throwable $exception) {
            Log::error('Email persetujuan pendaftaran gagal dikirim.', [
                'registration_id' => $registration->id,
                'error' => $exception->getMessage(),
            ]);
        }
    }

    /**
     * Mengirim email pemberitahuan ketika pendaftaran ditolak.
     */
    private function sendRejectionNotification(
        CompetitionRegistration $registration,
        string $rejectionReason
    ): void {
        try {
            $registration->load([
                'user',
                'competition',
            ]);

            $participant = $registration->user;

            if (! $participant || ! filter_var(
                $participant->email,
                FILTER_VALIDATE_EMAIL
            )) {
                Log::warning('Email penolakan tidak dikirim karena email peserta tidak valid.', [
                    'registration_id' => $registration->id,
                ]);

                return;
            }

            $participantName = $participant->name;
            $competitionName = $registration->competition->name;
            $registrationCode = $registration->registration_code;

            $subject = 'Informasi Penolakan Pendaftaran - FEST.TECH';

            $message = "Halo {$participantName},\n\nMohon maaf, pendaftaran kamu pada kompetisi {$competitionName} dalam Festival Teknologi UNUSIA belum dapat disetujui oleh panitia.\n\nKode registrasi: {$registrationCode}\n\nAlasan penolakan:\n{$rejectionReason}\n\nSilakan perbaiki hal yang disebutkan di atas dan ajukan ulang pendaftaran melalui halaman status pendaftaran kamu.";

            Mail::to($participant->email)->send(
                new FestivalNotificationMail(
                    heading: 'Pendaftaran Belum Disetujui',
                    messageText: $message,
                    emailSubject: $subject,
                    preheader: 'Terdapat informasi dari panitia mengenai pendaftaran kamu.',
                    statusLabel: 'PENDAFTARAN DITOLAK',
                    statusColor: '#fee2e2',
                    actionUrl: route('pendaftaran.status', $registration),
                    actionLabel: 'Lihat Detail dan Ajukan Ulang',
                    additional: "Kode registrasi: {$registrationCode}"
                )
            );

            Log::info('Email penolakan pendaftaran berhasil dikirim.', [
                'registration_id' => $registration->id,
                'recipient' => $participant->email,
            ]);

        } catch (Throwable $exception) {
            Log::error('Email penolakan pendaftaran gagal dikirim.', [
                'registration_id' => $registration->id,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
