@extends('layouts.admin')

@section('title', 'Pengaturan Pembayaran - FEST.TECH')

@section('content')
    <main class="mx-auto w-full max-w-7xl space-y-8 px-5 py-6 sm:px-7 sm:py-8 lg:px-9 xl:px-10">

        {{-- Header halaman --}}
        <section class="relative isolate overflow-hidden rounded-3xl bg-gradient-to-br from-[#06251D] via-[#07543B] to-[#07966A] p-6 shadow-xl shadow-emerald-950/20 sm:p-8">
            {{-- Ornamen dekoratif --}}
            <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-emerald-300/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-cyan-300/15 blur-3xl"></div>
            <div class="pointer-events-none absolute right-1/4 top-1/2 h-32 w-32 rounded-full bg-lime-300/10 blur-2xl"></div>

            <div class="relative flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div class="max-w-2xl">
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-emerald-200/25 bg-white/10 px-3 py-1.5 text-xs font-bold tracking-wide text-emerald-100 backdrop-blur">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-lime-300 shadow-[0_0_12px_rgba(190,242,100,0.9)]"></span>
                        ADMINISTRATOR / PEMBAYARAN
                    </div>

                    <h1 class="text-2xl font-black tracking-tight text-white sm:text-3xl lg:text-4xl">
                        Pengaturan Pembayaran
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-6 text-emerald-50/80 sm:text-base">
                        Kelola biaya pendaftaran dan metode pembayaran untuk setiap kompetisi FEST.TECH.
                    </p>
                </div>

                <div class="hidden lg:block">
                    <div class="flex h-24 w-24 items-center justify-center rounded-[2rem] border border-white/20 bg-white/10 text-5xl shadow-2xl shadow-emerald-950/20 backdrop-blur-md">
                        💳
                    </div>
                </div>
            </div>
        </section>

        {{-- Statistik dengan warna yang lebih kuat --}}
        <section class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            {{-- Total kompetisi --}}
            <div class="group relative isolate overflow-hidden rounded-3xl bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-700 p-6 shadow-xl shadow-indigo-500/25 transition duration-300 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-indigo-500/35">
                {{-- Glow dekoratif --}}
                <div class="pointer-events-none absolute -right-12 -top-16 h-48 w-48 rounded-full bg-white/20 blur-3xl transition duration-500 group-hover:scale-125"></div>
                <div class="pointer-events-none absolute -bottom-20 left-1/3 h-40 w-40 rounded-full bg-cyan-300/20 blur-3xl"></div>
                <div class="pointer-events-none absolute right-16 top-10 h-20 w-20 rounded-full border border-white/10"></div>

                <div class="relative flex items-center justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/15 px-3 py-1.5 text-xs font-bold text-blue-50 backdrop-blur">
                            <span class="h-1.5 w-1.5 rounded-full bg-cyan-300"></span>
                            DATA KOMPETISI
                        </div>

                        <p class="mt-5 text-sm font-semibold text-blue-100">
                            Total Kompetisi
                        </p>

                        <p class="mt-1 text-5xl font-black tracking-tight text-white drop-shadow-lg tabular-nums">
                            {{ $competitions->total() }}
                        </p>

                        <p class="mt-3 text-xs font-medium text-blue-100/80">
                            Seluruh kompetisi terdaftar
                        </p>
                    </div>

                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-3xl border border-white/25 bg-white/15 text-4xl shadow-lg shadow-indigo-950/20 backdrop-blur-md transition duration-300 group-hover:rotate-6 group-hover:scale-110">
                        🏆
                    </div>
                </div>

                <div class="relative mt-6 h-1.5 overflow-hidden rounded-full bg-white/20">
                    <div class="h-full w-2/3 rounded-full bg-gradient-to-r from-cyan-200 to-white shadow-[0_0_12px_rgba(255,255,255,0.7)]"></div>
                </div>
            </div>

            {{-- Halaman aktif --}}
            <div class="group relative isolate overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-500 via-teal-600 to-cyan-700 p-6 shadow-xl shadow-teal-500/25 transition duration-300 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-teal-500/35">
                {{-- Glow dekoratif --}}
                <div class="pointer-events-none absolute -right-12 -top-16 h-48 w-48 rounded-full bg-white/20 blur-3xl transition duration-500 group-hover:scale-125"></div>
                <div class="pointer-events-none absolute -bottom-20 left-1/3 h-40 w-40 rounded-full bg-lime-300/20 blur-3xl"></div>
                <div class="pointer-events-none absolute right-16 top-10 h-20 w-20 rounded-full border border-white/10"></div>

                <div class="relative flex items-center justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/15 px-3 py-1.5 text-xs font-bold text-emerald-50 backdrop-blur">
                            <span class="h-1.5 w-1.5 rounded-full bg-lime-300"></span>
                            NAVIGASI DATA
                        </div>

                        <p class="mt-5 text-sm font-semibold text-emerald-100">
                            Halaman Saat Ini
                        </p>

                        <p class="mt-1 text-5xl font-black tracking-tight text-white drop-shadow-lg tabular-nums">
                            {{ $competitions->currentPage() }}
                        </p>

                        <p class="mt-3 text-xs font-medium text-emerald-100/80">
                            Dari {{ $competitions->lastPage() }} halaman
                        </p>
                    </div>

                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-3xl border border-white/25 bg-white/15 text-4xl shadow-lg shadow-teal-950/20 backdrop-blur-md transition duration-300 group-hover:-rotate-6 group-hover:scale-110">
                        📄
                    </div>
                </div>

                <div class="relative mt-6 h-1.5 overflow-hidden rounded-full bg-white/20">
                    <div class="h-full w-1/2 rounded-full bg-gradient-to-r from-lime-200 to-white shadow-[0_0_12px_rgba(255,255,255,0.7)]"></div>
                </div>
            </div>

        </section>

        {{-- Daftar kompetisi --}}
        <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">

            {{-- Header daftar --}}
            <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-700 text-xl text-white shadow-lg shadow-emerald-500/25">
                            ⚙️
                        </div>

                        <div>
                            <h2 class="text-lg font-extrabold tracking-tight text-slate-800">
                                Daftar Kompetisi
                            </h2>

                            <p class="mt-0.5 text-xs text-slate-500">
                                Konfigurasi biaya dan metode pembayaran
                            </p>
                        </div>
                    </div>
                </div>

                <div class="inline-flex w-fit items-center gap-2 rounded-full border border-emerald-100 bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.7)]"></span>
                    {{ $competitions->count() }} kompetisi di halaman ini
                </div>
            </div>

            {{-- Tabel desktop --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50/90 text-[11px] uppercase tracking-[0.12em] text-slate-500">
                        <tr>
                            <th class="px-7 py-4 font-bold">Kompetisi</th>
                            <th class="px-5 py-4 font-bold">Jenis</th>
                            <th class="px-5 py-4 font-bold">Biaya Pendaftaran</th>
                            <th class="px-5 py-4 font-bold">Status Pembayaran</th>
                            <th class="px-7 py-4 text-right font-bold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($competitions as $competition)

                            @php
                                // Ambil konfigurasi pembayaran jika sudah tersedia.
                                $payment = $competition->paymentSetting;

                                // Tentukan apakah kompetisi menggunakan pembayaran.
                                $isPaid = $payment && $payment->is_payment_required;
                            @endphp

                            <tr class="group transition duration-200 hover:bg-emerald-50/50">

                                {{-- Nama kompetisi --}}
                                <td class="px-7 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-100 to-blue-100 text-lg shadow-sm transition group-hover:scale-105">
                                            🏆
                                        </div>

                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-800 transition group-hover:text-emerald-800">
                                                {{ $competition->name }}
                                            </p>

                                            <p class="mt-1 truncate text-xs text-slate-400">
                                                {{ $competition->slug }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Jenis kompetisi --}}
                                <td class="px-5 py-5">
                                    <span class="inline-flex rounded-lg border border-violet-100 bg-violet-50 px-3 py-1.5 text-xs font-bold text-violet-700">
                                        {{ ucfirst($competition->type) }}
                                    </span>
                                </td>

                                {{-- Biaya pendaftaran --}}
                                <td class="px-5 py-5">
                                    @if ($isPaid)
                                        <span class="font-extrabold text-slate-800">
                                            Rp{{ number_format($payment->fee_amount, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-lg bg-emerald-50 px-3 py-1.5 font-bold text-emerald-700">
                                            Gratis
                                        </span>
                                    @endif
                                </td>

                                {{-- Status pembayaran --}}
                                <td class="px-5 py-5">
                                    @if (!$payment)
                                        <span class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Belum Diatur
                                        </span>
                                    @elseif ($isPaid)
                                        <span class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                                            Berbayar
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Gratis
                                        </span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td class="px-7 py-5 text-right">
                                    <a
                                        href="{{ route('admin.payments.edit', $competition) }}"
                                        class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-4 py-2.5 text-xs font-bold text-white shadow-md shadow-emerald-600/20 transition duration-200 hover:-translate-y-0.5 hover:from-emerald-700 hover:to-teal-700 hover:shadow-lg hover:shadow-emerald-600/30 focus:outline-none focus:ring-4 focus:ring-emerald-200"
                                    >
                                        Atur Pembayaran
                                        <span aria-hidden="true">→</span>
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-20 text-center">
                                    <div class="mx-auto max-w-sm">
                                        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-amber-100 to-orange-100 text-4xl shadow-inner">
                                            🏆
                                        </div>

                                        <h3 class="mt-5 font-extrabold text-slate-800">
                                            Belum Ada Kompetisi
                                        </h3>

                                        <p class="mt-2 text-sm leading-6 text-slate-500">
                                            Kompetisi yang tersedia akan muncul di halaman pengaturan pembayaran ini.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Kartu mobile --}}
            <div class="space-y-3 p-4 md:hidden">
                @forelse ($competitions as $competition)

                    @php
                        // Ambil konfigurasi pembayaran untuk kompetisi ini.
                        $payment = $competition->paymentSetting;

                        // Periksa apakah biaya pendaftaran diwajibkan.
                        $isPaid = $payment && $payment->is_payment_required;
                    @endphp

                    <article class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-lg">
                        <div class="absolute inset-y-0 left-0 w-1 bg-gradient-to-b from-indigo-500 via-violet-500 to-cyan-500"></div>

                        <div class="flex items-start gap-3 pl-2">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 text-xl text-white shadow-lg shadow-indigo-500/20">
                                🏆
                            </div>

                            <div class="min-w-0 flex-1">
                                <h3 class="font-bold leading-5 text-slate-800">
                                    {{ $competition->name }}
                                </h3>

                                <p class="mt-1 break-all text-xs text-slate-400">
                                    {{ $competition->slug }}
                                </p>

                                <span class="mt-2 inline-flex rounded-lg bg-violet-50 px-2.5 py-1 text-[11px] font-bold text-violet-700">
                                    {{ ucfirst($competition->type) }}
                                </span>
                            </div>
                        </div>

                        <div class="my-4 grid grid-cols-2 gap-3 pl-2">
                            <div class="rounded-xl border border-blue-100 bg-gradient-to-br from-blue-50 to-indigo-50 p-3">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-blue-500">
                                    Biaya
                                </p>

                                @if ($isPaid)
                                    <p class="mt-1 text-sm font-extrabold text-blue-800">
                                        Rp{{ number_format($payment->fee_amount, 0, ',', '.') }}
                                    </p>
                                @else
                                    <p class="mt-1 text-sm font-extrabold text-emerald-700">
                                        Gratis
                                    </p>
                                @endif
                            </div>

                            <div class="rounded-xl border border-emerald-100 bg-gradient-to-br from-emerald-50 to-teal-50 p-3">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">
                                    Status
                                </p>

                                @if (!$payment)
                                    <span class="mt-1 inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-bold text-amber-700">
                                        Belum Diatur
                                    </span>
                                @elseif ($isPaid)
                                    <span class="mt-1 inline-flex rounded-full bg-blue-100 px-2.5 py-1 text-[11px] font-bold text-blue-700">
                                        Berbayar
                                    </span>
                                @else
                                    <span class="mt-1 inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-[11px] font-bold text-emerald-700">
                                        Gratis
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="pl-2">
                            <a
                                href="{{ route('admin.payments.edit', $competition) }}"
                                class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-4 py-3 text-xs font-bold text-white shadow-md shadow-emerald-600/20 transition duration-200 hover:from-emerald-700 hover:to-teal-700 focus:outline-none focus:ring-4 focus:ring-emerald-200"
                            >
                                Atur Pembayaran
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </article>

                @empty
                    <div class="px-4 py-12 text-center">
                        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-amber-100 to-orange-100 text-4xl">
                            🏆
                        </div>

                        <h3 class="mt-5 font-extrabold text-slate-800">
                            Belum Ada Kompetisi
                        </h3>

                        <p class="mx-auto mt-2 max-w-xs text-sm leading-6 text-slate-500">
                            Kompetisi yang tersedia akan muncul di halaman pengaturan pembayaran ini.
                        </p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if ($competitions->hasPages())
                <div class="border-t border-slate-100 bg-slate-50/60 px-5 py-4 sm:px-7">
                    {{ $competitions->links() }}
                </div>
            @endif

        </section>

        {{-- Informasi pengelolaan --}}
        <section class="relative isolate overflow-hidden rounded-2xl bg-gradient-to-r from-cyan-600 via-teal-600 to-emerald-600 p-5 shadow-lg shadow-teal-500/15">
            <div class="pointer-events-none absolute -right-10 -top-16 h-40 w-40 rounded-full bg-white/15 blur-3xl"></div>

            <div class="relative flex items-start gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/15 text-2xl shadow-lg backdrop-blur">
                    💡
                </div>

                <div>
                    <h3 class="font-extrabold text-white">
                        Informasi Pengaturan
                    </h3>

                    <p class="mt-1 text-xs leading-6 text-white/85 sm:text-sm">
                        Pastikan nominal biaya, instruksi pembayaran, dan metode pembayaran sudah sesuai sebelum pendaftaran kompetisi dibuka untuk peserta.
                    </p>
                </div>
            </div>
        </section>

    </main>
@endsection
