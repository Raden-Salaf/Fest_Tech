@extends('layouts.app')

@section('title', 'Sponsor - Festival Teknologi UNUSIA')

@section('content')

{{-- Header halaman sponsor --}}
<section class="relative overflow-hidden bg-[#06251D] px-6 py-24 text-center text-white">
    <div class="absolute inset-0 bg-gradient-to-br from-emerald-900/40 via-transparent to-black/30"></div>

    <div class="relative mx-auto max-w-4xl">
        <span class="mb-5 inline-block rounded-full border border-emerald-400/30 bg-emerald-400/10 px-5 py-2 text-xs font-semibold uppercase tracking-[0.25em] text-emerald-300">
            Our Partners
        </span>

        <h1 class="text-4xl font-bold tracking-tight sm:text-5xl md:text-6xl">
            Bersama Membangun
            <span class="block text-emerald-400">Masa Depan Teknologi</span>
        </h1>

        <p class="mx-auto mt-6 max-w-2xl text-base leading-relaxed text-gray-300 sm:text-lg">
            Festival Teknologi UNUSIA dapat terselenggara berkat dukungan
            berbagai pihak yang percaya pada kreativitas, inovasi, dan
            potensi generasi muda.
        </p>
    </div>
</section>


{{-- Daftar sponsor --}}
<section class="bg-[#F4F7F5] px-6 py-20">
    <div class="mx-auto max-w-7xl">

        <div class="mb-12 text-center">
            <span class="text-sm font-bold uppercase tracking-[0.2em] text-emerald-700">
                Collaboration
            </span>

            <h2 class="mt-3 text-3xl font-bold text-[#06251D] sm:text-4xl">
                Mitra Pendukung Kami
            </h2>

            <p class="mx-auto mt-4 max-w-2xl text-gray-600">
                Terima kasih kepada seluruh sponsor yang telah menjadi
                bagian dari perjalanan Festival Teknologi UNUSIA.
            </p>
        </div>


        @if ($sponsors->isNotEmpty())

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

                @foreach ($sponsors as $sponsor)

                    <article class="group flex flex-col rounded-2xl border border-gray-200 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                        {{-- Logo sponsor --}}
                        <div class="flex h-48 items-center justify-center rounded-xl bg-gray-50 p-6">
                            @if ($sponsor->logo)
                                <img
                                    src="{{ asset('storage/' . $sponsor->logo) }}"
                                    alt="Logo {{ $sponsor->name }}"
                                    class="max-h-full max-w-full object-contain transition duration-300 group-hover:scale-105"
                                    loading="lazy"
                                >
                            @else
                                <div class="flex h-24 w-24 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">
                                    <span class="text-3xl font-bold">
                                        {{ strtoupper(substr($sponsor->name, 0, 1)) }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        {{-- Informasi sponsor --}}
                        <div class="mt-6 flex flex-1 flex-col">

                            {{-- Badge kategori berdasarkan pilihan admin --}}
                            <div class="mb-3">
                                <span @class([
                                    'inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wider',

                                    // Platinum: warna platinum.
                                    'bg-slate-200 text-slate-700 border border-slate-300' => $sponsor->tier === 'platinum',

                                    // Gold: warna emas.
                                    'bg-amber-100 text-amber-800 border border-amber-300' => $sponsor->tier === 'gold',

                                    // Silver: warna perak.
                                    'bg-gray-200 text-gray-700 border border-gray-300' => $sponsor->tier === 'silver',

                                    // Bronze: warna tembaga.
                                    'bg-orange-100 text-orange-800 border border-orange-300' => $sponsor->tier === 'bronze',

                                    // Partner: tetap menggunakan warna hijau.
                                    'bg-emerald-50 text-emerald-700 border border-emerald-100' => $sponsor->tier === 'partner',
                                ])>
                                    {{ ucfirst($sponsor->tier) }}
                                </span>
                            </div>

                            <h3 class="text-xl font-bold text-[#06251D]">
                                {{ $sponsor->name }}
                            </h3>

                            @if ($sponsor->description)
                                <p class="mt-3 flex-1 text-sm leading-relaxed text-gray-600">
                                    {{ $sponsor->description }}
                                </p>
                            @endif

                            @if ($sponsor->website_url)
                                <a
                                    href="{{ $sponsor->website_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 transition hover:text-emerald-900"
                                >
                                    Kunjungi Website
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            @endif

                        </div>
                    </article>

                @endforeach

            </div>

        @else

            {{-- Tampilan ketika belum ada sponsor aktif --}}
            <div class="rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v8m-4-4h8M4 6h16v12H4z" />
                    </svg>
                </div>

                <h3 class="mt-5 text-xl font-bold text-[#06251D]">
                    Sponsor Segera Hadir
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-gray-500">
                    Informasi mitra pendukung Festival Teknologi UNUSIA
                    akan ditampilkan di halaman ini.
                </p>
            </div>

        @endif

    </div>
</section>


{{-- Ajakan kolaborasi --}}
<section class="bg-[#06251D] px-6 py-16 text-center text-white">
    <div class="mx-auto max-w-3xl">
        <h2 class="text-2xl font-bold sm:text-3xl">
            Tertarik Menjadi Mitra Kami?
        </h2>

        <p class="mt-4 leading-relaxed text-gray-300">
            Mari berkolaborasi dan berkontribusi dalam mendukung
            perkembangan kreativitas serta inovasi generasi muda.
        </p>
    </div>
</section>

@endsection
