@extends('layouts.app')

@section('title', 'Berita - Festival Teknologi UNUSIA')

@section('content')
@php
    $newsItems = $news->getCollection();
    $featuredNews = $newsItems->first();
    $otherNews = $newsItems->skip(1)->take(3);
    $additionalNews = $newsItems->skip(4);
@endphp

<div class="min-h-screen bg-[#F5F8F6]">

    {{-- Editorial header --}}
    <section class="relative overflow-hidden bg-[#06251D] px-5 py-14 text-white sm:px-8 lg:px-12 lg:py-20">
        <div class="pointer-events-none absolute -right-20 -top-40 h-[500px] w-[500px] rounded-full border-[70px] border-emerald-400/5"></div>
        <div class="pointer-events-none absolute -bottom-40 left-1/3 h-80 w-80 rounded-full bg-emerald-500/10 blur-[100px]"></div>

        <div class="relative mx-auto max-w-7xl">
            <div class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-emerald-300">
                <span class="h-px w-8 bg-emerald-400"></span>
                Festival Teknologi UNUSIA
            </div>

            <div class="mt-6 flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <div>
                    <h1 class="text-4xl font-black tracking-tight sm:text-5xl lg:text-6xl">
                        Berita<span class="text-emerald-400">.</span>
                    </h1>

                    <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300 sm:text-base">
                        Informasi terbaru, cerita, dan perkembangan seputar
                        Festival Teknologi UNUSIA.
                    </p>
                </div>

                <div class="hidden border-l border-white/20 pl-5 md:block">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-300">
                        Stay Informed
                    </p>
                    <p class="mt-1 text-sm text-slate-300">
                        Ideas become innovation.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- News editorial section --}}
    <section class="px-5 py-12 sm:px-8 lg:px-12 lg:py-16">
        <div class="mx-auto max-w-7xl">

            <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-emerald-700">
                        Latest Updates
                    </p>

                    <h2 class="mt-2 text-2xl font-black tracking-tight text-[#10251E] sm:text-3xl">
                        Informasi Terbaru
                    </h2>
                </div>

                @if ($news->total() > 0)
                    <p class="text-sm text-slate-500">
                        Menampilkan {{ $news->firstItem() }}–{{ $news->lastItem() }}
                        dari {{ $news->total() }} berita
                    </p>
                @endif
            </div>

            @if ($featuredNews)
                <div class="grid gap-6 lg:grid-cols-[1.15fr_0.85fr]">

                    {{-- Featured news --}}
                    <a
                        href="{{ route('berita.show', $featuredNews->slug) }}"
                        class="group relative flex min-h-[420px] flex-col justify-end overflow-hidden rounded-2xl bg-[#06251D] shadow-lg shadow-slate-900/10 sm:min-h-[500px]"
                    >
                        @if ($featuredNews->thumbnail)
                            <img
                                src="{{ asset('storage/' . $featuredNews->thumbnail) }}"
                                alt="{{ $featuredNews->title }}"
                                class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105"
                            >
                        @else
                            <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-[#0B382B] to-[#031A14]">
                                <span class="text-7xl text-emerald-400/50">✦</span>
                            </div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-[#031A14] via-[#031A14]/55 to-transparent"></div>

                        <div class="relative z-10 p-6 sm:p-9">
                            <div class="mb-4 flex flex-wrap items-center gap-3">
                                @if ($featuredNews->category)
                                    <span class="rounded-md bg-emerald-500 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-[#03251B]">
                                        {{ $featuredNews->category }}
                                    </span>
                                @endif

                                <span class="text-xs font-medium text-white/80">
                                    {{ $featuredNews->published_at->translatedFormat('d M Y') }}
                                </span>
                            </div>

                            <h3 class="max-w-2xl text-2xl font-black leading-tight text-white sm:text-3xl lg:text-4xl">
                                {{ $featuredNews->title }}
                            </h3>

                            <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-200">
                                {{ $featuredNews->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($featuredNews->content), 160) }}
                            </p>

                            <div class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-emerald-300 transition group-hover:gap-4">
                                Baca selengkapnya
                                <span aria-hidden="true">→</span>
                            </div>
                        </div>
                    </a>

                    {{-- Three other news --}}
                    <div class="flex flex-col gap-5">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                            <h3 class="text-lg font-black text-[#10251E]">
                                Berita lainnya
                            </h3>

                            <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">
                                Updates
                            </span>
                        </div>

                        @forelse ($otherNews as $item)
                            <a
                                href="{{ route('berita.show', $item->slug) }}"
                                class="group grid grid-cols-[112px_1fr] gap-4 rounded-xl border border-slate-200/80 bg-white p-3 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md sm:grid-cols-[145px_1fr]"
                            >
                                <div class="h-28 overflow-hidden rounded-lg bg-[#0B382B] sm:h-32">
                                    @if ($item->thumbnail)
                                        <img
                                            src="{{ asset('storage/' . $item->thumbnail) }}"
                                            alt="{{ $item->title }}"
                                            class="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                                        >
                                    @else
                                        <div class="flex h-full items-center justify-center text-3xl text-emerald-300">
                                            ✦
                                        </div>
                                    @endif
                                </div>

                                <div class="flex min-w-0 flex-col justify-center py-1">
                                    <div class="mb-2 flex flex-wrap items-center gap-2">
                                        @if ($item->category)
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">
                                                {{ $item->category }}
                                            </span>
                                        @endif

                                        <span class="text-[10px] text-slate-400">
                                            {{ $item->published_at->translatedFormat('d M Y') }}
                                        </span>
                                    </div>

                                    <h4 class="line-clamp-2 text-sm font-extrabold leading-snug text-[#10251E] transition group-hover:text-emerald-700 sm:text-base">
                                        {{ $item->title }}
                                    </h4>

                                    <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-slate-500">
                                        {{ $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->content), 90) }}
                                    </p>

                                    <span class="mt-2 text-xs font-bold text-emerald-700">
                                        Baca selengkapnya →
                                    </span>
                                </div>
                            </a>
                        @empty
                            <div class="flex flex-1 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center">
                                <div>
                                    <p class="font-semibold text-slate-700">
                                        Belum ada berita lainnya
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Berita berikutnya akan muncul di sini.
                                    </p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Additional news --}}
                @if ($additionalNews->isNotEmpty())
                    <div class="mt-12">
                        <div class="mb-6 flex items-center gap-4">
                            <h3 class="text-xl font-black text-[#10251E]">
                                Jelajahi Berita
                            </h3>
                            <span class="h-px flex-1 bg-slate-200"></span>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($additionalNews as $item)
                                <a
                                    href="{{ route('berita.show', $item->slug) }}"
                                    class="group overflow-hidden rounded-xl border border-slate-200 bg-white transition duration-300 hover:-translate-y-1 hover:shadow-lg"
                                >
                                    <div class="h-48 overflow-hidden bg-[#0B382B]">
                                        @if ($item->thumbnail)
                                            <img
                                                src="{{ asset('storage/' . $item->thumbnail) }}"
                                                alt="{{ $item->title }}"
                                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                            >
                                        @else
                                            <div class="flex h-full items-center justify-center text-5xl text-emerald-300">
                                                ✦
                                            </div>
                                        @endif
                                    </div>

                                    <div class="p-5">
                                        <p class="text-xs font-semibold text-emerald-700">
                                            {{ $item->category ?: 'Festival Teknologi' }}
                                            <span class="mx-1 text-slate-300">·</span>
                                            {{ $item->published_at->translatedFormat('d M Y') }}
                                        </p>

                                        <h4 class="mt-3 line-clamp-2 text-lg font-extrabold leading-snug text-[#10251E] transition group-hover:text-emerald-700">
                                            {{ $item->title }}
                                        </h4>

                                        <p class="mt-3 line-clamp-3 text-sm leading-6 text-slate-500">
                                            {{ $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->content), 120) }}
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Pagination --}}
                @if ($news->hasPages())
                    <div class="mt-12 border-t border-slate-200 pt-8">
                        {{ $news->links() }}
                    </div>
                @endif

            @else
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-24 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-3xl text-emerald-700">
                        ✦
                    </div>

                    <h3 class="mt-6 text-xl font-black text-[#10251E]">
                        Belum Ada Berita
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-7 text-slate-500">
                        Informasi dan berita terbaru Festival Teknologi UNUSIA
                        akan ditampilkan di halaman ini.
                    </p>
                </div>
            @endif

        </div>
    </section>
</div>
@endsection
