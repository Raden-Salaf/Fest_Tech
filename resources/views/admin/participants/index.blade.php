@extends('layouts.admin')

@section('title', 'Peserta Kompetisi - Festival Teknologi')

@section('content')
<main class="mx-auto w-full max-w-7xl space-y-7 px-5 py-6 sm:px-7 sm:py-8 lg:px-9 xl:px-10">

    {{-- Hero halaman --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#06251D] via-[#0B3B2D] to-emerald-900 p-6 text-white shadow-xl shadow-emerald-950/10 sm:p-8">
        <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-emerald-400/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/3 h-56 w-56 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="relative z-10">
            <div class="inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-white/10 px-3 py-1.5 text-xs font-semibold tracking-wide text-emerald-100 backdrop-blur-sm">
                <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                PARTICIPANT MANAGEMENT
            </div>

            <div class="mt-5 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h1 class="text-2xl font-black tracking-tight sm:text-3xl lg:text-4xl">
                        Peserta Kompetisi
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-6 text-emerald-100/80 sm:text-base">
                        Kelola pendaftaran, pantau status verifikasi, dan periksa kelengkapan data peserta Festival Teknologi UNUSIA.
                    </p>
                </div>

                <div class="rounded-2xl border border-white/10 bg-white/10 px-5 py-4 backdrop-blur-sm">
                    <p class="text-xs font-medium text-emerald-100/70">Total data pada halaman</p>
                    <p class="mt-1 text-2xl font-black text-white">
                        {{ $registrations->total() }}
                        <span class="text-sm font-medium text-emerald-100/70">pendaftaran</span>
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Kartu statistik --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        {{-- Total pendaftaran --}}
        <div class="group relative overflow-hidden rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 to-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-emerald-900/5">
            <div class="pointer-events-none absolute -right-7 -top-7 h-28 w-28 rounded-full bg-emerald-200/40 blur-2xl transition group-hover:bg-emerald-300/50"></div>

            <div class="relative">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-emerald-800">Total Pendaftaran</p>
                        <p class="mt-3 text-3xl font-black tabular-nums text-emerald-950">
                            {{ $registrations->total() }}
                        </p>
                        <p class="mt-1 text-xs text-emerald-700/70">
                            Seluruh data pendaftaran
                        </p>
                    </div>

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-2xl shadow-sm">
                        👥
                    </div>
                </div>
            </div>
        </div>

        {{-- Menunggu verifikasi --}}
        <div class="group relative overflow-hidden rounded-2xl border border-amber-100 bg-gradient-to-br from-amber-50 to-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-amber-900/5">
            <div class="pointer-events-none absolute -right-7 -top-7 h-28 w-28 rounded-full bg-amber-200/40 blur-2xl transition group-hover:bg-amber-300/50"></div>

            <div class="relative">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-amber-800">Menunggu Verifikasi</p>
                        <p class="mt-3 text-3xl font-black tabular-nums text-amber-950">
                            {{ \App\Models\CompetitionRegistration::where('verification_status', 'pending')->count() }}
                        </p>
                        <p class="mt-1 text-xs text-amber-700/70">
                            Pendaftaran perlu diperiksa
                        </p>
                    </div>

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-100 text-2xl shadow-sm">
                        ⏳
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Filter dan pencarian --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
        <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white px-6 py-5 sm:px-7">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-xl">
                        🔎
                    </div>
                    <div>
                        <h2 class="font-bold text-slate-900">Pencarian & Filter</h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Temukan pendaftaran berdasarkan peserta, kompetisi, atau status.
                        </p>
                    </div>
                </div>

                <span class="w-fit rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-500">
                    Filter Pendaftaran
                </span>
            </div>
        </div>

        <div class="p-6 sm:p-7">
            <form
                action="{{ route('admin.participants.index') }}"
                method="GET"
                class="grid gap-5 md:grid-cols-2 xl:grid-cols-4"
            >

                {{-- Pencarian --}}
                <div>
                    <label for="search" class="mb-2 block text-sm font-semibold text-slate-700">
                        Cari Peserta
                    </label>

                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8"/>
                                <path d="m21 21-4.35-4.35"/>
                            </svg>
                        </span>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            value="{{ request('search') }}"
                            placeholder="Nama, email, kode..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 py-3 pl-10 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        >
                    </div>
                </div>

                {{-- Kompetisi --}}
                <div>
                    <label for="competition_id" class="mb-2 block text-sm font-semibold text-slate-700">
                        Kompetisi
                    </label>

                    <select
                        name="competition_id"
                        id="competition_id"
                        class="w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-800 outline-none transition hover:border-slate-300 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                    >
                        <option value="">Semua Kompetisi</option>

                        @foreach ($competitions as $competition)
                            <option
                                value="{{ $competition->id }}"
                                @selected(request('competition_id') == $competition->id)
                            >
                                {{ $competition->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status verifikasi --}}
                <div>
                    <label for="verification_status" class="mb-2 block text-sm font-semibold text-slate-700">
                        Status Verifikasi
                    </label>

                    <select
                        name="verification_status"
                        id="verification_status"
                        class="w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-800 outline-none transition hover:border-slate-300 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                    >
                        <option value="">Semua Status</option>

                        <option value="pending" @selected(request('verification_status') === 'pending')>
                            Menunggu
                        </option>

                        <option value="approved" @selected(request('verification_status') === 'approved')>
                            Disetujui
                        </option>

                        <option value="rejected" @selected(request('verification_status') === 'rejected')>
                            Ditolak
                        </option>
                    </select>
                </div>

                {{-- Tombol filter --}}
                <div class="flex items-end gap-2">
                    <button
                        type="submit"
                        class="inline-flex min-h-[46px] flex-1 cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-emerald-600 px-4 py-3 text-sm font-bold text-white shadow-md shadow-emerald-900/10 transition hover:-translate-y-0.5 hover:from-emerald-800 hover:to-emerald-700"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 7h16M7 12h10m-7 5h4"/>
                        </svg>
                        Terapkan
                    </button>

                    <a
                        href="{{ route('admin.participants.index') }}"
                        class="inline-flex min-h-[46px] cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50"
                    >
                        Reset
                    </a>
                </div>
            </form>

            {{-- Export Excel --}}
            <div class="mt-6 flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-800">Export Data Peserta</p>
                    <p class="mt-1 text-xs text-slate-500">
                        Unduh data pendaftaran dalam format Excel sesuai filter aktif.
                    </p>
                </div>

                <a
                    href="{{ route('admin.participants.export', request()->only([
                        'search',
                        'competition_id',
                        'verification_status',
                    ])) }}"
                    class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-bold text-emerald-800 transition hover:-translate-y-0.5 hover:border-emerald-300 hover:bg-emerald-100"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>

                    Export Excel
                </a>
            </div>
        </div>
    </section>

    {{-- Daftar pendaftaran --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">

        <div class="flex flex-col gap-3 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-7">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-100 text-xl">
                    📋
                </div>

                <div>
                    <h2 class="font-bold text-slate-900">Daftar Pendaftaran</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Periksa data dan dokumen peserta melalui halaman detail.
                    </p>
                </div>
            </div>

            <span class="w-fit rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600">
                {{ $registrations->total() }} data
            </span>
        </div>

        @if ($registrations->isEmpty())
            {{-- Empty state --}}
            <div class="px-5 py-16 text-center sm:py-20">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-slate-100 text-4xl">
                    📭
                </div>

                <h3 class="mt-5 text-lg font-bold text-slate-800">
                    Belum Ada Pendaftaran
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                    Tidak ditemukan data pendaftaran yang sesuai dengan filter pencarian.
                    Coba ubah kata kunci atau atur ulang filter.
                </p>

                <a
                    href="{{ route('admin.participants.index') }}"
                    class="mt-5 inline-flex cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                >
                    Reset Pencarian
                </a>
            </div>
        @else

            {{-- Tabel desktop --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px] text-left text-sm">
                    <thead class="bg-slate-50/90 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="whitespace-nowrap px-6 py-4">No.</th>
                            <th class="px-6 py-4">Peserta</th>
                            <th class="px-6 py-4">Kompetisi</th>
                            <th class="px-6 py-4">Tim</th>
                            <th class="whitespace-nowrap px-6 py-4">Tanggal Daftar</th>
                            <th class="whitespace-nowrap px-6 py-4">Verifikasi</th>
                            <th class="whitespace-nowrap px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($registrations as $index => $registration)
                            @php
                                // Konfigurasi warna badge berdasarkan status verifikasi.
                                $verificationClasses = [
                                    'pending' => 'border-amber-200 bg-amber-50 text-amber-700',
                                    'approved' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                    'rejected' => 'border-red-200 bg-red-50 text-red-700',
                                ];

                                // Label status agar lebih mudah dipahami administrator.
                                $verificationLabels = [
                                    'pending' => 'Menunggu',
                                    'approved' => 'Disetujui',
                                    'rejected' => 'Ditolak',
                                ];
                            @endphp

                            <tr class="transition duration-200 hover:bg-emerald-50/30">

                                {{-- Nomor --}}
                                <td class="px-6 py-5 text-xs font-semibold text-slate-400">
                                    {{ $registrations->firstItem() + $index }}
                                </td>

                                {{-- Informasi peserta --}}
                                <td class="px-6 py-5">
                                    <div class="flex items-start gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-100 to-cyan-100 text-sm font-black text-emerald-800">
                                            {{ strtoupper(substr($registration->user->name, 0, 1)) }}
                                        </div>

                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-800">
                                                {{ $registration->user->name }}
                                            </p>

                                            <p class="mt-1 break-all text-xs text-slate-500">
                                                {{ $registration->user->email }}
                                            </p>

                                            <p class="mt-1.5 inline-flex rounded-md bg-emerald-50 px-2 py-1 text-[11px] font-bold text-emerald-700">
                                                {{ $registration->registration_code }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Kompetisi --}}
                                <td class="px-6 py-5">
                                    <p class="max-w-[210px] font-semibold leading-6 text-slate-700">
                                        {{ $registration->competition->name }}
                                    </p>
                                </td>

                                {{-- Tim --}}
                                <td class="px-6 py-5">
                                    @if ($registration->team_name)
                                        <p class="font-semibold text-slate-700">
                                            {{ $registration->team_name }}
                                        </p>

                                        <p class="mt-1 inline-flex items-center gap-1 text-xs text-slate-500">
                                            <span>👥</span>
                                            {{ $registration->members->count() + 1 }} anggota
                                        </p>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                                            Individu
                                        </span>
                                    @endif
                                </td>

                                {{-- Tanggal --}}
                                <td class="whitespace-nowrap px-6 py-5 text-xs font-medium text-slate-600">
                                    {{ $registration->registered_at?->format('d M Y H:i') ?? '-' }}
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-5">
                                    <span class="inline-flex items-center gap-2 whitespace-nowrap rounded-full border px-3 py-1.5 text-xs font-bold {{ $verificationClasses[$registration->verification_status] ?? 'border-slate-200 bg-slate-100 text-slate-600' }}">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                        {{ $verificationLabels[$registration->verification_status] ?? ucfirst($registration->verification_status) }}
                                    </span>
                                </td>

                                {{-- Aksi --}}
                                <td class="px-6 py-5 text-right">
                                    <a
                                        href="{{ route('admin.participants.show', $registration) }}"
                                        class="inline-flex cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-emerald-700 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-emerald-800 hover:shadow-md"
                                    >
                                        Periksa Detail
                                        <span>→</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="border-t border-slate-100 bg-white px-5 py-4 sm:px-7">
                {{ $registrations->links() }}
            </div>
        @endif
    </section>

</main>
@endsection
