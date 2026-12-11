<header class="relative z-30 shrink-0 border-b border-slate-200 bg-white shadow-sm">

    {{-- Header utama --}}
    <div class="flex min-h-[68px] items-center justify-between gap-3 px-4 py-3 md:min-h-[88px] md:px-8 md:py-4">

        {{-- Informasi halaman --}}
        <div class="min-w-0">
            <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 md:text-xs">
                Festival Teknologi UNUSIA
            </p>

            <h2 class="mt-1 truncate text-base font-bold text-slate-900 md:text-lg">
                @yield('page-heading', 'Administrator')
            </h2>
        </div>

        {{-- Tombol menu khusus mobile --}}
        <button
            type="button"
            id="admin-topbar-toggle"
            class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 md:hidden"
            aria-label="Buka menu administrator"
            aria-controls="admin-topbar-mobile-menu"
            aria-expanded="false"
        >
            {{-- Ikon hamburger --}}
            <svg
                id="admin-topbar-menu-icon"
                class="h-6 w-6"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>

            {{-- Ikon X --}}
            <svg
                id="admin-topbar-close-icon"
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

        {{-- Komponen desktop --}}
        <div class="hidden items-center gap-5 md:flex">

            {{-- Jam digital --}}
            <div class="flex items-center gap-2 rounded-xl border border-emerald-100 bg-emerald-50 px-3 py-2">
                <svg
                    class="h-4 w-4 text-emerald-700"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                </svg>

                <time
                    id="admin-digital-clock-desktop"
                    class="font-mono text-sm font-bold tabular-nums text-emerald-800"
                    aria-label="Waktu sekarang"
                >
                    --:--:--
                </time>
            </div>

            {{-- Identitas admin --}}
            <div class="flex items-center gap-3">
                <div class="relative">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-800 ring-2 ring-white">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <span
                        class="absolute -bottom-0.5 -right-0.5 h-3.5 w-3.5 rounded-full border-2 border-white bg-emerald-500"
                        title="Administrator aktif"
                        aria-label="Administrator aktif"
                    ></span>
                </div>

                <div>
                    <p class="text-sm font-semibold text-slate-800">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-slate-500">
                        Administrator
                    </p>
                </div>
            </div>

            {{-- Logout desktop --}}
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="cursor-pointer rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition duration-200 hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                >
                    Logout
                </button>
            </form>

        </div>
    </div>

    {{-- Dropdown administrator khusus mobile --}}
    <div
        id="admin-topbar-mobile-menu"
        class="hidden border-t border-slate-100 bg-white px-4 py-4 shadow-inner md:hidden"
    >

        <div class="flex flex-col gap-4">

            {{-- Jam digital mobile --}}
            <div class="flex items-center justify-between rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3">
                <div class="flex items-center gap-2">
                    <svg
                        class="h-5 w-5 text-emerald-700"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                    </svg>

                    <span class="text-sm font-semibold text-slate-700">
                        Waktu sekarang
                    </span>
                </div>

                <time
                    id="admin-digital-clock-mobile"
                    class="font-mono text-sm font-bold tabular-nums text-emerald-800"
                    aria-label="Waktu sekarang"
                >
                    --:--:--
                </time>
            </div>

            {{-- Identitas administrator --}}
            <div class="flex items-center gap-3">
                <div class="relative">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-800">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <span class="absolute -bottom-0.5 -right-0.5 h-3.5 w-3.5 rounded-full border-2 border-white bg-emerald-500"></span>
                </div>

                <div class="min-w-0">
                    <p class="truncate text-sm font-bold text-slate-800">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-slate-500">
                        Administrator
                    </p>
                </div>
            </div>

            {{-- Logout mobile --}}
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="flex min-h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-bold text-red-600 transition hover:bg-red-100"
                >
                    <svg
                        class="h-4 w-4"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5m5 5H3" />
                    </svg>

                    Logout
                </button>
            </form>

        </div>
    </div>

</header>

{{-- JavaScript topbar --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('admin-topbar-toggle');
        const mobileMenu = document.getElementById('admin-topbar-mobile-menu');
        const menuIcon = document.getElementById('admin-topbar-menu-icon');
        const closeIcon = document.getElementById('admin-topbar-close-icon');

        const desktopClock = document.getElementById('admin-digital-clock-desktop');
        const mobileClock = document.getElementById('admin-digital-clock-mobile');

        // Memperbarui jam pada desktop dan mobile secara bersamaan.
        function updateClock() {
            const now = new Date();

            const currentTime = now.toLocaleTimeString('id-ID', {
                hour12: false,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });

            if (desktopClock) {
                desktopClock.textContent = currentTime;
            }

            if (mobileClock) {
                mobileClock.textContent = currentTime;
            }
        }

        // Menutup dropdown mobile.
        function closeMenu() {
            if (!toggle || !mobileMenu || !menuIcon || !closeIcon) {
                return;
            }

            mobileMenu.classList.add('hidden');

            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Buka menu administrator');

            menuIcon.style.display = 'block';
            closeIcon.style.display = 'none';
        }

        // Membuka dropdown mobile.
        function openMenu() {
            if (!toggle || !mobileMenu || !menuIcon || !closeIcon) {
                return;
            }

            mobileMenu.classList.remove('hidden');

            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Tutup menu administrator');

            menuIcon.style.display = 'none';
            closeIcon.style.display = 'block';
        }

        // Mengatur tombol hamburger.
        if (toggle && mobileMenu && menuIcon && closeIcon) {
            toggle.addEventListener('click', function () {
                const isExpanded = toggle.getAttribute('aria-expanded') === 'true';

                if (isExpanded) {
                    closeMenu();
                } else {
                    openMenu();
                }
            });

            // Menutup dropdown ketika pengguna menekan Escape.
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeMenu();
                }
            });

            // Menutup dropdown jika kembali ke ukuran desktop.
            window.addEventListener('resize', function () {
                if (window.innerWidth >= 768) {
                    closeMenu();
                }
            });

            closeMenu();
        }

        // Jalankan jam dan perbarui setiap detik.
        updateClock();
        setInterval(updateClock, 1000);
    });
</script>
