
@extends('layouts.admin')

@section('title', 'Tambah Juri')

@section('content')
{{-- Wrapper utama dengan jarak konsisten dari sidebar. --}}
<div class="mx-auto w-full max-w-[1600px] space-y-7 px-5 py-6 sm:px-7 lg:px-9 xl:px-10">

    {{-- Header halaman --}}
    <section class="relative isolate overflow-hidden rounded-3xl bg-[#06251D] px-5 py-7 shadow-xl shadow-emerald-950/10 sm:px-8 sm:py-9 lg:px-10">
        {{-- Dekorasi background --}}
        <div class="pointer-events-none absolute -right-16 -top-24 -z-10 h-72 w-72 rounded-full bg-emerald-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 left-1/3 -z-10 h-64 w-64 rounded-full bg-cyan-500/10 blur-3xl"></div>

        <div class="relative">
            <a
                href="{{ route('admin.judges.index') }}"
                class="inline-flex items-center gap-2 rounded-lg text-sm font-semibold text-emerald-200 transition hover:text-white"
            >
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Manajemen Juri
            </a>

            <div class="mt-6 max-w-2xl">
                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-emerald-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    FEST.TECH Administration
                </div>

                <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl lg:text-4xl">
                    Tambah Juri
                </h1>

                <p class="mt-2 text-sm leading-6 text-emerald-100/70 sm:text-base">
                    Daftarkan profil profesional juri dan atur penugasannya pada kompetisi Festival Teknologi.
                </p>
            </div>

            <div class="mt-7 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-white/10 pt-5 text-xs text-emerald-100/60">
                <span class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 text-emerald-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10a4 4 0 010-8m4 18v-2a4 4 0 00-3-3.87M9 11a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                    Profil profesional
                </span>

                <span class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 text-emerald-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 3a11.955 11.955 0 01-8.618 2.984A12.003 12.003 0 003 9c0 5.591 3.824 10.29 9 11.622C17.176 19.29 21 14.591 21 9c0-1.042-.133-2.053-.382-3.016z" />
                    </svg>
                    Pengaturan penugasan
                </span>
            </div>
        </div>
    </section>

    {{-- Error validasi --}}
    @if ($errors->any())
        <div class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800 shadow-sm">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
            </svg>

            <div>
                <p class="font-bold">Periksa kembali data yang kamu masukkan.</p>

                <ul class="mt-2 list-inside list-disc space-y-1 text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form
        action="{{ route('admin.judges.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-6"
    >
        @csrf

        {{-- Informasi utama juri --}}
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="flex items-start gap-4 border-b border-gray-100 px-5 py-5 sm:px-7">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10a4 4 0 010-8m4 18v-2a4 4 0 00-3-3.87M9 11a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                </div>

                <div>
                    <h2 class="font-bold text-gray-900">Informasi Juri</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Masukkan identitas dan informasi profesional juri.
                    </p>
                </div>
            </div>

            <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-7">

                {{-- Nama juri --}}
                <div class="sm:col-span-2">
                    <label for="name" class="mb-2 block text-sm font-semibold text-gray-700">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        maxlength="255"
                        placeholder="Contoh: Bagong"
                        class="min-h-12 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                    >
                </div>

                {{-- Jabatan --}}
                <div>
                    <label for="position" class="mb-2 block text-sm font-semibold text-gray-700">
                        Jabatan / Profesi
                    </label>

                    <input
                        type="text"
                        id="position"
                        name="position"
                        value="{{ old('position') }}"
                        maxlength="255"
                        placeholder="Contoh: Senior Web Developer"
                        class="min-h-12 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                    >
                </div>

                {{-- Institusi --}}
                <div>
                    <label for="institution" class="mb-2 block text-sm font-semibold text-gray-700">
                        Institusi / Perusahaan
                    </label>

                    <input
                        type="text"
                        id="institution"
                        name="institution"
                        value="{{ old('institution') }}"
                        maxlength="255"
                        placeholder="Contoh: PT Teknologi Indonesia"
                        class="min-h-12 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                    >
                </div>

                {{-- Keahlian --}}
                <div class="sm:col-span-2">
                    <label for="expertise" class="mb-2 block text-sm font-semibold text-gray-700">
                        Bidang Keahlian
                    </label>

                    <input
                        type="text"
                        id="expertise"
                        name="expertise"
                        value="{{ old('expertise') }}"
                        maxlength="255"
                        placeholder="Contoh: Web Development, UI/UX Design"
                        class="min-h-12 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                    >
                </div>

                {{-- Biografi --}}
                <div class="sm:col-span-2">
                    <label for="bio" class="mb-2 block text-sm font-semibold text-gray-700">
                        Biografi
                    </label>

                    <textarea
                        id="bio"
                        name="bio"
                        rows="5"
                        placeholder="Tuliskan pengalaman, latar belakang, atau profil singkat juri..."
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                    >{{ old('bio') }}</textarea>
                </div>

                {{-- Foto --}}
                <div class="sm:col-span-2">
                    <label for="photo" class="mb-2 block text-sm font-semibold text-gray-700">
                        Foto Juri
                    </label>

                    <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-4 transition hover:border-emerald-400">
                        <input
                            type="file"
                            id="photo"
                            name="photo"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="block w-full cursor-pointer text-sm text-gray-600 file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-100 file:px-4 file:py-2.5 file:text-sm file:font-bold file:text-emerald-800 transition hover:file:bg-emerald-200"
                        >

                        <p class="mt-3 flex items-center gap-2 text-xs text-gray-500">
                            <svg class="h-4 w-4 shrink-0 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        </p>
                    </div>
                </div>

            </div>
        </section>

        {{-- Penugasan kompetisi --}}
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="flex items-start gap-4 border-b border-gray-100 px-5 py-5 sm:px-7">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                    </svg>
                </div>

                <div>
                    <h2 class="font-bold text-gray-900">Penugasan Kompetisi</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Pilih satu atau beberapa kompetisi yang akan dinilai oleh juri ini.
                    </p>
                </div>
            </div>

            <div class="p-5 sm:p-7">
                @if ($competitions->isNotEmpty())
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($competitions as $competition)
                            <label
                                for="competition_{{ $competition->id }}"
                                class="group flex cursor-pointer items-start gap-3 rounded-xl border border-gray-200 bg-white p-4 transition duration-200 hover:border-emerald-400 hover:bg-emerald-50/50 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50"
                            >
                                <input
                                    type="checkbox"
                                    id="competition_{{ $competition->id }}"
                                    name="competitions[]"
                                    value="{{ $competition->id }}"
                                    @checked(in_array($competition->id, old('competitions', [])))
                                    class="mt-1 h-4 w-4 cursor-pointer rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                                >

                                <span class="min-w-0 flex-1">
                                    <span class="block text-sm font-bold text-gray-800 transition group-hover:text-emerald-800">
                                        {{ $competition->name }}
                                    </span>

                                    <span class="mt-1 block text-xs capitalize text-gray-500">
                                        {{ $competition->type }} · {{ $competition->status }}
                                    </span>
                                </span>

                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600 opacity-0 transition group-has-[:checked]:opacity-100" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </label>
                        @endforeach
                    </div>

                    <p class="mt-4 flex items-start gap-2 text-xs leading-5 text-gray-500">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Juri dapat ditugaskan ke beberapa kompetisi sekaligus. Kamu juga boleh tidak memilih kompetisi terlebih dahulu.
                    </p>
                @else
                    <div class="flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                        <svg class="mt-0.5 h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                        </svg>

                        <div>
                            <p class="font-bold">Belum ada kompetisi tersedia.</p>
                            <p class="mt-1 leading-5">
                                Buat kompetisi terlebih dahulu sebelum menetapkan penugasan juri.
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        {{-- Pengaturan publikasi --}}
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="flex items-start gap-4 border-b border-gray-100 px-5 py-5 sm:px-7">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-50 text-orange-700">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm10-9V7a4 4 0 00-8 0v3h8z" />
                    </svg>
                </div>

                <div>
                    <h2 class="font-bold text-gray-900">Pengaturan Tampilan</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Atur status dan urutan profil juri pada halaman publik.
                    </p>
                </div>
            </div>

            <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-7">

                {{-- Status aktif --}}
                <div>
                    <label for="is_active" class="mb-2 block text-sm font-semibold text-gray-700">
                        Status Juri <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        <select
                            id="is_active"
                            name="is_active"
                            required
                            class="min-h-12 w-full cursor-pointer appearance-none rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 pr-10 text-sm text-gray-800 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        >
                            <option value="1" @selected(old('is_active', '1') == '1')>
                                Aktif
                            </option>

                            <option value="0" @selected(old('is_active') == '0')>
                                Nonaktif
                            </option>
                        </select>

                        <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>
                    </div>
                </div>

                {{-- Urutan --}}
                <div>
                    <label for="sort_order" class="mb-2 block text-sm font-semibold text-gray-700">
                        Urutan Tampilan <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        id="sort_order"
                        name="sort_order"
                        value="{{ old('sort_order', 0) }}"
                        min="0"
                        required
                        class="min-h-12 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                    >

                    <p class="mt-2 text-xs text-gray-500">
                        Angka lebih kecil akan ditampilkan lebih dahulu.
                    </p>
                </div>

            </div>
        </section>

        {{-- Tombol aksi --}}
        <div class="flex flex-col-reverse gap-3 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p class="hidden text-xs text-gray-500 sm:block">
                Pastikan informasi juri sudah benar sebelum disimpan.
            </p>

            <div class="flex flex-col-reverse gap-3 sm:flex-row">
                <a
                    href="{{ route('admin.judges.index') }}"
                    class="inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-950/10 transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-700"
                >
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Juri
                </button>
            </div>
        </div>

    </form>
</div>
@endsection
