@extends('layouts.admin')

@section('title', 'Pengaturan Pembayaran - FEST.TECH')

@section('content')
    @php
        // Ambil pengaturan pembayaran kompetisi.
        $setting = $competition->paymentSetting;

        // Tentukan apakah kompetisi menggunakan pembayaran.
        $isPaid = (bool) old(
            'is_payment_required',
            $setting?->is_payment_required ?? false
        );
    @endphp

    <main class="mx-auto w-full max-w-7xl space-y-7 px-5 py-6 sm:px-7 sm:py-8 lg:px-9 xl:px-10">

        {{-- Header halaman --}}
        <section class="relative isolate overflow-hidden rounded-3xl bg-[#06251D] p-6 shadow-xl shadow-emerald-950/15 sm:p-8">
            <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-emerald-400/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-cyan-400/10 blur-3xl"></div>

            <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                <div class="max-w-2xl">
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-400/10 px-3 py-1.5 text-xs font-bold tracking-wide text-emerald-200">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
                        ADMINISTRATOR / PEMBAYARAN
                    </div>

                    <h1 class="text-2xl font-black tracking-tight text-white sm:text-3xl lg:text-4xl">
                        Pengaturan Pembayaran
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-6 text-emerald-100/70 sm:text-base">
                        Atur biaya pendaftaran, instruksi, dan metode pembayaran kompetisi.
                    </p>

                    <div class="mt-5 inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm font-semibold text-emerald-50">
                        <span>🏆</span>
                        {{ $competition->name }}
                    </div>
                </div>

                <a
                    href="{{ route('admin.payments.index') }}"
                    class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-bold text-white transition duration-200 hover:-translate-y-0.5 hover:bg-white/10 focus:outline-none focus:ring-4 focus:ring-white/10"
                >
                    <span aria-hidden="true">←</span>
                    Kembali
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

        {{-- Notifikasi validasi --}}
        @if ($errors->any())
            <div class="relative overflow-hidden rounded-2xl border border-rose-200 bg-rose-50 p-5 shadow-sm shadow-rose-500/5">
                <div class="absolute inset-y-0 left-0 w-1 bg-rose-500"></div>

                <div class="flex items-start gap-3 pl-2">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-500 text-xl text-white shadow-lg shadow-rose-500/20">
                        !
                    </div>

                    <div>
                        <p class="font-bold text-rose-900">
                            Ada data yang perlu diperbaiki
                        </p>

                        <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-rose-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- Informasi kompetisi --}}
        <section class="group relative overflow-hidden rounded-3xl border border-blue-200/70 bg-gradient-to-br from-blue-50 via-white to-indigo-50 p-6 shadow-sm shadow-blue-500/5 transition duration-300 hover:shadow-lg hover:shadow-blue-500/10">
            <div class="pointer-events-none absolute -right-10 -top-16 h-48 w-48 rounded-full bg-blue-300/20 blur-3xl transition duration-300 group-hover:bg-blue-300/30"></div>

            <div class="relative flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-100/80 px-3 py-1.5 text-xs font-bold text-blue-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                        INFORMASI KOMPETISI
                    </div>

                    <p class="mt-4 text-sm font-medium text-slate-500">
                        Kompetisi yang sedang dikelola
                    </p>

                    <h2 class="mt-1 text-xl font-black text-slate-800 sm:text-2xl">
                        {{ $competition->name }}
                    </h2>

                    <p class="mt-2 text-xs text-slate-500">
                        Slug: {{ $competition->slug }}
                    </p>
                </div>

                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-3xl border border-blue-200 bg-blue-100 text-4xl shadow-lg shadow-blue-500/10 transition duration-300 group-hover:-rotate-6 group-hover:scale-105">
                    🏆
                </div>
            </div>
        </section>

        {{-- Form pengaturan biaya --}}
        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm shadow-slate-900/5">

            <div class="flex items-center gap-3 border-b border-emerald-100 bg-emerald-50/80 px-5 py-5 sm:px-7">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-500 text-2xl text-white shadow-lg shadow-emerald-500/20">
                    💰
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-slate-800 sm:text-xl">
                        Pengaturan Biaya Pendaftaran
                    </h2>

                    <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                        Tentukan apakah kompetisi ini gratis atau berbayar.
                    </p>
                </div>
            </div>

            <form
                action="{{ route('admin.payments.update', $competition) }}"
                method="POST"
                class="space-y-6 p-5 sm:p-7"
            >
                @csrf
                @method('PUT')

                {{-- Pilihan gratis atau berbayar --}}
                <div>
                    <label class="mb-3 block text-sm font-bold text-slate-700">
                        Jenis Pembayaran
                    </label>

                    <div class="grid gap-4 sm:grid-cols-2">

                        {{-- Pilihan gratis --}}
                        <label class="group relative cursor-pointer">
                            <input
                                type="radio"
                                name="is_payment_required"
                                value="0"
                                {{ !$isPaid ? 'checked' : '' }}
                                class="peer sr-only"
                            >

                            <div class="relative isolate overflow-hidden rounded-2xl border-2 border-slate-200 bg-white p-5 transition duration-300 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-lg hover:shadow-emerald-500/10 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:shadow-lg peer-checked:shadow-emerald-500/10">
                                <div class="pointer-events-none absolute -right-8 -top-8 h-28 w-28 rounded-full bg-emerald-400/10 blur-2xl"></div>

                                <div class="relative flex items-start justify-between gap-3">
                                    <div>
                                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-2xl transition duration-300 group-hover:scale-110 peer-checked:bg-emerald-500 peer-checked:text-white">
                                            🎁
                                        </div>

                                        <h3 class="mt-4 font-extrabold text-slate-800">
                                            Gratis
                                        </h3>

                                        <p class="mt-1 text-xs leading-5 text-slate-500">
                                            Tidak ada biaya pendaftaran untuk peserta.
                                        </p>
                                    </div>

                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border-2 border-slate-300 text-xs text-transparent transition peer-checked:border-emerald-500 peer-checked:bg-emerald-500 peer-checked:text-white">
                                        ✓
                                    </span>
                                </div>
                            </div>
                        </label>

                        {{-- Pilihan berbayar --}}
                        <label class="group relative cursor-pointer">
                            <input
                                type="radio"
                                name="is_payment_required"
                                value="1"
                                {{ $isPaid ? 'checked' : '' }}
                                class="peer sr-only"
                            >

                            <div class="relative isolate overflow-hidden rounded-2xl border-2 border-slate-200 bg-white p-5 transition duration-300 hover:-translate-y-1 hover:border-blue-300 hover:shadow-lg hover:shadow-blue-500/10 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:shadow-lg peer-checked:shadow-blue-500/10">
                                <div class="pointer-events-none absolute -right-8 -top-8 h-28 w-28 rounded-full bg-blue-400/10 blur-2xl"></div>

                                <div class="relative flex items-start justify-between gap-3">
                                    <div>
                                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-100 text-2xl transition duration-300 group-hover:scale-110 peer-checked:bg-blue-500 peer-checked:text-white">
                                            💳
                                        </div>

                                        <h3 class="mt-4 font-extrabold text-slate-800">
                                            Berbayar
                                        </h3>

                                        <p class="mt-1 text-xs leading-5 text-slate-500">
                                            Peserta wajib melakukan pembayaran.
                                        </p>
                                    </div>

                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border-2 border-slate-300 text-xs text-transparent transition peer-checked:border-blue-500 peer-checked:bg-blue-500 peer-checked:text-white">
                                        ✓
                                    </span>
                                </div>
                            </div>
                        </label>

                    </div>
                </div>

                {{-- Nominal biaya --}}
                <div id="fee-field" class="{{ $isPaid ? '' : 'hidden' }}">
                    <label for="fee_amount" class="mb-2 block text-sm font-bold text-slate-700">
                        Biaya Pendaftaran (Rupiah)
                    </label>

                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-emerald-700">
                            Rp
                        </span>

                        <input
                            type="number"
                            name="fee_amount"
                            id="fee_amount"
                            min="1"
                            step="1"
                            value="{{ old('fee_amount', $setting?->fee_amount ?? '') }}"
                            placeholder="Contoh: 50000"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 py-3 pl-12 pr-4 text-sm outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                        >
                    </div>

                    <p class="mt-2 text-xs text-slate-500">
                        Masukkan nominal tanpa titik atau simbol mata uang.
                    </p>
                </div>

                {{-- Deskripsi pembayaran --}}
                <div id="description-field" class="{{ $isPaid ? '' : 'hidden' }}">
                    <label for="description" class="mb-2 block text-sm font-bold text-slate-700">
                        Deskripsi Pembayaran
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="3"
                        placeholder="Contoh: Biaya pendaftaran sudah termasuk fasilitas kompetisi."
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                    >{{ old('description', $setting?->description) }}</textarea>
                </div>

                {{-- Instruksi pembayaran --}}
                <div id="instructions-field" class="{{ $isPaid ? '' : 'hidden' }}">
                    <label for="instructions" class="mb-2 block text-sm font-bold text-slate-700">
                        Instruksi Pembayaran
                    </label>

                    <textarea
                        name="instructions"
                        id="instructions"
                        rows="4"
                        placeholder="Tuliskan instruksi pembayaran untuk peserta..."
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                    >{{ old('instructions', $setting?->instructions) }}</textarea>
                </div>

                {{-- Tombol simpan --}}
                <div class="flex justify-end border-t border-slate-100 pt-5">
                    <button
                        type="submit"
                        class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-700 hover:shadow-xl hover:shadow-emerald-600/25 focus:outline-none focus:ring-4 focus:ring-emerald-200"
                    >
                        <span>💾</span>
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </section>

        {{-- Bagian metode pembayaran hanya untuk kompetisi berbayar --}}
        @if ($isPaid && $setting)

            {{-- Form tambah metode pembayaran --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm shadow-slate-900/5">

                <div class="flex items-center gap-3 border-b border-violet-100 bg-violet-50/80 px-5 py-5 sm:px-7">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-500 text-2xl text-white shadow-lg shadow-violet-500/20">
                        ➕
                    </div>

                    <div>
                        <h2 class="text-lg font-extrabold text-slate-800 sm:text-xl">
                            Tambahkan Metode Pembayaran
                        </h2>

                        <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                            Tambahkan rekening bank, e-wallet, atau QRIS.
                        </p>
                    </div>
                </div>

                <form
                    action="{{ route('admin.payments.methods.store', $competition) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-5 p-5 sm:p-7"
                >
                    @csrf

                    {{-- Jenis metode --}}
                    <div>
                        <label for="method_type" class="mb-2 block text-sm font-bold text-slate-700">
                            Jenis Metode
                        </label>

                        <select
                            name="method_type"
                            id="method_type"
                            required
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-violet-500 focus:bg-white focus:ring-4 focus:ring-violet-100"
                        >
                            <option value="bank" {{ old('method_type') === 'bank' ? 'selected' : '' }}>
                                Transfer Bank
                            </option>

                            <option value="ewallet" {{ old('method_type') === 'ewallet' ? 'selected' : '' }}>
                                E-Wallet
                            </option>

                            <option value="qris" {{ old('method_type') === 'qris' ? 'selected' : '' }}>
                                QRIS
                            </option>
                        </select>
                    </div>

                    {{-- Nama penyedia --}}
                    <div>
                        <label for="provider_name" class="mb-2 block text-sm font-bold text-slate-700">
                            Nama Penyedia
                        </label>

                        <input
                            type="text"
                            name="provider_name"
                            id="provider_name"
                            value="{{ old('provider_name') }}"
                            required
                            maxlength="100"
                            placeholder="Contoh: BCA, Mandiri, DANA, QRIS Festival Tech"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-violet-500 focus:bg-white focus:ring-4 focus:ring-violet-100"
                        >
                    </div>

                    {{-- Nama pemilik rekening --}}
                    <div id="add-account-name-field">
                        <label for="account_name" class="mb-2 block text-sm font-bold text-slate-700">
                            Nama Pemilik Rekening
                        </label>

                        <input
                            type="text"
                            name="account_name"
                            id="account_name"
                            value="{{ old('account_name') }}"
                            maxlength="150"
                            placeholder="Contoh: Panitia Festival Teknologi"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-violet-500 focus:bg-white focus:ring-4 focus:ring-violet-100"
                        >
                    </div>

                    {{-- Nomor rekening --}}
                    <div id="add-account-number-field">
                        <label for="account_number" class="mb-2 block text-sm font-bold text-slate-700">
                            Nomor Rekening / Nomor Tujuan
                        </label>

                        <input
                            type="text"
                            name="account_number"
                            id="account_number"
                            value="{{ old('account_number') }}"
                            maxlength="100"
                            placeholder="Masukkan nomor rekening atau nomor tujuan"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-violet-500 focus:bg-white focus:ring-4 focus:ring-violet-100"
                        >
                    </div>

                    {{-- Upload QRIS --}}
                    <div id="add-qris-field" class="hidden">
                        <label for="image" class="mb-2 block text-sm font-bold text-slate-700">
                            Gambar QRIS
                        </label>

                        <input
                            type="file"
                            name="image"
                            id="image"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-violet-100 file:px-3 file:py-2 file:font-bold file:text-violet-700"
                        >

                        <p class="mt-2 text-xs text-slate-500">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        </p>
                    </div>

                    {{-- Urutan tampilan --}}
                    <div>
                        <label for="sort_order" class="mb-2 block text-sm font-bold text-slate-700">
                            Urutan Tampilan
                        </label>

                        <input
                            type="number"
                            name="sort_order"
                            id="sort_order"
                            min="0"
                            value="{{ old('sort_order', 0) }}"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-violet-500 focus:bg-white focus:ring-4 focus:ring-violet-100"
                        >
                    </div>

                    {{-- Status aktif --}}
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                        <label class="flex cursor-pointer items-center gap-3">
                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                {{ old('is_active', '1') ? 'checked' : '' }}
                                class="h-5 w-5 cursor-pointer rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                            >

                            <span class="text-sm font-semibold text-emerald-800">
                                Aktifkan metode pembayaran ini
                            </span>
                        </label>
                    </div>

                    <div class="flex justify-end border-t border-slate-100 pt-5">
                        <button
                            type="submit"
                            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-violet-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-violet-600/20 transition duration-200 hover:-translate-y-0.5 hover:bg-violet-700 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-violet-200"
                        >
                            <span>＋</span>
                            Tambahkan Metode
                        </button>
                    </div>
                </form>
            </section>

            {{-- Daftar metode pembayaran --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm shadow-slate-900/5">

                <div class="flex items-center gap-3 border-b border-amber-100 bg-amber-50/80 px-5 py-5 sm:px-7">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-500 text-2xl text-white shadow-lg shadow-amber-500/20">
                        🏦
                    </div>

                    <div>
                        <h2 class="text-lg font-extrabold text-slate-800 sm:text-xl">
                            Metode Pembayaran Tersedia
                        </h2>

                        <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                            Kelola rekening dan metode pembayaran kompetisi.
                        </p>
                    </div>
                </div>

                <div class="space-y-5 p-5 sm:p-7">
                    @forelse ($setting->paymentMethods as $method)

                        <article class="group relative isolate overflow-hidden rounded-2xl border border-indigo-100 bg-gradient-to-br from-white via-white to-indigo-50/70 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-indigo-500/10">

                            {{-- Aksen warna --}}
                            <div class="absolute inset-y-0 left-0 w-1.5 bg-indigo-500"></div>
                            <div class="pointer-events-none absolute -right-12 -top-16 h-40 w-40 rounded-full bg-indigo-400/10 blur-3xl transition duration-300 group-hover:bg-indigo-400/20"></div>

                            <div class="relative p-4 sm:p-6">

                                {{-- Informasi metode --}}
                                <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-indigo-100 text-xl text-indigo-700 transition duration-300 group-hover:scale-105">
                                            {{ $method->method_type === 'bank' ? '🏦' : ($method->method_type === 'ewallet' ? '📱' : '▦') }}
                                        </div>

                                        <div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h3 class="font-extrabold text-slate-800">
                                                    {{ $method->provider_name }}
                                                </h3>

                                                @if ($method->is_active)
                                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                        Aktif
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-200 px-3 py-1 text-xs font-bold text-slate-600">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-slate-500"></span>
                                                        Nonaktif
                                                    </span>
                                                @endif
                                            </div>

                                            <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-indigo-600">
                                                {{ $method->method_type === 'bank'
                                                    ? 'Transfer Bank'
                                                    : ($method->method_type === 'ewallet' ? 'E-Wallet' : 'QRIS') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Form edit metode pembayaran --}}
                                <form
                                    action="{{ route('admin.payments.methods.update', [$competition, $method]) }}"
                                    method="POST"
                                    enctype="multipart/form-data"
                                    class="space-y-5"
                                >
                                    @csrf
                                    @method('PUT')

                                    <div class="grid gap-5 sm:grid-cols-2">

                                        {{-- Jenis metode --}}
                                        <div class="sm:col-span-2">
                                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                                Jenis Metode
                                            </label>

                                            <select
                                                name="method_type"
                                                required
                                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                                            >
                                                <option value="bank" {{ $method->method_type === 'bank' ? 'selected' : '' }}>
                                                    Transfer Bank
                                                </option>

                                                <option value="ewallet" {{ $method->method_type === 'ewallet' ? 'selected' : '' }}>
                                                    E-Wallet
                                                </option>

                                                <option value="qris" {{ $method->method_type === 'qris' ? 'selected' : '' }}>
                                                    QRIS
                                                </option>
                                            </select>
                                        </div>

                                        {{-- Nama penyedia --}}
                                        <div class="sm:col-span-2">
                                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                                Nama Penyedia
                                            </label>

                                            <input
                                                type="text"
                                                name="provider_name"
                                                value="{{ $method->provider_name }}"
                                                required
                                                maxlength="100"
                                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                                            >
                                        </div>

                                        {{-- Nama pemilik rekening --}}
                                        <div>
                                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                                Nama Pemilik Rekening
                                            </label>

                                            <input
                                                type="text"
                                                name="account_name"
                                                value="{{ $method->account_name }}"
                                                maxlength="150"
                                                placeholder="Nama pemilik rekening"
                                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                                            >
                                        </div>

                                        {{-- Nomor rekening --}}
                                        <div>
                                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                                Nomor Rekening / Nomor Tujuan
                                            </label>

                                            <input
                                                type="text"
                                                name="account_number"
                                                value="{{ $method->account_number }}"
                                                maxlength="100"
                                                placeholder="Nomor rekening atau nomor tujuan"
                                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                                            >
                                        </div>

                                    </div>

                                    {{-- Gambar QRIS saat ini --}}
                                    @if ($method->image_path)
                                        <div class="rounded-2xl border border-fuchsia-200 bg-fuchsia-50/80 p-4">
                                            <p class="mb-3 text-sm font-bold text-fuchsia-800">
                                                Gambar QRIS Saat Ini
                                            </p>

                                            <img
                                                src="{{ asset('storage/' . $method->image_path) }}"
                                                alt="QRIS {{ $method->provider_name }}"
                                                class="h-48 w-48 rounded-xl border border-white bg-white object-contain p-2 shadow-md"
                                            >
                                        </div>
                                    @endif

                                    {{-- Upload gambar QRIS --}}
                                    <div>
                                        <label class="mb-2 block text-sm font-bold text-slate-700">
                                            Ganti Gambar QRIS (Opsional)
                                        </label>

                                        <input
                                            type="file"
                                            name="image"
                                            accept=".jpg,.jpeg,.png,.webp"
                                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-violet-100 file:px-3 file:py-2 file:font-bold file:text-violet-700"
                                        >

                                        <p class="mt-2 text-xs text-slate-500">
                                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                        </p>
                                    </div>

                                    <div class="grid gap-5 sm:grid-cols-2">

                                        {{-- Urutan tampilan --}}
                                        <div>
                                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                                Urutan Tampilan
                                            </label>

                                            <input
                                                type="number"
                                                name="sort_order"
                                                min="0"
                                                value="{{ $method->sort_order }}"
                                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                                            >
                                        </div>

                                        {{-- Status aktif --}}
                                        <div class="flex items-end">
                                            <label class="flex w-full cursor-pointer items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                                                <input
                                                    type="checkbox"
                                                    name="is_active"
                                                    value="1"
                                                    {{ $method->is_active ? 'checked' : '' }}
                                                    class="h-5 w-5 cursor-pointer rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                                                >

                                                <span class="text-sm font-semibold text-emerald-800">
                                                    Aktifkan metode pembayaran
                                                </span>
                                            </label>
                                        </div>

                                    </div>

                                    {{-- Simpan perubahan --}}
                                    <div class="flex justify-end border-t border-slate-100 pt-5">
                                        <button
                                            type="submit"
                                            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-500/20 transition duration-200 hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-indigo-200"
                                        >
                                            <span>💾</span>
                                            Simpan Perubahan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </article>

                    @empty

                        <div class="rounded-2xl border border-dashed border-violet-200 bg-violet-50/70 px-5 py-12 text-center">
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500 text-3xl text-white shadow-lg shadow-violet-500/20">
                                🏦
                            </div>

                            <h3 class="mt-4 font-extrabold text-slate-800">
                                Belum Ada Metode Pembayaran
                            </h3>

                            <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-500">
                                Tambahkan rekening bank, e-wallet, atau QRIS melalui formulir di atas.
                            </p>
                        </div>

                    @endforelse
                </div>
            </section>

        @elseif (!$isPaid)

            {{-- Informasi jika kompetisi gratis --}}
            <section class="group relative isolate overflow-hidden rounded-3xl border border-cyan-200 bg-cyan-50 p-6 shadow-sm shadow-cyan-500/5 transition duration-300 hover:shadow-lg hover:shadow-cyan-500/10">
                <div class="pointer-events-none absolute -right-10 -top-16 h-40 w-40 rounded-full bg-cyan-300/20 blur-3xl"></div>

                <div class="relative flex items-start gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-cyan-500 text-3xl text-white shadow-lg shadow-cyan-500/20 transition duration-300 group-hover:scale-105">
                        🎁
                    </div>

                    <div>
                        <h3 class="text-lg font-extrabold text-cyan-950">
                            Kompetisi Gratis
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-cyan-800">
                            Metode pembayaran tidak ditampilkan kepada peserta karena kompetisi ini tidak memungut biaya pendaftaran.
                        </p>
                    </div>
                </div>
            </section>

        @endif

    </main>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Ambil seluruh pilihan jenis pembayaran.
            const paymentOptions = document.querySelectorAll(
                'input[name="is_payment_required"]'
            );

            // Ambil bagian formulir yang hanya diperlukan untuk pembayaran berbayar.
            const feeField = document.getElementById('fee-field');
            const descriptionField = document.getElementById('description-field');
            const instructionsField = document.getElementById('instructions-field');

            // Tampilkan atau sembunyikan bagian biaya berdasarkan pilihan admin.
            function togglePaymentFields() {
                const selected = document.querySelector(
                    'input[name="is_payment_required"]:checked'
                );

                const paid = selected && selected.value === '1';

                feeField?.classList.toggle('hidden', !paid);
                descriptionField?.classList.toggle('hidden', !paid);
                instructionsField?.classList.toggle('hidden', !paid);
            }

            // Dengarkan perubahan pilihan gratis atau berbayar.
            paymentOptions.forEach(function (option) {
                option.addEventListener('change', togglePaymentFields);
            });

            // Ambil elemen formulir tambah metode pembayaran.
            const methodType = document.getElementById('method_type');
            const addAccountName = document.getElementById('add-account-name-field');
            const addAccountNumber = document.getElementById('add-account-number-field');
            const addQris = document.getElementById('add-qris-field');

            // Tampilkan field sesuai metode pembayaran yang dipilih.
            function toggleAddMethodFields() {
                if (!methodType) return;

                const isQris = methodType.value === 'qris';

                addAccountName?.classList.toggle('hidden', isQris);
                addAccountNumber?.classList.toggle('hidden', isQris);
                addQris?.classList.toggle('hidden', !isQris);
            }

            // Dengarkan perubahan jenis metode pembayaran.
            methodType?.addEventListener('change', toggleAddMethodFields);

            // Terapkan kondisi awal saat halaman dibuka.
            togglePaymentFields();
            toggleAddMethodFields();
        });
    </script>
@endpush
