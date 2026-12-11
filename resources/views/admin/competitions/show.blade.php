@extends('layouts.admin')

@section('title', 'Detail Kompetisi - ' . $competition->name)
@section('page-heading', 'Detail Kompetisi')

@section('content')

@php
    // Label status kompetisi.
    $statusLabels = [
        'upcoming' => 'Segera Dibuka',
        'open' => 'Pendaftaran Dibuka',
        'ongoing' => 'Sedang Berlangsung',
        'finished' => 'Selesai',
    ];

    // Label jenis kompetisi.
    $typeLabels = [
        'individual' => 'Individu',
        'team' => 'Tim',
    ];

    // Daftar jadwal kompetisi.
    $dateFields = [
        'registration_start' => 'Pendaftaran Dimulai',
        'registration_end' => 'Pendaftaran Ditutup',
        'competition_start' => 'Kompetisi Dimulai',
        'competition_end' => 'Kompetisi Berakhir',
    ];

    // Warna badge berdasarkan status.
    $statusStyles = [
        'upcoming' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'open' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'ongoing' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'finished' => 'bg-slate-100 text-slate-600 ring-slate-200',
    ];

    $currentStatus = $statusStyles[$competition->status] ?? 'bg-slate-100 text-slate-600 ring-slate-200';
@endphp

