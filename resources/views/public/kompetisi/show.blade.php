@extends('layouts.app')

@section('title', $competition->name . ' - Festival Teknologi UNUSIA')

@section('content')

@php
    // Periksa apakah peserta yang login berhak menggunakan Twibbon.
    $hasApprovedTwibbon = auth()->check()
        && auth()->user()->role === 'participant'
        && $competition->twibbonTemplate?->is_active
        && $competition->registrations()
            ->where('user_id', auth()->id())
            ->where('verification_status', 'approved')
            ->exists();

    // Siapkan jadwal countdown dari database.
    $countdownSchedules = [];

    // Jadwal pendaftaran.
    if ($competition->registration_start && $competition->registration_end) {
        $countdownSchedules[] = [
            'label' => 'Pendaftaran',
            'start' => $competition->registration_start->toIso8601String(),
            'end' => $competition->registration_end->toIso8601String(),
        ];
    }

    // Jadwal pelaksanaan kompetisi.
    if ($competition->competition_start && $competition->competition_end) {
        $countdownSchedules[] = [
            'label' => 'Pelaksanaan Kompetisi',
            'start' => $competition->competition_start->toIso8601String(),
            'end' => $competition->competition_end->toIso8601String(),
        ];
    }

    // Jadwal pengumpulan karya hanya digunakan jika fitur aktif.
    $submissionSetting = $competition->submissionSetting;

    if (
        $submissionSetting
        && $submissionSetting->is_enabled
        && $submissionSetting->opens_at
        && $submissionSetting->deadline_at
    ) {
        $countdownSchedules[] = [
            'label' => 'Pengumpulan Karya',
            'start' => $submissionSetting->opens_at->toIso8601String(),
            'end' => $submissionSetting->deadline_at->toIso8601String(),
        ];
    }

    // Tentukan apakah jadwal pengumpulan karya layak ditampilkan di timeline.
    $hasSubmissionSchedule = $submissionSetting
        && $submissionSetting->is_enabled
        && $submissionSetting->opens_at
        && $submissionSetting->deadline_at;
@endphp

