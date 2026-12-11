<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Warna tema browser --}}
    <meta name="theme-color" content="#06251D">

    {{-- Favicon permanen FEST.TECH --}}
    <link
        rel="icon"
        type="image/png"
        href="{{ asset('images/favicon.png') }}"
    >
    <link
        rel="shortcut icon"
        type="image/png"
        href="{{ asset('images/favicon.png') }}"
    >

    {{-- Judul halaman admin --}}
    <title>@yield('title', 'Admin Dashboard - Festival Teknologi')</title>

    {{-- Memuat CSS dan JavaScript melalui Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Hindari browser memulihkan posisi scroll lama pada halaman admin --}}
    <script>
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }
    </script>
</head>

<body class="h-dvh overflow-hidden bg-slate-100 text-slate-800">

    {{-- Kerangka utama aplikasi admin --}}
    <div class="flex h-full min-h-0 flex-col overflow-hidden md:flex-row">

        {{-- Sidebar navigasi admin --}}
        @include('partials.admin.sidebar')

        {{-- Area kerja administrator --}}
        <div class="relative flex min-h-0 min-w-0 flex-1 flex-col overflow-hidden">

            {{-- Topbar tetap terlihat dan tidak ikut scroll --}}
            <div class="relative z-30 shrink-0">
                @include('partials.admin.topbar')
            </div>

            {{-- Hanya area konten ini yang boleh melakukan scroll --}}
            <main
                id="admin-main-content"
                class="relative min-h-0 min-w-0 flex-1 overflow-x-hidden overflow-y-auto overscroll-y-contain"
                style="overflow-anchor: none; scroll-behavior: auto;"
            >
                @yield('content')
            </main>

        </div>
    </div>

    {{-- Sistem notifikasi SweetAlert --}}
    @sweetAlert

    {{-- JavaScript tambahan dari masing-masing halaman --}}
    @stack('scripts')

    {{-- Pastikan halaman admin dimulai dari posisi atas saat dimuat ulang --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mainContent = document.getElementById('admin-main-content');

            if (mainContent) {
                mainContent.scrollTop = 0;
            }
        });

        // Tangani pemulihan halaman dari browser cache.
        window.addEventListener('pageshow', function () {
            const mainContent = document.getElementById('admin-main-content');

            if (mainContent) {
                mainContent.scrollTop = 0;
            }
        });
    </script>

</body>
</html>
