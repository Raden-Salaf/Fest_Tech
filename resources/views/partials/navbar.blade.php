
@php
    // Mengambil konfigurasi identitas website dari database.
    $siteSetting = \App\Models\SiteSetting::current();

    // Nama dan tagline boleh dikosongkan oleh admin.
    $siteName = trim($siteSetting->site_name ?? '');
    $siteTagline = trim($siteSetting->site_tagline ?? '');

    // Menggunakan logo upload jika tersedia, selain itu gunakan aset bawaan.
    $unusiaLogo = $siteSetting->logo_unusia
        ? asset('storage/' . $siteSetting->logo_unusia)
        : asset('images/logo-unusia.png');

    $festivalLogo = $siteSetting->logo
        ? asset('storage/' . $siteSetting->logo)
        : asset('images/logo-festival.png');

    // Teks identitas hanya ditampilkan jika nama atau tagline diisi.
    $showBrandText = $siteName !== '' || $siteTagline !== '';
@endphp

<header class="relative z-50 border-b border-white/10 bg-[#06251D] text-white shadow-lg shadow-black/10">
    <nav class="mx-auto flex max-w-screen-2xl flex-wrap items-center justify-between gap-4 px-5 py-3 md:px-10 lg:px-16">

        {{-- Brand --}}
        <a
            href="{{ route('home') }}"
            class="inline-flex shrink-0 items-center gap-2.5 transition-opacity duration-200 hover:opacity-80 md:gap-3"
            aria-label="{{ $siteName !== '' ? $siteName : 'Festival Teknologi UNUSIA' }} - Beranda"
        >
            {{-- Logo UNUSIA --}}
            <img
                src="{{ $unusiaLogo }}"
                alt="Logo UNUSIA"
                width="44"
                height="44"
                class="h-9 w-9 object-contain md:h-11 md:w-11"
            >

            {{-- Pemisah kedua logo --}}
            <span class="h-8 w-px bg-white/30 md:h-10"></span>

            {{-- Logo Festival dan identitas teks --}}
            <div class="flex min-w-0 items-center gap-2.5">
                <img
                    src="{{ $festivalLogo }}"
                    alt="Logo Festival Teknologi"
                    width="180"
                    height="44"
                    class="h-7 w-auto max-w-[110px] object-contain sm:max-w-[135px] md:h-9 md:max-w-[150px]"
                >

                {{-- Nama dan tagline hanya muncul jika diatur admin --}}
                @if ($showBrandText)
                    <div class="min-w-0">
                        @if ($siteName !== '')
                            <p class="truncate text-sm font-extrabold tracking-wide text-white md:text-base">
                                {{ $siteName }}
                            </p>
                        @endif

                        @if ($siteTagline !== '')
                            <p class="mt-0.5 max-w-[180px] truncate text-[9px] font-medium uppercase tracking-[0.12em] text-slate-400 md:max-w-[220px]">
                                {{ $siteTagline }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </a>

        {{-- Hamburger mobile --}}
        <button
            id="menu-toggle"
            type="button"
            class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-lg border border-white/20 transition hover:bg-white/10 md:hidden"
            aria-label="Buka menu"
            aria-expanded="false"
            aria-controls="nav-menu"
        >
            <span class="flex flex-col gap-1.5">
                <span id="line-1" class="block h-0.5 w-6 rounded bg-white transition-all duration-300"></span>
                <span id="line-2" class="block h-0.5 w-6 rounded bg-white transition-all duration-300"></span>
                <span id="line-3" class="block h-0.5 w-6 rounded bg-white transition-all duration-300"></span>
            </span>
        </button>

        {{-- Menu navigasi --}}
        <ul
            id="nav-menu"
            class="hidden w-full flex-col gap-5 border-t border-white/10 py-5 text-sm font-semibold md:flex md:w-auto md:flex-row md:items-center md:gap-8 md:border-0 md:py-0"
        >

            {{-- Home --}}
            <li>
                <a
                    href="{{ route('home') }}"
                    @if (request()->routeIs('home')) aria-current="page" @endif
                    class="block cursor-pointer transition-colors duration-200 hover:text-emerald-400 {{ request()->routeIs('home') ? 'text-emerald-400' : 'text-white' }}"
                >
                    Home
                </a>
            </li>

            {{-- Berita --}}
            <li>
                <a
                    href="{{ route('berita.index') }}"
                    @if (request()->routeIs('berita.*')) aria-current="page" @endif
                    class="block cursor-pointer transition-colors duration-200 hover:text-emerald-400 {{ request()->routeIs('berita.*') ? 'text-emerald-400' : 'text-white' }}"
                >
                    Berita
                </a>
            </li>

            {{-- Kompetisi --}}
            <li>
                <a
                    href="{{ route('kompetisi.index') }}"
                    @if (request()->routeIs('kompetisi.*')) aria-current="page" @endif
                    class="block cursor-pointer transition-colors duration-200 hover:text-emerald-400 {{ request()->routeIs('kompetisi.*') ? 'text-emerald-400' : 'text-white' }}"
                >
                    Kompetisi
                </a>
            </li>

            {{-- Panitia --}}
            <li>
                <a
                    href="{{ route('panitia.index') }}"
                    @if (request()->routeIs('panitia.*')) aria-current="page" @endif
                    class="block cursor-pointer transition-colors duration-200 hover:text-emerald-400 {{ request()->routeIs('panitia.*') ? 'text-emerald-400' : 'text-white' }}"
                >
                    Panitia
                </a>
            </li>

            {{-- Sponsor --}}
            <li>
                <a
                    href="{{ route('sponsor.index') }}"
                    @if (request()->routeIs('sponsor.*')) aria-current="page" @endif
                    class="block cursor-pointer transition-colors duration-200 hover:text-emerald-400 {{ request()->routeIs('sponsor.*') ? 'text-emerald-400' : 'text-white' }}"
                >
                    Sponsor
                </a>
            </li>

            {{-- Login untuk pengunjung --}}
            @guest
                <li class="pt-2 md:pt-0">
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex w-full cursor-pointer items-center justify-center rounded-lg bg-emerald-600 px-5 py-2.5 font-bold text-white shadow-lg shadow-emerald-950/30 transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-500 md:w-auto"
                    >
                        Login
                        <span class="ml-2" aria-hidden="true">→</span>
                    </a>
                </li>
            @endguest

            {{-- Informasi akun pengguna login --}}
            @auth
                <li class="flex flex-col gap-3 border-t border-white/10 pt-4 md:flex-row md:items-center md:gap-4 md:border-0 md:pt-0">

                    {{-- Menu khusus participant --}}
                    @if (auth()->user()->role === 'participant')
                        <a
                            href="{{ route('pendaftaran.index') }}"
                            @if (request()->routeIs('pendaftaran.*')) aria-current="page" @endif
                            class="cursor-pointer transition-colors duration-200 hover:text-emerald-400 {{ request()->routeIs('pendaftaran.*') ? 'text-emerald-400' : 'text-white' }}"
                        >
                            Pendaftaran
                        </a>
                    @endif

                    {{-- Nama pengguna --}}
                    <span class="text-emerald-300">
                        Halo, {{ auth()->user()->name }}
                    </span>

                    {{-- Logout --}}
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button
                            type="submit"
                            class="inline-flex w-full cursor-pointer items-center justify-center rounded-lg border border-white/20 px-5 py-2.5 font-bold text-white transition duration-200 hover:bg-white/10 md:w-auto"
                        >
                            Logout
                        </button>
                    </form>
                </li>
            @endauth

        </ul>
    </nav>
</header>
