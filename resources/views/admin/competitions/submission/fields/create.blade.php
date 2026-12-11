@extends('layouts.admin')

@section('title', 'Tambah Field Pengumpulan Karya')
@section('page-heading', 'Tambah Field Pengumpulan Karya')

@section('content')
<div class="mx-auto w-full max-w-[1600px] space-y-6 px-5 py-6 sm:px-6 lg:px-8 lg:py-8 xl:px-10">

    {{-- Header halaman --}}
    <section class="relative isolate overflow-hidden rounded-[1.75rem] bg-[#06251D] shadow-xl shadow-emerald-950/10">
        <div class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -right-24 -top-36 h-96 w-96 rounded-full bg-emerald-500/20 blur-3xl"></div>
            <div class="absolute -bottom-40 left-1/3 h-80 w-80 rounded-full bg-teal-400/10 blur-3xl"></div>
            <div class="absolute inset-0 opacity-[0.08]" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 22px 22px;"></div>
        </div>

        <div class="relative flex flex-col gap-5 p-6 sm:p-8 lg:flex-row lg:items-end lg:justify-between lg:p-9">
            <div class="max-w-2xl">
                <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-3 py-1.5 text-[10px] font-extrabold tracking-[0.18em] text-emerald-200">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    FORM BUILDER
                </div>

                <h1 class="text-2xl font-black tracking-tight text-white sm:text-3xl lg:text-4xl">
                    Tambah Field
                    <span class="block text-emerald-300">Pengumpulan Karya.</span>
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-6 text-emerald-100/70">
                    Buat kolom baru untuk mengumpulkan informasi dan berkas karya peserta kompetisi.
                    Tentukan tipe input serta ketentuan pengisiannya.
                </p>

                <div class="mt-5 inline-flex max-w-full items-center gap-2 rounded-xl border border-white/10 bg-white/[0.07] px-3.5 py-2.5">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-400/15 text-emerald-300">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M8 4h8l4 4v12H4V4h4Z" stroke-linejoin="round"/>
                            <path d="M8 4v5h8V4" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-emerald-100/50">Kompetisi</span>
                        <span class="block truncate text-sm font-bold text-white">{{ $competition->name }}</span>
                    </span>
                </div>
            </div>

            <a href="{{ route('admin.competitions.submission.fields.index', $competition) }}"
                class="inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/[0.07] px-4 py-2.5 text-xs font-bold text-white transition hover:border-white/30 hover:bg-white/10">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M19 12H5m7 7-7-7 7-7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Kembali ke Form Builder
            </a>
        </div>
    </section>

    {{-- Pesan validasi --}}
    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5">
            <div class="flex items-start gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v5m0 3h.01" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-extrabold text-rose-800">Periksa kembali isian formulir</h2>
                    <ul class="mt-2 list-inside list-disc space-y-1 text-xs leading-5 text-rose-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.competitions.submission.fields.store', $competition) }}"
        method="POST"
        id="submission-field-form"
        class="space-y-6">
        @csrf

        {{-- Informasi dasar field --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#E8F5EF] text-emerald-800">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 3v18M3 12h18" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Informasi Field</h2>
                        <p class="mt-1 text-xs text-slate-500">Tentukan identitas dan jenis kolom formulir.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 p-5 sm:p-6 lg:grid-cols-2">
                <div class="lg:col-span-2">
                    <label for="label" class="mb-2 block text-xs font-extrabold text-slate-700">
                        Nama Field <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                        id="label"
                        name="label"
                        value="{{ old('label') }}"
                        required
                        maxlength="255"
                        placeholder="Contoh: Link Repository GitHub"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10">
                    @error('label')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1.5 text-[11px] text-slate-400">Nama ini akan ditampilkan sebagai label kolom kepada peserta.</p>
                </div>

                <div>
                    <label for="type" class="mb-2 block text-xs font-extrabold text-slate-700">
                        Tipe Input <span class="text-rose-500">*</span>
                    </label>
                    <select id="type"
                        name="type"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10">
                        <option value="">Pilih tipe input</option>
                        <option value="text" @selected(old('type') === 'text')>Teks Singkat</option>
                        <option value="url" @selected(old('type') === 'url')>URL / Tautan</option>
                        <option value="textarea" @selected(old('type') === 'textarea')>Teks Panjang</option>
                        <option value="select" @selected(old('type') === 'select')>Pilihan Dropdown</option>
                        <option value="checkbox" @selected(old('type') === 'checkbox')>Checkbox</option>
                        <option value="file" @selected(old('type') === 'file')>Unggah File</option>
                    </select>
                    @error('type')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="sort_order" class="mb-2 block text-xs font-extrabold text-slate-700">
                        Urutan Tampilan
                    </label>
                    <input type="number"
                        id="sort_order"
                        name="sort_order"
                        value="{{ old('sort_order') }}"
                        min="0"
                        placeholder="Kosongkan untuk urutan otomatis"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10">
                    <p class="mt-1.5 text-[11px] text-slate-400">Angka lebih kecil akan ditampilkan lebih dahulu.</p>
                    @error('sort_order')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2">
                    <label for="help_text" class="mb-2 block text-xs font-extrabold text-slate-700">
                        Petunjuk Pengisian
                    </label>
                    <textarea id="help_text"
                        name="help_text"
                        rows="3"
                        placeholder="Jelaskan informasi yang perlu diisi oleh peserta..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10">{{ old('help_text') }}</textarea>
                    <p class="mt-1.5 text-[11px] text-slate-400">Petunjuk ini membantu peserta memahami informasi yang diminta.</p>
                    @error('help_text')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        {{-- Konfigurasi dropdown --}}
        <section id="select-options-section" class="hidden overflow-hidden rounded-2xl border border-amber-200 bg-white shadow-sm">
            <div class="border-b border-amber-100 bg-amber-50/60 px-5 py-5 sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Pilihan Dropdown</h2>
                        <p class="mt-1 text-xs text-slate-500">Tambahkan opsi yang dapat dipilih oleh peserta.</p>
                    </div>
                </div>
            </div>

            <div class="space-y-4 p-5 sm:p-6">
                <div id="options-container" class="space-y-3">
                    @php
                        $oldOptions = old('options', ['']);
                        $oldOptions = is_array($oldOptions) ? $oldOptions : [''];
                    @endphp

                    @foreach ($oldOptions as $index => $option)
                        <div class="option-row flex items-center gap-2">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-xs font-extrabold text-amber-700">
                                {{ $index + 1 }}
                            </span>
                            <input type="text"
                                name="options[]"
                                value="{{ $option }}"
                                maxlength="255"
                                placeholder="Contoh: Website"
                                class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm outline-none transition focus:border-amber-400 focus:bg-white focus:ring-4 focus:ring-amber-400/10">
                            <button type="button"
                                class="remove-option inline-flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-lg bg-rose-50 text-rose-600 transition hover:bg-rose-100"
                                aria-label="Hapus pilihan">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M5 12h14" stroke-linecap="round"/>
                                </svg>
                            </button>
                        </div>
                    @endforeach
                </div>

                <button type="button"
                    id="add-option"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-xs font-extrabold text-amber-800 transition hover:bg-amber-100">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                    </svg>
                    Tambah Pilihan
                </button>

                @error('options')
                    <p class="text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
                @error('options.*')
                    <p class="text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </section>

        {{-- Konfigurasi unggah file --}}
        <section id="file-options-section" class="hidden overflow-hidden rounded-2xl border border-cyan-200 bg-white shadow-sm">
            <div class="border-b border-cyan-100 bg-cyan-50/60 px-5 py-5 sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-100 text-cyan-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 16V4m-4 4 4-4 4 4M4 16v4h16v-4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Ketentuan Unggah File</h2>
                        <p class="mt-1 text-xs text-slate-500">Atur format dan ukuran maksimal berkas peserta.</p>
                    </div>
                </div>
            </div>

            <div class="space-y-5 p-5 sm:p-6">
                <div>
                    <p class="mb-3 text-xs font-extrabold text-slate-700">Format File yang Diizinkan</p>
                    @php
                        $fileTypes = [
                            'pdf' => 'PDF',
                            'doc' => 'DOC',
                            'docx' => 'DOCX',
                            'xls' => 'XLS',
                            'xlsx' => 'XLSX',
                            'ppt' => 'PPT',
                            'pptx' => 'PPTX',
                            'zip' => 'ZIP',
                            'rar' => 'RAR',
                            'jpg' => 'JPG',
                            'jpeg' => 'JPEG',
                            'png' => 'PNG',
                            'webp' => 'WEBP',
                            'mp4' => 'MP4',
                            'mov' => 'MOV',
                        ];
                        $selectedFileTypes = old('allowed_file_types', ['pdf', 'zip']);
                        $selectedFileTypes = is_array($selectedFileTypes) ? $selectedFileTypes : [];
                    @endphp

                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-5">
                        @foreach ($fileTypes as $value => $label)
                            <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs font-bold text-slate-600 transition hover:border-cyan-300 hover:bg-cyan-50">
                                <input type="checkbox"
                                    name="allowed_file_types[]"
                                    value="{{ $value }}"
                                    @checked(in_array($value, $selectedFileTypes, true))
                                    class="h-4 w-4 cursor-pointer rounded border-slate-300 text-cyan-600 focus:ring-cyan-500">
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>

                    @error('allowed_file_types')
                        <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                    @error('allowed_file_types.*')
                        <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="max-w-sm">
                    <label for="max_file_size_kb" class="mb-2 block text-xs font-extrabold text-slate-700">
                        Ukuran Maksimal File (KB) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number"
                        id="max_file_size_kb"
                        name="max_file_size_kb"
                        value="{{ old('max_file_size_kb', 5120) }}"
                        min="1"
                        max="51200"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-cyan-500 focus:bg-white focus:ring-4 focus:ring-cyan-500/10">
                    <p class="mt-1.5 text-[11px] text-slate-400">Contoh: 5120 KB = 5 MB.</p>
                    @error('max_file_size_kb')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        {{-- Pengaturan perilaku field --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 3v2m0 14v2M3 12h2m14 0h2M5.6 5.6 7 7m10 10 1.4 1.4m0-12.8L17 7M7 17l-1.4 1.4" stroke-linecap="round"/>
                            <circle cx="12" cy="12" r="4"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Pengaturan Field</h2>
                        <p class="mt-1 text-xs text-slate-500">Tentukan kewajiban dan visibilitas kolom.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 p-5 sm:p-6 md:grid-cols-2">
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 transition hover:border-rose-200 hover:bg-rose-50/40">
                    <input type="hidden" name="is_required" value="0">
                    <input type="checkbox"
                        name="is_required"
                        value="1"
                        @checked(old('is_required', false))
                        class="mt-0.5 h-4 w-4 cursor-pointer rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                    <span>
                        <span class="block text-sm font-extrabold text-slate-800">Wajib Diisi</span>
                        <span class="mt-1 block text-xs leading-5 text-slate-500">Peserta harus mengisi kolom ini sebelum mengirim karya.</span>
                    </span>
                </label>

                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 transition hover:border-emerald-200 hover:bg-emerald-50/40">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox"
                        name="is_active"
                        value="1"
                        @checked(old('is_active', true))
                        class="mt-0.5 h-4 w-4 cursor-pointer rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span>
                        <span class="block text-sm font-extrabold text-slate-800">Field Aktif</span>
                        <span class="mt-1 block text-xs leading-5 text-slate-500">Kolom ditampilkan pada formulir pengumpulan karya peserta.</span>
                    </span>
                </label>
            </div>
        </section>

        {{-- Tombol aksi --}}
        <div class="flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-5">
            <a href="{{ route('admin.competitions.submission.fields.index', $competition) }}"
                class="inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-xs font-bold text-slate-600 transition hover:bg-slate-50">
                Batalkan
            </a>

            <button type="submit"
                class="inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#087A55] px-6 py-3 text-xs font-extrabold text-white shadow-lg shadow-emerald-900/10 transition hover:-translate-y-0.5 hover:bg-[#066846]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                </svg>
                Simpan Field
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const typeSelect = document.getElementById('type');
        const selectSection = document.getElementById('select-options-section');
        const fileSection = document.getElementById('file-options-section');
        const optionsContainer = document.getElementById('options-container');
        const addOptionButton = document.getElementById('add-option');

        // Tampilkan konfigurasi tambahan sesuai tipe input yang dipilih.
        function updateTypeSections() {
            const selectedType = typeSelect.value;

            selectSection.classList.toggle('hidden', selectedType !== 'select');
            fileSection.classList.toggle('hidden', selectedType !== 'file');

            // Aktifkan required hanya ketika konfigurasi file sedang digunakan.
            const fileSizeInput = document.getElementById('max_file_size_kb');
            fileSizeInput.required = selectedType === 'file';
        }

        // Perbarui nomor urut pilihan dan tombol hapus.
        function refreshOptionRows() {
            const rows = optionsContainer.querySelectorAll('.option-row');

            rows.forEach((row, index) => {
                const number = row.querySelector('span');
                const removeButton = row.querySelector('.remove-option');

                number.textContent = index + 1;
                removeButton.disabled = rows.length === 1;
                removeButton.classList.toggle('opacity-40', rows.length === 1);
                removeButton.classList.toggle('cursor-not-allowed', rows.length === 1);
            });
        }

        // Buat satu baris pilihan baru.
        function addOption(value = '') {
            const row = document.createElement('div');
            row.className = 'option-row flex items-center gap-2';

            const number = document.createElement('span');
            number.className = 'flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-xs font-extrabold text-amber-700';

            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'options[]';
            input.value = value;
            input.maxLength = 255;
            input.placeholder = 'Masukkan pilihan';
            input.className = 'min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm outline-none transition focus:border-amber-400 focus:bg-white focus:ring-4 focus:ring-amber-400/10';

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'remove-option inline-flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-lg bg-rose-50 text-rose-600 transition hover:bg-rose-100';
            removeButton.setAttribute('aria-label', 'Hapus pilihan');
            removeButton.innerHTML = '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14" stroke-linecap="round"/></svg>';

            row.append(number, input, removeButton);
            optionsContainer.appendChild(row);

            refreshOptionRows();
            input.focus();
        }

        // Delegasi event agar tombol hapus bekerja untuk baris baru maupun lama.
        optionsContainer.addEventListener('click', function (event) {
            const removeButton = event.target.closest('.remove-option');

            if (!removeButton || removeButton.disabled) {
                return;
            }

            removeButton.closest('.option-row').remove();
            refreshOptionRows();
        });

        addOptionButton.addEventListener('click', function () {
            addOption();
        });

        typeSelect.addEventListener('change', updateTypeSections);

        // Inisialisasi tampilan berdasarkan nilai lama jika validasi sebelumnya gagal.
        updateTypeSections();
        refreshOptionRows();
    });
</script>
@endpush
