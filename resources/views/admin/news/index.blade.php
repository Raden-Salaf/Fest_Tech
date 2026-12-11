@extends('layouts.admin')

@section('title', 'Manajemen Berita')

@section('content')
<div class="mx-auto w-full max-w-7xl space-y-7 px-5 py-6 sm:px-7 sm:py-8 lg:px-9 xl:px-10">

    {{-- Header utama halaman --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#06251D] via-[#0B3D30] to-[#08745A] p-6 text-white shadow-xl shadow-emerald-950/10 sm:p-8">
        {{-- Dekorasi cahaya --}}
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-emerald-300/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 right-1/3 h-52 w-52 rounded-full bg-cyan-300/10 blur-3xl"></div>

        <div class="relative z-10 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-white/10 px-3 py-1.5 text-xs font-semibold tracking-wide text-emerald-100">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    CONTENT MANAGEMENT SYSTEM
                </div>

                <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl lg:text-4xl">
                    Manajemen Berita
                </h1>

                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-emerald-100/80 sm:text-base">
                    Kelola informasi, cerita, dan publikasi terbaru Festival Teknologi UNUSIA dalam satu tempat.
                </p>
            </div>

            <a
                href="{{ route('admin.news.create') }}"
                class="inline-flex shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl bg-white px-5 py-3.5 text-sm font-extrabold text-emerald-900 shadow-lg shadow-black/10 transition hover:-translate-y-0.5 hover:bg-emerald-50 hover:shadow-xl"
            >
                <span class="text-lg leading-none">+</span>
                Tambah Berita
            </a>
        </div>
    </section>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800 shadow-sm">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-100 font-bold">
                ✓
            </span>

            <div class="pt-1">
                <p class="font-bold">Berhasil!</p>
                <p class="mt-0.5">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    {{-- Ringkasan berita --}}
    @php
        // Statistik dihitung dari data berita pada halaman yang tersedia.
        // Total keseluruhan tetap menggunakan total paginator.
        $publishedCount = $news->where('status', 'published')->count();
        $draftCount = $news->where('status', '!=', 'published')->count();
        $totalNews = $news->total();

        $publishedPercentage = $totalNews > 0
            ? round(($publishedCount / $totalNews) * 100)
            : 0;
    @endphp

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

        {{-- Total berita --}}
        <div class="news-stat-card group relative overflow-hidden rounded-2xl border border-blue-100 bg-gradient-to-br from-blue-50 via-white to-indigo-50 p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-blue-900/10">
            <div class="pointer-events-none absolute -right-7 -top-7 h-28 w-28 rounded-full bg-blue-400/10 blur-2xl transition group-hover:bg-blue-400/20"></div>

            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-blue-700">
                        Total Berita
                    </p>

                    <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 tabular-nums">
                        {{ $totalNews }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Seluruh berita terdaftar
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-xl text-white shadow-lg shadow-blue-500/20">
                    📰
                </div>
            </div>

            <div class="relative mt-5 h-1.5 overflow-hidden rounded-full bg-blue-100">
                <div class="h-full w-full rounded-full bg-gradient-to-r from-blue-500 to-indigo-500"></div>
            </div>
        </div>

        {{-- Berita terbit --}}
        <div class="news-stat-card group relative overflow-hidden rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 via-white to-teal-50 p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-emerald-900/10">
            <div class="pointer-events-none absolute -right-7 -top-7 h-28 w-28 rounded-full bg-emerald-400/10 blur-2xl transition group-hover:bg-emerald-400/20"></div>

            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-emerald-700">
                        Berita Terbit
                    </p>

                    <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 tabular-nums">
                        {{ $publishedCount }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Berita berstatus published
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-xl text-white shadow-lg shadow-emerald-500/20">
                    ✓
                </div>
            </div>

            <div class="relative mt-5 h-1.5 overflow-hidden rounded-full bg-emerald-100">
                <div
                    class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-500 transition-all duration-700"
                    style="width: {{ $publishedPercentage }}%"
                ></div>
            </div>
        </div>

        {{-- Berita draft --}}
        <div class="news-stat-card group relative overflow-hidden rounded-2xl border border-amber-100 bg-gradient-to-br from-amber-50 via-white to-orange-50 p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-amber-900/10 sm:col-span-2 xl:col-span-1">
            <div class="pointer-events-none absolute -right-7 -top-7 h-28 w-28 rounded-full bg-amber-400/10 blur-2xl transition group-hover:bg-amber-400/20"></div>

            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-amber-700">
                        Berita Draft
                    </p>

                    <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 tabular-nums">
                        {{ $draftCount }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Berita belum dipublikasikan
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-xl text-white shadow-lg shadow-amber-500/20">
                    ✎
                </div>
            </div>

            <div class="relative mt-5 h-1.5 overflow-hidden rounded-full bg-amber-100">
                <div
                    class="h-full rounded-full bg-gradient-to-r from-amber-400 to-orange-500 transition-all duration-700"
                    style="width: {{ $totalNews > 0 ? round(($draftCount / $totalNews) * 100) : 0 }}%"
                ></div>
            </div>
        </div>
    </section>

    {{-- Daftar berita --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">

        {{-- Header tabel --}}
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-xl text-emerald-700">
                    📚
                </div>

                <div>
                    <h2 class="font-extrabold text-slate-900">
                        Daftar Berita
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Total {{ $news->total() }} berita terdaftar
                    </p>
                </div>
            </div>

            <div class="inline-flex w-fit items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-500">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Data publikasi
            </div>
        </div>

        @if($news->isEmpty())

            {{-- Tampilan ketika belum ada berita --}}
            <div class="px-6 py-16 text-center sm:py-20">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-emerald-100 to-cyan-100 text-4xl shadow-inner">
                    📰
                </div>

                <h3 class="mt-5 text-lg font-extrabold text-slate-900">
                    Belum Ada Berita
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-500">
                    Belum ada berita yang terdaftar. Mulai buat publikasi pertama untuk website Festival Teknologi UNUSIA.
                </p>

                <a
                    href="{{ route('admin.news.create') }}"
                    class="mt-6 inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-900/15 transition hover:-translate-y-0.5 hover:from-emerald-800 hover:to-emerald-700"
                >
                    <span class="text-lg">+</span>
                    Buat Berita Pertama
                </a>
            </div>

        @else

            {{-- Tampilan desktop --}}
            <div class="hidden overflow-x-auto lg:block">
                <table class="w-full min-w-[1000px] text-left">
                    <thead class="bg-slate-50/80 text-[11px] font-extrabold uppercase tracking-widest text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Berita</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Penulis</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach($news as $item)
                            <tr class="group transition duration-200 hover:bg-emerald-50/30">

                                {{-- Identitas berita --}}
                                <td class="px-6 py-5">
                                    <div class="flex min-w-0 items-center gap-4">
                                        @if($item->thumbnail)
                                            <img
                                                src="{{ asset('storage/' . $item->thumbnail) }}"
                                                alt="{{ $item->title }}"
                                                class="h-16 w-24 shrink-0 rounded-xl border border-slate-100 object-cover shadow-sm transition duration-300 group-hover:scale-[1.03]"
                                            >
                                        @else
                                            <div class="flex h-16 w-24 shrink-0 items-center justify-center rounded-xl border border-slate-100 bg-gradient-to-br from-slate-100 to-slate-200 text-2xl text-slate-400">
                                                📰
                                            </div>
                                        @endif

                                        <div class="min-w-0 max-w-xs">
                                            <a
                                                href="{{ route('admin.news.show', $item) }}"
                                                class="line-clamp-2 text-sm font-extrabold leading-relaxed text-slate-800 transition hover:text-emerald-700"
                                            >
                                                {{ $item->title }}
                                            </a>

                                            <p class="mt-1.5 truncate text-xs text-slate-400">
                                                /{{ $item->slug }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Kategori --}}
                                <td class="px-6 py-5">
                                    <span class="inline-flex max-w-36 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-600">
                                        {{ $item->category ?: 'Tanpa kategori' }}
                                    </span>
                                </td>

                                {{-- Penulis --}}
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-2.5">
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-100 to-indigo-100 text-xs font-extrabold text-indigo-700">
                                            {{ strtoupper(substr($item->author?->name ?? '?', 0, 1)) }}
                                        </div>

                                        <span class="max-w-32 truncate text-sm font-medium text-slate-600">
                                            {{ $item->author?->name ?? 'Tidak diketahui' }}
                                        </span>
                                    </div>
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-5">
                                    @if($item->status === 'published')
                                        <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Published
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Draft
                                        </span>
                                    @endif
                                </td>

                                {{-- Tanggal --}}
                                <td class="px-6 py-5">
                                    <div class="text-sm font-semibold text-slate-600">
                                        {{ $item->created_at->format('d M Y') }}
                                    </div>

                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $item->created_at->format('H:i') }}
                                    </p>
                                </td>

                                {{-- Aksi --}}
                                <td class="px-6 py-5">
                                    <div class="flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('admin.news.show', $item) }}"
                                            class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-green-50/50 px-3 py-2 text-xs font-bold text-green-600 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700"
                                        >
                                            Detail
                                        </a>

                                        <a
                                            href="{{ route('admin.news.edit', $item) }}"
                                            class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-blue-200 bg-blue-50/50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-100"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.news.destroy', $item) }}"
                                            method="POST"
                                            data-confirm-delete
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-red-200 bg-red-50/50 px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-100"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Tampilan mobile dan tablet --}}
            <div class="divide-y divide-slate-100 lg:hidden">
                @foreach($news as $item)
                    <article class="p-5 transition hover:bg-slate-50/70 sm:p-6">
                        <div class="flex gap-4">
                            @if($item->thumbnail)
                                <img
                                    src="{{ asset('storage/' . $item->thumbnail) }}"
                                    alt="{{ $item->title }}"
                                    class="h-24 w-28 shrink-0 rounded-xl border border-slate-100 object-cover shadow-sm sm:h-28 sm:w-36"
                                >
                            @else
                                <div class="flex h-24 w-28 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 text-3xl text-slate-400 sm:h-28 sm:w-36">
                                    📰
                                </div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <div class="mb-2 flex flex-wrap items-center gap-2">
                                    @if($item->status === 'published')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-bold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Published
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-bold text-amber-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Draft
                                        </span>
                                    @endif
                                </div>

                                <a
                                    href="{{ route('admin.news.show', $item) }}"
                                    class="line-clamp-2 text-sm font-extrabold leading-relaxed text-slate-800 transition hover:text-emerald-700 sm:text-base"
                                >
                                    {{ $item->title }}
                                </a>

                                <p class="mt-1.5 line-clamp-1 text-xs text-slate-400">
                                    /{{ $item->slug }}
                                </p>

                                <p class="mt-2 text-xs text-slate-500">
                                    {{ $item->created_at->format('d M Y') }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate text-xs font-semibold text-slate-600">
                                    {{ $item->category ?: 'Tanpa kategori' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    Oleh {{ $item->author?->name ?? 'Tidak diketahui' }}
                                </p>
                            </div>

                            <div class="flex shrink-0 items-center gap-2">
                                <a
                                    href="{{ route('admin.news.show', $item) }}"
                                    class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700"
                                >
                                    Detail
                                </a>

                                <a
                                    href="{{ route('admin.news.edit', $item) }}"
                                    class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-100"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.news.destroy', $item) }}"
                                    method="POST"
                                    data-confirm-delete
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-100"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="border-t border-slate-100 bg-slate-50/50 px-5 py-5 sm:px-8">
                {{ $news->links() }}
            </div>
        @endif
    </section>
</div>

{{-- Animasi kartu statistik --}}
<style>
    @media (prefers-reduced-motion: no-preference) {
        .news-stat-card {
            animation: news-stat-enter 550ms ease both;
        }

        .news-stat-card:nth-child(2) {
            animation-delay: 90ms;
        }

        .news-stat-card:nth-child(3) {
            animation-delay: 180ms;
        }

        @keyframes news-stat-enter {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .news-stat-card {
            animation: none;
        }
    }
</style>
@endsection
