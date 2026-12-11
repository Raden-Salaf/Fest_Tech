@extends('layouts.app')

@section('title', 'Pendaftaran Saya - Festival Teknologi UNUSIA')

@section('content')
<div class="min-h-screen bg-[#F4F7F5]">

    {{-- Header halaman peserta --}}
    <section class="relative isolate overflow-hidden bg-[#06251D]">
        {{-- Dekorasi latar --}}
        <div class="pointer-events-none absolute -right-24 -top-32 h-96 w-96 rounded-full bg-emerald-500/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-teal-400/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-6xl px-5 py-12 md:px-10 md:py-16">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-4 py-2">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-300">
                        Participant Dashboard
                    </span>
                </div>

                <h1 class="mt-6 text-3xl font-black tracking-tight text-white sm:text-4xl md:text-5xl">
                    Pendaftaran
                    <span class="text-emerald-400">Saya.</span>
                </h1>

                <p class="mt-4 max-w-2xl text-sm leading-7 text-emerald-50/70 sm:text-base">
                    Pantau perjalanan kompetisimu di Festival Teknologi UNUSIA.
                    Periksa status verifikasi dan temukan informasi setiap pendaftaranmu di sini.
                </p>
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-3 text-xs font-medium text-emerald-100/70">
                <span class="inline-flex items-center gap-2">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    Area Peserta
                </span>
                <span class="text-emerald-100/30">/</span>
                <span>Riwayat Pendaftaran</span>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-5 py-10 md:px-10 md:py-12">

        {{-- Ringkasan pendaftaran --}}
        <div class="mb-10 grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-slate-900/5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">
                            Total Pendaftaran
                        </p>

                        <p class="mt-3 text-4xl font-black tracking-tight text-[#06251D]">
                            {{ $registrations->total() }}
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Seluruh kompetisi yang kamu ikuti
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                        </svg>
                    </div>
                </div>

                <div class="absolute -bottom-8 -right-5 h-24 w-24 rounded-full bg-emerald-500/5 transition-transform duration-500 group-hover:scale-150"></div>
            </div>

            <div class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-slate-900/5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">
                            Halaman Saat Ini
                        </p>

                        <p class="mt-3 text-4xl font-black tracking-tight text-emerald-700">
                            {{ $registrations->currentPage() }}
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Dari {{ $registrations->lastPage() }} halaman riwayat
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5v-15Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 20.5A2.5 2.5 0 0 1 6.5 18H20M8 7h8M8 11h6"/>
                        </svg>
                    </div>
                </div>

                <div class="absolute -bottom-8 -right-5 h-24 w-24 rounded-full bg-teal-500/5 transition-transform duration-500 group-hover:scale-150"></div>
            </div>

        </div>

        {{-- Daftar riwayat --}}
        <section>
            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">
                        Your Activity
                    </span>

                    <h2 class="mt-2 text-2xl font-black tracking-tight text-[#06251D]">
                        Riwayat Kompetisi
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Semua aktivitas pendaftaran kompetisimu dalam satu tempat.
                    </p>
                </div>

                <a
                    href="{{ route('kompetisi.index') }}"
                    class="inline-flex w-fit items-center gap-2 text-sm font-bold text-emerald-700 transition hover:text-emerald-900 cursor-pointer"
                >
                    Cari Kompetisi
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="space-y-4">

                @forelse ($registrations as $registration)

                    @php
                        $verificationStatus = $registration->verification_status;

                        $statusConfig = match ($verificationStatus) {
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
                            default => [
                                'label' => 'Menunggu Verifikasi',
                                'class' => 'border-amber-200 bg-amber-50 text-amber-800',
                                'dot' => 'bg-amber-500',
                            ],
                        };
                    @endphp

                    <article class="group overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition duration-300 hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-950/5">

                        <div class="p-5 sm:p-6">

                            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

                                {{-- Informasi pendaftaran --}}
                                <div class="min-w-0 flex-1">

                                    <div class="mb-4 flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-[11px] font-bold tracking-wide text-slate-600">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <rect x="4" y="4" width="16" height="16" rx="2"/>
                                                <path stroke-linecap="round" d="M8 9h8M8 13h5"/>
                                            </svg>
                                            {{ $registration->registration_code ?? 'Kode belum tersedia' }}
                                        </span>

                                        <span class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-bold {{ $statusConfig['class'] }}">
                                            <span class="h-2 w-2 rounded-full {{ $statusConfig['dot'] }}"></span>
                                            {{ $statusConfig['label'] }}
                                        </span>
                                    </div>

                                    <h3 class="text-lg font-extrabold leading-snug text-[#06251D] transition group-hover:text-emerald-800 sm:text-xl">
                                        {{ $registration->competition->name ?? 'Kompetisi tidak tersedia' }}
                                    </h3>

                                    <div class="mt-4 flex flex-wrap gap-x-6 gap-y-3 text-sm text-slate-500">

                                        @if ($registration->team_name)
                                            <span class="inline-flex items-center gap-2">
                                                <svg class="h-4 w-4 shrink-0 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM20 8v6M23 11h-6"/>
                                                </svg>
                                                <span>
                                                    <span class="font-semibold text-slate-700">Tim:</span>
                                                    {{ $registration->team_name }}
                                                </span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2">
                                                <svg class="h-4 w-4 shrink-0 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                    <circle cx="12" cy="8" r="4"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                                                </svg>
                                                <span>
                                                    <span class="font-semibold text-slate-700">Jenis:</span>
                                                    Individual
                                                </span>
                                            </span>
                                        @endif

                                        <span class="inline-flex items-center gap-2">
                                            <svg class="h-4 w-4 shrink-0 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM20 8v6M23 11h-6"/>
                                            </svg>
                                            <span>
                                                <span class="font-semibold text-slate-700">Anggota:</span>
                                                {{ $registration->members->count() }} orang
                                            </span>
                                        </span>

                                        <span class="inline-flex items-center gap-2">
                                            <svg class="h-4 w-4 shrink-0 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 3v4M8 3v4M3 11h18"/>
                                            </svg>
                                            <span>
                                                <span class="font-semibold text-slate-700">Tanggal:</span>
                                                {{ $registration->registered_at
                                                    ? $registration->registered_at->translatedFormat('d F Y, H:i')
                                                    : $registration->created_at->translatedFormat('d F Y, H:i') }}
                                            </span>
                                        </span>

                                    </div>
                                </div>

                                {{-- Aksi --}}
                                <div class="flex shrink-0 items-center border-t border-slate-100 pt-4 lg:border-0 lg:pt-0">
                                    <a
                                        href="{{ route('pendaftaran.status', $registration) }}"
                                        class="inline-flex w-full items-center justify-center gap-3 rounded-xl bg-[#087B48] px-6 py-3.5 text-sm font-bold text-white shadow-sm shadow-emerald-950/10 transition duration-200 hover:-translate-y-0.5 hover:bg-[#06643B] hover:shadow-lg cursor-pointer sm:w-auto"
                                    >
                                        Lihat Status
                                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                                        </svg>
                                    </a>
                                </div>

                            </div>
                        </div>

                        {{-- Garis dekoratif --}}
                        <div class="h-1 w-full bg-gradient-to-r from-emerald-700 via-emerald-400 to-teal-300 opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
                    </article>

                @empty

                    {{-- Empty state --}}
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm sm:py-20">

                        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-emerald-50 text-emerald-700">
                            <svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-7-4h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H3a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8 10 2.5 2.5L16 7"/>
                            </svg>
                        </div>

                        <span class="mt-6 inline-block text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">
                            Your Journey Starts Here
                        </span>

                        <h3 class="mt-3 text-xl font-black text-[#06251D] sm:text-2xl">
                            Belum Ada Pendaftaran
                        </h3>

                        <p class="mx-auto mt-3 max-w-md text-sm leading-7 text-slate-500">
                            Kamu belum mendaftarkan diri ke kompetisi mana pun.
                            Temukan kompetisi yang sesuai dengan minatmu dan mulai perjalananmu bersama Festival Teknologi UNUSIA!
                        </p>

                        <a
                            href="{{ route('kompetisi.index') }}"
                            class="mt-7 inline-flex items-center justify-center gap-3 rounded-xl bg-[#087B48] px-7 py-3.5 text-sm font-bold text-white shadow-sm shadow-emerald-950/10 transition duration-200 hover:-translate-y-0.5 hover:bg-[#06643B] hover:shadow-lg cursor-pointer"
                        >
                            Jelajahi Kompetisi
                            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                        </a>

                    </div>

                @endforelse

            </div>
        </section>

        {{-- Pagination --}}
        @if ($registrations->hasPages())
            <div class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                {{ $registrations->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
