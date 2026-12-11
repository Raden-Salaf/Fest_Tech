
@extends('layouts.admin')

@section('title', 'Edit Juri')

@section('content')
    {{-- Wrapper utama: memberi jarak dari sidebar dan menjaga layout responsif. --}}
    <div class="mx-auto w-full max-w-7xl space-y-7 px-5 py-6 sm:px-7 sm:py-8 lg:px-9 xl:px-10">

        {{-- Header halaman --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#06251D] via-[#0B3B2D] to-[#075C43] p-6 text-white shadow-xl shadow-emerald-950/10 sm:p-8">
            {{-- Dekorasi cahaya --}}
            <div class="pointer-events-none absolute -right-12 -top-20 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 right-1/3 h-48 w-48 rounded-full bg-cyan-400/10 blur-3xl"></div>

            <div class="relative">
                <a
                    href="{{ route('admin.judges.index') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-medium text-emerald-50 transition hover:border-white/30 hover:bg-white/15"
                >
                    <span aria-hidden="true">←</span>
                    Kembali ke Manajemen Juri
                </a>

                <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-300">
                            Manajemen Juri
                        </p>

                        <h1 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl lg:text-4xl">
                            Edit Data Juri
                        </h1>

                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-emerald-50/75 sm:text-base">
                            Perbarui profil profesional, penugasan kompetisi, dan pengaturan tampilan juri.
                        </p>
                    </div>

                    <div class="flex items-center gap-3 rounded-2xl border border-white/15 bg-white/10 p-3 sm:min-w-56">
                        @if ($judge->photo)
                            <img
                                src="{{ asset('storage/' . $judge->photo) }}"
                                alt="{{ $judge->name }}"
                                class="h-12 w-12 rounded-xl border border-white/20 object-cover"
                            >
                        @else
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-400/20 text-lg font-bold text-emerald-200">
                                {{ strtoupper(substr($judge->name, 0, 1)) }}
                            </div>
                        @endif

                        <div class="min-w-0">
                            <p class="text-xs text-emerald-100/70">Profil yang sedang diedit</p>
                            <p class="truncate text-sm font-bold text-white">{{ $judge->name }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Error validasi --}}
        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-800 shadow-sm">
                <div class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-100 font-bold text-red-700">
                        !
                    </span>

                    <div>
                        <p class="font-bold">Data belum dapat disimpan</p>
                        <p class="mt-1 text-red-700/80">Periksa kembali beberapa bagian berikut:</p>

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
            action="{{ route('admin.judges.update', $judge) }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6"
        >
            @csrf
            @method('PUT')

            {{-- Informasi utama juri --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                <div class="border-b border-slate-100 bg-gradient-to-r from-emerald-50/80 to-white px-5 py-5 sm:px-7">
                    <div class="flex items-start gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-lg font-extrabold text-emerald-800">
                            01
                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Informasi Juri</h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Perbarui identitas dan informasi profesional juri.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-7">

                    {{-- Nama juri --}}
                    <div class="sm:col-span-2">
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $judge->name) }}"
                            required
                            maxlength="255"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-400 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        >
                    </div>

                    {{-- Jabatan --}}
                    <div>
                        <label for="position" class="mb-2 block text-sm font-semibold text-slate-700">
                            Jabatan / Profesi
                        </label>

                        <input
                            type="text"
                            id="position"
                            name="position"
                            value="{{ old('position', $judge->position) }}"
                            maxlength="255"
                            placeholder="Contoh: Senior Web Developer"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-400 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        >
                    </div>

                    {{-- Institusi --}}
                    <div>
                        <label for="institution" class="mb-2 block text-sm font-semibold text-slate-700">
                            Institusi / Perusahaan
                        </label>

                        <input
                            type="text"
                            id="institution"
                            name="institution"
                            value="{{ old('institution', $judge->institution) }}"
                            maxlength="255"
                            placeholder="Contoh: PT Teknologi Indonesia"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-400 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        >
                    </div>

                    {{-- Keahlian --}}
                    <div class="sm:col-span-2">
                        <label for="expertise" class="mb-2 block text-sm font-semibold text-slate-700">
                            Bidang Keahlian
                        </label>

                        <input
                            type="text"
                            id="expertise"
                            name="expertise"
                            value="{{ old('expertise', $judge->expertise) }}"
                            maxlength="255"
                            placeholder="Contoh: Web Development, UI/UX Design"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-400 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        >
                    </div>

                    {{-- Biografi --}}
                    <div class="sm:col-span-2">
                        <label for="bio" class="mb-2 block text-sm font-semibold text-slate-700">
                            Biografi
                        </label>

                        <textarea
                            id="bio"
                            name="bio"
                            rows="5"
                            placeholder="Tuliskan pengalaman, latar belakang, atau profil singkat juri..."
                            class="w-full resize-y rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm leading-relaxed text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-400 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        >{{ old('bio', $judge->bio) }}</textarea>
                    </div>

                    {{-- Foto saat ini dan foto pengganti --}}
                    <div class="sm:col-span-2">
                        <div class="mb-3">
                            <label class="block text-sm font-semibold text-slate-700">
                                Foto Profil
                            </label>

                            <p class="mt-1 text-xs text-slate-500">
                                Foto saat ini akan tetap digunakan jika kamu tidak mengunggah foto baru.
                            </p>
                        </div>

                        <div class="grid gap-5 md:grid-cols-2">
                            {{-- Foto saat ini --}}
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Foto Saat Ini
                                </p>

                                @if ($judge->photo)
                                    <img
                                        src="{{ asset('storage/' . $judge->photo) }}"
                                        alt="{{ $judge->name }}"
                                        class="h-36 w-36 rounded-2xl border border-slate-200 bg-white object-cover shadow-sm"
                                    >
                                @else
                                    <div class="flex h-36 w-36 items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white text-center text-xs text-slate-400">
                                        Belum ada foto
                                    </div>
                                @endif
                            </div>

                            {{-- Preview foto baru --}}
                            <div class="rounded-2xl border border-dashed border-emerald-300 bg-emerald-50/40 p-4">
                                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-emerald-800">
                                    Pratinjau Foto Baru
                                </p>

                                <img
                                    id="photo-preview"
                                    src=""
                                    alt="Pratinjau foto baru"
                                    class="hidden h-36 w-36 rounded-2xl border border-emerald-200 bg-white object-cover shadow-sm"
                                >

                                <div
                                    id="photo-placeholder"
                                    class="flex h-36 w-36 items-center justify-center rounded-2xl border border-dashed border-emerald-200 bg-white text-center text-xs text-emerald-700/60"
                                >
                                    Foto baru akan muncul di sini
                                </div>
                            </div>
                        </div>

                        <div class="mt-5">
                            <label for="photo" class="mb-2 block text-sm font-semibold text-slate-700">
                                Ganti Foto
                            </label>

                            <input
                                type="file"
                                id="photo"
                                name="photo"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-slate-50 text-sm text-slate-600 transition file:mr-4 file:cursor-pointer file:border-0 file:bg-emerald-100 file:px-4 file:py-3 file:font-semibold file:text-emerald-800 hover:border-emerald-400 hover:file:bg-emerald-200"
                            >

                            <p class="mt-2 text-xs leading-relaxed text-slate-500">
                                Kosongkan jika tidak ingin mengganti foto. Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Penugasan kompetisi --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                <div class="border-b border-slate-100 bg-gradient-to-r from-emerald-50/80 to-white px-5 py-5 sm:px-7">
                    <div class="flex items-start gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-lg font-extrabold text-emerald-800">
                            02
                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Penugasan Kompetisi</h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Pilih kompetisi yang menjadi tanggung jawab juri ini.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-5 sm:p-7">
                    @if ($competitions->isNotEmpty())
                        <div class="grid gap-3 sm:grid-cols-2">
                            @foreach ($competitions as $competition)
                                <label
                                    for="competition_{{ $competition->id }}"
                                    class="flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-emerald-400 hover:bg-emerald-50/50 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50"
                                >
                                    <input
                                        type="checkbox"
                                        id="competition_{{ $competition->id }}"
                                        name="competitions[]"
                                        value="{{ $competition->id }}"
                                        @checked(in_array(
                                            $competition->id,
                                            old('competitions', $selectedCompetitions)
                                        ))
                                        class="mt-1 h-4 w-4 cursor-pointer rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                                    >

                                    <span class="min-w-0">
                                        <span class="block text-sm font-bold text-slate-800">
                                            {{ $competition->name }}
                                        </span>

                                        <span class="mt-1 block text-xs capitalize text-slate-500">
                                            {{ $competition->type }} · {{ $competition->status }}
                                        </span>
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        <div class="mt-5 flex items-start gap-2 rounded-xl bg-blue-50 px-4 py-3 text-xs leading-relaxed text-blue-800">
                            <span class="font-bold">i</span>
                            <p>
                                Perubahan pilihan kompetisi akan menggantikan penugasan sebelumnya.
                            </p>
                        </div>
                    @else
                        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
                            Belum ada kompetisi yang tersedia.
                        </div>
                    @endif
                </div>
            </section>

            {{-- Pengaturan publikasi --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                <div class="border-b border-slate-100 bg-gradient-to-r from-emerald-50/80 to-white px-5 py-5 sm:px-7">
                    <div class="flex items-start gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-lg font-extrabold text-emerald-800">
                            03
                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Pengaturan Tampilan</h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Atur status publikasi dan urutan profil juri pada halaman publik.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-7">

                    {{-- Status --}}
                    <div>
                        <label for="is_active" class="mb-2 block text-sm font-semibold text-slate-700">
                            Status Juri <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="is_active"
                            name="is_active"
                            required
                            class="w-full cursor-pointer rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition hover:border-slate-400 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        >
                            <option value="1" @selected(old('is_active', (string) $judge->is_active) == '1')>
                                Aktif
                            </option>

                            <option value="0" @selected(old('is_active', (string) $judge->is_active) == '0')>
                                Nonaktif
                            </option>
                        </select>

                        <p class="mt-2 text-xs text-slate-500">
                            Status aktif menentukan apakah profil ditampilkan pada halaman publik.
                        </p>
                    </div>

                    {{-- Urutan --}}
                    <div>
                        <label for="sort_order" class="mb-2 block text-sm font-semibold text-slate-700">
                            Urutan Tampilan <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="number"
                            id="sort_order"
                            name="sort_order"
                            value="{{ old('sort_order', $judge->sort_order) }}"
                            min="0"
                            required
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition hover:border-slate-400 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        >

                        <p class="mt-2 text-xs text-slate-500">
                            Angka lebih kecil akan ditampilkan lebih dahulu.
                        </p>
                    </div>
                </div>
            </section>

            {{-- Tombol aksi --}}
            <div class="flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:justify-end sm:p-5">
                <a
                    href="{{ route('admin.judges.index') }}"
                    class="inline-flex cursor-pointer items-center justify-center rounded-xl border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-emerald-600 px-7 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-900/15 transition hover:-translate-y-0.5 hover:from-emerald-800 hover:to-emerald-700 hover:shadow-xl"
                >
                    <span aria-hidden="true">✓</span>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- Preview foto sebelum disimpan --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const photoInput = document.getElementById('photo');
            const photoPreview = document.getElementById('photo-preview');
            const photoPlaceholder = document.getElementById('photo-placeholder');

            // Pastikan semua elemen tersedia sebelum memasang event.
            if (!photoInput || !photoPreview || !photoPlaceholder) {
                return;
            }

            photoInput.addEventListener('change', function (event) {
                const file = event.target.files[0];

                // Jika file tidak dipilih, tampilkan kembali placeholder.
                if (!file) {
                    photoPreview.src = '';
                    photoPreview.classList.add('hidden');
                    photoPlaceholder.classList.remove('hidden');
                    return;
                }

                // Tampilkan pratinjau file gambar yang dipilih.
                const imageUrl = URL.createObjectURL(file);

                photoPreview.src = imageUrl;
                photoPreview.classList.remove('hidden');
                photoPlaceholder.classList.add('hidden');

                // Bersihkan URL sementara setelah gambar selesai dimuat.
                photoPreview.onload = function () {
                    URL.revokeObjectURL(imageUrl);
                };
            });
        });
    </script>
@endsection
