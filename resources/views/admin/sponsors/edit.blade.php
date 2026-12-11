@extends('layouts.admin')

@section('title', 'Edit Sponsor')

@section('content')
    <main class="mx-auto w-full max-w-5xl space-y-7 px-5 py-6 sm:px-7 sm:py-8 lg:px-9 xl:px-10">

        {{-- Hero halaman --}}
        <section
            class="relative isolate overflow-hidden rounded-3xl bg-[#06251D] p-6 shadow-xl shadow-emerald-950/15 sm:p-8">
            <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-emerald-400/20 blur-3xl">
            </div>
            <div class="pointer-events-none absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-cyan-400/10 blur-3xl">
            </div>

            <div class="relative">
                <a href="{{ route('admin.sponsors.index') }}"
                    class="inline-flex cursor-pointer items-center gap-2 text-sm font-semibold text-emerald-200/80 transition hover:text-white">
                    <span aria-hidden="true">←</span>
                    Kembali ke Daftar Sponsor
                </a>

                <div class="mt-6 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <div
                            class="mb-3 inline-flex items-center gap-2 rounded-full border border-amber-300/20 bg-amber-400/10 px-3 py-1.5 text-xs font-bold tracking-wide text-amber-200">
                            <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                            ADMINISTRATOR / EDIT SPONSOR
                        </div>

                        <h1 class="text-2xl font-black tracking-tight text-white sm:text-3xl">
                            Edit Sponsor
                        </h1>

                        <p class="mt-3 max-w-xl text-sm leading-6 text-emerald-100/70 sm:text-base">
                            Perbarui identitas, logo, dan informasi sponsor Festival Teknologi UNUSIA.
                        </p>
                    </div>

                    <div
                        class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-3xl shadow-lg shadow-black/10">
                        ✏️
                    </div>
                </div>
            </div>
        </section>

        {{-- Ringkasan sponsor yang sedang diedit --}}
        <section
            class="overflow-hidden rounded-2xl border border-emerald-200/70 bg-gradient-to-r from-emerald-50 via-white to-teal-50 p-5 shadow-sm shadow-emerald-500/5">
            <div class="flex items-center gap-4">
                @if ($sponsor->logo)
                    <div
                        class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-emerald-100 bg-white p-2 shadow-sm">
                        <img src="{{ asset('storage/' . $sponsor->logo) }}" alt="Logo {{ $sponsor->name }}"
                            class="h-full w-full object-contain">
                    </div>
                @else
                    <div
                        class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-2xl font-black text-emerald-700">
                        {{ strtoupper(substr($sponsor->name, 0, 1)) }}
                    </div>
                @endif

                <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">
                        Sponsor yang sedang diedit
                    </p>

                    <h2 class="mt-1 break-words text-lg font-extrabold text-slate-800">
                        {{ $sponsor->name }}
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        ID Sponsor #{{ $sponsor->id }}
                    </p>
                </div>

                <div
                    class="hidden shrink-0 rounded-xl border border-emerald-200 bg-white/80 px-3 py-2 text-xs font-bold text-emerald-700 sm:block">
                    ✦ Data Sponsor
                </div>
            </div>
        </section>

        {{-- Error validasi --}}
        @if ($errors->any())
            <div
                class="relative overflow-hidden rounded-2xl border border-rose-200 bg-rose-50 p-5 shadow-sm shadow-rose-500/5">
                <div class="absolute inset-y-0 left-0 w-1 bg-rose-500"></div>

                <div class="flex items-start gap-3 pl-2">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-500 text-xl font-bold text-white shadow-lg shadow-rose-500/20">
                        !
                    </div>

                    <div>
                        <p class="font-bold text-rose-900">
                            Ada kesalahan pada input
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

        {{-- Form pembaruan sponsor --}}
        <form action="{{ route('admin.sponsors.update', $sponsor) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Informasi utama sponsor --}}
            <section
                class="overflow-hidden rounded-3xl border border-blue-200/70 bg-white shadow-sm shadow-blue-500/5 transition duration-300 hover:shadow-lg hover:shadow-blue-500/5">

                <div
                    class="flex items-center gap-4 border-b border-blue-100 bg-gradient-to-r from-blue-50 via-white to-indigo-50 px-5 py-5 sm:px-7">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-500 text-xl text-white shadow-lg shadow-blue-500/20">
                        🏢
                    </div>

                    <div>
                        <h2 class="font-extrabold text-slate-800">
                            Informasi Sponsor
                        </h2>

                        <p class="mt-1 text-xs leading-5 text-slate-500 sm:text-sm">
                            Perbarui identitas dan informasi dasar sponsor.
                        </p>
                    </div>
                </div>

                <div class="space-y-5 p-5 sm:p-7">

                    {{-- Nama sponsor --}}
                    <div>
                        <label for="name" class="mb-2 block text-sm font-bold text-slate-700">
                            Nama Sponsor <span class="text-rose-500">*</span>
                        </label>

                        <input type="text" id="name" name="name" value="{{ old('name', $sponsor->name) }}"
                            required maxlength="255" placeholder="Contoh: PT Teknologi Indonesia"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-blue-300 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">

                        @error('name')
                            <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Website sponsor --}}
                    <div>
                        <label for="website_url" class="mb-2 block text-sm font-bold text-slate-700">
                            Website Sponsor
                        </label>

                        <input type="url" id="website_url" name="website_url"
                            value="{{ old('website_url', $sponsor->website_url) }}" placeholder="https://contoh.com"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-blue-300 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">

                        <p class="mt-2 text-xs leading-5 text-slate-400">
                            Masukkan alamat website lengkap dengan https://.
                        </p>

                        @error('website_url')
                            <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Deskripsi sponsor --}}
                    <div>
                        <label for="description" class="mb-2 block text-sm font-bold text-slate-700">
                            Deskripsi
                        </label>

                        <textarea id="description" name="description" rows="4" placeholder="Tuliskan deskripsi singkat sponsor..."
                            class="w-full resize-y rounded-xl border border-slate-300 bg-slate-50/60 px-4 py-3 text-sm leading-6 text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-blue-300 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">{{ old('description', $sponsor->description) }}</textarea>

                        @error('description')
                            <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- Pengaturan logo --}}
            <section
                class="overflow-hidden rounded-3xl border border-violet-200/70 bg-white shadow-sm shadow-violet-500/5 transition duration-300 hover:shadow-lg hover:shadow-violet-500/5">

                <div
                    class="flex items-center gap-4 border-b border-violet-100 bg-gradient-to-r from-violet-50 via-white to-fuchsia-50 px-5 py-5 sm:px-7">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-500 text-xl text-white shadow-lg shadow-violet-500/20">
                        🖼️
                    </div>

                    <div>
                        <h2 class="font-extrabold text-slate-800">
                            Logo Sponsor
                        </h2>

                        <p class="mt-1 text-xs leading-5 text-slate-500 sm:text-sm">
                            Kelola logo yang digunakan pada halaman publik.
                        </p>
                    </div>
                </div>

                <div class="p-5 sm:p-7">

                    {{-- Logo saat ini --}}
                    <div>
                        <p class="mb-3 text-sm font-bold text-slate-700">
                            Logo Saat Ini
                        </p>

                        @if ($sponsor->logo)
                            <div
                                class="inline-flex overflow-hidden rounded-2xl border border-violet-200 bg-violet-50/50 p-3 shadow-sm">
                                <div class="flex h-32 w-32 items-center justify-center rounded-xl bg-white p-3">
                                    <img id="current-logo" src="{{ asset('storage/' . $sponsor->logo) }}"
                                        alt="Logo {{ $sponsor->name }}" class="h-full w-full object-contain">
                                </div>
                            </div>
                        @else
                            <div
                                class="inline-flex items-center gap-3 rounded-2xl border border-dashed border-violet-200 bg-violet-50/50 px-5 py-4">
                                <span class="text-3xl">🖼️</span>
                                <p class="text-sm text-slate-500">
                                    Sponsor ini belum memiliki logo.
                                </p>
                            </div>
                        @endif
                    </div>

                    {{-- Preview logo baru --}}
                    <div class="mt-6">
                        <label for="logo" class="mb-3 block text-sm font-bold text-slate-700">
                            Ganti Logo
                        </label>

                        <div
                            class="rounded-2xl border-2 border-dashed border-violet-200 bg-violet-50/40 p-5 transition hover:border-violet-300 hover:bg-violet-50/70 sm:p-6">
                            <div class="flex flex-col items-center gap-4 text-center sm:flex-row sm:text-left">

                                <div
                                    class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-violet-200 bg-white p-3 shadow-sm">
                                    <img id="logo-preview" src="" alt="Preview logo baru"
                                        class="hidden h-full w-full object-contain">

                                    <div id="logo-placeholder" class="flex flex-col items-center gap-2 text-violet-300">
                                        <span class="text-4xl">🔄</span>
                                        <span class="text-[10px] font-bold uppercase tracking-wider">Logo Baru</span>
                                    </div>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="font-bold text-slate-800">
                                        Unggah logo pengganti
                                    </p>

                                    <p class="mt-1 text-xs leading-5 text-slate-500">
                                        Pilih gambar baru untuk mengganti logo yang saat ini digunakan.
                                    </p>

                                    <label for="logo"
                                        class="mt-4 inline-flex cursor-pointer items-center gap-2 rounded-xl bg-violet-600 px-4 py-2.5 text-xs font-bold text-white shadow-md shadow-violet-600/20 transition hover:-translate-y-0.5 hover:bg-violet-700 hover:shadow-lg">
                                        <span>↑</span>
                                        Pilih Logo Baru
                                    </label>

                                    <p id="logo-filename" class="mt-2 break-all text-xs text-slate-400">
                                        Belum ada file baru dipilih
                                    </p>
                                </div>
                            </div>

                            <input type="file" id="logo" name="logo" accept=".jpg,.jpeg,.png,.webp"
                                class="sr-only">
                        </div>

                        <p class="mt-3 text-xs leading-5 text-slate-400">
                            Kosongkan jika tidak ingin mengganti logo. Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        </p>

                        @error('logo')
                            <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- Pengaturan tampilan sponsor --}}
            <section
                class="overflow-hidden rounded-3xl border border-amber-200/70 bg-white shadow-sm shadow-amber-500/5 transition duration-300 hover:shadow-lg hover:shadow-amber-500/5">

                <div
                    class="flex items-center gap-4 border-b border-amber-100 bg-gradient-to-r from-amber-50 via-white to-orange-50 px-5 py-5 sm:px-7">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-500 text-xl text-white shadow-lg shadow-amber-500/20">
                        ⚙️
                    </div>

                    <div>
                        <h2 class="font-extrabold text-slate-800">
                            Pengaturan Tampilan
                        </h2>

                        <p class="mt-1 text-xs leading-5 text-slate-500 sm:text-sm">
                            Atur kategori, urutan, dan status sponsor.
                        </p>
                    </div>
                </div>

                <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-7">

                    {{-- Tingkatan sponsor --}}
                    <div>
                        <label for="tier" class="mb-2 block text-sm font-bold text-slate-700">
                            Tingkatan Sponsor <span class="text-rose-500">*</span>
                        </label>

                        <select id="tier" name="tier" required
                            class="w-full cursor-pointer rounded-xl border border-slate-300 bg-slate-50/60 px-4 py-3 text-sm text-slate-900 outline-none transition hover:border-amber-300 focus:border-amber-500 focus:bg-white focus:ring-4 focus:ring-amber-100">
                            <option value="platinum" @selected(old('tier', $sponsor->tier) === 'platinum')>
                                Platinum
                            </option>

                            <option value="gold" @selected(old('tier', $sponsor->tier) === 'gold')>
                                Gold
                            </option>

                            <option value="silver" @selected(old('tier', $sponsor->tier) === 'silver')>
                                Silver
                            </option>

                            <option value="bronze" @selected(old('tier', $sponsor->tier) === 'bronze')>
                                Bronze
                            </option>

                            <option value="partner" @selected(old('tier', $sponsor->tier) === 'partner')>
                                Partner
                            </option>
                        </select>

                        @error('tier')
                            <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Urutan tampilan --}}
                    <div>
                        <label for="sort_order" class="mb-2 block text-sm font-bold text-slate-700">
                            Urutan Tampilan <span class="text-rose-500">*</span>
                        </label>

                        <input type="number" id="sort_order" name="sort_order"
                            value="{{ old('sort_order', $sponsor->sort_order) }}" min="0" required
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-4 py-3 text-sm text-slate-900 outline-none transition hover:border-amber-300 focus:border-amber-500 focus:bg-white focus:ring-4 focus:ring-amber-100">

                        <p class="mt-2 text-xs leading-5 text-slate-400">
                            Angka lebih kecil akan ditampilkan lebih dahulu.
                        </p>

                        @error('sort_order')
                            <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status sponsor --}}
                    <div class="sm:col-span-2">
                        <label for="is_active" class="mb-2 block text-sm font-bold text-slate-700">
                            Status Sponsor <span class="text-rose-500">*</span>
                        </label>

                        <select id="is_active" name="is_active" required
                            class="w-full cursor-pointer rounded-xl border border-slate-300 bg-slate-50/60 px-4 py-3 text-sm text-slate-900 outline-none transition hover:border-amber-300 focus:border-amber-500 focus:bg-white focus:ring-4 focus:ring-amber-100">
                            <option value="1" @selected((string) old('is_active', (int) $sponsor->is_active) === '1')>
                                Aktif - Tampilkan di website
                            </option>

                            <option value="0" @selected((string) old('is_active', (int) $sponsor->is_active) === '0')>
                                Tidak Aktif - Sembunyikan dari website
                            </option>
                        </select>

                        <p class="mt-2 text-xs leading-5 text-slate-400">
                            Sponsor tidak aktif tidak ditampilkan di halaman publik.
                        </p>

                        @error('is_active')
                            <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- Tombol aksi: mengikuti alur konten, tidak menempel di layar HP --}}
            <div class="border-t border-slate-200 pt-5">
                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <a href="{{ route('admin.sponsors.index') }}"
                        class="inline-flex cursor-pointer items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-bold text-slate-600 transition hover:border-slate-400 hover:bg-slate-50">
                        Batal
                    </a>

                    <button type="submit"
                        class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-700 hover:shadow-xl hover:shadow-emerald-600/25 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                        <span>✓</span>
                        Simpan Perubahan
                    </button>
                </div>
            </div>

        </form>
    </main>

    {{-- Preview logo baru sebelum form dikirim --}}
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const logoInput = document.getElementById('logo');
                const logoPreview = document.getElementById('logo-preview');
                const logoPlaceholder = document.getElementById('logo-placeholder');
                const logoFilename = document.getElementById('logo-filename');

                let previewUrl = null;

                if (logoInput) {
                    logoInput.addEventListener('change', function() {
                        const file = this.files[0];

                        // Bersihkan preview sebelumnya untuk mencegah penumpukan URL.
                        if (previewUrl) {
                            URL.revokeObjectURL(previewUrl);
                            previewUrl = null;
                        }

                        if (!file) {
                            logoPreview.classList.add('hidden');
                            logoPlaceholder.classList.remove('hidden');
                            logoFilename.textContent = 'Belum ada file baru dipilih';
                            return;
                        }

                        // Tampilkan nama file yang dipilih.
                        logoFilename.textContent = file.name;

                        // Pastikan file yang dipilih merupakan gambar.
                        if (!file.type.startsWith('image/')) {
                            logoPreview.classList.add('hidden');
                            logoPlaceholder.classList.remove('hidden');
                            return;
                        }

                        // Buat URL sementara untuk preview logo pengganti.
                        previewUrl = URL.createObjectURL(file);
                        logoPreview.src = previewUrl;
                        logoPreview.classList.remove('hidden');
                        logoPlaceholder.classList.add('hidden');
                    });
                }

                // Lepaskan URL preview ketika halaman ditinggalkan.
                window.addEventListener('beforeunload', function() {
                    if (previewUrl) {
                        URL.revokeObjectURL(previewUrl);
                    }
                });
            });
        </script>
    @endpush
@endsection
