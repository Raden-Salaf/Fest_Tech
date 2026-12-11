@extends('layouts.admin')

@section('title', 'Manajemen Pengumpulan Karya')

@section('content')
<div class="mx-auto w-full max-w-[1600px] space-y-6 px-5 py-6 sm:px-6 lg:px-8 lg:py-8 xl:px-10">

    {{-- Header halaman --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#06251D] via-[#0B382C] to-[#115E45] p-6 text-white shadow-xl sm:p-8">
        <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-emerald-400/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="relative flex flex-col justify-between gap-6 lg:flex-row lg:items-center">
            <div class="max-w-2xl">
                <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-emerald-200">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    Submission Management
                </div>

                <h1 class="text-2xl font-black tracking-tight sm:text-3xl lg:text-4xl">
                    Pengumpulan Karya
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-6 text-emerald-50/75 sm:text-base">
                    Pantau seluruh karya yang dikirim peserta, periksa versi pengumpulan, dan ekspor data karya setiap kompetisi ke Excel.
                </p>
            </div>

            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-white/15 bg-white/10 shadow-lg backdrop-blur">
                <svg class="h-8 w-8 text-emerald-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M12 3l7.5 4.5v5.25c0 4.125-3.15 7.8-7.5 8.25-4.35-.45-7.5-4.125-7.5-8.25V7.5L12 3Z"/>
                </svg>
            </div>
        </div>
    </section>

    {{-- Ringkasan --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Pengumpulan</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-gray-900">
                        {{ $submissions->total() }}
                    </p>
                    <p class="mt-1 text-xs text-gray-400">
                        {{ $competitionId ? 'Sesuai filter kompetisi' : 'Seluruh submission peserta' }}
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h8M8 11h8M8 15h5M5 3.75h14A1.25 1.25 0 0 1 20.25 5v14A1.25 1.25 0 0 1 19 20.25H5A1.25 1.25 0 0 1 3.75 19V5A1.25 1.25 0 0 1 5 3.75Z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Halaman Saat Ini</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-gray-900">
                        {{ $submissions->currentPage() }}
                    </p>
                    <p class="mt-1 text-xs text-gray-400">
                        Dari {{ $submissions->lastPage() }} halaman
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6.75h16M4 12h16M4 17.25h16"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    {{-- Daftar pengumpulan --}}
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        {{-- Header daftar --}}
        <div class="border-b border-gray-100 p-5 sm:p-6">
            <div class="flex flex-col gap-2">
                <h2 class="text-lg font-bold text-gray-900">Daftar Submission</h2>
                <p class="text-sm text-gray-500">
                    Cari, filter, dan ekspor pengumpulan karya berdasarkan kompetisi.
                </p>
            </div>

            {{-- Filter dan pencarian --}}
            <form
                action="{{ route('admin.submissions.index') }}"
                method="GET"
                class="mt-5 grid grid-cols-1 gap-3 lg:grid-cols-12"
            >
                {{-- Filter kompetisi --}}
                <div class="lg:col-span-4">
                    <label for="competition_id" class="mb-2 block text-xs font-bold uppercase tracking-wider text-gray-500">
                        Filter Kompetisi
                    </label>

                    <select
                        id="competition_id"
                        name="competition_id"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-100"
                    >
                        <option value="">Semua Kompetisi</option>

                        @foreach ($competitions as $competition)
                            <option
                                value="{{ $competition->id }}"
                                @selected((string) $competitionId === (string) $competition->id)
                            >
                                {{ $competition->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Pencarian --}}
                <div class="lg:col-span-5">
                    <label for="search" class="mb-2 block text-xs font-bold uppercase tracking-wider text-gray-500">
                        Pencarian
                    </label>

                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35M19 10.5a8.5 8.5 0 1 1-17 0 8.5 8.5 0 0 1 17 0Z"/>
                        </svg>

                        <input
                            id="search"
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari tim, kode pendaftaran, kompetisi..."
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3 pl-10 pr-4 text-sm text-gray-700 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-100"
                        >
                    </div>
                </div>

                {{-- Tombol pencarian --}}
                <div class="flex items-end gap-2 lg:col-span-3">
                    <button
                        type="submit"
                        class="inline-flex min-h-[46px] flex-1 cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-700 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-800 hover:shadow-md"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35M19 10.5a8.5 8.5 0 1 1-17 0 8.5 8.5 0 0 1 17 0Z"/>
                        </svg>
                        Terapkan
                    </button>

                    @if ($search !== '' || $competitionId)
                        <a
                            href="{{ route('admin.submissions.index') }}"
                            class="inline-flex min-h-[46px] cursor-pointer items-center justify-center rounded-xl border border-gray-200 px-4 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            {{-- Area export Excel --}}
            <div class="mt-5 flex flex-col gap-3 rounded-2xl border border-emerald-100 bg-gradient-to-r from-emerald-50/80 to-cyan-50/60 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
                <div class="flex items-start gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 3.75h5.5L19.25 9.5v10.75A1.25 1.25 0 0 1 18 21.5H6A1.25 1.25 0 0 1 4.75 20.25V5A1.25 1.25 0 0 1 6 3.75h2Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 3.75V9.5h5.75M8 13l2 2 2-2m-2 2v3m4-5h2m-2 3h2"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold text-gray-900">
                            Export Data Pengumpulan
                        </h3>
                        <p class="mt-1 text-xs leading-5 text-gray-500">
                            Unduh seluruh data submission satu kompetisi beserta jawaban field dinamis dalam format Excel.
                        </p>
                    </div>
                </div>

                @if ($competitionId)
                    <a
                        href="{{ route('admin.submissions.export', ['competition_id' => $competitionId]) }}"
                        class="inline-flex min-h-[44px] cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-800 hover:shadow-md"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75v11.5m0 0 4-4m-4 4-4-4M4.75 16.5v2.75A1.25 1.25 0 0 0 6 20.5h12a1.25 1.25 0 0 0 1.25-1.25V16.5"/>
                        </svg>
                        Export Excel
                    </a>
                @else
                    <div class="inline-flex min-h-[44px] cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-gray-200 px-5 py-3 text-sm font-bold text-gray-400" title="Pilih kompetisi terlebih dahulu">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M10.3 3.9 2.8 17.2a1.5 1.5 0 0 0 1.3 2.3h15.8a1.5 1.5 0 0 0 1.3-2.3L13.3 3.9a1.5 1.5 0 0 0-3 0Z"/>
                        </svg>
                        Pilih Kompetisi
                    </div>
                @endif
            </div>

            {{-- Informasi filter aktif --}}
            @if ($competitionId)
                @php
                    // Ambil nama kompetisi yang sedang dipilih untuk informasi filter.
                    $selectedCompetition = $competitions->firstWhere('id', (int) $competitionId);
                @endphp

                <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
                    <span class="font-semibold text-gray-500">Filter aktif:</span>

                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 font-semibold text-emerald-800">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        {{ $selectedCompetition?->name ?? 'Kompetisi terpilih' }}
                    </span>
                </div>
            @endif
        </div>

        @if ($submissions->count() > 0)

            {{-- Tampilan desktop --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[850px] text-left">
                    <thead class="bg-gray-50">
                        <tr class="text-xs font-bold uppercase tracking-wider text-gray-500">
                            <th class="px-6 py-4">Peserta / Tim</th>
                            <th class="px-6 py-4">Kompetisi</th>
                            <th class="px-6 py-4">Versi</th>
                            <th class="px-6 py-4">Pengumpulan Terakhir</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @foreach ($submissions as $submission)
                            <tr class="transition hover:bg-emerald-50/30">
                                <td class="px-6 py-5">
                                    <div class="font-bold text-gray-900">
                                        {{ $submission->registration?->team_name ?? 'Tim tidak ditemukan' }}
                                    </div>
                                    <div class="mt-1 text-xs text-gray-500">
                                        {{ $submission->registration?->registration_code ?? 'Kode tidak tersedia' }}
                                    </div>
                                </td>

                                <td class="px-6 py-5">
                                    <span class="inline-flex rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-800">
                                        {{ $submission->registration?->competition?->name ?? 'Kompetisi tidak ditemukan' }}
                                    </span>
                                </td>

                                <td class="px-6 py-5">
                                    <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">
                                        {{ $submission->versions_count }} versi
                                    </span>
                                </td>

                                <td class="px-6 py-5">
                                    <div class="text-sm font-semibold text-gray-700">
                                        {{ $submission->last_submitted_at?->translatedFormat('d M Y') ?? '-' }}
                                    </div>
                                    <div class="mt-1 text-xs text-gray-400">
                                        {{ $submission->last_submitted_at?->format('H:i') ?? '' }}
                                    </div>
                                </td>

                                <td class="px-6 py-5 text-right">
                                    <a
                                        href="{{ route('admin.submissions.show', $submission) }}"
                                        class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-emerald-700 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-800 hover:shadow-md"
                                    >
                                        Detail
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Tampilan mobile --}}
            <div class="space-y-3 p-4 md:hidden">
                @foreach ($submissions as $submission)
                    <article class="rounded-2xl border border-gray-200 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h3 class="break-words font-bold text-gray-900">
                                    {{ $submission->registration?->team_name ?? 'Tim tidak ditemukan' }}
                                </h3>
                                <p class="mt-1 break-all text-xs text-gray-500">
                                    {{ $submission->registration?->registration_code ?? 'Kode tidak tersedia' }}
                                </p>
                            </div>

                            <span class="shrink-0 rounded-full bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-700">
                                {{ $submission->versions_count }} versi
                            </span>
                        </div>

                        <div class="mt-4 space-y-2 border-t border-gray-100 pt-3">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Kompetisi</p>
                                <p class="mt-1 text-sm font-medium text-gray-700">
                                    {{ $submission->registration?->competition?->name ?? 'Kompetisi tidak ditemukan' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Pengumpulan terakhir</p>
                                <p class="mt-1 text-sm text-gray-700">
                                    {{ $submission->last_submitted_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <a
                            href="{{ route('admin.submissions.show', $submission) }}"
                            class="mt-4 flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-700 px-4 py-3 text-sm font-bold text-white transition hover:bg-emerald-800"
                        >
                            Lihat Detail Pengumpulan
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </article>
                @endforeach
            </div>

        @else

            {{-- Empty state --}}
            <div class="px-5 py-16 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-gray-400">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M8 7h8M8 11h8M8 15h5M5 3.75h14A1.25 1.25 0 0 1 20.25 5v14A1.25 1.25 0 0 1 19 20.25H5A1.25 1.25 0 0 1 3.75 19V5A1.25 1.25 0 0 1 5 3.75Z"/>
                    </svg>
                </div>

                <h3 class="mt-5 text-lg font-bold text-gray-900">
                    {{ $search !== '' || $competitionId ? 'Pengumpulan tidak ditemukan' : 'Belum ada karya dikumpulkan' }}
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-gray-500">
                    @if ($search !== '' || $competitionId)
                        Tidak ada submission yang cocok dengan pencarian atau kompetisi yang dipilih. Coba ubah filter untuk melihat data lainnya.
                    @else
                        Pengumpulan karya peserta akan muncul di halaman ini setelah mereka mengirimkan hasil pekerjaannya.
                    @endif
                </p>

                @if ($search !== '' || $competitionId)
                    <a
                        href="{{ route('admin.submissions.index') }}"
                        class="mt-5 inline-flex cursor-pointer rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800"
                    >
                        Tampilkan Semua
                    </a>
                @endif
            </div>

        @endif

        {{-- Pagination --}}
        @if ($submissions->hasPages())
            <div class="border-t border-gray-100 px-5 py-4 sm:px-6">
                {{ $submissions->withQueryString()->links() }}
            </div>
        @endif
    </section>

    <p class="text-center text-xs text-gray-400">
        FEST.TECH Administrator Panel · Submission Management
    </p>
</div>
@endsection
