@php
    // Mengambil pengaturan website dari database.
    $siteSetting = \App\Models\SiteSetting::current();

    // Menggunakan favicon hasil upload Admin.
    // Jika belum ada, gunakan favicon.ico bawaan di folder public.
    $faviconUrl = $siteSetting->favicon
        ? asset('storage/' . $siteSetting->favicon)
        : asset('favicon.ico');

    // Menentukan format favicon berdasarkan ekstensi file.
    $faviconExtension = $siteSetting->favicon
        ? strtolower(pathinfo($siteSetting->favicon, PATHINFO_EXTENSION))
        : 'ico';

    $faviconMimeTypes = [
        'ico' => 'image/x-icon',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'svg' => 'image/svg+xml',
        'webp' => 'image/webp',
    ];

    $faviconType = $faviconMimeTypes[$faviconExtension] ?? 'image/x-icon';

    // Timestamp berubah ketika pengaturan website diperbarui.
    // Ini membantu browser mengambil favicon terbaru.
    $faviconVersion = $siteSetting->updated_at?->timestamp ?? 1;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <meta name="theme-color" content="#06251D">
    <meta name="description" content="Festival Teknologi UNUSIA — ruang untuk berkreasi, berinovasi, dan berkompetisi.">

    {{-- Favicon dinamis dari Pengaturan Admin. --}}
    <link
        rel="icon"
        type="{{ $faviconType }}"
        href="{{ $faviconUrl }}?v={{ $faviconVersion }}"
    >

    <link
        rel="shortcut icon"
        href="{{ $faviconUrl }}?v={{ $faviconVersion }}"
    >

    <title>@yield('title', 'Festival Teknologi UNUSIA')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen flex flex-col bg-[#F8FAF9] text-[#101A17] antialiased">

    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-3 focus:font-semibold focus:text-[#06251D] focus:shadow-lg"
    >
        Lewati ke konten utama
    </a>

    {{-- Navigasi utama --}}
    @include('partials.navbar')

    {{-- Konten halaman --}}
    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    {{-- Footer website --}}
    @include('partials.footer')

    {{-- Notifikasi Laravel --}}
    @sweetAlert

    @stack('scripts')

</body>
</html>
