@extends('layouts.admin')

@section('title', 'Edit Akun - Festival Teknologi')

@section('content')

<main class="min-h-full px-5 py-6 sm:px-7 sm:py-8 lg:px-9">
    <div class="mx-auto w-full max-w-5xl space-y-7">

        {{-- Hero halaman edit akun --}}
        <section class="relative isolate overflow-hidden rounded-3xl bg-[#06251D] p-6 shadow-xl shadow-emerald-950/10 sm:p-8">
            <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-emerald-400/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 left-1/3 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>

            <div class="relative">
                <a href="{{ route('admin.users.index') }}"
                    class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-emerald-200 transition hover:text-white">
                    <span aria-hidden="true">←</span>
                    Kembali ke Manajemen Users
                </a>

                <div class="mt-7 flex flex-col gap-5 sm:flex-row sm:items-center">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-2xl font-black text-emerald-100 shadow-lg">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <div class="min-w-0">
                        <div class="inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-emerald-200">
                            Account Management
                        </div>

                        <h1 class="mt-3 text-3xl font-black tracking-tight text-white sm:text-4xl">
                            Edit Akun
                        </h1>

                        <p class="mt-2 text-sm leading-6 text-emerald-100/70">
                            Perbarui informasi dan hak akses akun website Festival Teknologi UNUSIA.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Informasi akun yang sedang diedit --}}
        <section class="relative overflow-hidden rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 via-white to-white p-5 shadow-sm sm:p-6">
            <div class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-emerald-200/40 blur-2xl"></div>

            <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl {{ $user->role === 'admin' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700' }} text-xl font-black">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-emerald-700/70">
                        Akun yang dipilih
                    </p>

                    <h2 class="mt-1 break-words text-lg font-black text-slate-900">
                        {{ $user->name }}
                    </h2>

                    <p class="mt-1 break-all text-sm text-slate-500">
                        {{ $user->email }}
                    </p>
                </div>

                <div class="sm:text-right">
                    @if ($user->role === 'admin')
                        <span class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                            Administrator
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            Participant
                        </span>
                    @endif

                    <p class="mt-2 text-xs text-slate-400">
                        ID Akun #{{ $user->id }}
                    </p>
                </div>
            </div>
        </section>

        {{-- Form perubahan data akun --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

            {{-- Header form --}}
            <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-5 sm:px-7">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-700">
                    ✎
                </div>

                <div>
                    <h2 class="font-bold text-slate-900">Informasi Akun</h2>
                    <p class="mt-0.5 text-xs text-slate-500">
                        Lengkapi informasi akun yang ingin diperbarui.
                    </p>
                </div>
            </div>

            <form action="{{ route('admin.users.update', $user) }}" method="POST" class="p-5 sm:p-7">
                @csrf
                @method('PUT')

                <div class="space-y-7">

                    {{-- Field nama --}}
                    <div>
                        <label for="name" class="mb-2 block text-sm font-bold text-slate-700">
                            Nama Lengkap
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            required
                            maxlength="255"
                            autocomplete="name"
                            placeholder="Masukkan nama lengkap"
                            class="w-full rounded-xl border bg-slate-50 px-4 py-3.5 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 @error('name') border-red-400 focus:border-red-400 focus:ring-red-500/10 @else border-slate-200 focus:border-emerald-500 @enderror"
                        >

                        @error('name')
                            <p class="mt-2 flex items-center gap-2 text-xs font-medium text-red-600">
                                <span>!</span>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Field email --}}
                    <div>
                        <label for="email" class="mb-2 block text-sm font-bold text-slate-700">
                            Alamat Email
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            maxlength="255"
                            autocomplete="email"
                            placeholder="contoh@email.com"
                            class="w-full rounded-xl border bg-slate-50 px-4 py-3.5 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 @error('email') border-red-400 focus:border-red-400 focus:ring-red-500/10 @else border-slate-200 focus:border-emerald-500 @enderror"
                        >

                        @error('email')
                            <p class="mt-2 flex items-center gap-2 text-xs font-medium text-red-600">
                                <span>!</span>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Field role akun --}}
                    <div>
                        <label for="role" class="mb-2 block text-sm font-bold text-slate-700">
                            Hak Akses Akun
                            <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="role"
                            name="role"
                            required
                            class="w-full cursor-pointer rounded-xl border bg-slate-50 px-4 py-3.5 text-sm text-slate-700 outline-none transition focus:bg-white focus:ring-4 focus:ring-emerald-500/10 @error('role') border-red-400 focus:border-red-400 focus:ring-red-500/10 @else border-slate-200 focus:border-emerald-500 @enderror"
                        >
                            <option value="participant" @selected(old('role', $user->role) === 'participant')>
                                Participant
                            </option>

                            <option value="admin" @selected(old('role', $user->role) === 'admin')>
                                Administrator
                            </option>
                        </select>

                        @error('role')
                            <p class="mt-2 flex items-center gap-2 text-xs font-medium text-red-600">
                                <span>!</span>
                                {{ $message }}
                            </p>
                        @enderror

                        <p class="mt-2 text-xs leading-5 text-slate-400">
                            Administrator memiliki akses ke seluruh fitur pengelolaan website.
                        </p>

                        {{-- Penjelasan perbedaan hak akses --}}
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            <div class="rounded-xl border border-emerald-100 bg-emerald-50/70 p-4">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">♙</span>
                                    <p class="text-sm font-bold text-emerald-800">Participant</p>
                                </div>
                                <p class="mt-2 text-xs leading-5 text-emerald-800/70">
                                    Akun peserta untuk mengakses fitur pendaftaran dan informasi kompetisi.
                                </p>
                            </div>

                            <div class="rounded-xl border border-blue-100 bg-blue-50/70 p-4">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-100 text-blue-700">◈</span>
                                    <p class="text-sm font-bold text-blue-800">Administrator</p>
                                </div>
                                <p class="mt-2 text-xs leading-5 text-blue-800/70">
                                    Akun pengelola dengan akses ke fitur administrasi website.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Informasi keamanan --}}
                <div class="mt-8 rounded-2xl border border-amber-200 bg-amber-50 p-4 sm:p-5">
                    <div class="flex items-start gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                            !
                        </div>

                        <div>
                            <p class="text-sm font-bold text-amber-900">
                                Informasi Keamanan
                            </p>

                            <p class="mt-1 text-xs leading-6 text-amber-800/80">
                                Password akun tidak akan berubah melalui formulir ini. Perubahan role akan memengaruhi hak akses pengguna. Pastikan hak akses yang diberikan sudah sesuai.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Tombol aksi form --}}
                <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">

                    <a href="{{ route('admin.users.index') }}"
                        class="inline-flex cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50">
                        Batal
                    </a>

                    <button type="submit"
                        class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:-translate-y-0.5 hover:bg-emerald-700 hover:shadow-emerald-700/25">
                        <span>✓</span>
                        Simpan Perubahan
                    </button>

                </div>

            </form>
        </section>

    </div>
</main>

@endsection
