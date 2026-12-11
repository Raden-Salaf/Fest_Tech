@extends('layouts.app')

@section('title', 'Pengumpulan Karya')

@section('content')
@php
    // Ambil data kompetisi dan versi terakhir.
    $competition = $registration->competition;
    $latestVersion = $submission?->latestVersionRecord;

    // Ekstensi file yang diizinkan untuk atribut accept.
    $getAcceptAttribute = function ($types) {
        if (! is_array($types) || empty($types)) {
            return null;
        }

        return collect($types)
            ->map(fn ($type) => '.' . ltrim($type, '.'))
            ->implode(',');
    };

    // Format ukuran file agar lebih mudah dibaca.
    $formatFileSize = function ($bytes) {
        if (! $bytes) {
            return '0 KB';
        }

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }

        return number_format($bytes / 1024, 2) . ' KB';
    };
@endphp

<div class="min-h-screen bg-[#061B16] text-white">
    {{-- Background dekoratif halaman. --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -top-40 left-1/4 h-96 w-96 rounded-full bg-emerald-500/10 blur-[120px]"></div>
        <div class="absolute right-0 top-1/3 h-96 w-96 rounded-full bg-cyan-500/5 blur-[120px]"></div>
    </div>

    <div class="relative mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">

        {{-- Navigasi kembali. --}}
        <a
            href="{{ route('pendaftaran.status', $registration) }}"
            class="mb-8 inline-flex items-center gap-2 text-sm font-medium text-emerald-300 transition hover:text-white"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke status pendaftaran
        </a>

        {{-- Header halaman. --}}
        <div class="mb-8">
            <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-emerald-300">
                <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
                Submission Center
            </div>

            <h1 class="text-3xl font-black tracking-tight sm:text-4xl lg:text-5xl">
                Pengumpulan <span class="text-emerald-400">Karya.</span>
            </h1>

            <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-400 sm:text-base">
                Kirim hasil karya terbaik timmu melalui formulir resmi kompetisi.
                Pastikan seluruh informasi dan berkas sudah benar sebelum dikirim.
            </p>
        </div>

        {{-- Informasi kompetisi. --}}
        <div class="mb-8 overflow-hidden rounded-3xl border border-white/10 bg-[#0B2921] shadow-2xl shadow-black/20">
            <div class="h-1 bg-gradient-to-r from-emerald-400 via-teal-300 to-cyan-400"></div>

            <div class="grid gap-6 p-6 sm:grid-cols-2 sm:p-8">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-400">
                        Kompetisi
                    </p>

                    <h2 class="mt-2 text-xl font-bold text-white sm:text-2xl">
                        {{ $competition->name }}
                    </h2>

                    <p class="mt-2 text-sm text-slate-400">
                        Nomor pendaftaran:
                        <span class="font-semibold text-slate-200">
                            {{ $registration->registration_number ?? '#' . $registration->id }}
                        </span>
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-2xl border border-white/5 bg-white/[0.03] p-4">
                        <p class="text-xs text-slate-400">Versi terkirim</p>
                        <p class="mt-2 text-2xl font-black text-emerald-400">
                            {{ $submission?->latest_version ?? 0 }}
                        </p>
                    </div>

                    <div class="rounded-2xl border border-white/5 bg-white/[0.03] p-4">
                        <p class="text-xs text-slate-400">Status pengiriman</p>
                        <p class="mt-2 text-sm font-bold {{ $submission ? 'text-emerald-300' : 'text-amber-300' }}">
                            {{ $submission ? 'Sudah dikirim' : 'Belum dikirim' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Notifikasi sukses. --}}
        @if (session('success'))
            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-400/20 bg-emerald-400/10 p-4 text-emerald-200">
                <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <p class="text-sm leading-6">{{ session('success') }}</p>
            </div>
        @endif

        {{-- Notifikasi error validasi. --}}
        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-400/20 bg-red-400/10 p-5">
                <p class="font-bold text-red-300">Ada data yang perlu diperbaiki.</p>

                <ul class="mt-3 list-inside list-disc space-y-1 text-sm text-red-200">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Informasi jadwal pengumpulan. --}}
        <div class="mb-8 grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-400/10 text-blue-300">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Mulai pengumpulan</p>
                        <p class="mt-1 text-sm font-bold text-white">
                            {{ $setting->opens_at?->translatedFormat('d F Y, H:i') ?? 'Belum ditentukan' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-400/10 text-amber-300">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Batas pengumpulan</p>
                        <p class="mt-1 text-sm font-bold text-white">
                            {{ $setting->deadline_at?->translatedFormat('d F Y, H:i') ?? 'Belum ditentukan' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form pengumpulan karya. --}}
        @if ($canSubmit)
            <div class="mb-8 overflow-hidden rounded-3xl border border-white/10 bg-[#0B2921] shadow-2xl shadow-black/20">
                <div class="border-b border-white/10 p-6 sm:p-8">
                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-400">
                                Submission Form
                            </p>

                            <h2 class="mt-2 text-2xl font-black text-white">
                                {{ $submission ? 'Perbarui Karya' : 'Kirim Karya Pertama' }}
                            </h2>

                            <p class="mt-2 text-sm text-slate-400">
                                Lengkapi seluruh field yang diwajibkan oleh panitia.
                            </p>
                        </div>

                        <span class="inline-flex w-fit items-center rounded-full border border-emerald-400/20 bg-emerald-400/10 px-4 py-2 text-xs font-bold text-emerald-300">
                            {{ $submission ? 'Mode Revisi' : 'Pengiriman Pertama' }}
                        </span>
                    </div>
                </div>

                <form
                    action="{{ route('pendaftaran.submission.store', $registration) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-7 p-6 sm:p-8"
                >
                    @csrf

                    @forelse ($fields as $field)
                        @php
                            $answer = $latestAnswers->get($field->field_key);
                            $oldValue = old('answers.' . $field->field_key, $answer?->answer_value);
                            $fieldId = 'submission_' . $field->field_key;
                        @endphp

                        <div class="space-y-3">
                            <label for="{{ $fieldId }}" class="block text-sm font-bold text-white">
                                {{ $field->label }}

                                @if ($field->is_required)
                                    <span class="ml-1 text-red-400">*</span>
                                @else
                                    <span class="ml-1 text-xs font-normal text-slate-500">(Opsional)</span>
                                @endif
                            </label>

                            @if ($field->help_text)
                                <p class="text-xs leading-6 text-slate-400">
                                    {{ $field->help_text }}
                                </p>
                            @endif

                            {{-- Field teks satu baris. --}}
                            @if ($field->type === 'text')
                                <input
                                    type="text"
                                    id="{{ $fieldId }}"
                                    name="answers[{{ $field->field_key }}]"
                                    value="{{ $oldValue }}"
                                    maxlength="5000"
                                    @required($field->is_required)
                                    placeholder="Masukkan {{ strtolower($field->label) }}"
                                    class="w-full rounded-xl border border-white/10 bg-[#061B16] px-4 py-3.5 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/10"
                                >

                            {{-- Field URL. --}}
                            @elseif ($field->type === 'url')
                                <input
                                    type="url"
                                    id="{{ $fieldId }}"
                                    name="answers[{{ $field->field_key }}]"
                                    value="{{ $oldValue }}"
                                    maxlength="2048"
                                    @required($field->is_required)
                                    placeholder="https://example.com"
                                    class="w-full rounded-xl border border-white/10 bg-[#061B16] px-4 py-3.5 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/10"
                                >

                            {{-- Field textarea. --}}
                            @elseif ($field->type === 'textarea')
                                <textarea
                                    id="{{ $fieldId }}"
                                    name="answers[{{ $field->field_key }}]"
                                    rows="5"
                                    maxlength="20000"
                                    @required($field->is_required)
                                    placeholder="Jelaskan hasil karya timmu..."
                                    class="w-full rounded-xl border border-white/10 bg-[#061B16] px-4 py-3.5 text-sm leading-7 text-white outline-none transition placeholder:text-slate-600 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/10"
                                >{{ $oldValue }}</textarea>

                            {{-- Field pilihan. --}}
                            @elseif ($field->type === 'select')
                                <select
                                    id="{{ $fieldId }}"
                                    name="answers[{{ $field->field_key }}]"
                                    @required($field->is_required)
                                    class="w-full rounded-xl border border-white/10 bg-[#061B16] px-4 py-3.5 text-sm text-white outline-none transition focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/10"
                                >
                                    <option value="">Pilih {{ strtolower($field->label) }}</option>

                                    @foreach (($field->options ?? []) as $option)
                                        <option
                                            value="{{ $option }}"
                                            @selected((string) $oldValue === (string) $option)
                                        >
                                            {{ $option }}
                                        </option>
                                    @endforeach
                                </select>

                            {{-- Field checkbox. --}}
                            @elseif ($field->type === 'checkbox')
                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-white/10 bg-[#061B16] p-4 transition hover:border-emerald-400/40">
                                    <input
                                        type="hidden"
                                        name="answers[{{ $field->field_key }}]"
                                        value="0"
                                    >

                                    <input
                                        type="checkbox"
                                        id="{{ $fieldId }}"
                                        name="answers[{{ $field->field_key }}]"
                                        value="1"
                                        @checked(in_array((string) $oldValue, ['1', 'true', 'yes', 'on'], true))
                                        class="mt-1 h-4 w-4 rounded border-white/20 bg-transparent text-emerald-500 focus:ring-emerald-400"
                                    >

                                    <span class="text-sm leading-6 text-slate-300">
                                        {{ $field->help_text ?: 'Saya menyatakan informasi yang diberikan sudah benar.' }}
                                    </span>
                                </label>

                            {{-- Field upload file. --}}
                            @elseif ($field->type === 'file')
                                <div class="rounded-2xl border border-dashed border-white/15 bg-[#061B16] p-5 transition hover:border-emerald-400/50">
                                    <input
                                        type="file"
                                        id="{{ $fieldId }}"
                                        name="answers[{{ $field->field_key }}]"
                                        accept="{{ $getAcceptAttribute($field->allowed_file_types) }}"
                                        @required($field->is_required && ! $answer?->stored_file_path)
                                        class="block w-full cursor-pointer text-sm text-slate-400 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-400/10 file:px-4 file:py-2.5 file:text-xs file:font-bold file:text-emerald-300 hover:file:bg-emerald-400/20"
                                    >

                                    <p class="mt-3 text-xs text-slate-500">
                                        @if ($field->allowed_file_types)
                                            Format:
                                            {{ implode(', ', $field->allowed_file_types) }}
                                        @else
                                            Format file mengikuti ketentuan panitia.
                                        @endif

                                        @if ($field->max_file_size_kb)
                                            · Maksimal {{ $formatFileSize($field->max_file_size_kb * 1024) }}
                                        @endif
                                    </p>

                                    @if ($answer?->stored_file_path)
                                        <div class="mt-4 flex flex-col gap-3 rounded-xl border border-emerald-400/15 bg-emerald-400/5 p-4 sm:flex-row sm:items-center sm:justify-between">
                                            <div class="flex min-w-0 items-center gap-3">
                                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-400/10 text-emerald-300">
                                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10M7 11h10M7 15h6m-9 6h16a2 2 0 002-2V5a2 2 0 00-2-2H8L4 7v12a2 2 0 002 2z" />
                                                    </svg>
                                                </div>

                                                <div class="min-w-0">
                                                    <p class="truncate text-sm font-bold text-white">
                                                        {{ $answer->original_file_name }}
                                                    </p>

                                                    <p class="mt-1 text-xs text-slate-400">
                                                        File tersimpan · {{ $formatFileSize($answer->file_size) }}
                                                    </p>
                                                </div>
                                            </div>

                                            <a
                                                href="{{ route('pendaftaran.submission.download', [$registration, $answer]) }}"
                                                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg border border-emerald-400/20 px-3 py-2 text-xs font-bold text-emerald-300 transition hover:bg-emerald-400/10"
                                            >
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5m-5 5V3" />
                                                </svg>
                                                Unduh
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @error('answers.' . $field->field_key)
                                <p class="text-xs font-medium text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    @empty
                        <div class="rounded-2xl border border-amber-400/20 bg-amber-400/5 p-5 text-sm leading-7 text-amber-200">
                            Belum ada field pengumpulan karya yang dikonfigurasi oleh panitia.
                            Silakan hubungi panitia kompetisi.
                        </div>
                    @endforelse

                    {{-- Catatan tambahan peserta. --}}
                    <div class="border-t border-white/10 pt-7">
                        <label for="participant_note" class="block text-sm font-bold text-white">
                            Catatan untuk Panitia
                            <span class="ml-1 text-xs font-normal text-slate-500">(Opsional)</span>
                        </label>

                        <p class="mt-2 text-xs leading-6 text-slate-400">
                            Tambahkan informasi yang perlu diketahui panitia terkait karya yang dikirimkan.
                        </p>

                        <textarea
                            id="participant_note"
                            name="participant_note"
                            rows="3"
                            maxlength="2000"
                            placeholder="Tuliskan catatan tambahan..."
                            class="mt-3 w-full rounded-xl border border-white/10 bg-[#061B16] px-4 py-3.5 text-sm leading-7 text-white outline-none transition placeholder:text-slate-600 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/10"
                        >{{ old('participant_note') }}</textarea>
                    </div>

                    {{-- Tombol submit. --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-white/10 pt-7 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs leading-6 text-slate-500">
                            Pastikan data sudah benar sebelum mengirim.
                            @if ($submission)
                                Pengiriman ini akan membuat versi riwayat baru.
                            @endif
                        </p>

                        <button
                            type="submit"
                            @disabled($fields->isEmpty())
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-400 px-6 py-3.5 text-sm font-black text-[#06251D] shadow-lg shadow-emerald-500/10 transition hover:-translate-y-0.5 hover:bg-emerald-300 disabled:cursor-not-allowed disabled:opacity-40"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7l7 7-7 7" />
                            </svg>

                            {{ $submission ? 'Kirim Revisi Karya' : 'Kirim Karya Sekarang' }}
                        </button>
                    </div>
                </form>
            </div>
        @else
            {{-- Kondisi ketika pengiriman tidak tersedia. --}}
            <div class="mb-8 rounded-3xl border border-amber-400/20 bg-amber-400/5 p-6 sm:p-8">
                <div class="flex items-start gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-400/10 text-amber-300">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-lg font-black text-amber-200">
                            Pengumpulan karya belum tersedia
                        </h2>

                        <p class="mt-2 text-sm leading-7 text-amber-100/70">
                            @if (! $setting->is_enabled)
                                Pengumpulan karya saat ini dinonaktifkan oleh panitia.
                            @elseif (! $setting->opens_at || now()->lt($setting->opens_at))
                                Jadwal pengumpulan karya belum dimulai.
                            @elseif (! $setting->deadline_at || now()->gt($setting->deadline_at))
                                Batas waktu pengumpulan karya telah berakhir.
                            @elseif ($submission && ! $setting->allow_revisions)
                                Karya sudah dikirim dan revisi tidak diizinkan.
                            @else
                                Pengumpulan karya belum dapat dilakukan saat ini.
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Riwayat versi pengumpulan karya. --}}
        <div class="overflow-hidden rounded-3xl border border-white/10 bg-[#0B2921] shadow-2xl shadow-black/20">
            <div class="border-b border-white/10 p-6 sm:p-8">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-400">
                    Submission History
                </p>

                <h2 class="mt-2 text-2xl font-black text-white">
                    Riwayat Pengumpulan
                </h2>

                <p class="mt-2 text-sm text-slate-400">
                    Semua pengiriman dan revisi tersimpan sebagai versi terpisah.
                </p>
            </div>

            <div class="p-6 sm:p-8">
                @if ($submission && $submission->versions->isNotEmpty())
                    <div class="space-y-5">
                        @foreach ($submission->versions->sortByDesc('version_number') as $version)
                            <div class="relative rounded-2xl border border-white/10 bg-[#061B16] p-5 sm:p-6">
                                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                                    <div class="flex items-start gap-4">
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-400/10 text-sm font-black text-emerald-300">
                                            V{{ $version->version_number }}
                                        </div>

                                        <div>
                                            <h3 class="font-bold text-white">
                                                Versi {{ $version->version_number }}

                                                @if ($version->version_number === $submission->latest_version)
                                                    <span class="ml-2 rounded-full bg-emerald-400/10 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-300">
                                                        Terbaru
                                                    </span>
                                                @endif
                                            </h3>

                                            <p class="mt-1 text-xs text-slate-400">
                                                {{ $version->submitted_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                                            </p>
                                        </div>
                                    </div>

                                    <span class="w-fit rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-300">
                                        {{ $version->revision_type === 'initial' ? 'Pengiriman Awal' : 'Revisi' }}
                                    </span>
                                </div>

                                @if ($version->participant_note)
                                    <div class="mt-5 rounded-xl border border-white/5 bg-white/[0.03] p-4">
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                            Catatan peserta
                                        </p>

                                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-300">
                                            {{ $version->participant_note }}
                                        </p>
                                    </div>
                                @endif

                                <div class="mt-5 border-t border-white/5 pt-4">
                                    <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-400">
                                        Data yang dikirim
                                    </p>

                                    <div class="space-y-3">
                                        @foreach ($version->answers as $versionAnswer)
                                            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-start">
                                                <span class="text-xs font-semibold text-slate-400">
                                                    {{ $versionAnswer->field_label }}
                                                </span>

                                                @if ($versionAnswer->stored_file_path)
                                                    <a
                                                        href="{{ route('pendaftaran.submission.download', [$registration, $versionAnswer]) }}"
                                                        class="inline-flex items-center gap-2 text-xs font-bold text-emerald-300 transition hover:text-emerald-200"
                                                    >
                                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5m-5 5V3" />
                                                        </svg>

                                                        {{ $versionAnswer->original_file_name ?: 'Unduh file' }}
                                                    </a>
                                                @else
                                                    <span class="break-all text-left text-xs leading-6 text-white sm:max-w-[65%] sm:text-right">
                                                        @if ($versionAnswer->field_type === 'checkbox')
                                                            {{ in_array((string) $versionAnswer->answer_value, ['1', 'true', 'yes', 'on'], true) ? 'Ya' : 'Tidak' }}
                                                        @else
                                                            {{ $versionAnswer->answer_value ?: '-' }}
                                                        @endif
                                                    </span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-10 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white/5 text-slate-500">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z" />
                            </svg>
                        </div>

                        <h3 class="mt-4 font-bold text-white">
                            Belum ada pengumpulan karya
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            Riwayat pengiriman akan muncul di sini setelah kamu mengirimkan karya.
                        </p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Footer informasi. --}}
        <div class="mt-8 text-center">
            <p class="text-xs leading-6 text-slate-500">
                FEST.TECH · Festival Teknologi UNUSIA
                <br>
                Your Ideas. Your Future.
            </p>
        </div>
    </div>
</div>
@endsection
