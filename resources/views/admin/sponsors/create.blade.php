@extends('layouts.admin')

@section('title', 'Tambah Sponsor')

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
                            class="mb-3 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-400/10 px-3 py-1.5 text-xs font-bold tracking-wide text-emerald-200">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            ADMINISTRATOR / SPONSOR
                        </div>

                        <h1 class="text-2xl font-black tracking-tight text-white sm:text-3xl">
                            Tambah Sponsor
                        </h1>

                        <p class="mt-3 max-w-xl text-sm leading-6 text-emerald-100/70 sm:text-base">
                            Tambahkan identitas dan informasi mitra yang mendukung Festival Teknologi UNUSIA.
                        </p>
                    </div>

                    <div
                        class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-3xl shadow-lg shadow-black/10">
                        🤝
                    </div>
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
                            Periksa kembali data yang kamu masukkan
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

        {{-- Form tambah sponsor --}}
        <form action="{{ route('admin.sponsors.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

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
                            Identitas dan informasi dasar sponsor.
                        </p>
                    </div>
                </div>

                <div class="space-y-5 p-5 sm:p-7">

                    {{-- Nama sponsor --}}
                    <div>
                        <label for="name" class="mb-2 block text-sm font-bold text-slate-700">
                            Nama Sponsor <span class="text-rose-500">*</span>
                        </label>

                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            maxlength="255" placeholder="Contoh: PT Teknologi Indonesia"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-blue-300 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">

                        @error('name')
                            <p class="mt-2 flex items-center gap-1.5 text-xs font-medium text-rose-600">
                                <span>⚠</span> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Website sponsor --}}
                    <div>
                        <label for="website_url" class="mb-2 block text-sm font-bold text-slate-700">
                            Website Sponsor
                        </label>

                        <input type="url" id="website_url" name="website_url" value="{{ old('website_url') }}"
                            placeholder="https://example.com"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-blue-300 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">

                        <p class="mt-2 text-xs leading-5 text-slate-400">
                            Opsional. Masukkan alamat website lengkap dengan https://.
                        </p>

                        @error('website_url')
                            <p class="mt-2 flex items-center gap-1.5 text-xs font-medium text-rose-600">
                                <span>⚠</span> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Deskripsi sponsor --}}
                    <div>
                        <label for="description" class="mb-2 block text-sm font-bold text-slate-700">
                            Deskripsi Sponsor
                        </label>

                        <textarea id="description" name="description" rows="4"
                            placeholder="Tuliskan informasi singkat mengenai sponsor..."
                            class="w-full resize-y rounded-xl border border-slate-300 bg-slate-50/60 px-4 py-3 text-sm leading-6 text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-blue-300 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">{{ old('description') }}</textarea>

                        @error('description')
                            <p class="mt-2 flex items-center gap-1.5 text-xs font-medium text-rose-600">
                                <span>⚠</span> {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- Logo sponsor --}}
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
                            Unggah identitas visual sponsor untuk halaman publik.
                        </p>
                    </div>
                </div>

                <div class="p-5 sm:p-7">
                    <label for="logo" class="mb-2 block text-sm font-bold text-slate-700">
                        File Logo
                    </label>

                    <div
                        class="rounded-2xl border-2 border-dashed border-violet-200 bg-violet-50/40 p-5 transition hover:border-violet-300 hover:bg-violet-50/70 sm:p-6">
                        <div class="flex flex-col items-center gap-4 text-center sm:flex-row sm:text-left">

                            {{-- Preview logo --}}
                            <div
                                class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-violet-200 bg-white p-3 shadow-sm">
                                <img id="logo-preview" src="" alt="Preview logo sponsor"
                                    class="hidden h-full w-full object-contain">

                                <div id="logo-placeholder" class="flex flex-col items-center gap-2 text-violet-300">
                                    <span class="text-4xl">🖼️</span>
                                    <span class="text-[10px] font-bold uppercase tracking-wider">Logo Preview</span>
                                </div>
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-slate-800">
                                    Pilih logo sponsor
                                </p>

                                <p class="mt-1 text-xs leading-5 text-slate-500">
                                    Pilih gambar dari perangkatmu. Logo akan ditampilkan pada halaman publik website.
                                </p>

                                <label for="logo"
                                    class="mt-4 inline-flex cursor-pointer items-center gap-2 rounded-xl bg-violet-600 px-4 py-2.5 text-xs font-bold text-white shadow-md shadow-violet-600/20 transition hover:-translate-y-0.5 hover:bg-violet-700 hover:shadow-lg">
                                    <span>↑</span>
                                    Pilih File Logo
                                </label>

                                <p id="logo-filename" class="mt-2 break-all text-xs text-slate-400">
                                    Belum ada file dipilih
                                </p>
                            </div>
                        </div>

                        <input type="file" id="logo" name="logo" accept=".jpg,.jpeg,.png,.webp" class="sr-only">
                    </div>

                    <p class="mt-3 text-xs leading-5 text-slate-400">
                        Format: JPG, JPEG, PNG, WEBP. Maksimal ukuran 2 MB.
                    </p>

                    @error('logo')
                        <p class="mt-2 flex items-center gap-1.5 text-xs font-medium text-rose-600">
                            <span>⚠</span> {{ $message }}
                        </p>
                    @enderror
                </div>
            </section>

            {{-- Pengaturan tampilan --}}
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
                            Atur kategori, status, dan urutan sponsor.
                        </p>
                    </div>
                </div>

                <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-7">

                    {{-- Kategori sponsor --}}
                    <div>
                        <label for="tier" class="mb-2 block text-sm font-bold text-slate-700">
                            Kategori Sponsor <span class="text-rose-500">*</span>
                        </label>

                        <select id="tier" name="tier" required
                            class="w-full cursor-pointer rounded-xl border border-slate-300 bg-slate-50/60 px-4 py-3 text-sm text-slate-900 outline-none transition hover:border-amber-300 focus:border-amber-500 focus:bg-white focus:ring-4 focus:ring-amber-100">
                            <option value="">Pilih Kategori</option>

                            <option value="platinum" @selected(old('tier') === 'platinum')>
                                Platinum
                            </option>

                            <option value="gold" @selected(old('tier') === 'gold')>
                                Gold
                            </option>

                            <option value="silver" @selected(old('tier') === 'silver')>
                                Silver
                            </option>

                            <option value="bronze" @selected(old('tier') === 'bronze')>
                                Bronze
                            </option>

                            <option value="partner" @selected(old('tier', 'partner') === 'partner')>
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

                        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}"
                            min="0" required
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
                            <option value="1" @selected(old('is_active', '1') == '1')>
                                Aktif - Tampilkan di website
                            </option>

                            <option value="0" @selected(old('is_active') == '0')>
                                Nonaktif - Sembunyikan dari website
                            </option>
                        </select>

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
                        Simpan Sponsor
                    </button>
                </div>
            </div>

        </form>
    </main>

    {{-- Preview logo sebelum form dikirim --}}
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

                        // Bersihkan preview lama agar URL tidak terus menumpuk.
                        if (previewUrl) {
                            URL.revokeObjectURL(previewUrl);
                            previewUrl = null;
                        }

                        if (!file) {
                            logoPreview.classList.add('hidden');
                            logoPlaceholder.classList.remove('hidden');
                            logoFilename.textContent = 'Belum ada file dipilih';
                            return;
                        }

                        // Tampilkan nama file yang dipilih.
                        logoFilename.textContent = file.name;

                        // Pastikan file yang dipilih berupa gambar.
                        if (!file.type.startsWith('image/')) {
                            logoPreview.classList.add('hidden');
                            logoPlaceholder.classList.remove('hidden');
                            return;
                        }

                        // Buat URL sementara untuk menampilkan preview gambar.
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
