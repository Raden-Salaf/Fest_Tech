<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\CompetitionSubmissionField;
use App\Models\CompetitionSubmissionSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CompetitionSubmissionFieldController extends Controller
{
    /**
     * Menampilkan seluruh field pengumpulan karya untuk satu kompetisi.
     */
    public function index(Competition $competition): View
    {
        $setting = $this->getSetting($competition);

        $fields = $setting->fields()->get();

        return view(
            'admin.competitions.submission.fields.index',
            compact('competition', 'setting', 'fields')
        );
    }

    /**
     * Menampilkan halaman pembuatan field baru.
     */
    public function create(Competition $competition): View
    {
        $setting = $this->getSetting($competition);

        return view(
            'admin.competitions.submission.fields.create',
            compact('competition', 'setting')
        );
    }

    /**
     * Menyimpan field pengumpulan karya baru.
     */
    public function store(
        Request $request,
        Competition $competition
    ): RedirectResponse {
        $setting = $this->getSetting($competition);

        $validated = $this->validateField($request);

        // Buat key unik yang stabil untuk mengidentifikasi jawaban peserta.
        $fieldKey = $this->generateFieldKey(
            $setting,
            $validated['label']
        );

        // Jika urutan tidak diisi, tempatkan field di urutan paling akhir.
        $validated['sort_order'] ??=
            ((int) $setting->fields()->max('sort_order')) + 1;

        $setting->fields()->create([
            ...$validated,
            'field_key' => $fieldKey,
        ]);

        return redirect()
            ->route('admin.competitions.submission.fields.index', $competition)
            ->with('success', 'Field pengumpulan karya berhasil ditambahkan.');
    }

    /**
     * Menampilkan halaman edit field.
     */
    public function edit(
        Competition $competition,
        int $field
    ): View {
        $setting = $this->getSetting($competition);

        // Pastikan field benar-benar milik kompetisi yang sedang dibuka.
        $submissionField = $setting->fields()->findOrFail($field);

        return view(
            'admin.competitions.submission.fields.edit',
            compact('competition', 'setting', 'submissionField')
        );
    }

    /**
     * Memperbarui konfigurasi field.
     */
    public function update(
        Request $request,
        Competition $competition,
        int $field
    ): RedirectResponse {
        $setting = $this->getSetting($competition);

        // Ambil field melalui relasi agar tidak bisa mengedit kompetisi lain.
        $submissionField = $setting->fields()->findOrFail($field);

        $validated = $this->validateField($request);

        // Field key sengaja tidak diubah ketika field diedit.
        // Ini menjaga keterkaitan dengan jawaban dan riwayat submission lama.
        $validated['sort_order'] ??= $submissionField->sort_order;

        $submissionField->update($validated);

        return redirect()
            ->route('admin.competitions.submission.fields.index', $competition)
            ->with('success', 'Field pengumpulan karya berhasil diperbarui.');
    }

    /**
     * Menghapus field dari konfigurasi pengumpulan karya.
     */
    public function destroy(
        Competition $competition,
        int $field
    ): RedirectResponse {
        $setting = $this->getSetting($competition);

        // Pastikan field yang dihapus berasal dari kompetisi ini.
        $submissionField = $setting->fields()->findOrFail($field);

        $submissionField->delete();

        // Jawaban versi lama tetap menyimpan snapshot field-nya.
        // Relasi field_id akan menjadi null karena nullOnDelete().
        return redirect()
            ->route('admin.competitions.submission.fields.index', $competition)
            ->with('success', 'Field pengumpulan karya berhasil dihapus.');
    }

    /**
     * Validasi konfigurasi field secara dinamis.
     */
    private function validateField(Request $request): array
    {
        $allowedTypes = [
            'text',
            'url',
            'textarea',
            'select',
            'checkbox',
            'file',
        ];

        // Ekstensi file yang diperbolehkan untuk konfigurasi upload.
        $allowedFileTypes = [
            'pdf',
            'doc',
            'docx',
            'xls',
            'xlsx',
            'ppt',
            'pptx',
            'jpg',
            'jpeg',
            'png',
            'webp',
            'zip',
        ];

        $type = $request->input('type');

        // Aturan opsi hanya diwajibkan ketika tipe field adalah select.
        $optionsRules = $type === 'select'
            ? ['required', 'array', 'min:1']
            : ['nullable', 'array'];

        $optionItemRules = $type === 'select'
            ? ['required', 'string', 'max:255']
            : ['nullable', 'string', 'max:255'];

        // Aturan format file hanya diwajibkan ketika tipe field adalah file.
        $fileTypesRules = $type === 'file'
            ? ['required', 'array', 'min:1']
            : ['nullable', 'array'];

        $fileTypeItemRules = $type === 'file'
            ? ['required', Rule::in($allowedFileTypes)]
            : ['nullable', 'string'];

        $fileSizeRules = $type === 'file'
            ? ['required', 'integer', 'min:1', 'max:51200']
            : ['nullable', 'integer', 'min:1', 'max:51200'];

        $validated = $request->validate([
            'label' => [
                'required',
                'string',
                'max:150',
            ],

            'type' => [
                'required',
                Rule::in($allowedTypes),
            ],

            'help_text' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'is_required' => [
                'required',
                'boolean',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

            'options' => $optionsRules,

            'options.*' => $optionItemRules,

            'allowed_file_types' => $fileTypesRules,

            'allowed_file_types.*' => $fileTypeItemRules,

            'max_file_size_kb' => $fileSizeRules,

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
                'max:65535',
            ],
        ], [
            'label.required' => 'Nama field wajib diisi.',
            'label.max' => 'Nama field maksimal 150 karakter.',
            'type.required' => 'Pilih jenis field terlebih dahulu.',
            'type.in' => 'Jenis field yang dipilih tidak tersedia.',
            'is_required.required' => 'Tentukan apakah field wajib diisi.',
            'is_active.required' => 'Tentukan status aktif field.',
            'options.required' => 'Tambahkan minimal satu pilihan untuk field select.',
            'options.min' => 'Field pilihan harus memiliki minimal satu opsi.',
            'options.*.required' => 'Setiap opsi pilihan wajib diisi.',
            'allowed_file_types.required' => 'Pilih minimal satu format file.',
            'allowed_file_types.min' => 'Pilih minimal satu format file.',
            'allowed_file_types.*.in' => 'Format file yang dipilih tidak diperbolehkan.',
            'max_file_size_kb.required' => 'Ukuran maksimal file wajib ditentukan.',
            'max_file_size_kb.max' => 'Ukuran maksimal file adalah 51200 KB atau 50 MB.',
        ]);

        // Field selain select tidak membutuhkan konfigurasi options.
        if ($validated['type'] !== 'select') {
            $validated['options'] = null;
        } else {
            $validated['options'] = array_values(
                array_unique(
                    array_map('trim', $validated['options'])
                )
            );

            // Pastikan tidak ada opsi kosong atau duplikat.
            $validated['options'] = array_values(
                array_filter(
                    $validated['options'],
                    fn ($option) => $option !== ''
                )
            );

            if (empty($validated['options'])) {
                throw ValidationException::withMessages([
                    'options' => 'Field pilihan harus memiliki minimal satu opsi yang valid.',
                ]);
            }
        }

        // Field selain file tidak membutuhkan konfigurasi upload.
        if ($validated['type'] !== 'file') {
            $validated['allowed_file_types'] = null;
            $validated['max_file_size_kb'] = null;
        } else {
            $validated['allowed_file_types'] = array_values(
                array_unique($validated['allowed_file_types'])
            );
        }

        return $validated;
    }

    /**
     * Membuat field key unik dalam satu pengaturan kompetisi.
     */
    private function generateFieldKey(
        CompetitionSubmissionSetting $setting,
        string $label
    ): string {
        $baseKey = Str::slug($label, '_');

        if ($baseKey === '') {
            $baseKey = 'field';
        }

        // Sisakan ruang untuk angka tambahan jika nama field sudah digunakan.
        $baseKey = Str::limit($baseKey, 90, '');

        $fieldKey = $baseKey;
        $counter = 2;

        while (
            $setting->fields()
                ->where('field_key', $fieldKey)
                ->exists()
        ) {
            $suffix = '_' . $counter;

            $fieldKey = Str::limit(
                $baseKey,
                100 - strlen($suffix),
                ''
            ) . $suffix;

            $counter++;
        }

        return $fieldKey;
    }

    /**
     * Mengambil pengaturan submission.
     * Jika belum tersedia, buat pengaturan default dalam keadaan nonaktif.
     */
    private function getSetting(
        Competition $competition
    ): CompetitionSubmissionSetting {
        return $competition->submissionSetting()->firstOrCreate(
            ['competition_id' => $competition->id],
            [
                'is_enabled' => false,
                'allow_revisions' => true,
            ]
        );
    }
}
