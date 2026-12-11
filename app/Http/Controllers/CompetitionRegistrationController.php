<?php

namespace App\Http\Controllers;

use App\Mail\FestivalNotificationMail;
use App\Models\Competition;
use App\Models\CompetitionRegistration;
use App\Models\RegistrationSubmission;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class CompetitionRegistrationController extends Controller
{
    /**
     * Menampilkan formulir pendaftaran kompetisi.
     */
    public function create(string $slug)
    {
        $competition = Competition::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        if (! $competition->isRegistrationOpen()) {
            return redirect()
                ->route('kompetisi.show', $competition->slug)
                ->with('error', 'Pendaftaran kompetisi belum dibuka atau sudah ditutup.');
        }

        $alreadyRegistered = CompetitionRegistration::query()
            ->where('user_id', auth()->id())
            ->where('competition_id', $competition->id)
            ->exists();

        if ($alreadyRegistered) {
            return redirect()
                ->route('kompetisi.show', $competition->slug)
                ->with('error', 'Kamu sudah terdaftar pada kompetisi ini.');
        }

        // Hanya peserta yang sudah disetujui yang menggunakan kuota.
        $totalRegistrations = CompetitionRegistration::query()
            ->where('competition_id', $competition->id)
            ->where('verification_status', 'approved')
            ->count();

        if (
            $competition->quota !== null
            && $totalRegistrations >= $competition->quota
        ) {
            return redirect()
                ->route('kompetisi.show', $competition->slug)
                ->with('error', 'Mohon maaf, kuota kompetisi sudah penuh.');
        }

        $formFields = $competition->formFields()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $paymentSetting = $competition->paymentSetting()
            ->with([
                'paymentMethods' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('sort_order');
                },
            ])
            ->first();

        $requiresPayment = (bool) (
            $paymentSetting?->is_payment_required ?? false
        );

        if (
            $requiresPayment
            && (! $paymentSetting || $paymentSetting->paymentMethods->isEmpty())
        ) {
            return redirect()
                ->route('kompetisi.show', $competition->slug)
                ->with(
                    'error',
                    'Metode pembayaran belum tersedia. Silakan hubungi panitia.'
                );
        }

        return view('public.kompetisi.register', compact(
            'competition',
            'formFields',
            'paymentSetting',
            'requiresPayment'
        ));
    }

    /**
     * Memproses pendaftaran kompetisi pertama kali.
     */
    public function store(Request $request, string $slug)
    {
        $storedProofPath = null;

        // Menampung semua path file formulir yang sudah berhasil diunggah.
        // Path ini digunakan untuk membersihkan file jika transaksi gagal.
        $storedAnswerPaths = [];

        try {
            $competition = Competition::query()
                ->where('slug', $slug)
                ->where('is_active', true)
                ->firstOrFail();

            if (! $competition->isRegistrationOpen()) {
                return redirect()
                    ->route('kompetisi.show', $competition->slug)
                    ->with('error', 'Pendaftaran kompetisi sudah ditutup.');
            }

            $alreadyRegistered = CompetitionRegistration::query()
                ->where('user_id', auth()->id())
                ->where('competition_id', $competition->id)
                ->exists();

            if ($alreadyRegistered) {
                return redirect()
                    ->route('kompetisi.show', $competition->slug)
                    ->with('error', 'Kamu sudah terdaftar pada kompetisi ini.');
            }

            $paymentSetting = $competition->paymentSetting()
                ->with([
                    'paymentMethods' => function ($query) {
                        $query->where('is_active', true)
                            ->orderBy('sort_order');
                    },
                ])
                ->first();

            $requiresPayment = (bool) (
                $paymentSetting?->is_payment_required ?? false
            );

            if (
                $requiresPayment
                && (! $paymentSetting || $paymentSetting->paymentMethods->isEmpty())
            ) {
                return back()
                    ->withInput()
                    ->with('error', 'Metode pembayaran belum tersedia.');
            }

            $formFields = $competition->formFields()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            /*
             * Aturan validasi dasar.
             */
            $rules = [
                'answers' => ['sometimes', 'array'],
                'registration_agreement' => ['accepted'],
                'payment_description' => ['nullable', 'string', 'max:2000'],
            ];

            $messages = [
                'registration_agreement.accepted' => 'Kamu wajib menyetujui ketentuan pendaftaran.',

                'team_name.required' => 'Nama tim wajib diisi.',
                'team_name.string' => 'Nama tim harus berupa teks.',
                'team_name.max' => 'Nama tim maksimal 255 karakter.',

                'members.required' => 'Anggota tim wajib diisi.',
                'members.array' => 'Format anggota tim tidak valid.',
                'members.min' => 'Jumlah anggota tim belum memenuhi batas minimum.',
                'members.max' => 'Jumlah anggota tim melebihi batas maksimum.',
                'members.*.required' => 'Nama anggota tim wajib diisi.',
                'members.*.string' => 'Nama anggota harus berupa teks.',
                'members.*.max' => 'Nama anggota maksimal 255 karakter.',

                'payment_proof.required' => 'Bukti pembayaran wajib diunggah.',
                'payment_proof.file' => 'Bukti pembayaran harus berupa file.',
                'payment_proof.mimes' => 'Format bukti pembayaran harus JPG, JPEG, PNG, WEBP, atau PDF.',
                'payment_proof.max' => 'Ukuran bukti pembayaran maksimal 5 MB.',

                'payment_description.string' => 'Keterangan pembayaran harus berupa teks.',
                'payment_description.max' => 'Keterangan pembayaran maksimal 2000 karakter.',
            ];

            $attributes = [
                'registration_agreement' => 'persetujuan pendaftaran',
                'team_name' => 'nama tim',
                'members' => 'anggota tim',
                'payment_proof' => 'bukti pembayaran',
                'payment_description' => 'keterangan pembayaran',
            ];

            /*
             * Validasi berdasarkan jenis kompetisi.
             *
             * Ketua dihitung sebagai satu anggota.
             * Karena itu, jumlah anggota tambahan dikurangi satu.
             */
            if ($competition->type === 'team') {
                $minimumAdditionalMembers = max(
                    0,
                    (int) $competition->min_team_members - 1
                );

                $maximumAdditionalMembers = max(
                    0,
                    (int) $competition->max_team_members - 1
                );

                $rules['team_name'] = [
                    'required',
                    'string',
                    'max:255',
                ];

                if ($minimumAdditionalMembers > 0) {
                    $rules['members'] = [
                        'required',
                        'array',
                        'min:' . $minimumAdditionalMembers,
                        'max:' . $maximumAdditionalMembers,
                    ];
                } else {
                    $rules['members'] = [
                        'sometimes',
                        'array',
                        'max:' . $maximumAdditionalMembers,
                    ];
                }

                $rules['members.*'] = [
                    'required',
                    'string',
                    'max:255',
                ];
            } else {
                // Kompetisi individu tidak menerima data tim.
                $rules['team_name'] = ['nullable', 'prohibited'];
                $rules['members'] = ['nullable', 'prohibited'];
            }

            /*
             * Ambil ID field formulir yang masih aktif.
             * Peserta tidak boleh mengirim jawaban untuk field lain.
             */
            $allowedFieldIds = $formFields
                ->pluck('id')
                ->map(fn ($id) => (string) $id)
                ->all();

            /*
             * Membuat aturan validasi untuk setiap field dinamis.
             */
            foreach ($formFields as $field) {
                $fieldName = 'answers.' . $field->id;

                $fieldOptions = is_array($field->options)
                    ? $field->options
                    : [];

                $requiredRule = $field->is_required
                    ? 'required'
                    : 'nullable';

                $fieldRules = [$requiredRule];

                switch ($field->type) {
                    case 'text':
                    case 'textarea':
                    case 'tel':
                        $fieldRules[] = 'string';
                        $fieldRules[] = 'max:10000';
                        break;

                    case 'email':
                        $fieldRules[] = 'email';
                        $fieldRules[] = 'max:255';
                        break;

                    case 'number':
                        $fieldRules[] = 'numeric';
                        break;

                    case 'url':
                        $fieldRules[] = 'url';
                        $fieldRules[] = 'max:2048';
                        break;

                    case 'date':
                        $fieldRules[] = 'date';
                        break;

                    case 'select':
                    case 'radio':
                        $fieldRules[] = 'string';
                        $fieldRules[] = Rule::in($fieldOptions);
                        break;

                    case 'checkbox':
                        $fieldRules[] = 'array';

                        if ($field->is_required) {
                            $fieldRules[] = 'min:1';
                        }

                        $rules[$fieldName . '.*'] = [
                            'required',
                            'string',
                            Rule::in($fieldOptions),
                        ];
                        break;

                    case 'file':
                        /*
                         * Ambil konfigurasi ekstensi dari field.
                         * Konfigurasi ini sebelumnya divalidasi oleh admin.
                         */
                        $allowedExtensions = is_array($field->allowed_file_types)
                            ? array_values(array_unique(array_filter(
                                array_map(
                                    fn ($extension) => strtolower(
                                        ltrim(trim((string) $extension), '.')
                                    ),
                                    $field->allowed_file_types
                                )
                            )))
                            : [];

                        $maxFileSize = max(
                            1,
                            (int) ($field->max_file_size_kb ?? 5120)
                        );

                        $fieldRules[] = 'file';

                        // Validasi tipe MIME berdasarkan ekstensi yang diizinkan.
                        if (! empty($allowedExtensions)) {
                            $fieldRules[] = 'mimes:' . implode(',', $allowedExtensions);
                            $fieldRules[] = 'extensions:' . implode(',', $allowedExtensions);
                        } else {
                            // Konfigurasi kosong tidak boleh menerima file.
                            $fieldRules[] = 'prohibited';
                        }

                        // Laravel menggunakan satuan KB untuk aturan max file.
                        $fieldRules[] = 'max:' . $maxFileSize;
                        break;

                    default:
                        $fieldRules[] = 'string';
                        $fieldRules[] = 'max:10000';
                        break;
                }

                $rules[$fieldName] = $fieldRules;

                $attributes[$fieldName] = $field->label;
                $attributes[$fieldName . '.*'] = $field->label;
            }

            /*
             * Ambil jawaban teks dan file.
             *
             * Request::input() tidak mengambil UploadedFile.
             * Karena itu, kita gabungkan input biasa dengan allFiles().
             */
            $submittedAnswers = $request->input('answers', []);
            $submittedAnswerFiles = $request->allFiles()['answers'] ?? [];

            if (
                ! is_array($submittedAnswers)
                || ! is_array($submittedAnswerFiles)
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'answers' => 'Format jawaban formulir tidak valid.',
                    ]);
            }

            $submittedAnswerIds = array_unique(array_merge(
                array_map('strval', array_keys($submittedAnswers)),
                array_map('strval', array_keys($submittedAnswerFiles))
            ));

            /*
             * Tolak jawaban dengan ID field yang tidak terdaftar
             * pada formulir aktif kompetisi.
             */
            $unexpectedFieldIds = array_diff(
                $submittedAnswerIds,
                $allowedFieldIds
            );

            if (count($unexpectedFieldIds) > 0) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'answers' => 'Terdapat jawaban formulir yang tidak valid.',
                    ]);
            }

            /*
             * Validasi pembayaran.
             */
            if ($requiresPayment) {
                $rules['payment_proof'] = [
                    'required',
                    'file',
                    'mimes:jpg,jpeg,png,webp,pdf',
                    'max:5120',
                ];
            } else {
                $rules['payment_proof'] = ['prohibited'];
                $rules['payment_description'] = ['prohibited'];
            }

            /*
             * Jalankan seluruh validasi.
             */
            $validator = Validator::make(
                $request->all(),
                $rules,
                $messages,
                $attributes
            );

            if ($validator->fails()) {
                return back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('error', 'Periksa kembali data pendaftaran kamu.');
            }

            $validated = $validator->validated();

            /*
             * Upload bukti pembayaran setelah validasi berhasil.
             */
            if ($requiresPayment) {
                $storedProofPath = $request->file('payment_proof')
                    ->store('registration-proofs', 'local');

                if (! $storedProofPath) {
                    throw new RuntimeException(
                        'Gagal menyimpan bukti pembayaran.'
                    );
                }
            }

            /*
             * Simpan pendaftaran dalam transaksi database.
             *
             * Penguncian kompetisi digunakan untuk mencegah
             * pendaftaran melewati kuota secara bersamaan.
             */
            $registration = DB::transaction(function () use (
                $competition,
                $validated,
                $formFields,
                $requiresPayment,
                $storedProofPath,
                &$storedAnswerPaths
            ) {
                $lockedCompetition = Competition::query()
                    ->whereKey($competition->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Periksa ulang periode pendaftaran.
                if (! $lockedCompetition->isRegistrationOpen()) {
                    throw new RuntimeException(
                        'Pendaftaran kompetisi sudah ditutup.'
                    );
                }

                // Periksa ulang apakah peserta sudah pernah mendaftar.
                $alreadyRegistered = CompetitionRegistration::query()
                    ->where('user_id', auth()->id())
                    ->where('competition_id', $lockedCompetition->id)
                    ->exists();

                if ($alreadyRegistered) {
                    throw new RuntimeException(
                        'Kamu sudah terdaftar pada kompetisi ini.'
                    );
                }

                // Periksa ulang kuota di dalam transaksi.
                $totalRegistrations = CompetitionRegistration::query()
                    ->where('competition_id', $lockedCompetition->id)
                    ->where('verification_status', 'approved')
                    ->count();

                if (
                    $lockedCompetition->quota !== null
                    && $totalRegistrations >= $lockedCompetition->quota
                ) {
                    throw new RuntimeException(
                        'Mohon maaf, kuota kompetisi sudah penuh.'
                    );
                }

                // Buat data utama pendaftaran.
                $registration = CompetitionRegistration::create([
                    'user_id' => auth()->id(),
                    'competition_id' => $lockedCompetition->id,
                    'team_name' => $lockedCompetition->type === 'team'
                        ? $validated['team_name']
                        : null,
                    'status' => 'pending',
                    'verification_status' => 'pending',
                    'registered_at' => now(),
                ]);

                /*
                 * Simpan anggota tambahan.
                 */
                if ($lockedCompetition->type === 'team') {
                    $members = $validated['members'] ?? [];

                    foreach ($members as $index => $memberName) {
                        $registration->members()->create([
                            'name' => $memberName,
                            'sort_order' => $index + 1,
                        ]);
                    }
                }

                /*
                 * Simpan jawaban formulir dinamis.
                 */
                $answers = $validated['answers'] ?? [];

                foreach ($formFields as $field) {
                    if (! array_key_exists($field->id, $answers)) {
                        continue;
                    }

                    $answer = $answers[$field->id];

                    // Nama asli file disimpan terpisah dari path acak.
                    $originalFilename = null;

                    /*
                     * Field file:
                     * Simpan file di private local storage.
                     *
                     * File tidak disimpan di public/storage.
                     * Nama file fisik dibuat acak oleh Laravel.
                     */
                    if ($field->type === 'file') {
                        if (! $answer instanceof UploadedFile) {
                            continue;
                        }

                        /*
                         * Ambil nama asli dari file yang dikirim peserta.
                         * Normalisasi separator agar nama tidak mengandung path.
                         */
                        $clientFilename = str_replace(
                            '\\',
                            '/',
                            $answer->getClientOriginalName()
                        );

                        $originalFilename = basename($clientFilename);

                        // Hilangkan karakter kontrol yang tidak layak menjadi nama unduhan.
                        $originalFilename = preg_replace(
                            '/[\x00-\x1F\x7F]/u',
                            '',
                            $originalFilename
                        );

                        // Pastikan nama asli tidak kosong.
                        if (! is_string($originalFilename) || trim($originalFilename) === '') {
                            $originalFilename = $answer->hashName();
                        }

                        $directory = sprintf(
                            'registration-uploads/%s/%s',
                            $lockedCompetition->id,
                            $registration->id
                        );

                        $storedPath = $answer->store($directory, 'local');

                        if (! $storedPath) {
                            throw new RuntimeException(
                                'Gagal menyimpan file formulir peserta.'
                            );
                        }

                        // Catat path agar dapat dibersihkan jika transaksi gagal.
                        $storedAnswerPaths[] = $storedPath;

                        // Jawaban tetap berisi path file privat.
                        $answer = $storedPath;
                    }

                    // Jawaban checkbox disimpan sebagai JSON.
                    if ($field->type === 'checkbox') {
                        $answer = json_encode(
                            $answer,
                            JSON_UNESCAPED_UNICODE
                        );
                    }

                    // Simpan path file dan nama asli pada kolom terpisah.
                    $registration->answers()->create([
                        'form_field_id' => $field->id,
                        'answer' => $answer,
                        'original_filename' => $originalFilename,
                    ]);
                }

                /*
                 * Simpan bukti pembayaran jika kompetisi berbayar.
                 */
                if ($requiresPayment) {
                    RegistrationSubmission::create([
                        'registration_id' => $registration->id,
                        'submission_number' => 1,
                        'payment_proof_path' => $storedProofPath,
                        'payment_description' => $validated['payment_description'] ?? null,
                        'appeal_message' => null,
                        'status' => 'pending',
                    ]);
                }

                return $registration;
            });

            /*
             * Kirim email setelah transaksi berhasil.
             * Kegagalan email tidak membatalkan pendaftaran.
             */
            $this->sendRegistrationNotifications($registration);

            return redirect()
                ->route('pendaftaran.status', $registration)
                ->with(
                    'success',
                    'Pendaftaran berhasil dikirim. Kode registrasi kamu: '
                    . $registration->registration_code
                    . '. Silakan tunggu pemeriksaan panitia.'
                );

        } catch (Throwable $exception) {
            /*
             * Hapus bukti pembayaran jika proses penyimpanan gagal.
             */
            if ($storedProofPath) {
                Storage::disk('local')->delete($storedProofPath);
            }

            /*
             * Hapus seluruh file jawaban formulir yang sudah tersimpan
             * jika transaksi pendaftaran gagal.
             */
            if (! empty($storedAnswerPaths)) {
                Storage::disk('local')->delete($storedAnswerPaths);
            }

            report($exception);

            $businessErrors = [
                'Pendaftaran kompetisi sudah ditutup.',
                'Kamu sudah terdaftar pada kompetisi ini.',
                'Mohon maaf, kuota kompetisi sudah penuh.',
            ];

            if (in_array($exception->getMessage(), $businessErrors, true)) {
                return back()
                    ->withInput()
                    ->with('error', $exception->getMessage());
            }

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Terjadi kesalahan saat menyimpan pendaftaran. Silakan coba kembali.'
                );
        }
    }

    /**
     * Menampilkan status dan riwayat pendaftaran milik peserta.
     */
    public function showStatus(CompetitionRegistration $registration)
    {
        // Peserta hanya boleh melihat pendaftaran miliknya sendiri.
        abort_unless(
            (int) $registration->user_id === (int) auth()->id(),
            403
        );

        $registration->load([
            'competition.paymentSetting',
            'members',
            'submissions.reviewer',
        ]);

        $latestSubmission = $registration->submissions->last();

        return view('public.kompetisi.status', compact(
            'registration',
            'latestSubmission'
        ));
    }

    /**
     * Memproses pengajuan ulang setelah pengajuan sebelumnya ditolak.
     */
    public function resubmit(Request $request, CompetitionRegistration $registration)
    {
        // Pastikan pendaftaran memang milik peserta yang sedang login.
        abort_unless(
            (int) $registration->user_id === (int) auth()->id(),
            403
        );

        $registration->load('competition.paymentSetting');

        $paymentSetting = $registration->competition->paymentSetting;

        $requiresPayment = (bool) (
            $paymentSetting?->is_payment_required ?? false
        );

        // Ambil pengajuan terbaru dengan menghapus urutan bawaan relasi.
        $latestSubmission = $registration->submissions()
            ->reorder()
            ->orderByDesc('submission_number')
            ->first();

        // Hanya pengajuan yang ditolak yang boleh diajukan ulang.
        if (
            $registration->verification_status !== 'rejected'
            || ! $latestSubmission
            || $latestSubmission->status !== 'rejected'
        ) {
            return redirect()
                ->route('pendaftaran.status', $registration)
                ->with('error', 'Pengajuan ini belum dapat diajukan ulang.');
        }

        $rules = [
            'appeal_message' => [
                $requiresPayment ? 'nullable' : 'required',
                'string',
                'min:5',
                'max:2000',
            ],
        ];

        $messages = [
            'appeal_message.required' => 'Pesan pengajuan ulang wajib diisi.',
            'appeal_message.min' => 'Pesan pengajuan ulang minimal 5 karakter.',
            'appeal_message.max' => 'Pesan pengajuan ulang maksimal 2000 karakter.',
            'payment_description.max' => 'Keterangan pembayaran maksimal 2000 karakter.',
            'payment_proof.required' => 'Bukti pembayaran baru wajib diunggah.',
            'payment_proof.mimes' => 'Format bukti pembayaran harus JPG, JPEG, PNG, WEBP, atau PDF.',
            'payment_proof.max' => 'Ukuran bukti pembayaran maksimal 5 MB.',
        ];

        if ($requiresPayment) {
            $rules['payment_proof'] = [
                'required',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:5120',
            ];

            $rules['payment_description'] = [
                'nullable',
                'string',
                'max:2000',
            ];
        } else {
            $rules['payment_proof'] = ['prohibited'];
            $rules['payment_description'] = ['prohibited'];
        }

        $validated = $request->validate(
            $rules,
            $messages
        );

        $storedProofPath = null;

        try {
            // Simpan bukti baru tanpa menghapus bukti pengajuan sebelumnya.
            if ($requiresPayment) {
                $storedProofPath = $request->file('payment_proof')
                    ->store('registration-proofs', 'local');

                if (! $storedProofPath) {
                    throw new RuntimeException(
                        'Gagal menyimpan bukti pembayaran baru.'
                    );
                }
            }

            DB::transaction(function () use (
                $registration,
                $validated,
                $requiresPayment,
                $storedProofPath
            ) {
                // Kunci pendaftaran untuk mencegah nomor pengajuan ganda.
                $lockedRegistration = CompetitionRegistration::query()
                    ->whereKey($registration->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Periksa ulang kepemilikan.
                if (
                    (int) $lockedRegistration->user_id
                    !== (int) auth()->id()
                ) {
                    abort(403);
                }

                // Ambil ulang pengajuan terbaru setelah lock.
                $latest = $lockedRegistration->submissions()
                    ->reorder()
                    ->orderByDesc('submission_number')
                    ->lockForUpdate()
                    ->first();

                // Periksa ulang status agar tidak ada pengajuan ganda.
                if (
                    $lockedRegistration->verification_status !== 'rejected'
                    || ! $latest
                    || $latest->status !== 'rejected'
                ) {
                    throw new RuntimeException(
                        'Pengajuan ini sudah berubah dan tidak dapat diajukan ulang.'
                    );
                }

                $nextSubmissionNumber = (int) $lockedRegistration
                    ->submissions()
                    ->max('submission_number') + 1;

                RegistrationSubmission::create([
                    'registration_id' => $lockedRegistration->id,
                    'submission_number' => $nextSubmissionNumber,
                    'payment_proof_path' => $requiresPayment
                        ? $storedProofPath
                        : null,
                    'payment_description' => $requiresPayment
                        ? ($validated['payment_description'] ?? null)
                        : null,
                    'appeal_message' => $validated['appeal_message'] ?? null,
                    'status' => 'pending',
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                    'rejection_reason' => null,
                ]);

                // Status verifikasi kembali ke antrean pemeriksaan admin.
                $lockedRegistration->update([
                    'verification_status' => 'pending',
                ]);
            });

            // Kirim email pengajuan ulang setelah transaksi berhasil.
            $this->sendRegistrationNotifications($registration, true);

            return redirect()
                ->route('pendaftaran.status', $registration)
                ->with(
                    'success',
                    'Pengajuan ulang berhasil dikirim. Silakan tunggu pemeriksaan panitia.'
                );

        } catch (Throwable $exception) {
            // Hapus file baru hanya jika proses penyimpanan gagal.
            if ($storedProofPath) {
                Storage::disk('local')->delete($storedProofPath);
            }

            report($exception);

            if (
                $exception instanceof RuntimeException
                && $exception->getMessage() === 'Pengajuan ini sudah berubah dan tidak dapat diajukan ulang.'
            ) {
                return redirect()
                    ->route('pendaftaran.status', $registration)
                    ->with('error', $exception->getMessage());
            }

            return redirect()
                ->route('pendaftaran.status', $registration)
                ->with(
                    'error',
                    'Terjadi kesalahan saat mengirim pengajuan ulang. Silakan coba kembali.'
                );
        }
    }

    /**
     * Mengirim notifikasi email kepada peserta dan admin.
     *
     * Email admin diambil dari config/mail.php, yang sumbernya
     * berasal dari MAIL_ADMIN_ADDRESS di file .env.
     *
     * Kegagalan pengiriman email dicatat ke log dan tidak membatalkan
     * pendaftaran yang sudah berhasil disimpan.
     */
    private function sendRegistrationNotifications(
        CompetitionRegistration $registration,
        bool $isResubmission = false
    ): void {
        try {
            // Ambil data peserta dan kompetisi untuk isi email.
            $registration->loadMissing([
                'user',
                'competition',
            ]);

            $participant = $registration->user;
            $competition = $registration->competition;

            $registrationCode = $registration->registration_code;
            $competitionName = $competition->name;
            $participantName = $participant?->name ?? 'Peserta';

            // Tentukan isi email berdasarkan jenis proses.
            if ($isResubmission) {
                $participantSubject = 'Pengajuan Ulang Diterima - FEST.TECH';
                $participantHeading = 'Pengajuan Ulang Berhasil Dikirim!';
                $participantMessage = "Halo {$participantName},\n\nPengajuan ulang pendaftaran kamu untuk kompetisi {$competitionName} telah berhasil kami terima.\n\nTim panitia akan memeriksa kembali pengajuan tersebut. Silakan pantau status pendaftaran melalui halaman status pendaftaran kamu.";
                $participantPreheader = 'Pengajuan ulang kamu telah diterima oleh sistem FEST.TECH.';

                $adminSubject = 'Pengajuan Ulang Peserta - FEST.TECH';
                $adminHeading = 'Ada Pengajuan Ulang';
                $adminMessage = "Halo Admin,\n\nSeorang peserta telah mengirimkan pengajuan ulang untuk kompetisi {$competitionName}.\n\nNama peserta: {$participantName}\nKode registrasi: {$registrationCode}\nKompetisi: {$competitionName}\n\nSilakan periksa kembali pengajuan peserta melalui dashboard admin.";
                $adminPreheader = 'Terdapat pengajuan ulang yang perlu diperiksa.';
            } else {
                $participantSubject = 'Pendaftaran Berhasil - FEST.TECH';
                $participantHeading = 'Pendaftaran Berhasil Dikirim!';
                $participantMessage = "Halo {$participantName},\n\nTerima kasih telah mendaftar pada kompetisi {$competitionName} dalam Festival Teknologi UNUSIA.\n\nPendaftaran kamu telah berhasil kami terima dan saat ini sedang menunggu pemeriksaan panitia.\n\nSimpan kode registrasi kamu: {$registrationCode}\n\nSilakan pantau status pendaftaran melalui halaman status pendaftaran kamu.";
                $participantPreheader = 'Pendaftaran kompetisi kamu berhasil diterima oleh FEST.TECH.';

                $adminSubject = 'Pendaftaran Peserta Baru - FEST.TECH';
                $adminHeading = 'Pendaftaran Baru Masuk';
                $adminMessage = "Halo Admin,\n\nPendaftaran peserta baru telah masuk ke sistem.\n\nNama peserta: {$participantName}\nKode registrasi: {$registrationCode}\nKompetisi: {$competitionName}\n\nSilakan periksa data pendaftaran melalui dashboard admin.";
                $adminPreheader = 'Terdapat pendaftaran kompetisi baru yang perlu diperiksa.';
            }

            // Kirim email konfirmasi kepada peserta.
            if ($participant?->email) {
                try {
                    Mail::to($participant->email)->send(
                        new FestivalNotificationMail(
                            heading: $participantHeading,
                            messageText: $participantMessage,
                            emailSubject: $participantSubject,
                            preheader: $participantPreheader,
                            statusLabel: 'MENUNGGU VERIFIKASI',
                            statusColor: '#fef3c7',
                            actionUrl: route('pendaftaran.status', $registration),
                            actionLabel: 'Lihat Status Pendaftaran',
                            additional: "Kode registrasi: {$registrationCode}"
                        )
                    );
                } catch (Throwable $exception) {
                    Log::warning('Email notifikasi peserta gagal dikirim.', [
                        'registration_id' => $registration->id,
                        'recipient' => $participant->email,
                        'error' => $exception->getMessage(),
                    ]);
                }
            } else {
                Log::warning('Email peserta tidak tersedia.', [
                    'registration_id' => $registration->id,
                ]);
            }

            // Ambil alamat email admin resmi dari konfigurasi aplikasi.
            $adminEmail = config('mail.admin.address');

            // Pastikan alamat admin tersedia dan memiliki format valid.
            if (
                is_string($adminEmail)
                && filter_var($adminEmail, FILTER_VALIDATE_EMAIL)
            ) {
                try {
                    Mail::to($adminEmail)->send(
                        new FestivalNotificationMail(
                            heading: $adminHeading,
                            messageText: $adminMessage,
                            emailSubject: $adminSubject,
                            preheader: $adminPreheader,
                            statusLabel: 'PERLU DIPERIKSA',
                            statusColor: '#fef3c7',
                            additional: "Kode registrasi: {$registrationCode}"
                        )
                    );
                } catch (Throwable $exception) {
                    Log::warning('Email notifikasi admin gagal dikirim.', [
                        'registration_id' => $registration->id,
                        'recipient' => $adminEmail,
                        'error' => $exception->getMessage(),
                    ]);
                }
            } else {
                Log::warning('Alamat email admin belum diatur atau tidak valid.', [
                    'registration_id' => $registration->id,
                ]);
            }

        } catch (Throwable $exception) {
            // Kesalahan notifikasi tidak membatalkan data yang sudah tersimpan.
            Log::warning('Proses notifikasi pendaftaran mengalami kegagalan.', [
                'registration_id' => $registration->id,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
