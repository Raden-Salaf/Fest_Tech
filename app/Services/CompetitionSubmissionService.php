<?php

namespace App\Services;

use App\Models\CompetitionRegistration;
use App\Models\CompetitionSubmission;
use App\Models\CompetitionSubmissionAnswer;
use App\Models\CompetitionSubmissionSetting;
use App\Models\CompetitionSubmissionVersion;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class CompetitionSubmissionService
{
    /**
     * Memastikan pendaftaran peserta memenuhi syarat.
     */
    public function assertEligible(CompetitionRegistration $registration): void
    {
        if ($registration->verification_status !== 'approved') {
            throw ValidationException::withMessages([
                'submission' => 'Pendaftaran tim belum disetujui. Kamu belum bisa mengumpulkan karya.',
            ]);
        }
    }

    /**
     * Memastikan jadwal pengumpulan masih terbuka.
     */
    public function assertScheduleOpen(CompetitionSubmissionSetting $setting): void
    {
        if (! $setting->is_enabled) {
            throw ValidationException::withMessages([
                'submission' => 'Pengumpulan karya untuk kompetisi ini belum diaktifkan.',
            ]);
        }

        if (! $setting->opens_at || ! $setting->deadline_at) {
            throw ValidationException::withMessages([
                'submission' => 'Jadwal pengumpulan karya belum diatur oleh admin.',
            ]);
        }

        if (now()->lt($setting->opens_at)) {
            throw ValidationException::withMessages([
                'submission' => 'Pengumpulan karya belum dibuka.',
            ]);
        }

        if (now()->gt($setting->deadline_at)) {
            throw ValidationException::withMessages([
                'submission' => 'Batas waktu pengumpulan karya sudah berakhir.',
            ]);
        }
    }

    /**
     * Memvalidasi jawaban berdasarkan field aktif dari admin.
     *
     * $existingFileKeys berisi field file yang sudah memiliki file lama.
     */
    public function validateAnswers(
        CompetitionSubmissionSetting $setting,
        array $answers,
        array $existingFileKeys = []
    ): array {
        $fields = $setting->fields()
            ->where('is_active', true)
            ->get();

        $rules = [];

        foreach ($fields as $field) {
            $key = 'answers.' . $field->field_key;
            $value = $answers[$field->field_key] ?? null;

            $rules[$key] = $field->is_required
                ? ['required']
                : ['nullable'];

            switch ($field->type) {
                case 'text':
                    $rules[$key][] = 'string';
                    $rules[$key][] = 'max:5000';
                    break;

                case 'textarea':
                    $rules[$key][] = 'string';
                    $rules[$key][] = 'max:20000';
                    break;

                case 'url':
                    $rules[$key][] = 'url';
                    $rules[$key][] = 'max:2048';
                    break;

                case 'select':
                    $options = $field->options ?? [];

                    $rules[$key][] = Rule::in(array_values($options));
                    break;

                case 'checkbox':
                    if ($field->is_required) {
                        $rules[$key] = ['accepted'];
                    } else {
                        $rules[$key][] = 'boolean';
                    }
                    break;

                case 'file':
                    // File lama tidak perlu diunggah ulang.
                    $hasExistingFile = in_array(
                        $field->field_key,
                        $existingFileKeys,
                        true
                    );

                    if ($value instanceof UploadedFile) {
                        $rules[$key][] = 'file';

                        $allowedTypes = $field->allowed_file_types ?? [];

                        if (! empty($allowedTypes)) {
                            $rules[$key][] = 'mimes:' . implode(',', $allowedTypes);
                        }

                        $maxSize = $field->max_file_size_kb ?: 5120;

                        $rules[$key][] = 'max:' . $maxSize;
                    } elseif ($hasExistingFile) {
                        $rules[$key] = ['nullable'];
                    } else {
                        // File baru harus benar-benar berupa unggahan.
                        $rules[$key][] = 'file';
                    }

                    break;

                default:
                    throw ValidationException::withMessages([
                        'submission' => "Tipe field {$field->label} belum didukung.",
                    ]);
            }
        }

        $validator = Validator::make(
            ['answers' => $answers],
            $rules,
            [
                'required' => ':attribute wajib diisi.',
                'string' => ':attribute harus berupa teks.',
                'url' => ':attribute harus berupa URL yang valid.',
                'accepted' => ':attribute wajib dicentang.',
                'boolean' => ':attribute memiliki nilai yang tidak valid.',
                'file' => ':attribute harus berupa file.',
                'mimes' => 'Format file :attribute tidak diizinkan.',
                'max' => 'Ukuran atau panjang :attribute melebihi batas.',
                'in' => 'Pilihan :attribute tidak valid.',
            ]
        );

        $validator->validate();

        return $validator->validated()['answers'] ?? [];
    }

    /**
     * Menyimpan pengumpulan pertama atau revisi sebagai versi baru.
     *
     * Jawaban lama digabung dengan jawaban baru agar peserta
     * tidak perlu mengisi ulang field yang tidak diubah.
     */
    public function submit(
        CompetitionRegistration $registration,
        CompetitionSubmissionSetting $setting,
        array $answers,
        ?string $participantNote = null
    ): CompetitionSubmissionVersion {
        $newFilePaths = [];

        try {
            return DB::transaction(function () use (
                $registration,
                $setting,
                $answers,
                $participantNote,
                &$newFilePaths
            ) {
                // Kunci pendaftaran agar pengiriman bersamaan tidak membuat versi ganda.
                $lockedRegistration = CompetitionRegistration::query()
                    ->whereKey($registration->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->assertEligible($lockedRegistration);

                // Pastikan setting memang milik kompetisi pendaftar.
                if ((int) $setting->competition_id !== (int) $lockedRegistration->competition_id) {
                    throw ValidationException::withMessages([
                        'submission' => 'Pengaturan pengumpulan karya tidak sesuai dengan kompetisi.',
                    ]);
                }

                $this->assertScheduleOpen($setting);

                // Ambil submission yang sudah ada jika peserta pernah mengirim.
                $submission = CompetitionSubmission::query()
                    ->where('registration_id', $lockedRegistration->id)
                    ->lockForUpdate()
                    ->first();

                // Revisi hanya diperbolehkan jika admin mengaktifkannya.
                if ($submission && ! $setting->allow_revisions) {
                    throw ValidationException::withMessages([
                        'submission' => 'Revisi pengumpulan karya tidak diizinkan.',
                    ]);
                }

                // Ambil jawaban dari versi terakhir.
                $previousAnswers = collect();

                if ($submission) {
                    $latestVersion = $submission->versions()
                        ->with('answers')
                        ->orderByDesc('version_number')
                        ->first();

                    if ($latestVersion) {
                        $previousAnswers = $latestVersion->answers;
                    }
                }

                // Simpan jawaban lama berdasarkan field_key.
                $previousAnswerMap = $previousAnswers->keyBy('field_key');

                $mergedAnswers = [];
                $existingFileKeys = [];

                foreach ($previousAnswers as $previousAnswer) {
                    if ($previousAnswer->field_type === 'file') {
                        $mergedAnswers[$previousAnswer->field_key] =
                            $previousAnswer->stored_file_path;

                        if ($previousAnswer->stored_file_path) {
                            $existingFileKeys[] = $previousAnswer->field_key;
                        }
                    } else {
                        $mergedAnswers[$previousAnswer->field_key] =
                            $previousAnswer->answer_value;
                    }
                }

                // Jawaban baru menggantikan jawaban lama dengan field_key yang sama.
                $mergedAnswers = array_replace($mergedAnswers, $answers);

                $validatedAnswers = $this->validateAnswers(
                    $setting,
                    $mergedAnswers,
                    $existingFileKeys
                );

                // Buat submission jika ini merupakan pengumpulan pertama.
                if (! $submission) {
                    $submission = CompetitionSubmission::create([
                        'registration_id' => $lockedRegistration->id,
                        'latest_version' => 0,
                    ]);
                }

                $versionNumber = $submission->latest_version + 1;

                // Simpan snapshot lama terlebih dahulu.
                // Field yang sekarang tidak aktif tetap dipertahankan dalam riwayat.
                $snapshot = [];

                foreach ($previousAnswers as $previousAnswer) {
                    $snapshot[$previousAnswer->field_key] = [
                        'field_id' => $previousAnswer->field_id,
                        'field_key' => $previousAnswer->field_key,
                        'field_label' => $previousAnswer->field_label,
                        'field_type' => $previousAnswer->field_type,
                        'answer_value' => $previousAnswer->answer_value,
                        'original_file_name' => $previousAnswer->original_file_name,
                        'stored_file_path' => $previousAnswer->stored_file_path,
                        'mime_type' => $previousAnswer->mime_type,
                        'file_size' => $previousAnswer->file_size,
                    ];
                }

                // Perbarui snapshot untuk semua field yang saat ini aktif.
                $activeFields = $setting->fields()
                    ->where('is_active', true)
                    ->get();

                foreach ($activeFields as $field) {
                    $value = $validatedAnswers[$field->field_key] ?? null;

                    $answerData = [
                        'field_id' => $field->id,
                        'field_key' => $field->field_key,
                        'field_label' => $field->label,
                        'field_type' => $field->type,
                        'answer_value' => null,
                        'original_file_name' => null,
                        'stored_file_path' => null,
                        'mime_type' => null,
                        'file_size' => null,
                    ];

                    if ($field->type === 'file') {
                        if ($value instanceof UploadedFile) {
                            // Simpan file baru tanpa menghapus file dari versi sebelumnya.
                            $directory = sprintf(
                                'competition-submissions/%s/%s',
                                $lockedRegistration->competition_id,
                                $lockedRegistration->id
                            );

                            $storedPath = $value->store($directory, 'local');

                            if (! $storedPath) {
                                throw new \RuntimeException(
                                    'File pengumpulan karya gagal disimpan.'
                                );
                            }

                            $newFilePaths[] = $storedPath;

                            $answerData['original_file_name'] =
                                $value->getClientOriginalName();

                            $answerData['stored_file_path'] = $storedPath;
                            $answerData['mime_type'] = $value->getMimeType();
                            $answerData['file_size'] = $value->getSize();
                        } elseif (
                            isset($previousAnswerMap[$field->field_key])
                            && $previousAnswerMap[$field->field_key]->stored_file_path
                        ) {
                            // Pertahankan metadata file lama jika tidak diganti.
                            $oldFile = $previousAnswerMap[$field->field_key];

                            $answerData['original_file_name'] = $oldFile->original_file_name;
                            $answerData['stored_file_path'] = $oldFile->stored_file_path;
                            $answerData['mime_type'] = $oldFile->mime_type;
                            $answerData['file_size'] = $oldFile->file_size;
                        }
                    } elseif ($value !== null) {
                        // Simpan jawaban teks atau nilai checkbox sebagai string.
                        $answerData['answer_value'] = is_bool($value)
                            ? ($value ? '1' : '0')
                            : (is_array($value) ? json_encode($value) : (string) $value);
                    }

                    $snapshot[$field->field_key] = $answerData;
                }

                // Buat versi baru tanpa mengubah versi sebelumnya.
                $version = $submission->versions()->create([
                    'version_number' => $versionNumber,
                    'revision_type' => $versionNumber === 1 ? 'initial' : 'revision',
                    'submitted_at' => now(),
                    'participant_note' => $participantNote,
                ]);

                // Simpan seluruh snapshot jawaban untuk versi ini.
                foreach ($snapshot as $answerData) {
                    $version->answers()->create($answerData);
                }

                // Perbarui informasi versi terbaru.
                $submission->update([
                    'latest_version' => $versionNumber,
                    'first_submitted_at' => $submission->first_submitted_at ?? now(),
                    'last_submitted_at' => now(),
                ]);

                return $version->load('answers');
            });
        } catch (Throwable $exception) {
            // Jika transaksi gagal, hapus hanya file baru yang belum tercatat di database.
            if (! empty($newFilePaths)) {
                Storage::disk('local')->delete($newFilePaths);
            }

            throw $exception;
        }
    }
}
