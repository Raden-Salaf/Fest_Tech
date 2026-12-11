
@extends('layouts.app')

@section('title', 'Kompetisi - Festival Teknologi UNUSIA')

@section('content')

<div class="min-h-screen bg-[#F3F8F5]">

    {{-- HERO COMPETITION --}}
    <section class="relative isolate flex min-h-[460px] items-center overflow-hidden bg-[#031A14] sm:min-h-[420px] md:min-h-[420px]">

        {{-- Responsive hero image: desktop dan mobile --}}
        <picture class="absolute inset-0 h-full w-full">
            <source
                media="(min-width: 768px)"
                srcset="{{ asset('images/competition-hero-desktop.png') }}"
            >

            <img
                src="{{ asset('images/competition-trophy.png') }}"
                alt="Piala Festival Teknologi UNUSIA"
                fetchpriority="high"
                class="h-full w-full object-cover object-center"
            >
        </picture>

        {{-- Overlay untuk menyatukan gambar dengan area teks --}}
        <div class="absolute inset-0 bg-gradient-to-r from-[#031A14]/95 via-[#031A14]/75 to-[#031A14]/15"></div>

        {{-- Overlay khusus mobile --}}
        <div class="absolute inset-0 bg-gradient-to-t from-[#031A14]/65 via-transparent to-[#031A14]/20 md:hidden"></div>

        {{-- Hero content --}}
        <div class="relative z-10 mx-auto w-full max-w-7xl px-5 py-14 sm:px-8 sm:py-16 lg:px-12">

            <div class="max-w-[620px]">

                <div class="mb-5 flex items-center gap-3">
                    <span class="h-[2px] w-9 bg-emerald-400"></span>

                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-300 sm:text-sm">
                        Festival Teknologi UNUSIA
                    </p>
                </div>

                <h1 class="text-4xl font-black leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Explore Your
                    <span class="block text-emerald-400">
                        Potential.
                    </span>
                </h1>

                <p class="mt-5 max-w-xl text-sm leading-7 text-slate-200 sm:text-base">
                    Temukan kompetisi yang sesuai dengan minat dan kemampuanmu.
                    Tunjukkan kreativitas dan asah kemampuanmu.
                </p>

                <a
                    href="#daftar-kompetisi"
                    class="mt-7 inline-flex items-center gap-3 rounded-full bg-emerald-500 px-7 py-3.5 text-sm font-bold text-[#03251B] shadow-lg shadow-emerald-950/20 transition duration-300 hover:-translate-y-0.5 hover:bg-emerald-400"
                >
                    Jelajahi Kompetisi
                    <span aria-hidden="true">→</span>
                </a>

            </div>

        </div>
    </section>


    {{-- COMPETITION LIST --}}
    <section
        id="daftar-kompetisi"
        class="scroll-mt-24 px-5 py-12 sm:px-8 sm:py-14 lg:px-12 lg:py-16"
    >

        <div class="mx-auto max-w-7xl">

            {{-- Section heading --}}
            <div class="mb-9 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">

                <div>
                    <p class="inline-flex rounded-full bg-emerald-100 px-4 py-1.5 text-xs font-bold text-emerald-800">
                        Find Your Challenge
                    </p>

                    <h2 class="mt-3 text-3xl font-black tracking-tight text-[#10251E] sm:text-4xl">
                        Daftar Kompetisi
                    </h2>

                    <p class="mt-3 text-sm leading-7 text-slate-600 sm:text-base">
                        Pilih tantanganmu dan mulai perjalanan inovasimu.
                    </p>
                </div>

                <div class="inline-flex w-fit items-center gap-3 rounded-full bg-emerald-100/80 px-5 py-3">
                    <span class="text-lg" aria-hidden="true">🏆</span>

                    <span class="text-sm font-bold text-[#10251E]">
                        {{ $competitions->count() }} Kompetisi
                    </span>
                </div>

            </div>


            {{-- Competition cards --}}
            @if ($competitions->count() > 0)

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach ($competitions as $competition)

                        <article class="group flex h-full flex-col overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-950/10">

                            {{-- Card thumbnail --}}
                            <div class="relative h-48 overflow-hidden bg-[#06251D] sm:h-52">

                                @if ($competition->thumbnail)

                                    <img
                                        src="{{ asset('storage/' . $competition->thumbnail) }}"
                                        alt="{{ $competition->name }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                                    >

                                @else

                                    <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-[#0B382B] to-[#031A14]">
                                        <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full border-[25px] border-emerald-400/10"></div>
                                        <div class="absolute -bottom-16 -left-10 h-48 w-48 rounded-full bg-emerald-500/10 blur-2xl"></div>

                                        <span class="relative text-6xl font-black tracking-tighter text-emerald-400/80">
                                            FT<span class="text-white">.</span>
                                        </span>
                                    </div>

                                @endif

                                <div class="absolute inset-0 bg-gradient-to-t from-[#031A14]/30 to-transparent"></div>

                                <div class="absolute left-4 top-4">
                                    <span class="inline-flex rounded-full bg-emerald-400 px-4 py-1.5 text-xs font-bold text-[#03251B] shadow-sm">
                                        {{ $competition->type === 'team' ? 'Tim' : 'Individu' }}
                                    </span>
                                </div>

                                <div class="absolute right-4 top-4">
                                    <span class="inline-flex rounded-full bg-white/95 px-4 py-1.5 text-xs font-bold text-[#10251E] shadow-sm">
                                        {{ str_replace('_', ' ', $competition->status) }}
                                    </span>
                                </div>

                            </div>


                            {{-- Card content --}}
                            <div class="flex flex-1 flex-col p-5">

                                <h3 class="line-clamp-2 min-h-[3.5rem] text-lg font-extrabold leading-snug text-[#10251E] transition group-hover:text-emerald-800">
                                    {{ $competition->name }}
                                </h3>

                                <p class="mt-3 line-clamp-3 min-h-[4.5rem] text-sm leading-6 text-slate-600">
                                    {{ $competition->short_description ?: 'Tunjukkan kemampuan terbaikmu dan jadilah bagian dari inovasi masa depan.' }}
                                </p>

                                <div class="mt-auto flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-5">

                                    <div class="flex items-center gap-2 text-xs font-medium text-slate-600">

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="17"
                                            height="17"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                            <circle cx="10" cy="7" r="4"/>
                                            <path d="M20 21v-2a4 4 0 0 0-3-3.87"/>
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                        </svg>

                                        <span>
                                            Kuota:
                                            <strong class="text-[#10251E]">
                                                {{ $competition->quota ?? 'Tidak dibatasi' }}
                                            </strong>
                                        </span>

                                    </div>

                                    <a
                                        href="{{ route('kompetisi.show', $competition->slug) }}"
                                        class="inline-flex items-center gap-2 rounded-full bg-[#087B48] px-5 py-2.5 text-xs font-bold text-white transition duration-300 hover:bg-[#065F3A]"
                                    >
                                        Lihat Detail
                                        <span aria-hidden="true">→</span>
                                    </a>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-20 text-center">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-3xl">
                        🏆
                    </div>

                    <h3 class="mt-6 text-xl font-black text-[#10251E]">
                        Belum Ada Kompetisi
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-7 text-slate-500">
                        Kompetisi akan segera diumumkan. Nantikan informasi
                        selanjutnya dan bersiaplah untuk menunjukkan kemampuan terbaikmu!
                    </p>

                </div>

            @endif

        </div>

    </section>


    {{-- CLOSING CTA --}}
    <section class="px-5 pb-14 sm:px-8 lg:px-12">

        <div class="relative mx-auto max-w-7xl overflow-hidden rounded-2xl bg-[#06251D] px-7 py-9 text-white sm:px-10 sm:py-11">

            <div class="pointer-events-none absolute -right-12 -top-24 h-64 w-64 rounded-full border-[40px] border-emerald-400/10"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-12 h-56 w-56 rounded-full bg-emerald-500/10 blur-2xl"></div>

            <div class="relative flex flex-col justify-between gap-7 md:flex-row md:items-center">

                <div class="flex items-center gap-5 sm:gap-7">

                    <div class="hidden shrink-0 text-5xl text-emerald-400 sm:block" aria-hidden="true">
                        📢
                    </div>

                    <div>
                        <h2 class="text-xl font-black leading-tight sm:text-2xl">
                            Siap Menjadi Bagian dari Inovasi?
                        </h2>

                        <p class="mt-3 max-w-xl text-sm leading-6 text-slate-300">
                            Ambil kesempatanmu, kembangkan ide, dan tunjukkan
                            kemampuan terbaikmu bersama Festival Teknologi UNUSIA.
                        </p>
                    </div>

                </div>

                <a
                    href="#daftar-kompetisi"
                    class="inline-flex shrink-0 items-center justify-center gap-3 rounded-full border border-white/70 px-6 py-3 text-sm font-bold text-white transition duration-300 hover:border-emerald-400 hover:bg-emerald-500 hover:text-[#03251B]"
                >
                    Lihat Kompetisi
                    <span aria-hidden="true">→</span>
                </a>

            </div>

        </div>

    </section>

</div>

@endsection
