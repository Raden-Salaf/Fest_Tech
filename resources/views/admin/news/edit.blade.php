@extends('layouts.admin')

@section('title', 'Edit Berita')

@section('content')
<div class="mx-auto w-full max-w-7xl space-y-7 px-5 py-6 sm:px-7 sm:py-8 lg:px-9 xl:px-10">

    {{-- Header halaman --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#06251D] via-[#0B3B2D] to-emerald-900 p-6 text-white shadow-xl shadow-emerald-950/10 sm:p-8">
        <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-emerald-400/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/3 h-56 w-56 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="relative z-10">
            <a href="{{ route('admin.news.index') }}"
               class="inline-flex items-center gap-2 text-sm font-medium text-emerald-100 transition hover:text-white">
                <span aria-hidden="true">←</span>
                Kembali ke daftar berita
            </a>

            <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-white/10 px-3 py-1.5 text-xs font-semibold tracking-wide text-emerald-100 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                        EDITORIAL MANAGEMENT
                    </div>

                    <h1 class="text-2xl font-black tracking-tight sm:text-3xl lg:text-4xl">
                        Edit Berita
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-6 text-emerald-100/80 sm:text-base">
                        Perbarui informasi dan konten berita Festival Teknologi UNUSIA.
                        Pastikan setiap informasi tetap akurat dan relevan.
                    </p>
                </div>

                <div class="rounded-2xl border border-white/10 bg-white/10 px-4 py-3 backdrop-blur-sm">
                    <p class="text-xs font-medium text-emerald-100/70">Status saat ini</p>
                    <p class="mt-1 text-sm font-bold text-white">
                        {{ ucfirst($news->status) }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Notifikasi kesalahan validasi --}}
    @if($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-700 shadow-sm">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-100 text-lg">
                    !
                </span>

                <div>
                    <p class="font-bold">Ada beberapa input yang perlu diperbaiki.</p>
                    <ul class="mt-2 list-inside list-disc space-y-1 text-red-600">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.news.update', $news) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">

            {{-- Kolom utama --}}
            <div class="space-y-6 xl:col-span-2">

                {{-- Informasi berita --}}
                <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm transition hover:shadow-md">
                    <div class="border-b border-slate-100 bg-gradient-to-r from-emerald-50/80 to-white px-6 py-5 sm:px-7">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-100 text-xl text-emerald-800">
                                ✍️
                            </div>
                            <div>
                                <h2 class="font-bold text-slate-900">Informasi Berita</h2>
                                <p class="mt-1 text-xs text-slate-500">
                                    Perbarui informasi utama konten berita.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6 p-6 sm:p-7">

                        {{-- Judul --}}
                        <div>
                            <label for="title" class="mb-2 block text-sm font-semibold text-slate-700">
                                Judul Berita <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                name="title"
                                id="title"
                                value="{{ old('title', $news->title) }}"
                                required
                                maxlength="255"
                                placeholder="Masukkan judul berita..."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                            >

                            @error('title')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Ringkasan --}}
                        <div>
                            <label for="excerpt" class="mb-2 block text-sm font-semibold text-slate-700">
                                Ringkasan Berita
                            </label>

                            <textarea
                                name="excerpt"
                                id="excerpt"
                                rows="3"
                                maxlength="1000"
                                placeholder="Tuliskan ringkasan singkat berita..."
                                class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm leading-6 text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                            >{{ old('excerpt', $news->excerpt) }}</textarea>

                            <div class="mt-2 flex items-center justify-between gap-3">
                                <p class="text-xs text-slate-400">Ringkasan singkat untuk memperkenalkan isi berita.</p>
                                <p class="shrink-0 text-xs text-slate-400">Maks. 1000 karakter</p>
                            </div>

                            @error('excerpt')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Isi berita --}}
                        <div>
                            <label for="content" class="mb-2 block text-sm font-semibold text-slate-700">
                                Isi Berita <span class="text-red-500">*</span>
                            </label>

                            <textarea
                                name="content"
                                id="content"
                                rows="16"
                                required
                                placeholder="Tuliskan isi berita secara lengkap..."
                                class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm leading-7 text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                            >{{ old('content', $news->content) }}</textarea>

                            <p class="mt-2 text-xs text-slate-400">
                                Gunakan paragraf yang jelas agar berita nyaman dibaca.
                            </p>

                            @error('content')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Slug --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Slug URL
                            </label>

                            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-100/80 px-4 py-3.5">
                                <span class="text-emerald-700">🔗</span>
                                <p class="break-all text-sm font-medium text-slate-600">
                                    {{ $news->slug }}
                                </p>
                            </div>

                            <p class="mt-2 text-xs leading-5 text-slate-400">
                                Slug akan dibuat otomatis berdasarkan judul terbaru saat berita disimpan.
                            </p>
                        </div>
                    </div>
                </section>

                {{-- Thumbnail berita --}}
                <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm transition hover:shadow-md">
                    <div class="border-b border-slate-100 bg-gradient-to-r from-cyan-50/70 to-white px-6 py-5 sm:px-7">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-cyan-100 text-xl text-cyan-800">
                                🖼️
                            </div>
                            <div>
                                <h2 class="font-bold text-slate-900">Thumbnail Berita</h2>
                                <p class="mt-1 text-xs text-slate-500">
                                    Kelola gambar utama yang ditampilkan pada berita.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-5 p-6 sm:p-7">

                        {{-- Thumbnail yang tersimpan --}}
                        @if($news->thumbnail)
                            <div>
                                <div class="mb-3 flex items-center justify-between gap-3">
                                    <p class="text-sm font-semibold text-slate-700">Thumbnail saat ini</p>
                                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        Tersimpan
                                    </span>
                                </div>

                                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                                    <img
                                        src="{{ asset('storage/' . $news->thumbnail) }}"
                                        alt="{{ $news->title }}"
                                        class="max-h-80 w-full object-cover"
                                    >
                                </div>
                            </div>
                        @else
                            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-5 py-8 text-center">
                                <div class="text-3xl">🖼️</div>
                                <p class="mt-2 text-sm font-semibold text-slate-600">Belum ada thumbnail</p>
                                <p class="mt-1 text-xs text-slate-400">Unggah gambar untuk melengkapi berita.</p>
                            </div>
                        @endif

                        {{-- Input gambar baru --}}
                        <div>
                            <label for="thumbnail" class="mb-2 block text-sm font-semibold text-slate-700">
                                Ganti Thumbnail
                            </label>

                            <input
                                type="file"
                                name="thumbnail"
                                id="thumbnail"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="block w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-600 transition file:mr-4 file:cursor-pointer file:border-0 file:bg-emerald-100 file:px-5 file:py-3.5 file:text-sm file:font-bold file:text-emerald-800 hover:file:bg-emerald-200"
                            >

                            <p class="mt-2 text-xs leading-5 text-slate-400">
                                JPG, JPEG, PNG, atau WebP. Maksimal 2 MB. Kosongkan jika tidak ingin mengganti gambar.
                            </p>

                            @error('thumbnail')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Preview gambar baru --}}
                        <div id="thumbnail-preview-wrapper" class="hidden">
                            <div class="mb-3 flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full bg-cyan-500"></span>
                                <p class="text-sm font-semibold text-slate-700">Preview thumbnail baru</p>
                            </div>

                            <div class="overflow-hidden rounded-2xl border border-cyan-200 bg-cyan-50/40 p-2">
                                <img
                                    id="thumbnail-preview"
                                    src=""
                                    alt="Preview thumbnail baru"
                                    class="max-h-80 w-full rounded-xl object-cover"
                                >
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Kolom pengaturan --}}
            <div class="space-y-6 xl:sticky xl:top-6">

                {{-- Publikasi --}}
                <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="border-b border-slate-100 bg-gradient-to-r from-emerald-50/80 to-white px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-lg">
                                🚀
                            </div>
                            <div>
                                <h2 class="font-bold text-slate-900">Pengaturan Publikasi</h2>
                                <p class="mt-1 text-xs text-slate-500">Atur status dan jadwal berita.</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-5 p-6">

                        {{-- Status --}}
                        <div>
                            <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">
                                Status Berita <span class="text-red-500">*</span>
                            </label>

                            <select
                                name="status"
                                id="status"
                                required
                                class="w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm text-slate-800 outline-none transition hover:border-slate-300 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                            >
                                <option value="draft" @selected(old('status', $news->status) === 'draft')>
                                    Draft
                                </option>
                                <option value="published" @selected(old('status', $news->status) === 'published')>
                                    Published
                                </option>
                            </select>

                            @error('status')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Jadwal publikasi --}}
                        <div id="published-at-wrapper">
                            <label for="published_at" class="mb-2 block text-sm font-semibold text-slate-700">
                                Jadwal Publikasi
                            </label>

                            <input
                                type="datetime-local"
                                name="published_at"
                                id="published_at"
                                value="{{ old('published_at', $news->published_at?->format('Y-m-d\TH:i')) }}"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-3.5 text-sm text-slate-800 outline-none transition focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                            >

                            <p class="mt-2 text-xs leading-5 text-slate-400">
                                Isi tanggal dan waktu jika ingin mengatur jadwal publikasi.
                            </p>

                            @error('published_at')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="rounded-xl border border-emerald-100 bg-emerald-50/70 p-4">
                            <div class="flex items-start gap-3">
                                <span class="text-lg">💡</span>
                                <p class="text-xs leading-5 text-emerald-800">
                                    Pilih <strong>Draft</strong> untuk menyimpan berita tanpa menampilkannya secara publik.
                                    Pilih <strong>Published</strong> untuk menerbitkan berita.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Kategori --}}
                <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="border-b border-slate-100 bg-gradient-to-r from-violet-50/80 to-white px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-lg">
                                🏷️
                            </div>
                            <div>
                                <h2 class="font-bold text-slate-900">Kategori</h2>
                                <p class="mt-1 text-xs text-slate-500">Kelompokkan berita.</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <label for="category" class="mb-2 block text-sm font-semibold text-slate-700">
                            Kategori Berita
                        </label>

                        <input
                            type="text"
                            name="category"
                            id="category"
                            value="{{ old('category', $news->category) }}"
                            maxlength="100"
                            placeholder="Contoh: Teknologi"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        >

                        @error('category')
                            <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- Tombol aksi --}}
                <section class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                    <div class="mb-4">
                        <h2 class="font-bold text-slate-900">Simpan Perubahan</h2>
                        <p class="mt-1 text-xs leading-5 text-slate-500">
                            Periksa kembali informasi sebelum menyimpan pembaruan berita.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3">
                        <button
                            type="submit"
                            class="group inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-emerald-600 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-900/15 transition duration-300 hover:-translate-y-0.5 hover:from-emerald-800 hover:to-emerald-700 hover:shadow-xl hover:shadow-emerald-900/20"
                        >
                            <span>Simpan Perubahan</span>
                            <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                        </button>

                        <a
                            href="{{ route('admin.news.index') }}"
                            class="inline-flex w-full cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-800"
                        >
                            Batal
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Ambil elemen pengaturan publikasi.
        const statusInput = document.getElementById('status');
        const publishedAtWrapper = document.getElementById('published-at-wrapper');

        // Ambil elemen upload dan preview thumbnail.
        const thumbnailInput = document.getElementById('thumbnail');
        const thumbnailPreview = document.getElementById('thumbnail-preview');
        const thumbnailPreviewWrapper = document.getElementById('thumbnail-preview-wrapper');

        // Simpan URL preview sebelumnya agar dapat dibersihkan.
        let previewObjectUrl = null;

        // Tampilkan jadwal publikasi hanya ketika status Published.
        function togglePublishedAt() {
            publishedAtWrapper.classList.toggle(
                'hidden',
                statusInput.value !== 'published'
            );
        }

        // Jalankan saat halaman dibuka dan ketika status berubah.
        statusInput.addEventListener('change', togglePublishedAt);
        togglePublishedAt();

        // Tampilkan preview ketika admin memilih gambar baru.
        thumbnailInput.addEventListener('change', function () {
            const file = this.files[0];

            // Bersihkan URL preview sebelumnya agar tidak membebani memori.
            if (previewObjectUrl) {
                URL.revokeObjectURL(previewObjectUrl);
                previewObjectUrl = null;
            }

            if (file) {
                previewObjectUrl = URL.createObjectURL(file);
                thumbnailPreview.src = previewObjectUrl;
                thumbnailPreviewWrapper.classList.remove('hidden');
            } else {
                thumbnailPreview.removeAttribute('src');
                thumbnailPreviewWrapper.classList.add('hidden');
            }
        });

        // Bersihkan URL preview ketika halaman ditinggalkan.
        window.addEventListener('beforeunload', function () {
            if (previewObjectUrl) {
                URL.revokeObjectURL(previewObjectUrl);
            }
        });
    });
</script>
@endsection