<div class="min-h-screen bg-[#F3F8F5]">

    {{-- HERO DETAIL KOMPETISI --}}
    <section class="relative isolate overflow-hidden bg-[#031A14]">

        @if ($competition->thumbnail)
            <img
                src="{{ asset('storage/' . $competition->thumbnail) }}"
                alt="{{ $competition->name }}"
                class="absolute inset-0 h-full w-full object-cover opacity-25"
            >
        @endif

        <div class="absolute inset-0 bg-gradient-to-br from-[#031A14] via-[#06251D]/95 to-[#087B48]/40"></div>

        <div class="absolute -right-24 -top-32 h-96 w-96 rounded-full border-[60px] border-emerald-400/5"></div>
        <div class="absolute -bottom-40 -left-20 h-96 w-96 rounded-full bg-emerald-500/10 blur-3xl"></div>

        <div class="relative z-10 mx-auto max-w-7xl px-5 pb-16 pt-10 sm:px-8 sm:pb-20 lg:px-12">

            <a
                href="{{ route('kompetisi.index') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-300 transition hover:text-white"
            >
                <span aria-hidden="true">←</span>
                Kembali ke daftar kompetisi
            </a>

            <div class="mt-12 max-w-4xl">

                <div class="mb-6 flex flex-wrap items-center gap-3">

                    <span class="rounded-full bg-emerald-400 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-[#03251B]">
                        {{ $competition->type === 'team' ? 'Kompetisi Tim' : 'Kompetisi Individu' }}
                    </span>

                    <span class="rounded-full border border-white/20 bg-white/10 px-4 py-1.5 text-xs font-semibold capitalize text-white backdrop-blur-sm">
                        {{ str_replace('_', ' ', $competition->status) }}
                    </span>

                </div>

                <h1 class="text-4xl font-black leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                    {{ $competition->name }}
                </h1>

                {{-- Hero hanya berisi identitas kompetisi, tanpa mengulang deskripsi kartu. --}}
                <div class="mt-9 flex flex-wrap items-center gap-4">

                    @if ($isQuotaFull)
                        <span class="inline-flex items-center gap-2 rounded-full bg-red-500/15 px-5 py-3 text-sm font-bold text-red-300 ring-1 ring-red-400/30">
                            <span class="h-2 w-2 rounded-full bg-red-400"></span>
                            Kuota Penuh
                        </span>
                    @elseif ($canRegister)
                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-400/15 px-5 py-3 text-sm font-bold text-emerald-300 ring-1 ring-emerald-400/30">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            Pendaftaran Dibuka
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-5 py-3 text-sm font-bold text-slate-300 ring-1 ring-white/15">
                            <span class="h-2 w-2 rounded-full bg-slate-400"></span>
                            Pendaftaran Belum Tersedia
                        </span>
                    @endif

                    <a
                        href="#deskripsi-kompetisi"
                        class="inline-flex items-center gap-2 rounded-full border border-white/30 px-5 py-3 text-sm font-bold text-white transition hover:border-emerald-400 hover:bg-emerald-400 hover:text-[#03251B]"
                    >
                        Lihat Informasi
                        <span aria-hidden="true">↓</span>
                    </a>

                </div>

            </div>

        </div>
    </section>


    {{-- MAIN CONTENT --}}
    <main class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16 lg:px-12">

        <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_340px] lg:gap-12">

            {{-- LEFT CONTENT --}}
            <div class="min-w-0 space-y-12">

                {{-- DESKRIPSI LENGKAP KOMPETISI --}}
                @if (filled($competition->description))
                    <section id="deskripsi-kompetisi" class="scroll-mt-24">

                        <div class="mb-7">
                            <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-700">
                                Competition Description
                            </p>

                            <h2 class="mt-3 text-2xl font-black tracking-tight text-[#10251E] sm:text-3xl">
                                Mengenal Kompetisi
                            </h2>

                            <p class="mt-3 text-sm leading-7 text-slate-600">
                                Informasi lengkap mengenai gambaran, mekanisme, dan pelaksanaan kompetisi.
                            </p>
                        </div>

                        {{-- Panel khusus agar deskripsi panjang nyaman dibaca. --}}
                        <article class="relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-[0_12px_40px_-20px_rgba(6,37,29,0.18)]">

                            {{-- Aksen dekoratif bagian atas. --}}
                            <div class="h-1.5 w-full bg-gradient-to-r from-emerald-700 via-emerald-400 to-cyan-400"></div>

                            <div class="p-6 sm:p-9 lg:p-10">

                                <div class="mb-7 flex items-center gap-3">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100">
                                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-emerald-700">
                                            Informasi Resmi
                                        </p>

                                        <h3 class="mt-1 text-base font-extrabold text-[#10251E] sm:text-lg">
                                            {{ $competition->name }}
                                        </h3>
                                    </div>
                                </div>

                                {{-- Batasi lebar teks agar nyaman dibaca pada layar lebar. --}}
                                <div class="max-w-4xl border-t border-slate-100 pt-7">

                                    <div class="whitespace-pre-line break-words text-[15px] leading-8 text-slate-700 sm:text-base sm:leading-[2.1]">
                                        {{ $competition->description }}
                                    </div>

                                </div>

                                <div class="mt-8 flex items-center gap-3 border-t border-slate-100 pt-6">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>

                                    <p class="text-xs font-medium leading-relaxed text-slate-400">
                                        Informasi kompetisi resmi Festival Teknologi UNUSIA.
                                    </p>
                                </div>

                            </div>
                        </article>

                    </section>
                @endif


                {{-- INFORMASI KOMPETISI --}}
                <section id="informasi-kompetisi" class="scroll-mt-24">

                    <div class="mb-7">
                        <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-700">
                            Competition Overview
                        </p>

                        <h2 class="mt-3 text-2xl font-black tracking-tight text-[#10251E] sm:text-3xl">
                            Informasi Kompetisi
                        </h2>

                        <p class="mt-3 text-sm leading-7 text-slate-600">
                            Ringkasan informasi, kategori, dan kapasitas peserta.
                        </p>
                    </div>

                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                        <div class="grid gap-px bg-slate-200 sm:grid-cols-2">

                            <div class="bg-white p-5 sm:p-6">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Jenis Kompetisi
                                </p>

                                <p class="mt-2 text-base font-bold text-[#10251E]">
                                    {{ $competition->type === 'team' ? 'Tim' : 'Individu' }}
                                </p>
                            </div>

                            <div class="bg-white p-5 sm:p-6">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Status
                                </p>

                                <p class="mt-2 text-base font-bold capitalize text-[#10251E]">
                                    {{ str_replace('_', ' ', $competition->status) }}
                                </p>
                            </div>

                            <div class="bg-white p-5 sm:p-6">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Kuota Peserta
                                </p>

                                @if ($competition->quota !== null)
                                    <p class="mt-2 text-base font-bold text-[#10251E]">
                                        {{ $totalRegistrations }} / {{ $competition->quota }} peserta
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        Sisa kuota:
                                        {{ max(0, $competition->quota - $totalRegistrations) }} peserta
                                    </p>
                                @else
                                    <p class="mt-2 text-base font-bold text-[#10251E]">
                                        Tidak dibatasi
                                    </p>
                                @endif
                            </div>

                            <div class="bg-white p-5 sm:p-6">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Anggota Tim
                                </p>

                                <p class="mt-2 text-base font-bold text-[#10251E]">
                                    @if ($competition->type === 'team')
                                        {{ $competition->min_team_members ?? '-' }}
                                        –
                                        {{ $competition->max_team_members ?? '-' }}
                                        orang
                                    @else
                                        Individu
                                    @endif
                                </p>
                            </div>

                        </div>

                    </div>
                </section>


                {{-- JADWAL KOMPETISI --}}
                <section>

                    <div class="mb-7">
                        <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-700">
                            Important Dates
                        </p>

                        <h2 class="mt-3 text-2xl font-black tracking-tight text-[#10251E] sm:text-3xl">
                            Jadwal Kompetisi
                        </h2>
                    </div>

                    {{-- COUNTDOWN KOMPETISI --}}
                    <div
                        id="competitionCountdown"
                        class="relative isolate mb-7 overflow-hidden rounded-3xl bg-[#06251D] p-6 text-white shadow-xl shadow-emerald-950/10 sm:p-8"
                        data-schedules='@json($countdownSchedules)'
                    >
                        <div class="pointer-events-none absolute -right-16 -top-20 -z-10 h-64 w-64 rounded-full bg-emerald-400/15 blur-3xl"></div>
                        <div class="pointer-events-none absolute -bottom-20 -left-16 -z-10 h-56 w-56 rounded-full bg-cyan-400/10 blur-3xl"></div>

                        <div class="relative">

                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-3 py-1.5 text-[10px] font-black uppercase tracking-[0.2em] text-emerald-200">
                                    <span id="countdownIndicator" class="h-2 w-2 rounded-full bg-emerald-400"></span>
                                    Live Countdown
                                </span>

                                <span class="text-xs font-semibold text-emerald-100/60">
                                    Waktu Indonesia Barat · WIB
                                </span>
                            </div>

                            <p id="countdownPhase" class="mt-6 text-sm font-semibold text-emerald-300">
                                Memuat jadwal...
                            </p>

                            <h3 id="countdownTitle" class="mt-2 text-2xl font-black tracking-tight sm:text-3xl">
                                Menghitung waktu
                            </h3>

                            <p id="countdownDescription" class="mt-2 text-sm leading-6 text-emerald-50/60">
                                Mengambil jadwal kompetisi.
                            </p>

                            <div id="countdownNumbers" class="mt-8 grid grid-cols-4 gap-2 sm:gap-4">

                                @foreach ([
                                    ['id' => 'countdownDays', 'label' => 'Hari'],
                                    ['id' => 'countdownHours', 'label' => 'Jam'],
                                    ['id' => 'countdownMinutes', 'label' => 'Menit'],
                                    ['id' => 'countdownSeconds', 'label' => 'Detik'],
                                ] as $unit)

                                    <div class="rounded-2xl border border-white/10 bg-white/[0.07] px-2 py-4 text-center backdrop-blur-sm sm:px-4 sm:py-5">
                                        <p
                                            id="{{ $unit['id'] }}"
                                            class="text-2xl font-black tabular-nums text-white sm:text-4xl"
                                        >
                                            00
                                        </p>

                                        <p class="mt-2 text-[10px] font-bold uppercase tracking-wider text-emerald-200/60 sm:text-xs">
                                            {{ $unit['label'] }}
                                        </p>
                                    </div>

                                @endforeach

                            </div>

                            <div class="mt-6 flex items-center gap-2 border-t border-white/10 pt-5">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>

                                <p id="countdownFooter" class="text-xs leading-5 text-emerald-100/50">
                                    Jadwal mengikuti pengaturan resmi kompetisi.
                                </p>
                            </div>

                        </div>
                    </div>

                    {{-- TIMELINE JADWAL --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                        <div class="space-y-7">

                            {{-- 1. PENDAFTARAN DIMULAI --}}
                            <div class="flex gap-4">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-lg text-emerald-800">
                                    <span aria-hidden="true">✦</span>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold text-[#10251E]">
                                        Pendaftaran Dimulai
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $competition->registration_start?->format('d F Y, H:i') ?? 'Belum ditentukan' }}
                                    </p>
                                </div>
                            </div>

                            <div class="ml-5 h-5 border-l-2 border-dashed border-emerald-200"></div>

                            {{-- 2. PENUTUPAN PENDAFTARAN --}}
                            <div class="flex gap-4">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-lg text-amber-800">
                                    <span aria-hidden="true">◷</span>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold text-[#10251E]">
                                        Penutupan Pendaftaran
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $competition->registration_end?->format('d F Y, H:i') ?? 'Belum ditentukan' }}
                                    </p>
                                </div>
                            </div>

                            <div class="ml-5 h-5 border-l-2 border-dashed border-blue-200"></div>

                            {{-- 3. PELAKSANAAN LOMBA --}}
                            <div class="flex gap-4">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-lg text-blue-800">
                                    <span aria-hidden="true">⚑</span>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold text-[#10251E]">
                                        Pelaksanaan Lomba
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $competition->competition_start?->format('d F Y, H:i') ?? 'Belum ditentukan' }}
                                    </p>
                                </div>
                            </div>

                            {{-- 4 DAN 5. JADWAL PENGUMPULAN KARYA --}}
                            @if ($hasSubmissionSchedule)

                                <div class="ml-5 h-5 border-l-2 border-dashed border-cyan-200"></div>

                                {{-- 4. PEMBUKAAN PENGUMPULAN KARYA --}}
                                <div class="flex gap-4">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-cyan-100 text-lg text-cyan-800">
                                        <span aria-hidden="true">↗</span>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-bold text-[#10251E]">
                                            Pembukaan Pengumpulan Karya
                                        </p>

                                        <p class="mt-1 text-sm text-slate-500">
                                            {{ $submissionSetting->opens_at->format('d F Y, H:i') }}
                                        </p>

                                        <p class="mt-1 text-xs leading-5 text-cyan-700">
                                            Peserta yang telah memenuhi persyaratan dapat mulai mengumpulkan karya.
                                        </p>
                                    </div>
                                </div>

                                <div class="ml-5 h-5 border-l-2 border-dashed border-rose-200"></div>

                                {{-- 5. PENUTUPAN PENGUMPULAN KARYA --}}
                                <div class="flex gap-4">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-lg text-rose-800">
                                        <span aria-hidden="true">⌛</span>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-bold text-[#10251E]">
                                            Penutupan Pengumpulan Karya
                                        </p>

                                        <p class="mt-1 text-sm text-slate-500">
                                            {{ $submissionSetting->deadline_at->format('d F Y, H:i') }}
                                        </p>

                                        <p class="mt-1 text-xs leading-5 text-rose-700">
                                            Pastikan karya sudah dikirim sebelum batas waktu pengumpulan berakhir.
                                        </p>
                                    </div>
                                </div>

                            @endif

                            <div class="ml-5 h-5 border-l-2 border-dashed border-purple-200"></div>

                            {{-- 6. PELAKSANAAN BERAKHIR --}}
                            <div class="flex gap-4">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-purple-100 text-lg text-purple-800">
                                    <span aria-hidden="true">✓</span>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold text-[#10251E]">
                                        Pelaksanaan Berakhir
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $competition->competition_end?->format('d F Y, H:i') ?? 'Belum ditentukan' }}
                                    </p>
                                </div>
                            </div>

                        </div>

                    </div>
                </section>


                {{-- PENANGGUNG JAWAB --}}
                @if ($competition->personInCharge)
                    @php
                        $personInCharge = $competition->personInCharge;
                    @endphp

                    <section>

                        <div class="mb-7">
                            <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-700">
                                Contact Person
                            </p>

                            <h2 class="mt-3 text-2xl font-black tracking-tight text-[#10251E] sm:text-3xl">
                                Penanggung Jawab Kompetisi
                            </h2>

                            <p class="mt-3 text-sm leading-7 text-slate-600">
                                Hubungi penanggung jawab berikut untuk informasi terkait kompetisi ini.
                            </p>
                        </div>

                        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                            <div class="flex flex-col sm:flex-row">

                                <div class="flex shrink-0 items-center justify-center bg-[#06251D] p-7 sm:w-56">

                                    @if ($personInCharge->photo)
                                        <img
                                            src="{{ asset('storage/' . $personInCharge->photo) }}"
                                            alt="{{ $personInCharge->name }}"
                                            class="h-40 w-40 rounded-2xl object-cover shadow-lg"
                                            loading="lazy"
                                        >
                                    @else
                                        <div class="flex h-32 w-32 items-center justify-center rounded-full bg-emerald-400 text-5xl font-black text-[#03251B]">
                                            {{ strtoupper(substr($personInCharge->name, 0, 1)) }}
                                        </div>
                                    @endif

                                </div>

                                <div class="min-w-0 flex-1 p-6 sm:p-8">

                                    <h3 class="text-xl font-black text-[#10251E]">
                                        {{ $personInCharge->name }}
                                    </h3>

                                    @if ($personInCharge->position)
                                        <p class="mt-2 font-semibold text-emerald-700">
                                            {{ $personInCharge->position }}
                                        </p>
                                    @endif

                                    @if ($personInCharge->institution)
                                        <p class="mt-1 text-sm text-slate-500">
                                            {{ $personInCharge->institution }}
                                        </p>
                                    @endif

                                    @if ($personInCharge->bio)
                                        <p class="mt-5 text-sm leading-7 text-slate-600">
                                            {{ $personInCharge->bio }}
                                        </p>
                                    @endif

                                    @if ($personInCharge->email || $personInCharge->phone)
                                        <div class="mt-6 space-y-3 border-t border-slate-100 pt-5">

                                            @if ($personInCharge->email)
                                                <div class="flex items-center gap-3 text-sm text-slate-600">
                                                    <span aria-hidden="true">✉</span>

                                                    <a
                                                        href="mailto:{{ $personInCharge->email }}"
                                                        class="break-all transition hover:text-emerald-700"
                                                    >
                                                        {{ $personInCharge->email }}
                                                    </a>
                                                </div>
                                            @endif

                                            @if ($personInCharge->phone)
                                                <div class="flex items-center gap-3 text-sm text-slate-600">
                                                    <span aria-hidden="true">☎</span>

                                                    <a
                                                        href="tel:{{ $personInCharge->phone }}"
                                                        class="transition hover:text-emerald-700"
                                                    >
                                                        {{ $personInCharge->phone }}
                                                    </a>
                                                </div>
                                            @endif

                                        </div>
                                    @endif

                                </div>

                            </div>

                        </article>
                    </section>
                @endif


                {{-- DEWAN JURI --}}
                <section>

                    <div class="mb-7">
                        <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-700">
                            Meet the Experts
                        </p>

                        <h2 class="mt-3 text-2xl font-black tracking-tight text-[#10251E] sm:text-3xl">
                            Dewan Juri
                        </h2>

                        <p class="mt-3 text-sm leading-7 text-slate-600">
                            Para profesional yang akan menilai kompetisi {{ $competition->name }}.
                        </p>
                    </div>

                    @if ($competition->judges->isNotEmpty())

                        <div class="grid gap-6 sm:grid-cols-2">

                            @foreach ($competition->judges as $judge)

                                <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg">

                                    {{-- Foto juri --}}
                                    @if ($judge->photo)

                                        <button
                                            type="button"
                                            class="relative block h-64 w-full cursor-zoom-in overflow-hidden bg-slate-100"
                                            onclick="openJudgePhoto(
                                                '{{ asset('storage/' . $judge->photo) }}',
                                                @js($judge->name)
                                            )"
                                            aria-label="Lihat foto {{ $judge->name }}"
                                        >
                                            <img
                                                src="{{ asset('storage/' . $judge->photo) }}"
                                                alt="{{ $judge->name }}"
                                                class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                                                loading="lazy"
                                            >

                                            <span class="absolute inset-0 flex items-center justify-center bg-black/0 text-white opacity-0 transition group-hover:bg-black/30 group-hover:opacity-100">
                                                <span class="rounded-full bg-black/60 px-5 py-2.5 text-sm font-semibold">
                                                    Lihat Foto
                                                </span>
                                            </span>
                                        </button>

                                    @else

                                        <div class="flex h-64 items-center justify-center bg-gradient-to-br from-[#0B382B] to-[#031A14]">
                                            <div class="flex h-28 w-28 items-center justify-center rounded-full bg-emerald-400 text-5xl font-black text-[#03251B]">
                                                {{ strtoupper(substr($judge->name, 0, 1)) }}
                                            </div>
                                        </div>

                                    @endif

                                    {{-- Informasi juri --}}
                                    <div class="p-6">

                                        <h3 class="text-lg font-black text-[#10251E]">
                                            {{ $judge->name }}
                                        </h3>

                                        @if ($judge->position)
                                            <p class="mt-2 text-sm font-semibold text-emerald-700">
                                                {{ $judge->position }}
                                            </p>
                                        @endif

                                        @if ($judge->institution)
                                            <p class="mt-1 text-sm text-slate-500">
                                                {{ $judge->institution }}
                                            </p>
                                        @endif

                                        @if ($judge->expertise)
                                            <div class="mt-4">
                                                <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-800">
                                                    {{ $judge->expertise }}
                                                </span>
                                            </div>
                                        @endif

                                        @if ($judge->bio)
                                            <p class="mt-4 text-sm leading-7 text-slate-600">
                                                {{ $judge->bio }}
                                            </p>
                                        @endif

                                    </div>

                                </article>

                            @endforeach

                        </div>

                    @else

                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">

                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-2xl">
                                ⚖
                            </div>

                            <h3 class="mt-5 font-bold text-[#10251E]">
                                Juri Belum Diumumkan
                            </h3>

                            <p class="mt-2 text-sm text-slate-500">
                                Informasi dewan juri untuk kompetisi ini akan segera diumumkan.
                            </p>

                        </div>

                    @endif

                </section>

            </div>


            {{-- RIGHT SIDEBAR --}}
            <aside class="space-y-6 lg:sticky lg:top-8 lg:self-start">

                {{-- REGISTRATION CARD --}}
                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <div class="bg-[#06251D] px-6 py-6 text-white">

                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-300">
                            Join the Competition
                        </p>

                        <h2 class="mt-3 text-xl font-black">
                            Pendaftaran Kompetisi
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-slate-300">
                            Siapkan dirimu dan jadilah bagian dari Festival Teknologi UNUSIA.
                        </p>

                    </div>

                    <div class="p-6">

                        @if ($isQuotaFull)

                            <div class="rounded-xl border border-red-200 bg-red-50 p-4">

                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-red-100 font-black text-red-700">
                                        !
                                    </span>

                                    <div>
                                        <p class="text-sm font-bold text-red-700">
                                            Kuota Telah Terpenuhi
                                        </p>

                                        <p class="mt-1 text-xs text-red-600">
                                            Pendaftaran saat ini ditutup.
                                        </p>
                                    </div>
                                </div>

                                <p class="mt-4 text-sm leading-6 text-slate-600">
                                    Terdapat {{ $totalRegistrations }} peserta dari total
                                    {{ $competition->quota }} kuota yang tersedia.
                                </p>

                            </div>

                        @elseif ($canRegister)

                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>

                                <p class="text-sm font-bold text-emerald-700">
                                    Pendaftaran sedang dibuka
                                </p>
                            </div>

                            <p class="mt-3 text-sm leading-6 text-slate-600">
                                Jangan lewatkan kesempatan ini. Segera daftarkan dirimu!
                            </p>

                            @if ($competition->quota !== null)
                                <div class="mt-5 rounded-xl bg-emerald-50 p-4">
                                    <p class="text-xs font-semibold text-emerald-800">
                                        Sisa kuota tersedia
                                    </p>

                                    <p class="mt-1 text-2xl font-black text-[#10251E]">
                                        {{ max(0, $competition->quota - $totalRegistrations) }}
                                        <span class="text-sm font-semibold text-slate-500">peserta</span>
                                    </p>
                                </div>
                            @endif

                            <a
                                href="{{ route('kompetisi.register', $competition->slug) }}"
                                class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-700 px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                            >
                                Daftar Sekarang
                                <span aria-hidden="true">→</span>
                            </a>

                        @else

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">

                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full bg-slate-400"></span>

                                    <p class="text-sm font-bold text-slate-700">
                                        Pendaftaran Belum Tersedia
                                    </p>
                                </div>

                                <p class="mt-3 text-sm leading-6 text-slate-500">
                                    Silakan pantau halaman ini untuk mendapatkan informasi pembukaan pendaftaran.
                                </p>

                            </div>

                        @endif

                    </div>

                </section>


                {{-- QUICK ACCESS TWIBBON --}}
                @if ($hasApprovedTwibbon)

                    <section class="group relative isolate overflow-hidden rounded-2xl border border-emerald-300/40 bg-[#06251D] shadow-lg shadow-emerald-950/10 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-emerald-900/20">

                        <div class="pointer-events-none absolute -right-12 -top-16 -z-10 h-44 w-44 rounded-full bg-emerald-400/20 blur-3xl"></div>
                        <div class="pointer-events-none absolute -bottom-16 -left-12 -z-10 h-40 w-40 rounded-full bg-cyan-400/10 blur-3xl"></div>

                        <div class="relative p-6">

                            <div class="flex items-center justify-between gap-3">

                                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-3 py-1.5 text-[10px] font-black uppercase tracking-[0.18em] text-emerald-200">
                                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
                                    Participant Exclusive
                                </span>

                                <span class="text-2xl">🎨</span>

                            </div>

                            <h3 class="mt-5 text-xl font-black leading-tight text-white">
                                Your Moment.
                                <span class="text-emerald-300">Your Creativity.</span>
                            </h3>

                            <p class="mt-3 text-sm leading-6 text-emerald-50/70">
                                Pendaftaranmu sudah diterima! Sekarang buat Twibbon resmi
                                {{ $competition->name }} dan tunjukkan bahwa kamu bagian dari FEST.TECH.
                            </p>

                            <a
                                href="{{ route('kompetisi.twibbon', $competition->slug) }}"
                                class="mt-6 inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-400 to-cyan-400 px-5 py-3.5 text-sm font-black text-[#03251B] shadow-lg shadow-emerald-950/20 transition duration-300 hover:-translate-y-0.5 hover:from-emerald-300 hover:to-cyan-300 hover:shadow-xl"
                            >
                                <span>✨</span>
                                Buat Twibbon FEST.TECH
                                <span aria-hidden="true">→</span>
                            </a>

                            <p class="mt-4 text-center text-[11px] font-medium text-emerald-100/50">
                                Official Twibbon • Festival Teknologi UNUSIA
                            </p>

                        </div>
                    </section>

                @endif


                {{-- QUICK INFORMATION --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                    <h3 class="font-black text-[#10251E]">
                        Ringkasan Kompetisi
                    </h3>

                    <div class="mt-5 space-y-4">

                        <div class="flex items-start justify-between gap-3">
                            <span class="text-sm text-slate-500">Jenis</span>

                            <span class="text-right text-sm font-bold text-[#10251E]">
                                {{ $competition->type === 'team' ? 'Tim' : 'Individu' }}
                            </span>
                        </div>

                        <div class="flex items-start justify-between gap-3">
                            <span class="text-sm text-slate-500">Kuota</span>

                            <span class="text-right text-sm font-bold text-[#10251E]">
                                {{ $competition->quota ?? 'Tidak dibatasi' }}
                            </span>
                        </div>

                        @if ($competition->type === 'team')
                            <div class="flex items-start justify-between gap-3">
                                <span class="text-sm text-slate-500">Anggota Tim</span>

                                <span class="text-right text-sm font-bold text-[#10251E]">
                                    {{ $competition->min_team_members ?? '-' }}
                                    –
                                    {{ $competition->max_team_members ?? '-' }}
                                </span>
                            </div>
                        @endif

                        <div class="flex items-start justify-between gap-3">
                            <span class="text-sm text-slate-500">Status</span>

                            <span class="text-right text-sm font-bold capitalize text-[#10251E]">
                                {{ str_replace('_', ' ', $competition->status) }}
                            </span>
                        </div>

                    </div>

                </section>

            </aside>

        </div>

    </main>

</div>


{{-- MODAL FOTO JURI --}}
<div
    id="judgePhotoModal"
    class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/90 p-4"
    onclick="closeJudgePhoto()"
    role="dialog"
    aria-modal="true"
    aria-label="Pratinjau foto juri"
>
    <button
        type="button"
        onclick="closeJudgePhoto()"
        class="absolute right-5 top-5 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-2xl text-white transition hover:bg-white/20"
        aria-label="Tutup foto"
    >
        &times;
    </button>

    <div
        class="flex max-h-full max-w-5xl flex-col items-center"
        onclick="event.stopPropagation()"
    >
        <img
            id="judgePhotoPreview"
            src=""
            alt=""
            class="max-h-[80vh] max-w-full rounded-lg object-contain shadow-2xl"
        >

        <p
            id="judgePhotoName"
            class="mt-4 text-center text-lg font-semibold text-white"
        ></p>
    </div>
</div>


{{-- JAVASCRIPT LIGHTBOX FOTO JURI --}}
<script>
    const judgePhotoModal = document.getElementById('judgePhotoModal');
    const judgePhotoPreview = document.getElementById('judgePhotoPreview');
    const judgePhotoName = document.getElementById('judgePhotoName');

    function openJudgePhoto(photoUrl, judgeName) {
        judgePhotoPreview.src = photoUrl;
        judgePhotoPreview.alt = judgeName;
        judgePhotoName.textContent = judgeName;

        judgePhotoModal.classList.remove('hidden');
        judgePhotoModal.classList.add('flex');

        document.body.style.overflow = 'hidden';
    }

    function closeJudgePhoto() {
        judgePhotoModal.classList.add('hidden');
        judgePhotoModal.classList.remove('flex');

        judgePhotoPreview.src = '';
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            !judgePhotoModal.classList.contains('hidden')
        ) {
            closeJudgePhoto();
        }
    });
