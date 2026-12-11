@extends('layouts.admin')

@section('title', 'Detail Berita')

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

            <div class="mt-6 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-white/10 px-3 py-1.5 text-xs font-semibold tracking-wide text-emerald-100 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                        EDITORIAL MANAGEMENT
                    </div>

                    <h1 class="text-2xl font-black tracking-tight sm:text-3xl lg:text-4xl">
                        Detail Berita
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-6 text-emerald-100/80 sm:text-base">
                        Tinjau informasi, konten, dan status publikasi berita Festival Teknologi UNUSIA.
                    </p>
                </div>

                <a href="{{ route('admin.news.edit', $news) }}"
                   class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-white/20 bg-white px-5 py-3 text-sm font-bold text-emerald-950 shadow-lg transition hover:-translate-y-0.5 hover:bg-emerald-50">
                    <span>✏️</span>
                    Edit Berita
                </a>
            </div>
        </div>
    </div>

    {{-- Ringkasan status --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <div class="group relative overflow-hidden rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 to-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-emerald-900/5">
            <div class="pointer-events-none absolute -right-7 -top-7 h-24 w-24 rounded-full bg-emerald-200/40 blur-2xl transition group-hover:bg-emerald-300/50"></div>
            <div class="relative">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-emerald-800">Status Berita</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-lg">📢</span>
                </div>
                <p class="mt-4 text-2xl font-black text-emerald-950">
                    {{ ucfirst($news->status) }}
                </p>
                <p class="mt-1 text-xs text-emerald-700/70">
                    Status publikasi konten
                </p>
            </div>
        </div>

        <div class="group relative overflow-hidden rounded-2xl border border-cyan-100 bg-gradient-to-br from-cyan-50 to-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-cyan-900/5">
            <div class="pointer-events-none absolute -right-7 -top-7 h-24 w-24 rounded-full bg-cyan-200/40 blur-2xl transition group-hover:bg-cyan-300/50"></div>
            <div class="relative">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-cyan-800">Penulis</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-100 text-lg">👤</span>
                </div>
                <p class="mt-4 break-words text-xl font-black text-cyan-950">
                    {{ $news->author?->name ?? 'Tidak diketahui' }}
                </p>
                <p class="mt-1 text-xs text-cyan-700/70">
                    Kontributor berita
                </p>
            </div>
        </div>

        <div class="group relative overflow-hidden rounded-2xl border border-violet-100 bg-gradient-to-br from-violet-50 to-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-violet-900/5 sm:col-span-2 xl:col-span-1">
            <div class="pointer-events-none absolute -right-7 -top-7 h-24 w-24 rounded-full bg-violet-200/40 blur-2xl transition group-hover:bg-violet-300/50"></div>
            <div class="relative">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-violet-800">Kategori</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-lg">🏷️</span>
                </div>
                <p class="mt-4 break-words text-xl font-black text-violet-950">
                    {{ $news->category ?: 'Tanpa kategori' }}
                </p>
                <p class="mt-1 text-xs text-violet-700/70">
                    Klasifikasi konten berita
                </p>
            </div>
        </div>
    </div>

    {{-- Konten utama dan panel informasi --}}
    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">

        {{-- Artikel --}}
        <div class="min-w-0 space-y-6 xl:col-span-2">

            <article class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">

                {{-- Thumbnail --}}
                @if($news->thumbnail)
                    <div class="relative overflow-hidden bg-slate-100">
                        <img
                            src="{{ asset('storage/' . $news->thumbnail) }}"
                            alt="{{ $news->title }}"
                            class="max-h-[480px] w-full object-cover"
                        >
                        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/25 to-transparent"></div>
                    </div>
                @else
                    <div class="flex h-64 items-center justify-center bg-gradient-to-br from-[#06251D] to-emerald-900">
                        <div class="text-center">
                            <div class="text-6xl">📰</div>
                            <p class="mt-3 text-sm font-medium text-emerald-100/70">Tidak ada thumbnail</p>
                        </div>
                    </div>
                @endif

                <div class="p-6 sm:p-8 lg:p-9">

                    {{-- Kategori dan status --}}
                    <div class="flex flex-wrap items-center gap-2">
                        @if($news->category)
                            <span class="rounded-full border border-blue-100 bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">
                                {{ $news->category }}
                            </span>
                        @endif

                        @if($news->status === 'published')
                            <span class="inline-flex items-center gap-2 rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                Published
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2 rounded-full border border-amber-100 bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                Draft
                            </span>
                        @endif
                    </div>

                    {{-- Judul artikel --}}
                    <h2 class="mt-6 break-words text-2xl font-black leading-tight tracking-tight text-slate-900 sm:text-3xl lg:text-4xl">
                        {{ $news->title }}
                    </h2>

                    {{-- Metadata artikel --}}
                    <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2 border-b border-slate-100 pb-6 text-xs text-slate-500 sm:text-sm">
                        <span class="inline-flex items-center gap-2">
                            <span>👤</span>
                            Oleh {{ $news->author?->name ?? 'Tidak diketahui' }}
                        </span>

                        <span class="inline-flex items-center gap-2">
                            <span>🗓️</span>
                            {{ $news->created_at->format('d F Y, H:i') }}
                        </span>
                    </div>

                    {{-- Ringkasan --}}
                    @if($news->excerpt)
                        <div class="relative mt-7 overflow-hidden rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 to-white p-5 sm:p-6">
                            <div class="absolute left-0 top-0 h-full w-1 bg-emerald-600"></div>

                            <p class="mb-2 text-xs font-bold uppercase tracking-wider text-emerald-700">
                                Ringkasan Berita
                            </p>

                            <p class="text-sm font-medium leading-7 text-emerald-950 sm:text-base">
                                {{ $news->excerpt }}
                            </p>
                        </div>
                    @endif

                    {{-- Isi artikel --}}
                    <div class="mt-8">
                        <div class="mb-4 flex items-center gap-3">
                            <span class="h-6 w-1 rounded-full bg-emerald-600"></span>
                            <h3 class="text-base font-bold text-slate-900">Isi Berita</h3>
                        </div>

                        <div class="break-words whitespace-pre-line text-sm leading-8 text-slate-700 sm:text-base">
                            {{ $news->content }}
                        </div>
                    </div>

                    {{-- Informasi akhir artikel --}}
                    <div class="mt-9 border-t border-slate-100 pt-6">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs text-slate-400">
                                FEST.TECH — Festival Teknologi UNUSIA
                            </p>
                            <p class="text-xs text-slate-400">
                                Terakhir diperbarui {{ $news->updated_at->format('d F Y, H:i') }}
                            </p>
                        </div>
                    </div>
                </div>
            </article>
        </div>

        {{-- Sidebar informasi --}}
        <aside class="space-y-6 xl:sticky xl:top-6">

            {{-- Informasi publikasi --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                <div class="border-b border-slate-100 bg-gradient-to-r from-emerald-50/80 to-white px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-lg">
                            📋
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900">Informasi Publikasi</h3>
                            <p class="mt-1 text-xs text-slate-500">Metadata berita</p>
                        </div>
                    </div>
                </div>

                <dl class="divide-y divide-slate-100 px-6">

                    <div class="py-4">
                        <dt class="text-xs font-medium text-slate-400">Status</dt>
                        <dd class="mt-1.5">
                            @if($news->status === 'published')
                                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    Published
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                    Draft
                                </span>
                            @endif
                        </dd>
                    </div>

                    <div class="py-4">
                        <dt class="text-xs font-medium text-slate-400">Tanggal Publikasi</dt>
                        <dd class="mt-1.5 text-sm font-semibold leading-6 text-slate-800">
                            {{ $news->published_at?->format('d F Y, H:i') ?? 'Belum diterbitkan' }}
                        </dd>
                    </div>

                    <div class="py-4">
                        <dt class="text-xs font-medium text-slate-400">Penulis</dt>
                        <dd class="mt-1.5 break-words text-sm font-semibold text-slate-800">
                            {{ $news->author?->name ?? 'Tidak diketahui' }}
                        </dd>
                    </div>

                    <div class="py-4">
                        <dt class="text-xs font-medium text-slate-400">Kategori</dt>
                        <dd class="mt-1.5 break-words text-sm font-semibold text-slate-800">
                            {{ $news->category ?: 'Tanpa kategori' }}
                        </dd>
                    </div>

                    <div class="py-4">
                        <dt class="text-xs font-medium text-slate-400">Slug URL</dt>
                        <dd class="mt-1.5 break-all rounded-xl bg-slate-50 p-3 text-xs font-medium leading-6 text-slate-600">
                            {{ $news->slug }}
                        </dd>
                    </div>

                    <div class="py-4">
                        <dt class="text-xs font-medium text-slate-400">Dibuat pada</dt>
                        <dd class="mt-1.5 text-sm font-medium text-slate-700">
                            {{ $news->created_at->format('d F Y, H:i') }}
                        </dd>
                    </div>

                    <div class="py-4">
                        <dt class="text-xs font-medium text-slate-400">Terakhir diperbarui</dt>
                        <dd class="mt-1.5 text-sm font-medium text-slate-700">
                            {{ $news->updated_at->format('d F Y, H:i') }}
                        </dd>
                    </div>
                </dl>
            </section>

            {{-- Aksi berita --}}
            <section class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-4">
                    <h3 class="font-bold text-slate-900">Aksi Berita</h3>
                    <p class="mt-1 text-xs leading-5 text-slate-500">
                        Kelola konten berita melalui tindakan berikut.
                    </p>
                </div>

                <div class="space-y-3">
                    <a href="{{ route('admin.news.edit', $news) }}"
                       class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-emerald-600 px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-900/10 transition hover:-translate-y-0.5 hover:from-emerald-800 hover:to-emerald-700">
                        <span>✏️</span>
                        Edit Berita
                    </a>

                    <a href="{{ route('admin.news.index') }}"
                       class="inline-flex w-full cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50">
                        Kembali ke Daftar
                    </a>
                </div>
            </section>

            {{-- Hapus berita --}}
            <section class="overflow-hidden rounded-3xl border border-red-200 bg-white shadow-sm">
                <div class="border-b border-red-100 bg-gradient-to-r from-red-50 to-white px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-100 text-lg">
                            🗑️
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900">Hapus Berita</h3>
                            <p class="mt-1 text-xs text-red-600/80">Tindakan pengelolaan konten</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <p class="text-sm leading-6 text-slate-500">
                        Berita akan dipindahkan ke status soft delete dan tidak tampil dalam daftar aktif.
                    </p>

                    <form action="{{ route('admin.news.destroy', $news) }}"
                          method="POST"
                          class="mt-5"
                          data-confirm-delete>
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl border border-red-200 bg-white px-4 py-3 text-sm font-bold text-red-600 transition hover:border-red-300 hover:bg-red-50">
                            <span>🗑️</span>
                            Hapus Berita
                        </button>
                    </form>
                </div>
            </section>

        </aside>
    </div>
</div>
@endsection
