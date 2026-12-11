@extends('layouts.app')

@section('title', 'Status Pendaftaran - Festival Teknologi UNUSIA')

@section('content')
@php
    $requiresPayment = (bool) (
        $registration->competition->paymentSetting?->is_payment_required ?? false
    );

    $statusConfig = [
        'pending' => [
            'label' => 'Menunggu Verifikasi',
            'class' => 'border-amber-200 bg-amber-50 text-amber-800',
            'dot' => 'bg-amber-500',
        ],
        'approved' => [
            'label' => 'Disetujui',
            'class' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
            'dot' => 'bg-emerald-500',
        ],
        'rejected' => [
            'label' => 'Ditolak',
            'class' => 'border-red-200 bg-red-50 text-red-800',
            'dot' => 'bg-red-500',
        ],
    ];

    $currentStatus = $registration->verification_status ?? 'pending';

    $currentStatusConfig = $statusConfig[$currentStatus] ?? [
        'label' => ucfirst($currentStatus),
        'class' => 'border-slate-200 bg-slate-100 text-slate-700',
        'dot' => 'bg-slate-500',
    ];

    $canResubmit = $currentStatus === 'rejected'
        && $latestSubmission
        && $latestSubmission->status === 'rejected';

    // Pengumpulan karya hanya tersedia untuk peserta yang disetujui
    // dan kompetisi yang sudah mengaktifkan pengaturan submission.
    $submissionSetting = $registration->competition->submissionSetting;
    $canAccessSubmission = $currentStatus === 'approved'
        && $submissionSetting
        && $submissionSetting->is_enabled;
@endphp

