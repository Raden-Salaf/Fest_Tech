@extends('layouts.admin')

@section('title', 'Manajemen Twibbon - FEST.TECH')

@section('page-heading', 'Manajemen Twibbon')

@section('content')

@php
    // Menghitung statistik berdasarkan kompetisi pada halaman saat ini.
    $currentCompetitions = $competitions->getCollection();

    $totalConfigured = $currentCompetitions
        ->filter(fn ($competition) => $competition->twibbonTemplate !== null)
        ->count();

    $totalActive = $currentCompetitions
        ->filter(fn ($competition) => $competition->twibbonTemplate?->is_active)
        ->count();

    $totalInactive = $totalConfigured - $totalActive;
@endphp

<div class="mx-auto w-full max-w-7xl space-y-7 px-4 pb-10 sm:px-6 lg:px-8">

    {{-- HERO --}}
    <section class="relative isolate overflow-hidden rounded-3xl bg-[#06251D] p-6 text-white shadow-xl shadow-emerald-950/10 sm:p-8 lg:p-10">

        {{-- Dekorasi glow --}}
        <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-emerald-400/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 left-1/3 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="relative z-10 flex flex-col justify-between gap-6 lg:flex-row lg:items-center">

            <div class="max-w-2xl">
                <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.18em] text-emerald-200">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
                    FEST.TECH Management
                </div>

                <h2 class="text-3xl font-black tracking-tight sm:text-4xl">
                    Manajemen <span class="text-emerald-300">Twibbon.</span>
                </h2>

                <p class="mt-3 max-w-xl text-sm leading-7 text-emerald-50/70 sm:text-base">
                    Kelola template Twibbon untuk setiap kompetisi. Unggah desain PNG transparan,
                    atur caption publikasi, dan aktifkan Twibbon agar peserta dapat menggunakannya.
                </p>
            </div>

            <div class="flex h-24 w-24 shrink-0 items-center justify-center self-start rounded-3xl border border-white/10 bg-white/10 shadow-lg shadow-black/10 backdrop-blur-sm lg:self-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v9a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 16.5v-9Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 17 5-5 3 3 2-2 5 5M8.5 9.5h.01" />
                </svg>
            </div>

        </div>
    </section>


    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800 shadow-sm">
            <svg class="mt-0.5 h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6" />
            </svg>
            <p class="text-sm font-semibold">{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-800 shadow-sm">
            <svg class="mt-0.5 h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12" />
            </svg>
            <p class="text-sm font-semibold">{{ session('error') }}</p>
        </div>
    @endif


    {{-- STATISTIK --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Total kompetisi --}}
        <div class="group relative overflow-hidden rounded-2xl border border-blue-100 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-blue-100/70">
            <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-blue-100/70 blur-2xl transition duration-500 group-hover:scale-150"></div>

            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Total Kompetisi</p>
                    <h3 class="mt-3 text-3xl font-black tabular-nums text-slate-800">
                        {{ $competitions->total() }}
                    </h3>
                    <p class="mt-1 text-xs text-blue-600">Seluruh kompetisi</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v11a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 17.5v-11Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 8h8M8 12h8M8 16h4" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Sudah dikonfigurasi --}}
        <div class="group relative overflow-hidden rounded-2xl border border-violet-100 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-violet-100/70">
            <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-violet-100/70 blur-2xl transition duration-500 group-hover:scale-150"></div>

            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Sudah Dikonfigurasi</p>
                    <h3 class="mt-3 text-3xl font-black tabular-nums text-slate-800">
                        {{ $totalConfigured }}
                    </h3>
                    <p class="mt-1 text-xs text-violet-600">Pada halaman ini</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-50 text-violet-600">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m5 12 4 4L19 6" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Aktif --}}
        <div class="group relative overflow-hidden rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-emerald-100/70">
            <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-emerald-100/70 blur-2xl transition duration-500 group-hover:scale-150"></div>

            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Twibbon Aktif</p>
                    <h3 class="mt-3 text-3xl font-black tabular-nums text-slate-800">
                        {{ $totalActive }}
                    </h3>
                    <p class="mt-1 text-xs text-emerald-600">Pada halaman ini</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v3m0 12v3m9-9h-3M6 12H3m15.364-6.364-2.121 2.121M7.757 16.243l-2.121 2.121m12.728 0-2.121-2.121M7.757 7.757 5.636 5.636" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Nonaktif / belum dikonfigurasi --}}
        <div class="group relative overflow-hidden rounded-2xl border border-amber-100 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-amber-100/70">
            <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-amber-100/70 blur-2xl transition duration-500 group-hover:scale-150"></div>

            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Nonaktif</p>
                    <h3 class="mt-3 text-3xl font-black tabular-nums text-slate-800">
                        {{ $totalInactive }}
                    </h3>
                    <p class="mt-1 text-xs text-amber-600">Pada halaman ini</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v3m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                    </svg>
                </div>
            </div>
        </div>

    </section>


    {{-- INFORMASI --}}
    <section class="rounded-2xl border border-cyan-100 bg-cyan-50/70 p-5">
        <div class="flex items-start gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-100 text-cyan-700">
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M12 14a4 4 0 1 0-4-4m4 4v-1" />
                    <circle cx="12" cy="12" r="9" stroke-width="2" />
                </svg>
            </div>

            <div>
                <h3 class="font-bold text-cyan-950">Cara kerja Manajemen Twibbon</h3>
                <p class="mt-1 text-sm leading-6 text-cyan-900/80">
                    Setiap kompetisi memiliki maksimal satu konfigurasi Twibbon.
                    Kamu dapat mengganti template PNG dan caption kapan saja tanpa perlu membuat kompetisi baru.
                    Peserta nantinya dapat menggunakan Twibbon setelah pendaftarannya diterima.
                </p>
            </div>
        </div>
    </section>


    {{-- DAFTAR KOMPETISI --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div>
                <h3 class="text-lg font-black text-slate-800">Daftar Kompetisi</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Pilih kompetisi untuk mengatur template dan caption Twibbon.
                </p>
            </div>

            <div class="inline-flex w-fit items-center gap-2 rounded-xl bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                {{ $competitions->total() }} Kompetisi
            </div>
        </div>


        @if ($competitions->count())

            {{-- TABEL DESKTOP --}}
            <div class="hidden overflow-x-auto lg:block">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Kompetisi</th>
                            <th class="px-6 py-4">Template</th>
                            <th class="px-6 py-4">Status Twibbon</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($competitions as $competition)
                            @php
                                $twibbon = $competition->twibbonTemplate;
                            @endphp

                            <tr class="transition duration-200 hover:bg-slate-50/80">

                                {{-- Nama kompetisi --}}
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 font-black text-emerald-700">
                                            {{ str_pad($competition->id, 2, '0', STR_PAD_LEFT) }}
                                        </div>

                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-800">
                                                {{ $competition->name }}
                                            </p>
                                            <p class="mt-1 text-xs text-slate-400">
                                                ID Kompetisi #{{ $competition->id }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Preview template --}}
                                <td class="px-6 py-5">
                                    @if ($twibbon)
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-1">
                                                <img
                                                    src="{{ asset('storage/' . $twibbon->template_path) }}"
                                                    alt="Template Twibbon {{ $competition->name }}"
                                                    class="h-full w-full object-contain"
                                                    loading="lazy"
                                                >
                                            </div>
                                            <div>
                                                <p class="text-sm font-semibold text-slate-700">Template tersedia</p>
                                                <p class="mt-1 text-xs text-slate-400">PNG</p>
                                            </div>
                                        </div>
                                    @else
                                        <div class="flex items-center gap-2 text-sm text-slate-400">
                                            <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50">
                                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5v14m-7-7h14" />
                                                </svg>
                                            </div>
                                            Belum ada template
                                        </div>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-5">
                                    @if (!$twibbon)
                                        <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600">
                                            <span class="h-2 w-2 rounded-full bg-slate-400"></span>
                                            Belum dikonfigurasi
                                        </span>
                                    @elseif ($twibbon->is_active)
                                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                            <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td class="px-6 py-5">
                                    <div class="flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('admin.twibbons.edit', $competition) }}"
                                            class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm shadow-emerald-600/20 transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-700 hover:shadow-lg"
                                        >
                                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-5m-1.414-9.414a2 2 0 0 1 2.828 2.828L11.828 15H9v-2.828l8.586-8.586Z" />
                                            </svg>
                                            {{ $twibbon ? 'Atur Twibbon' : 'Buat Twibbon' }}
                                        </a>

                                        @if ($twibbon)
                                            <form
                                                action="{{ route('admin.twibbons.destroy', $competition) }}"
                                                method="POST"
                                                data-confirm-delete
                                                data-confirm-title="Hapus konfigurasi Twibbon?"
                                                data-confirm-text="Template Twibbon untuk kompetisi ini akan dihapus."
                                                data-confirm-button="Ya, hapus"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="inline-flex cursor-pointer items-center justify-center rounded-xl border border-red-100 bg-red-50 p-2.5 text-red-600 transition hover:bg-red-100"
                                                    title="Hapus konfigurasi Twibbon"
                                                >
                                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7 5 7m3 0V5a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2m2 0v12a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2V7m3 4v6m4-6v6" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>


            {{-- KARTU MOBILE --}}
            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 lg:hidden">
                @foreach ($competitions as $competition)
                    @php
                        $twibbon = $competition->twibbonTemplate;
                    @endphp

                    <article class="group rounded-2xl border border-slate-200 bg-white p-4 transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-100/60">

                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 font-black text-emerald-700">
                                    {{ str_pad($competition->id, 2, '0', STR_PAD_LEFT) }}
                                </div>

                                <div class="min-w-0">
                                    <h4 class="line-clamp-2 font-bold text-slate-800">
                                        {{ $competition->name }}
                                    </h4>
                                    <p class="mt-1 text-xs text-slate-400">
                                        Kompetisi #{{ $competition->id }}
                                    </p>
                                </div>
                            </div>

                            @if (!$twibbon)
                                <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-600">
                                    Belum ada
                                </span>
                            @elseif ($twibbon->is_active)
                                <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">
                                    Aktif
                                </span>
                            @else
                                <span class="shrink-0 rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-700">
                                    Nonaktif
                                </span>
                            @endif
                        </div>

                        <div class="mt-4 rounded-xl bg-slate-50 p-3">
                            @if ($twibbon)
                                <div class="flex items-center gap-3">
                                    <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-white p-1">
                                        <img
                                            src="{{ asset('storage/' . $twibbon->template_path) }}"
                                            alt="Template Twibbon"
                                            class="h-full w-full object-contain"
                                            loading="lazy"
                                        >
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-700">Template tersedia</p>
                                        <p class="mt-1 text-xs text-slate-400">Format PNG</p>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-center gap-3 text-slate-400">
                                    <div class="flex h-16 w-16 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-white">
                                        <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5v14m-7-7h14" />
                                        </svg>
                                    </div>
                                    <p class="text-sm font-medium">Template belum diunggah</p>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4 flex gap-2">
                            <a
                                href="{{ route('admin.twibbons.edit', $competition) }}"
                                class="inline-flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-600 px-3 py-3 text-xs font-bold text-white transition hover:bg-emerald-700"
                            >
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-5m-1.414-9.414a2 2 0 0 1 2.828 2.828L11.828 15H9v-2.828l8.586-8.586Z" />
                                </svg>
                                {{ $twibbon ? 'Atur Twibbon' : 'Buat Twibbon' }}
                            </a>

                            @if ($twibbon)
                                <form
                                    action="{{ route('admin.twibbons.destroy', $competition) }}"
                                    method="POST"
                                    data-confirm-delete
                                    data-confirm-title="Hapus konfigurasi Twibbon?"
                                    data-confirm-text="Template Twibbon untuk kompetisi ini akan dihapus."
                                    data-confirm-button="Ya, hapus"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="inline-flex h-full cursor-pointer items-center justify-center rounded-xl border border-red-100 bg-red-50 px-3 text-red-600 transition hover:bg-red-100"
                                        title="Hapus konfigurasi"
                                    >
                                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7 5 7m3 0V5a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2m2 0v12a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2V7m3 4v6m4-6v6" />
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>

                    </article>
                @endforeach
            </div>

            {{-- PAGINATION --}}
            @if ($competitions->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $competitions->links() }}
                </div>
            @endif

        @else

            {{-- EMPTY STATE --}}
            <div class="px-5 py-16 text-center">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-slate-100 text-slate-400">
                    <svg class="h-10 w-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v11a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 17.5v-11Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 8h8M8 12h8" />
                    </svg>
                </div>

                <h3 class="mt-5 text-lg font-black text-slate-800">
                    Belum Ada Kompetisi
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                    Belum ada data kompetisi yang dapat dikelola.
                    Tambahkan kompetisi terlebih dahulu melalui menu Manajemen Kompetisi.
                </p>
            </div>

        @endif

    </section>

</div>

@endsection
