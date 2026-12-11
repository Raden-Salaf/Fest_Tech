@extends('layouts.admin')

@section('title', 'Atur PJ Kompetisi')

@section('content')
@php
    // Tentukan sumber PJ berdasarkan penugasan yang sudah tersimpan.
    $currentSource = $competition->personInCharge
        ? ($competition->personInCharge->committee_member_id ? 'committee' : 'manual')
        : 'committee';

    // Pertahankan pilihan lama apabila validasi sebelumnya gagal.
    $selectedSource = old('source', $currentSource);
    $selectedMember = old(
        'committee_member_id',
        $competition->personInCharge?->committee_member_id
    );
@endphp

<div class="mx-auto w-full max-w-7xl space-y-7 px-5 py-6 sm:px-7 sm:py-8 lg:px-9 xl:px-10">

    {{-- Header halaman --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#06251D] via-[#0B3D30] to-[#08745A] p-6 text-white shadow-xl shadow-emerald-950/10 sm:p-8">
        {{-- Dekorasi latar --}}
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 right-1/4 h-52 w-52 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="relative z-10">
            <a
                href="{{ route('admin.person-in-charges.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-emerald-200 transition hover:text-white"
            >
                <span aria-hidden="true">←</span>
                Kembali ke Manajemen PJ
            </a>

            <div class="mt-7 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-white/10 px-3 py-1.5 text-xs font-semibold tracking-wide text-emerald-100">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        MANAJEMEN PENANGGUNG JAWAB
                    </div>

                    <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl lg:text-4xl">
                        {{ $competition->personInCharge ? 'Ubah Penanggung Jawab' : 'Tetapkan Penanggung Jawab' }}
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-emerald-100/80 sm:text-base">
                        Kelola penanggung jawab kompetisi, pilih anggota panitia atau daftarkan PJ eksternal, dan simpan riwayat penugasannya.
                    </p>
                </div>

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white/15 bg-white/10 text-2xl shadow-inner backdrop-blur-sm">
                    🎯
                </div>
            </div>
        </div>
    </div>

    {{-- Informasi kompetisi --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
        <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white px-6 py-5 sm:px-8">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-xl text-blue-700">
                    🏆
                </div>

                <div>
                    <h2 class="font-extrabold text-slate-900">
                        Informasi Kompetisi
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Kompetisi yang sedang dikelola penanggung jawabnya.
                    </p>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400">
                    Nama Kompetisi
                </p>

                <h2 class="mt-2 text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">
                    {{ $competition->name }}
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    {{ $competition->slug }}
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                @php
                    $competitionStatusClasses = [
                        'upcoming' => 'border-blue-200 bg-blue-50 text-blue-700',
                        'open' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                        'ongoing' => 'border-amber-200 bg-amber-50 text-amber-700',
                        'finished' => 'border-slate-200 bg-slate-100 text-slate-600',
                    ];
                @endphp

                <span class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-bold {{ $competitionStatusClasses[$competition->status] ?? 'border-slate-200 bg-slate-100 text-slate-600' }}">
                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                    {{ ucfirst($competition->status) }}
                </span>

                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Kompetisi Aktif
                </span>
            </div>
        </div>
    </section>

    {{-- Error validasi --}}
    @if ($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-700 shadow-sm">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-100 font-bold">
                    !
                </span>

                <div>
                    <p class="font-bold">Penugasan belum dapat disimpan.</p>
                    <p class="mt-1 text-red-600">
                        Periksa kembali beberapa bagian berikut:
                    </p>

                    <ul class="mt-3 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- Form penugasan PJ --}}
    <form
        action="{{ route('admin.person-in-charges.update', $competition) }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-7"
    >
        @csrf
        @method('PUT')

        {{-- Informasi penanggung jawab --}}
        <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white px-6 py-5 sm:px-8">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-xl text-emerald-700">
                        👤
                    </div>

                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold tracking-widest text-emerald-700">01</span>
                            <h2 class="text-base font-extrabold text-slate-900 sm:text-lg">
                                Informasi Penanggung Jawab
                            </h2>
                        </div>

                        <p class="mt-1 text-sm text-slate-500">
                            Tentukan sumber data PJ yang akan ditugaskan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-7 p-6 sm:p-8">

                {{-- Pilihan sumber PJ --}}
                <div>
                    <label class="mb-3 block text-sm font-bold text-slate-700">
                        Sumber Penanggung Jawab
                    </label>

                    <div class="grid gap-4 sm:grid-cols-2">

                        {{-- Anggota panitia --}}
                        <label class="source-option group relative flex cursor-pointer items-start gap-4 rounded-2xl border border-slate-200 bg-slate-50/60 p-5 transition duration-200 hover:border-emerald-300 hover:bg-emerald-50/40">
                            <input
                                type="radio"
                                name="source"
                                value="committee"
                                class="source-radio mt-1 h-4 w-4 shrink-0 cursor-pointer accent-emerald-600"
                                {{ $selectedSource === 'committee' ? 'checked' : '' }}
                            >

                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-xl text-emerald-700 transition group-hover:scale-105">
                                👥
                            </span>

                            <span class="min-w-0">
                                <span class="block text-sm font-extrabold text-slate-800">
                                    Anggota Panitia
                                </span>

                                <span class="mt-1 block text-xs leading-relaxed text-slate-500">
                                    Pilih anggota yang sudah terdaftar dalam Manajemen Panitia.
                                </span>

                                <span class="mt-3 inline-flex items-center gap-1 text-xs font-bold text-emerald-700">
                                    Pilih dari daftar panitia
                                    <span aria-hidden="true">→</span>
                                </span>
                            </span>
                        </label>

                        {{-- PJ eksternal --}}
                        <label class="source-option group relative flex cursor-pointer items-start gap-4 rounded-2xl border border-slate-200 bg-slate-50/60 p-5 transition duration-200 hover:border-purple-300 hover:bg-purple-50/40">
                            <input
                                type="radio"
                                name="source"
                                value="manual"
                                class="source-radio mt-1 h-4 w-4 shrink-0 cursor-pointer accent-purple-600"
                                {{ $selectedSource === 'manual' ? 'checked' : '' }}
                            >

                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-purple-100 text-xl text-purple-700 transition group-hover:scale-105">
                                ✍️
                            </span>

                            <span class="min-w-0">
                                <span class="block text-sm font-extrabold text-slate-800">
                                    PJ Eksternal / Manual
                                </span>

                                <span class="mt-1 block text-xs leading-relaxed text-slate-500">
                                    Masukkan identitas PJ yang tidak terdaftar sebagai anggota panitia.
                                </span>

                                <span class="mt-3 inline-flex items-center gap-1 text-xs font-bold text-purple-700">
                                    Isi data secara manual
                                    <span aria-hidden="true">→</span>
                                </span>
                            </span>
                        </label>
                    </div>
                </div>

                {{-- Bagian pilihan anggota panitia --}}
                <div id="committee-section" class="space-y-5 rounded-2xl border border-emerald-100 bg-emerald-50/30 p-5 sm:p-6">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-lg">
                            👥
                        </div>

                        <div>
                            <h3 class="font-extrabold text-slate-800">
                                Pilih Anggota Panitia
                            </h3>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                Pilih salah satu anggota panitia aktif untuk menjadi penanggung jawab kompetisi.
                            </p>
                        </div>
                    </div>

                    <div>
                        <label for="committee_member_id" class="mb-2 block text-sm font-bold text-slate-700">
                            Anggota Panitia <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="committee_member_id"
                            id="committee_member_id"
                            class="w-full cursor-pointer rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-800 outline-none transition hover:border-emerald-300 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                        >
                            <option value="">-- Pilih anggota panitia --</option>

                            @foreach ($committeeMembers as $member)
                                <option
                                    value="{{ $member->id }}"
                                    {{ (string) $selectedMember === (string) $member->id ? 'selected' : '' }}
                                >
                                    {{ $member->name }}
                                    {{ $member->position ? ' - '.$member->position : '' }}
                                    {{ $member->division ? ' ('.$member->division.')' : '' }}
                                </option>
                            @endforeach
                        </select>

                        <p class="mt-2 text-xs text-slate-500">
                            Hanya anggota panitia berstatus aktif yang tersedia dalam daftar.
                        </p>
                    </div>

                    @if ($committeeMembers->isEmpty())
                        <div class="flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                            <span class="text-lg">⚠️</span>
                            <div>
                                <p class="font-bold">Belum ada anggota panitia aktif.</p>
                                <p class="mt-1 text-xs leading-relaxed">
                                    Tambahkan anggota melalui menu Manajemen Panitia terlebih dahulu.
                                </p>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Bagian input PJ eksternal --}}
                <div id="manual-section" class="hidden space-y-6 rounded-2xl border border-purple-100 bg-purple-50/30 p-5 sm:p-6">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-purple-100 text-lg">
                            ✍️
                        </div>

                        <div>
                            <h3 class="font-extrabold text-slate-800">
                                Informasi PJ Eksternal
                            </h3>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                Isi identitas penanggung jawab yang berasal dari luar anggota panitia.
                            </p>
                        </div>
                    </div>

                    <div class="grid gap-x-6 gap-y-5 sm:grid-cols-2">

                        {{-- Nama --}}
                        <div class="sm:col-span-2">
                            <label for="name" class="mb-2 block text-sm font-bold text-slate-700">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name', $competition->personInCharge?->name) }}"
                                placeholder="Masukkan nama lengkap PJ"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-purple-300 focus:border-purple-500 focus:ring-4 focus:ring-purple-500/10"
                            >
                        </div>

                        {{-- Jabatan --}}
                        <div>
                            <label for="position" class="mb-2 block text-sm font-bold text-slate-700">
                                Jabatan / Posisi
                            </label>

                            <input
                                type="text"
                                name="position"
                                id="position"
                                value="{{ old('position', $competition->personInCharge?->position) }}"
                                placeholder="Contoh: Koordinator Web Development"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-purple-300 focus:border-purple-500 focus:ring-4 focus:ring-purple-500/10"
                            >
                        </div>

                        {{-- Institusi --}}
                        <div>
                            <label for="institution" class="mb-2 block text-sm font-bold text-slate-700">
                                Institusi
                            </label>

                            <input
                                type="text"
                                name="institution"
                                id="institution"
                                value="{{ old('institution', $competition->personInCharge?->institution) }}"
                                placeholder="Contoh: UNUSIA"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-purple-300 focus:border-purple-500 focus:ring-4 focus:ring-purple-500/10"
                            >
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="mb-2 block text-sm font-bold text-slate-700">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email', $competition->personInCharge?->email) }}"
                                placeholder="nama@email.com"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-purple-300 focus:border-purple-500 focus:ring-4 focus:ring-purple-500/10"
                            >
                        </div>

                        {{-- Nomor telepon --}}
                        <div>
                            <label for="phone" class="mb-2 block text-sm font-bold text-slate-700">
                                Nomor Telepon
                            </label>

                            <input
                                type="text"
                                name="phone"
                                id="phone"
                                value="{{ old('phone', $competition->personInCharge?->phone) }}"
                                placeholder="08xxxxxxxxxx"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-purple-300 focus:border-purple-500 focus:ring-4 focus:ring-purple-500/10"
                            >
                        </div>

                        {{-- Bio --}}
                        <div class="sm:col-span-2">
                            <label for="bio" class="mb-2 block text-sm font-bold text-slate-700">
                                Deskripsi Singkat
                            </label>

                            <textarea
                                name="bio"
                                id="bio"
                                rows="4"
                                placeholder="Informasi singkat mengenai PJ..."
                                class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm leading-relaxed text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-purple-300 focus:border-purple-500 focus:ring-4 focus:ring-purple-500/10"
                            >{{ old('bio', $competition->personInCharge?->bio) }}</textarea>
                        </div>

                        {{-- Foto --}}
                        <div class="sm:col-span-2">
                            <label for="photo" class="mb-2 block text-sm font-bold text-slate-700">
                                Foto PJ
                            </label>

                            @if ($competition->personInCharge?->photo)
                                <div class="mb-4 flex flex-wrap items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4">
                                    <img
                                        src="{{ asset('storage/'.$competition->personInCharge->photo) }}"
                                        alt="Foto PJ saat ini"
                                        class="h-24 w-24 rounded-xl border border-slate-200 object-cover shadow-sm"
                                    >

                                    <div>
                                        <p class="text-sm font-bold text-slate-700">
                                            Foto Saat Ini
                                        </p>
                                        <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                            Unggah foto baru jika ingin menggantinya.
                                        </p>
                                    </div>
                                </div>
                            @endif

                            <input
                                type="file"
                                name="photo"
                                id="photo"
                                accept="image/jpeg,image/png,image/webp"
                                class="block w-full cursor-pointer rounded-xl border border-slate-200 bg-white text-sm text-slate-600 transition file:mr-4 file:cursor-pointer file:border-0 file:bg-purple-100 file:px-5 file:py-3.5 file:font-bold file:text-purple-800 hover:border-purple-300 hover:file:bg-purple-200"
                            >

                            <p class="mt-2 text-xs text-slate-500">
                                Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Alasan perubahan PJ --}}
        <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white px-6 py-5 sm:px-8">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-xl text-amber-700">
                        📝
                    </div>

                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold tracking-widest text-amber-700">02</span>
                            <h2 class="text-base font-extrabold text-slate-900 sm:text-lg">
                                Catatan Penugasan
                            </h2>
                        </div>

                        <p class="mt-1 text-sm text-slate-500">
                            Dokumentasikan alasan penetapan atau pergantian penanggung jawab.
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                <label for="reason" class="mb-2 block text-sm font-bold text-slate-700">
                    Alasan Penetapan / Perubahan <span class="text-red-500">*</span>
                </label>

                <textarea
                    name="reason"
                    id="reason"
                    rows="4"
                    required
                    placeholder="Contoh: Penetapan PJ awal kompetisi atau pergantian PJ karena perubahan struktur panitia."
                    class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm leading-relaxed text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                >{{ old('reason') }}</textarea>

                <div class="mt-3 flex items-start gap-2 text-xs leading-relaxed text-slate-500">
                    <span class="text-amber-500">ℹ</span>
                    <p>
                        Catatan ini akan disimpan sebagai bagian dari riwayat penugasan PJ dan dapat dilihat kembali oleh administrator.
                    </p>
                </div>
            </div>
        </section>

        {{-- Tombol aksi --}}
        <div class="flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-5">
            <a
                href="{{ route('admin.person-in-charges.index') }}"
                class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-800"
            >
                <span aria-hidden="true">←</span>
                Batal
            </a>

            <button
                type="submit"
                class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-emerald-600 px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-900/15 transition hover:-translate-y-0.5 hover:from-emerald-800 hover:to-emerald-700 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-emerald-500/20"
            >
                <span aria-hidden="true">✓</span>
                Simpan Penugasan PJ
            </button>
        </div>
    </form>

    {{-- Riwayat pergantian PJ --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
        <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white px-6 py-5 sm:px-8">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-indigo-100 text-xl text-indigo-700">
                    🕘
                </div>

                <div>
                    <h2 class="text-base font-extrabold text-slate-900 sm:text-lg">
                        Riwayat Penugasan PJ
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Rekam jejak perubahan penanggung jawab kompetisi ini.
                    </p>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            @forelse ($competition->personInChargeHistories as $history)
                <div class="relative border-l-2 border-emerald-200 pb-8 pl-7 last:border-transparent last:pb-0">

                    {{-- Titik timeline --}}
                    <div class="absolute -left-[9px] top-0 flex h-4 w-4 items-center justify-center rounded-full border-2 border-white bg-emerald-500 shadow-sm ring-4 ring-emerald-50"></div>

                    <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-5 transition hover:border-emerald-100 hover:bg-emerald-50/30">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wide text-emerald-700">
                                    Penanggung Jawab Baru
                                </span>

                                <h3 class="mt-3 text-base font-extrabold text-slate-900">
                                    {{ $history->new_name }}
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    {{ $history->new_position ?: 'Jabatan tidak dicantumkan' }}
                                </p>
                            </div>

                            <div class="inline-flex w-fit items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-500">
                                <span>🕒</span>
                                {{ $history->changed_at?->format('d M Y, H:i') }}
                            </div>
                        </div>

                        {{-- PJ sebelumnya --}}
                        <div class="mt-5 rounded-xl border border-slate-200 bg-white p-4">
                            <p class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400">
                                Penanggung Jawab Sebelumnya
                            </p>

                            @if ($history->previous_name)
                                <p class="mt-2 text-sm font-bold text-slate-700">
                                    {{ $history->previous_name }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $history->previous_position ?: 'Jabatan tidak dicantumkan' }}
                                </p>
                            @else
                                <p class="mt-2 text-sm font-semibold text-slate-500">
                                    Penetapan PJ pertama.
                                </p>
                            @endif
                        </div>

                        {{-- Alasan perubahan --}}
                        @if ($history->reason)
                            <div class="mt-4 rounded-xl border border-amber-100 bg-amber-50/70 p-4">
                                <p class="text-[10px] font-extrabold uppercase tracking-widest text-amber-700">
                                    Alasan Perubahan
                                </p>

                                <p class="mt-2 text-sm leading-relaxed text-slate-700">
                                    {{ $history->reason }}
                                </p>
                            </div>
                        @endif

                        {{-- Pengguna yang melakukan perubahan --}}
                        <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-indigo-100 text-indigo-700">
                                👤
                            </span>

                            <span>
                                Dicatat oleh:
                                <strong class="font-bold text-slate-700">
                                    {{ $history->changedBy?->name ?? 'Sistem / pengguna tidak tersedia' }}
                                </strong>
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/70 px-5 py-12 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-100 text-3xl">
                        🕘
                    </div>

                    <p class="mt-4 font-bold text-slate-700">
                        Belum Ada Riwayat Penugasan
                    </p>

                    <p class="mx-auto mt-1 max-w-md text-sm leading-relaxed text-slate-400">
                        Riwayat akan otomatis muncul setelah penetapan atau pergantian PJ berhasil disimpan.
                    </p>
                </div>
            @endforelse
        </div>
    </section>
</div>

{{-- JavaScript untuk pilihan sumber PJ --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sourceRadios = document.querySelectorAll('input[name="source"]');
        const committeeSection = document.getElementById('committee-section');
        const manualSection = document.getElementById('manual-section');

        const committeeSelect = document.getElementById('committee_member_id');
        const manualName = document.getElementById('name');

        // Perbarui tampilan berdasarkan sumber PJ yang dipilih.
        function togglePersonSource() {
            const selectedSource = document.querySelector(
                'input[name="source"]:checked'
            )?.value;

            const isCommittee = selectedSource === 'committee';
            const isManual = selectedSource === 'manual';

            committeeSection.classList.toggle('hidden', !isCommittee);
            manualSection.classList.toggle('hidden', !isManual);

            // Required mengikuti bagian form yang sedang digunakan.
            if (committeeSelect) {
                committeeSelect.required = isCommittee;
            }

            if (manualName) {
                manualName.required = isManual;
            }

            // Tandai pilihan sumber yang sedang aktif.
            sourceRadios.forEach(function (radio) {
                const option = radio.closest('.source-option');

                if (!option) {
                    return;
                }

                option.classList.toggle('border-emerald-400', radio.value === 'committee' && radio.checked);
                option.classList.toggle('bg-emerald-50/70', radio.value === 'committee' && radio.checked);
                option.classList.toggle('ring-2', radio.checked);
                option.classList.toggle('ring-emerald-100', radio.value === 'committee' && radio.checked);

                option.classList.toggle('border-purple-400', radio.value === 'manual' && radio.checked);
                option.classList.toggle('bg-purple-50/70', radio.value === 'manual' && radio.checked);
                option.classList.toggle('ring-purple-100', radio.value === 'manual' && radio.checked);
            });
        }

        // Dengarkan perubahan pilihan sumber PJ.
        sourceRadios.forEach(function (radio) {
            radio.addEventListener('change', togglePersonSource);
        });

        // Atur tampilan awal berdasarkan data yang tersimpan atau old input.
        togglePersonSource();
    });
</script>

{{-- Animasi timeline --}}
<style>
    @keyframes pj-timeline-enter {
        from {
            opacity: 0;
            transform: translateY(12px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .source-option {
        transition:
            border-color 200ms ease,
            background-color 200ms ease,
            box-shadow 200ms ease,
            transform 200ms ease;
    }

    .source-option:has(.source-radio:checked) {
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.08);
    }

    @media (prefers-reduced-motion: no-preference) {
        .source-option:hover {
            transform: translateY(-2px);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .source-option {
            transition: none;
        }
    }
</style>
@endsection
