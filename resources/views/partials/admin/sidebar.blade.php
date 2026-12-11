@php
    // Daftar navigasi administrator.
    $menuItems = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => '▦'],
        ['label' => 'Kompetisi', 'route' => 'admin.competitions.index', 'active' => 'admin.competitions.*', 'icon' => '🏆'],
        ['label' => 'Juri', 'route' => 'admin.judges.index', 'active' => 'admin.judges.*', 'icon' => '⚖️'],
        ['label' => 'Manajemen Panitia', 'route' => 'admin.committee-members.index', 'active' => 'admin.committee-members.*', 'icon' => '👥'],
        ['label' => 'Manajemen PJ Kompetisi', 'route' => 'admin.person-in-charges.index', 'active' => 'admin.person-in-charges.*', 'icon' => '🎯'],
        ['label' => 'Berita', 'route' => 'admin.news.index', 'active' => 'admin.news.*', 'icon' => '📰'],
        ['label' => 'Peserta Kompetisi', 'route' => 'admin.participants.index', 'active' => 'admin.participants.*', 'icon' => '👥'],

        // Menu untuk melihat seluruh pengumpulan karya peserta.
        ['label' => 'Pengumpulan Karya', 'route' => 'admin.submissions.index', 'active' => 'admin.submissions.*', 'icon' => '📂'],

        ['label' => 'Users', 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'icon' => '👤'],
        ['label' => 'Pembayaran', 'route' => 'admin.payments.index', 'active' => 'admin.payments.*', 'icon' => '💳'],
        ['label' => 'Sponsor', 'route' => 'admin.sponsors.index', 'active' => 'admin.sponsors.*', 'icon' => '🤝'],

        // Menu khusus untuk mengelola template dan caption Twibbon.
        ['label' => 'Manajemen Twibbon', 'route' => 'admin.twibbons.index', 'active' => 'admin.twibbons.*', 'icon' => '🎨'],
    ];
@endphp

