@extends('layouts.admin')

@section('title', 'Pengaturan Website - FEST.TECH')

@section('page-heading', 'Pengaturan Website')

@section('content')
    <main class="mx-auto w-full max-w-7xl space-y-7 px-5 py-6 sm:px-7 sm:py-8 lg:px-9 xl:px-10">

        {{-- Header halaman --}}
        <section class="relative isolate overflow-hidden rounded-3xl bg-[#06251D] p-6 text-white shadow-xl shadow-emerald-950/10 sm:p-8">
            <div class="absolute -right-16 -top-24 -z-10 h-72 w-72 rounded-full bg-emerald-400/20 blur-3xl"></div>
            <div class="absolute -bottom-24 left-1/3 -z-10 h-56 w-56 rounded-full bg-cyan-400/10 blur-3xl"></div>

            <div class="relative flex flex-col justify-between gap-6 md:flex-row md:items-center">
                <div>
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-3 py-1.5 text-xs font-semibold tracking-wide text-emerald-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        WEBSITE CONFIGURATION
                    </div>

                    <h1 class="text-2xl font-black tracking-tight sm:text-3xl">
                        Pengaturan Website
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-emerald-100/70 sm:text-base">
                        Kelola identitas navbar, footer, informasi kontak, dan media sosial website FEST.TECH secara terpisah.
                    </p>
                </div>

                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-3xl shadow-lg shadow-black/10">
                    ⚙️
                </div>
            </div>
        </section>

        {{-- Notifikasi berhasil --}}
        @if (session('success'))
            <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800 shadow-sm">
                <span class="text-xl">✓</span>
                <div>
                    <p class="font-bold">Berhasil!</p>
                    <p class="mt-0.5 text-sm">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- Notifikasi error --}}
        @if ($errors->any())
            <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800 shadow-sm">
                <div class="flex items-center gap-2 font-bold">
                    <span class="text-lg">⚠️</span>
                    Terdapat beberapa kesalahan input
                </div>

                <ul class="mt-2 list-inside list-disc space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('admin.settings.update') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-7"
        >
            @csrf
            @method('PUT')

            {{-- =====================================================
                IDENTITAS NAVBAR
                Logo UNUSIA dan Festival hanya digunakan oleh navbar.
            ====================================================== --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:shadow-md">
                <div class="flex items-center gap-4 border-b border-slate-100 bg-gradient-to-r from-emerald-50 via-white to-white px-5 py-5 sm:px-7">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-xl text-emerald-700 shadow-sm shadow-emerald-200/50">
                        🌐
                    </div>

                    <div>
                        <h2 class="font-bold text-slate-800">Identitas Navbar</h2>
                        <p class="mt-0.5 text-xs text-slate-500">
                            Identitas bagian navigasi website. Kedua logo diatur secara independen.
                        </p>
                    </div>
                </div>

                <div class="space-y-6 p-5 sm:p-7">

                    {{-- Nama dan tagline navbar --}}
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="site_name" class="mb-2 block text-sm font-semibold text-slate-700">
                                Nama Website
                            </label>

                            <input
                                type="text"
                                id="site_name"
                                name="site_name"
                                value="{{ old('site_name', $setting->site_name) }}"
                                maxlength="255"
                                placeholder="Contoh: FEST.TECH"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                            >

                            <p class="mt-1.5 text-xs text-slate-500">
                                Boleh dikosongkan jika navbar hanya ingin menampilkan dua logo.
                            </p>

                            @error('site_name')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="site_tagline" class="mb-2 block text-sm font-semibold text-slate-700">
                                Tagline Navbar
                            </label>

                            <input
                                type="text"
                                id="site_tagline"
                                name="site_tagline"
                                value="{{ old('site_tagline', $setting->site_tagline) }}"
                                maxlength="255"
                                placeholder="Contoh: Your Ideas. Your Future."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                            >

                            @error('site_tagline')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="border-t border-slate-100 pt-6">
                        <div class="mb-5">
                            <h3 class="font-bold text-slate-800">Logo Navbar</h3>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                Logo UNUSIA dan Festival memiliki kolom penyimpanan masing-masing. Mengganti salah satunya tidak akan mengubah logo lainnya.
                            </p>
                        </div>

                        <div class="grid gap-6 md:grid-cols-2">

                            {{-- Logo UNUSIA --}}
                            <div class="rounded-2xl border border-dashed border-blue-200 bg-blue-50/40 p-4">
                                <label for="logo_unusia" class="mb-3 block text-sm font-bold text-slate-800">
                                    Logo UNUSIA
                                </label>

                                <div class="flex min-h-32 items-center justify-center rounded-xl border border-slate-100 bg-white p-4">
                                    <img
                                        id="logo-unusia-preview"
                                        src="{{ $setting->logo_unusia ? asset('storage/' . $setting->logo_unusia) : asset('images/logo-unusia.png') }}"
                                        alt="Logo UNUSIA"
                                        class="max-h-24 max-w-full object-contain"
                                    >
                                </div>

                                <input
                                    type="file"
                                    id="logo_unusia"
                                    name="logo_unusia"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    class="mt-4 block w-full cursor-pointer text-xs text-slate-600 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-blue-100 file:px-3 file:py-2 file:font-semibold file:text-blue-700 hover:file:bg-blue-200"
                                >

                                <p class="mt-2 text-xs text-slate-500">
                                    Logo bawaan: <code>public/images/logo-unusia.png</code>. Maksimal 2 MB.
                                </p>

                                @error('logo_unusia')
                                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Logo Festival --}}
                            <div class="rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/40 p-4">
                                <label for="logo" class="mb-3 block text-sm font-bold text-slate-800">
                                    Logo Festival
                                </label>

                                <div class="flex min-h-32 items-center justify-center rounded-xl border border-slate-100 bg-white p-4">
                                    <img
                                        id="logo-preview"
                                        src="{{ $setting->logo ? asset('storage/' . $setting->logo) : asset('images/logo-festival.png') }}"
                                        alt="Logo Festival"
                                        class="max-h-24 max-w-full object-contain"
                                    >
                                </div>

                                <input
                                    type="file"
                                    id="logo"
                                    name="logo"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    class="mt-4 block w-full cursor-pointer text-xs text-slate-600 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-100 file:px-3 file:py-2 file:font-semibold file:text-emerald-700 hover:file:bg-emerald-200"
                                >

                                <p class="mt-2 text-xs text-slate-500">
                                    Logo bawaan: <code>public/images/logo-festival.png</code>. Maksimal 2 MB.
                                </p>

                                @error('logo')
                                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Favicon --}}
                    <div class="border-t border-slate-100 pt-6">
                        <label for="favicon" class="mb-3 block text-sm font-bold text-slate-800">
                            Favicon Website
                        </label>

                        <div class="flex flex-col gap-4 rounded-2xl border border-dashed border-violet-200 bg-violet-50/40 p-4 sm:flex-row sm:items-center">
                            <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-xl border border-slate-100 bg-white p-3">
                                <img
                                    id="favicon-preview"
                                    src="{{ $setting->favicon ? asset('storage/' . $setting->favicon) : '' }}"
                                    alt="Preview favicon"
                                    class="{{ $setting->favicon ? '' : 'hidden' }} h-16 w-16 object-contain"
                                >

                                <span
                                    id="favicon-placeholder"
                                    class="{{ $setting->favicon ? 'hidden' : '' }} text-center text-xs text-slate-400"
                                >
                                    Belum ada favicon
                                </span>
                            </div>

                            <div class="min-w-0 flex-1">
                                <input
                                    type="file"
                                    id="favicon"
                                    name="favicon"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    class="block w-full cursor-pointer text-xs text-slate-600 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-violet-100 file:px-3 file:py-2 file:font-semibold file:text-violet-700 hover:file:bg-violet-200"
                                >

                                <p class="mt-2 text-xs text-slate-500">
                                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 1 MB.
                                </p>
                            </div>
                        </div>

                        @error('favicon')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- =====================================================
                IDENTITAS FOOTER
                Tidak mengambil nama, tagline, atau logo dari navbar.
            ====================================================== --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:shadow-md">
                <div class="flex items-center gap-4 border-b border-slate-100 bg-gradient-to-r from-amber-50 via-white to-white px-5 py-5 sm:px-7">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-xl text-amber-700 shadow-sm shadow-amber-200/50">
                        📝
                    </div>

                    <div>
                        <h2 class="font-bold text-slate-800">Identitas Footer</h2>
                        <p class="mt-0.5 text-xs text-slate-500">
                            Identitas footer berdiri sendiri dan tidak mengikuti identitas navbar.
                        </p>
                    </div>
                </div>

                <div class="space-y-6 p-5 sm:p-7">

                    {{-- Preview dan upload logo footer --}}
                    <div>
                        <label for="footer_logo" class="mb-3 block text-sm font-bold text-slate-800">
                            Logo Footer
                        </label>

                        <div class="rounded-2xl border border-dashed border-amber-200 bg-amber-50/40 p-4">
                            <div class="flex min-h-32 items-center justify-center rounded-xl border border-slate-100 bg-white p-4">
                                <div
                                    id="footer-logo-fallback"
                                    class="{{ $setting->footer_logo ? 'hidden' : '' }} flex h-16 w-16 items-center justify-center rounded-2xl bg-[#06251D] text-2xl font-black text-emerald-300 shadow-lg"
                                >
                                    F.
                                </div>

                                <img
                                    id="footer-logo-preview"
                                    src="{{ $setting->footer_logo ? asset('storage/' . $setting->footer_logo) : '' }}"
                                    alt="Logo Footer"
                                    class="{{ $setting->footer_logo ? '' : 'hidden' }} max-h-24 max-w-full object-contain"
                                >
                            </div>

                            <input
                                type="file"
                                id="footer_logo"
                                name="footer_logo"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="mt-4 block w-full cursor-pointer text-xs text-slate-600 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-amber-100 file:px-3 file:py-2 file:font-semibold file:text-amber-700 hover:file:bg-amber-200"
                            >

                            <p class="mt-2 text-xs text-slate-500">
                                Jika belum mengunggah logo, footer tetap menggunakan emblem bawaan F. Maksimal 2 MB.
                            </p>
                        </div>

                        @error('footer_logo')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama dan tagline footer --}}
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="footer_brand_name" class="mb-2 block text-sm font-semibold text-slate-700">
                                Nama Brand Footer
                            </label>

                            <input
                                type="text"
                                id="footer_brand_name"
                                name="footer_brand_name"
                                value="{{ old('footer_brand_name', $setting->footer_brand_name ?? 'FEST.TECH') }}"
                                maxlength="255"
                                placeholder="FEST.TECH"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-amber-500 focus:bg-white focus:ring-4 focus:ring-amber-500/10"
                            >

                            @error('footer_brand_name')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="footer_brand_tagline" class="mb-2 block text-sm font-semibold text-slate-700">
                                Tagline Footer
                            </label>

                            <input
                                type="text"
                                id="footer_brand_tagline"
                                name="footer_brand_tagline"
                                value="{{ old('footer_brand_tagline', $setting->footer_brand_tagline ?? 'Festival Teknologi UNUSIA') }}"
                                maxlength="255"
                                placeholder="Festival Teknologi UNUSIA"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-amber-500 focus:bg-white focus:ring-4 focus:ring-amber-500/10"
                            >

                            @error('footer_brand_tagline')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Deskripsi footer --}}
                    <div>
                        <label for="footer_description" class="mb-2 block text-sm font-semibold text-slate-700">
                            Deskripsi Footer
                        </label>

                        <textarea
                            id="footer_description"
                            name="footer_description"
                            rows="4"
                            maxlength="1000"
                            placeholder="Ruang bagi generasi muda untuk berkreasi, berinovasi, dan menunjukkan potensi terbaik melalui teknologi."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-amber-500 focus:bg-white focus:ring-4 focus:ring-amber-500/10"
                        >{{ old('footer_description', $setting->footer_description ?? 'Ruang bagi generasi muda untuk berkreasi, berinovasi, dan menunjukkan potensi terbaik melalui teknologi.') }}</textarea>

                        @error('footer_description')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Copyright --}}
                    <div>
                        <label for="footer_copyright" class="mb-2 block text-sm font-semibold text-slate-700">
                            Teks Copyright
                        </label>

                        <input
                            type="text"
                            id="footer_copyright"
                            name="footer_copyright"
                            value="{{ old('footer_copyright', $setting->footer_copyright ?? 'Festival Teknologi UNUSIA. All Rights Reserved.') }}"
                            maxlength="255"
                            placeholder="Festival Teknologi UNUSIA. All Rights Reserved."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-amber-500 focus:bg-white focus:ring-4 focus:ring-amber-500/10"
                        >

                        <p class="mt-2 text-xs text-slate-500">
                            Tahun dapat ditampilkan otomatis oleh website.
                        </p>

                        @error('footer_copyright')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- =====================================================
                INFORMASI KONTAK
            ====================================================== --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:shadow-md">
                <div class="flex items-center gap-4 border-b border-slate-100 bg-gradient-to-r from-blue-50 via-white to-white px-5 py-5 sm:px-7">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-100 text-xl text-blue-700 shadow-sm shadow-blue-200/50">
                        📞
                    </div>

                    <div>
                        <h2 class="font-bold text-slate-800">Informasi Kontak</h2>
                        <p class="mt-0.5 text-xs text-slate-500">
                            Informasi yang dapat digunakan pengunjung untuk menghubungi panitia.
                        </p>
                    </div>
                </div>

                <div class="grid gap-6 p-5 sm:grid-cols-2 sm:p-7">
                    <div>
                        <label for="contact_email" class="mb-2 block text-sm font-semibold text-slate-700">
                            Email Kontak
                        </label>

                        <input
                            type="email"
                            id="contact_email"
                            name="contact_email"
                            value="{{ old('contact_email', $setting->contact_email ?? 'unusiafestivalteknologi@gmail.com') }}"
                            maxlength="255"
                            placeholder="contoh@email.com"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10"
                        >

                        @error('contact_email')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact_phone" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nomor Telepon
                        </label>

                        <input
                            type="text"
                            id="contact_phone"
                            name="contact_phone"
                            value="{{ old('contact_phone', $setting->contact_phone) }}"
                            maxlength="30"
                            placeholder="08xxxxxxxxxx"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10"
                        >

                        @error('contact_phone')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="contact_address" class="mb-2 block text-sm font-semibold text-slate-700">
                            Alamat
                        </label>

                        <textarea
                            id="contact_address"
                            name="contact_address"
                            rows="3"
                            maxlength="1000"
                            placeholder="Universitas Nahdlatul Ulama Indonesia"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10"
                        >{{ old('contact_address', $setting->contact_address ?? 'Universitas Nahdlatul Ulama Indonesia') }}</textarea>

                        @error('contact_address')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- =====================================================
                MEDIA SOSIAL
            ====================================================== --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:shadow-md">
                <div class="flex items-center gap-4 border-b border-slate-100 bg-gradient-to-r from-violet-50 via-white to-white px-5 py-5 sm:px-7">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-100 text-xl text-violet-700 shadow-sm shadow-violet-200/50">
                        📱
                    </div>

                    <div>
                        <h2 class="font-bold text-slate-800">Media Sosial</h2>
                        <p class="mt-0.5 text-xs text-slate-500">
                            Hubungkan website dengan akun media sosial resmi.
                        </p>
                    </div>
                </div>

                <div class="grid gap-6 p-5 sm:grid-cols-2 sm:p-7">
                    @php
                        $socialMedia = [
                            'instagram_url' => ['Instagram', 'https://instagram.com/username', '📸'],
                            'facebook_url' => ['Facebook', 'https://facebook.com/username', '📘'],
                            'youtube_url' => ['YouTube', 'https://youtube.com/@channel', '▶️'],
                            'tiktok_url' => ['TikTok', 'https://tiktok.com/@username', '🎵'],
                        ];
                    @endphp

                    @foreach ($socialMedia as $field => $social)
                        <div>
                            <label for="{{ $field }}" class="mb-2 block text-sm font-semibold text-slate-700">
                                <span class="mr-1">{{ $social[2] }}</span>
                                {{ $social[0] }}
                            </label>

                            <input
                                type="url"
                                id="{{ $field }}"
                                name="{{ $field }}"
                                value="{{ old($field, $setting->$field) }}"
                                maxlength="255"
                                placeholder="{{ $social[1] }}"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-violet-500 focus:bg-white focus:ring-4 focus:ring-violet-500/10"
                            >

                            @error($field)
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Tombol aksi --}}
            <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                >
                    Kembali
                </a>

                <button
                    type="submit"
                    class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-emerald-500 px-7 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-emerald-600/30"
                >
                    <span>💾</span>
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </main>

    {{-- Preview seluruh logo dan favicon --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Menghubungkan input file dengan elemen preview.
            function setupImagePreview(inputId, previewId, fallbackId = null) {
                const input = document.getElementById(inputId);
                const preview = document.getElementById(previewId);
                const fallback = fallbackId
                    ? document.getElementById(fallbackId)
                    : null;

                if (!input || !preview) return;

                let currentObjectUrl = null;

                input.addEventListener('change', function () {
                    const file = this.files?.[0];

                    if (currentObjectUrl) {
                        URL.revokeObjectURL(currentObjectUrl);
                        currentObjectUrl = null;
                    }

                    if (!file) return;

                    // Pastikan file yang dipilih merupakan gambar.
                    if (!file.type.startsWith('image/')) {
                        this.value = '';
                        return;
                    }

                    currentObjectUrl = URL.createObjectURL(file);

                    preview.src = currentObjectUrl;
                    preview.classList.remove('hidden');

                    if (fallback) {
                        fallback.classList.add('hidden');
                    }
                });
            }

            setupImagePreview(
                'logo_unusia',
                'logo-unusia-preview'
            );

            setupImagePreview(
                'logo',
                'logo-preview'
            );

            setupImagePreview(
                'footer_logo',
                'footer-logo-preview',
                'footer-logo-fallback'
            );

            setupImagePreview(
                'favicon',
                'favicon-preview',
                'favicon-placeholder'
            );
        });
    </script>
@endsection
