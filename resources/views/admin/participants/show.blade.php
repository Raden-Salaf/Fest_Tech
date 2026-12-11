@extends('layouts.admin')

@section('title', 'Detail Peserta - Festival Teknologi')

@section('content')
@php
    // Warna status verifikasi untuk seluruh halaman.
    $verificationClasses = [
        'pending' => 'border-amber-200 bg-amber-50 text-amber-700',
        'approved' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'rejected' => 'border-red-200 bg-red-50 text-red-700',
    ];

    // Label status agar mudah dipahami administrator.
    $verificationLabels = [
        'pending' => 'Menunggu Verifikasi',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    // Ambil pengajuan terbaru berdasarkan nomor pengajuan.
    $latestSubmission = $registration->submissions
        ->sortByDesc('submission_number')
        ->first();

    // Periksa apakah kompetisi mewajibkan pembayaran.
    $isPaymentRequired = $registration->competition->paymentSetting?->is_payment_required ?? false;

    // Tentukan apakah pendaftaran dapat diperiksa oleh admin.
    $canReview = $registration->verification_status !== 'approved'
        && (
            ! $isPaymentRequired
            || (
                $latestSubmission
                && $latestSubmission->status === 'pending'
                && $latestSubmission->payment_proof_path
            )
        );

    // Tentukan warna status pendaftaran.
    $registrationStatus = ucfirst($registration->status);
@endphp

<main class="min-h-full px-5 py-6 sm:px-7 sm:py-8 lg:px-9">
    <div class="mx-auto w-full max-w-7xl space-y-7">

        {{-- Header halaman --}}
        <section class="relative isolate overflow-hidden rounded-3xl bg-[#06251D] p-6 shadow-xl shadow-emerald-950/10 sm:p-8">
            {{-- Dekorasi latar --}}
            <div class="pointer-events-none absolute -right-20 -top-28 h-72 w-72 rounded-full bg-emerald-400/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 left-1/3 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>

            <div class="relative">
                <a href="{{ route('admin.participants.index') }}"
                    class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-emerald-200 transition hover:text-white">
                    <span aria-hidden="true">←</span>
                    Kembali ke daftar peserta
                </a>

                <div class="mt-7 flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                    <div class="min-w-0">
                        <div class="inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-emerald-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                            Detail Pendaftaran
                        </div>

                        <h1 class="mt-4 break-words text-2xl font-black tracking-tight text-white sm:text-3xl lg:text-4xl">
                            {{ $registration->user->name }}
                        </h1>

                        <p class="mt-3 break-all text-sm text-emerald-100/70">
                            Kode Pendaftaran:
                            <span class="font-semibold text-emerald-100">
                                {{ $registration->registration_code }}
                            </span>
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <span class="inline-flex items-center gap-2 rounded-full border px-4 py-2.5 text-sm font-bold {{ $verificationClasses[$registration->verification_status] ?? 'border-slate-300/20 bg-white/10 text-slate-200' }}">
                            <span class="h-2 w-2 rounded-full bg-current"></span>
                            {{ $verificationLabels[$registration->verification_status] ?? ucfirst($registration->verification_status) }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800 shadow-sm">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                    ✓
                </span>
                <div class="pt-1">
                    <p class="font-bold">Berhasil</p>
                    <p class="mt-1">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- Notifikasi validasi --}}
        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 p-5 shadow-sm">
                <div class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-red-100 font-bold text-red-700">
                        !
                    </span>
                    <div>
                        <p class="font-bold text-red-800">Tidak dapat memproses tindakan.</p>
                        <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- Ringkasan informasi --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="group relative overflow-hidden rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 to-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-emerald-900/10">
                <div class="absolute -right-5 -top-5 h-20 w-20 rounded-full bg-emerald-200/40 blur-2xl transition group-hover:bg-emerald-300/60"></div>
                <div class="relative">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-600 text-xl text-white shadow-lg shadow-emerald-600/20">
                        ♙
                    </div>
                    <p class="mt-4 text-xs font-bold uppercase tracking-wider text-emerald-700/70">Peserta</p>
                    <p class="mt-1 text-lg font-black text-slate-900">1 Perwakilan</p>
                    <p class="mt-1 text-xs text-slate-500">Identitas pendaftar utama</p>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-2xl border border-blue-100 bg-gradient-to-br from-blue-50 to-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-900/10">
                <div class="absolute -right-5 -top-5 h-20 w-20 rounded-full bg-blue-200/40 blur-2xl transition group-hover:bg-blue-300/60"></div>
                <div class="relative">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-xl text-white shadow-lg shadow-blue-600/20">
                        ◈
                    </div>
                    <p class="mt-4 text-xs font-bold uppercase tracking-wider text-blue-700/70">Kompetisi</p>
                    <p class="mt-1 line-clamp-1 text-lg font-black text-slate-900">{{ $registration->competition->name }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $registration->competition->type === 'team' ? 'Kategori Tim' : 'Kategori Individu' }}</p>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-2xl border border-violet-100 bg-gradient-to-br from-violet-50 to-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-violet-900/10">
                <div class="absolute -right-5 -top-5 h-20 w-20 rounded-full bg-violet-200/40 blur-2xl transition group-hover:bg-violet-300/60"></div>
                <div class="relative">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-600 text-xl text-white shadow-lg shadow-violet-600/20">
                        ◷
                    </div>
                    <p class="mt-4 text-xs font-bold uppercase tracking-wider text-violet-700/70">Tanggal Daftar</p>
                    <p class="mt-1 text-lg font-black text-slate-900">
                        {{ $registration->registered_at?->format('d M Y') ?? '-' }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        {{ $registration->registered_at?->format('H:i') ?? '-' }} WIB
                    </p>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-2xl border border-amber-100 bg-gradient-to-br from-amber-50 to-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-amber-900/10">
                <div class="absolute -right-5 -top-5 h-20 w-20 rounded-full bg-amber-200/40 blur-2xl transition group-hover:bg-amber-300/60"></div>
                <div class="relative">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-500 text-xl text-white shadow-lg shadow-amber-500/20">
                        ✓
                    </div>
                    <p class="mt-4 text-xs font-bold uppercase tracking-wider text-amber-700/70">Status Pendaftaran</p>
                    <p class="mt-1 text-lg font-black text-slate-900">{{ $registrationStatus }}</p>
                    <p class="mt-1 text-xs text-slate-500">Status proses pendaftaran</p>
                </div>
            </div>
        </section>

        <div class="grid items-start gap-6 xl:grid-cols-3">

            {{-- Kolom utama --}}
            <div class="min-w-0 space-y-6 xl:col-span-2">

                {{-- Identitas peserta --}}
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-5 sm:px-6">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-lg text-emerald-700">
                            ♙
                        </div>
                        <div>
                            <h2 class="font-bold text-slate-900">Informasi Peserta</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Identitas perwakilan pendaftaran</p>
                        </div>
                    </div>

                    <div class="grid gap-x-8 gap-y-6 p-5 sm:grid-cols-2 sm:p-6">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Nama Perwakilan</p>
                            <p class="mt-2 break-words font-semibold text-slate-800">{{ $registration->user->name }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Email</p>
                            <p class="mt-2 break-all font-semibold text-slate-800">{{ $registration->user->email }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Kompetisi</p>
                            <p class="mt-2 break-words font-semibold text-slate-800">{{ $registration->competition->name }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Tanggal Pendaftaran</p>
                            <p class="mt-2 font-semibold text-slate-800">{{ $registration->registered_at?->format('d F Y, H:i') ?? '-' }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Jenis Kompetisi</p>
                            <p class="mt-2 font-semibold text-slate-800">{{ $registration->competition->type === 'team' ? 'Tim' : 'Individu' }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Status Pendaftaran</p>
                            <p class="mt-2 font-semibold text-slate-800">{{ $registrationStatus }}</p>
                        </div>
                    </div>
                </section>

                {{-- Data tim --}}
                @if ($registration->competition->type === 'team')
                    <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                        <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-5 sm:px-6">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-lg text-blue-700">
                                ♧
                            </div>
                            <div>
                                <h2 class="font-bold text-slate-900">Informasi Tim</h2>
                                <p class="mt-0.5 text-xs text-slate-500">Nama tim dan anggota tambahan</p>
                            </div>
                        </div>

                        <div class="p-5 sm:p-6">
                            <div class="rounded-xl border border-emerald-100 bg-emerald-50/60 p-4">
                                <p class="text-xs font-bold uppercase tracking-wider text-emerald-700/70">Nama Tim</p>
                                <p class="mt-2 break-words text-xl font-black text-slate-900">{{ $registration->team_name ?? '-' }}</p>
                            </div>

                            <div class="mt-6">
                                <div class="mb-3 flex items-center justify-between gap-3">
                                    <p class="text-sm font-bold text-slate-800">Anggota Tambahan</p>
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                                        {{ $registration->members->count() }} Anggota
                                    </span>
                                </div>

                                <div class="divide-y divide-slate-100">
                                    @forelse ($registration->members as $index => $member)
                                        <div class="flex items-center gap-3 py-3">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-sm font-black text-blue-700">
                                                {{ $index + 2 }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="break-words font-semibold text-slate-800">{{ $member->name }}</p>
                                                <p class="mt-0.5 text-xs text-slate-400">Anggota tim</p>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="py-4 text-sm text-slate-500">Tidak ada anggota tambahan.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </section>
                @endif

                {{-- Jawaban formulir dinamis --}}
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-5 sm:px-6">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-lg text-violet-700">
                            ▤
                        </div>
                        <div>
                            <h2 class="font-bold text-slate-900">Jawaban Formulir Pendaftaran</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Informasi tambahan yang dikirim peserta</p>
                        </div>
                    </div>

                    <div class="divide-y divide-slate-100 px-5 sm:px-6">
                        @forelse ($registration->answers as $answer)
                            <div class="py-5">
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                    {{ $answer->formField?->label ?? 'Pertanyaan tidak tersedia' }}
                                </p>

                                @php
                                    // Ubah jawaban checkbox dari JSON menjadi teks yang mudah dibaca.
                                    $answerValue = $answer->answer;

                                    if ($answer->formField?->type === 'checkbox') {
                                        $decodedAnswer = json_decode($answerValue, true);

                                        if (is_array($decodedAnswer)) {
                                            $answerValue = implode(', ', $decodedAnswer);
                                        }
                                    }

                                    // Tentukan apakah jawaban merupakan file upload.
                                    $isFileAnswer = $answer->formField?->type === 'file';

                                    // Ambil ekstensi file untuk menentukan format tampilannya.
                                    $fileExtension = $isFileAnswer && filled($answer->answer)
                                        ? strtolower(pathinfo($answer->answer, PATHINFO_EXTENSION))
                                        : '';

                                    // Hanya PDF dan gambar yang mendapatkan tombol preview.
                                    $previewableExtensions = [
                                        'pdf',
                                        'jpg',
                                        'jpeg',
                                        'png',
                                        'gif',
                                        'webp',
                                    ];

                                    $canPreviewAnswer = in_array(
                                        $fileExtension,
                                        $previewableExtensions,
                                        true
                                    );
                                @endphp

                                @if ($isFileAnswer)
                                    {{-- Kartu file upload peserta --}}
                                    @if (filled($answer->answer))
                                        <div class="mt-3 overflow-hidden rounded-2xl border border-slate-200 bg-gradient-to-br from-slate-50 to-white p-4 sm:p-5">
                                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                                <div class="flex min-w-0 items-center gap-3">
                                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-2xl text-emerald-700">
                                                        @if (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true))
                                                            ▧
                                                        @elseif ($fileExtension === 'pdf')
                                                            ▤
                                                        @else
                                                            ▣
                                                        @endif
                                                    </div>

                                                    <div class="min-w-0">
                                                        <p class="break-words text-sm font-bold text-slate-800">
                                                            File peserta
                                                        </p>

                                                        <p class="mt-1 text-xs font-medium uppercase tracking-wider text-slate-500">
                                                            Format {{ $fileExtension ?: 'Tidak diketahui' }}
                                                        </p>

                                                        <p class="mt-1 break-all text-xs text-slate-400">
                                                            Dokumen tersimpan secara privat
                                                        </p>
                                                    </div>
                                                </div>

                                                {{-- Tombol akses file --}}
                                                <div class="flex flex-col gap-2 sm:flex-row sm:shrink-0">
                                                    @if ($canPreviewAnswer)
                                                        {{-- Preview hanya tersedia untuk PDF dan gambar. --}}
                                                        <a href="{{ route('admin.participants.answers.preview', [
                                                                'registration' => $registration->id,
                                                                'answer' => $answer->id,
                                                            ]) }}"
                                                            target="_blank"
                                                            rel="noopener"
                                                            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-blue-200 bg-white px-4 py-2.5 text-sm font-bold text-blue-700 transition hover:border-blue-400 hover:bg-blue-50">
                                                            <span>↗</span>
                                                            Preview
                                                        </a>
                                                    @endif

                                                    {{-- Download tersedia untuk seluruh format upload yang diizinkan. --}}
                                                    <a href="{{ route('admin.participants.answers.download', [
                                                            'registration' => $registration->id,
                                                            'answer' => $answer->id,
                                                        ]) }}"
                                                        class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700">
                                                        <span>↓</span>
                                                        Download
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <p class="mt-2 text-sm text-slate-400">
                                            Peserta tidak mengunggah file.
                                        </p>
                                    @endif
                                @else
                                    {{-- Tampilan jawaban teks dan field non-file tetap seperti sebelumnya. --}}
                                    <p class="mt-2 whitespace-pre-line break-words text-sm font-medium leading-7 text-slate-800">
                                        {{ filled($answerValue) ? $answerValue : '-' }}
                                    </p>
                                @endif
                            </div>
                        @empty
                            <p class="py-6 text-sm text-slate-500">Tidak ada jawaban formulir tambahan.</p>
                        @endforelse
                    </div>
                </section>

                {{-- Riwayat pengajuan dan verifikasi --}}
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-5 sm:px-6">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-lg text-amber-700">
                            ◷
                        </div>
                        <div>
                            <h2 class="font-bold text-slate-900">Riwayat Pengajuan dan Verifikasi</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Semua pengajuan dan hasil pemeriksaan tersimpan di sini</p>
                        </div>
                    </div>

                    <div class="space-y-4 p-5 sm:p-6">
                        @forelse ($registration->submissions->sortByDesc('submission_number') as $submission)
                            <article class="relative overflow-hidden rounded-2xl border border-slate-200 bg-slate-50/70 p-4 sm:p-5">
                                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                                    <div>
                                        <p class="font-black text-slate-900">
                                            Pengajuan #{{ $submission->submission_number }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            Dikirim {{ $submission->created_at?->format('d M Y, H:i') }}
                                        </p>
                                    </div>

                                    <span class="inline-flex w-fit items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-bold {{ $verificationClasses[$submission->status] ?? 'border-slate-200 bg-white text-slate-600' }}">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                        {{ $verificationLabels[$submission->status] ?? ucfirst($submission->status) }}
                                    </span>
                                </div>

                                @if ($submission->payment_description)
                                    <div class="mt-5 rounded-xl border border-slate-200 bg-white p-4">
                                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Keterangan Pembayaran</p>
                                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $submission->payment_description }}</p>
                                    </div>
                                @endif

                                @if ($submission->appeal_message)
                                    <div class="mt-4 rounded-xl border border-blue-100 bg-blue-50 p-4">
                                        <p class="text-xs font-bold uppercase tracking-wider text-blue-700">Pesan Sanggahan Peserta</p>
                                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-blue-900">{{ $submission->appeal_message }}</p>
                                    </div>
                                @endif

                                @if ($submission->payment_proof_path)
                                    <div class="mt-4">
                                        <a href="{{ route('admin.participants.submissions.proof', $submission) }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-white px-4 py-3 text-sm font-bold text-emerald-700 transition hover:border-emerald-400 hover:bg-emerald-50 sm:w-auto">
                                            <span>↗</span>
                                            Lihat Bukti Pembayaran
                                        </a>
                                    </div>
                                @endif

                                @if ($submission->rejection_reason)
                                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4">
                                        <p class="text-xs font-bold uppercase tracking-wider text-red-700">Alasan Penolakan</p>
                                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-red-800">{{ $submission->rejection_reason }}</p>
                                    </div>
                                @endif

                                @if ($submission->reviewer)
                                    <div class="mt-4 border-t border-slate-200 pt-4">
                                        <p class="text-xs text-slate-500">
                                            Diperiksa oleh
                                            <span class="font-bold text-slate-700">{{ $submission->reviewer->name }}</span>
                                            pada {{ $submission->reviewed_at?->format('d M Y, H:i') }}
                                        </p>
                                    </div>
                                @endif
                            </article>
                        @empty
                            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-5 py-8 text-center">
                                <p class="font-semibold text-slate-700">Belum ada riwayat pengajuan</p>
                                <p class="mt-1 text-sm text-slate-500">Riwayat pemeriksaan akan muncul setelah peserta mengirimkan pengajuan.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>

            {{-- Panel tindakan admin --}}
            <aside class="min-w-0 space-y-6 xl:sticky xl:top-6">
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="bg-gradient-to-br from-[#06251D] to-[#0B4937] p-5 text-white">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-white/15 bg-white/10 text-xl">
                                ✓
                            </div>
                            <div>
                                <h2 class="font-bold">Pemeriksaan Pendaftaran</h2>
                                <p class="mt-0.5 text-xs text-emerald-100/70">Panel tindakan administrator</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-5 p-5">
                        {{-- Informasi pembayaran --}}
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Jenis Pembayaran</p>

                            <div class="mt-2 flex items-center justify-between gap-3">
                                <p class="font-bold text-slate-800">
                                    {{ $isPaymentRequired ? 'Berbayar' : 'Gratis' }}
                                </p>

                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $isPaymentRequired ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $isPaymentRequired ? 'Payment Required' : 'Free Registration' }}
                                </span>
                            </div>

                            @if ($isPaymentRequired)
                                <div class="mt-4 border-t border-slate-200 pt-4">
                                    <p class="text-xs font-medium text-slate-500">Biaya Pendaftaran</p>
                                    <p class="mt-1 text-2xl font-black tracking-tight text-emerald-700">
                                        Rp {{ number_format($registration->competition->paymentSetting->fee_amount ?? 0, 0, ',', '.') }}
                                    </p>
                                </div>
                            @endif
                        </div>

                        {{-- Status sudah disetujui --}}
                        @if ($registration->verification_status === 'approved')
                            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
                                <div class="flex items-center gap-2 font-bold text-emerald-800">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-100">✓</span>
                                    Pendaftaran Disetujui
                                </div>
                                <p class="mt-2 text-sm leading-6 text-emerald-700">
                                    Pendaftaran ini sudah disetujui dan tidak memerlukan pemeriksaan ulang.
                                </p>
                            </div>

                        @elseif ($canReview)

                            {{-- Form persetujuan --}}
                            <div>
                                <p class="mb-3 text-sm font-bold text-slate-800">Persetujuan Peserta</p>
                                <form action="{{ route('admin.participants.approve', $registration) }}"
                                    method="POST"
                                    data-swal-confirm="approve">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:-translate-y-0.5 hover:bg-emerald-700 hover:shadow-emerald-700/25">
                                        <span>✓</span>
                                        Setujui Pendaftaran
                                    </button>
                                </form>
                            </div>

                            <div class="border-t border-slate-100"></div>

                            {{-- Form penolakan --}}
                            <div>
                                <p class="mb-3 text-sm font-bold text-slate-800">Penolakan Pengajuan</p>

                                <form action="{{ route('admin.participants.reject', $registration) }}"
                                    method="POST"
                                    data-swal-confirm="reject">
                                    @csrf
                                    @method('PATCH')

                                    <label for="rejection_reason" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Alasan Penolakan
                                    </label>

                                    <textarea
                                        name="rejection_reason"
                                        id="rejection_reason"
                                        rows="6"
                                        required
                                        minlength="5"
                                        maxlength="2000"
                                        placeholder="Jelaskan alasan penolakan agar peserta dapat memperbaiki pengajuannya..."
                                        class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-6 text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:bg-white focus:ring-4 focus:ring-red-500/10"
                                    >{{ old('rejection_reason') }}</textarea>

                                    @error('rejection_reason')
                                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                                    @enderror

                                    <button type="submit"
                                        class="mt-3 flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-red-600/15 transition hover:-translate-y-0.5 hover:bg-red-700">
                                        <span>×</span>
                                        Tolak Pengajuan
                                    </button>
                                </form>
                            </div>

                        @else
                            {{-- Belum ada pengajuan yang dapat diperiksa --}}
                            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4">
                                <div class="flex items-center gap-2 font-bold text-amber-800">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-amber-100">!</span>
                                    Belum Dapat Diperiksa
                                </div>
                                <p class="mt-2 text-sm leading-6 text-amber-800">
                                    Belum ada pengajuan terbaru yang dapat diperiksa. Tunggu peserta mengirimkan bukti atau pengajuan baru.
                                </p>
                            </div>
                        @endif
                    </div>
                </section>

                {{-- Informasi kode pendaftaran --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Kode Pendaftaran</p>
                    <p class="mt-2 break-all font-mono text-sm font-bold text-slate-800">
                        {{ $registration->registration_code }}
                    </p>
                    <p class="mt-2 text-xs leading-5 text-slate-500">
                        Gunakan kode ini sebagai referensi saat mencari data pendaftaran peserta.
                    </p>
                </section>
            </aside>
        </div>
    </div>
</main>

{{-- SweetAlert konfirmasi tindakan --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Ambil semua form yang membutuhkan konfirmasi sebelum dikirim.
    const confirmationForms = document.querySelectorAll('[data-swal-confirm]');

    confirmationForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            // Pastikan SweetAlert tersedia dari layout admin.
            if (typeof window.Swal === 'undefined') {
                console.error('SweetAlert2 belum tersedia. Periksa pemuatan SweetAlert pada layout admin.');
                return;
            }

            const action = form.dataset.swalConfirm;
            let options = {};

            // Konfirmasi persetujuan pendaftaran.
            if (action === 'approve') {
                options = {
                    title: 'Setujui pendaftaran?',
                    text: 'Peserta ini akan dinyatakan lolos verifikasi pendaftaran.',
                    icon: 'question',
                    confirmButtonText: 'Ya, Setujui',
                    confirmButtonColor: '#047857',
                    cancelButtonText: 'Batal',
                    showCancelButton: true,
                    reverseButtons: true
                };
            }

            // Konfirmasi penolakan pendaftaran.
            if (action === 'reject') {
                const reason = form.querySelector('[name="rejection_reason"]').value.trim();

                // Jangan lanjutkan jika alasan penolakan belum memenuhi batas minimum.
                if (reason.length < 5) {
                    return;
                }

                options = {
                    title: 'Tolak pengajuan peserta?',
                    text: 'Alasan penolakan akan disimpan dalam riwayat pemeriksaan dan dapat dilihat peserta.',
                    icon: 'warning',
                    confirmButtonText: 'Ya, Tolak Pengajuan',
                    confirmButtonColor: '#dc2626',
                    cancelButtonText: 'Periksa Kembali',
                    showCancelButton: true,
                    reverseButtons: true
                };
            }

            // Kirim form hanya setelah admin mengonfirmasi tindakan.
            window.Swal.fire(options).then(function (result) {
                if (result.isConfirmed) {
                    form.dataset.confirmed = 'true';
                    HTMLFormElement.prototype.submit.call(form);
                }
            });
        });
    });
});
</script>
@endsection
