@extends('layouts.admin')

@section('title', 'Formulir Kompetisi - ' . $competition->name)
@section('page-heading', 'Manajemen Kompetisi')

@section('content')
@php
    $totalFields = $fields->count();
    $activeFields = $fields->where('is_active', true)->count();
    $requiredFields = $fields->where('is_required', true)->where('is_active', true)->count();
@endphp

<div class="min-h-screen bg-[#f5f8f6] px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
    <div class="mx-auto max-w-[1440px] space-y-7">

        {{-- Breadcrumb --}}
        <nav class="flex flex-wrap items-center gap-2 text-xs font-medium sm:text-sm" aria-label="Breadcrumb">
            <a href="{{ route('admin.competitions.index') }}"
               class="cursor-pointer text-slate-400 transition hover:text-emerald-700">
                Kompetisi
            </a>

            <span class="text-slate-300">/</span>

            <a href="{{ route('admin.competitions.show', $competition) }}"
               class="cursor-pointer text-slate-400 transition hover:text-emerald-700">
                Detail Kompetisi
            </a>

            <span class="text-slate-300">/</span>

            <span class="font-bold text-emerald-800">
                Formulir Pendaftaran
            </span>
        </nav>

        {{-- Page Header --}}
        <section class="relative overflow-hidden rounded-[28px] bg-[#082c23] shadow-xl shadow-emerald-950/10">
            <div class="pointer-events-none absolute -right-20 -top-32 h-80 w-80 rounded-full border border-emerald-300/10"></div>
            <div class="pointer-events-none absolute -right-8 -top-20 h-64 w-64 rounded-full border border-emerald-300/10"></div>
            <div class="pointer-events-none absolute -bottom-32 right-1/3 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl"></div>

            <div class="relative flex flex-col gap-7 p-6 sm:p-8 lg:flex-row lg:items-end lg:justify-between lg:p-10">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-3.5 py-2 text-[10px] font-extrabold uppercase tracking-[0.18em] text-emerald-200 sm:text-xs">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_10px_rgba(52,211,153,0.8)]"></span>
                        Pengaturan Kompetisi
                    </div>

                    <h1 class="mt-5 text-2xl font-black tracking-tight text-white sm:text-3xl lg:text-4xl">
                        Formulir Pendaftaran
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-7 text-emerald-100/65 sm:text-base">
                        Rancang formulir pendaftaran sesuai kebutuhan kompetisi.
                        Atur pertanyaan, tipe jawaban, dan ketentuan pengisian peserta.
                    </p>

                    <div class="mt-7 inline-flex max-w-full items-center gap-3 rounded-2xl border border-white/10 bg-white/[0.06] px-4 py-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-400/15 text-lg">
                            🏆
                        </div>

                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-200/60">
                                Kompetisi yang dikelola
                            </p>
                            <p class="mt-1 truncate text-sm font-bold text-white sm:text-base">
                                {{ $competition->name }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex shrink-0 flex-wrap items-center gap-3">
                    <a href="{{ route('admin.competitions.show', $competition) }}"
                       class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3.5 text-sm font-bold text-white transition hover:border-white/30 hover:bg-white/10">
                        <span aria-hidden="true">←</span>
                        Kembali
                    </a>

                    <a href="{{ route('admin.competitions.fields.create', $competition) }}"
                       class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-400 px-5 py-3.5 text-sm font-extrabold text-[#06251d] shadow-lg shadow-emerald-950/20 transition hover:-translate-y-0.5 hover:bg-emerald-300">
                        <span class="text-lg leading-none">+</span>
                        Tambah Field
                    </a>
                </div>
            </div>
        </section>

        {{-- Information Banner --}}
        <section class="relative overflow-hidden rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm sm:p-6">
            <div class="absolute bottom-0 left-0 top-0 w-1 bg-emerald-500"></div>

            <div class="flex items-start gap-4 pl-1">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-xl">
                    📝
                </div>

                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-sm font-extrabold text-slate-900 sm:text-base">
                            Formulir dinamis
                        </h2>

                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-emerald-700">
                            Custom fields
                        </span>
                    </div>

                    <p class="mt-2 max-w-4xl text-sm leading-7 text-slate-500">
                        Field yang berstatus aktif akan ditampilkan pada halaman pendaftaran peserta.
                        Kamu dapat menentukan jenis input, pilihan jawaban, kewajiban pengisian,
                        serta urutan setiap pertanyaan.
                    </p>
                </div>
            </div>
        </section>

        {{-- Statistics --}}
        <section>
            <div class="mb-4 flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-800">
                        Ringkasan Formulir
                    </h2>
                    <p class="mt-1 text-xs text-slate-400">
                        Gambaran konfigurasi pertanyaan saat ini
                    </p>
                </div>

                <span class="hidden rounded-full border border-slate-200 bg-white px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400 sm:inline-flex">
                    Overview
                </span>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                {{-- Total Fields --}}
                <div class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-slate-200/60 sm:p-6">
                    <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-slate-100 transition duration-300 group-hover:scale-125"></div>

                    <div class="relative flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                Total Field
                            </p>
                            <div class="mt-4 flex items-baseline gap-2">
                                <span class="text-4xl font-black tracking-tight text-slate-900 tabular-nums">
                                    {{ $totalFields }}
                                </span>
                                <span class="text-xs font-medium text-slate-400">
                                    pertanyaan
                                </span>
                            </div>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-xl">
                            📋
                        </div>
                    </div>

                    <div class="relative mt-5 h-1.5 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full w-full rounded-full bg-slate-400"></div>
                    </div>

                    <p class="relative mt-3 text-xs text-slate-400">
                        Seluruh field yang telah dibuat
                    </p>
                </div>

                {{-- Active Fields --}}
                <div class="group relative overflow-hidden rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-emerald-100/70 sm:p-6">
                    <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-emerald-50 transition duration-300 group-hover:scale-125"></div>

                    <div class="relative flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                Field Aktif
                            </p>
                            <div class="mt-4 flex items-baseline gap-2">
                                <span class="text-4xl font-black tracking-tight text-emerald-700 tabular-nums">
                                    {{ $activeFields }}
                                </span>
                                <span class="text-xs font-medium text-slate-400">
                                    ditampilkan
                                </span>
                            </div>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-xl text-emerald-700">
                            ✓
                        </div>
                    </div>

                    <div class="relative mt-5 h-1.5 overflow-hidden rounded-full bg-emerald-50">
                        <div class="h-full rounded-full bg-emerald-500"
                             style="width: {{ $totalFields > 0 ? ($activeFields / $totalFields) * 100 : 0 }}%">
                        </div>
                    </div>

                    <p class="relative mt-3 text-xs text-slate-400">
                        Field yang muncul pada formulir peserta
                    </p>
                </div>

                {{-- Required Fields --}}
                <div class="group relative overflow-hidden rounded-2xl border border-amber-100 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-amber-100/70 sm:p-6">
                    <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-amber-50 transition duration-300 group-hover:scale-125"></div>

                    <div class="relative flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                Wajib Diisi
                            </p>
                            <div class="mt-4 flex items-baseline gap-2">
                                <span class="text-4xl font-black tracking-tight text-amber-600 tabular-nums">
                                    {{ $requiredFields }}
                                </span>
                                <span class="text-xs font-medium text-slate-400">
                                    field wajib
                                </span>
                            </div>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-xl font-black text-amber-600">
                            *
                        </div>
                    </div>

                    <div class="relative mt-5 h-1.5 overflow-hidden rounded-full bg-amber-50">
                        <div class="h-full rounded-full bg-amber-500"
                             style="width: {{ $activeFields > 0 ? ($requiredFields / $activeFields) * 100 : 0 }}%">
                        </div>
                    </div>

                    <p class="relative mt-3 text-xs text-slate-400">
                        Field aktif yang harus diisi peserta
                    </p>
                </div>

            </div>
        </section>

        {{-- Field Table --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

            {{-- Table Header --}}
            <div class="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <div class="flex items-start gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-lg">
                        ☷
                    </div>

                    <div>
                        <h2 class="text-base font-extrabold text-slate-900 sm:text-lg">
                            Daftar Pertanyaan
                        </h2>
                        <p class="mt-1 text-xs leading-5 text-slate-500 sm:text-sm">
                            Kelola seluruh informasi yang dibutuhkan dari peserta kompetisi.
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs font-bold text-slate-600">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        {{ $totalFields }} Field Tersimpan
                    </span>

                    <a href="{{ route('admin.competitions.fields.create', $competition) }}"
                       class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-[#0b7555] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#075d43]">
                        <span class="text-base leading-none">+</span>
                        Tambah
                    </a>
                </div>
            </div>

            @if ($fields->isNotEmpty())

                {{-- Desktop Table --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full min-w-[900px] text-left">
                        <thead>
                            <tr class="border-b border-slate-100 bg-[#f8faf9]">
                                <th class="w-20 px-6 py-4 text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">
                                    No.
                                </th>

                                <th class="px-6 py-4 text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">
                                    Informasi Field
                                </th>

                                <th class="px-6 py-4 text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">
                                    Jenis Input
                                </th>

                                <th class="px-6 py-4 text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">
                                    Ketentuan
                                </th>

                                <th class="px-6 py-4 text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">
                                    Status
                                </th>

                                <th class="px-6 py-4 text-right text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach ($fields as $field)
                                <tr class="group transition duration-200 hover:bg-emerald-50/30">

                                    <td class="px-6 py-5">
                                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-xs font-extrabold text-slate-500 transition group-hover:border-emerald-200 group-hover:text-emerald-700">
                                            {{ $loop->iteration }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-5">
                                        <p class="font-bold text-slate-800">
                                            {{ $field->label }}
                                        </p>

                                        <p class="mt-1 font-mono text-[11px] text-slate-400">
                                            {{ $field->name }}
                                        </p>

                                        @if (in_array($field->type, ['select', 'radio', 'checkbox']))
                                            <p class="mt-2 inline-flex items-center gap-1.5 text-xs font-medium text-slate-500">
                                                <span class="text-emerald-600">↳</span>
                                                {{ count($field->options ?? []) }} pilihan tersedia
                                            </p>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5">
                                        @php
                                            $typeStyles = [
                                                'text' => 'bg-sky-50 text-sky-700 border-sky-100',
                                                'textarea' => 'bg-indigo-50 text-indigo-700 border-indigo-100',
                                                'select' => 'bg-violet-50 text-violet-700 border-violet-100',
                                                'radio' => 'bg-purple-50 text-purple-700 border-purple-100',
                                                'checkbox' => 'bg-amber-50 text-amber-700 border-amber-100',
                                                'file' => 'bg-orange-50 text-orange-700 border-orange-100',
                                                'url' => 'bg-cyan-50 text-cyan-700 border-cyan-100',
                                                'email' => 'bg-pink-50 text-pink-700 border-pink-100',
                                                'number' => 'bg-teal-50 text-teal-700 border-teal-100',
                                            ];

                                            $typeClass = $typeStyles[$field->type] ?? 'bg-slate-100 text-slate-600 border-slate-200';
                                        @endphp

                                        <span class="inline-flex items-center rounded-lg border px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider {{ $typeClass }}">
                                            {{ strtoupper($field->type) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-5">
                                        @if ($field->is_required)
                                            <span class="inline-flex items-center gap-2 text-xs font-bold text-rose-600">
                                                <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                                                Wajib diisi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-400">
                                                <span class="h-2 w-2 rounded-full bg-slate-300"></span>
                                                Opsional
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5">
                                        @if ($field->is_active)
                                            <span class="inline-flex items-center gap-2 rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-emerald-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-100 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                                                <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.competitions.fields.edit', [$competition, $field]) }}"
                                               class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-bold text-slate-600 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-800">
                                                <span>✎</span>
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.competitions.fields.destroy', [$competition, $field]) }}"
                                                  method="POST"
                                                  data-confirm-delete
                                                  data-confirm-title="Hapus field?"
                                                  data-confirm-text="Field {{ $field->label }} akan dihapus dari formulir kompetisi ini."
                                                  data-confirm-button="Ya, hapus">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-rose-100 bg-white px-3.5 py-2.5 text-xs font-bold text-rose-600 transition hover:border-rose-200 hover:bg-rose-50">
                                                    <span>⌫</span>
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

                {{-- Mobile Field Cards --}}
                <div class="space-y-3 p-4 md:hidden">
                    @foreach ($fields as $field)
                        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-start gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-xs font-extrabold text-emerald-700">
                                        {{ $loop->iteration }}
                                    </span>

                                    <div class="min-w-0">
                                        <h3 class="break-words text-sm font-extrabold text-slate-800">
                                            {{ $field->label }}
                                        </h3>

                                        <p class="mt-1 break-all font-mono text-[10px] text-slate-400">
                                            {{ $field->name }}
                                        </p>
                                    </div>
                                </div>

                                @if ($field->is_active)
                                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[9px] font-extrabold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-[9px] font-extrabold text-slate-500">
                                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </div>

                            <div class="mt-4 flex flex-wrap items-center gap-2">
                                <span class="rounded-lg bg-slate-100 px-2.5 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-slate-600">
                                    {{ strtoupper($field->type) }}
                                </span>

                                @if ($field->is_required)
                                    <span class="rounded-lg bg-rose-50 px-2.5 py-1.5 text-[10px] font-bold text-rose-600">
                                        Wajib diisi
                                    </span>
                                @else
                                    <span class="rounded-lg bg-slate-50 px-2.5 py-1.5 text-[10px] font-bold text-slate-400">
                                        Opsional
                                    </span>
                                @endif

                                @if (in_array($field->type, ['select', 'radio', 'checkbox']))
                                    <span class="rounded-lg bg-violet-50 px-2.5 py-1.5 text-[10px] font-bold text-violet-700">
                                        {{ count($field->options ?? []) }} pilihan
                                    </span>
                                @endif
                            </div>

                            <div class="mt-4 flex gap-2 border-t border-slate-100 pt-4">
                                <a href="{{ route('admin.competitions.fields.edit', [$competition, $field]) }}"
                                   class="inline-flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-bold text-slate-700 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-800">
                                    ✎ Edit Field
                                </a>

                                <form action="{{ route('admin.competitions.fields.destroy', [$competition, $field]) }}"
                                      method="POST"
                                      data-confirm-delete
                                      data-confirm-title="Hapus field?"
                                      data-confirm-text="Field {{ $field->label }} akan dihapus dari formulir kompetisi ini."
                                      data-confirm-button="Ya, hapus">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="inline-flex cursor-pointer items-center justify-center rounded-xl border border-rose-100 bg-rose-50 px-4 py-2.5 text-xs font-bold text-rose-600 transition hover:bg-rose-100">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Table Footer --}}
                <div class="flex flex-col gap-2 border-t border-slate-100 bg-[#fafcfb] px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <p class="text-xs leading-5 text-slate-400">
                        Urutan pertanyaan pada formulir peserta mengikuti nilai urutan field yang telah diatur.
                    </p>

                    <span class="text-xs font-bold text-slate-500">
                        {{ $totalFields }} pertanyaan
                    </span>
                </div>

            @else

                {{-- Empty State --}}
                <div class="px-5 py-16 text-center sm:px-8 sm:py-20">
                    <div class="relative mx-auto flex h-20 w-20 items-center justify-center rounded-[26px] bg-emerald-50 text-3xl">
                        📝
                        <span class="absolute -right-1 -top-1 flex h-7 w-7 items-center justify-center rounded-full border-4 border-white bg-emerald-500 text-xs font-black text-white">
                            +
                        </span>
                    </div>

                    <h3 class="mt-6 text-xl font-black tracking-tight text-slate-900">
                        Belum Ada Pertanyaan
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-7 text-slate-500">
                        Formulir kompetisi ini belum memiliki field tambahan.
                        Mulai susun pertanyaan untuk mengumpulkan informasi
                        yang dibutuhkan dari peserta.
                    </p>

                    <a href="{{ route('admin.competitions.fields.create', $competition) }}"
                       class="mt-7 inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#0b7555] px-6 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-emerald-900/10 transition hover:-translate-y-0.5 hover:bg-[#075d43]">
                        <span class="text-lg leading-none">+</span>
                        Tambah Pertanyaan Pertama
                    </a>
                </div>

            @endif
        </section>

        {{-- Bottom Note --}}
        <div class="flex items-start gap-3 rounded-xl border border-slate-200/70 bg-white/70 px-4 py-3.5">
            <span class="mt-0.5 text-emerald-600">ⓘ</span>
            <p class="text-xs leading-6 text-slate-500">
                Pastikan setiap field memiliki label dan jenis input yang sesuai.
                Hanya field aktif yang akan ditampilkan pada formulir pendaftaran peserta.
            </p>
        </div>

    </div>
</div>
@endsection
