@extends('layouts.admin')

@section('title', 'Manajemen Sponsor')

@section('content')
    <main class="mx-auto w-full max-w-7xl space-y-7 px-5 py-6 sm:px-7 sm:py-8 lg:px-9 xl:px-10">

        {{-- Header halaman --}}
        <section class="relative isolate overflow-hidden rounded-3xl bg-[#06251D] p-6 shadow-xl shadow-emerald-950/15 sm:p-8">
            <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-emerald-400/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-cyan-400/10 blur-3xl"></div>

            <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                <div class="max-w-2xl">
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-400/10 px-3 py-1.5 text-xs font-bold tracking-wide text-emerald-200">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
                        ADMINISTRATOR / SPONSOR
                    </div>

                    <h1 class="text-2xl font-black tracking-tight text-white sm:text-3xl lg:text-4xl">
                        Manajemen Sponsor
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-6 text-emerald-100/70 sm:text-base">
                        Kelola mitra dan sponsor yang mendukung penyelenggaraan Festival Teknologi UNUSIA.
                    </p>
                </div>

                <a
                    href="{{ route('admin.sponsors.create') }}"
                    class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-500/20 transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-400 hover:shadow-xl hover:shadow-emerald-500/25 focus:outline-none focus:ring-4 focus:ring-emerald-300/30"
                >
                    <span class="text-lg">+</span>
                    Tambah Sponsor
                </a>
            </div>
        </section>

        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div class="relative overflow-hidden rounded-2xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm shadow-emerald-500/5">
                <div class="absolute inset-y-0 left-0 w-1 bg-emerald-500"></div>

                <div class="flex items-start gap-3 pl-2">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-500 text-xl text-white shadow-lg shadow-emerald-500/20">
                        ✓
                    </div>

                    <div>
                        <p class="font-bold text-emerald-900">Berhasil!</p>
                        <p class="mt-1 text-sm text-emerald-700">
                            {{ session('success') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Notifikasi error validasi --}}
        @if ($errors->any())
            <div class="relative overflow-hidden rounded-2xl border border-rose-200 bg-rose-50 p-5 shadow-sm shadow-rose-500/5">
                <div class="absolute inset-y-0 left-0 w-1 bg-rose-500"></div>

                <div class="flex items-start gap-3 pl-2">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-500 text-xl text-white shadow-lg shadow-rose-500/20">
                        !
                    </div>

                    <div>
                        <p class="font-bold text-rose-900">Terjadi kesalahan</p>

                        <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-rose-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- Ringkasan jumlah sponsor --}}
        <section class="grid gap-4 sm:grid-cols-2">

            {{-- Total sponsor --}}
            <article class="group relative isolate overflow-hidden rounded-2xl border border-blue-200/70 bg-gradient-to-br from-blue-50 via-white to-indigo-50 p-5 shadow-sm shadow-blue-500/5 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-blue-500/10">
                <div class="pointer-events-none absolute -right-8 -top-10 h-32 w-32 rounded-full bg-blue-400/15 blur-2xl transition duration-300 group-hover:bg-blue-400/25"></div>

                <div class="relative flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-blue-700">
                            Total Sponsor
                        </p>

                        <p class="mt-3 text-3xl font-black tracking-tight text-slate-900 tabular-nums">
                            {{ $sponsors->total() }}
                        </p>

                        <p class="mt-1 text-xs text-slate-500">
                            Seluruh sponsor terdaftar
                        </p>
                    </div>

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-500 text-2xl text-white shadow-lg shadow-blue-500/25 transition duration-300 group-hover:scale-110 group-hover:rotate-3">
                        🤝
                    </div>
                </div>

                <div class="relative mt-5 h-1.5 overflow-hidden rounded-full bg-blue-100">
                    <div class="h-full w-full rounded-full bg-blue-500"></div>
                </div>
            </article>

            {{-- Sponsor aktif --}}
            <article class="group relative isolate overflow-hidden rounded-2xl border border-emerald-200/70 bg-gradient-to-br from-emerald-50 via-white to-teal-50 p-5 shadow-sm shadow-emerald-500/5 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-emerald-500/10">
                <div class="pointer-events-none absolute -right-8 -top-10 h-32 w-32 rounded-full bg-emerald-400/15 blur-2xl transition duration-300 group-hover:bg-emerald-400/25"></div>

                <div class="relative flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-emerald-700">
                            Sponsor Aktif di Halaman Ini
                        </p>

                        <p class="mt-3 text-3xl font-black tracking-tight text-slate-900 tabular-nums">
                            {{ $sponsors->where('is_active', true)->count() }}
                        </p>

                        <p class="mt-1 text-xs text-slate-500">
                            Sponsor aktif pada halaman sekarang
                        </p>
                    </div>

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-500 text-2xl text-white shadow-lg shadow-emerald-500/25 transition duration-300 group-hover:scale-110 group-hover:-rotate-3">
                        ✨
                    </div>
                </div>

                <div class="relative mt-5 h-1.5 overflow-hidden rounded-full bg-emerald-100">
                    <div class="h-full w-full rounded-full bg-emerald-500"></div>
                </div>
            </article>

        </section>

        {{-- Daftar sponsor --}}
        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm shadow-slate-900/5">

            {{-- Header daftar --}}
            <div class="flex flex-col justify-between gap-3 border-b border-slate-100 bg-slate-50/80 px-5 py-5 sm:flex-row sm:items-center sm:px-7">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-violet-100 text-lg text-violet-700">
                            📋
                        </span>

                        <h2 class="font-extrabold text-slate-800">
                            Daftar Sponsor
                        </h2>
                    </div>

                    <p class="mt-2 text-sm text-slate-500">
                        Semua sponsor yang telah terdaftar di sistem.
                    </p>
                </div>

                <div class="inline-flex w-fit items-center gap-2 rounded-xl border border-violet-200 bg-violet-50 px-3 py-2 text-xs font-bold text-violet-700">
                    <span class="h-2 w-2 rounded-full bg-violet-500"></span>
                    {{ $sponsors->count() }} data pada halaman ini
                </div>
            </div>

            @if ($sponsors->isNotEmpty())

                {{-- Tabel desktop --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-bold">Sponsor</th>
                                <th class="px-6 py-4 font-bold">Kategori</th>
                                <th class="px-6 py-4 font-bold">Urutan</th>
                                <th class="px-6 py-4 font-bold">Status</th>
                                <th class="px-6 py-4 text-right font-bold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach ($sponsors as $sponsor)
                                <tr class="transition duration-200 hover:bg-emerald-50/40">

                                    {{-- Logo dan nama sponsor --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            @if ($sponsor->logo)
                                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-blue-100 bg-blue-50 p-1">
                                                    <img
                                                        src="{{ asset('storage/' . $sponsor->logo) }}"
                                                        alt="Logo {{ $sponsor->name }}"
                                                        class="h-full w-full rounded-lg object-contain"
                                                    >
                                                </div>
                                            @else
                                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-lg font-black text-emerald-700">
                                                    {{ strtoupper(substr($sponsor->name, 0, 1)) }}
                                                </div>
                                            @endif

                                            <div>
                                                <p class="font-bold text-slate-800">
                                                    {{ $sponsor->name }}
                                                </p>

                                                @if ($sponsor->website_url)
                                                    <a
                                                        href="{{ $sponsor->website_url }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="mt-1 inline-flex cursor-pointer items-center gap-1 text-xs font-semibold text-blue-600 transition hover:text-blue-800 hover:underline"
                                                    >
                                                        Kunjungi website
                                                        <span aria-hidden="true">↗</span>
                                                    </a>
                                                @else
                                                    <p class="mt-1 text-xs text-slate-400">
                                                        Tidak ada website
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kategori sponsor --}}
                                    <td class="px-6 py-4">
                                        @php
                                            // Tentukan warna kategori sponsor.
                                            $tierClass = match (strtolower($sponsor->tier)) {
                                                'platinum' => 'border-slate-300 bg-slate-100 text-slate-700',
                                                'gold' => 'border-amber-200 bg-amber-100 text-amber-700',
                                                'silver' => 'border-gray-200 bg-gray-100 text-gray-700',
                                                default => 'border-blue-200 bg-blue-100 text-blue-700',
                                            };
                                        @endphp

                                        <span class="inline-flex rounded-full border px-3 py-1 text-xs font-bold capitalize {{ $tierClass }}">
                                            {{ $sponsor->tier }}
                                        </span>
                                    </td>

                                    {{-- Urutan tampilan --}}
                                    <td class="px-6 py-4">
                                        <span class="inline-flex min-w-9 items-center justify-center rounded-lg bg-violet-50 px-3 py-2 text-xs font-bold text-violet-700">
                                            {{ $sponsor->sort_order }}
                                        </span>
                                    </td>

                                    {{-- Status aktif atau nonaktif --}}
                                    <td class="px-6 py-4">
                                        @if ($sponsor->is_active)
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-100 px-3 py-1.5 text-xs font-bold text-rose-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Tombol aksi --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('admin.sponsors.edit', $sponsor) }}"
                                                class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:border-blue-300 hover:bg-blue-100"
                                            >
                                                ✎ Edit
                                            </a>

                                            <form
                                                action="{{ route('admin.sponsors.destroy', $sponsor) }}"
                                                method="POST"
                                                class="delete-sponsor-form"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-bold text-rose-700 transition hover:border-rose-300 hover:bg-rose-100"
                                                >
                                                    ✕ Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Kartu sponsor mobile --}}
                <div class="space-y-3 p-4 md:hidden">
                    @foreach ($sponsors as $sponsor)
                        <article class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-slate-50 p-4 shadow-sm transition duration-200 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-500/5">
                            <div class="absolute inset-y-0 left-0 w-1 bg-emerald-500"></div>

                            <div class="pl-2">
                                <div class="flex items-start gap-3">
                                    @if ($sponsor->logo)
                                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-blue-100 bg-blue-50 p-1">
                                            <img
                                                src="{{ asset('storage/' . $sponsor->logo) }}"
                                                alt="Logo {{ $sponsor->name }}"
                                                class="h-full w-full rounded-lg object-contain"
                                            >
                                        </div>
                                    @else
                                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-xl font-black text-emerald-700">
                                            {{ strtoupper(substr($sponsor->name, 0, 1)) }}
                                        </div>
                                    @endif

                                    <div class="min-w-0 flex-1">
                                        <h3 class="break-words font-extrabold text-slate-800">
                                            {{ $sponsor->name }}
                                        </h3>

                                        @if ($sponsor->website_url)
                                            <a
                                                href="{{ $sponsor->website_url }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="mt-1 inline-flex cursor-pointer items-center gap-1 text-xs font-semibold text-blue-600 hover:underline"
                                            >
                                                Kunjungi website ↗
                                            </a>
                                        @else
                                            <p class="mt-1 text-xs text-slate-400">
                                                Tidak ada website
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-4 flex flex-wrap items-center gap-2">
                                    <span class="rounded-full border border-violet-200 bg-violet-50 px-3 py-1 text-xs font-bold capitalize text-violet-700">
                                        {{ $sponsor->tier }}
                                    </span>

                                    <span class="rounded-full border border-indigo-200 bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">
                                        Urutan {{ $sponsor->sort_order }}
                                    </span>

                                    @if ($sponsor->is_active)
                                        <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                                            ● Aktif
                                        </span>
                                    @else
                                        <span class="rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700">
                                            ● Nonaktif
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-4 flex gap-2 border-t border-slate-100 pt-4">
                                    <a
                                        href="{{ route('admin.sponsors.edit', $sponsor) }}"
                                        class="inline-flex flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 px-3 py-2.5 text-xs font-bold text-blue-700 transition hover:bg-blue-100"
                                    >
                                        ✎ Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.sponsors.destroy', $sponsor) }}"
                                        method="POST"
                                        class="delete-sponsor-form flex-1"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="inline-flex w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2.5 text-xs font-bold text-rose-700 transition hover:bg-rose-100"
                                        >
                                            ✕ Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Navigasi halaman pagination --}}
                <div class="border-t border-slate-200 bg-slate-50/50 px-5 py-4 sm:px-6">
                    {{ $sponsors->links() }}
                </div>

            @else

                {{-- Tampilan ketika belum ada sponsor --}}
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-100 text-3xl shadow-inner">
                        🤝
                    </div>

                    <h3 class="mt-4 text-lg font-extrabold text-slate-800">
                        Belum Ada Sponsor
                    </h3>

                    <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-500">
                        Mulai tambahkan sponsor Festival Teknologi UNUSIA agar informasi mitra dapat dikelola melalui halaman ini.
                    </p>

                    <a
                        href="{{ route('admin.sponsors.create') }}"
                        class="mt-6 inline-flex cursor-pointer items-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:-translate-y-0.5 hover:bg-emerald-700 hover:shadow-xl"
                    >
                        <span class="text-lg">+</span>
                        Tambah Sponsor Pertama
                    </a>
                </div>

            @endif
        </section>

    </main>

    {{-- Konfirmasi penghapusan menggunakan SweetAlert2 --}}
    @push('scripts')
        <script>
            document.querySelectorAll('.delete-sponsor-form').forEach((form) => {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();

                    Swal.fire({
                        title: 'Hapus Sponsor?',
                        text: 'Data sponsor ini akan dihapus secara permanen.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
