@extends('layouts.admin')

@section('title', 'Tambah Berita')

@section('content')
<div class="mx-auto w-full max-w-7xl space-y-7 px-5 py-6 sm:px-7 sm:py-8 lg:px-9 xl:px-10">

    {{-- Header halaman --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#06251D] via-[#0B3D30] to-[#08745A] p-6 text-white shadow-xl shadow-emerald-950/10 sm:p-8">
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-emerald-300/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 right-1/3 h-52 w-52 rounded-full bg-cyan-300/10 blur-3xl"></div>

        <div class="relative z-10">
            <a
                href="{{ route('admin.news.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-emerald-200 transition hover:text-white"
            >
                <span aria-hidden="true">←</span>
                Kembali ke daftar berita
            </a>

            <div class="mt-7 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-white/10 px-3 py-1.5 text-xs font-semibold tracking-wide text-emerald-100">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        CONTENT MANAGEMENT SYSTEM
                    </div>

                    <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl lg:text-4xl">
                        Tambah Berita
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-emerald-100/80 sm:text-base">
                        Buat konten berita baru untuk membagikan informasi dan perkembangan Festival Teknologi UNUSIA.
                    </p>
                </div>

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white/15 bg-white/10 text-2xl shadow-inner backdrop-blur-sm">
                    📰
                </div>
            </div>
        </div>
    </section>

    {{-- Informasi kesalahan validasi --}}
    @if($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-700 shadow-sm">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-100 font-bold">
                    !
                </span>

                <div>
                    <p class="font-bold">Berita belum dapat disimpan.</p>
                    <p class="mt-1 text-red-600">
                        Ada beberapa bagian yang perlu diperiksa:
                    </p>

                    <ul class="mt-3 list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form
        action="{{ route('admin.news.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-7"
    >
        @csrf

        <div class="grid grid-cols-1 items-start gap-7 xl:grid-cols-3">

            {{-- Kolom utama: isi berita dan thumbnail --}}
            <div class="space-y-7 xl:col-span-2">

                {{-- Informasi berita --}}
                <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white px-6 py-5 sm:px-8">
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-xl text-emerald-700">
                                ✍️
                            </div>

                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold tracking-widest text-emerald-700">01</span>
                                    <h2 class="font-extrabold text-slate-900">
                                        Informasi Berita
                                    </h2>
                                </div>

                                <p class="mt-1 text-sm text-slate-500">
                                    Masukkan judul, ringkasan, dan isi utama publikasi.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6 p-6 sm:p-8">

                        {{-- Judul --}}
                        <div>
                            <label for="title" class="mb-2 block text-sm font-bold text-slate-700">
                                Judul Berita <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                name="title"
                                id="title"
                                value="{{ old('title') }}"
                                required
                                maxlength="255"
                                placeholder="Masukkan judul berita yang menarik"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-emerald-300 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                            >

                            @error('title')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror

                            <p class="mt-2 text-xs text-slate-400">
                                Gunakan judul yang jelas, singkat, dan menggambarkan isi berita.
                            </p>
                        </div>

                        {{-- Ringkasan --}}
                        <div>
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <label for="excerpt" class="block text-sm font-bold text-slate-700">
                                    Ringkasan Berita
                                </label>

                                <span class="text-[11px] font-medium text-slate-400">
                                    Maksimal 1.000 karakter
                                </span>
                            </div>

                            <textarea
                                name="excerpt"
                                id="excerpt"
                                rows="4"
                                maxlength="1000"
                                placeholder="Tuliskan ringkasan singkat yang menggambarkan isi berita..."
                                class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3.5 text-sm leading-relaxed text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-emerald-300 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                            >{{ old('excerpt') }}</textarea>

                            @error('excerpt')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror

                            <p class="mt-2 text-xs text-slate-400">
                                Ringkasan dapat membantu pembaca memahami topik sebelum membuka berita lengkap.
                            </p>
                        </div>

                        {{-- Isi berita --}}
                        <div>
                            <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                                <label for="content" class="block text-sm font-bold text-slate-700">
                                    Isi Berita <span class="text-red-500">*</span>
                                </label>

                                <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 text-[10px] font-bold text-blue-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                                    Editor teks biasa
                                </span>
                            </div>

                            <textarea
                                name="content"
                                id="content"
                                rows="18"
                                required
                                placeholder="Mulai tuliskan isi berita secara lengkap di sini..."
                                class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-4 text-sm leading-8 text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-emerald-300 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                            >{{ old('content') }}</textarea>

                            @error('content')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror

                            <div class="mt-3 flex items-start gap-2 text-xs leading-relaxed text-slate-400">
                                <span class="text-blue-500">ℹ</span>
                                <p>
                                    Isi berita saat ini menggunakan teks biasa. Pisahkan paragraf agar konten lebih nyaman dibaca.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Thumbnail berita --}}
                <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white px-6 py-5 sm:px-8">
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-cyan-100 text-xl text-cyan-700">
                                🖼️
                            </div>

                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold tracking-widest text-cyan-700">02</span>
                                    <h2 class="font-extrabold text-slate-900">
                                        Thumbnail Berita
                                    </h2>
                                </div>

                                <p class="mt-1 text-sm text-slate-500">
                                    Pilih gambar sampul untuk publikasi berita.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-5 p-6 sm:p-8">
                        <div class="rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/70 p-5 transition hover:border-emerald-300 hover:bg-emerald-50/20 sm:p-7">
                            <div class="flex flex-col items-center text-center">
                                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-100 to-cyan-100 text-2xl">
                                    📷
                                </div>

                                <h3 class="mt-4 text-sm font-extrabold text-slate-800">
                                    Unggah Gambar Sampul
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Pilih gambar dari perangkat kamu.
                                </p>
                            </div>

                            <input
                                type="file"
                                name="thumbnail"
                                id="thumbnail"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="mt-5 block w-full cursor-pointer rounded-xl border border-slate-200 bg-white text-sm text-slate-600 transition file:mr-4 file:cursor-pointer file:border-0 file:bg-emerald-100 file:px-5 file:py-3.5 file:font-bold file:text-emerald-800 hover:border-emerald-300 hover:file:bg-emerald-200"
                            >

                            <p class="mt-3 text-center text-xs text-slate-400">
                                Format JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.
                            </p>
                        </div>

                        {{-- Preview thumbnail --}}
                        <div id="thumbnail-preview-wrapper" class="hidden overflow-hidden rounded-2xl border border-emerald-200 bg-emerald-50/30 p-4">
                            <div class="mb-3 flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-bold text-slate-800">
                                        Preview Thumbnail
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        Tampilan gambar yang akan digunakan.
                                    </p>
                                </div>

                                <span class="rounded-full bg-emerald-100 px-3 py-1 text-[10px] font-bold text-emerald-700">
                                    Preview
                                </span>
                            </div>

                            <img
                                id="thumbnail-preview"
                                src=""
                                alt="Preview thumbnail berita"
                                class="max-h-80 w-full rounded-xl bg-slate-100 object-contain"
                            >
                        </div>

                        @error('thumbnail')
                            <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>

            {{-- Kolom samping: pengaturan publikasi --}}
            <aside class="space-y-7 xl:sticky xl:top-6">

                {{-- Pengaturan publikasi --}}
                <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="border-b border-slate-100 bg-gradient-to-r from-emerald-50 to-white px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-xl text-emerald-700">
                                🚀
                            </div>

                            <div>
                                <h2 class="font-extrabold text-slate-900">
                                    Publikasi
                                </h2>

                                <p class="mt-1 text-xs text-slate-500">
                                    Atur status dan jadwal terbit.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-5 p-6">

                        {{-- Status --}}
                        <div>
                            <label for="status" class="mb-2 block text-sm font-bold text-slate-700">
                                Status Berita <span class="text-red-500">*</span>
                            </label>

                            <select
                                name="status"
                                id="status"
                                required
                                class="w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3.5 text-sm text-slate-800 outline-none transition hover:border-emerald-300 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                            >
                                <option value="draft" @selected(old('status', 'draft') === 'draft')>
                                    Draft
                                </option>

                                <option value="published" @selected(old('status') === 'published')>
                                    Published
                                </option>
                            </select>

                            @error('status')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Jadwal publikasi --}}
                        <div id="published-at-wrapper" class="hidden">
                            <label for="published_at" class="mb-2 block text-sm font-bold text-slate-700">
                                Jadwal Publikasi
                            </label>

                            <input
                                type="datetime-local"
                                name="published_at"
                                id="published_at"
                                value="{{ old('published_at') }}"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 py-3.5 text-sm text-slate-800 outline-none transition hover:border-emerald-300 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                            >

                            <p class="mt-2 text-xs leading-relaxed text-slate-400">
                                Kosongkan untuk menerbitkan sekarang.
                            </p>

                            @error('published_at')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="rounded-xl border border-blue-100 bg-blue-50/70 p-4">
                            <div class="flex items-start gap-2.5">
                                <span class="text-lg">💡</span>

                                <p class="text-xs leading-relaxed text-blue-800">
                                    <strong>Tips:</strong> Simpan sebagai Draft jika konten masih perlu diperiksa sebelum dipublikasikan.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Kategori --}}
                <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="border-b border-slate-100 bg-gradient-to-r from-purple-50 to-white px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-purple-100 text-xl text-purple-700">
                                🏷️
                            </div>

                            <div>
                                <h2 class="font-extrabold text-slate-900">
                                    Kategori Berita
                                </h2>

                                <p class="mt-1 text-xs text-slate-500">
                                    Kelompokkan topik publikasi.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <label for="category" class="mb-2 block text-sm font-bold text-slate-700">
                            Kategori
                        </label>

                        <input
                            type="text"
                            name="category"
                            id="category"
                            value="{{ old('category') }}"
                            maxlength="100"
                            placeholder="Contoh: Teknologi"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-purple-300 focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-500/10"
                        >

                        @error('category')
                            <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs leading-relaxed text-slate-400">
                            Contoh: Teknologi, Kompetisi, Kegiatan, Pengumuman.
                        </p>
                    </div>
                </section>

                {{-- Tombol aksi --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <p class="text-sm font-extrabold text-slate-800">
                            Siap menerbitkan berita?
                        </p>

                        <p class="mt-1 text-xs leading-relaxed text-slate-500">
                            Periksa kembali konten sebelum menyimpan.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3">
                        <button
                            type="submit"
                            class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-emerald-600 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-900/15 transition hover:-translate-y-0.5 hover:from-emerald-800 hover:to-emerald-700 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-emerald-500/20"
                        >
                            <span aria-hidden="true">✓</span>
                            Simpan Berita
                        </button>

                        <a
                            href="{{ route('admin.news.index') }}"
                            class="inline-flex w-full cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-800"
                        >
                            Batal
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </form>
</div>

{{-- Interaksi status publikasi dan preview thumbnail --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const statusInput = document.getElementById('status');
        const publishedAtWrapper = document.getElementById('published-at-wrapper');

        const thumbnailInput = document.getElementById('thumbnail');
        const thumbnailPreview = document.getElementById('thumbnail-preview');
        const thumbnailPreviewWrapper = document.getElementById('thumbnail-preview-wrapper');

        let thumbnailObjectUrl = null;

        // Tampilkan jadwal publikasi hanya ketika status Published.
        function togglePublishedAt() {
            publishedAtWrapper.classList.toggle(
                'hidden',
                statusInput.value !== 'published'
            );
        }

        statusInput.addEventListener('change', togglePublishedAt);

        // Atur tampilan awal sesuai status yang dipilih.
        togglePublishedAt();

        // Tampilkan preview thumbnail yang dipilih.
        thumbnailInput.addEventListener('change', function () {
            const file = this.files[0];

            // Lepaskan URL preview sebelumnya agar tidak menumpuk.
            if (thumbnailObjectUrl) {
                URL.revokeObjectURL(thumbnailObjectUrl);
                thumbnailObjectUrl = null;
            }

            if (file) {
                thumbnailObjectUrl = URL.createObjectURL(file);
                thumbnailPreview.src = thumbnailObjectUrl;
                thumbnailPreviewWrapper.classList.remove('hidden');
            } else {
                thumbnailPreview.removeAttribute('src');
                thumbnailPreviewWrapper.classList.add('hidden');
            }
        });

        // Bersihkan URL sementara ketika halaman ditinggalkan.
        window.addEventListener('beforeunload', function () {
            if (thumbnailObjectUrl) {
                URL.revokeObjectURL(thumbnailObjectUrl);
            }
        });
    });
</script>

@endsection
