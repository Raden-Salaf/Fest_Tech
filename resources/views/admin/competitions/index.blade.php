@extends('layouts.admin')

@section('title', 'Manajemen Kompetisi - Festival Teknologi')

@section('content')

<div class="min-h-full bg-slate-100 px-4 py-6 sm:px-6 md:px-8 md:py-8">
    <div class="mx-auto max-w-7xl">

        {{-- Header halaman --}}
        <section class="relative mb-8 overflow-hidden rounded-2xl bg-gradient-to-br from-[#06251D] via-[#0A382B] to-[#10513C] p-6 text-white shadow-xl shadow-emerald-950/10 md:p-8">

            <div class="pointer-events-none absolute -right-12 -top-20 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 right-1/3 h-52 w-52 rounded-full bg-cyan-400/10 blur-3xl"></div>

            <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
                <div>
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-white/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-emerald-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        Administrator Panel
                    </div>

                    <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl md:text-4xl">
                        Manajemen Kompetisi
                    </h1>

                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-emerald-100/75">
                        Kelola informasi, jadwal, kuota, dan status seluruh kompetisi Festival Teknologi UNUSIA.
                    </p>
                </div>

                <a
                    href="{{ route('admin.competitions.create') }}"
                    class="inline-flex min-h-12 shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-400 px-5 py-3 text-sm font-bold text-[#06251D] shadow-lg shadow-emerald-950/20 transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-300"
                >
                    <span class="text-xl leading-none">+</span>
                    Tambah Kompetisi
                </a>
            </div>
        </section>

        {{-- Ringkasan kompetisi --}}
        <section class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-emerald-100/70 blur-2xl transition group-hover:bg-emerald-200"></div>

                <div class="relative flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Kompetisi</p>
                        <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 tabular-nums">
                            {{ $competitions->total() }}
                        </p>
                        <p class="mt-2 text-xs text-slate-400">Seluruh data database</p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-xl text-emerald-700">
                        🏆
                    </div>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-blue-100/70 blur-2xl transition group-hover:bg-blue-200"></div>

                <div class="relative flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Sedang Ditampilkan</p>
                        <p class="mt-3 text-3xl font-extrabold tracking-tight text-blue-600 tabular-nums">
                            {{ $competitions->count() }}
                        </p>
                        <p class="mt-2 text-xs text-slate-400">Data pada halaman ini</p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-xl text-blue-700">
                        📋
                    </div>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-teal-100/70 blur-2xl transition group-hover:bg-teal-200"></div>

                <div class="relative flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Kompetisi Aktif</p>
                        <p class="mt-3 text-3xl font-extrabold tracking-tight text-emerald-600 tabular-nums">
                            {{ $competitions->getCollection()->where('is_active', true)->count() }}
                        </p>
                        <p class="mt-2 text-xs text-slate-400">Pada halaman ini</p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-100 text-xl text-teal-700">
                        ✓
                    </div>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-rose-100/70 blur-2xl transition group-hover:bg-rose-200"></div>

                <div class="relative flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Kompetisi Nonaktif</p>
                        <p class="mt-3 text-3xl font-extrabold tracking-tight text-rose-600 tabular-nums">
                            {{ $competitions->getCollection()->where('is_active', false)->count() }}
                        </p>
                        <p class="mt-2 text-xs text-slate-400">Pada halaman ini</p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-100 text-xl text-rose-700">
                        ⏸
                    </div>
                </div>
            </div>

        </section>

        {{-- Pencarian dan filter --}}
        <section class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-5 py-4 md:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m20 20-4-4" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-slate-900">Pencarian & Filter</h2>
                        <p class="mt-0.5 text-xs text-slate-500">
                            Temukan kompetisi berdasarkan informasi dan statusnya.
                        </p>
                    </div>
                </div>
            </div>

            <form
                action="{{ route('admin.competitions.index') }}"
                method="GET"
                class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2 xl:grid-cols-4 md:p-6"
            >

                <div class="sm:col-span-2 xl:col-span-4">
                    <label for="search" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-600">
                        Cari Kompetisi
                    </label>

                    <div class="relative">
                        <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m20 20-4-4" />
                        </svg>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            value="{{ request('search') }}"
                            placeholder="Masukkan nama atau slug kompetisi..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-12 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        >
                    </div>
                </div>

                <div>
                    <label for="status" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-600">
                        Status Kompetisi
                    </label>

                    <select name="status" id="status"
                        class="w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10">
                        <option value="">Semua Status</option>
                        <option value="upcoming" @selected(request('status') === 'upcoming')>Akan Datang</option>
                        <option value="open" @selected(request('status') === 'open')>Dibuka</option>
                        <option value="ongoing" @selected(request('status') === 'ongoing')>Berlangsung</option>
                        <option value="finished" @selected(request('status') === 'finished')>Selesai</option>
                    </select>
                </div>

                <div>
                    <label for="type" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-600">
                        Jenis Kompetisi
                    </label>

                    <select name="type" id="type"
                        class="w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10">
                        <option value="">Semua Jenis</option>
                        <option value="individual" @selected(request('type') === 'individual')>Individu</option>
                        <option value="team" @selected(request('type') === 'team')>Tim</option>
                    </select>
                </div>

                <div>
                    <label for="active" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-600">
                        Status Aktivasi
                    </label>

                    <select name="active" id="active"
                        class="w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10">
                        <option value="">Semua Aktivasi</option>
                        <option value="1" @selected(request('active') === '1')>Aktif</option>
                        <option value="0" @selected(request('active') === '0')>Nonaktif</option>
                    </select>
                </div>

                <div class="flex flex-col justify-end gap-2 sm:flex-row">
                    <button type="submit"
                        class="inline-flex min-h-[46px] cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-800">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m20 20-4-4" />
                        </svg>
                        Terapkan
                    </button>

                    <a href="{{ route('admin.competitions.index') }}"
                        class="inline-flex min-h-[46px] cursor-pointer items-center justify-center rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Reset
                    </a>
                </div>

            </form>
        </section>

        {{-- Daftar kompetisi --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center md:px-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Daftar Kompetisi</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Informasi kompetisi yang dikelola oleh administrator.
                    </p>
                </div>

                <div class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    {{ $competitions->total() }} Data
                </div>
            </div>

            @if ($competitions->isEmpty())

                <div class="px-5 py-16 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-3xl">
                        🏆
                    </div>

                    <h3 class="mt-5 font-bold text-slate-800">
                        Kompetisi Tidak Ditemukan
                    </h3>

                    <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-slate-500">
                        Belum ada kompetisi yang sesuai dengan pencarian atau filter yang kamu gunakan.
                    </p>

                    <a href="{{ route('admin.competitions.index') }}"
                        class="mt-5 inline-flex cursor-pointer items-center justify-center rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800">
                        Tampilkan Semua Kompetisi
                    </a>
                </div>

            @else

                {{-- Tampilan desktop --}}
                <div class="hidden overflow-x-auto lg:block">
                    <table class="w-full text-left text-sm">

                        <thead class="bg-slate-50 text-[10px] uppercase tracking-[0.12em] text-slate-500">
                            <tr>
                                <th class="whitespace-nowrap px-6 py-4 font-bold">No.</th>
                                <th class="px-6 py-4 font-bold">Kompetisi</th>
                                <th class="whitespace-nowrap px-5 py-4 font-bold">Jenis</th>
                                <th class="whitespace-nowrap px-5 py-4 font-bold">Status</th>
                                <th class="whitespace-nowrap px-5 py-4 font-bold">Aktivasi</th>
                                <th class="whitespace-nowrap px-5 py-4 font-bold">Pendaftar</th>
                                <th class="whitespace-nowrap px-6 py-4 text-right font-bold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach ($competitions as $index => $competition)

                                @php
                                    // Label dan warna status kompetisi.
                                    $statusLabels = [
                                        'upcoming' => ['Akan Datang', 'bg-amber-50 text-amber-700 ring-amber-600/10'],
                                        'open' => ['Dibuka', 'bg-emerald-50 text-emerald-700 ring-emerald-600/10'],
                                        'ongoing' => ['Berlangsung', 'bg-blue-50 text-blue-700 ring-blue-600/10'],
                                        'finished' => ['Selesai', 'bg-slate-100 text-slate-600 ring-slate-500/10'],
                                    ];

                                    $status = $statusLabels[$competition->status] ?? [
                                        ucfirst($competition->status),
                                        'bg-slate-100 text-slate-600 ring-slate-500/10'
                                    ];
                                @endphp

                                <tr class="transition duration-150 hover:bg-emerald-50/30">

                                    <td class="px-6 py-5 text-xs font-semibold text-slate-400">
                                        {{ $competitions->firstItem() + $index }}
                                    </td>

                                    <td class="max-w-[280px] px-6 py-5">
                                        <p class="truncate font-bold text-slate-800">{{ $competition->name }}</p>
                                        <p class="mt-1 truncate text-xs text-slate-400">{{ $competition->slug }}</p>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-5">
                                        @if ($competition->type === 'team')
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                                <span>👥</span> Tim
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-violet-50 px-3 py-1.5 text-xs font-semibold text-violet-700">
                                                <span>👤</span> Individu
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-5">
                                        <span class="inline-flex rounded-full px-3 py-1.5 text-[11px] font-bold ring-1 ring-inset {{ $status[1] }}">
                                            {{ $status[0] }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-5">
                                        @if ($competition->is_active)
                                            <span class="inline-flex items-center gap-2 text-xs font-semibold text-emerald-700">
                                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 text-xs font-semibold text-rose-600">
                                                <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-5">
                                        <span class="font-bold text-slate-800">{{ $competition->registrations_count }}</span>
                                        <span class="text-xs text-slate-400"> pendaftar</span>
                                    </td>

                                    <td class="px-6 py-5">
                                        <div class="flex items-center justify-end gap-2">

                                            <a href="{{ route('admin.competitions.show', $competition) }}"
                                                title="Lihat detail"
                                                class="inline-flex h-9 cursor-pointer items-center justify-center rounded-lg border border-blue-200 px-3 text-xs font-bold text-blue-700 transition hover:bg-blue-50">
                                                Detail
                                            </a>

                                            <a href="{{ route('admin.competitions.edit', $competition) }}"
                                                title="Edit kompetisi"
                                                class="inline-flex h-9 cursor-pointer items-center justify-center rounded-lg border border-emerald-200 px-3 text-xs font-bold text-emerald-700 transition hover:bg-emerald-50">
                                                Edit
                                            </a>

                                            {{-- Akses pengaturan pengumpulan karya --}}
                                            <a href="{{ route('admin.competitions.submission.edit', $competition) }}"
                                                title="Atur pengumpulan karya"
                                                class="inline-flex h-9 cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-violet-200 bg-violet-50 px-3 text-xs font-bold text-violet-700 transition hover:border-violet-300 hover:bg-violet-100">
                                                <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" />
                                                </svg>
                                                Pengumpulan
                                            </a>

                                            <form
                                                action="{{ route('admin.competitions.destroy', $competition) }}"
                                                method="POST"
                                                data-confirm-delete
                                                data-confirm-title="Hapus kompetisi {{ $competition->name }}?"
                                                data-confirm-text="Kompetisi ini hanya dapat dihapus jika belum memiliki riwayat pendaftaran."
                                                data-confirm-button="Ya, hapus"
                                                data-confirm-cancel="Batal"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    title="Hapus kompetisi"
                                                    class="inline-flex h-9 cursor-pointer items-center justify-center rounded-lg border border-rose-200 px-3 text-xs font-bold text-rose-600 transition hover:bg-rose-50">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Tampilan mobile dan tablet --}}
                <div class="grid grid-cols-1 gap-3 p-4 lg:hidden">
                    @foreach ($competitions as $index => $competition)

                        @php
                            // Status untuk kartu mobile.
                            $statusLabels = [
                                'upcoming' => ['Akan Datang', 'bg-amber-50 text-amber-700'],
                                'open' => ['Dibuka', 'bg-emerald-50 text-emerald-700'],
                                'ongoing' => ['Berlangsung', 'bg-blue-50 text-blue-700'],
                                'finished' => ['Selesai', 'bg-slate-100 text-slate-600'],
                            ];

                            $status = $statusLabels[$competition->status] ?? [
                                ucfirst($competition->status),
                                'bg-slate-100 text-slate-600'
                            ];
                        @endphp

                        <article class="rounded-xl border border-slate-200 bg-white p-4 transition hover:border-emerald-200 hover:shadow-sm">

                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                        Kompetisi #{{ $competitions->firstItem() + $index }}
                                    </p>

                                    <h3 class="mt-1 break-words text-sm font-bold leading-relaxed text-slate-900">
                                        {{ $competition->name }}
                                    </h3>

                                    <p class="mt-1 break-all text-[11px] text-slate-400">
                                        {{ $competition->slug }}
                                    </p>
                                </div>

                                <span class="shrink-0 rounded-lg px-2.5 py-1.5 text-[10px] font-bold {{ $status[1] }}">
                                    {{ $status[0] }}
                                </span>
                            </div>

                            <div class="my-4 grid grid-cols-2 gap-3 border-y border-slate-100 py-3">

                                <div>
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Jenis</p>
                                    <p class="mt-1 text-xs font-bold text-slate-700">
                                        {{ $competition->type === 'team' ? '👥 Tim' : '👤 Individu' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Aktivasi</p>

                                    @if ($competition->is_active)
                                        <p class="mt-1 text-xs font-bold text-emerald-700">● Aktif</p>
                                    @else
                                        <p class="mt-1 text-xs font-bold text-rose-600">● Nonaktif</p>
                                    @endif
                                </div>

                                <div class="col-span-2">
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Jumlah Pendaftar</p>
                                    <p class="mt-1 text-sm font-extrabold text-slate-800">
                                        {{ $competition->registrations_count }}
                                        <span class="text-xs font-normal text-slate-400">orang/tim terdaftar</span>
                                    </p>
                                </div>
                            </div>

                            {{-- Aksi kartu --}}
                            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                                <a href="{{ route('admin.competitions.show', $competition) }}"
                                    class="inline-flex min-h-10 cursor-pointer items-center justify-center rounded-lg border border-blue-200 px-2 text-xs font-bold text-blue-700 transition hover:bg-blue-50">
                                    Detail
                                </a>

                                <a href="{{ route('admin.competitions.edit', $competition) }}"
                                    class="inline-flex min-h-10 cursor-pointer items-center justify-center rounded-lg border border-emerald-200 px-2 text-xs font-bold text-emerald-700 transition hover:bg-emerald-50">
                                    Edit
                                </a>

                                {{-- Akses pengaturan pengumpulan karya --}}
                                <a href="{{ route('admin.competitions.submission.edit', $competition) }}"
                                    class="inline-flex min-h-10 cursor-pointer items-center justify-center rounded-lg border border-violet-200 bg-violet-50 px-2 text-xs font-bold text-violet-700 transition hover:bg-violet-100">
                                    Pengumpulan
                                </a>

                                <form
                                    action="{{ route('admin.competitions.destroy', $competition) }}"
                                    method="POST"
                                    data-confirm-delete
                                    data-confirm-title="Hapus kompetisi {{ $competition->name }}?"
                                    data-confirm-text="Kompetisi ini hanya dapat dihapus jika belum memiliki riwayat pendaftaran."
                                    data-confirm-button="Ya, hapus"
                                    data-confirm-cancel="Batal"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="inline-flex min-h-10 w-full cursor-pointer items-center justify-center rounded-lg border border-rose-200 px-2 text-xs font-bold text-rose-600 transition hover:bg-rose-50">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </article>

                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="flex flex-col gap-3 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between md:px-6">
                    <p class="text-xs text-slate-500">
                        Menampilkan
                        <span class="font-bold text-slate-700">{{ $competitions->firstItem() ?? 0 }}</span>
                        sampai
                        <span class="font-bold text-slate-700">{{ $competitions->lastItem() ?? 0 }}</span>
                        dari
                        <span class="font-bold text-slate-700">{{ $competitions->total() }}</span>
                        kompetisi
                    </p>

                    <div class="overflow-x-auto">
                        {{ $competitions->links() }}
                    </div>
                </div>

            @endif

        </section>

    </div>
</div>

@endsection
