@extends('layouts.admin')

@section('title', 'Dashboard Admin - Festival Teknologi')

@section('page-heading', 'Dashboard')

@section('content')

<style>
    @keyframes dashboard-enter {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes card-glow {
        0%, 100% { box-shadow: 0 8px 25px -15px var(--card-glow); }
        50% { box-shadow: 0 12px 32px -12px var(--card-glow); }
    }

    .dashboard-enter {
        animation: dashboard-enter .65s ease-out both;
    }

    .stat-card {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        border: 1px solid var(--card-border);
        background: linear-gradient(145deg, var(--card-start), var(--card-end));
        box-shadow: 0 8px 25px -15px var(--card-glow);
        animation: card-glow 5s ease-in-out infinite;
        transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 18px 35px -14px var(--card-glow);
        border-color: var(--card-border-hover);
    }

    .stat-card::before {
        content: "";
        position: absolute;
        z-index: -1;
        width: 150px;
        height: 150px;
        top: -65px;
        right: -45px;
        border-radius: 9999px;
        background: var(--card-orb);
        filter: blur(35px);
        opacity: .55;
        transition: transform .5s ease;
    }

    .stat-card:hover::before { transform: scale(1.35); }

    .stat-card::after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 100px;
        height: 100px;
        bottom: -65px;
        left: 35%;
        border-radius: 9999px;
        background: var(--card-orb);
        filter: blur(35px);
        opacity: .3;
    }

    .stat-icon { transition: transform .3s ease; }
    .stat-card:hover .stat-icon { transform: scale(1.1) rotate(-5deg); }

    .monitor-card {
        border: 1px solid #e2e8f0;
        background: white;
        border-radius: 1rem;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .035);
        transition: border-color .2s ease, transform .2s ease, box-shadow .2s ease;
    }

    .monitor-card:hover {
        transform: translateY(-2px);
        border-color: #a7f3d0;
        box-shadow: 0 8px 20px rgba(15, 23, 42, .06);
    }

    .dashboard-input {
        width: 100%;
        min-height: 44px;
        border: 1px solid #e2e8f0;
        border-radius: .75rem;
        background: #fff;
        padding: .65rem .85rem;
        color: #334155;
        font-size: .875rem;
        outline: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .dashboard-input:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, .12);
    }

    .dashboard-button {
        display: inline-flex;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        border-radius: .75rem;
        padding: .65rem 1rem;
        font-size: .875rem;
        font-weight: 700;
        transition: background .2s ease, transform .2s ease;
        cursor: pointer;
    }

    .dashboard-button:active {
        transform: scale(.97);
    }

    .pagination-link {
        display: inline-flex;
        min-width: 36px;
        height: 36px;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        border-radius: .65rem;
        padding: 0 .65rem;
        color: #475569;
        font-size: .8rem;
        font-weight: 700;
        transition: all .2s ease;
    }

    .pagination-link:hover:not(.pagination-disabled):not(.pagination-active) {
        border-color: #6ee7b7;
        background: #ecfdf5;
        color: #047857;
    }

    .pagination-active {
        border-color: #047857;
        background: #047857;
        color: white;
    }

    .pagination-disabled {
        cursor: not-allowed;
        opacity: .4;
    }

    @media (prefers-reduced-motion: reduce) {
        .dashboard-enter, .stat-card {
            animation: none !important;
            transition: none !important;
        }

        .stat-card:hover, .monitor-card:hover {
            transform: none;
        }
    }
</style>