<div class="min-h-screen bg-[#F4F7F5]">

    {{-- Header halaman --}}
    <section class="relative isolate overflow-hidden bg-[#06251D]">
        <div class="pointer-events-none absolute -right-24 -top-32 h-96 w-96 rounded-full bg-emerald-500/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-teal-400/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-6xl px-5 py-10 md:px-10 md:py-14">

            <a
                href="{{ route('pendaftaran.index') }}"
                class="mb-7 inline-flex cursor-pointer items-center gap-2 text-sm font-semibold text-emerald-100/70 transition hover:text-white"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6M9 12h12"/>
                </svg>
                Kembali ke Pendaftaran Saya
            </a>

            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-4 py-2">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-300">
                        Registration Tracking
                    </span>
                </div>

                <h1 class="mt-6 text-3xl font-black tracking-tight text-white sm:text-4xl md:text-5xl">
                    Status
                    <span class="text-emerald-400">Pendaftaran.</span>
                </h1>

                <p class="mt-4 max-w-2xl text-sm leading-7 text-emerald-50/70 sm:text-base">
                    Pantau proses verifikasi, periksa riwayat pengajuan,
                    dan ikuti perkembangan pendaftaran kompetisimu.
                </p>
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-3 text-xs font-medium text-emerald-100/70">
                <span>Participant Area</span>
                <span class="text-emerald-100/30">/</span>
                <span>Pendaftaran Saya</span>
                <span class="text-emerald-100/30">/</span>
                <span class="text-emerald-300">Detail Status</span>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-5 py-10 md:px-10 md:py-12">

        {{-- Informasi utama --}}
        <section class="mb-8 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

            <div class="border-b border-slate-100 bg-gradient-to-r from-white to-emerald-50/40 px-6 py-6 sm:px-8">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <span class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">
                            Competition Information
                        </span>

                        <h2 class="mt-3 text-xl font-black leading-snug text-[#06251D] sm:text-2xl">
                            {{ $registration->competition->name }}
                        </h2>

                        <p class="mt-2 text-sm text-slate-500">
                            Informasi dan identitas pendaftaran kompetisimu.
                        </p>
                    </div>

                    <span class="inline-flex w-fit shrink-0 items-center gap-2 rounded-full border px-4 py-2 text-xs font-bold {{ $currentStatusConfig['class'] }}">
                        <span class="h-2 w-2 rounded-full {{ $currentStatusConfig['dot'] }}"></span>
                        {{ $currentStatusConfig['label'] }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 sm:px-8 sm:py-7">

                <div>
                    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-400">
                        <svg class="h-4 w-4 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="4" y="4" width="16" height="16" rx="2"/>
                            <path stroke-linecap="round" d="M8 9h8M8 13h5"/>
                        </svg>
                        Kode Pendaftaran
                    </div>

                    <p class="mt-2 break-all text-sm font-bold text-[#06251D]">
                        {{ $registration->registration_code }}
                    </p>
                </div>

                <div>
                    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-400">
                        <svg class="h-4 w-4 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 3v4M8 3v4M3 11h18"/>
                        </svg>
                        Tanggal Pendaftaran
                    </div>

                    <p class="mt-2 text-sm font-bold text-[#06251D]">
                        {{ $registration->registered_at?->translatedFormat('d F Y, H:i') ?? $registration->created_at?->translatedFormat('d F Y, H:i') }}
                    </p>
                </div>

                <div>
                    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-400">
                        <svg class="h-4 w-4 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM20 8v6M23 11h-6"/>
                        </svg>
                        Nama Tim
                    </div>

                    <p class="mt-2 text-sm font-bold text-[#06251D]">
                        {{ $registration->team_name ?: 'Pendaftaran Individu' }}
                    </p>
                </div>

                <div>
                    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-400">
                        <svg class="h-4 w-4 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="8" r="4"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                        </svg>
                        Status Verifikasi
                    </div>

                    <p class="mt-2 text-sm font-bold text-[#06251D]">
                        {{ $currentStatusConfig['label'] }}
                    </p>
                </div>

            </div>
        </section>

        {{-- Informasi berdasarkan status --}}
        @if ($currentStatus === 'pending')
            <section class="mb-8 overflow-hidden rounded-2xl border border-amber-200 bg-white shadow-sm">
                <div class="flex gap-4 border-l-4 border-amber-400 bg-amber-50/70 p-5 sm:p-6">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-bold text-amber-950">
                            Pengajuan Sedang Diperiksa
                        </h3>

                        <p class="mt-2 text-sm leading-7 text-amber-900/80">
                            Admin sedang memeriksa data pendaftaran
                            {{ $requiresPayment ? 'dan bukti pembayaran' : '' }}.
                            Silakan tunggu hasil verifikasi. Kamu dapat memantau perkembangannya
                            melalui halaman ini.
                        </p>
                    </div>
                </div>
            </section>

        @elseif ($currentStatus === 'approved')
            <section class="mb-8 overflow-hidden rounded-2xl border border-emerald-200 bg-white shadow-sm">
                <div class="flex gap-4 border-l-4 border-emerald-500 bg-emerald-50/70 p-5 sm:p-6">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-bold text-emerald-950">
                            Pendaftaran Berhasil Diverifikasi!
                        </h3>

                        <p class="mt-2 text-sm leading-7 text-emerald-900/80">
                            Selamat! Pendaftaranmu telah disetujui oleh admin.
                            Pastikan kamu terus memantau informasi terbaru terkait kompetisi
                            yang kamu ikuti.
                        </p>
                    </div>
                </div>
            </section>

        @elseif ($currentStatus === 'rejected')
            <section class="mb-8 overflow-hidden rounded-2xl border border-red-200 bg-white shadow-sm">
                <div class="flex gap-4 border-l-4 border-red-500 bg-red-50/70 p-5 sm:p-6">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 1.8 18.5A1.7 1.7 0 0 0 3.3 21h17.4a1.7 1.7 0 0 0 1.5-2.5L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <h3 class="font-bold text-red-950">
                            Pengajuan Perlu Diperbaiki
                        </h3>

                        <p class="mt-2 text-sm leading-7 text-red-900/80">
                            Admin menolak pengajuan terakhir. Perhatikan alasan penolakan
                            berikut sebelum mengajukan ulang.
                        </p>

                        @if ($latestSubmission?->rejection_reason)
                            <div class="mt-4 rounded-xl border border-red-200 bg-white p-4 sm:p-5">
                                <p class="text-xs font-bold uppercase tracking-wider text-red-600">
                                    Alasan Penolakan
                                </p>

                                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-700">{{ $latestSubmission->rejection_reason }}</p>

                                @if ($latestSubmission->reviewer)
                                    <div class="mt-4 border-t border-red-100 pt-3">
                                        <p class="text-xs text-slate-500">
                                            Ditinjau oleh
                                            <span class="font-semibold text-slate-700">{{ $latestSubmission->reviewer->name }}</span>

                                            @if ($latestSubmission->reviewed_at)
                                                pada {{ $latestSubmission->reviewed_at->translatedFormat('d F Y, H:i') }}
                                            @endif
                                        </p>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        {{-- Akses pengumpulan karya --}}
        @if ($canAccessSubmission)
            <section class="mb-8 overflow-hidden rounded-2xl border border-emerald-200 bg-white shadow-sm">
                <div class="relative isolate overflow-hidden bg-[#06251D] p-6 sm:p-8">
                    <div class="pointer-events-none absolute -right-16 -top-24 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-24 left-1/3 h-48 w-48 rounded-full bg-teal-400/10 blur-3xl"></div>

                    <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                        <div class="max-w-2xl">
                            <span class="inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-emerald-300">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                Submission Portal
                            </span>

                            <h2 class="mt-4 text-xl font-black text-white sm:text-2xl">
                                Saatnya Mengumpulkan Karyamu.
                            </h2>

                            <p class="mt-2 text-sm leading-7 text-emerald-50/70">
                                Pendaftaranmu sudah disetujui. Lengkapi formulir pengumpulan
                                karya sesuai ketentuan kompetisi dan pantau riwayat revisimu
                                melalui halaman submission.
                            </p>
                        </div>

                        <a
                            href="{{ route('pendaftaran.submission.create', $registration) }}"
                            class="inline-flex shrink-0 cursor-pointer items-center justify-center gap-3 rounded-xl bg-emerald-500 px-6 py-4 text-sm font-bold text-white shadow-lg shadow-emerald-950/20 transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-400 focus:outline-none focus:ring-4 focus:ring-emerald-400/30"
                        >
                            Buka Pengumpulan Karya

                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </section>
        @endif

        {{-- Riwayat pengajuan --}}
        <section class="mb-8 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-6 sm:px-8">
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">
                    Submission Activity
                </span>

                <h2 class="mt-2 text-xl font-black text-[#06251D]">
                    Riwayat Pengajuan
                </h2>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Semua pengajuan tersimpan sebagai riwayat dan tidak akan dihapus.
                </p>
            </div>

            <div class="p-6 sm:px-8 sm:py-7">

                @forelse ($registration->submissions as $submission)

                    @php
                        $submissionStatus = $statusConfig[$submission->status] ?? [
                            'label' => ucfirst($submission->status),
                            'class' => 'border-slate-200 bg-slate-100 text-slate-700',
                            'dot' => 'bg-slate-500',
                        ];
                    @endphp

                    <div class="relative flex gap-4 pb-8 last:pb-0">

                        {{-- Garis timeline --}}
                        @if (!$loop->last)
                            <div class="absolute bottom-0 left-[15px] top-9 w-px bg-slate-200"></div>
                        @endif

                        {{-- Titik timeline --}}
                        <div class="relative z-10 flex h-8 w-8 shrink-0 items-center justify-center rounded-full border-4 border-emerald-50 bg-emerald-100">
                            <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                        </div>

                        <div class="min-w-0 flex-1">

                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <h3 class="font-bold text-[#06251D]">
                                        Pengajuan #{{ $submission->submission_number }}
                                    </h3>

                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $submission->created_at?->translatedFormat('d F Y, H:i') }}
                                    </p>
                                </div>

                                <span class="inline-flex w-fit items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-bold {{ $submissionStatus['class'] }}">
                                    <span class="h-2 w-2 rounded-full {{ $submissionStatus['dot'] }}"></span>
                                    {{ $submissionStatus['label'] }}
                                </span>
                            </div>

                            @if ($submission->payment_description)
                                <div class="mt-4 rounded-xl bg-slate-50 p-4">
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                        Keterangan Pembayaran
                                    </p>

                                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $submission->payment_description }}</p>
                                </div>
                            @endif

                            @if ($submission->appeal_message)
                                <div class="mt-4 rounded-xl bg-emerald-50/70 p-4">
                                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">
                                        Pesan Pengajuan Ulang
                                    </p>

                                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $submission->appeal_message }}</p>
                                </div>
                            @endif

                            @if ($submission->rejection_reason)
                                <div class="mt-4 rounded-xl border border-red-100 bg-red-50 p-4">
                                    <p class="text-xs font-bold uppercase tracking-wider text-red-600">
                                        Alasan Penolakan
                                    </p>

                                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-red-900">{{ $submission->rejection_reason }}</p>
                                </div>
                            @endif

                            @if ($submission->reviewer)
                                <p class="mt-3 text-xs text-slate-500">
                                    Ditinjau oleh
                                    <span class="font-semibold text-slate-700">{{ $submission->reviewer->name }}</span>

                                    @if ($submission->reviewed_at)
                                        pada {{ $submission->reviewed_at->translatedFormat('d F Y, H:i') }}
                                    @endif
                                </p>
                            @elseif ($submission->status === 'pending')
                                <p class="mt-3 inline-flex items-center gap-2 text-xs font-semibold text-amber-600">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                    Menunggu pemeriksaan admin.
                                </p>
                            @endif

                        </div>
                    </div>

                @empty
                    <div class="py-10 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                            </svg>
                        </div>

                        <p class="mt-4 text-sm font-semibold text-slate-700">
                            Belum Ada Riwayat Pengajuan
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            Riwayat verifikasi akan muncul di sini.
                        </p>
                    </div>
                @endforelse

            </div>
        </section>

        {{-- Formulir pengajuan ulang --}}
        @if ($canResubmit)
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

                <div class="border-b border-slate-100 bg-gradient-to-r from-white to-emerald-50/40 px-6 py-6 sm:px-8">
                    <span class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">
                        Correction & Resubmission
                    </span>

                    <h2 class="mt-2 text-xl font-black text-[#06251D]">
                        Ajukan Ulang Pendaftaran
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Perbaiki pengajuanmu sesuai alasan penolakan admin.
                        Pastikan semua informasi sudah benar sebelum dikirim kembali.
                    </p>
                </div>

                <form
                    action="{{ route('pendaftaran.resubmit', $registration) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-6 p-6 sm:p-8"
                >
                    @csrf

                    @if ($requiresPayment)

                        <div>
                            <label for="payment_description" class="mb-2 block text-sm font-bold text-slate-700">
                                Keterangan Pembayaran
                            </label>

                            <textarea
                                id="payment_description"
                                name="payment_description"
                                rows="4"
                                placeholder="Contoh: Transfer melalui BCA atas nama..."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-600/10"
                            >{{ old('payment_description') }}</textarea>

                            @error('payment_description')
                                <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="payment_proof" class="mb-2 block text-sm font-bold text-slate-700">
                                Bukti Pembayaran Baru
                                <span class="text-red-500">*</span>
                            </label>

                            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4 transition hover:border-emerald-400 hover:bg-emerald-50/30">
                                <input
                                    id="payment_proof"
                                    type="file"
                                    name="payment_proof"
                                    accept=".jpg,.jpeg,.png,.webp,.pdf"
                                    required
                                    class="block w-full cursor-pointer text-sm text-slate-600 file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-100 file:px-4 file:py-2.5 file:text-xs file:font-bold file:text-emerald-800 hover:file:bg-emerald-200"
                                />

                                <p class="mt-3 text-xs leading-5 text-slate-500">
                                    Format JPG, JPEG, PNG, WEBP, atau PDF. Ukuran maksimal 5 MB.
                                </p>
                            </div>

                            @error('payment_proof')
                                <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    @else

                        <div>
                            <label for="appeal_message" class="mb-2 block text-sm font-bold text-slate-700">
                                Pesan Perbaikan
                                <span class="text-red-500">*</span>
                            </label>

                            <textarea
                                id="appeal_message"
                                name="appeal_message"
                                rows="5"
                                required
                                minlength="5"
                                maxlength="2000"
                                placeholder="Jelaskan perbaikan yang sudah kamu lakukan..."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-600/10"
                            >{{ old('appeal_message') }}</textarea>

                            @error('appeal_message')
                                <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    @endif

                    @if ($requiresPayment)
                        <div>
                            <label for="appeal_message_optional" class="mb-2 block text-sm font-bold text-slate-700">
                                Pesan Tambahan
                                <span class="font-normal text-slate-400">(Opsional)</span>
                            </label>

                            <textarea
                                id="appeal_message_optional"
                                name="appeal_message"
                                rows="3"
                                maxlength="2000"
                                placeholder="Tambahkan keterangan jika diperlukan..."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-600/10"
                            >{{ old('appeal_message') }}</textarea>

                            @error('appeal_message')
                                <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    {{-- Pengingat sebelum pengajuan ulang --}}
                    <div class="flex gap-3 rounded-xl border border-emerald-100 bg-emerald-50/70 p-4">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-8h.01"/>
                        </svg>

                        <div>
                            <p class="text-sm font-bold text-emerald-950">
                                Sebelum Mengirim
                            </p>

                            <p class="mt-1 text-xs leading-6 text-emerald-900/80">
                                Pengajuan sebelumnya tetap tersimpan sebagai riwayat.
                                Setelah kamu mengirim pengajuan ulang, status verifikasi
                                akan kembali menjadi menunggu pemeriksaan admin.
                            </p>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="inline-flex w-full cursor-pointer items-center justify-center gap-3 rounded-xl bg-[#087B48] px-6 py-4 text-sm font-bold text-white shadow-sm shadow-emerald-950/10 transition duration-200 hover:-translate-y-0.5 hover:bg-[#06643B] hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-emerald-600/20"
                    >
                        Kirim Pengajuan Ulang

                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </button>
                </form>
            </section>
        @endif

    </div>
</div>
@endsection
