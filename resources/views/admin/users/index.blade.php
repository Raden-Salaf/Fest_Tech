@extends('layouts.admin')

@section('title', 'Manajemen Users - Festival Teknologi')

@section('content')

<main class="min-h-full px-5 py-6 sm:px-7 sm:py-8 lg:px-9">
    <div class="mx-auto w-full max-w-7xl space-y-7">

        {{-- Hero halaman manajemen users --}}
        <section class="relative isolate overflow-hidden rounded-3xl bg-[#06251D] p-6 shadow-xl shadow-emerald-950/10 sm:p-8">
            {{-- Dekorasi cahaya latar --}}
            <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-emerald-400/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 left-1/3 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>

            <div class="relative flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-emerald-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                        Administrator Workspace
                    </div>

                    <h1 class="mt-4 text-3xl font-black tracking-tight text-white sm:text-4xl">
                        Manajemen Users
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-7 text-emerald-100/70 sm:text-base">
                        Kelola seluruh akun yang terdaftar di website Festival Teknologi UNUSIA. Pantau administrator dan peserta melalui satu tempat.
                    </p>
                </div>

                <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/[0.06] p-4 backdrop-blur-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-400/15 text-2xl text-emerald-200">
                        ♙
                    </div>
                    <div>
                        <p class="text-xs font-medium text-emerald-100/60">Total akun terdaftar</p>
                        <p class="mt-1 text-2xl font-black text-white">{{ number_format($totalUsers) }}</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Ringkasan statistik akun --}}
        <section class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">

            {{-- Total seluruh akun --}}
            <div class="group relative overflow-hidden rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 via-white to-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-emerald-900/10">
                <div class="pointer-events-none absolute -right-8 -top-8 h-32 w-32 rounded-full bg-emerald-200/40 blur-2xl transition group-hover:bg-emerald-300/60"></div>

                <div class="relative">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-600 text-xl text-white shadow-lg shadow-emerald-600/20">
                            ♙
                        </div>
                        <span class="rounded-full border border-emerald-200 bg-white/80 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-700">
                            All Accounts
                        </span>
                    </div>

                    <p class="mt-5 text-sm font-semibold text-emerald-800/70">Total Akun</p>
                    <p class="mt-1 text-4xl font-black tracking-tight text-slate-900">
                        {{ number_format($totalUsers) }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">Seluruh akun terdaftar di website</p>
                </div>
            </div>

            {{-- Total administrator --}}
            <div class="group relative overflow-hidden rounded-2xl border border-blue-100 bg-gradient-to-br from-blue-50 via-white to-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-blue-900/10">
                <div class="pointer-events-none absolute -right-8 -top-8 h-32 w-32 rounded-full bg-blue-200/40 blur-2xl transition group-hover:bg-blue-300/60"></div>

                <div class="relative">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-600 text-xl text-white shadow-lg shadow-blue-600/20">
                            ◈
                        </div>
                        <span class="rounded-full border border-blue-200 bg-white/80 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-blue-700">
                            Admin Role
                        </span>
                    </div>

                    <p class="mt-5 text-sm font-semibold text-blue-800/70">Administrator</p>
                    <p class="mt-1 text-4xl font-black tracking-tight text-slate-900">
                        {{ number_format($totalAdmins) }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">Akun pengelola website</p>
                </div>
            </div>

            {{-- Total participant --}}
            <div class="group relative overflow-hidden rounded-2xl border border-violet-100 bg-gradient-to-br from-violet-50 via-white to-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-violet-900/10 sm:col-span-2 xl:col-span-1">
                <div class="pointer-events-none absolute -right-8 -top-8 h-32 w-32 rounded-full bg-violet-200/40 blur-2xl transition group-hover:bg-violet-300/60"></div>

                <div class="relative">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-600 text-xl text-white shadow-lg shadow-violet-600/20">
                            ♧
                        </div>
                        <span class="rounded-full border border-violet-200 bg-white/80 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-violet-700">
                            Participant Role
                        </span>
                    </div>

                    <p class="mt-5 text-sm font-semibold text-violet-800/70">Participant</p>
                    <p class="mt-1 text-4xl font-black tracking-tight text-slate-900">
                        {{ number_format($totalParticipants) }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">Akun peserta website</p>
                </div>
            </div>

        </section>

        {{-- Panel pencarian dan filter --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-5 sm:px-6">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-lg text-emerald-700">
                    ⌕
                </div>
                <div>
                    <h2 class="font-bold text-slate-900">Pencarian & Filter</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Temukan akun berdasarkan nama, email, atau role</p>
                </div>
            </div>

            <form action="{{ route('admin.users.index') }}" method="GET" class="p-5 sm:p-6">
                <div class="grid gap-4 lg:grid-cols-[1fr_240px_auto] lg:items-end">

                    {{-- Pencarian nama dan email --}}
                    <div>
                        <label for="search" class="mb-2 block text-sm font-semibold text-slate-700">
                            Cari Akun
                        </label>

                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-slate-400">
                                ⌕
                            </span>

                            <input
                                type="text"
                                name="search"
                                id="search"
                                value="{{ request('search') }}"
                                placeholder="Masukkan nama atau email..."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                            >
                        </div>
                    </div>

                    {{-- Filter role --}}
                    <div>
                        <label for="role" class="mb-2 block text-sm font-semibold text-slate-700">
                            Filter Role
                        </label>

                        <select
                            name="role"
                            id="role"
                            class="w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        >
                            <option value="">Semua Role</option>
                            <option value="admin" @selected(request('role') === 'admin')>
                                Administrator
                            </option>
                            <option value="participant" @selected(request('role') === 'participant')>
                                Participant
                            </option>
                        </select>
                    </div>

                    {{-- Tombol pencarian dan reset --}}
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <button
                            type="submit"
                            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/15 transition hover:-translate-y-0.5 hover:bg-emerald-700"
                        >
                            <span>⌕</span>
                            Cari Akun
                        </button>

                        <a
                            href="{{ route('admin.users.index') }}"
                            class="inline-flex cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50"
                        >
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </section>

        {{-- Daftar seluruh akun --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

            <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:px-6">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-bold text-slate-900">Daftar Akun Website</h2>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">
                            USERS
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500">
                        Menampilkan akun administrator dan participant.
                    </p>
                </div>

                <div class="flex items-center gap-2 text-xs font-medium text-slate-500">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    Data akun terdaftar
                </div>
            </div>

            @if ($users->isEmpty())

                {{-- Empty state --}}
                <div class="px-5 py-16 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-3xl text-slate-400">
                        ♙
                    </div>

                    <h3 class="mt-5 font-bold text-slate-800">Akun Tidak Ditemukan</h3>
                    <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-500">
                        Tidak ada akun yang sesuai dengan pencarian atau filter saat ini. Coba gunakan kata kunci yang berbeda.
                    </p>

                    <a href="{{ route('admin.users.index') }}"
                        class="mt-5 inline-flex cursor-pointer items-center justify-center rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-700">
                        Tampilkan Semua Akun
                    </a>
                </div>

            @else

                {{-- Tampilan tabel desktop --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full min-w-[850px] text-left text-sm">
                        <thead class="bg-slate-50/90 text-[11px] uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-bold">No.</th>
                                <th class="px-6 py-4 font-bold">Nama Akun</th>
                                <th class="px-6 py-4 font-bold">Email</th>
                                <th class="px-6 py-4 font-bold">Role</th>
                                <th class="px-6 py-4 font-bold">Tanggal Bergabung</th>
                                <th class="px-6 py-4 text-right font-bold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach ($users as $index => $user)
                                <tr class="transition duration-200 hover:bg-emerald-50/40">

                                    {{-- Nomor urut pagination --}}
                                    <td class="px-6 py-4 text-xs font-semibold tabular-nums text-slate-400">
                                        {{ $users->firstItem() + $index }}
                                    </td>

                                    {{-- Nama akun dengan avatar inisial --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $user->role === 'admin' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700' }} text-sm font-black">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-bold text-slate-800">{{ $user->name }}</p>
                                                <p class="mt-0.5 text-[11px] text-slate-400">Account #{{ $user->id }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Email --}}
                                    <td class="px-6 py-4 text-slate-600">
                                        <span class="break-all">{{ $user->email }}</span>
                                    </td>

                                    {{-- Role --}}
                                    <td class="px-6 py-4">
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
                                    </td>

                                    {{-- Tanggal bergabung --}}
                                    <td class="px-6 py-4 text-slate-600">
                                        {{ $user->created_at?->format('d M Y') ?? '-' }}
                                    </td>

                                    {{-- Aksi edit dan hapus --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('admin.users.edit', $user) }}"
                                                class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-emerald-200 bg-white px-3.5 py-2 text-xs font-bold text-emerald-700 transition hover:border-emerald-400 hover:bg-emerald-50"
                                            >
                                                Edit
                                            </a>

                                            <a
                                                href="{{ route('admin.users.destroy', $user) }}"
                                                data-confirm-delete
                                                data-confirm-title="Hapus akun {{ $user->name }}?"
                                                data-confirm-text="Akun ini akan dihapus secara permanen. Tindakan ini tidak dapat dibatalkan."
                                                data-confirm-button="Ya, hapus"
                                                data-confirm-cancel="Batal"
                                                class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-red-200 bg-white px-3.5 py-2 text-xs font-bold text-red-600 transition hover:border-red-300 hover:bg-red-50"
                                            >
                                                Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Tampilan kartu mobile --}}
                <div class="divide-y divide-slate-100 md:hidden">
                    @foreach ($users as $index => $user)
                        <article class="p-5 transition hover:bg-slate-50/70">
                            <div class="flex items-start gap-3">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $user->role === 'admin' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700' }} text-base font-black">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="break-words font-bold text-slate-900">{{ $user->name }}</h3>

                                        @if ($user->role === 'admin')
                                            <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-blue-700">
                                                Administrator
                                            </span>
                                        @else
                                            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">
                                                Participant
                                            </span>
                                        @endif
                                    </div>

                                    <p class="mt-1 break-all text-sm text-slate-500">{{ $user->email }}</p>
                                    <p class="mt-2 text-xs text-slate-400">
                                        Akun #{{ $user->id }}
                                        <span class="mx-1">·</span>
                                        Bergabung {{ $user->created_at?->format('d M Y') ?? '-' }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-4 flex gap-2">
                                <a
                                    href="{{ route('admin.users.edit', $user) }}"
                                    class="inline-flex flex-1 cursor-pointer items-center justify-center rounded-xl border border-emerald-200 bg-white px-4 py-2.5 text-xs font-bold text-emerald-700 transition hover:bg-emerald-50"
                                >
                                    Edit Akun
                                </a>

                                <a
                                    href="{{ route('admin.users.destroy', $user) }}"
                                    data-confirm-delete
                                    data-confirm-title="Hapus akun {{ $user->name }}?"
                                    data-confirm-text="Akun ini akan dihapus secara permanen. Tindakan ini tidak dapat dibatalkan."
                                    data-confirm-button="Ya, hapus"
                                    data-confirm-cancel="Batal"
                                    class="inline-flex flex-1 cursor-pointer items-center justify-center rounded-xl border border-red-200 bg-white px-4 py-2.5 text-xs font-bold text-red-600 transition hover:bg-red-50"
                                >
                                    Hapus Akun
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $users->links() }}
                </div>

            @endif
        </section>

    </div>
</main>

@endsection
