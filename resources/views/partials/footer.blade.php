@php
    // Mengambil konfigurasi website yang dikelola melalui Admin.
    $siteSetting = \App\Models\SiteSetting::current();

    // Identitas footer independen dari identitas navbar.
    $footerBrandName = $siteSetting->footer_brand_name ?: 'FEST.TECH';

    $footerBrandTagline = $siteSetting->footer_brand_tagline ?: 'Festival Teknologi UNUSIA';

    // Logo khusus footer.
    $footerLogo = $siteSetting->footer_logo ? asset('storage/' . $siteSetting->footer_logo) : null;

    // Informasi footer dengan nilai bawaan.
    $footerDescription =
        $siteSetting->footer_description ?:
        'Ruang bagi generasi muda untuk berkreasi, berinovasi, dan menunjukkan potensi terbaik melalui teknologi.';

    $contactEmail = $siteSetting->contact_email ?: 'unusiafestivalteknologi@gmail.com';

    $contactAddress = $siteSetting->contact_address ?: 'Universitas Nahdlatul Ulama Indonesia';

    $footerCopyright = $siteSetting->footer_copyright ?: 'Festival Teknologi UNUSIA. All Rights Reserved.';

    // URL media sosial.
    $instagramUrl = $siteSetting->instagram_url ?: 'https://www.instagram.com/';
    $tiktokUrl = $siteSetting->tiktok_url ?: 'https://www.tiktok.com/';
    $youtubeUrl = $siteSetting->youtube_url ?: 'https://www.youtube.com/';
@endphp

<footer class="border-t border-white/10 bg-[#031A14] text-white">
    <div class="mx-auto max-w-7xl px-6 py-9 sm:px-8 lg:px-12">

        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">


            {{-- Brand --}}
            <div class="lg:col-span-2">

                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">

                    {{-- Logo mengikuti ukuran aslinya, tanpa kotak kosong selebar 96px. --}}
                    @if ($footerLogo)
                        <img src="{{ $footerLogo }}" alt="Logo {{ $footerBrandName }}"
                            class="block h-14 w-auto max-w-[72px] shrink-0 object-contain object-left">
                    @else
                        <div
                            class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-emerald-400/10 text-lg font-black text-emerald-400">
                            F.
                        </div>
                    @endif

                    {{-- Teks langsung mengikuti logo dengan jarak 12px. --}}
                    <div class="flex min-w-0 flex-col justify-center">
                        <h2 class="text-lg font-extrabold tracking-wider">
                            {{ $footerBrandName }}
                        </h2>

                        <p class="text-[9px] font-medium uppercase tracking-[0.2em] text-slate-500">
                            {{ $footerBrandTagline }}
                        </p>
                    </div>
                </a>

                {{-- Deskripsi --}}
                <p class="mt-3 max-w-sm text-xs leading-6 text-slate-400">
                    {{ $footerDescription }}
                </p>

                {{-- Social Media --}}
                <div class="mt-4 flex items-center gap-2.5">

                    <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-white/10 text-slate-400 transition hover:border-emerald-400 hover:bg-emerald-400 hover:text-[#031A14]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="18" cy="6" r="0.8" fill="currentColor" />
                        </svg>
                    </a>

                    <a href="{{ $tiktokUrl }}" target="_blank" rel="noopener noreferrer" aria-label="TikTok"
                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-white/10 text-slate-400 transition hover:border-emerald-400 hover:bg-emerald-400 hover:text-[#031A14]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M19.6 7.1a5.5 5.5 0 0 1-4.1-1.9v8.1a6.3 6.3 0 1 1-6.3-6.3c.4 0 .8 0 1.2.1v3.3a3.1 3.1 0 1 0 2 2.9V2h3.3c.2 2.2 1.8 3.9 3.9 4.2v.9z" />
                        </svg>
                    </a>

                    <a href="{{ $youtubeUrl }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"
                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-white/10 text-slate-400 transition hover:border-emerald-400 hover:bg-emerald-400 hover:text-[#031A14]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.2 3.6-6.2 3.6Z" />
                        </svg>
                    </a>

                    @if ($siteSetting->facebook_url)
                        <a href="{{ $siteSetting->facebook_url }}" target="_blank" rel="noopener noreferrer"
                            aria-label="Facebook"
                            class="flex h-8 w-8 items-center justify-center rounded-lg border border-white/10 text-slate-400 transition hover:border-emerald-400 hover:bg-emerald-400 hover:text-[#031A14]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M13.5 21v-8h2.7l.4-3.1h-3.1v-2c0-.9.3-1.5 1.6-1.5h1.7V3.6c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.5-4 4.2v2.2H7.7V13h2.7v8h3.1Z" />
                            </svg>
                        </a>
                    @endif

                    <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"
                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-white/10 text-slate-400 transition hover:border-emerald-400 hover:bg-emerald-400 hover:text-[#031A14]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M20.45 20.45h-3.56v-5.57c0-1.33-.03-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.35V8.98h3.42v1.57h.05c.48-.9 1.64-1.85 3.38-1.85 3.62 0 4.29 2.38 4.29 5.48v6.27ZM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12Zm1.78 13.02H3.56V8.98h3.56v11.47ZM22.22 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.72V1.72C24 .77 23.2 0 22.22 0Z" />
                        </svg>
                    </a>

                </div>
            </div>


            {{-- Navigation --}}
            <div>
                <h3 class="text-xs font-bold uppercase tracking-widest text-white">
                    Navigasi
                </h3>

                <ul class="mt-4 space-y-2.5 text-xs text-slate-400">
                    <li>
                        <a href="{{ route('home') }}" class="transition hover:text-emerald-400">Beranda</a>
                    </li>
                    <li>
                        <a href="{{ route('berita.index') }}" class="transition hover:text-emerald-400">Berita</a>
                    </li>
                    <li>
                        <a href="{{ route('kompetisi.index') }}"
                            class="transition hover:text-emerald-400">Kompetisi</a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}" class="transition hover:text-emerald-400">Login Peserta</a>
                    </li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h3 class="text-xs font-bold uppercase tracking-widest text-white">
                    Kontak
                </h3>

                <div class="mt-4 space-y-3 text-xs text-slate-400">
                    <a href="mailto:{{ $contactEmail }}"
                        class="flex items-start gap-2.5 transition hover:text-emerald-400">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="m3 7 9 6 9-6" />
                        </svg>
                        <span class="break-all">{{ $contactEmail }}</span>
                    </a>

                    <div class="flex items-start gap-2.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                            <circle cx="12" cy="10" r="2.5" />
                        </svg>
                        <span>{{ $contactAddress }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Copyright --}}
        <div
            class="mt-8 flex flex-col items-center justify-between gap-2 border-t border-white/10 pt-5 text-center sm:flex-row sm:text-left">
            <p class="text-[11px] text-slate-500">
                &copy; {{ date('Y') }} {{ $footerCopyright }}
            </p>

            <p class="text-[11px] text-slate-500">
                Made by Abiyasa Fadli Akbar
            </p>
        </div>

    </div>
</footer>
