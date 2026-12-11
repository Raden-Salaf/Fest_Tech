@extends('layouts.admin')

@section('title', 'Manajemen PJ Kompetisi')

@section('content')
<div class="mx-auto w-full max-w-7xl space-y-7 px-5 py-6 sm:px-7 sm:py-8 lg:px-9 xl:px-10">

    {{-- Header halaman --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#06251D] via-[#0B3D30] to-[#08745A] p-6 text-white shadow-xl shadow-emerald-950/10 sm:p-8">
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 right-1/4 h-52 w-52 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="relative z-10">
            <div class="inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-white/10 px-3 py-1.5 text-xs font-semibold tracking-wide text-emerald-100">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                ADMINISTRATOR PANEL
            </div>

            <div class="mt-5 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl lg:text-4xl">
                        Manajemen PJ Kompetisi
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-emerald-100/80 sm:text-base">
                        Kelola penanggung jawab setiap kompetisi, tentukan PJ baru, dan pantau status penugasan dalam satu tempat.
                    </p>
                </div>

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white/15 bg-white/10 text-2xl shadow-inner backdrop-blur-sm">
                    🎯
                </div>
            </div>
        </div>
    </div>

    {{-- Notifikasi sukses --}}
    @if (session('success'))
        <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800 shadow-sm">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-100 font-bold">✓</span>
            <div class="pt-1 font-medium">{{ session('success') }}</div>
        </div>
    @endif

    {{-- Notifikasi error --}}
    @if (session('error'))
        <div class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800 shadow-sm">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-red-100 font-bold">!</span>
            <div class="pt-1 font-medium">{{ session('error') }}</div>
        </div>
    @endif

    {{-- Statistik PJ --}}
    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">

        {{-- Total kompetisi --}}
        <div class="pj-stat-card group relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 p-6 text-white shadow-lg shadow-blue-900/15 transition duration-300 hover:-translate-y-1 hover:shadow-xl">
            <div class="pointer-events-none absolute -right-8 -top-10 h-36 w-36 rounded-full bg-white/10 blur-2xl transition duration-500 group-hover:scale-125"></div>

            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-blue-100">Total Kompetisi Aktif</p>
                    <p class="mt-4 text-4xl font-extrabold tracking-tight tabular-nums">
                        {{ $statistics['total_competitions'] }}
                    </p>
                    <p class="mt-2 text-xs text-blue-100/80">
                        Kompetisi yang dikelola
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-white/15 bg-white/15 text-2xl backdrop-blur-sm">
                    🏆
                </div>
            </div>

            <div class="relative mt-6 h-1.5 overflow-hidden rounded-full bg-white/15">
                <div class="h-full w-full rounded-full bg-white/70"></div>
            </div>
        </div>

        {{-- Sudah memiliki PJ --}}
        <div class="pj-stat-card group relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-500 via-emerald-600 to-teal-800 p-6 text-white shadow-lg shadow-emerald-900/15 transition duration-300 hover:-translate-y-1 hover:shadow-xl">
            <div class="pointer-events-none absolute -right-8 -top-10 h-36 w-36 rounded-full bg-white/10 blur-2xl transition duration-500 group-hover:scale-125"></div>

            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-emerald-100">Sudah Memiliki PJ</p>
                    <p class="mt-4 text-4xl font-extrabold tracking-tight tabular-nums">
                        {{ $statistics['assigned'] }}
                    </p>
                    <p class="mt-2 text-xs text-emerald-100/80">
                        Penugasan telah ditetapkan
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-white/15 bg-white/15 text-2xl backdrop-blur-sm">
                    ✓
                </div>
            </div>

            <div class="relative mt-6 h-1.5 overflow-hidden rounded-full bg-white/15">
                <div
                    class="h-full rounded-full bg-white/80"
                    style="width: {{ $statistics['total_competitions'] > 0 ? min(100, ($statistics['assigned'] / $statistics['total_competitions']) * 100) : 0 }}%"
                ></div>
            </div>
        </div>

        {{-- Belum memiliki PJ --}}
        <div class="pj-stat-card group relative overflow-hidden rounded-3xl bg-gradient-to-br from-amber-500 via-orange-600 to-rose-700 p-6 text-white shadow-lg shadow-orange-900/15 transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:col-span-2 xl:col-span-1">
            <div class="pointer-events-none absolute -right-8 -top-10 h-36 w-36 rounded-full bg-white/10 blur-2xl transition duration-500 group-hover:scale-125"></div>

            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-orange-100">Belum Memiliki PJ</p>
                    <p class="mt-4 text-4xl font-extrabold tracking-tight tabular-nums">
                        {{ $statistics['unassigned'] }}
                    </p>
                    <p class="mt-2 text-xs text-orange-100/80">
                        Membutuhkan penanggung jawab
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-white/15 bg-white/15 text-2xl backdrop-blur-sm">
                    !
                </div>
            </div>

            <div class="relative mt-6 h-1.5 overflow-hidden rounded-full bg-white/15">
                <div
                    class="h-full rounded-full bg-white/80"
                    style="width: {{ $statistics['total_competitions'] > 0 ? min(100, ($statistics['unassigned'] / $statistics['total_competitions']) * 100) : 0 }}%"
                ></div>
            </div>
        </div>
    </div>

    {{-- Informasi alur penugasan --}}
    <div class="flex flex-col gap-3 rounded-2xl border border-cyan-100 bg-gradient-to-r from-cyan-50 to-blue-50 p-5 sm:flex-row sm:items-center">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-cyan-100 text-xl text-cyan-700">
            💡
        </div>

        <div>
            <h3 class="text-sm font-bold text-slate-800">Bagaimana cara menetapkan PJ?</h3>
            <p class="mt-1 text-sm leading-relaxed text-slate-600">
                Pilih kompetisi melalui tombol Tetapkan PJ. Kamu dapat memilih anggota dari Manajemen Panitia atau memasukkan data PJ eksternal. Setiap perubahan penanggung jawab akan tercatat dalam riwayat.
            </p>
        </div>
    </div>

    {{-- Daftar kompetisi --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">

        <div class="flex flex-col gap-3 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <div>
                <div class="flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    <h2 class="text-base font-extrabold text-slate-900 sm:text-lg">
                        Daftar Penanggung Jawab
                    </h2>
                </div>

                <p class="mt-1 text-sm text-slate-500">
                    Setiap kompetisi hanya dapat memiliki satu PJ aktif.
                </p>
            </div>

            <div class="inline-flex w-fit items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600">
                <span class="text-emerald-600">●</span>
                {{ $competitions->total() }} Kompetisi
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="whitespace-nowrap px-6 py-4 text-left text-[11px] font-extrabold uppercase tracking-wider text-slate-500 sm:px-8">
                            Kompetisi
                        </th>

                        <th class="whitespace-nowrap px-6 py-4 text-left text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                            Status Kompetisi
                        </th>

                        <th class="whitespace-nowrap px-6 py-4 text-left text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                            Penanggung Jawab
                        </th>

                        <th class="whitespace-nowrap px-6 py-4 text-left text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                            Status Penugasan
                        </th>

                        <th class="whitespace-nowrap px-6 py-4 text-right text-[11px] font-extrabold uppercase tracking-wider text-slate-500 sm:px-8">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($competitions as $competition)
                        <tr class="transition duration-200 hover:bg-emerald-50/40">

                            {{-- Nama kompetisi --}}
                            <td class="px-6 py-5 sm:px-8">
                                <div class="min-w-48">
                                    <p class="font-bold text-slate-800">
                                        {{ $competition->name }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $competition->slug }}
                                    </p>
                                </div>
                            </td>

                            {{-- Status kompetisi --}}
                            <td class="whitespace-nowrap px-6 py-5">
                                @php
                                    $statusClasses = [
                                        'upcoming' => 'border-blue-200 bg-blue-50 text-blue-700',
                                        'open' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                        'ongoing' => 'border-amber-200 bg-amber-50 text-amber-700',
                                        'finished' => 'border-slate-200 bg-slate-100 text-slate-600',
                                    ];
                                @endphp

                                <span class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-bold {{ $statusClasses[$competition->status] ?? 'border-slate-200 bg-slate-100 text-slate-600' }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                    {{ ucfirst($competition->status) }}
                                </span>
                            </td>

                            {{-- Informasi PJ --}}
                            <td class="px-6 py-5">
                                @if ($competition->personInCharge)
                                    <div class="min-w-44">
                                        <p class="font-bold text-slate-800">
                                            {{ $competition->personInCharge->name }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $competition->personInCharge->position ?: 'Posisi belum diisi' }}
                                        </p>

                                        @if ($competition->personInCharge->committee_member_id)
                                            <span class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-2.5 py-1 text-[10px] font-bold text-indigo-700">
                                                <span>●</span>
                                                Anggota Panitia
                                            </span>
                                        @else
                                            <span class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-purple-50 px-2.5 py-1 text-[10px] font-bold text-purple-700">
                                                <span>●</span>
                                                PJ Eksternal
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-sm font-medium text-slate-400">
                                        Belum ditugaskan
                                    </span>
                                @endif
                            </td>

                            {{-- Status penugasan --}}
                            <td class="whitespace-nowrap px-6 py-5">
                                @if ($competition->personInCharge)
                                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                        Sudah Ada PJ
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700">
                                        <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                        Belum Ada PJ
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="whitespace-nowrap px-6 py-5 text-right sm:px-8">
                                <a
                                    href="{{ route('admin.person-in-charges.edit', $competition) }}"
                                    class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-emerald-600 px-4 py-2.5 text-xs font-bold text-white shadow-md shadow-emerald-900/10 transition duration-200 hover:-translate-y-0.5 hover:from-emerald-800 hover:to-emerald-700 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-emerald-500/20"
                                >
                                    {{ $competition->personInCharge ? 'Ubah PJ' : 'Tetapkan PJ' }}
                                    <span aria-hidden="true">→</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-3xl">
                                    🏆
                                </div>

                                <p class="mt-4 font-bold text-slate-700">
                                    Belum ada kompetisi aktif
                                </p>

                                <p class="mx-auto mt-1 max-w-md text-sm leading-relaxed text-slate-400">
                                    Aktifkan kompetisi terlebih dahulu agar dapat menetapkan penanggung jawab.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($competitions->hasPages())
            <div class="border-t border-slate-100 bg-slate-50/50 px-6 py-4 sm:px-8">
                {{ $competitions->links() }}
            </div>
        @endif
    </section>
</div>

{{-- Animasi kartu statistik --}}
<style>
    @keyframes pj-card-enter {
        from {
            opacity: 0;
            transform: translateY(14px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .pj-stat-card {
        animation: pj-card-enter 0.55s ease-out both;
    }

    .pj-stat-card:nth-child(2) {
        animation-delay: 100ms;
    }

    .pj-stat-card:nth-child(3) {
        animation-delay: 200ms;
    }

    @media (prefers-reduced-motion: reduce) {
        .pj-stat-card {
            animation: none;
            transition: none;
        }
    }
</style>
@endsection
