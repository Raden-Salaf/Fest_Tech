@extends('layouts.admin')

@section('title', 'Edit Field Pengumpulan Karya')
@section('page-heading', 'Edit Field Pengumpulan Karya')

@section('content')
@php
    // Daftar tipe field yang didukung Form Builder.
    $fieldTypes = [
        'text' => 'Teks Singkat',
        'url' => 'URL / Tautan',
        'textarea' => 'Teks Panjang',
        'select' => 'Pilihan Dropdown',
        'checkbox' => 'Checkbox',
        'file' => 'Unggah File',
    ];

    // Format file yang diperbolehkan oleh controller dan service.
    $fileTypes = [
        'pdf' => 'PDF',
        'doc' => 'DOC',
        'docx' => 'DOCX',
        'xls' => 'XLS',
        'xlsx' => 'XLSX',
        'ppt' => 'PPT',
        'pptx' => 'PPTX',
        'jpg' => 'JPG',
        'jpeg' => 'JPEG',
        'png' => 'PNG',
        'webp' => 'WEBP',
        'zip' => 'ZIP',
    ];

    // Ambil nilai lama jika validasi gagal, atau gunakan data database.
    $selectedType = old('type', $submissionField->type);
    $selectedOptions = old('options', $submissionField->options ?? []);
    $selectedFileTypes = old('allowed_file_types', $submissionField->allowed_file_types ?? []);

    $selectedOptions = is_array($selectedOptions) ? $selectedOptions : [];
    $selectedFileTypes = is_array($selectedFileTypes) ? $selectedFileTypes : [];
@endphp