</script>


{{-- JAVASCRIPT COUNTDOWN KOMPETISI --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const countdown = document.getElementById('competitionCountdown');

        // Hentikan proses jika panel countdown tidak ditemukan.
        if (!countdown) {
            return;
        }

        // Ambil jadwal yang dikirim oleh Laravel.
        let schedules = [];

        try {
            schedules = JSON.parse(countdown.dataset.schedules || '[]');
        } catch (error) {
            console.error('Gagal membaca jadwal countdown:', error);
        }

        const phaseElement = document.getElementById('countdownPhase');
        const titleElement = document.getElementById('countdownTitle');
        const descriptionElement = document.getElementById('countdownDescription');
        const footerElement = document.getElementById('countdownFooter');
        const indicatorElement = document.getElementById('countdownIndicator');
        const numbersElement = document.getElementById('countdownNumbers');

        const daysElement = document.getElementById('countdownDays');
        const hoursElement = document.getElementById('countdownHours');
        const minutesElement = document.getElementById('countdownMinutes');
        const secondsElement = document.getElementById('countdownSeconds');

        // Ubah angka menjadi dua digit.
        function padNumber(number) {
            return String(number).padStart(2, '0');
        }

        // Tampilkan status tanpa angka countdown.
        function showStatus(title, description, phase = 'STATUS KOMPETISI') {
            phaseElement.textContent = phase;
            titleElement.textContent = title;
            descriptionElement.textContent = description;

            numbersElement.classList.add('hidden');

            indicatorElement.classList.remove('animate-pulse');
            indicatorElement.classList.remove('bg-emerald-400');
            indicatorElement.classList.add('bg-slate-400');
        }

        // Cari fase aktif atau jadwal terdekat.
        function getCurrentSchedule(now) {
            const validSchedules = schedules
                .map(function (schedule) {
                    return {
                        ...schedule,
                        startTime: new Date(schedule.start).getTime(),
                        endTime: new Date(schedule.end).getTime(),
                    };
                })
                .filter(function (schedule) {
                    return Number.isFinite(schedule.startTime)
                        && Number.isFinite(schedule.endTime)
                        && schedule.endTime > schedule.startTime;
                });

            // Prioritaskan fase yang sedang berlangsung dan paling dekat berakhir.
            const activeSchedules = validSchedules
                .filter(function (schedule) {
                    return now >= schedule.startTime
                        && now < schedule.endTime;
                })
                .sort(function (a, b) {
                    return a.endTime - b.endTime;
                });

            if (activeSchedules.length > 0) {
                return {
                    schedule: activeSchedules[0],
                    target: activeSchedules[0].endTime,
                    isActive: true,
                };
            }

            // Jika belum ada fase aktif, cari jadwal pembukaan terdekat.
            const upcomingSchedules = validSchedules
                .filter(function (schedule) {
                    return schedule.startTime > now;
                })
                .sort(function (a, b) {
                    return a.startTime - b.startTime;
                });

            if (upcomingSchedules.length > 0) {
                return {
                    schedule: upcomingSchedules[0],
                    target: upcomingSchedules[0].startTime,
                    isActive: false,
                };
            }

            return null;
        }

        // Perbarui angka countdown setiap detik.
        function updateCountdown() {
            const now = Date.now();
            const current = getCurrentSchedule(now);

            // Tidak ada jadwal lengkap atau semua jadwal sudah selesai.
            if (!current) {
                if (schedules.length === 0) {
                    showStatus(
                        'Jadwal Belum Lengkap',
                        'Countdown akan tersedia setelah jadwal kompetisi diatur secara lengkap.'
                    );
                } else {
                    showStatus(
                        'Seluruh Tahapan Selesai',
                        'Seluruh jadwal kompetisi yang tersedia telah berakhir.',
                        'KOMPETISI SELESAI'
                    );
                }

                return;
            }

            const difference = Math.max(0, current.target - now);
            const totalSeconds = Math.floor(difference / 1000);

            const days = Math.floor(totalSeconds / 86400);
            const hours = Math.floor((totalSeconds % 86400) / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;

            phaseElement.textContent = current.schedule.label;

            if (current.isActive) {
                titleElement.textContent = 'Berakhir Dalam';
                descriptionElement.textContent =
                    'Segera selesaikan tahapan ini sebelum batas waktunya berakhir.';
            } else {
                titleElement.textContent = 'Dimulai Dalam';
                descriptionElement.textContent =
                    'Persiapkan dirimu. Tahapan kompetisi ini akan segera dimulai.';
            }

            daysElement.textContent = padNumber(days);
            hoursElement.textContent = padNumber(hours);
            minutesElement.textContent = padNumber(minutes);
            secondsElement.textContent = padNumber(seconds);

            numbersElement.classList.remove('hidden');

            indicatorElement.classList.add('animate-pulse');
            indicatorElement.classList.remove('bg-slate-400');
            indicatorElement.classList.add('bg-emerald-400');

            footerElement.textContent = current.isActive
                ? 'Waktu terus berjalan. Pastikan seluruh persiapan selesai sebelum jadwal berakhir.'
                : 'Countdown mengikuti jadwal resmi yang telah ditentukan oleh panitia.';
        }

        // Jalankan langsung saat halaman dimuat.
        updateCountdown();

        // Perbarui countdown setiap detik.
        const countdownInterval = setInterval(updateCountdown, 1000);

        // Bersihkan interval ketika halaman ditinggalkan.
        window.addEventListener('pagehide', function () {
            clearInterval(countdownInterval);
        });
    });
</script>

@endsection
