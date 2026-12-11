@extends('layouts.admin')

@section('title', 'Manajemen Juri')

@section('content')
@php
    // Mengambil data juri pada halaman pagination yang sedang dibuka.
    $pageJudges = $judges->getCollection();

    // Statistik dihitung dari data halaman saat ini.
    $totalPageJudges = $pageJudges->count();
    $activePageJudges = $pageJudges->where('is_active', true)->count();
    $assignedPageJudges = $pageJudges->filter(
        fn ($judge) => $judge->competitions->isNotEmpty()
    )->count();
@endphp

{{-- Wrapper utama dengan padding agar konten tidak mepet ke sidebar. --}}
<div class="mx-auto w-full max-w-[1600px] space-y-7 px-5 py-6 sm:px-7 lg:px-9 xl:px-10">

    {{-- Header halaman --}}
    <section class="relative isolate overflow-hidden rounded-3xl bg-[#06251D] px-5 py-7 shadow-xl shadow-emerald-950/10 sm:px-8 sm:py-9 lg:px-10">
        {{-- Dekorasi background --}}
        <div class="pointer-events-none absolute -right-16 -top-24 -z-10 h-72 w-72 rounded-full bg-emerald-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 left-1/3 -z-10 h-64 w-64 rounded-full bg-cyan-500/10 blur-3xl"></div>

        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="max-w-2xl">
                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-emerald-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    FEST.TECH Administration
                </div>

                <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl lg:text-4xl">
                    Manajemen Juri
                </h1>

                <p class="mt-2 max-w-xl text-sm leading-6 text-emerald-100/70 sm:text-base">
                    Kelola profil, keahlian, dan penugasan juri untuk setiap kompetisi Festival Teknologi.
                </p>
            </div>

            <div class="flex shrink-0">
                <a
                    href="{{ route('admin.judges.create') }}"
                    class="inline-flex min-h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-950/20 transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-400 sm:w-auto"
                >
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                    </svg>
                    Tambah Juri
                </a>
            </div>
        </div>

        <div class="relative mt-7 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-white/10 pt-5 text-xs text-emerald-100/60">
            <span class="inline-flex items-center gap-2">
                <svg class="h-4 w-4 text-emerald-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10a4 4 0 010-8m4 18v-2a4 4 0 00-3-3.87M9 11a4 4 0 100-8 4 4 0 000 8z" />
                </svg>
                Pengelolaan profil juri
            </span>

            <span class="inline-flex items-center gap-2">
                <svg class="h-4 w-4 text-emerald-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 3a11.955 11.955 0 01-8.618 2.984A12.003 12.003 0 003 9c0 5.591 3.824 10.29 9 11.622C17.176 19.29 21 14.591 21 9c0-1.042-.133-2.053-.382-3.016z" />
                </svg>
                Penugasan kompetisi
            </span>
        </div>
    </section>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-4 text-sm text-emerald-800 shadow-sm">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-4 text-sm text-red-800 shadow-sm">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Statistik juri --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="group relative overflow-hidden rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:shadow-emerald-950/5">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-emerald-50 transition group-hover:scale-125"></div>

            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Juri di Halaman Ini</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-gray-900">{{ $totalPageJudges }}</p>
                    <p class="mt-1 text-xs text-gray-400">Data pada halaman aktif</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10a4 4 0 010-8m4 18v-2a4 4 0 00-3-3.87M9 11a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden rounded-2xl border border-blue-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-950/5">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-blue-50 transition group-hover:scale-125"></div>

            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Juri Aktif</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-gray-900">{{ $activePageJudges }}</p>
                    <p class="mt-1 text-xs text-gray-400">Pada halaman aktif</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-100 text-blue-700">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 3a11.955 11.955 0 01-8.618 2.984A12.003 12.003 0 003 9c0 5.591 3.824 10.29 9 11.622C17.176 19.29 21 14.591 21 9c0-1.042-.133-2.053-.382-3.016z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden rounded-2xl border border-orange-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:shadow-orange-950/5">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-orange-50 transition group-hover:scale-125"></div>

            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Sudah Ditugaskan</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-gray-900">{{ $assignedPageJudges }}</p>
                    <p class="mt-1 text-xs text-gray-400">Pada halaman aktif</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-orange-700">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                    </svg>
                </div>
            </div>
        </div>

    </section>

    {{-- Area daftar juri --}}
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        {{-- Header daftar --}}
        <div class="flex flex-col gap-2 border-b border-gray-100 px-5 py-5 sm:px-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold tracking-tight text-gray-900">Daftar Juri</h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Informasi juri dan kompetisi yang menjadi tanggung jawabnya.
                    </p>
                </div>

                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    {{ $judges->total() }} Total Data
                </span>
            </div>
        </div>

        {{-- Pencarian dan filter --}}
        <div class="grid grid-cols-1 gap-3 border-b border-gray-100 bg-gray-50/70 p-4 sm:grid-cols-[minmax(0,1fr)_190px] sm:p-5">

            <div class="relative">
                <label for="judge-search" class="sr-only">Cari juri</label>

                <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <circle cx="11" cy="11" r="7" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m20 20-4-4" />
                </svg>

                <input
                    type="search"
                    id="judge-search"
                    placeholder="Cari nama, keahlian, institusi, kompetisi..."
                    class="min-h-12 w-full rounded-xl border border-gray-200 bg-white py-3 pl-11 pr-4 text-sm text-gray-700 outline-none transition placeholder:text-gray-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                    autocomplete="off"
                >
            </div>

            <div class="relative">
                <label for="judge-status-filter" class="sr-only">Filter status juri</label>

                <select
                    id="judge-status-filter"
                    class="min-h-12 w-full cursor-pointer appearance-none rounded-xl border border-gray-200 bg-white px-4 py-3 pr-10 text-sm font-medium text-gray-700 outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                >
                    <option value="all">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Nonaktif</option>
                </select>

                <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                </svg>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 sm:col-span-2">
                <p class="text-xs text-gray-500">
                    Menampilkan <span id="judge-visible-count" class="font-bold text-gray-800">{{ $totalPageJudges }}</span> dari {{ $totalPageJudges }} juri di halaman ini
                </p>

                <button
                    type="button"
                    id="judge-reset-filter"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50"
                >
                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5M5.64 18.36A9 9 0 0118.36 5.64L20 9m-16 6 1.64 3.36" />
                    </svg>
                    Reset Filter
                </button>
            </div>
        </div>

        @if ($judges->count())
            {{-- Tabel desktop --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[950px] text-left text-sm">
                    <thead class="border-b border-gray-100 bg-gray-50/80 text-[10px] font-bold uppercase tracking-[0.14em] text-gray-500">
                        <tr>
                            <th class="px-6 py-4">Identitas Juri</th>
                            <th class="px-6 py-4">Jabatan / Institusi</th>
                            <th class="px-6 py-4">Penugasan</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @foreach ($judges as $judge)
                            @php
                                // Menyiapkan kata kunci pencarian dari seluruh informasi juri.
                                $searchText = strtolower(implode(' ', array_filter([
                                    $judge->name,
                                    $judge->expertise,
                                    $judge->position,
                                    $judge->institution,
                                    $judge->competitions->pluck('name')->implode(' '),
                                ])));
                            @endphp

                            <tr
                                class="judge-filter-item transition duration-150 hover:bg-emerald-50/30"
                                data-search="{{ $searchText }}"
                                data-status="{{ $judge->is_active ? 'active' : 'inactive' }}"
                            >
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        @if ($judge->photo)
                                            <img
                                                src="{{ asset('storage/' . $judge->photo) }}"
                                                alt="{{ $judge->name }}"
                                                loading="lazy"
                                                class="h-12 w-12 shrink-0 rounded-2xl border border-gray-200 object-cover shadow-sm"
                                            >
                                        @else
                                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-100 to-teal-100 text-base font-extrabold text-emerald-800">
                                                {{ strtoupper(substr($judge->name, 0, 1)) }}
                                            </div>
                                        @endif

                                        <div class="min-w-0">
                                            <p class="font-bold text-gray-900">{{ $judge->name }}</p>
                                            <p class="mt-1 max-w-[220px] truncate text-xs text-gray-500">
                                                {{ $judge->expertise ?: 'Keahlian belum diisi' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-5">
                                    <p class="font-semibold text-gray-800">{{ $judge->position ?: '-' }}</p>
                                    <p class="mt-1 max-w-[200px] truncate text-xs text-gray-500">{{ $judge->institution ?: '-' }}</p>
                                </td>

                                <td class="px-6 py-5">
                                    <div class="flex max-w-[240px] flex-wrap gap-1.5">
                                        @forelse ($judge->competitions as $competition)
                                            <span class="inline-flex rounded-lg border border-blue-100 bg-blue-50 px-2.5 py-1 text-[11px] font-semibold text-blue-700">
                                                {{ $competition->name }}
                                            </span>
                                        @empty
                                            <span class="text-xs italic text-gray-400">Belum ditugaskan</span>
                                        @endforelse
                                    </div>
                                </td>

                                <td class="px-6 py-5">
                                    @if ($judge->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-gray-100 px-3 py-1.5 text-xs font-bold text-gray-600">
                                            <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-5">
                                    <div class="flex items-center justify-center gap-2">
                                        <a
                                            href="{{ route('admin.judges.edit', $judge) }}"
                                            class="inline-flex min-h-9 cursor-pointer items-center gap-1.5 rounded-lg border border-blue-100 bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:border-blue-200 hover:bg-blue-100"
                                        >
                                            <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 2.651 2.651M8 16l8.5-8.5a2.121 2.121 0 013 3L11 19H8v-3z" />
                                            </svg>
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.judges.destroy', $judge) }}"
                                            method="POST"
                                            class="delete-judge-form"
                                            data-name="{{ $judge->name }}"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="inline-flex min-h-9 cursor-pointer items-center gap-1.5 rounded-lg border border-red-100 bg-red-50 px-3 py-2 text-xs font-bold text-red-600 transition hover:border-red-200 hover:bg-red-100"
                                            >
                                                <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16m-10 4v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" />
                                                </svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Kondisi pencarian desktop --}}
                <div id="judge-empty-filter-desktop" class="hidden px-6 py-16 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400">
                        <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m20 20-4-4" />
                        </svg>
                    </div>
                    <h3 class="mt-4 font-bold text-gray-800">Juri Tidak Ditemukan</h3>
                    <p class="mt-1 text-sm text-gray-500">Coba gunakan kata kunci atau filter status yang berbeda.</p>
                </div>
            </div>

            {{-- Kartu mobile --}}
            <div class="space-y-3 p-4 md:hidden">
                @foreach ($judges as $judge)
                    @php
                        // Kata kunci yang sama digunakan untuk pencarian pada tampilan mobile.
                        $searchText = strtolower(implode(' ', array_filter([
                            $judge->name,
                            $judge->expertise,
                            $judge->position,
                            $judge->institution,
                            $judge->competitions->pluck('name')->implode(' '),
                        ])));
                    @endphp

                    <article
                        class="judge-filter-item rounded-2xl border border-gray-200 bg-white p-4 shadow-sm transition hover:border-emerald-200"
                        data-search="{{ $searchText }}"
                        data-status="{{ $judge->is_active ? 'active' : 'inactive' }}"
                    >
                        <div class="flex items-start gap-3">
                            @if ($judge->photo)
                                <img
                                    src="{{ asset('storage/' . $judge->photo) }}"
                                    alt="{{ $judge->name }}"
                                    loading="lazy"
                                    class="h-14 w-14 shrink-0 rounded-2xl border border-gray-200 object-cover"
                                >
                            @else
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-100 to-teal-100 text-lg font-extrabold text-emerald-800">
                                    {{ strtoupper(substr($judge->name, 0, 1)) }}
                                </div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <h3 class="break-words text-sm font-bold text-gray-900">{{ $judge->name }}</h3>
                                        <p class="mt-1 text-xs text-gray-500">{{ $judge->expertise ?: 'Keahlian belum diisi' }}</p>
                                    </div>

                                    @if ($judge->is_active)
                                        <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-gray-100 px-2.5 py-1 text-[10px] font-bold text-gray-600">
                                            <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-3 rounded-xl bg-gray-50 p-3">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Jabatan / Institusi</p>
                                <p class="mt-1 text-xs font-semibold text-gray-800">{{ $judge->position ?: '-' }}</p>
                                <p class="mt-0.5 text-xs text-gray-500">{{ $judge->institution ?: '-' }}</p>
                            </div>

                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Kompetisi</p>
                                <div class="mt-1.5 flex flex-wrap gap-1.5">
                                    @forelse ($judge->competitions as $competition)
                                        <span class="rounded-lg border border-blue-100 bg-blue-50 px-2.5 py-1 text-[10px] font-semibold text-blue-700">
                                            {{ $competition->name }}
                                        </span>
                                    @empty
                                        <span class="text-xs italic text-gray-400">Belum ditugaskan</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-2">
                            <a
                                href="{{ route('admin.judges.edit', $judge) }}"
                                class="inline-flex min-h-10 cursor-pointer items-center justify-center gap-2 rounded-xl border border-blue-100 bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-100"
                            >
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 2.651 2.651M8 16l8.5-8.5a2.121 2.121 0 013 3L11 19H8v-3z" />
                                </svg>
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.judges.destroy', $judge) }}"
                                method="POST"
                                class="delete-judge-form"
                                data-name="{{ $judge->name }}"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="inline-flex min-h-10 w-full cursor-pointer items-center justify-center gap-2 rounded-xl border border-red-100 bg-red-50 px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-100"
                                >
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16m-10 4v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" />
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach

                {{-- Kondisi pencarian mobile --}}
                <div id="judge-empty-filter-mobile" class="hidden rounded-2xl border border-dashed border-gray-300 px-5 py-12 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400">
                        <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m20 20-4-4" />
                        </svg>
                    </div>
                    <h3 class="mt-4 font-bold text-gray-800">Juri Tidak Ditemukan</h3>
                    <p class="mt-1 text-sm text-gray-500">Coba gunakan kata kunci atau filter status yang berbeda.</p>
                </div>
            </div>

        @else
            {{-- Kondisi ketika database belum memiliki juri --}}
            <div class="px-5 py-16 text-center sm:py-20">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                    <svg class="h-8 w-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10a4 4 0 010-8m4 18v-2a4 4 0 00-3-3.87M9 11a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                </div>

                <h3 class="mt-5 text-lg font-bold text-gray-900">Belum Ada Data Juri</h3>
                <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-gray-500">
                    Belum ada juri yang terdaftar. Tambahkan juri pertama untuk mulai mengelola profil dan penugasan kompetisi.
                </p>

                <a
                    href="{{ route('admin.judges.create') }}"
                    class="mt-6 inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-700"
                >
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                    </svg>
                    Tambah Juri Pertama
                </a>
            </div>
        @endif

        {{-- Pagination Laravel --}}
        @if ($judges->hasPages())
            <div class="border-t border-gray-100 bg-white px-4 py-4 sm:px-6">
                {{ $judges->links() }}
            </div>
        @endif

    </section>

</div>

{{-- Pencarian dan filter juri --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('judge-search');
        const statusFilter = document.getElementById('judge-status-filter');
        const resetButton = document.getElementById('judge-reset-filter');
        const visibleCount = document.getElementById('judge-visible-count');

        // Mengambil semua elemen juri pada tampilan desktop dan mobile.
        const judgeItems = document.querySelectorAll('.judge-filter-item');

        const emptyDesktop = document.getElementById('judge-empty-filter-desktop');
        const emptyMobile = document.getElementById('judge-empty-filter-mobile');

        if (!searchInput || !statusFilter || !resetButton || !visibleCount) {
            return;
        }

        // Menjalankan pencarian berdasarkan teks dan status juri.
        function filterJudges() {
            const keyword = searchInput.value.trim().toLowerCase();
            const selectedStatus = statusFilter.value;

            let visibleItems = 0;

            judgeItems.forEach(function (item) {
                const searchableText = item.dataset.search || '';
                const judgeStatus = item.dataset.status || '';

                const matchesKeyword = searchableText.includes(keyword);
                const matchesStatus = selectedStatus === 'all' || judgeStatus === selectedStatus;

                const isVisible = matchesKeyword && matchesStatus;

                item.classList.toggle('hidden', !isVisible);

                if (isVisible) {
                    visibleItems++;
                }
            });

            // Setiap juri memiliki representasi desktop dan mobile.
            // Karena itu jumlah data unik dihitung dari salah satu tampilan saja.
            const uniqueVisibleCount = Math.floor(visibleItems / 2);

            visibleCount.textContent = uniqueVisibleCount;

            // Menampilkan pesan jika pencarian tidak menemukan juri.
            const noResults = uniqueVisibleCount === 0;

            if (emptyDesktop) {
                emptyDesktop.classList.toggle('hidden', !noResults);
            }

            if (emptyMobile) {
                emptyMobile.classList.toggle('hidden', !noResults);
            }
        }

        // Menjalankan pencarian saat pengguna mengetik.
        searchInput.addEventListener('input', filterJudges);

        // Menjalankan filter saat status berubah.
        statusFilter.addEventListener('change', filterJudges);

        // Mengembalikan pencarian dan filter ke kondisi awal.
        resetButton.addEventListener('click', function () {
            searchInput.value = '';
            statusFilter.value = 'all';

            filterJudges();
            searchInput.focus();
        });

        // Memastikan jumlah awal sesuai data yang ditampilkan.
        filterJudges();
    });

    // Konfirmasi penghapusan menggunakan SweetAlert2.
    document.querySelectorAll('.delete-judge-form').forEach((form) => {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const judgeName = this.dataset.name;

            Swal.fire({
                title: 'Hapus juri?',
                text: `Data juri ${judgeName} akan dihapus.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });
</script>
@endpush

@endsection