<div class="mx-auto w-full max-w-[1600px] space-y-6 px-5 py-6 sm:px-6 lg:px-8 lg:py-8 xl:px-10">

    {{-- Hero halaman --}}
    <section class="relative isolate overflow-hidden rounded-[1.75rem] bg-gradient-to-br from-[#06251D] via-[#07523C] to-[#087A55] shadow-xl shadow-emerald-950/15">
        <div class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -right-20 -top-32 h-96 w-96 rounded-full bg-blue-400/20 blur-3xl"></div>
            <div class="absolute -bottom-40 left-1/3 h-80 w-80 rounded-full bg-emerald-300/15 blur-3xl"></div>
            <div class="absolute inset-0 opacity-[0.07]" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 22px 22px;"></div>
        </div>

        <div class="relative p-6 sm:p-8 lg:p-9">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-blue-200/20 bg-blue-200/10 px-3 py-1.5 text-[10px] font-extrabold tracking-[0.18em] text-blue-100">
                        <span class="h-2 w-2 rounded-full bg-blue-300 shadow-[0_0_10px_rgba(147,197,253,0.8)]"></span>
                        FIELD CONFIGURATION
                    </div>

                    <h1 class="text-2xl font-black tracking-tight text-white sm:text-3xl lg:text-4xl">
                        Edit Field
                        <span class="block text-emerald-300">Pengumpulan Karya.</span>
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-6 text-emerald-50/75">
                        Perbarui konfigurasi kolom pengumpulan karya untuk kompetisi ini.
                        Perubahan akan digunakan pada formulir pengumpulan peserta berikutnya.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <div class="inline-flex min-w-0 items-center gap-2.5 rounded-xl border border-white/10 bg-white/[0.08] px-3.5 py-2.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-300/20 text-emerald-200">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M8 4h8l4 4v12H4V4h4Z" stroke-linejoin="round"/>
                                    <path d="M8 4v5h8V4M8 14h8" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-[10px] font-semibold uppercase tracking-wider text-emerald-100/60">Kompetisi</span>
                                <span class="block max-w-52 truncate text-sm font-bold text-white">{{ $competition->name }}</span>
                            </span>
                        </div>

                        <div class="inline-flex min-w-0 items-center gap-2.5 rounded-xl border border-white/10 bg-white/[0.08] px-3.5 py-2.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-300/20 text-blue-200">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="m16 4 4 4M4 20l4-.8L19.5 7.7a2.1 2.1 0 0 0-3-3L5 16.2 4 20Z" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-[10px] font-semibold uppercase tracking-wider text-emerald-100/60">Field</span>
                                <span class="block max-w-52 truncate text-sm font-bold text-white">{{ $submissionField->label }}</span>
                            </span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('admin.competitions.submission.fields.index', $competition) }}"
                    class="inline-flex min-h-11 shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-bold text-white backdrop-blur-sm transition hover:bg-white/20">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M19 12H5m7 7-7-7 7-7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Kembali ke Form Builder
                </a>
            </div>
        </div>
    </section>

    {{-- Ringkasan identitas field --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-blue-200 bg-gradient-to-br from-white to-blue-50 p-4 shadow-sm">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-blue-600">Field ID</p>
            <p class="mt-2 text-xl font-black text-slate-800">#{{ $submissionField->id }}</p>
            <p class="mt-1 text-xs text-slate-500">Identitas database field</p>
        </div>

        <div class="rounded-2xl border border-violet-200 bg-gradient-to-br from-white to-violet-50 p-4 shadow-sm">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-violet-600">Field Key</p>
            <p class="mt-2 break-all font-mono text-sm font-bold text-violet-800">{{ $submissionField->field_key }}</p>
            <p class="mt-1 text-xs text-slate-500">Identitas jawaban yang dipertahankan</p>
        </div>

        <div class="rounded-2xl border border-emerald-200 bg-gradient-to-br from-white to-emerald-50 p-4 shadow-sm">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-700">Status Saat Ini</p>
            <div class="mt-2">
                @if ($submissionField->is_active)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-extrabold text-emerald-800">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        AKTIF
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-200 px-3 py-1.5 text-xs font-extrabold text-slate-600">
                        <span class="h-2 w-2 rounded-full bg-slate-500"></span>
                        NONAKTIF
                    </span>
                @endif
            </div>
            <p class="mt-1 text-xs text-slate-500">Status penyajian formulir</p>
        </div>
    </section>

    {{-- Error validasi --}}
    @if ($errors->any())
        <div class="overflow-hidden rounded-2xl border border-rose-200 bg-rose-50 shadow-sm">
            <div class="flex items-start gap-3 p-4 sm:p-5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v5m0 3h.01" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-rose-800">Periksa kembali isian formulir</h3>
                    <ul class="mt-2 space-y-1 text-xs leading-5 text-rose-700">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- Form edit --}}
    <form action="{{ route('admin.competitions.submission.fields.update', [$competition, $submissionField->id]) }}"
        method="POST"
        id="submission-field-form"
        class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Informasi dasar --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-blue-100 bg-gradient-to-r from-blue-50 via-white to-indigo-50 px-5 py-5 sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white shadow-lg shadow-blue-500/20">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M4 5h16M4 12h16M4 19h10" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Informasi Dasar Field</h2>
                        <p class="mt-1 text-xs text-slate-500">Atur identitas dan jenis kolom formulir.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 p-5 sm:p-6 lg:grid-cols-2">
                <div class="lg:col-span-2">
                    <label for="label" class="mb-2 block text-xs font-extrabold text-slate-700">
                        Nama Field <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                        name="label"
                        id="label"
                        value="{{ old('label', $submissionField->label) }}"
                        maxlength="150"
                        required
                        placeholder="Contoh: Link Github Project"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-800 outline-none transition placeholder:font-normal placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100 @error('label') border-rose-400 @enderror">

                    @error('label')
                        <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1.5 text-[11px] text-slate-400">Nama ini akan terlihat oleh peserta pada formulir pengumpulan karya.</p>
                </div>

                <div>
                    <label for="type" class="mb-2 block text-xs font-extrabold text-slate-700">
                        Tipe Input <span class="text-rose-500">*</span>
                    </label>
                    <select name="type"
                        id="type"
                        required
                        class="w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-800 outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100 @error('type') border-rose-400 @enderror">
                        @foreach ($fieldTypes as $value => $label)
                            <option value="{{ $value }}" @selected($selectedType === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('type')
                        <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="sort_order" class="mb-2 block text-xs font-extrabold text-slate-700">
                        Urutan Field
                    </label>
                    <input type="number"
                        name="sort_order"
                        id="sort_order"
                        min="0"
                        max="65535"
                        value="{{ old('sort_order', $submissionField->sort_order) }}"
                        placeholder="Contoh: 1"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-800 outline-none transition placeholder:font-normal placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100 @error('sort_order') border-rose-400 @enderror">
                    @error('sort_order')
                        <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1.5 text-[11px] text-slate-400">Angka lebih kecil ditampilkan lebih dahulu.</p>
                </div>

                <div class="lg:col-span-2">
                    <label for="help_text" class="mb-2 block text-xs font-extrabold text-slate-700">
                        Petunjuk Pengisian
                    </label>
                    <textarea name="help_text"
                        id="help_text"
                        rows="3"
                        maxlength="1000"
                        placeholder="Berikan petunjuk kepada peserta mengenai kolom ini..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100 @error('help_text') border-rose-400 @enderror">{{ old('help_text', $submissionField->help_text) }}</textarea>
                    @error('help_text')
                        <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        {{-- Konfigurasi dropdown --}}
        <section id="select-options-section" class="hidden overflow-hidden rounded-2xl border border-amber-200 bg-white shadow-sm">
            <div class="border-b border-amber-100 bg-gradient-to-r from-amber-50 via-white to-orange-50 px-5 py-5 sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-white shadow-lg shadow-amber-500/20">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Pilihan Dropdown</h2>
                        <p class="mt-1 text-xs text-slate-500">Atur pilihan yang dapat dipilih oleh peserta.</p>
                    </div>
                </div>
            </div>

            <div class="space-y-4 p-5 sm:p-6">
                <div id="options-container" class="space-y-3">
                    @foreach ($selectedOptions as $option)
                        <div class="option-row flex items-center gap-2">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-sm font-black text-amber-700">
                                {{ $loop->iteration }}
                            </div>
                            <input type="text"
                                name="options[]"
                                value="{{ $option }}"
                                maxlength="255"
                                placeholder="Masukkan pilihan..."
                                class="option-input min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition focus:border-amber-400 focus:bg-white focus:ring-4 focus:ring-amber-100">
                            <button type="button"
                                class="remove-option inline-flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-xl bg-rose-50 text-rose-600 transition hover:bg-rose-600 hover:text-white"
                                title="Hapus opsi">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M5 12h14" stroke-linecap="round"/>
                                </svg>
                            </button>
                        </div>
                    @endforeach
                </div>

                <button type="button"
                    id="add-option"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-amber-100 px-4 py-2.5 text-xs font-extrabold text-amber-800 transition hover:bg-amber-200">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                    </svg>
                    Tambah Opsi
                </button>

                @error('options')
                    <p class="text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
                @error('options.*')
                    <p class="text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </section>

        {{-- Konfigurasi file --}}
        <section id="file-options-section" class="hidden overflow-hidden rounded-2xl border border-cyan-200 bg-white shadow-sm">
            <div class="border-b border-cyan-100 bg-gradient-to-r from-cyan-50 via-white to-blue-50 px-5 py-5 sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 text-white shadow-lg shadow-cyan-500/20">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 16V4m-5 5 5-5 5 5M4 16v4h16v-4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Konfigurasi Unggah File</h2>
                        <p class="mt-1 text-xs text-slate-500">Tentukan format dan ukuran maksimal file peserta.</p>
                    </div>
                </div>
            </div>

            <div class="space-y-5 p-5 sm:p-6">
                <div>
                    <label class="mb-3 block text-xs font-extrabold text-slate-700">
                        Format File yang Diizinkan <span class="text-rose-500">*</span>
                    </label>

                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">
                        @foreach ($fileTypes as $value => $label)
                            <label class="file-type-option flex cursor-pointer items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 transition hover:border-cyan-300 hover:bg-cyan-50">
                                <input type="checkbox"
                                    name="allowed_file_types[]"
                                    value="{{ $value }}"
                                    @checked(in_array($value, $selectedFileTypes))
                                    class="h-4 w-4 cursor-pointer rounded border-slate-300 text-cyan-600 focus:ring-cyan-500">
                                <span class="text-xs font-bold text-slate-700">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>

                    @error('allowed_file_types')
                        <p class="mt-2 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                    @error('allowed_file_types.*')
                        <p class="mt-2 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="max-w-sm">
                    <label for="max_file_size_kb" class="mb-2 block text-xs font-extrabold text-slate-700">
                        Ukuran Maksimal File (KB) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number"
                            name="max_file_size_kb"
                            id="max_file_size_kb"
                            min="1"
                            max="51200"
                            value="{{ old('max_file_size_kb', $submissionField->max_file_size_kb ?? 5120) }}"
                            placeholder="5120"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 pr-16 text-sm font-semibold text-slate-800 outline-none transition focus:border-cyan-400 focus:bg-white focus:ring-4 focus:ring-cyan-100">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">KB</span>
                    </div>
                    <p class="mt-1.5 text-[11px] text-slate-400">Maksimal 51200 KB atau 50 MB.</p>
                    @error('max_file_size_kb')
                        <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        {{-- Pengaturan perilaku --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-violet-100 bg-gradient-to-r from-violet-50 via-white to-pink-50 px-5 py-5 sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-fuchsia-600 text-white shadow-lg shadow-violet-500/20">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 3v2m0 14v2M3 12h2m14 0h2M5.64 5.64l1.42 1.42m9.88 9.88 1.42 1.42m0-12.72-1.42 1.42m-9.88 9.88-1.42 1.42"/>
                            <circle cx="12" cy="12" r="4"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Pengaturan Field</h2>
                        <p class="mt-1 text-xs text-slate-500">Tentukan kewajiban dan status tampilan field.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 p-5 sm:p-6 md:grid-cols-2">
                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-rose-200 bg-gradient-to-br from-rose-50 to-white p-4 transition hover:border-rose-300">
                    <input type="hidden" name="is_required" value="0">
                    <input type="checkbox"
                        name="is_required"
                        value="1"
                        @checked((bool) old('is_required', $submissionField->is_required))
                        class="mt-1 h-5 w-5 cursor-pointer rounded border-rose-300 text-rose-600 focus:ring-rose-500">

                    <span>
                        <span class="block text-sm font-extrabold text-rose-800">Wajib Diisi</span>
                        <span class="mt-1 block text-xs leading-5 text-slate-500">
                            Peserta harus mengisi kolom ini sebelum mengirimkan karya.
                        </span>
                    </span>
                </label>

                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-50 to-white p-4 transition hover:border-emerald-300">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox"
                        name="is_active"
                        value="1"
                        @checked((bool) old('is_active', $submissionField->is_active))
                        class="mt-1 h-5 w-5 cursor-pointer rounded border-emerald-300 text-emerald-600 focus:ring-emerald-500">

                    <span>
                        <span class="block text-sm font-extrabold text-emerald-800">Field Aktif</span>
                        <span class="mt-1 block text-xs leading-5 text-slate-500">
                            Field ditampilkan kepada peserta pada formulir pengumpulan karya.
                        </span>
                    </span>
                </label>
            </div>
        </section>

        {{-- Catatan penting --}}
        <section class="rounded-2xl border border-amber-200 bg-gradient-to-r from-amber-50 via-white to-orange-50 p-4 sm:p-5">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 11v5m0-8h.01" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-amber-900">Perhatikan perubahan konfigurasi</h3>
                    <p class="mt-1 text-xs leading-5 text-amber-900/75">
                        Field key tidak berubah ketika konfigurasi diedit. Riwayat jawaban lama tetap menyimpan snapshot label dan tipe field saat jawaban dikirimkan. Namun, perubahan tipe input dapat memengaruhi cara jawaban baru divalidasi.
                    </p>
                </div>
            </div>
        </section>

        {{-- Tombol aksi --}}
        <div class="sticky bottom-3 z-20 flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white/95 p-3 shadow-xl shadow-slate-900/10 backdrop-blur-md sm:flex-row sm:items-center sm:justify-between sm:p-4">
            <a href="{{ route('admin.competitions.submission.fields.index', $competition) }}"
                class="inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-100 px-5 py-3 text-xs font-extrabold text-slate-600 transition hover:border-slate-300 hover:bg-slate-200 hover:text-slate-800">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="m15 18-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Batalkan
            </a>

            <button type="submit"
                class="inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-6 py-3 text-xs font-extrabold text-white shadow-lg shadow-emerald-700/20 transition hover:-translate-y-0.5 hover:from-emerald-700 hover:to-teal-700 hover:shadow-xl">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12.5 9.5 17 19 7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Simpan Perubahan Field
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
        const maxFileSizeInput = document.getElementById('max_file_size_kb');

        // Tampilkan pengaturan tambahan berdasarkan tipe field.
        function updateTypeSections() {
            const selectedType = typeSelect.value;

            selectSection.classList.toggle('hidden', selectedType !== 'select');
            fileSection.classList.toggle('hidden', selectedType !== 'file');

            // Input ukuran file hanya diwajibkan untuk tipe file.
            maxFileSizeInput.required = selectedType === 'file';

            // Opsi dropdown hanya diwajibkan untuk tipe select.
            optionsContainer.querySelectorAll('.option-input').forEach((input) => {
                input.required = selectedType === 'select';
            });

            // Format file hanya diwajibkan untuk tipe file.
            fileSection.querySelectorAll('input[type="checkbox"]').forEach((input) => {
                input.required = false;
            });
        }

        // Perbarui nomor urut opsi.
        function renumberOptions() {
            optionsContainer.querySelectorAll('.option-row').forEach((row, index) => {
                const number = row.querySelector('.option-number');

                if (number) {
                    number.textContent = index + 1;
                }
            });
        }

        // Buat baris opsi baru.
        function createOptionRow(value = '') {
            const row = document.createElement('div');

            row.className = 'option-row flex items-center gap-2';

            row.innerHTML = `
                <div class="option-number flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-sm font-black text-amber-700"></div>

                <input
                    type="text"
                    name="options[]"
                    maxlength="255"
                    placeholder="Masukkan pilihan..."
                    class="option-input min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition focus:border-amber-400 focus:bg-white focus:ring-4 focus:ring-amber-100"
                >

                <button
                    type="button"
                    class="remove-option inline-flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-xl bg-rose-50 text-rose-600 transition hover:bg-rose-600 hover:text-white"
                    title="Hapus opsi"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M5 12h14" stroke-linecap="round"/>
                    </svg>
                </button>
            `;

            row.querySelector('.option-input').value = value;
            row.querySelector('.option-input').required = typeSelect.value === 'select';

            optionsContainer.appendChild(row);
            renumberOptions();
        }

        // Tambahkan opsi baru.
        addOptionButton.addEventListener('click', function () {
            createOptionRow();
            optionsContainer.lastElementChild.querySelector('input').focus();
        });

        // Hapus opsi dengan event delegation.
        optionsContainer.addEventListener('click', function (event) {
            const removeButton = event.target.closest('.remove-option');

            if (!removeButton) {
                return;
            }

            const rows = optionsContainer.querySelectorAll('.option-row');

            // Pertahankan satu baris kosong agar admin dapat langsung mengisinya.
            if (rows.length === 1) {
                rows[0].querySelector('.option-input').value = '';
                return;
            }

            removeButton.closest('.option-row').remove();
            renumberOptions();
        });

        // Sinkronkan tampilan saat tipe field berubah.
        typeSelect.addEventListener('change', updateTypeSections);

        // Inisialisasi berdasarkan tipe field yang sedang diedit.
        updateTypeSections();
        renumberOptions();
    });
</script>
@endpush
