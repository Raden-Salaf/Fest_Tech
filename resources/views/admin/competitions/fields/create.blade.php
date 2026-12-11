@extends('layouts.admin')

@section('title', 'Tambah Field Formulir')

@section('content')
<div class="mx-auto max-w-5xl space-y-6 px-6 py-8">

    {{-- Header --}}
    <div>
        <a href="{{ route('admin.competitions.fields.index', $competition) }}"
           class="text-sm font-medium text-slate-500 hover:text-emerald-700">
            ← Kembali ke daftar field
        </a>

        <h1 class="mt-3 text-2xl font-bold text-slate-900">
            Tambah Field Formulir
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Kompetisi: {{ $competition->name }}
        </p>
    </div>

    {{-- Pesan validasi --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Periksa kembali data berikut:</p>

            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.competitions.fields.store', $competition) }}"
          method="POST"
          id="field-form"
          class="space-y-6">

        @csrf

        {{-- Informasi Field --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-5 text-lg font-semibold text-slate-900">
                Informasi Field
            </h2>

            <div class="grid gap-5 md:grid-cols-2">

                <div class="md:col-span-2">
                    <label for="label" class="mb-2 block text-sm font-medium text-slate-700">
                        Label Pertanyaan <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           id="label"
                           name="label"
                           value="{{ old('label') }}"
                           placeholder="Contoh: Nama Sekolah"
                           required
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">

                    <p class="mt-1 text-xs text-slate-500">
                        Teks pertanyaan yang akan dilihat peserta.
                    </p>
                </div>

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-slate-700">
                        Nama Field <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="nama_sekolah"
                           required
                           pattern="[a-zA-Z][a-zA-Z0-9_]*"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">

                    <p class="mt-1 text-xs text-slate-500">
                        Gunakan huruf, angka, dan underscore tanpa spasi.
                    </p>
                </div>

                <div>
                    <label for="type" class="mb-2 block text-sm font-medium text-slate-700">
                        Jenis Input <span class="text-red-500">*</span>
                    </label>

                    <select id="type"
                            name="type"
                            required
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">

                        <option value="">Pilih jenis input</option>

                        @foreach ($fieldTypes as $type)
                            <option value="{{ $type }}" @selected(old('type') === $type)>
                                {{ strtoupper($type) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="placeholder" class="mb-2 block text-sm font-medium text-slate-700">
                        Placeholder
                    </label>

                    <input type="text"
                           id="placeholder"
                           name="placeholder"
                           value="{{ old('placeholder') }}"
                           placeholder="Contoh: Masukkan nama sekolah"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">

                    <p class="mt-1 text-xs text-slate-500">
                        Petunjuk singkat di dalam kolom input.
                    </p>
                </div>

            </div>
        </div>

        {{-- Pilihan Jawaban --}}
        <div id="options-section"
             class="hidden rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

            <h2 class="text-lg font-semibold text-slate-900">
                Pilihan Jawaban
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Masukkan satu pilihan pada setiap baris. Bagian ini digunakan untuk
                select, radio, dan checkbox.
            </p>

            <div class="mt-5">
                <label for="options_text" class="mb-2 block text-sm font-medium text-slate-700">
                    Daftar Pilihan <span class="text-red-500">*</span>
                </label>

                <textarea id="options_text"
                          rows="6"
                          placeholder="Web Development&#10;Desain Grafis&#10;UI/UX Design"
                          class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">{{ old('options_text') }}</textarea>

                <p class="mt-2 text-xs text-slate-500">
                    Contoh: Web Development, Desain Grafis, dan UI/UX Design.
                    Setiap pilihan harus berada di baris baru.
                </p>
            </div>
        </div>

        {{-- Konfigurasi Upload File --}}
        <div id="file-section"
             class="hidden rounded-xl border border-emerald-200 bg-white p-6 shadow-sm">

            <div class="flex items-start gap-3">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="22"
                         height="22"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="17 8 12 3 7 8"/>
                        <line x1="12" x2="12" y1="3" y2="15"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-lg font-semibold text-slate-900">
                        Konfigurasi Upload File
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Tentukan jenis file dan ukuran maksimal yang boleh diunggah peserta.
                    </p>
                </div>
            </div>

            {{-- Ekstensi File --}}
            <div class="mt-6">
                <label class="mb-3 block text-sm font-semibold text-slate-700">
                    Ekstensi File yang Diizinkan
                    <span class="text-red-500">*</span>
                </label>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">

                    @php
                        $selectedFileTypes = old('allowed_file_types', []);
                    @endphp

                    @foreach ($allowedFileTypes as $extension)
                        <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-slate-200 px-3 py-3 transition hover:border-emerald-400 hover:bg-emerald-50">

                            <input type="checkbox"
                                   name="allowed_file_types[]"
                                   value="{{ $extension }}"
                                   @checked(in_array($extension, $selectedFileTypes))
                                   class="file-type-checkbox h-4 w-4 cursor-pointer rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">

                            <span class="text-sm font-medium text-slate-700">
                                .{{ strtoupper($extension) }}
                            </span>

                        </label>
                    @endforeach

                </div>

                <p class="mt-2 text-xs text-slate-500">
                    Kamu bisa memilih satu atau beberapa ekstensi file.
                </p>
            </div>

            {{-- Batas Ukuran --}}
            <div class="mt-6 max-w-md">
                <label for="max_file_size_kb"
                       class="mb-2 block text-sm font-semibold text-slate-700">
                    Ukuran Maksimal File
                    <span class="text-red-500">*</span>
                </label>

                <div class="relative">
                    <input type="number"
                           id="max_file_size_kb"
                           name="max_file_size_kb"
                           min="1"
                           max="102400"
                           value="{{ old('max_file_size_kb', 5120) }}"
                           placeholder="Contoh: 5120"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 pr-16 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">

                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm font-medium text-slate-400">
                        KB
                    </span>
                </div>

                <p class="mt-2 text-xs text-slate-500">
                    Minimal 1 KB dan maksimal 102400 KB (100 MB).
                    Contoh: 5120 KB = 5 MB.
                </p>
            </div>

            {{-- Informasi --}}
            <div class="mt-6 rounded-lg border border-blue-100 bg-blue-50 p-4">
                <div class="flex gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="20"
                         height="20"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         class="shrink-0 text-blue-600">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 16v-4"/>
                        <path d="M12 8h.01"/>
                    </svg>

                    <div>
                        <p class="text-sm font-semibold text-blue-800">
                            Informasi Keamanan
                        </p>

                        <p class="mt-1 text-xs leading-relaxed text-blue-700">
                            File peserta akan disimpan secara privat.
                            Admin dapat melihat pratinjau file yang didukung dan
                            mengunduh file melalui halaman pengelolaan pendaftaran.
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Pengaturan --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-5 text-lg font-semibold text-slate-900">
                Pengaturan Field
            </h2>

            <div class="grid gap-5 md:grid-cols-2">

                <div>
                    <label for="sort_order" class="mb-2 block text-sm font-medium text-slate-700">
                        Urutan Pertanyaan
                    </label>

                    <input type="number"
                           id="sort_order"
                           name="sort_order"
                           min="0"
                           value="{{ old('sort_order', 0) }}"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">

                    <p class="mt-1 text-xs text-slate-500">
                        Angka lebih kecil akan ditampilkan lebih dahulu.
                    </p>
                </div>

                <div class="space-y-4 pt-1">

                    <label class="flex cursor-pointer items-center gap-3">
                        <input type="hidden" name="is_required" value="0">

                        <input type="checkbox"
                               name="is_required"
                               value="1"
                               @checked(old('is_required'))
                               class="h-4 w-4 cursor-pointer rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">

                        <span class="text-sm font-medium text-slate-700">
                            Wajib diisi peserta
                        </span>
                    </label>

                    <label class="flex cursor-pointer items-center gap-3">
                        <input type="hidden" name="is_active" value="0">

                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               @checked(old('is_active', '1') == '1')
                               class="h-4 w-4 cursor-pointer rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">

                        <span class="text-sm font-medium text-slate-700">
                            Aktifkan field
                        </span>
                    </label>

                </div>

            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

            <a href="{{ route('admin.competitions.fields.index', $competition) }}"
               class="cursor-pointer rounded-lg border border-slate-300 bg-white px-5 py-3 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Batal
            </a>

            <button type="submit"
                    class="cursor-pointer rounded-lg bg-emerald-700 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-800">
                Simpan Field
            </button>

        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeInput = document.getElementById('type');

    const optionsSection = document.getElementById('options-section');
    const optionsTextarea = document.getElementById('options_text');

    const fileSection = document.getElementById('file-section');
    const fileCheckboxes = fileSection.querySelectorAll('.file-type-checkbox');
    const fileSizeInput = document.getElementById('max_file_size_kb');

    const form = document.getElementById('field-form');

    const optionTypes = ['select', 'radio', 'checkbox'];

    /**
     * Menampilkan atau menyembunyikan konfigurasi pilihan jawaban.
     */
    function toggleOptions() {
        const needsOptions = optionTypes.includes(typeInput.value);

        optionsSection.classList.toggle('hidden', !needsOptions);
        optionsTextarea.required = needsOptions;
    }

    /**
     * Menampilkan konfigurasi upload hanya untuk jenis input file.
     *
     * Checkbox ekstensi tidak menggunakan required HTML satu per satu,
     * karena pengguna cukup memilih minimal satu ekstensi.
     */
    function toggleFileConfiguration() {
        const needsFileConfiguration = typeInput.value === 'file';

        fileSection.classList.toggle(
            'hidden',
            !needsFileConfiguration
        );

        fileCheckboxes.forEach(function (checkbox) {
            checkbox.disabled = !needsFileConfiguration;
            checkbox.setCustomValidity('');
        });

        fileSizeInput.disabled = !needsFileConfiguration;
        fileSizeInput.required = needsFileConfiguration;
    }

    /**
     * Memperbarui tampilan sesuai jenis input.
     */
    function updateFieldConfiguration() {
        toggleOptions();
        toggleFileConfiguration();
    }

    typeInput.addEventListener('change', updateFieldConfiguration);

    // Jalankan saat halaman pertama kali dibuka.
    updateFieldConfiguration();

    /**
     * Jika pilihan ekstensi berubah, hapus pesan validasi sebelumnya.
     */
    fileCheckboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            fileCheckboxes[0].setCustomValidity('');
        });
    });

    /**
     * Validasi minimal satu ekstensi sebelum formulir dikirim.
     */
    form.addEventListener('submit', function (event) {
        if (typeInput.value === 'file') {
            const hasSelectedExtension = Array.from(fileCheckboxes)
                .some(function (checkbox) {
                    return checkbox.checked;
                });

            if (!hasSelectedExtension) {
                event.preventDefault();

                fileCheckboxes[0].setCustomValidity(
                    'Pilih minimal satu ekstensi file.'
                );

                fileCheckboxes[0].reportValidity();

                return;
            }

            fileCheckboxes[0].setCustomValidity('');
        }

        // Bersihkan input options[] sebelumnya.
        form.querySelectorAll('input[name="options[]"]').forEach(function (input) {
            input.remove();
        });

        if (!optionTypes.includes(typeInput.value)) {
            return;
        }

        // Ubah setiap baris textarea menjadi input options[].
        const options = optionsTextarea.value
            .split('\n')
            .map(option => option.trim())
            .filter(option => option.length > 0);

        options.forEach(function (option) {
            const input = document.createElement('input');

            input.type = 'hidden';
            input.name = 'options[]';
            input.value = option;

            form.appendChild(input);
        });
    });
});
</script>
@endsection
