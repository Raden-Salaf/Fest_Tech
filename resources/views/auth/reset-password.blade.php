<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Reset Password | FEST.TECH</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#031A14] text-white">

    <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-5 py-12">

        {{-- Background video --}}
        <video
            autoplay
            muted
            loop
            playsinline
            class="absolute inset-0 h-full w-full object-cover"
        >
            <source src="{{ asset('videos/hero-festival.mp4') }}" type="video/mp4">
        </video>

        {{-- Overlay --}}
        <div class="absolute inset-0 bg-[#031A14]/90"></div>

        {{-- Decorative elements --}}
        <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-emerald-500/10 blur-3xl"></div>
        <div class="absolute -bottom-32 -right-32 h-96 w-96 rounded-full bg-teal-400/10 blur-3xl"></div>

        <div class="relative z-10 w-full max-w-md">

            {{-- Branding --}}
            <div class="mb-8 text-center">
                <div class="mb-6 flex items-center justify-center gap-5">
                    <img
                        src="{{ asset('images/logo-unusia.png') }}"
                        alt="Logo UNUSIA"
                        class="h-12 w-auto object-contain"
                    >

                    <div class="h-10 w-px bg-white/20"></div>

                    <img
                        src="{{ asset('images/logo-festival.png') }}"
                        alt="Logo FEST.TECH"
                        class="h-12 w-auto object-contain"
                    >
                </div>

                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-emerald-400">
                    FEST.TECH ACCOUNT SECURITY
                </p>

                <h1 class="mt-3 text-3xl text-white tracking-tight sm:text-4xl">
                    Buat Password Baru
                </h1>

                <p class="mt-3 text-sm leading-relaxed text-white/60">
                    Gunakan password baru untuk mengamankan akun FEST.TECH kamu.
                </p>
            </div>

            {{-- Reset password card --}}
            <div class="rounded-3xl border border-white/10 bg-[#08251D]/90 p-7 shadow-2xl shadow-black/30 backdrop-blur-xl sm:p-9">

                <div class="mb-7 flex items-start gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-500/10 text-emerald-400">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                            />
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-white">
                            Password Baru
                        </h2>

                        <p class="mt-1 text-xs leading-relaxed text-white/50">
                            Minimal 8 karakter. Gunakan kombinasi yang kuat dan tidak mudah ditebak.
                        </p>
                    </div>
                </div>

                {{-- Validation errors --}}
                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-400/20 bg-red-500/10 p-4">
                        <div class="flex items-start gap-3">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="mt-0.5 h-5 w-5 shrink-0 text-red-400"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"
                                />
                            </svg>

                            <div class="space-y-1">
                                @foreach ($errors->all() as $error)
                                    <p class="text-sm text-red-300">
                                        {{ $error }}
                                    </p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Reset token --}}
                    <input
                        type="hidden"
                        name="token"
                        value="{{ $token }}"
                    >

                    {{-- Email --}}
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-white/80">
                            Alamat Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $email) }}"
                            required
                            autocomplete="email"
                            placeholder="nama@email.com"
                            class="w-full rounded-xl border border-white/10 bg-[#031A14]/70 px-4 py-3.5 text-sm text-white outline-none transition placeholder:text-white/30 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20"
                        >

                        @error('email')
                            <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- New password --}}
                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-white/80">
                            Password Baru
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                            class="w-full rounded-xl border border-white/10 bg-[#031A14]/70 px-4 py-3.5 text-sm text-white outline-none transition placeholder:text-white/30 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20"
                        >

                        @error('password')
                            <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password confirmation --}}
                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-white/80">
                            Konfirmasi Password Baru
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Ulangi password baru"
                            class="w-full rounded-xl border border-white/10 bg-[#031A14]/70 px-4 py-3.5 text-sm text-white outline-none transition placeholder:text-white/30 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20"
                        >
                    </div>

                    {{-- Submit --}}
                    <button
                        type="submit"
                        class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-500 px-5 py-4 text-sm font-bold text-[#031A14] shadow-lg shadow-emerald-500/20 transition hover:bg-emerald-400 active:scale-[0.98]"
                    >
                        Simpan Password Baru

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M5 12h14m-7-7l7 7-7 7"
                            />
                        </svg>
                    </button>
                </form>

                {{-- Back to login --}}
                <div class="mt-7 border-t border-white/10 pt-6 text-center">
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex cursor-pointer items-center gap-2 text-sm font-semibold text-emerald-400 transition hover:text-emerald-300"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M19 12H5m7 7l-7-7 7-7"
                            />
                        </svg>

                        Kembali ke halaman login
                    </a>
                </div>
            </div>

            {{-- Footer --}}
            <p class="mt-8 text-center text-xs text-white/30">
                &copy; {{ date('Y') }} FEST.TECH — Universitas Nahdlatul Ulama Indonesia
            </p>
        </div>
    </main>

</body>
</html>
