@extends('layouts.admin')

@section('title', 'Edit Anggota Panitia')

@section('content')
<div class="mx-auto w-full max-w-7xl space-y-7 px-5 py-6 sm:px-7 sm:py-8 lg:px-9 xl:px-10">

    {{-- Header halaman --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#06251D] via-[#0B3D30] to-[#08745A] p-6 text-white shadow-xl shadow-emerald-950/10 sm:p-8">
        {{-- Dekorasi latar --}}
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 right-1/4 h-52 w-52 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="relative z-10">
            <a
                href="{{ route('admin.committee-members.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-emerald-200 transition hover:text-white"
            >
                <span aria-hidden="true">←</span>
                Kembali ke Manajemen Panitia
            </a>

            <div class="mt-7 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-white/10 px-3 py-1.5 text-xs font-semibold tracking-wide text-emerald-100">
                        <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                        EDIT DATA PANITIA
                    </div>

                    <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl lg:text-4xl">
                        Edit Anggota Panitia
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-emerald-100/80 sm:text-base">
                        Perbarui informasi profil, kontak, foto, dan pengaturan tampilan anggota panitia.
                    </p>
                </div>

                <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 backdrop-blur-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-400/20 text-xl">
                        ✏️
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-emerald-100/70">Sedang mengedit</p>
                        <p class="max-w-48 truncate text-sm font-bold text-white">
                            {{ $committeeMember->name }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Error validasi --}}
    @if ($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-700 shadow-sm">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-100 text-lg">
                    !
                </span>

                <div>
                    <p class="font-bold">Data belum dapat disimpan.</p>
                    <p class="mt-1 text-red-600">Periksa kembali beberapa bagian berikut:</p>

                    <ul class="mt-3 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form
        action="{{ route('admin.committee-members.update', $committeeMember) }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-7"
    >
        @csrf
        @method('PUT')

        {{-- Informasi utama --}}
        <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white px-6 py-5 sm:px-8">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-xl text-emerald-700">
                        👤
                    </div>

                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold tracking-widest text-emerald-700">01</span>
                            <h2 class="text-base font-extrabold text-slate-900 sm:text-lg">
                                Informasi Anggota Panitia
                            </h2>
                        </div>

                        <p class="mt-1 text-sm text-slate-500">
                            Perbarui identitas dan informasi profil anggota.
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid gap-x-6 gap-y-5 p-6 sm:grid-cols-2 sm:p-8">

                {{-- Nama lengkap --}}
                <div class="sm:col-span-2">
                    <label for="name" class="mb-2 block text-sm font-bold text-slate-700">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $committeeMember->name) }}"
                        required
                        maxlength="255"
                        placeholder="Masukkan nama lengkap"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                    >
                </div>

                {{-- Jabatan --}}
                <div>
                    <label for="position" class="mb-2 block text-sm font-bold text-slate-700">
                        Jabatan / Posisi
                    </label>

                    <input
                        type="text"
                        id="position"
                        name="position"
                        value="{{ old('position', $committeeMember->position) }}"
                        maxlength="255"
                        placeholder="Contoh: Ketua Pelaksana"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                    >
                </div>

                {{-- Divisi --}}
                <div>
                    <label for="division" class="mb-2 block text-sm font-bold text-slate-700">
                        Divisi
                    </label>

                    <input
                        type="text"
                        id="division"
                        name="division"
                        value="{{ old('division', $committeeMember->division) }}"
                        maxlength="255"
                        placeholder="Contoh: Acara"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                    >
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="mb-2 block text-sm font-bold text-slate-700">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $committeeMember->email) }}"
                        maxlength="255"
                        placeholder="nama@email.com"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                    >
                </div>

                {{-- Nomor telepon --}}
                <div>
                    <label for="phone" class="mb-2 block text-sm font-bold text-slate-700">
                        Nomor Telepon
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $committeeMember->phone) }}"
                        maxlength="30"
                        placeholder="08xxxxxxxxxx"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                    >
                </div>

                {{-- Biografi --}}
                <div class="sm:col-span-2">
                    <label for="bio" class="mb-2 block text-sm font-bold text-slate-700">
                        Biografi
                    </label>

                    <textarea
                        id="bio"
                        name="bio"
                        rows="5"
                        placeholder="Tuliskan pengalaman, latar belakang, atau profil singkat anggota panitia..."
                        class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm leading-relaxed text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                    >{{ old('bio', $committeeMember->bio) }}</textarea>
                </div>

                {{-- Foto --}}
                <div class="sm:col-span-2">
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-slate-700">
                            Foto Profil
                        </label>
                        <p class="mt-1 text-xs text-slate-500">
                            Foto yang saat ini digunakan dan pratinjau foto pengganti.
                        </p>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">

                        {{-- Foto saat ini --}}
                        <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5">
                            <div class="mb-4 flex items-center justify-between gap-2">
                                <p class="text-sm font-bold text-slate-700">Foto Saat Ini</p>
                                <span class="rounded-full bg-slate-200 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-slate-600">
                                    Tersimpan
                                </span>
                            </div>

                            @if ($committeeMember->photo)
                                <img
                                    src="{{ asset('storage/' . $committeeMember->photo) }}"
                                    alt="{{ $committeeMember->name }}"
                                    class="h-36 w-36 rounded-2xl border border-slate-200 bg-white object-cover shadow-sm"
                                >
                            @else
                                <div class="flex h-36 w-36 flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white text-slate-400">
                                    <span class="text-3xl">📷</span>
                                    <span class="mt-2 text-xs font-medium">Belum ada foto</span>
                                </div>
                            @endif
                        </div>

                        {{-- Foto pengganti --}}
                        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/40 p-5">
                            <div class="mb-4 flex items-center justify-between gap-2">
                                <p class="text-sm font-bold text-slate-700">Foto Pengganti</p>
                                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-emerald-700">
                                    Pratinjau
                                </span>
                            </div>

                            <div class="flex min-h-36 items-center gap-4">
                                <div class="flex h-36 w-36 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-dashed border-emerald-300 bg-white">
                                    <img
                                        id="photo-preview"
                                        src=""
                                        alt="Pratinjau foto baru"
                                        class="hidden h-full w-full object-cover"
                                    >

                                    <div id="photo-placeholder" class="flex flex-col items-center text-emerald-400">
                                        <span class="text-3xl">＋</span>
                                        <span class="mt-2 text-xs font-semibold">Pilih foto</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5">
                        <label for="photo" class="mb-2 block text-sm font-bold text-slate-700">
                            Ganti Foto
                        </label>

                        <input
                            type="file"
                            id="photo"
                            name="photo"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="block w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-600 transition file:mr-4 file:cursor-pointer file:border-0 file:bg-emerald-100 file:px-5 file:py-3.5 file:font-bold file:text-emerald-800 hover:border-emerald-300 hover:file:bg-emerald-200"
                        >

                        <p class="mt-2 text-xs leading-relaxed text-slate-500">
                            Kosongkan jika tidak ingin mengganti foto. Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Pengaturan tampilan --}}
        <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white px-6 py-5 sm:px-8">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-cyan-100 text-xl text-cyan-700">
                        ⚙️
                    </div>

                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold tracking-widest text-cyan-700">02</span>
                            <h2 class="text-base font-extrabold text-slate-900 sm:text-lg">
                                Pengaturan Tampilan
                            </h2>
                        </div>

                        <p class="mt-1 text-sm text-slate-500">
                            Atur status dan urutan profil pada halaman publik.
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid gap-6 p-6 sm:grid-cols-2 sm:p-8">

                {{-- Status anggota --}}
                <div>
                    <label for="is_active" class="mb-2 block text-sm font-bold text-slate-700">
                        Status Anggota <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="is_active"
                        name="is_active"
                        required
                        class="w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm text-slate-800 outline-none transition hover:border-slate-300 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                    >
                        <option value="1" @selected(old('is_active', (string) $committeeMember->is_active) == '1')>
                            Aktif
                        </option>

                        <option value="0" @selected(old('is_active', (string) $committeeMember->is_active) == '0')>
                            Nonaktif
                        </option>
                    </select>

                    <p class="mt-2 text-xs leading-relaxed text-slate-500">
                        Anggota nonaktif tidak ditampilkan pada halaman publik jika mengikuti filter status aktif.
                    </p>
                </div>

                {{-- Urutan tampilan --}}
                <div>
                    <label for="sort_order" class="mb-2 block text-sm font-bold text-slate-700">
                        Urutan Tampilan <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        id="sort_order"
                        name="sort_order"
                        value="{{ old('sort_order', $committeeMember->sort_order) }}"
                        min="0"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm text-slate-800 outline-none transition hover:border-slate-300 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                    >

                    <p class="mt-2 text-xs leading-relaxed text-slate-500">
                        Angka lebih kecil akan ditampilkan lebih dahulu.
                    </p>
                </div>
            </div>
        </section>

        {{-- Tombol aksi --}}
        <div class="flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-5">
            <a
                href="{{ route('admin.committee-members.index') }}"
                class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-800"
            >
                <span aria-hidden="true">←</span>
                Batal
            </a>

            <button
                type="submit"
                class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-emerald-600 px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-900/15 transition hover:-translate-y-0.5 hover:from-emerald-800 hover:to-emerald-700 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-emerald-500/20"
            >
                <span aria-hidden="true">✓</span>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

{{-- Preview foto baru sebelum disimpan --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const photoInput = document.getElementById('photo');
        const photoPreview = document.getElementById('photo-preview');
        const photoPlaceholder = document.getElementById('photo-placeholder');

        // Simpan URL preview agar bisa dibersihkan ketika foto diganti.
        let previewUrl = null;

        photoInput?.addEventListener('change', function (event) {
            const file = event.target.files?.[0];

            // Bersihkan preview sebelumnya.
            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            // Jika tidak ada file, kembalikan tampilan awal.
            if (!file) {
                photoPreview.classList.add('hidden');
                photoPreview.removeAttribute('src');
                photoPlaceholder.classList.remove('hidden');
                return;
            }

            // Tampilkan pratinjau foto yang baru dipilih.
            previewUrl = URL.createObjectURL(file);
            photoPreview.src = previewUrl;
            photoPreview.classList.remove('hidden');
            photoPlaceholder.classList.add('hidden');
        });

        // Lepaskan URL sementara ketika halaman ditinggalkan.
        window.addEventListener('beforeunload', function () {
            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }
        });
    });
</script>
@endsection
