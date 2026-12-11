@extends('layouts.admin')

@section('title', 'Form Builder Pengumpulan Karya')
@section('page-heading', 'Form Builder Pengumpulan Karya')

@section('content')
@php
    // Konfigurasi identitas visual untuk setiap tipe field.
    $typeConfig = [
        'text' => [
            'label' => 'Teks Singkat',
            'icon' => 'Aa',
            'class' => 'bg-blue-50 text-blue-700 ring-blue-200',
            'accent' => 'border-l-blue-500',
            'iconBox' => 'bg-blue-100 text-blue-700',
        ],
        'url' => [
            'label' => 'URL / Tautan',
            'icon' => '↗',
            'class' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
            'accent' => 'border-l-indigo-500',
            'iconBox' => 'bg-indigo-100 text-indigo-700',
        ],
        'textarea' => [
            'label' => 'Teks Panjang',
            'icon' => '¶',
            'class' => 'bg-violet-50 text-violet-700 ring-violet-200',
            'accent' => 'border-l-violet-500',
            'iconBox' => 'bg-violet-100 text-violet-700',
        ],
        'select' => [
            'label' => 'Pilihan',
            'icon' => '☷',
            'class' => 'bg-amber-50 text-amber-700 ring-amber-200',
            'accent' => 'border-l-amber-500',
            'iconBox' => 'bg-amber-100 text-amber-700',
        ],
        'checkbox' => [
            'label' => 'Checkbox',
            'icon' => '✓',
            'class' => 'bg-pink-50 text-pink-700 ring-pink-200',
            'accent' => 'border-l-pink-500',
            'iconBox' => 'bg-pink-100 text-pink-700',
        ],
        'file' => [
            'label' => 'Unggah File',
            'icon' => '↑',
            'class' => 'bg-cyan-50 text-cyan-700 ring-cyan-200',
            'accent' => 'border-l-cyan-500',
            'iconBox' => 'bg-cyan-100 text-cyan-700',
        ],
    ];

    // Hitung statistik field.
    $totalFields = $fields->count();
    $activeFields = $fields->where('is_active', true)->count();
    $inactiveFields = $fields->where('is_active', false)->count();
@endphp

