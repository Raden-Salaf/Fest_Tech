@extends('layouts.admin')

@section('title', 'Pengaturan Pengumpulan Karya')
@section('page-heading', 'Pengaturan Pengumpulan Karya')

@section('content')
@php
    // Gunakan nilai lama dari form jika validasi gagal.
    $isEnabled = (string) old(
        'is_enabled',
        (int) ($setting?->is_enabled ?? false)
    ) === '1';

    $allowRevisions = (string) old(
        'allow_revisions',
        (int) ($setting?->allow_revisions ?? true)
    ) === '1';

    // Format tanggal untuk input datetime-local.
    $opensAt = old(
        'opens_at',
        $setting?->opens_at?->format('Y-m-d\TH:i')
    );

    $deadlineAt = old(
        'deadline_at',
        $setting?->deadline_at?->format('Y-m-d\TH:i')
    );

    // Ambil jadwal kompetisi sebagai batas pengumpulan karya.
    $competitionStart = $competition->competition_start?->format('Y-m-d\TH:i');
    $competitionEnd = $competition->competition_end?->format('Y-m-d\TH:i');

    // Pastikan jadwal kompetisi sudah lengkap.
    $hasCompetitionSchedule = $competitionStart && $competitionEnd;
@endphp

<div class="mx-auto max-w-6xl space-y-7 p-4 sm:p-6 lg:p-8">

    {{-- Header halaman --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#06251D] via-[#0B3B2D] to-emerald-800 p-6 text-white shadow-xl sm:p-8">
        <div class="pointer-events-none absolute -right-16 -top-24 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 right-1/3 h-48 w-48 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-white/10 px-3 py-1.5 text-xs font-semibold text-emerald-100">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    MANAJEMEN KOMPETISI
                </div>

                <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                    Pengumpulan Karya
                </h1>

                <p class="mt-2 max-w-xl break-words text-sm leading-relaxed text-emerald-100/80">
                    Atur periode, akses, dan kebijakan revisi pengumpulan karya untuk kompetisi
                    <span class="font-bold text-white">{{ $competition->name }}</span>.
                </p>
            </div>

            {{-- Navigasi cepat pengaturan dan Form Builder --}}
            <div class="flex shrink-0 flex-col gap-2 sm:items-end">
                <a href="{{ route('admin.competitions.submission.fields.index', $competition) }}"
                    class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-400 px-5 py-3 text-sm font-bold text-emerald-950 shadow-lg shadow-emerald-950/20 transition hover:-translate-y-0.5 hover:bg-emerald-300">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <rect x="4" y="3" width="16" height="18" rx="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 8h8M8 12h8M8 16h5" />
                    </svg>
                    Kelola Form Pengumpulan
                </a>

                <a href="{{ route('admin.competitions.index') }}"
                    class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/20">
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7 7-7M3 12h18" />
                    </svg>
                    Kembali ke Kompetisi
                </a>
            </div>
        </div>
    </div>

    {{-- Ringkasan status pengaturan --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div class="flex items-start gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $isEnabled ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                    @if ($isEnabled)
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    @else
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 4h.01M5.5 19h13a2 2 0 001.73-3L13.73 4a2 2 0 00-3.46 0L3.77 16a2 2 0 001.73 3z" />
                        </svg>
                    @endif
                </div>

                <div>
                    <p class="text-sm font-bold text-slate-900">Status Pengumpulan Karya</p>
                    <p class="mt-1 text-sm leading-relaxed text-slate-500">
                        {{ $isEnabled
                            ? 'Fitur pengumpulan karya diaktifkan untuk kompetisi ini.'
                            : 'Fitur pengumpulan karya belum diaktifkan.' }}
                    </p>
                </div>
            </div>

            <span id="submission-status-badge"
                class="inline-flex w-fit items-center gap-2 rounded-full px-4 py-2 text-xs font-bold {{ $isEnabled ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                <span id="submission-status-dot"
                    class="h-2 w-2 rounded-full {{ $isEnabled ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                <span id="submission-status-text">{{ $isEnabled ? 'AKTIF' : 'NONAKTIF' }}</span>
            </span>
        </div>
    </section>

    {{-- Jadwal utama kompetisi sebagai acuan --}}
    <section class="overflow-hidden rounded-2xl border border-blue-200 bg-white shadow-sm">
        <div class="border-b border-blue-100 bg-gradient-to-r from-blue-50 to-white px-5 py-5 sm:px-7">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="17" rx="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                    </svg>
                </div>

                <div>
                    <p class="text-[10px] font-bold tracking-[0.18em] text-blue-700">ACUAN JADWAL</p>
                    <h2 class="text-lg font-bold text-slate-900">Periode Pelaksanaan Kompetisi</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Pengumpulan karya harus berada di dalam periode ini.</p>
                </div>
            </div>
        </div>

        <div class="p-5 sm:p-7">
            @if ($hasCompetitionSchedule)
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-emerald-100 bg-emerald-50/70 p-4">
                        <p class="text-xs font-semibold text-emerald-700">KOMPETISI DIMULAI</p>
                        <p class="mt-2 text-lg font-extrabold text-emerald-950">
                            {{ $competition->competition_start->translatedFormat('d F Y') }}
                        </p>
                        <p class="mt-1 text-sm font-medium text-emerald-800">
                            Pukul {{ $competition->competition_start->format('H:i') }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-rose-100 bg-rose-50/70 p-4">
                        <p class="text-xs font-semibold text-rose-700">KOMPETISI BERAKHIR</p>
                        <p class="mt-2 text-lg font-extrabold text-rose-950">
                            {{ $competition->competition_end->translatedFormat('d F Y') }}
                        </p>
                        <p class="mt-1 text-sm font-medium text-rose-800">
                            Pukul {{ $competition->competition_end->format('H:i') }}
                        </p>
                    </div>
                </div>

                <div class="mt-4 flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50 p-4">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-8h.01" />
                    </svg>

                    <p class="text-xs leading-relaxed text-blue-800">
                        Waktu pembukaan pengumpulan tidak boleh lebih awal dari jadwal mulai kompetisi.
                        Deadline pengumpulan tidak boleh melewati jadwal berakhirnya kompetisi.
                        Batas ini akan diterapkan otomatis pada pilihan tanggal di bawah.
                    </p>
                </div>
            @else
                <div class="flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 4h.01M5.5 19h13a2 2 0 001.73-3L13.73 4a2 2 0 00-3.46 0L3.77 16a2 2 0 001.73 3z" />
                    </svg>

                    <div>
                        <p class="text-sm font-bold text-amber-900">Jadwal kompetisi belum lengkap</p>
                        <p class="mt-1 text-xs leading-relaxed text-amber-800">
                            Isi tanggal mulai dan tanggal berakhir kompetisi terlebih dahulu.
                            Pengumpulan karya belum dapat diaktifkan sebelum jadwal kompetisi tersedia.
                        </p>
                        <a href="{{ route('admin.competitions.edit', $competition) }}"
                            class="mt-3 inline-flex cursor-pointer items-center gap-2 text-xs font-bold text-amber-900 underline underline-offset-4 hover:text-amber-700">
                            Atur jadwal kompetisi
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Form pengaturan --}}
    <form action="{{ route('admin.competitions.submission.update', $competition) }}"
        method="POST"
        class="space-y-6">

        @csrf
        @method('PUT')

        {{-- 01. Aktivasi fitur --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-r from-emerald-50/80 to-white px-5 py-5 sm:px-7">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-800">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m9-9H3" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-[10px] font-bold tracking-[0.18em] text-emerald-700">BAGIAN 01</p>
                        <h2 class="text-lg font-bold text-slate-900">Aktivasi Pengumpulan</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Tentukan apakah peserta dapat mengumpulkan karya.</p>
                    </div>
                </div>
            </div>

            <div class="p-5 sm:p-7">
                <div class="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-slate-50/70 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="max-w-xl">
                        <p class="text-sm font-bold text-slate-800">Aktifkan fitur pengumpulan karya</p>
                        <p class="mt-1 text-sm leading-relaxed text-slate-500">
                            Jika diaktifkan, peserta yang pendaftarannya telah disetujui dapat mengakses halaman pengumpulan karya sesuai jadwal yang ditentukan.
                        </p>
                    </div>

                    <label for="is_enabled" class="inline-flex cursor-pointer items-center gap-3 self-start sm:self-center">
                        <input type="hidden" name="is_enabled" value="0">

                        <input
                            type="checkbox"
                            id="is_enabled"
                            name="is_enabled"
                            value="1"
                            @checked($isEnabled)
                            @disabled(!$hasCompetitionSchedule)
                            class="peer sr-only"
                        >

                        <span class="relative h-7 w-12 rounded-full bg-slate-300 transition-colors duration-200 peer-checked:bg-emerald-600 peer-focus-visible:ring-4 peer-focus-visible:ring-emerald-500/20 after:absolute after:left-1 after:top-1 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-transform after:duration-200 peer-checked:after:translate-x-5 peer-disabled:cursor-not-allowed peer-disabled:opacity-50"></span>

                        <span id="is-enabled-label" class="min-w-16 text-sm font-bold {{ $isEnabled ? 'text-emerald-700' : 'text-slate-500' }}">
                            {{ $isEnabled ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </label>
                </div>

                @error('is_enabled')
                    <p class="mt-3 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror

                <div class="mt-4 flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50 p-4">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-8h.01" />
                    </svg>

                    <p class="text-xs leading-relaxed text-blue-800">
                        Menonaktifkan fitur ini tidak menghapus karya atau riwayat pengumpulan peserta yang sudah tersimpan.
                    </p>
                </div>
            </div>
        </section>

        {{-- 02. Jadwal pengumpulan --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-r from-blue-50/80 to-white px-5 py-5 sm:px-7">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="4" width="18" height="17" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-[10px] font-bold tracking-[0.18em] text-blue-700">BAGIAN 02</p>
                        <h2 class="text-lg font-bold text-slate-900">Jadwal Pengumpulan</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Atur waktu mulai dan batas akhir pengumpulan karya.</p>
                    </div>
                </div>
            </div>

            <div class="space-y-5 p-5 sm:p-7">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="opens_at" class="mb-2 block text-sm font-semibold text-slate-700">
                            Pengumpulan Dibuka
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="datetime-local"
                            id="opens_at"
                            name="opens_at"
                            value="{{ $opensAt }}"
                            min="{{ $competitionStart }}"
                            max="{{ $competitionEnd }}"
                            @required($isEnabled)
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        >

                        @error('opens_at')
                            <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs leading-relaxed text-slate-400">
                            Minimal mengikuti waktu mulai kompetisi dan maksimal mengikuti waktu akhir kompetisi.
                        </p>
                    </div>

                    <div>
                        <label for="deadline_at" class="mb-2 block text-sm font-semibold text-slate-700">
                            Deadline Pengumpulan
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="datetime-local"
                            id="deadline_at"
                            name="deadline_at"
                            value="{{ $deadlineAt }}"
                            min="{{ $opensAt ?: $competitionStart }}"
                            max="{{ $competitionEnd }}"
                            @required($isEnabled)
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        >

                        @error('deadline_at')
                            <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs leading-relaxed text-slate-400">
                            Minimal mengikuti waktu pembukaan pengumpulan dan tidak boleh melewati akhir kompetisi.
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-3 rounded-xl border border-amber-100 bg-amber-50 p-4">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                    </svg>

                    <p class="text-xs leading-relaxed text-amber-800">
                        Batas tanggal mengikuti jadwal kompetisi. Jika jadwal kompetisi diubah, batas pilihan pengumpulan akan ikut diperbarui ketika halaman ini dibuka kembali.
                    </p>
                </div>
            </div>
        </section>

        {{-- 03. Kebijakan revisi --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-r from-violet-50/80 to-white px-5 py-5 sm:px-7">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-100 text-violet-700">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 4l4 4M4 20l4-.8L19 8a2.8 2.8 0 00-4-4L4 15l-1 5z" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-[10px] font-bold tracking-[0.18em] text-violet-700">BAGIAN 03</p>
                        <h2 class="text-lg font-bold text-slate-900">Kebijakan Revisi</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Tentukan apakah peserta boleh memperbarui karya.</p>
                    </div>
                </div>
            </div>

            <div class="p-5 sm:p-7">
                <div class="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-slate-50/70 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="max-w-xl">
                        <p class="text-sm font-bold text-slate-800">Izinkan peserta melakukan revisi</p>
                        <p class="mt-1 text-sm leading-relaxed text-slate-500">
                            Peserta dapat memperbarui jawaban atau mengganti berkas yang sudah dikumpulkan selama periode pengumpulan masih berlangsung.
                        </p>
                    </div>

                    <label for="allow_revisions" class="inline-flex cursor-pointer items-center gap-3 self-start sm:self-center">
                        <input type="hidden" name="allow_revisions" value="0">

                        <input
                            type="checkbox"
                            id="allow_revisions"
                            name="allow_revisions"
                            value="1"
                            @checked($allowRevisions)
                            class="peer sr-only"
                        >

                        <span class="relative h-7 w-12 rounded-full bg-slate-300 transition-colors duration-200 peer-checked:bg-violet-600 peer-focus-visible:ring-4 peer-focus-visible:ring-violet-500/20 after:absolute after:left-1 after:top-1 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-transform after:duration-200 peer-checked:after:translate-x-5"></span>

                        <span id="allow-revisions-label" class="min-w-16 text-sm font-bold {{ $allowRevisions ? 'text-violet-700' : 'text-slate-500' }}">
                            {{ $allowRevisions ? 'Diizinkan' : 'Dilarang' }}
                        </span>
                    </label>
                </div>

                @error('allow_revisions')
                    <p class="mt-3 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror

                <div class="mt-4 flex items-start gap-3 rounded-xl border border-violet-100 bg-violet-50 p-4">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-violet-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-8h.01" />
                    </svg>

                    <p class="text-xs leading-relaxed text-violet-800">
                        Setiap revisi yang berhasil dikirim akan disimpan sebagai versi baru. Riwayat versi sebelumnya tetap tersedia.
                    </p>
                </div>
            </div>
        </section>

        {{-- Tombol aksi --}}
        <div class="flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-5">
            <p class="hidden text-xs leading-relaxed text-slate-400 sm:block">
                Periksa kembali jadwal dan kebijakan sebelum menyimpan pengaturan.
            </p>

            <div class="flex flex-col-reverse gap-3 sm:flex-row">
                <a href="{{ route('admin.competitions.index') }}"
                    class="inline-flex cursor-pointer items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                    class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-emerald-600 px-7 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-700/20 transition hover:-translate-y-0.5 hover:from-emerald-800 hover:to-emerald-700 hover:shadow-emerald-700/30">
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Pengaturan
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Interaksi toggle dan batas tanggal --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const enabledToggle = document.getElementById('is_enabled');
        const enabledLabel = document.getElementById('is-enabled-label');
        const statusBadge = document.getElementById('submission-status-badge');
        const statusDot = document.getElementById('submission-status-dot');
        const statusText = document.getElementById('submission-status-text');

        const opensAtInput = document.getElementById('opens_at');
        const deadlineInput = document.getElementById('deadline_at');

        const revisionToggle = document.getElementById('allow_revisions');
        const revisionLabel = document.getElementById('allow-revisions-label');

        // Simpan batas jadwal kompetisi dari atribut input.
        const competitionStart = opensAtInput?.getAttribute('min') || '';

        // Perbarui batas minimum deadline mengikuti waktu pembukaan.
        function updateDeadlineMinimum() {
            if (!deadlineInput) {
                return;
            }

            deadlineInput.min = opensAtInput?.value || competitionStart;
        }

        // Batasi waktu pembukaan agar tetap berada dalam periode kompetisi.
        if (opensAtInput) {
            opensAtInput.addEventListener('change', function () {
                updateDeadlineMinimum();

                // Jika deadline lebih awal dari pembukaan, kosongkan nilainya.
                if (
                    deadlineInput?.value &&
                    deadlineInput.value < this.value
                ) {
                    deadlineInput.value = '';
                }
            });
        }

        // Terapkan batas minimum deadline ketika halaman pertama kali dibuka.
        updateDeadlineMinimum();

        // Sesuaikan tampilan status ketika fitur diaktifkan atau dinonaktifkan.
        if (enabledToggle) {
            enabledToggle.addEventListener('change', function () {
                const enabled = this.checked;

                if (enabledLabel) {
                    enabledLabel.textContent = enabled ? 'Aktif' : 'Nonaktif';
                    enabledLabel.classList.toggle('text-emerald-700', enabled);
                    enabledLabel.classList.toggle('text-slate-500', !enabled);
                }

                if (statusBadge && statusDot && statusText) {
                    statusText.textContent = enabled ? 'AKTIF' : 'NONAKTIF';

                    statusBadge.classList.toggle('bg-emerald-100', enabled);
                    statusBadge.classList.toggle('text-emerald-800', enabled);
                    statusBadge.classList.toggle('bg-slate-100', !enabled);
                    statusBadge.classList.toggle('text-slate-600', !enabled);

                    statusDot.classList.toggle('bg-emerald-500', enabled);
                    statusDot.classList.toggle('bg-slate-400', !enabled);
                }

                // Jadwal wajib diisi hanya ketika fitur pengumpulan diaktifkan.
                if (opensAtInput && deadlineInput) {
                    opensAtInput.required = enabled;
                    deadlineInput.required = enabled;
                }
            });
        }

        // Perbarui label kebijakan revisi.
        if (revisionToggle && revisionLabel) {
            revisionToggle.addEventListener('change', function () {
                revisionLabel.textContent = this.checked ? 'Diizinkan' : 'Dilarang';

                revisionLabel.classList.toggle('text-violet-700', this.checked);
                revisionLabel.classList.toggle('text-slate-500', !this.checked);
            });
        }
    });
</script>
@endsection
