@extends('layouts.admin')

@section('title', 'Manajemen Panitia')

@section('content')
    {{-- Wrapper utama: menjaga jarak konten dari sidebar. --}}
    <div class="mx-auto w-full max-w-7xl space-y-7 px-5 py-6 sm:px-7 sm:py-8 lg:px-9 xl:px-10">

        {{-- Header halaman --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#06251D] via-[#0B3B2D] to-[#075C43] p-6 text-white shadow-xl shadow-emerald-950/10 sm:p-8">
            {{-- Dekorasi cahaya --}}
            <div class="pointer-events-none absolute -right-12 -top-20 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 right-1/3 h-48 w-48 rounded-full bg-cyan-400/10 blur-3xl"></div>

            <div class="relative flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-300">
                        Administrator Panel
                    </p>

                    <h1 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl lg:text-4xl">
                        Manajemen Panitia
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-emerald-50/75 sm:text-base">
                        Kelola profil, informasi kontak, jabatan, dan status anggota panitia Festival Teknologi UNUSIA.
                    </p>
                </div>

                <a
                    href="{{ route('admin.committee-members.create') }}"
                    class="inline-flex cursor-pointer shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-emerald-900 shadow-lg shadow-black/10 transition hover:-translate-y-0.5 hover:bg-emerald-50"
                >
                    <span class="text-lg leading-none">+</span>
                    Tambah Panitia
                </a>
            </div>
        </div>

        {{-- Notifikasi berhasil --}}
        @if (session('success'))
            <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800 shadow-sm">
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-100 font-bold">
                    ✓
                </span>
                <p class="pt-1">{{ session('success') }}</p>
            </div>
        @endif

        {{-- Notifikasi error --}}
        @if (session('error'))
            <div class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800 shadow-sm">
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-red-100 font-bold">
                    !
                </span>
                <p class="pt-1">{{ session('error') }}</p>
            </div>
        @endif

        {{-- Tabel anggota panitia --}}
        <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex flex-col gap-2 border-b border-slate-100 bg-gradient-to-r from-emerald-50/80 to-white px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        Daftar Anggota Panitia
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Informasi seluruh anggota yang terdaftar dalam kepanitiaan.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-bold text-emerald-800">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    Data Panitia
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[950px] text-left text-sm">

                    <thead class="border-b border-slate-200 bg-slate-50/80 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-bold">Anggota Panitia</th>
                            <th class="px-6 py-4 font-bold">Jabatan / Divisi</th>
                            <th class="px-6 py-4 font-bold">Kontak</th>
                            <th class="px-6 py-4 font-bold">Urutan</th>
                            <th class="px-6 py-4 font-bold">Status</th>
                            <th class="px-6 py-4 text-center font-bold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($committeeMembers as $member)
                            <tr class="transition duration-200 hover:bg-emerald-50/30">

                                {{-- Identitas anggota panitia --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($member->photo)
                                            <img
                                                src="{{ asset('storage/' . $member->photo) }}"
                                                alt="{{ $member->name }}"
                                                class="h-12 w-12 shrink-0 rounded-2xl border border-slate-200 object-cover shadow-sm"
                                            >
                                        @else
                                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-sm font-extrabold text-emerald-800">
                                                {{ strtoupper(substr($member->name, 0, 1)) }}
                                            </div>
                                        @endif

                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-900">
                                                {{ $member->name }}
                                            </p>

                                            <p class="mt-1 text-xs text-slate-500">
                                                {{ $member->email ?: 'Email belum diisi' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Jabatan dan divisi --}}
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $member->position ?: '-' }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $member->division ?: 'Divisi belum diisi' }}
                                    </p>
                                </td>

                                {{-- Informasi kontak --}}
                                <td class="px-6 py-4">
                                    <span class="text-slate-700">
                                        {{ $member->phone ?: '-' }}
                                    </span>
                                </td>

                                {{-- Urutan tampilan --}}
                                <td class="px-6 py-4">
                                    <span class="inline-flex min-w-9 items-center justify-center rounded-lg bg-slate-100 px-2.5 py-1.5 font-bold text-slate-700">
                                        {{ $member->sort_order }}
                                    </span>
                                </td>

                                {{-- Status anggota --}}
                                <td class="px-6 py-4">
                                    @if ($member->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600 ring-1 ring-inset ring-slate-200">
                                            <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                {{-- Tombol aksi --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a
                                            href="{{ route('admin.committee-members.edit', $member) }}"
                                            class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:border-blue-300 hover:bg-blue-100"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.committee-members.destroy', $member) }}"
                                            method="POST"
                                            class="delete-committee-member-form"
                                            data-name="{{ $member->name }}"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-bold text-red-700 transition hover:border-red-300 hover:bg-red-100"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div class="mx-auto max-w-sm">
                                        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-3xl text-emerald-700">
                                            ♙
                                        </div>

                                        <h3 class="font-bold text-slate-800">
                                            Belum Ada Anggota Panitia
                                        </h3>

                                        <p class="mt-2 text-sm leading-relaxed text-slate-500">
                                            Tambahkan anggota panitia pertama untuk mulai mengelola kepanitiaan.
                                        </p>

                                        <a
                                            href="{{ route('admin.committee-members.create') }}"
                                            class="mt-5 inline-flex cursor-pointer items-center justify-center rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-800"
                                        >
                                            + Tambah Panitia
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($committeeMembers->hasPages())
                <div class="border-t border-slate-100 bg-slate-50/50 px-5 py-4 sm:px-7">
                    {{ $committeeMembers->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection

{{-- Konfirmasi hapus menggunakan SweetAlert2 --}}
@push('scripts')
    <script>
        document.querySelectorAll('.delete-committee-member-form').forEach((form) => {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                const memberName = this.dataset.name;

                Swal.fire({
                    title: 'Hapus anggota panitia?',
                    text: `Data anggota ${memberName} akan dihapus.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });
    </script>
@endpush
