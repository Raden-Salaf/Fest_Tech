@extends('layouts.admin')

@section('title', 'Tambah Kompetisi')

@section('page-heading', 'Tambah Kompetisi')

@section('content')
<div class="mx-auto max-w-6xl space-y-7 p-4 sm:p-6 lg:p-8">

    {{-- Header halaman --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#06251D] via-[#0B3B2D] to-emerald-800 p-6 text-white shadow-xl sm:p-8">
        <div class="pointer-events-none absolute -right-16 -top-24 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 right-1/3 h-48 w-48 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-white/10 px-3 py-1.5 text-xs font-semibold text-emerald-100">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    MANAJEMEN KOMPETISI
                </div>

                <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                    Tambah Kompetisi
                </h1>

                <p class="mt-2 max-w-xl text-sm leading-relaxed text-emerald-100/80">
                    Buat kompetisi baru dan lengkapi informasi yang akan ditampilkan kepada calon peserta Festival Teknologi UNUSIA.
                </p>
            </div>

            <a href="{{ route('admin.competitions.index') }}"
                class="inline-flex shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/20">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7 7-7M3 12h18" />
                </svg>
                Kembali
            </a>
        </div>
    </div>

    {{-- Form kompetisi --}}
    <form action="{{ route('admin.competitions.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-6">
        @csrf

        {{-- 01. Informasi dasar --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-r from-emerald-50/80 to-white px-5 py-5 sm:px-7">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-800">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-[10px] font-bold tracking-[0.18em] text-emerald-700">BAGIAN 01</p>
                        <h2 class="text-lg font-bold text-slate-900">Informasi Kompetisi</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Informasi dasar yang akan diketahui peserta.</p>
                    </div>
                </div>
            </div>

            <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-7">

                <div class="sm:col-span-2">
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                        Nama Kompetisi <span class="text-red-500">*</span>
                    </label>

                    <input type="text" id="name" name="name"
                        value="{{ old('name') }}"
                        required maxlength="255"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        placeholder="Contoh: Web Development Competition">

                    @error('name')
                        <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="short_description" class="mb-2 block text-sm font-semibold text-slate-700">
                        Deskripsi Singkat
                    </label>

                    <textarea id="short_description" name="short_description" rows="2"
                        maxlength="500"
                        class="w-full resize-y rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        placeholder="Tuliskan ringkasan singkat mengenai kompetisi...">{{ old('short_description') }}</textarea>

                    @error('short_description')
                        <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1.5 text-xs text-slate-400">Maksimal 500 karakter.</p>
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                        Deskripsi Lengkap
                    </label>

                    <textarea id="description" name="description" rows="6"
                        class="w-full resize-y rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm leading-relaxed text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        placeholder="Jelaskan ketentuan, mekanisme, persyaratan, dan informasi lengkap kompetisi...">{{ old('description') }}</textarea>

                    @error('description')
                        <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="type" class="mb-2 block text-sm font-semibold text-slate-700">
                        Jenis Kompetisi <span class="text-red-500">*</span>
                    </label>

                    <select id="type" name="type" required
                        class="w-full cursor-pointer rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10">
                        <option value="">Pilih jenis kompetisi</option>
                        <option value="individual" @selected(old('type') === 'individual')>Individu</option>
                        <option value="team" @selected(old('type', 'team') === 'team')>Tim</option>
                    </select>

                    @error('type')
                        <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">
                        Status Kompetisi <span class="text-red-500">*</span>
                    </label>

                    <select id="status" name="status" required
                        class="w-full cursor-pointer rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10">
                        <option value="upcoming" @selected(old('status', 'upcoming') === 'upcoming')>Segera Dibuka</option>
                        <option value="open" @selected(old('status') === 'open')>Pendaftaran Dibuka</option>
                        <option value="ongoing" @selected(old('status') === 'ongoing')>Sedang Berlangsung</option>
                        <option value="finished" @selected(old('status') === 'finished')>Selesai</option>
                    </select>

                    @error('status')
                        <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        {{-- 02. Jadwal kompetisi --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-r from-blue-50/80 to-white px-5 py-5 sm:px-7">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="4" width="18" height="17" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-[10px] font-bold tracking-[0.18em] text-blue-700">BAGIAN 02</p>
                        <h2 class="text-lg font-bold text-slate-900">Jadwal Kompetisi</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Atur periode pendaftaran dan pelaksanaan.</p>
                    </div>
                </div>
            </div>

            <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-7">
                @foreach ([
                    'registration_start' => 'Pendaftaran Dimulai',
                    'registration_end' => 'Pendaftaran Ditutup',
                    'competition_start' => 'Kompetisi Dimulai',
                    'competition_end' => 'Kompetisi Berakhir',
                ] as $field => $label)
                    <div>
                        <label for="{{ $field }}" class="mb-2 block text-sm font-semibold text-slate-700">
                            {{ $label }}
                        </label>

                        <input type="datetime-local"
                            id="{{ $field }}"
                            name="{{ $field }}"
                            value="{{ old($field) }}"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10">

                        @error($field)
                            <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 03. Pengaturan peserta --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-r from-violet-50/80 to-white px-5 py-5 sm:px-7">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-100 text-violet-700">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM20 8v6m3-3h-6" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-[10px] font-bold tracking-[0.18em] text-violet-700">BAGIAN 03</p>
                        <h2 class="text-lg font-bold text-slate-900">Pengaturan Peserta</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Atur jumlah anggota tim dan kuota peserta.</p>
                    </div>
                </div>
            </div>

            <div class="grid gap-5 p-5 sm:grid-cols-3 sm:p-7">
                <div>
                    <label for="min_team_members" class="mb-2 block text-sm font-semibold text-slate-700">
                        Minimal Anggota Tim
                    </label>

                    <input type="number" id="min_team_members" name="min_team_members"
                        min="1" value="{{ old('min_team_members') }}"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        placeholder="Contoh: 2">

                    @error('min_team_members')
                        <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="max_team_members" class="mb-2 block text-sm font-semibold text-slate-700">
                        Maksimal Anggota Tim
                    </label>

                    <input type="number" id="max_team_members" name="max_team_members"
                        min="1" value="{{ old('max_team_members') }}"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        placeholder="Contoh: 3">

                    @error('max_team_members')
                        <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="quota" class="mb-2 block text-sm font-semibold text-slate-700">
                        Kuota Peserta
                    </label>

                    <input type="number" id="quota" name="quota" min="1"
                        value="{{ old('quota') }}"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        placeholder="Contoh: 30">

                    @error('quota')
                        <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        {{-- 04. Thumbnail kompetisi --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-r from-amber-50/80 to-white px-5 py-5 sm:px-7">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="3" width="18" height="18" rx="2" />
                            <circle cx="8.5" cy="8.5" r="1.5" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-5-5L5 21" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-[10px] font-bold tracking-[0.18em] text-amber-700">BAGIAN 04</p>
                        <h2 class="text-lg font-bold text-slate-900">Thumbnail Kompetisi</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Gambar utama untuk identitas kompetisi.</p>
                    </div>
                </div>
            </div>

            <div class="p-5 sm:p-7">
                <div class="rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/70 p-5 transition hover:border-emerald-300">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                        <div id="thumbnail-preview-container" class="hidden h-36 w-full shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-white sm:w-52">
                            <img id="thumbnail-preview" src="" alt="Preview thumbnail kompetisi" class="h-full w-full object-cover">
                        </div>

                        <div class="min-w-0 flex-1">
                            <label for="thumbnail" class="mb-2 block text-sm font-semibold text-slate-700">
                                Pilih Gambar Thumbnail
                            </label>

                            <input type="file" id="thumbnail" name="thumbnail"
                                accept="image/jpeg,image/png,image/webp"
                                class="block w-full cursor-pointer rounded-xl border border-slate-200 bg-white text-sm text-slate-600 file:mr-4 file:cursor-pointer file:border-0 file:bg-emerald-50 file:px-4 file:py-3 file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100">

                            <p class="mt-3 text-xs leading-relaxed text-slate-500">
                                Format yang didukung: JPG, PNG, atau WebP. Ukuran maksimal 2 MB.
                            </p>

                            <p id="thumbnail-file-name" class="mt-2 hidden break-all text-xs font-semibold text-emerald-700"></p>
                        </div>
                    </div>
                </div>

                @error('thumbnail')
                    <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </section>

        {{-- 05. Publikasi --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-r from-emerald-50/80 to-white px-5 py-5 sm:px-7">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-800">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l2.2 2.2 3.1-.1.8 3 2.5 1.8-1.3 2.8.8 3-2.8 1.3-1.3 2.8-3-.8-2.8 1.3-1.8-2.5-3-.8.1-3.1L3 12l2.2-2.2-.1-3.1 3-.8L10 3.4l2 .6z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-[10px] font-bold tracking-[0.18em] text-emerald-700">BAGIAN 05</p>
                        <h2 class="text-lg font-bold text-slate-900">Publikasi Kompetisi</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Atur visibilitas kompetisi di website publik.</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-7">
                <div>
                    <p class="text-sm font-bold text-slate-800">Aktifkan Kompetisi</p>
                    <p class="mt-1 text-sm leading-relaxed text-slate-500">
                        Kompetisi aktif dapat ditampilkan kepada pengunjung website.
                    </p>
                </div>

                <label class="inline-flex cursor-pointer items-center gap-3 self-start sm:self-center">
                    <input type="hidden" name="is_active" value="0">

                    <input type="checkbox" name="is_active" value="1"
                        @checked(old('is_active', '1') == '1')
                        class="peer sr-only">

                    <span class="relative h-7 w-12 rounded-full bg-slate-300 transition peer-checked:bg-emerald-600 peer-focus:ring-4 peer-focus:ring-emerald-500/20 after:absolute after:left-1 after:top-1 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-transform peer-checked:after:translate-x-5"></span>

                    <span class="text-sm font-bold text-emerald-700">Aktif</span>
                </label>
            </div>

            @error('is_active')
                <p class="px-5 pb-5 text-sm font-medium text-red-600 sm:px-7">{{ $message }}</p>
            @enderror
        </section>

        {{-- Tombol aksi --}}
        <div class="flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-5">
            <p class="hidden text-xs text-slate-400 sm:block">
                <span class="text-red-500">*</span> Wajib diisi
            </p>

            <div class="flex flex-col-reverse gap-3 sm:flex-row">
                <a href="{{ route('admin.competitions.index') }}"
                    class="inline-flex cursor-pointer items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                    class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-emerald-600 px-7 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-700/20 transition hover:-translate-y-0.5 hover:from-emerald-800 hover:to-emerald-700 hover:shadow-emerald-700/30">
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Kompetisi
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Preview thumbnail sebelum form dikirim --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const thumbnailInput = document.getElementById('thumbnail');
        const previewContainer = document.getElementById('thumbnail-preview-container');
        const previewImage = document.getElementById('thumbnail-preview');
        const fileName = document.getElementById('thumbnail-file-name');

        if (!thumbnailInput || !previewContainer || !previewImage || !fileName) {
            return;
        }

        let previewUrl = null;

        thumbnailInput.addEventListener('change', function () {
            const file = this.files[0];

            // Bersihkan preview sebelumnya agar URL sementara tidak menumpuk.
            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            if (!file) {
                previewContainer.classList.add('hidden');
                fileName.classList.add('hidden');
                previewImage.removeAttribute('src');
                return;
            }

            // Tampilkan preview hanya untuk file gambar.
            if (!file.type.startsWith('image/')) {
                previewContainer.classList.add('hidden');
                fileName.classList.add('hidden');
                return;
            }

            previewUrl = URL.createObjectURL(file);
            previewImage.src = previewUrl;
            previewContainer.classList.remove('hidden');

            fileName.textContent = 'File dipilih: ' + file.name;
            fileName.classList.remove('hidden');
        });
    });
</script>
@endsection
