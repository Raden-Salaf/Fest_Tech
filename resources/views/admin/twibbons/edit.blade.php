@extends('layouts.admin')

@section('title', 'Pengaturan Twibbon - ' . $competition->name)

@section('page-heading', 'Pengaturan Twibbon')

@section('content')
@php
    // Mengambil konfigurasi Twibbon yang sudah tersimpan.
    $twibbon = $competition->twibbonTemplate;

    // Menentukan status aktif berdasarkan input sebelumnya atau data tersimpan.
    $isActive = old('is_active', $twibbon?->is_active ?? true);
@endphp

<div class="mx-auto w-full max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">

    {{-- Header halaman --}}
    <section class="relative overflow-hidden rounded-3xl bg-[#06251D] p-6 text-white shadow-xl sm:p-8">
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-emerald-400/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="relative">
            <a
                href="{{ route('admin.twibbons.index') }}"
                class="mb-6 inline-flex cursor-pointer items-center gap-2 rounded-xl border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold text-emerald-100 transition hover:bg-white/20"
            >
                <span aria-hidden="true">←</span>
                Kembali ke Manajemen Twibbon
            </a>

            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-400/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-200">
                        <span>🎨</span>
                        Konfigurasi Twibbon
                    </div>

                    <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                        {{ $twibbon ? 'Perbarui Twibbon' : 'Buat Twibbon Baru' }}
                    </h2>

                    <p class="mt-2 max-w-2xl text-sm leading-6 text-emerald-100/75">
                        Kelola template, caption, dan status publikasi Twibbon untuk kompetisi ini.
                    </p>
                </div>

                <div class="shrink-0 rounded-2xl border border-white/10 bg-white/10 px-5 py-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-200">
                        Kompetisi
                    </p>
                    <p class="mt-1 max-w-xs text-lg font-bold text-white">
                        {{ $competition->name }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Informasi validasi --}}
    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5 text-rose-800 shadow-sm">
            <div class="flex items-start gap-3">
                <span class="text-xl">⚠️</span>
                <div>
                    <p class="font-bold">Periksa kembali data yang kamu masukkan.</p>
                    <ul class="mt-2 list-inside list-disc space-y-1 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form
        action="{{ route('admin.twibbons.update', $competition) }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-6"
    >
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

            {{-- Kolom utama --}}
            <div class="space-y-6 xl:col-span-2">

                {{-- Template Twibbon --}}
                <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:shadow-lg">
                    <div class="flex items-center gap-3 border-b border-blue-100 bg-gradient-to-r from-blue-50 to-cyan-50 px-6 py-5">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-100 text-xl text-blue-700">
                            🖼️
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800">Template Twibbon</h3>
                            <p class="text-xs text-slate-500">Unggah desain PNG transparan</p>
                        </div>
                    </div>

                    <div class="space-y-5 p-6">
                        @if ($twibbon && $twibbon->template_path)
                            <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5">
                                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <p class="text-sm font-bold text-emerald-900">Template saat ini</p>
                                        <p class="mt-1 text-xs text-emerald-700">Template yang sedang digunakan untuk kompetisi ini.</p>
                                    </div>
                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                                        Tersimpan
                                    </span>
                                </div>

                                <div class="flex min-h-64 items-center justify-center overflow-hidden rounded-2xl border border-dashed border-emerald-200 bg-white p-4">
                                    <img
                                        src="{{ asset('storage/' . $twibbon->template_path) }}"
                                        alt="Template Twibbon {{ $competition->name }}"
                                        class="max-h-96 max-w-full object-contain"
                                    >
                                </div>
                            </div>
                        @endif

                        <div>
                            <label for="template" class="mb-2 block text-sm font-bold text-slate-700">
                                {{ $twibbon ? 'Ganti Template (Opsional)' : 'Upload Template' }}
                                @if (!$twibbon)
                                    <span class="text-rose-500">*</span>
                                @endif
                            </label>

                            <label
                                for="template"
                                class="group flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-blue-200 bg-blue-50/50 px-5 py-9 text-center transition hover:border-blue-400 hover:bg-blue-50"
                            >
                                <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-2xl transition group-hover:scale-110">
                                    📁
                                </div>

                                <p class="font-bold text-slate-800">
                                    Klik untuk memilih file PNG
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Format PNG transparan, ukuran maksimal 5 MB
                                </p>

                                <span class="mt-4 rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white shadow-sm transition group-hover:bg-blue-700">
                                    Pilih File
                                </span>
                            </label>

                            <input
                                type="file"
                                name="template"
                                id="template"
                                accept=".png,image/png"
                                class="sr-only"
                                {{ !$twibbon ? 'required' : '' }}
                            >

                            @error('template')
                                <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                            @enderror

                            <p id="template-file-name" class="mt-3 text-xs font-medium text-slate-500">
                                Belum ada file baru dipilih.
                            </p>
                        </div>

                        {{-- Preview template baru --}}
                        <div id="template-preview-wrapper" class="hidden rounded-2xl border border-blue-200 bg-blue-50/50 p-5">
                            <div class="mb-3 flex items-center justify-between gap-3">
                                <p class="text-sm font-bold text-blue-900">Preview template baru</p>
                                <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-bold text-blue-700">
                                    Preview
                                </span>
                            </div>

                            <div class="flex min-h-64 items-center justify-center overflow-hidden rounded-2xl border border-dashed border-blue-200 bg-white p-4">
                                <img
                                    id="template-preview"
                                    src=""
                                    alt="Preview template Twibbon baru"
                                    class="max-h-96 max-w-full object-contain"
                                >
                            </div>
                        </div>

                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                            <p class="text-sm font-bold text-amber-900">Catatan desain</p>
                            <p class="mt-1 text-xs leading-5 text-amber-800">
                                Gunakan file PNG dengan area transparan sebagai tempat foto peserta.
                                Pastikan desain tidak menutupi seluruh area foto agar hasil Twibbon dapat digunakan dengan baik.
                            </p>
                        </div>
                    </div>
                </section>

                {{-- Caption --}}
                <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:shadow-lg">
                    <div class="flex items-center gap-3 border-b border-violet-100 bg-gradient-to-r from-violet-50 to-fuchsia-50 px-6 py-5">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-violet-100 text-xl">
                            💬
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800">Caption dan Broadcast</h3>
                            <p class="text-xs text-slate-500">Pesan yang dapat disalin oleh peserta</p>
                        </div>
                    </div>

                    <div class="p-6">
                        <label for="caption" class="mb-2 block text-sm font-bold text-slate-700">
                            Teks Caption
                        </label>

                        <textarea
                            name="caption"
                            id="caption"
                            rows="9"
                            placeholder="Tuliskan caption atau pesan broadcast untuk peserta..."
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-6 text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:bg-white focus:ring-4 focus:ring-violet-100"
                        >{{ old('caption', $twibbon?->caption) }}</textarea>

                        @error('caption')
                            <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs text-slate-500">
                            Caption ini nantinya ditampilkan pada halaman Twibbon peserta dan dapat disalin.
                        </p>
                    </div>
                </section>
            </div>

            {{-- Kolom pengaturan --}}
            <div class="space-y-6">

                {{-- Status Twibbon --}}
                <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:shadow-lg">
                    <div class="flex items-center gap-3 border-b border-emerald-100 bg-gradient-to-r from-emerald-50 to-teal-50 px-5 py-5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-xl">
                            ⚙️
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800">Status Publikasi</h3>
                            <p class="text-xs text-slate-500">Atur ketersediaan Twibbon</p>
                        </div>
                    </div>

                    <div class="space-y-4 p-5">
                        <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 transition hover:bg-emerald-50">
                            <input
                                type="radio"
                                name="is_active"
                                value="1"
                                class="mt-1 h-4 w-4 cursor-pointer accent-emerald-600"
                                {{ (string) $isActive === '1' || $isActive === true ? 'checked' : '' }}
                            >
                            <span>
                                <span class="block text-sm font-bold text-emerald-900">Aktif</span>
                                <span class="mt-1 block text-xs leading-5 text-emerald-700">
                                    Twibbon tersedia untuk peserta yang memenuhi syarat.
                                </span>
                            </span>
                        </label>

                        <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 transition hover:bg-slate-100">
                            <input
                                type="radio"
                                name="is_active"
                                value="0"
                                class="mt-1 h-4 w-4 cursor-pointer accent-slate-600"
                                {{ (string) $isActive === '0' || $isActive === false ? 'checked' : '' }}
                            >
                            <span>
                                <span class="block text-sm font-bold text-slate-800">Nonaktif</span>
                                <span class="mt-1 block text-xs leading-5 text-slate-500">
                                    Twibbon disembunyikan sementara dari peserta.
                                </span>
                            </span>
                        </label>

                        @error('is_active')
                            <p class="text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- Ringkasan kompetisi --}}
                <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-amber-100 bg-gradient-to-r from-amber-50 to-orange-50 px-5 py-4">
                        <h3 class="font-bold text-slate-800">Informasi Kompetisi</h3>
                    </div>

                    <div class="space-y-3 p-5">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Nama Kompetisi
                            </p>
                            <p class="mt-1 text-sm font-bold text-slate-800">
                                {{ $competition->name }}
                            </p>
                        </div>

                        <div class="border-t border-slate-100 pt-3">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Konfigurasi Twibbon
                            </p>
                            <p class="mt-1 text-sm font-bold {{ $twibbon ? 'text-emerald-700' : 'text-amber-700' }}">
                                {{ $twibbon ? 'Sudah dibuat' : 'Belum dibuat' }}
                            </p>
                        </div>
                    </div>
                </section>

                {{-- Panduan --}}
                <section class="rounded-3xl border border-cyan-200 bg-gradient-to-br from-cyan-50 to-blue-50 p-5 shadow-sm">
                    <div class="flex items-center gap-2">
                        <span class="text-xl">💡</span>
                        <h3 class="font-bold text-cyan-950">Informasi</h3>
                    </div>

                    <ul class="mt-3 space-y-2 text-xs leading-5 text-cyan-900">
                        <li>• Satu kompetisi hanya memiliki satu konfigurasi Twibbon.</li>
                        <li>• Template dapat diganti kapan saja.</li>
                        <li>• Caption dapat diperbarui tanpa mengunggah template baru.</li>
                        <li>• Peserta yang dapat menggunakan Twibbon akan dibatasi berdasarkan status pendaftaran.</li>
                    </ul>
                </section>
            </div>
        </div>

        {{-- Tombol aksi --}}
        <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
            <a
                href="{{ route('admin.twibbons.index') }}"
                class="inline-flex min-h-12 cursor-pointer items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-50"
            >
                Batal
            </a>

            <button
                type="submit"
                class="inline-flex min-h-12 cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-600 px-7 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:-translate-y-0.5 hover:bg-emerald-700 hover:shadow-emerald-600/30"
            >
                <span>💾</span>
                {{ $twibbon ? 'Simpan Perubahan' : 'Buat Konfigurasi Twibbon' }}
            </button>
        </div>
    </form>
</div>

{{-- Preview file PNG sebelum disimpan --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('template');
        const fileName = document.getElementById('template-file-name');
        const previewWrapper = document.getElementById('template-preview-wrapper');
        const previewImage = document.getElementById('template-preview');

        // Menyimpan URL preview agar dapat dibersihkan ketika file diganti.
        let previewUrl = null;

        if (!input || !fileName || !previewWrapper || !previewImage) {
            return;
        }

        input.addEventListener('change', function () {
            const file = input.files[0];

            if (!file) {
                fileName.textContent = 'Belum ada file baru dipilih.';
                previewWrapper.classList.add('hidden');

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }

                return;
            }

            // Menampilkan nama file yang dipilih.
            fileName.textContent = 'File dipilih: ' + file.name;

            // Pastikan preview lama tidak tertinggal di memori.
            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            // Membuat preview lokal tanpa mengunggah file ke server.
            previewUrl = URL.createObjectURL(file);
            previewImage.src = previewUrl;
            previewWrapper.classList.remove('hidden');
        });
    });
</script>
@endsection