<div class="mx-auto max-w-7xl space-y-6 p-4 sm:p-6 lg:p-8">

    {{-- HERO DETAIL KOMPETISI --}}
    <section class="relative isolate overflow-hidden rounded-3xl bg-[#06251D] shadow-xl shadow-emerald-950/10">

        {{-- Dekorasi latar belakang --}}
        <div class="pointer-events-none absolute -right-20 -top-24 h-80 w-80 rounded-full bg-emerald-400/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="relative p-6 sm:p-8 lg:p-10">

            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-emerald-400/15 px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-emerald-300 ring-1 ring-emerald-300/20">
                    Detail Kompetisi
                </span>

                <span class="rounded-full px-3 py-1.5 text-xs font-semibold ring-1 {{ $currentStatus }}">
                    {{ $statusLabels[$competition->status] ?? ucfirst($competition->status) }}
                </span>
            </div>

            <div class="mt-6 max-w-4xl">
                <h1 class="break-words text-3xl font-black leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                    {{ $competition->name }}
                </h1>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-emerald-100/70 sm:text-base">
                    {{ $competition->short_description ?: 'Kelola informasi, jadwal, peserta, dan konfigurasi kompetisi melalui halaman ini.' }}
                </p>
            </div>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">

                <a href="{{ route('admin.competitions.index') }}"
                   class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                    <span aria-hidden="true">←</span>
                    Kembali ke Kompetisi
                </a>

                <a href="{{ route('admin.competitions.edit', $competition) }}"
                   class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-400 px-5 py-3 text-sm font-bold text-[#06251D] shadow-lg shadow-emerald-950/20 transition hover:bg-emerald-300">
                    <span aria-hidden="true">✎</span>
                    Edit Kompetisi
                </a>

            </div>

            {{-- Identitas publikasi --}}
            <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 border-t border-white/10 pt-5">

                <div class="flex items-center gap-2 text-sm">
                    <span class="h-2 w-2 rounded-full {{ $competition->is_active ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
                    <span class="font-semibold {{ $competition->is_active ? 'text-emerald-300' : 'text-red-300' }}">
                        {{ $competition->is_active ? 'Publikasi Aktif' : 'Publikasi Nonaktif' }}
                    </span>
                </div>

                <div class="text-sm text-emerald-100/50">
                    Jenis:
                    <span class="font-semibold text-emerald-100/80">
                        {{ $typeLabels[$competition->type] ?? ucfirst($competition->type) }}
                    </span>
                </div>

                <div class="text-sm text-emerald-100/50">
                    Pendaftaran:
                    <span class="font-semibold text-emerald-100/80">
                        {{ $competition->registrations_count ?? 0 }} peserta
                    </span>
                </div>

            </div>
        </div>
    </section>

    {{-- STATISTIK KOMPETISI --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="group relative overflow-hidden rounded-2xl border border-blue-100 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-blue-100/70 blur-2xl"></div>

            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Jenis Kompetisi</p>
                    <p class="mt-2 text-2xl font-black text-slate-900">
                        {{ $typeLabels[$competition->type] ?? ucfirst($competition->type) }}
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-2xl text-blue-600">
                    ◈
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-emerald-100/70 blur-2xl"></div>

            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Status Kompetisi</p>
                    <p class="mt-2 text-lg font-black text-emerald-700">
                        {{ $statusLabels[$competition->status] ?? ucfirst($competition->status) }}
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-2xl text-emerald-600">
                    ✓
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden rounded-2xl border border-violet-100 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-violet-100/70 blur-2xl"></div>

            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Pendaftaran</p>
                    <p class="mt-2 text-3xl font-black text-violet-700">
                        {{ $competition->registrations_count ?? 0 }}
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-50 text-2xl text-violet-600">
                    ♙
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden rounded-2xl border border-amber-100 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-amber-100/70 blur-2xl"></div>

            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Publikasi Website</p>
                    <p class="mt-2 text-2xl font-black {{ $competition->is_active ? 'text-emerald-700' : 'text-red-600' }}">
                        {{ $competition->is_active ? 'Aktif' : 'Nonaktif' }}
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-2xl text-amber-600">
                    ◎
                </div>
            </div>
        </div>

    </section>

    {{-- INFORMASI UMUM --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

        <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-5 sm:px-7">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-700">
                ▤
            </div>

            <div>
                <h2 class="text-lg font-bold text-slate-900">Informasi Umum</h2>
                <p class="mt-0.5 text-xs text-slate-500">Identitas dan deskripsi kompetisi.</p>
            </div>
        </div>

        <div class="space-y-6 p-5 sm:p-7">

            {{-- Thumbnail dipindahkan ke informasi umum --}}
            @if ($competition->thumbnail)
                <div>
                    <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-400">
                        Thumbnail Kompetisi
                    </p>

                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($competition->thumbnail) }}"
                            alt="Thumbnail {{ $competition->name }}"
                            class="max-h-[420px] w-full object-cover"
                        >
                    </div>
                </div>
            @endif

            <div class="grid gap-6 md:grid-cols-2">

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Nama Kompetisi</p>
                    <p class="mt-2 break-words font-semibold text-slate-800">
                        {{ $competition->name }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Slug</p>
                    <p class="mt-2 break-all rounded-lg bg-slate-50 px-3 py-2 font-mono text-sm text-slate-600">
                        {{ $competition->slug }}
                    </p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Deskripsi Singkat</p>
                    <p class="mt-2 text-sm leading-7 text-slate-700">
                        {{ $competition->short_description ?: 'Belum ada deskripsi singkat.' }}
                    </p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Deskripsi Lengkap</p>
                    <div class="mt-2 whitespace-pre-line rounded-2xl bg-slate-50 p-4 text-sm leading-7 text-slate-700 sm:p-5">
                        {{ $competition->description ?: 'Belum ada deskripsi lengkap.' }}
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- JADWAL KOMPETISI --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

        <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-5 sm:px-7">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-xl text-blue-700">
                ◷
            </div>

            <div>
                <h2 class="text-lg font-bold text-slate-900">Jadwal Kompetisi</h2>
                <p class="mt-0.5 text-xs text-slate-500">Linimasa pendaftaran dan pelaksanaan.</p>
            </div>
        </div>

        <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-7">
            @foreach ($dateFields as $field => $label)
                <div class="relative overflow-hidden rounded-2xl border border-slate-100 bg-slate-50 p-5 transition hover:border-emerald-200 hover:bg-emerald-50/40">
                    <div class="absolute left-0 top-0 h-full w-1 bg-emerald-500"></div>

                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        {{ $label }}
                    </p>

                    <p class="mt-3 break-words text-base font-bold text-slate-800">
                        {{ $competition->{$field}?->translatedFormat('d F Y, H:i') ?? 'Belum ditentukan' }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- PENGATURAN PESERTA --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

        <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-5 sm:px-7">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-xl text-violet-700">
                ♙
            </div>

            <div>
                <h2 class="text-lg font-bold text-slate-900">Pengaturan Peserta</h2>
                <p class="mt-0.5 text-xs text-slate-500">Ketentuan jumlah anggota dan kuota.</p>
            </div>
        </div>

        <div class="grid gap-4 p-5 sm:grid-cols-3 sm:p-7">

            <div class="rounded-2xl border border-slate-100 bg-slate-50 p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Minimal Anggota</p>
                <p class="mt-3 text-3xl font-black text-slate-900">
                    {{ $competition->min_team_members ?? '—' }}
                </p>
                <p class="mt-1 text-xs text-slate-500">Jumlah anggota minimum</p>
            </div>

            <div class="rounded-2xl border border-slate-100 bg-slate-50 p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Maksimal Anggota</p>
                <p class="mt-3 text-3xl font-black text-slate-900">
                    {{ $competition->max_team_members ?? '—' }}
                </p>
                <p class="mt-1 text-xs text-slate-500">Jumlah anggota maksimum</p>
            </div>

            <div class="rounded-2xl border border-emerald-100 bg-emerald-50/60 p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Kuota Peserta</p>
                <p class="mt-3 text-3xl font-black text-emerald-800">
                    {{ $competition->quota ?? '∞' }}
                </p>
                <p class="mt-1 text-xs text-emerald-700/70">
                    {{ $competition->quota ? 'Batas pendaftaran peserta' : 'Tidak dibatasi' }}
                </p>
            </div>

        </div>
    </section>

    {{-- FORMULIR PENDAFTARAN --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-7">

            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-xl text-cyan-700">
                    ☷
                </div>

                <div>
                    <h2 class="text-lg font-bold text-slate-900">Formulir Pendaftaran</h2>
                    <p class="mt-0.5 text-xs text-slate-500">
                        Daftar pertanyaan tambahan untuk peserta.
                    </p>
                </div>
            </div>

            <a href="{{ route('admin.competitions.fields.index', $competition) }}"
               class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#06251D] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-950/10 transition hover:bg-emerald-800">
                ⚙
                Kelola Field Formulir
            </a>

        </div>

        <div class="p-5 sm:p-7">

            @if ($competition->formFields->isNotEmpty())

                <div class="mb-4 flex items-center justify-between">
                    <p class="text-sm font-semibold text-slate-700">
                        Daftar Field Tambahan
                    </p>

                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                        {{ $competition->formFields->count() }} Field
                    </span>
                </div>

                {{-- Tabel desktop --}}
                <div class="hidden overflow-hidden rounded-2xl border border-slate-200 md:block">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[650px] text-left text-sm">
                            <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="px-5 py-4">Label</th>
                                    <th class="px-5 py-4">Nama Field</th>
                                    <th class="px-5 py-4">Tipe</th>
                                    <th class="px-5 py-4">Wajib</th>
                                    <th class="px-5 py-4">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @foreach ($competition->formFields as $field)
                                    <tr class="transition hover:bg-slate-50/80">
                                        <td class="px-5 py-4 font-semibold text-slate-800">
                                            {{ $field->label }}
                                        </td>

                                        <td class="px-5 py-4 font-mono text-xs text-slate-500">
                                            {{ $field->name }}
                                        </td>

                                        <td class="px-5 py-4">
                                            <span class="rounded-lg bg-blue-50 px-2.5 py-1.5 text-xs font-bold text-blue-700">
                                                {{ strtoupper($field->type) }}
                                            </span>
                                        </td>

                                        <td class="px-5 py-4">
                                            {{ $field->is_required ? 'Ya' : 'Tidak' }}
                                        </td>

                                        <td class="px-5 py-4">
                                            @if ($field->is_active)
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1.5 text-xs font-bold text-emerald-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1.5 text-xs font-bold text-slate-500">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Tampilan kartu mobile --}}
                <div class="space-y-3 md:hidden">
                    @foreach ($competition->formFields as $field)
                        <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4">

                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="break-words font-bold text-slate-800">
                                        {{ $field->label }}
                                    </p>

                                    <p class="mt-1 break-all font-mono text-xs text-slate-500">
                                        {{ $field->name }}
                                    </p>
                                </div>

                                <span class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold {{ $field->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $field->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>

                            <div class="mt-4 flex flex-wrap gap-2">
                                <span class="rounded-lg bg-blue-50 px-2.5 py-1.5 text-xs font-bold text-blue-700">
                                    {{ strtoupper($field->type) }}
                                </span>

                                <span class="rounded-lg bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-600 ring-1 ring-slate-200">
                                    {{ $field->is_required ? 'Wajib diisi' : 'Opsional' }}
                                </span>
                            </div>

                        </div>
                    @endforeach
                </div>

            @else

                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-5 py-10 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-2xl text-slate-400 shadow-sm">
                        ☷
                    </div>

                    <h3 class="mt-4 font-bold text-slate-800">
                        Belum Ada Field Tambahan
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-500">
                        Tambahkan pertanyaan khusus untuk mengumpulkan informasi dari peserta kompetisi ini.
                    </p>

                    <a href="{{ route('admin.competitions.fields.index', $competition) }}"
                       class="mt-5 inline-flex cursor-pointer items-center justify-center rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-800">
                        Tambahkan Field
                    </a>
                </div>

            @endif

        </div>
    </section>

    {{-- PENGATURAN PEMBAYARAN --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

        <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-5 sm:px-7">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-xl text-amber-700">
                ◇
            </div>

            <div>
                <h2 class="text-lg font-bold text-slate-900">Pengaturan Pembayaran</h2>
                <p class="mt-0.5 text-xs text-slate-500">Informasi konfigurasi pembayaran kompetisi.</p>
            </div>
        </div>

        <div class="p-5 sm:p-7">
            @if ($competition->paymentSetting)

                <div class="flex flex-col gap-4 rounded-2xl border border-emerald-200 bg-emerald-50/60 p-5 sm:flex-row sm:items-center">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-2xl text-emerald-700">
                        ✓
                    </div>

                    <div>
                        <p class="font-bold text-emerald-800">
                            Pengaturan Pembayaran Tersedia
                        </p>

                        <p class="mt-1 text-sm leading-relaxed text-emerald-700/80">
                            Konfigurasi pembayaran untuk kompetisi ini sudah dibuat.
                        </p>
                    </div>
                </div>

            @else

                <div class="flex flex-col gap-4 rounded-2xl border border-amber-200 bg-amber-50/70 p-5 sm:flex-row sm:items-center">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-2xl text-amber-700">
                        !
                    </div>

                    <div>
                        <p class="font-bold text-amber-800">
                            Belum Ada Pengaturan Pembayaran
                        </p>

                        <p class="mt-1 text-sm leading-relaxed text-amber-700/80">
                            Pengaturan pembayaran belum dikonfigurasi untuk kompetisi ini.
                        </p>
                    </div>
                </div>

            @endif
        </div>
    </section>

    {{-- AKSI PENGELOLAAN --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

        {{-- Header aksi --}}
        <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-5 sm:px-7">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-xl text-slate-700">
                ⚙
            </div>

            <div>
                <h2 class="text-lg font-bold text-slate-900">Pengelolaan Kompetisi</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Tindakan administratif untuk kompetisi ini.
                </p>
            </div>
        </div>

        <div class="grid gap-5 p-5 sm:p-7 lg:grid-cols-[1fr_auto] lg:items-center">

            {{-- Aksi edit --}}
            <div class="min-w-0">
                <div class="flex items-start gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-xl text-emerald-700">
                        ✎
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-900">
                            Perbarui Informasi Kompetisi
                        </h3>

                        <p class="mt-1 max-w-xl text-sm leading-relaxed text-slate-500">
                            Ubah nama, deskripsi, jadwal, kuota, dan konfigurasi kompetisi melalui halaman edit.
                        </p>
                    </div>
                </div>
            </div>

            <a href="{{ route('admin.competitions.edit', $competition) }}"
               class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#06251D] px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-950/10 transition hover:bg-emerald-800 sm:w-56">
                Edit Kompetisi
                <span aria-hidden="true">→</span>
            </a>

        </div>

        {{-- Area tindakan berisiko --}}
        <div class="border-t border-red-100 bg-red-50/40 p-5 sm:p-7">

            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

                <div class="flex min-w-0 items-start gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-red-100 text-red-600">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             class="h-6 w-6"
                             aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <h3 class="font-bold text-red-800">
                            Hapus Kompetisi
                        </h3>

                        <p class="mt-1 max-w-xl text-sm leading-relaxed text-red-700/70">
                            Tindakan ini bersifat permanen. Pastikan kamu benar-benar ingin menghapus kompetisi ini sebelum melanjutkan.
                        </p>
                    </div>
                </div>

                <form action="{{ route('admin.competitions.destroy', $competition) }}"
                      method="POST"
                      data-confirm-delete
                      class="w-full sm:w-56">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="group inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl border border-red-200 bg-white px-5 py-3.5 text-sm font-bold text-red-600 shadow-sm transition hover:border-red-300 hover:bg-red-600 hover:text-white hover:shadow-lg hover:shadow-red-900/10">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             class="h-4 w-4 transition group-hover:scale-110"
                             aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/>
                        </svg>

                        Hapus Kompetisi
                    </button>
                </form>

            </div>
        </div>

    </section>

</div>
@endsection
