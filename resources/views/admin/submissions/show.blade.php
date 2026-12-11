@extends('layouts.admin')

@section('title', 'Detail Pengumpulan Karya')

@section('content')
@php
    // Mengambil relasi utama pengumpulan.
    $registration = $submission->registration;
    $competition = $registration?->competition;
    $versions = $submission->versions->sortBy('version_number');
    $latestVersion = $submission->latestVersionRecord;

    // Mengubah ukuran file menjadi format yang mudah dibaca.
    $formatFileSize = function ($bytes) {
        if (!$bytes) {
            return '-';
        }

        return $bytes >= 1048576
            ? number_format($bytes / 1048576, 2) . ' MB'
            : number_format($bytes / 1024, 2) . ' KB';
    };

    // Mengubah nilai checkbox menjadi keterangan yang jelas.
    $formatAnswer = function ($answer) {
        return in_array((string) $answer->answer_value, ['1', 'true', 'yes'], true)
            ? 'Ya / Dicentang'
            : 'Tidak dicentang';
    };
@endphp

<main class="px-4 py-6 sm:px-6 md:px-8 md:py-8">
    <div class="mx-auto max-w-7xl">

        {{-- Breadcrumb dan heading halaman --}}
        <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <div class="mb-2 flex flex-wrap items-center gap-2 text-sm text-slate-500">
                    <a href="{{ route('admin.submissions.index') }}"
                       class="transition hover:text-emerald-700">
                        Pengumpulan Karya
                    </a>
                    <span>/</span>
                    <span class="font-medium text-slate-700">Detail</span>
                </div>

                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    Detail Pengumpulan Karya
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Periksa informasi tim, jawaban karya, dan riwayat revisi peserta.
                </p>
            </div>

            <a href="{{ route('admin.submissions.index') }}"
               class="inline-flex min-h-[44px] shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                <span aria-hidden="true">←</span>
                Kembali ke daftar
            </a>
        </div>

        {{-- Hero mengikuti identitas dashboard admin --}}
        <section class="relative mb-8 overflow-hidden rounded-3xl bg-[#06251D] px-6 py-8 shadow-xl shadow-emerald-950/10 sm:px-8 md:py-10">

            <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-emerald-400/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-28 right-1/3 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col justify-between gap-6 md:flex-row md:items-center">
                <div class="min-w-0">
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-3 py-1.5">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-300"></span>
                        <span class="text-xs font-semibold tracking-wide text-emerald-100">
                            DETAIL PENGUMPULAN
                        </span>
                    </div>

                    <h2 class="break-words text-2xl font-extrabold tracking-tight text-white sm:text-3xl md:text-4xl">
                        {{ $registration?->team_name ?? 'Nama Tim Tidak Tersedia' }}
                    </h2>

                    <p class="mt-3 text-sm font-medium text-emerald-300 sm:text-base">
                        {{ $competition?->name ?? 'Kompetisi tidak tersedia' }}
                    </p>

                    <p class="mt-3 max-w-2xl text-sm leading-6 text-emerald-50/70 sm:text-base">
                        Pantau hasil karya dan seluruh proses revisi yang telah dikirimkan oleh tim peserta.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-3">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-emerald-100/60">
                                Kode Registrasi
                            </p>
                            <p class="mt-1 break-all text-sm font-bold text-white">
                                {{ $registration?->registration_code ?? '-' }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-3">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-emerald-100/60">
                                Pengumpulan Terakhir
                            </p>
                            <p class="mt-1 text-sm font-bold text-white">
                                {{ $submission->last_submitted_at?->translatedFormat('d M Y, H:i') ?? '-' }} WIB
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Ikon dan jumlah versi --}}
                <div class="hidden shrink-0 md:block">
                    <div class="flex h-20 w-20 items-center justify-center rounded-2xl border border-white/10 bg-white/5 shadow-inner shadow-white/5">
                        <svg class="h-10 w-10 text-emerald-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 7.5 7.5 4.3 7.5-4.3M12 12v9M8 5.2l8 4.5"/>
                        </svg>
                    </div>

                    <div class="mt-4 rounded-xl border border-white/10 bg-white/5 px-5 py-4 text-right">
                        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-100/60">
                            Versi Terakhir
                        </p>
                        <p class="mt-1 text-4xl font-black tabular-nums text-white">
                            {{ $submission->latest_version }}
                        </p>
                        <p class="mt-1 text-xs text-emerald-100/60">
                            {{ $versions->count() }} total versi
                        </p>
                    </div>
                </div>

                {{-- Jumlah versi untuk layar mobile --}}
                <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 p-4 md:hidden">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-300">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-emerald-100/60">Total versi pengumpulan</p>
                        <p class="text-xl font-extrabold text-white">{{ $versions->count() }} versi</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Overview --}}
        <section class="mb-8">
            <div class="mb-5">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">
                    Overview
                </p>
                <h2 class="mt-1 text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">
                    Ringkasan Pengumpulan
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi aktivitas pengumpulan karya tim.
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                {{-- Total versi --}}
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-slate-600">Total Versi</p>
                            <p class="mt-4 text-4xl font-black tracking-tight text-slate-900 tabular-nums">
                                {{ $versions->count() }}
                            </p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-xl">
                            📚
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-slate-500">Seluruh riwayat pengumpulan</p>
                    <div class="mt-5 h-1.5 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full w-full rounded-full bg-emerald-500"></div>
                    </div>
                </article>

                {{-- Pengumpulan pertama --}}
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-blue-200 hover:shadow-lg">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-slate-600">Pengumpulan Pertama</p>
                            <p class="mt-4 text-xl font-black tracking-tight text-slate-900">
                                {{ $submission->first_submitted_at?->translatedFormat('d M Y') ?? '-' }}
                            </p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-xl">
                            🗓️
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-slate-500">
                        {{ $submission->first_submitted_at?->format('H:i') ?? '--:--' }} WIB
                    </p>
                    <div class="mt-5 h-1.5 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full w-full rounded-full bg-blue-500"></div>
                    </div>
                </article>

                {{-- Versi terbaru --}}
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-violet-200 hover:shadow-lg sm:col-span-2 xl:col-span-1">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-slate-600">Versi Terbaru</p>
                            <p class="mt-4 text-2xl font-black tracking-tight text-emerald-700">
                                Versi {{ $submission->latest_version }}
                            </p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-50 text-xl">
                            ✓
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-slate-500">Versi terakhir berhasil tersimpan</p>
                    <div class="mt-5 h-1.5 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full w-full rounded-full bg-violet-500"></div>
                    </div>
                </article>
            </div>
        </section>

        {{-- Jawaban versi terbaru --}}
        <section class="mb-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">
                        Jawaban Versi Terbaru
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Data karya yang saat ini menjadi versi terakhir tim.
                    </p>
                </div>

                @if ($latestVersion)
                    <span class="inline-flex w-fit items-center rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                        Versi {{ $latestVersion->version_number }}
                    </span>
                @endif
            </div>

            <div class="p-5 sm:p-6">
                @if ($latestVersion && $latestVersion->answers->isNotEmpty())
                    <div class="grid gap-4 lg:grid-cols-2">
                        @foreach ($latestVersion->answers as $answer)
                            <article class="min-w-0 rounded-xl border border-slate-200 p-4 transition hover:border-emerald-200 hover:shadow-sm">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <h3 class="text-sm font-bold leading-6 text-slate-800">
                                        {{ $answer->field_label }}
                                    </h3>
                                    <span class="shrink-0 rounded-md bg-slate-100 px-2 py-1 text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                        {{ $answer->field_type }}
                                    </span>
                                </div>

                                <div class="mt-3 border-t border-slate-100 pt-3 text-sm leading-6 text-slate-700">
                                    @if ($answer->field_type === 'file')
                                        @if ($answer->stored_file_path)
                                            <div class="flex min-w-0 items-start gap-3">
                                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-xl">
                                                    📎
                                                </div>

                                                <div class="min-w-0 flex-1">
                                                    <p class="break-all font-semibold text-slate-800">
                                                        {{ $answer->original_file_name ?? 'File terlampir' }}
                                                    </p>

                                                    <p class="mt-1 text-xs text-slate-500">
                                                        {{ $formatFileSize($answer->file_size) }}
                                                        @if ($answer->mime_type)
                                                            · {{ $answer->mime_type }}
                                                        @endif
                                                    </p>

                                                    {{-- Tombol preview dan download --}}
                                                    <div class="mt-3 flex flex-wrap gap-2">
                                                        <a href="{{ route('admin.submissions.answers.preview', ['submission' => $submission->id, 'answer' => $answer->id]) }}"
                                                           target="_blank"
                                                           rel="noopener noreferrer"
                                                           class="inline-flex min-h-[38px] cursor-pointer items-center justify-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-800 transition hover:border-emerald-400 hover:bg-emerald-100">
                                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                                                <circle cx="12" cy="12" r="3"/>
                                                            </svg>
                                                            Lihat File
                                                        </a>

                                                        <a href="{{ route('admin.submissions.answers.download', ['submission' => $submission->id, 'answer' => $answer->id]) }}"
                                                           class="inline-flex min-h-[38px] cursor-pointer items-center justify-center gap-2 rounded-lg bg-[#06251D] px-3 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-800">
                                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v3h16v-3"/>
                                                            </svg>
                                                            Download File
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="italic text-slate-400">Tidak ada file.</span>
                                        @endif

                                    @elseif ($answer->field_type === 'url')
                                        @if ($answer->answer_value)
                                            <a href="{{ $answer->answer_value }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="break-all font-semibold text-blue-700 underline decoration-blue-200 underline-offset-4 hover:text-blue-900">
                                                {{ $answer->answer_value }}
                                            </a>
                                        @else
                                            <span class="italic text-slate-400">Tidak diisi.</span>
                                        @endif

                                    @elseif ($answer->field_type === 'checkbox')
                                        <span class="font-semibold {{ $formatAnswer($answer) === 'Ya / Dicentang' ? 'text-emerald-700' : 'text-slate-500' }}">
                                            {{ $formatAnswer($answer) }}
                                        </span>

                                    @else
                                        @if (filled($answer->answer_value))
                                            <div class="whitespace-pre-wrap break-words">{{ $answer->answer_value }}</div>
                                        @else
                                            <span class="italic text-slate-400">Tidak diisi.</span>
                                        @endif
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-5 py-10 text-center">
                        <div class="text-3xl">📭</div>
                        <p class="mt-3 text-sm font-bold text-slate-700">
                            Belum ada jawaban pada versi terbaru.
                        </p>
                    </div>
                @endif
            </div>
        </section>

        {{-- Riwayat seluruh versi --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">
                    Submission History
                </p>
                <h2 class="mt-1 text-lg font-extrabold text-slate-900">
                    Riwayat Pengumpulan
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Seluruh versi tersimpan sebagai snapshot dan tidak saling menimpa.
                </p>
            </div>

            <div class="p-5 sm:p-6">
                @if ($versions->isNotEmpty())
                    <div class="space-y-5">
                        @foreach ($versions as $version)
                            <article class="overflow-hidden rounded-xl border border-slate-200">
                                <div class="flex flex-col justify-between gap-3 bg-slate-50 px-4 py-4 sm:flex-row sm:items-center sm:px-5">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $version->version_number === $submission->latest_version ? 'bg-emerald-600 text-white' : 'border border-slate-200 bg-white text-slate-700' }} text-sm font-extrabold">
                                            V{{ $version->version_number }}
                                        </div>

                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h3 class="text-sm font-extrabold text-slate-900">
                                                    Versi {{ $version->version_number }}
                                                </h3>

                                                @if ($version->version_number === $submission->latest_version)
                                                    <span class="rounded-md bg-emerald-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-emerald-700">
                                                        Terbaru
                                                    </span>
                                                @endif
                                            </div>

                                            <p class="mt-1 text-xs text-slate-500">
                                                {{ $version->submitted_at?->translatedFormat('d F Y, H:i') ?? '-' }} WIB
                                            </p>
                                        </div>
                                    </div>

                                    <span class="w-fit rounded-lg px-3 py-1.5 text-xs font-bold {{ $version->revision_type === 'initial' ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $version->revision_type === 'initial' ? 'Pengumpulan Awal' : 'Revisi' }}
                                    </span>
                                </div>

                                <div class="space-y-4 p-4 sm:p-5">
                                    @if ($version->participant_note)
                                        <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
                                            <p class="text-xs font-bold uppercase tracking-wide text-blue-700">
                                                Catatan Peserta
                                            </p>
                                            <p class="mt-2 whitespace-pre-wrap text-sm leading-6 text-blue-950">{{ $version->participant_note }}</p>
                                        </div>
                                    @endif

                                    @if ($version->answers->isNotEmpty())
                                        <div class="grid gap-3 lg:grid-cols-2">
                                            @foreach ($version->answers as $answer)
                                                <div class="min-w-0 rounded-xl border border-slate-200 p-4">
                                                    <div class="flex flex-wrap items-start justify-between gap-2">
                                                        <h4 class="text-sm font-bold text-slate-800">
                                                            {{ $answer->field_label }}
                                                        </h4>
                                                        <span class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                                            {{ $answer->field_type }}
                                                        </span>
                                                    </div>

                                                    <div class="mt-3 break-words text-sm leading-6 text-slate-600">
                                                        @if ($answer->field_type === 'file')
                                                            @if ($answer->stored_file_path)
                                                                <div class="flex items-start gap-2">
                                                                    <span>📎</span>

                                                                    <div class="min-w-0 flex-1">
                                                                        <p class="break-all font-semibold text-slate-800">
                                                                            {{ $answer->original_file_name ?? 'File terlampir' }}
                                                                        </p>

                                                                        <p class="mt-1 text-xs text-slate-400">
                                                                            {{ $formatFileSize($answer->file_size) }}
                                                                            @if ($answer->mime_type)
                                                                                · {{ $answer->mime_type }}
                                                                            @endif
                                                                        </p>

                                                                        {{-- Tombol preview dan download untuk setiap versi --}}
                                                                        <div class="mt-3 flex flex-wrap gap-2">
                                                                            <a href="{{ route('admin.submissions.answers.preview', ['submission' => $submission->id, 'answer' => $answer->id]) }}"
                                                                               target="_blank"
                                                                               rel="noopener noreferrer"
                                                                               class="inline-flex min-h-[36px] cursor-pointer items-center justify-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-800 transition hover:border-emerald-400 hover:bg-emerald-100">
                                                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                                                                    <circle cx="12" cy="12" r="3"/>
                                                                                </svg>
                                                                                Lihat File
                                                                            </a>

                                                                            <a href="{{ route('admin.submissions.answers.download', ['submission' => $submission->id, 'answer' => $answer->id]) }}"
                                                                               class="inline-flex min-h-[36px] cursor-pointer items-center justify-center gap-2 rounded-lg bg-[#06251D] px-3 py-2 text-xs font-bold text-white transition hover:bg-emerald-800">
                                                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v3h16v-3"/>
                                                                                </svg>
                                                                                Download File
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @else
                                                                <span class="italic text-slate-400">Tidak ada file.</span>
                                                            @endif

                                                        @elseif ($answer->field_type === 'url')
                                                            @if ($answer->answer_value)
                                                                <a href="{{ $answer->answer_value }}"
                                                                   target="_blank"
                                                                   rel="noopener noreferrer"
                                                                   class="break-all font-medium text-blue-700 underline underline-offset-4 hover:text-blue-900">
                                                                    {{ $answer->answer_value }}
                                                                </a>
                                                            @else
                                                                <span class="italic text-slate-400">Tidak diisi.</span>
                                                            @endif

                                                        @elseif ($answer->field_type === 'checkbox')
                                                            {{ $formatAnswer($answer) }}

                                                        @else
                                                            @if (filled($answer->answer_value))
                                                                <div class="whitespace-pre-wrap">{{ $answer->answer_value }}</div>
                                                            @else
                                                                <span class="italic text-slate-400">Tidak diisi.</span>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-sm italic text-slate-400">
                                            Tidak ada jawaban pada versi ini.
                                        </p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-5 py-10 text-center">
                        <div class="text-3xl">📭</div>
                        <p class="mt-3 text-sm font-bold text-slate-700">
                            Belum ada riwayat pengumpulan.
                        </p>
                    </div>
                @endif
            </div>
        </section>

        {{-- Footer halaman --}}
        <div class="mt-8 flex flex-col items-center justify-between gap-2 border-t border-slate-200 pt-5 text-xs text-slate-400 sm:flex-row">
            <p>FEST.TECH — Festival Teknologi UNUSIA</p>
            <p>Detail Pengumpulan Karya</p>
        </div>

    </div>
</main>
@endsection