<div class="mx-auto w-full max-w-[1600px] space-y-6 px-5 py-6 sm:px-6 lg:px-8 lg:py-8 xl:px-10">

    {{-- Hero utama --}}
    <section class="relative isolate overflow-hidden rounded-[1.75rem] bg-gradient-to-br from-[#06251D] via-[#07523C] to-[#087A55] shadow-xl shadow-emerald-950/15">
        <div class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -right-20 -top-32 h-96 w-96 rounded-full bg-emerald-300/20 blur-3xl"></div>
            <div class="absolute -bottom-40 left-1/3 h-80 w-80 rounded-full bg-cyan-400/15 blur-3xl"></div>
            <div class="absolute right-1/4 top-1/2 h-52 w-52 rounded-full bg-teal-300/10 blur-3xl"></div>
            <div class="absolute inset-0 opacity-[0.07]" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 22px 22px;"></div>
        </div>

        <div class="relative p-6 sm:p-8 lg:p-9">
            <div class="flex flex-col gap-7 xl:flex-row xl:items-end xl:justify-between">
                <div class="max-w-2xl">
                    <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-emerald-200/20 bg-emerald-200/10 px-3 py-1.5 text-[10px] font-extrabold tracking-[0.18em] text-emerald-100">
                        <span class="h-2 w-2 rounded-full bg-emerald-300 shadow-[0_0_10px_rgba(110,231,183,0.9)]"></span>
                        SUBMISSION MANAGEMENT
                    </div>

                    <h1 class="text-2xl font-black tracking-tight text-white sm:text-3xl lg:text-4xl">
                        Form Builder
                        <span class="block text-emerald-300">Pengumpulan Karya.</span>
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-6 text-emerald-50/75">
                        Rancang formulir pengumpulan karya sesuai kebutuhan kompetisi.
                        Atur kolom, tipe input, ketentuan, dan urutan pengisian dalam satu tempat.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <div class="inline-flex min-w-0 items-center gap-2.5 rounded-xl border border-white/10 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-sm">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-300/20 text-emerald-200">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M8 4h8l4 4v12H4V4h4Z" stroke-linejoin="round"/>
                                    <path d="M8 4v5h8V4M8 14h8M8 17h5" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-[10px] font-semibold uppercase tracking-wider text-emerald-100/60">Kompetisi</span>
                                <span class="block max-w-52 truncate text-sm font-bold text-white">{{ $competition->name }}</span>
                            </span>
                        </div>

                        <div class="inline-flex items-center gap-2.5 rounded-xl border border-white/10 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-sm">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-cyan-300/20 text-cyan-200">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M4 5h16M4 12h16M4 19h16M8 3v4M16 10v4M10 17v4" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <span>
                                <span class="block text-[10px] font-semibold uppercase tracking-wider text-emerald-100/60">Total Field</span>
                                <span class="block text-sm font-bold text-white">{{ $totalFields }} field</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex shrink-0 flex-col gap-3 sm:flex-row xl:flex-col xl:items-end">
                    <a href="{{ route('admin.competitions.submission.fields.create', $competition) }}"
                        class="inline-flex min-h-12 cursor-pointer items-center justify-center gap-2.5 rounded-xl bg-gradient-to-r from-emerald-300 to-teal-300 px-5 py-3 text-sm font-extrabold text-[#06251D] shadow-lg shadow-black/15 transition duration-200 hover:-translate-y-0.5 hover:from-emerald-200 hover:to-teal-200 hover:shadow-xl">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                        </svg>
                        Tambah Field Baru
                    </a>

                    <span class="text-xs font-medium text-emerald-100/60 xl:text-right">
                        Konfigurasi formulir kompetisi
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- Navigasi --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.competitions.submission.edit', $competition) }}"
                class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-600 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="m15 18-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Pengaturan Jadwal
            </a>

            <a href="{{ route('admin.competitions.index') }}"
                class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-600 shadow-sm transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M19 12H5m7 7-7-7 7-7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Daftar Kompetisi
            </a>
        </div>

        <div class="inline-flex items-center gap-2 self-start rounded-full bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-100 sm:self-center">
            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
            Pengelolaan field formulir
        </div>
    </div>

    {{-- Statistik --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="group relative isolate overflow-hidden rounded-2xl border border-blue-200/70 bg-gradient-to-br from-white via-white to-blue-50 p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-900/5">
            <div class="pointer-events-none absolute -right-5 -top-8 -z-10 h-32 w-32 rounded-full bg-blue-200/40 blur-2xl transition group-hover:bg-blue-300/50"></div>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-blue-600">Total Field</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $totalFields }}</p>
                    <p class="mt-1 text-xs text-slate-500">Seluruh kolom formulir</p>
                </div>
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white shadow-lg shadow-blue-500/20 transition group-hover:scale-110">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <rect x="4" y="3" width="16" height="18" rx="2"/>
                        <path d="M8 8h8M8 12h8M8 16h5" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
            <div class="mt-5 h-1.5 overflow-hidden rounded-full bg-blue-100">
                <div class="h-full w-full rounded-full bg-gradient-to-r from-blue-500 to-indigo-500"></div>
            </div>
        </div>

        <div class="group relative isolate overflow-hidden rounded-2xl border border-emerald-200/70 bg-gradient-to-br from-white via-white to-emerald-50 p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:shadow-emerald-900/5">
            <div class="pointer-events-none absolute -right-5 -top-8 -z-10 h-32 w-32 rounded-full bg-emerald-200/40 blur-2xl transition group-hover:bg-emerald-300/50"></div>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-emerald-700">Field Aktif</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-emerald-700">{{ $activeFields }}</p>
                    <p class="mt-1 text-xs text-slate-500">Ditampilkan kepada peserta</p>
                </div>
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-lg shadow-emerald-500/20 transition group-hover:scale-110">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 12 2.5 2.5L16 9" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>
            <div class="mt-5 h-1.5 overflow-hidden rounded-full bg-emerald-100">
                <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-500" style="width: {{ $totalFields > 0 ? ($activeFields / $totalFields) * 100 : 0 }}%"></div>
            </div>
        </div>

        <div class="group relative isolate overflow-hidden rounded-2xl border border-amber-200/70 bg-gradient-to-br from-white via-white to-amber-50 p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:shadow-amber-900/5">
            <div class="pointer-events-none absolute -right-5 -top-8 -z-10 h-32 w-32 rounded-full bg-amber-200/40 blur-2xl transition group-hover:bg-amber-300/50"></div>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-amber-700">Field Nonaktif</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-amber-600">{{ $inactiveFields }}</p>
                    <p class="mt-1 text-xs text-slate-500">Tidak ditampilkan kepada peserta</p>
                </div>
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-white shadow-lg shadow-amber-500/20 transition group-hover:scale-110">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M8 12h8" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
            <div class="mt-5 h-1.5 overflow-hidden rounded-full bg-amber-100">
                <div class="h-full rounded-full bg-gradient-to-r from-amber-400 to-orange-500" style="width: {{ $totalFields > 0 ? ($inactiveFields / $totalFields) * 100 : 0 }}%"></div>
            </div>
        </div>
    </section>

    {{-- Struktur formulir --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="relative isolate overflow-hidden border-b border-emerald-100 bg-gradient-to-r from-[#F0FAF5] via-white to-cyan-50 px-5 py-5 sm:px-6">
            <div class="pointer-events-none absolute -right-10 -top-16 -z-10 h-40 w-40 rounded-full bg-emerald-200/30 blur-2xl"></div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-700 text-white shadow-lg shadow-emerald-700/15">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-base font-extrabold tracking-tight text-slate-900">Struktur Formulir</h2>
                            <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-emerald-800">Form Builder</span>
                        </div>
                        <p class="mt-1 text-xs leading-5 text-slate-500">
                            Atur dan kelola setiap kolom yang akan diisi oleh peserta.
                        </p>
                    </div>
                </div>

                <div class="inline-flex items-center gap-2 self-start rounded-xl border border-emerald-200 bg-white/90 px-3.5 py-2.5 text-xs font-extrabold text-emerald-800 shadow-sm sm:self-center">
                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                        {{ $totalFields }}
                    </span>
                    Field Terdaftar
                </div>
            </div>
        </div>

        @if ($fields->isEmpty())
            {{-- Empty state --}}
            <div class="px-5 py-16 text-center sm:px-8">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-100 to-cyan-100 text-emerald-700 ring-1 ring-emerald-200">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="4" y="3" width="16" height="18" rx="2"/>
                        <path d="M8 8h8M8 12h8M8 16h4" stroke-linecap="round"/>
                    </svg>
                </div>

                <p class="mt-5 text-[10px] font-extrabold uppercase tracking-[0.2em] text-emerald-700">Mulai dari sini</p>
                <h3 class="mt-2 text-lg font-black tracking-tight text-slate-900">Formulir masih kosong</h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                    Belum ada kolom pengumpulan karya untuk kompetisi ini.
                    Tambahkan field pertama untuk mulai membangun formulir peserta.
                </p>

                <a href="{{ route('admin.competitions.submission.fields.create', $competition) }}"
                    class="mt-6 inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-700/20 transition hover:-translate-y-0.5 hover:from-emerald-700 hover:to-teal-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                    </svg>
                    Buat Field Pertama
                </a>
            </div>
        @else

            {{-- Tabel desktop --}}
            <div class="hidden overflow-x-auto lg:block">
                <table class="w-full min-w-[1000px] text-left">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/90">
                            <th class="w-20 px-6 py-4 text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">Urutan</th>
                            <th class="px-6 py-4 text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">Nama Field</th>
                            <th class="px-6 py-4 text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">Tipe Input</th>
                            <th class="px-6 py-4 text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">Ketentuan</th>
                            <th class="px-6 py-4 text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">Status</th>
                            <th class="px-6 py-4 text-right text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($fields as $field)
                            @php
                                $type = $typeConfig[$field->type] ?? [
                                    'label' => ucfirst($field->type),
                                    'icon' => '•',
                                    'class' => 'bg-slate-100 text-slate-700 ring-slate-200',
                                    'accent' => 'border-l-slate-400',
                                    'iconBox' => 'bg-slate-100 text-slate-700',
                                ];
                            @endphp

                            <tr class="group border-l-[3px] {{ $type['accent'] }} transition duration-200 hover:bg-slate-50/80">
                                <td class="px-6 py-5 align-top">
                                    <span class="inline-flex h-9 min-w-9 items-center justify-center rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 px-2 text-xs font-black tabular-nums text-slate-700 ring-1 ring-slate-200">
                                        {{ $field->sort_order }}
                                    </span>
                                </td>

                                <td class="max-w-sm px-6 py-5 align-top">
                                    <p class="text-sm font-extrabold text-slate-800 transition group-hover:text-emerald-800">{{ $field->label }}</p>
                                    <p class="mt-1 font-mono text-[11px] text-slate-400">{{ $field->field_key }}</p>

                                    @if ($field->help_text)
                                        <p class="mt-2 line-clamp-2 text-xs leading-5 text-slate-500">{{ $field->help_text }}</p>
                                    @endif

                                    @if ($field->type === 'select' && is_array($field->options))
                                        <div class="mt-3 flex flex-wrap gap-1.5">
                                            @foreach ($field->options as $option)
                                                <span class="rounded-lg bg-amber-50 px-2.5 py-1 text-[10px] font-semibold text-amber-800 ring-1 ring-amber-200">
                                                    {{ $option }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif

                                    @if ($field->type === 'file')
                                        <div class="mt-3 inline-flex flex-wrap items-center gap-2 rounded-lg bg-cyan-50 px-2.5 py-1.5 text-[10px] font-semibold text-cyan-800 ring-1 ring-cyan-100">
                                            <span>Format: {{ implode(', ', $field->allowed_file_types ?? []) }}</span>
                                            <span class="text-cyan-300">|</span>
                                            <span>Maks. {{ number_format(($field->max_file_size_kb ?? 0) / 1024, 1) }} MB</span>
                                        </div>
                                    @endif
                                </td>

                                <td class="px-6 py-5 align-top">
                                    <span class="inline-flex items-center gap-2 rounded-xl px-3 py-2 text-[11px] font-extrabold ring-1 {{ $type['class'] }}">
                                        <span class="text-sm">{{ $type['icon'] }}</span>
                                        {{ $type['label'] }}
                                    </span>
                                </td>

                                <td class="px-6 py-5 align-top">
                                    @if ($field->is_required)
                                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-rose-50 px-2.5 py-1.5 text-[11px] font-extrabold text-rose-700 ring-1 ring-rose-100">
                                            <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                            Wajib diisi
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-2.5 py-1.5 text-[11px] font-bold text-slate-600 ring-1 ring-slate-200">
                                            <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                            Opsional
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-5 align-top">
                                    @if ($field->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1.5 text-[10px] font-black tracking-wide text-emerald-800 ring-1 ring-emerald-200">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            AKTIF
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1.5 text-[10px] font-black tracking-wide text-slate-500 ring-1 ring-slate-200">
                                            <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                            NONAKTIF
                                        </span>
                                    @endif
                                </td>

                                {{-- Tombol aksi desktop --}}
                                <td class="px-6 py-5 align-top">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.competitions.submission.fields.edit', [$competition, $field->id]) }}"
                                            title="Edit field"
                                            class="group/edit inline-flex h-10 cursor-pointer items-center gap-2 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-600 px-3.5 text-xs font-extrabold text-white shadow-md shadow-blue-500/15 transition duration-200 hover:-translate-y-0.5 hover:from-blue-600 hover:to-indigo-700 hover:shadow-lg hover:shadow-blue-500/25">
                                            <svg class="h-4 w-4 transition group-hover/edit:rotate-[-8deg]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                                <path d="m16 4 4 4M4 20l4-.8L19.5 7.7a2.1 2.1 0 0 0-3-3L5 16.2 4 20Z" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.competitions.submission.fields.destroy', [$competition, $field->id]) }}"
                                            method="POST"
                                            class="delete-field-form">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                title="Hapus field"
                                                class="inline-flex h-10 cursor-pointer items-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-3.5 text-xs font-extrabold text-rose-700 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-rose-300 hover:bg-gradient-to-r hover:from-rose-500 hover:to-red-600 hover:text-white hover:shadow-lg hover:shadow-rose-500/20">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6" stroke-linecap="round" stroke-linejoin="round"/>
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
            </div>

            {{-- Kartu mobile dan tablet --}}
            <div class="grid grid-cols-1 gap-4 bg-slate-50/60 p-4 sm:grid-cols-2 lg:hidden">
                @foreach ($fields as $field)
                    @php
                        $type = $typeConfig[$field->type] ?? [
                            'label' => ucfirst($field->type),
                            'icon' => '•',
                            'class' => 'bg-slate-100 text-slate-700 ring-slate-200',
                            'accent' => 'border-l-slate-400',
                            'iconBox' => 'bg-slate-100 text-slate-700',
                        ];
                    @endphp

                    <article class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 border-l-4 {{ $type['accent'] }} bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-start gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $type['iconBox'] }} text-sm font-black">
                                        {{ $type['icon'] }}
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="break-words text-sm font-extrabold text-slate-800">{{ $field->label }}</h3>
                                        <p class="mt-1 break-all font-mono text-[10px] text-slate-400">{{ $field->field_key }}</p>
                                    </div>
                                </div>

                                @if ($field->is_active)
                                    <span class="shrink-0 rounded-full bg-emerald-100 px-2.5 py-1 text-[9px] font-black text-emerald-800 ring-1 ring-emerald-200">AKTIF</span>
                                @else
                                    <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-[9px] font-black text-slate-500 ring-1 ring-slate-200">NONAKTIF</span>
                                @endif
                            </div>

                            <div class="mt-4 flex flex-wrap gap-2">
                                <span class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-[10px] font-extrabold ring-1 {{ $type['class'] }}">
                                    {{ $type['label'] }}
                                </span>

                                @if ($field->is_required)
                                    <span class="rounded-lg bg-rose-50 px-2.5 py-1.5 text-[10px] font-bold text-rose-700 ring-1 ring-rose-100">Wajib diisi</span>
                                @else
                                    <span class="rounded-lg bg-slate-100 px-2.5 py-1.5 text-[10px] font-bold text-slate-600 ring-1 ring-slate-200">Opsional</span>
                                @endif

                                <span class="rounded-lg bg-blue-50 px-2.5 py-1.5 text-[10px] font-bold text-blue-700 ring-1 ring-blue-100">
                                    Urutan {{ $field->sort_order }}
                                </span>
                            </div>

                            @if ($field->help_text)
                                <p class="mt-3 text-xs leading-5 text-slate-500">{{ $field->help_text }}</p>
                            @endif

                            @if ($field->type === 'select' && is_array($field->options))
                                <div class="mt-3 flex flex-wrap gap-1.5">
                                    @foreach ($field->options as $option)
                                        <span class="rounded-lg bg-amber-50 px-2.5 py-1 text-[10px] font-semibold text-amber-800 ring-1 ring-amber-100">{{ $option }}</span>
                                    @endforeach
                                </div>
                            @endif

                            @if ($field->type === 'file')
                                <div class="mt-3 rounded-lg bg-cyan-50 px-3 py-2 text-[10px] font-semibold leading-5 text-cyan-800 ring-1 ring-cyan-100">
                                    Format: {{ implode(', ', $field->allowed_file_types ?? []) }}
                                    <br>
                                    Maksimal {{ number_format(($field->max_file_size_kb ?? 0) / 1024, 1) }} MB
                                </div>
                            @endif
                        </div>

                        {{-- Tombol aksi mobile --}}
                        <div class="grid grid-cols-2 gap-2 border-t border-slate-100 bg-slate-50/80 p-3">
                            <a href="{{ route('admin.competitions.submission.fields.edit', [$competition, $field->id]) }}"
                                class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-600 px-3 py-2.5 text-xs font-extrabold text-white shadow-md shadow-blue-500/15 transition hover:from-blue-600 hover:to-indigo-700">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="m16 4 4 4M4 20l4-.8L19.5 7.7a2.1 2.1 0 0 0-3-3L5 16.2 4 20Z" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Edit Field
                            </a>

                            <form action="{{ route('admin.competitions.submission.fields.destroy', [$competition, $field->id]) }}"
                                method="POST"
                                class="delete-field-form">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2.5 text-xs font-extrabold text-rose-700 transition hover:border-rose-300 hover:bg-rose-600 hover:text-white">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Panduan singkat --}}
    <section class="relative isolate overflow-hidden rounded-2xl border border-emerald-200 bg-gradient-to-r from-emerald-50 via-white to-cyan-50">
        <div class="pointer-events-none absolute -right-10 -top-16 -z-10 h-40 w-40 rounded-full bg-emerald-200/40 blur-2xl"></div>

        <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-start sm:p-6">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-md shadow-emerald-600/20">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5m0-8h.01" stroke-linecap="round"/>
                </svg>
            </div>

            <div>
                <h3 class="text-sm font-extrabold text-emerald-950">Catatan Pengelolaan Formulir</h3>
                <p class="mt-1 text-xs leading-6 text-emerald-900/75">
                    Field aktif akan ditampilkan pada formulir peserta. Field nonaktif tidak ditampilkan pada formulir baru.
                    Jawaban dari versi pengumpulan sebelumnya tetap dipertahankan sebagai snapshot riwayat.
                </p>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
    // Konfirmasi penghapusan field menggunakan SweetAlert2 jika tersedia.
    document.querySelectorAll('.delete-field-form').forEach((form) => {
        form.addEventListener('submit', function (event) {
            // Gunakan konfirmasi browser jika SweetAlert2 tidak tersedia.
            if (typeof Swal === 'undefined') {
                if (!confirm('Yakin ingin menghapus field ini?')) {
                    event.preventDefault();
                }

                return;
            }

            // Tahan pengiriman form sampai admin mengonfirmasi.
            event.preventDefault();

            Swal.fire({
                title: 'Hapus field ini?',
                text: 'Field akan dihapus dari konfigurasi formulir. Snapshot jawaban pengumpulan sebelumnya tetap dipertahankan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus field',
                cancelButtonText: 'Batalkan',
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                reverseButtons: true,
                focusCancel: true,
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-lg px-4 py-2.5 font-bold',
                    cancelButton: 'rounded-lg px-4 py-2.5 font-bold',
                },
            }).then((result) => {
                if (result.isConfirmed) {
                    // Kirim form setelah admin menyetujui penghapusan.
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