<main class="px-4 py-6 sm:px-6 md:px-8 md:py-8">
    <div class="mx-auto max-w-7xl">

        {{-- Header sambutan administrator --}}
        <section class="dashboard-enter relative mb-8 overflow-hidden rounded-3xl bg-[#06251D] px-6 py-8 shadow-xl shadow-emerald-950/10 sm:px-8 md:py-10">
            <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-emerald-400/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-28 right-1/3 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col justify-between gap-6 md:flex-row md:items-center">
                <div>
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-3 py-1.5">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-300"></span>
                        <span class="text-xs font-semibold tracking-wide text-emerald-100">
                            ADMINISTRATOR PANEL
                        </span>
                    </div>

                    <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl md:text-4xl">
                        Selamat datang,
                        <span class="text-emerald-300">{{ auth()->user()->name }}!</span>
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm leading-6 text-emerald-50/70 sm:text-base">
                        Pantau dan kelola aktivitas Festival Teknologi UNUSIA melalui satu dashboard.
                        Semua informasi penting tersedia di sini.
                    </p>
                </div>

                <div class="hidden shrink-0 md:block">
                    <div class="flex h-20 w-20 items-center justify-center rounded-2xl border border-white/10 bg-white/5 shadow-inner shadow-white/5">
                        <svg class="h-10 w-10 text-emerald-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5 8.25 8.25 12 12l8.25-8.25M14.25 3.75h6v6"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25h15"/>
                        </svg>
                    </div>
                </div>
            </div>
        </section>

        {{-- Ringkasan statistik --}}
        <section class="dashboard-enter mb-5" style="animation-delay: 100ms;">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Overview</p>
            <h2 class="mt-1 text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">
                Ringkasan Dashboard
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Statistik utama Festival Teknologi UNUSIA.
            </p>
        </section>

        {{-- Lima kartu statistik utama --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">

            {{-- Total peserta --}}
            <article class="stat-card dashboard-enter rounded-2xl p-5 sm:p-6"
                style="--card-start:#ecfdf5;--card-end:#d1fae5;--card-border:#a7f3d0;--card-border-hover:#34d399;--card-glow:rgba(16,185,129,.45);--card-orb:#34d399;animation-delay:120ms;">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-emerald-800">Total Peserta</p>
                        <p class="mt-4 text-4xl font-black tracking-tight text-emerald-950 tabular-nums">{{ $totalParticipants }}</p>
                    </div>
                    <div class="stat-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-500 text-white shadow-lg shadow-emerald-500/25">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM20 8v6m3-3h-6"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-xs font-medium text-emerald-800/75">Akun unik yang pernah mendaftar</p>
                <div class="mt-5 h-1.5 overflow-hidden rounded-full bg-emerald-200/80"><div class="h-full w-full rounded-full bg-emerald-500"></div></div>
            </article>

            {{-- Total pendaftaran --}}
            <article class="stat-card dashboard-enter rounded-2xl p-5 sm:p-6"
                style="--card-start:#eff6ff;--card-end:#dbeafe;--card-border:#bfdbfe;--card-border-hover:#60a5fa;--card-glow:rgba(59,130,246,.4);--card-orb:#60a5fa;animation-delay:200ms;">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-blue-800">Total Pendaftaran</p>
                        <p class="mt-4 text-4xl font-black tracking-tight text-blue-950 tabular-nums">{{ $totalRegistrations }}</p>
                    </div>
                    <div class="stat-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-500 text-white shadow-lg shadow-blue-500/25">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-xs font-medium text-blue-800/75">Seluruh pendaftaran kompetisi</p>
                <div class="mt-5 h-1.5 overflow-hidden rounded-full bg-blue-200/80"><div class="h-full w-full rounded-full bg-blue-500"></div></div>
            </article>

            {{-- Administrator --}}
            <article class="stat-card dashboard-enter rounded-2xl p-5 sm:p-6"
                style="--card-start:#f5f3ff;--card-end:#ede9fe;--card-border:#ddd6fe;--card-border-hover:#a78bfa;--card-glow:rgba(139,92,246,.4);--card-orb:#a78bfa;animation-delay:280ms;">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-violet-800">Administrator</p>
                        <p class="mt-4 text-4xl font-black tracking-tight text-violet-950 tabular-nums">{{ $totalAdmins }}</p>
                    </div>
                    <div class="stat-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-violet-500 text-white shadow-lg shadow-violet-500/25">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-1.7 2.94-.08-.02a1.7 1.7 0 0 0-1.7.25l-.07.05h-3.4l-.07-.05a1.7 1.7 0 0 0-1.7-.25l-.08.02-1.7-2.94.06-.06A1.7 1.7 0 0 0 9.7 15l-.02-.08v-3.4l.02-.08a1.7 1.7 0 0 0-.34-1.88l-.06-.06 1.7-2.94.08.02a1.7 1.7 0 0 0 1.7-.25l.07-.05h3.4l.07.05a1.7 1.7 0 0 0 1.7.25l.08-.02 1.7 2.94-.06.06a1.7 1.7 0 0 0-.34 1.88l.02.08v3.4l-.02.08Z"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-xs font-medium text-violet-800/75">Akun pengelola sistem</p>
                <div class="mt-5 h-1.5 overflow-hidden rounded-full bg-violet-200/80"><div class="h-full w-full rounded-full bg-violet-500"></div></div>
            </article>

            {{-- Total kompetisi --}}
            <article class="stat-card dashboard-enter rounded-2xl p-5 sm:p-6"
                style="--card-start:#fff7ed;--card-end:#ffedd5;--card-border:#fed7aa;--card-border-hover:#fb923c;--card-glow:rgba(249,115,22,.4);--card-orb:#fb923c;animation-delay:360ms;">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-orange-800">Total Kompetisi</p>
                        <p class="mt-4 text-4xl font-black tracking-tight text-orange-950 tabular-nums">{{ $totalCompetitions }}</p>
                    </div>
                    <div class="stat-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-orange-500 text-white shadow-lg shadow-orange-500/25">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-7-18h14v7a7 7 0 0 1-14 0V3Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 6H3v2a5 5 0 0 0 5 5M19 6h2v2a5 5 0 0 1-5 5"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-xs font-medium text-orange-800/75">Seluruh kompetisi tersimpan</p>
                <div class="mt-5 h-1.5 overflow-hidden rounded-full bg-orange-200/80"><div class="h-full w-full rounded-full bg-orange-500"></div></div>
            </article>

            {{-- Pendaftaran dibuka --}}
            <article class="stat-card dashboard-enter rounded-2xl p-5 sm:p-6 sm:col-span-2 xl:col-span-1"
                style="--card-start:#ecfeff;--card-end:#cffafe;--card-border:#a5f3fc;--card-border-hover:#22d3ee;--card-glow:rgba(6,182,212,.4);--card-orb:#22d3ee;animation-delay:440ms;">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-cyan-800">Pendaftaran Dibuka</p>
                        <p class="mt-4 text-4xl font-black tracking-tight text-cyan-950 tabular-nums">{{ $openCompetitions }}</p>
                    </div>
                    <div class="stat-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-cyan-500 text-white shadow-lg shadow-cyan-500/25">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2"/>
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16 3 2 2M8 3 6 5"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-xs font-medium text-cyan-800/75">Kompetisi berstatus open dan aktif</p>
                <div class="mt-5 h-1.5 overflow-hidden rounded-full bg-cyan-200/80"><div class="h-full w-full rounded-full bg-cyan-500"></div></div>
            </article>

        </section>

        {{-- Monitoring verifikasi dan pembayaran --}}
        <section class="dashboard-enter mt-10" style="animation-delay:500ms;">
            <div class="mb-5">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Operational Monitoring</p>
                <h2 class="mt-1 text-xl font-extrabold text-slate-900 sm:text-2xl">Monitoring Pendaftaran</h2>
                <p class="mt-1 text-sm text-slate-500">Pantau kondisi verifikasi dan pembayaran peserta.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- Menunggu verifikasi --}}
                <article class="monitor-card p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-600">Menunggu Verifikasi</span>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-black text-slate-900 tabular-nums">{{ $pendingVerifications }}</p>
                    <p class="mt-1 text-xs text-slate-500">Pendaftaran perlu ditinjau</p>
                </article>

                {{-- Disetujui --}}
                <article class="monitor-card p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-600">Disetujui</span>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-black text-slate-900 tabular-nums">{{ $approvedRegistrations }}</p>
                    <p class="mt-1 text-xs text-slate-500">Pendaftaran telah disetujui</p>
                </article>

                {{-- Ditolak --}}
                <article class="monitor-card p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-600">Ditolak</span>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-100 text-rose-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-black text-slate-900 tabular-nums">{{ $rejectedRegistrations }}</p>
                    <p class="mt-1 text-xs text-slate-500">Pendaftaran berstatus ditolak</p>
                </article>

                {{-- Menunggu pembayaran --}}
                <article class="monitor-card p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-600">Menunggu Pembayaran</span>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h3"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-black text-slate-900 tabular-nums">{{ $pendingPayments }}</p>
                    <p class="mt-1 text-xs text-slate-500">Bukti pembayaran menunggu pemeriksaan</p>
                </article>

            </div>
        </section>

        {{-- Pendaftaran terbaru --}}
        <section class="dashboard-enter mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" style="animation-delay:560ms;">

            {{-- Header aktivitas --}}
            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                                </svg>
                            </span>
                            <h2 class="text-lg font-bold text-slate-900">Pendaftaran Terbaru</h2>
                        </div>

                        <p class="mt-2 text-sm text-slate-500">
                            Pantau riwayat pendaftaran peserta dengan pencarian dan filter aktivitas.
                        </p>
                    </div>

                    <span class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-500"></span>
                        Monitoring aktif
                    </span>
                </div>
            </div>

            {{-- Form filter dan pencarian --}}
            <div class="border-b border-slate-100 bg-slate-50/70 px-5 py-5 sm:px-6">
                <form action="{{ url()->current() }}" method="GET">
                    <div class="grid gap-4 lg:grid-cols-12">

                        {{-- Pencarian --}}
                        <div class="lg:col-span-5">
                            <label for="dashboard-search" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-600">
                                Cari Pendaftaran
                            </label>

                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="11" cy="11" r="7"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16 16 4 4"/>
                                    </svg>
                                </span>

                                <input
                                    type="search"
                                    id="dashboard-search"
                                    name="search"
                                    value="{{ $search }}"
                                    placeholder="Nama, email, atau kode pendaftaran..."
                                    class="dashboard-input !pl-12"
                                    maxlength="100"
                                >
                            </div>
                        </div>

                        {{-- Filter periode --}}
                        <div class="lg:col-span-3">
                            <label for="dashboard-period" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-600">
                                Periode Aktivitas
                            </label>

                            <select id="dashboard-period" name="period" class="dashboard-input">
                                <option value="7" @selected($period === '7')>7 hari terakhir</option>
                                <option value="30" @selected($period === '30')>30 hari terakhir</option>
                                <option value="90" @selected($period === '90')>90 hari terakhir</option>
                                <option value="all" @selected($period === 'all')>Semua waktu</option>
                            </select>
                        </div>

                        {{-- Pengurutan --}}
                        <div class="lg:col-span-2">
                            <label for="dashboard-sort" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-600">
                                Urutkan
                            </label>

                            <select id="dashboard-sort" name="sort" class="dashboard-input">
                                <option value="newest" @selected($sort === 'newest')>Terbaru</option>
                                <option value="oldest" @selected($sort === 'oldest')>Terlama</option>
                            </select>
                        </div>

                        {{-- Tombol --}}
                        <div class="flex items-end gap-2 lg:col-span-2">
                            <button type="submit" class="dashboard-button flex-1 bg-[#047857] text-white shadow-sm hover:bg-[#065f46]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="7"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16 16 4 4"/>
                                </svg>
                                Cari
                            </button>

                            <a
                                href="{{ url()->current() }}"
                                class="dashboard-button border border-slate-200 bg-white px-3 text-slate-600 hover:bg-slate-100"
                                title="Reset seluruh filter"
                                aria-label="Reset filter"
                            >
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v6h6M20 20v-6h-6"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.5 15a7 7 0 0 0 12 2L20 14M4 10l2.5-3A7 7 0 0 1 18.5 9"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </form>

                {{-- Informasi filter aktif --}}
                <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                    <span class="font-semibold text-slate-600">Filter aktif:</span>

                    <span class="rounded-full border border-slate-200 bg-white px-3 py-1.5 font-medium">
                        {{ $periodLabel }}
                    </span>

                    <span class="rounded-full border border-slate-200 bg-white px-3 py-1.5 font-medium">
                        {{ $sort === 'oldest' ? 'Terlama' : 'Terbaru' }}
                    </span>

                    @if($search !== '')
                        <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 font-medium text-emerald-700">
                            Pencarian: "{{ $search }}"
                        </span>
                    @endif
                </div>
            </div>

            {{-- Informasi jumlah data --}}
            <div class="flex flex-col gap-1 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p class="text-sm text-slate-600">
                    Menampilkan
                    <span class="font-bold text-slate-900">{{ $recentRegistrations->firstItem() ?? 0 }}</span>
                    –
                    <span class="font-bold text-slate-900">{{ $recentRegistrations->lastItem() ?? 0 }}</span>
                    dari
                    <span class="font-bold text-slate-900">{{ number_format($recentRegistrations->total(), 0, ',', '.') }}</span>
                    pendaftaran
                </p>

                <p class="text-xs text-slate-400">
                    {{ $periodLabel }}
                </p>
            </div>

            {{-- Tabel pendaftaran --}}
            @if($recentRegistrations->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left">
                        <thead class="bg-slate-50">
                            <tr class="text-xs font-bold uppercase tracking-wider text-slate-500">
                                <th class="px-6 py-4">Peserta</th>
                                <th class="px-6 py-4">Kompetisi</th>
                                <th class="px-6 py-4">Kode Pendaftaran</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Tanggal</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach($recentRegistrations as $registration)
                                @php
                                    $status = $registration->verification_status;

                                    $statusStyle = match($status) {
                                        'approved' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                        'rejected' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
                                        default => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                    };

                                    $statusLabel = match($status) {
                                        'approved' => 'Disetujui',
                                        'rejected' => 'Ditolak',
                                        default => 'Menunggu',
                                    };

                                    $registrationDate = $registration->registered_at ?? $registration->created_at;
                                @endphp

                                <tr class="transition hover:bg-slate-50/80">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-800">
                                            {{ $registration->user?->name ?? 'Pengguna tidak ditemukan' }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $registration->user?->email ?? '-' }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="max-w-[220px] truncate text-sm font-medium text-slate-700">
                                            {{ $registration->competition?->name ?? 'Kompetisi tidak ditemukan' }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="font-mono text-xs font-semibold text-slate-600">
                                            {{ $registration->registration_code ?? '-' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusStyle }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                        {{ $registrationDate?->format('d M Y, H:i') ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($recentRegistrations->hasPages())
                    <div class="flex flex-col gap-4 border-t border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">

                        <p class="text-xs text-slate-500">
                            Halaman
                            <span class="font-bold text-slate-800">{{ $recentRegistrations->currentPage() }}</span>
                            dari
                            <span class="font-bold text-slate-800">{{ $recentRegistrations->lastPage() }}</span>
                        </p>

                        <div class="flex flex-wrap items-center gap-1.5">
                            {{-- Halaman sebelumnya --}}
                            @if($recentRegistrations->onFirstPage())
                                <span class="pagination-link pagination-disabled" aria-disabled="true">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/>
                                    </svg>
                                </span>
                            @else
                                <a href="{{ $recentRegistrations->previousPageUrl() }}" class="pagination-link" aria-label="Halaman sebelumnya">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/>
                                    </svg>
                                </a>
                            @endif

                            {{-- Nomor halaman --}}
                            @foreach($recentRegistrations->getUrlRange(1, $recentRegistrations->lastPage()) as $page => $url)
                                @if(
                                    $page === 1 ||
                                    $page === $recentRegistrations->lastPage() ||
                                    abs($page - $recentRegistrations->currentPage()) <= 1
                                )
                                    <a
                                        href="{{ $url }}"
                                        @class([
                                            'pagination-link',
                                            'pagination-active' => $page === $recentRegistrations->currentPage(),
                                        ])
                                        @if($page === $recentRegistrations->currentPage()) aria-current="page" @endif
                                    >
                                        {{ $page }}
                                    </a>
                                @elseif(
                                    $page === 2 && $recentRegistrations->currentPage() > 3
                                )
                                    <span class="px-1 text-slate-400">...</span>
                                @elseif(
                                    $page === $recentRegistrations->lastPage() - 1 &&
                                    $recentRegistrations->currentPage() < $recentRegistrations->lastPage() - 2
                                )
                                    <span class="px-1 text-slate-400">...</span>
                                @endif
                            @endforeach

                            {{-- Halaman berikutnya --}}
                            @if($recentRegistrations->hasMorePages())
                                <a href="{{ $recentRegistrations->nextPageUrl() }}" class="pagination-link" aria-label="Halaman berikutnya">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                                    </svg>
                                </a>
                            @else
                                <span class="pagination-link pagination-disabled" aria-disabled="true">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                                    </svg>
                                </span>
                            @endif
                        </div>
                    </div>
                @endif
            @else
                {{-- Empty state --}}
                <div class="px-6 py-14 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-50 text-slate-400">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                        </svg>
                    </div>

                    @if($search !== '')
                        <h3 class="mt-4 text-sm font-bold text-slate-800">Pendaftaran tidak ditemukan</h3>
                        <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">
                            Tidak ada pendaftaran yang cocok dengan pencarian "{{ $search }}" pada periode {{ $periodLabel }}.
                        </p>
                    @else
                        <h3 class="mt-4 text-sm font-bold text-slate-800">Belum ada pendaftaran</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Belum ada data pendaftaran pada periode {{ $periodLabel }}.
                        </p>
                    @endif

                    <a
                        href="{{ url()->current() }}?period=all"
                        class="dashboard-button mt-5 border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100"
                    >
                        Lihat Semua Riwayat
                    </a>
                </div>
            @endif
        </section>

        {{-- Peringatan kuota kompetisi --}}
        <section class="dashboard-enter mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" style="animation-delay:620ms;">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-50 text-orange-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86 1.82 18.5A2 2 0 0 0 3.55 21h16.9a2 2 0 0 0 1.73-2.5L13.7 3.86a2 2 0 0 0-3.4 0Z"/>
                        </svg>
                    </span>
                    <h2 class="text-lg font-bold text-slate-900">Monitoring Kuota Kompetisi</h2>
                </div>

                <p class="mt-2 text-sm text-slate-500">
                    Kompetisi aktif dengan kuota yang sudah terisi minimal 80%.
                </p>
            </div>

            @if($quotaAlerts->isNotEmpty())
                <div class="divide-y divide-slate-100">
                    @foreach($quotaAlerts as $competition)
                        <div class="px-5 py-5 sm:px-6">
                            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                                <div>
                                    <h3 class="font-bold text-slate-800">{{ $competition->name }}</h3>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $competition->approved_registrations_count }} dari {{ $competition->quota }} kuota terisi
                                    </p>
                                </div>

                                <div class="flex items-center gap-3">
                                    <span class="text-sm font-extrabold tabular-nums text-slate-800">
                                        {{ $competition->quota_percentage }}%
                                    </span>

                                    @if($competition->remaining_quota <= 0)
                                        <span class="rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700">
                                            Kuota penuh
                                        </span>
                                    @else
                                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                            Sisa {{ $competition->remaining_quota }} slot
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-slate-100">
                                <div
                                    class="h-full rounded-full transition-all duration-700 {{ $competition->quota_percentage >= 100 ? 'bg-rose-500' : 'bg-gradient-to-r from-amber-400 to-orange-500' }}"
                                    style="width: {{ min(100, $competition->quota_percentage) }}%;">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="px-6 py-10 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                        </svg>
                    </div>

                    <h3 class="mt-3 text-sm font-bold text-slate-800">Kuota masih terkendali</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Belum ada kompetisi yang mencapai ambang peringatan kuota.
                    </p>
                </div>
            @endif
        </section>

        {{-- Footer dashboard --}}
        <div class="mt-8 flex flex-col items-center justify-between gap-2 border-t border-slate-200 pt-5 text-xs text-slate-400 sm:flex-row">
            <p>FEST.TECH — Festival Teknologi UNUSIA</p>
            <p>Administrator Dashboard</p>
        </div>

    </div>
</main>

@endsection