<aside class="relative z-40 flex w-full shrink-0 flex-col bg-[#06251D] text-white md:h-dvh md:w-64 md:overflow-hidden">

    {{-- Header sidebar --}}
    <div class="flex h-[76px] shrink-0 items-center justify-between border-b border-white/10 px-5 md:h-[88px] md:px-6">

        <a href="{{ route('admin.dashboard') }}" class="block">
            <p class="text-xl font-extrabold tracking-wide">
                FEST<span class="text-emerald-400">.TECH</span>
            </p>
            <p class="mt-1 text-[11px] text-emerald-200">
                Administrator Panel
            </p>
        </a>

        {{-- Tombol hamburger mobile --}}
        <button
            type="button"
            id="admin-sidebar-toggle"
            class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl border border-white/10 text-white transition hover:bg-white/10 md:hidden"
            aria-label="Buka menu navigasi"
            aria-controls="admin-sidebar-navigation"
            aria-expanded="false"
        >
            <svg
                id="admin-sidebar-menu-icon"
                class="h-6 w-6"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>

            <svg
                id="admin-sidebar-close-icon"
                class="h-6 w-6"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8"
                style="display: none;"
            >
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>
    </div>

    {{-- Navigasi sidebar --}}
    <nav
        id="admin-sidebar-navigation"
        class="hidden max-h-[65dvh] w-full overflow-x-hidden overflow-y-auto overscroll-y-contain px-3 py-5 md:flex md:min-h-0 md:max-h-none md:flex-1 md:flex-col md:px-4 md:py-6"
        style="-webkit-overflow-scrolling: touch; scrollbar-width: thin; scrollbar-color: rgba(110, 231, 183, 0.35) transparent;"
    >

        <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-emerald-300">
            Menu Utama
        </p>

        <ul class="flex flex-col gap-1.5">
            @foreach ($menuItems as $item)
                @php
                    // Memeriksa menu yang sedang aktif.
                    $isActive = request()->routeIs($item['active']);
                @endphp

                <li>
                    <a
                        href="{{ route($item['route']) }}"
                        @if ($isActive) aria-current="page" @endif
                        class="group flex min-h-[44px] cursor-pointer items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition duration-200
                            {{ $isActive
                                ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-950/20'
                                : 'text-slate-300 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center text-base {{ $isActive ? 'text-white' : 'text-emerald-300 group-hover:text-emerald-200' }}" aria-hidden="true">
                            {{ $item['icon'] }}
                        </span>

                        <span class="leading-5">
                            {{ $item['label'] }}
                        </span>

                        @if ($isActive)
                            <span class="ml-auto h-1.5 w-1.5 shrink-0 rounded-full bg-white"></span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>

        {{-- Menu sistem --}}
        <div class="mb-3 mt-8 px-3">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-emerald-300">
                Sistem
            </p>
        </div>

        <ul class="flex flex-col gap-1.5">
            @php
                // Memeriksa apakah halaman pengaturan sedang aktif.
                $isSettingsActive = request()->routeIs('admin.settings.*');
            @endphp

            <li>
                <a
                    href="{{ route('admin.settings.index') }}"
                    @if ($isSettingsActive) aria-current="page" @endif
                    class="group flex min-h-[44px] cursor-pointer items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition duration-200
                        {{ $isSettingsActive
                            ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-950/20'
                            : 'text-slate-300 hover:bg-white/10 hover:text-white' }}"
                >
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center text-base {{ $isSettingsActive ? 'text-white' : 'text-emerald-300 group-hover:text-emerald-200' }}" aria-hidden="true">
                        ⚙
                    </span>

                    <span class="leading-5">
                        Pengaturan
                    </span>

                    @if ($isSettingsActive)
                        <span class="ml-auto h-1.5 w-1.5 shrink-0 rounded-full bg-white"></span>
                    @endif
                </a>
            </li>
        </ul>

        {{-- Tautan website publik --}}
        <div class="mt-8 border-t border-white/10 pt-5">
            <a
                href="{{ url('/') }}"
                target="_blank"
                rel="noopener noreferrer"
                class="group flex min-h-[46px] cursor-pointer items-center gap-3 rounded-xl border border-emerald-400/20 bg-emerald-500/10 px-3 py-2.5 text-sm font-semibold text-emerald-200 transition duration-200 hover:border-emerald-400/40 hover:bg-emerald-500/20 hover:text-white"
            >
                <span class="flex h-7 w-7 shrink-0 items-center justify-center" aria-hidden="true">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 3h7v7m-1-6L10 14M19 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6" />
                    </svg>
                </span>

                <span>Kunjungi Website</span>

                <span class="ml-auto text-xs opacity-70" aria-hidden="true">
                    ↗
                </span>
            </a>
        </div>

        {{-- Informasi aplikasi --}}
        <div class="mt-6 px-3 pb-2">
            <p class="text-[10px] text-slate-500">
                FEST.TECH Administrator
            </p>
            <p class="mt-1 text-[10px] text-slate-600">
                Festival Teknologi UNUSIA
            </p>
        </div>

    </nav>
</aside>

{{-- JavaScript navigasi mobile --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('admin-sidebar-toggle');
        const navigation = document.getElementById('admin-sidebar-navigation');
        const menuIcon = document.getElementById('admin-sidebar-menu-icon');
        const closeIcon = document.getElementById('admin-sidebar-close-icon');

        if (!toggle || !navigation || !menuIcon || !closeIcon) {
            return;
        }

        // Menutup menu dan menampilkan ikon hamburger.
        function closeMenu() {
            navigation.classList.add('hidden');

            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Buka menu navigasi');

            menuIcon.style.display = 'block';
            closeIcon.style.display = 'none';
        }

        // Membuka menu dan menampilkan ikon X.
        function openMenu() {
            navigation.classList.remove('hidden');

            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Tutup menu navigasi');

            menuIcon.style.display = 'none';
            closeIcon.style.display = 'block';
        }

        toggle.addEventListener('click', function () {
            const isExpanded = toggle.getAttribute('aria-expanded') === 'true';

            if (isExpanded) {
                closeMenu();
            } else {
                openMenu();
            }
        });

        // Menutup menu setelah memilih halaman.
        navigation.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth < 768) {
                    closeMenu();
                }
            });
        });

        // Mengatur ulang menu ketika berpindah ukuran layar.
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 768) {
                navigation.classList.remove('hidden');

                toggle.setAttribute('aria-expanded', 'false');
                menuIcon.style.display = 'block';
                closeIcon.style.display = 'none';
            } else {
                closeMenu();
            }
        });

        closeMenu();
    });
</script>
