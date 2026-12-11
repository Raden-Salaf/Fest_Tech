@extends('layouts.app')

@push('styles')
<style>
    @keyframes festivalGlow {
        0%, 100% {
            opacity: 0.65;
            text-shadow: 0 0 0 transparent;
        }

        50% {
            opacity: 1;
            text-shadow: 0 0 12px rgba(52, 211, 153, 0.55);
        }
    }

    .festival-glow {
        animation: festivalGlow 2.8s ease-in-out infinite;
    }

    @media (prefers-reduced-motion: reduce) {
        .festival-glow {
            animation: none;
            opacity: 1;
        }
    }
</style>
@endpush

@section('title', 'Pendaftaran ' . $competition->name)

@section('content')
<div class="min-h-screen bg-[#F5F7F5] pb-16">

    {{-- Header --}}
    <section class="relative overflow-hidden bg-[#031A14]">
        <div class="pointer-events-none absolute -right-24 -top-32 h-80 w-80 rounded-full bg-emerald-500/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-40 left-1/3 h-80 w-80 rounded-full bg-blue-500/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-5xl px-5 pb-8 pt-6 sm:px-8 lg:px-10">

            <a href="{{ route('kompetisi.show', $competition->slug) }}"
               class="inline-flex items-center gap-2 text-xs font-semibold text-emerald-300 transition hover:text-white">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="m15 18-6-6 6-6"/>
                    <path d="M9 12h12"/>
                </svg>
                Kembali ke detail kompetisi
            </a>

            <div class="mt-7 max-w-3xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    <span class="festival-glow text-[10px] font-bold uppercase tracking-[0.2em] text-emerald-300">
                        Festival Teknologi UNUSIA
                    </span>
                </div>

                <h1 class="mt-4 text-2xl font-black tracking-tight text-white sm:text-3xl lg:text-4xl">
                    Formulir
                    <span class="text-emerald-400">Pendaftaran.</span>
                </h1>

                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">
                    Lengkapi informasi pendaftaran dengan benar dan teliti.
                    Pastikan seluruh data sudah sesuai sebelum dikirimkan kepada panitia.
                </p>

                <div class="mt-5 flex flex-wrap items-center gap-3">
                    <div class="rounded-lg border border-white/10 bg-white/5 px-4 py-2.5">
                        <p class="text-[9px] font-semibold uppercase tracking-wider text-slate-400">
                            Kompetisi
                        </p>
                        <p class="mt-1 text-sm font-bold text-white">
                            {{ $competition->name }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-white/10 bg-white/5 px-4 py-2.5">
                        <p class="text-[9px] font-semibold uppercase tracking-wider text-slate-400">
                            Kategori
                        </p>
                        <p class="mt-1 text-sm font-bold text-emerald-300">
                            {{ $competition->type === 'team' ? 'Team Competition' : 'Individual Competition' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Form content --}}
    <div class="mx-auto -mt-1 max-w-5xl px-5 pt-8 sm:px-8 lg:px-10">

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5">
                <div class="flex items-start gap-3">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v4m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.42 0z"/>
                    </svg>

                    <div>
                        <h3 class="text-sm font-bold text-red-800">
                            Terdapat kesalahan pada formulir
                        </h3>

                        <ul class="mt-2 list-inside list-disc space-y-1 text-xs leading-5 text-red-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form
            action="{{ route('kompetisi.register.store', $competition->slug) }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6"
        >
            @csrf

            {{-- SECTION 01: Informasi Peserta --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

                <div class="flex items-center gap-4 border-b border-slate-100 px-5 py-5 sm:px-7">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-emerald-700">
                            Section 01
                        </p>
                        <h2 class="mt-0.5 text-base font-bold text-slate-900">
                            Informasi Peserta
                        </h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Informasi akun dan tim yang mengikuti kompetisi.
                        </p>
                    </div>
                </div>

                <div class="space-y-5 p-5 sm:p-7">

                    {{-- Account name --}}
                    <div>
                        <label class="mb-2 block text-xs font-bold text-slate-700">
                            Nama Ketua / Perwakilan
                        </label>

                        <input
                            type="text"
                            value="{{ auth()->user()->name }}"
                            disabled
                            class="w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500"
                        >

                        <p class="mt-1.5 text-[11px] text-slate-400">
                            Nama diambil otomatis dari akun yang sedang login.
                        </p>
                    </div>

                    {{-- Account email --}}
                    <div>
                        <label class="mb-2 block text-xs font-bold text-slate-700">
                            Email Ketua / Perwakilan
                        </label>

                        <input
                            type="email"
                            value="{{ auth()->user()->email }}"
                            disabled
                            class="w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500"
                        >

                        <p class="mt-1.5 text-[11px] text-slate-400">
                            Email diambil otomatis dari akun yang sedang login.
                        </p>
                    </div>

                    @if ($competition->type === 'team')

                        {{-- Team name --}}
                        <div>
                            <label for="team_name" class="mb-2 block text-xs font-bold text-slate-700">
                                Nama Tim <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                id="team_name"
                                name="team_name"
                                value="{{ old('team_name') }}"
                                placeholder="Contoh: Team Inovator"
                                required
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-500/10"
                            >

                            @error('team_name')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        @php
                            // Ketua dihitung sebagai satu anggota.
                            $minimumMembers = max(
                                0,
                                (int) ($competition->min_team_members ?? 1) - 1
                            );

                            $maximumMembers = max(
                                0,
                                (int) ($competition->max_team_members ?? 10) - 1
                            );

                            // Pertahankan input anggota sebelumnya jika validasi gagal.
                            $oldMembers = old(
                                'members',
                                $minimumMembers > 0
                                    ? array_fill(0, $minimumMembers, '')
                                    : []
                            );
                        @endphp

                        {{-- Team members --}}
                        <div>
                            <div class="mb-4">
                                <label class="block text-xs font-bold text-slate-700">
                                    Anggota Tim
                                </label>

                                <p class="mt-1.5 text-xs leading-5 text-slate-500">
                                    Ketua tim otomatis dihitung sebagai satu anggota.
                                    Masukkan nama anggota lainnya di bawah.
                                </p>

                                <div class="mt-3 inline-flex flex-wrap items-center gap-2 rounded-lg bg-emerald-50 px-3 py-2">
                                    <svg class="h-4 w-4 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <circle cx="12" cy="8" r="4"/>
                                        <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                                    </svg>

                                    <span class="text-[11px] font-semibold text-emerald-800">
                                        {{ $competition->min_team_members ?? 1 }}–{{ $competition->max_team_members ?? 10 }}
                                        orang termasuk ketua
                                    </span>
                                </div>

                                @if ($minimumMembers === 0)
                                    <p class="mt-2 text-[11px] text-emerald-700">
                                        Anggota tambahan bersifat opsional.
                                    </p>
                                @endif
                            </div>

                            <div id="members-container" class="space-y-3">
                                @foreach ($oldMembers as $index => $member)
                                    <div class="member-row flex items-center gap-2">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-500">
                                            {{ str_pad($index + 2, 2, '0', STR_PAD_LEFT) }}
                                        </div>

                                        <input
                                            type="text"
                                            name="members[]"
                                            value="{{ $member }}"
                                            placeholder="Nama anggota tim"
                                            @if ($minimumMembers > 0 || $member !== '') required @endif
                                            class="min-w-0 flex-1 rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-500/10"
                                        >

                                        <button
                                            type="button"
                                            onclick="removeMember(this)"
                                            class="rounded-xl border border-red-100 px-3 py-3 text-xs font-semibold text-red-600 transition hover:bg-red-50"
                                            aria-label="Hapus anggota"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                @endforeach
                            </div>

                            <button
                                type="button"
                                id="add-member"
                                class="mt-4 inline-flex items-center gap-2 rounded-xl border border-emerald-700/30 bg-emerald-50 px-4 py-2.5 text-xs font-bold text-emerald-800 transition hover:border-emerald-700 hover:bg-emerald-100"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M12 5v14M5 12h14"/>
                                </svg>
                                Tambah Anggota
                            </button>

                            @error('members')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror

                            @error('members.*')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif
                </div>
            </section>

            {{-- SECTION 02: Form dinamis --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

                <div class="flex items-center gap-4 border-b border-slate-100 px-5 py-5 sm:px-7">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 6h13M8 12h13M8 18h13"/>
                            <path d="M3 6h.01M3 12h.01M3 18h.01"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-blue-700">
                            Section 02
                        </p>
                        <h2 class="mt-0.5 text-base font-bold text-slate-900">
                            Data Tambahan
                        </h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Pertanyaan tambahan dari panitia kompetisi.
                        </p>
                    </div>
                </div>

                <div class="space-y-6 p-5 sm:p-7">
                    @forelse ($formFields as $field)
                        @php
                            $fieldName = 'answers.' . $field->id;
                            $fieldInputName = 'answers[' . $field->id . ']';

                            $fieldOptions = is_array($field->options)
                                ? $field->options
                                : [];

                            $fieldValue = old($fieldName);

                            // Ambil konfigurasi file dari pengaturan admin.
                            $allowedFileTypes = is_array($field->allowed_file_types)
                                ? $field->allowed_file_types
                                : [];

                            $allowedFileTypes = array_filter(
                                array_map(
                                    fn ($extension) => strtolower(ltrim(trim($extension), '.')),
                                    $allowedFileTypes
                                )
                            );

                            // Batas ukuran file dalam KB dan MB.
                            $maxFileSizeKb = (int) ($field->max_file_size_kb ?? 5120);
                            $maxFileSizeMb = $maxFileSizeKb / 1024;

                            // Format accept untuk membantu peserta memilih file yang benar.
                            $fileAccept = implode(
                                ',',
                                array_map(
                                    fn ($extension) => '.' . $extension,
                                    $allowedFileTypes
                                )
                            );
                        @endphp

                        <div>
                            <label class="mb-2 block text-xs font-bold text-slate-700">
                                {{ $field->label }}

                                @if ($field->is_required)
                                    <span class="text-red-500">*</span>
                                @else
                                    <span class="font-normal text-slate-400">(Opsional)</span>
                                @endif
                            </label>

                            @if ($field->type === 'textarea')
                                <textarea
                                    name="{{ $fieldInputName }}"
                                    rows="4"
                                    placeholder="{{ $field->placeholder }}"
                                    @if ($field->is_required) required @endif
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-500/10"
                                >{{ $fieldValue }}</textarea>

                            @elseif ($field->type === 'select')
                                <select
                                    name="{{ $fieldInputName }}"
                                    @if ($field->is_required) required @endif
                                    class="w-full cursor-pointer rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-600 focus:ring-4 focus:ring-emerald-500/10"
                                >
                                    <option value="">Pilih {{ $field->label }}</option>

                                    @foreach ($fieldOptions as $option)
                                        <option
                                            value="{{ $option }}"
                                            @selected((string) $fieldValue === (string) $option)
                                        >
                                            {{ $option }}
                                        </option>
                                    @endforeach
                                </select>

                            @elseif ($field->type === 'radio')
                                <div class="space-y-2.5 rounded-xl border border-slate-100 bg-slate-50/70 p-4">
                                    @foreach ($fieldOptions as $option)
                                        <label class="flex cursor-pointer items-center gap-3 text-sm text-slate-700">
                                            <input
                                                type="radio"
                                                name="{{ $fieldInputName }}"
                                                value="{{ $option }}"
                                                @checked((string) $fieldValue === (string) $option)
                                                @if ($field->is_required) required @endif
                                                class="h-4 w-4 accent-emerald-600"
                                            >

                                            <span>{{ $option }}</span>
                                        </label>
                                    @endforeach
                                </div>

                            @elseif ($field->type === 'checkbox')
                                <div class="space-y-2.5 rounded-xl border border-slate-100 bg-slate-50/70 p-4">
                                    @foreach ($fieldOptions as $option)
                                        <label class="flex cursor-pointer items-center gap-3 text-sm text-slate-700">
                                            <input
                                                type="checkbox"
                                                name="{{ $fieldInputName }}[]"
                                                value="{{ $option }}"
                                                @checked(
                                                    is_array($fieldValue)
                                                    && in_array($option, $fieldValue)
                                                )
                                                class="h-4 w-4 rounded accent-emerald-600"
                                            >

                                            <span>{{ $option }}</span>
                                        </label>
                                    @endforeach
                                </div>

                            @elseif ($field->type === 'file')
                                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 p-4 transition hover:border-emerald-400">

                                    <input
                                        type="file"
                                        name="{{ $fieldInputName }}"
                                        accept="{{ $fileAccept }}"
                                        @if ($field->is_required) required @endif
                                        class="block w-full cursor-pointer text-xs text-slate-600 file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-3 file:text-xs file:font-bold file:text-emerald-800 hover:file:bg-emerald-100"
                                    >

                                    <div class="mt-3 flex items-start gap-2">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 16V4"/>
                                            <path d="m7 9 5-5 5 5"/>
                                            <path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/>
                                        </svg>

                                        <div class="text-[11px] leading-5 text-slate-500">
                                            @if (count($allowedFileTypes))
                                                <p>
                                                    Format yang diizinkan:
                                                    <span class="font-semibold text-slate-700">
                                                        {{ strtoupper(implode(', ', $allowedFileTypes)) }}
                                                    </span>
                                                </p>
                                            @else
                                                <p class="font-semibold text-red-600">
                                                    Format file belum dikonfigurasi oleh panitia.
                                                </p>
                                            @endif

                                            <p>
                                                Ukuran maksimal:
                                                <span class="font-semibold text-slate-700">
                                                    {{ rtrim(rtrim(number_format($maxFileSizeMb, 2, ',', '.'), '0'), ',') }} MB
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                            @else
                                <input
                                    type="{{ in_array($field->type, ['text', 'email', 'number', 'tel', 'url', 'date']) ? $field->type : 'text' }}"
                                    name="{{ $fieldInputName }}"
                                    value="{{ $fieldValue }}"
                                    placeholder="{{ $field->placeholder }}"
                                    @if ($field->is_required) required @endif
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-500/10"
                                >
                            @endif

                            @error($fieldName)
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror

                            @error($fieldName . '.*')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @empty
                        <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 p-7 text-center">
                            <svg class="mx-auto h-8 w-8 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path d="M8 6h13M8 12h13M8 18h13"/>
                                <path d="M3 6h.01M3 12h.01M3 18h.01"/>
                            </svg>

                            <p class="mt-3 text-sm font-semibold text-slate-600">
                                Belum ada pertanyaan tambahan
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Panitia belum menambahkan pertanyaan untuk kompetisi ini.
                            </p>
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- SECTION 03: Pembayaran --}}
            @if ($requiresPayment)
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

                    <div class="flex items-center gap-4 border-b border-slate-100 px-5 py-5 sm:px-7">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="5" width="20" height="14" rx="2"/>
                                <path d="M2 10h20"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-amber-700">
                                Section 03
                            </p>
                            <h2 class="mt-0.5 text-base font-bold text-slate-900">
                                Informasi Pembayaran
                            </h2>
                            <p class="mt-1 text-xs text-slate-500">
                                Informasi biaya dan bukti pembayaran pendaftaran.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-6 p-5 sm:p-7">

                        {{-- Fee --}}
                        <div class="relative overflow-hidden rounded-xl bg-[#06251D] p-5 text-white">
                            <div class="pointer-events-none absolute -right-8 -top-12 h-40 w-40 rounded-full bg-emerald-400/10 blur-2xl"></div>

                            <div class="relative">
                                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-emerald-300">
                                    Registration Fee
                                </p>

                                <p class="mt-2 text-2xl font-black tracking-tight sm:text-3xl">
                                    Rp {{ number_format($paymentSetting->fee_amount, 0, ',', '.') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    Biaya pendaftaran kompetisi
                                </p>
                            </div>
                        </div>

                        @if ($paymentSetting->description)
                            <div>
                                <h3 class="mb-2 text-xs font-bold text-slate-800">
                                    Keterangan Pembayaran
                                </h3>

                                <p class="text-sm leading-6 text-slate-600">
                                    {{ $paymentSetting->description }}
                                </p>
                            </div>
                        @endif

                        @if ($paymentSetting->instructions)
                            <div>
                                <h3 class="mb-2 text-xs font-bold text-slate-800">
                                    Instruksi Pembayaran
                                </h3>

                                <div class="rounded-xl border border-slate-100 bg-slate-50 p-4 text-sm leading-6 text-slate-600">
                                    {!! nl2br(e($paymentSetting->instructions)) !!}
                                </div>
                            </div>
                        @endif

                        {{-- Payment methods --}}
                        <div>
                            <h3 class="mb-3 text-xs font-bold text-slate-800">
                                Metode Pembayaran
                            </h3>

                            <div class="space-y-3">
                                @foreach ($paymentSetting->paymentMethods as $method)
                                    <div class="rounded-xl border border-slate-200 p-4 transition hover:border-emerald-200">
                                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center gap-2">
                                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                                                            <path d="M2 10h20"/>
                                                        </svg>
                                                    </div>

                                                    <div>
                                                        <p class="text-sm font-bold text-slate-900">
                                                            {{ $method->provider_name }}
                                                        </p>

                                                        <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                                            {{ $method->method_type }}
                                                        </p>
                                                    </div>
                                                </div>

                                                @if ($method->account_name)
                                                    <p class="mt-4 text-xs text-slate-500">
                                                        Atas nama:
                                                        <span class="font-semibold text-slate-800">
                                                            {{ $method->account_name }}
                                                        </span>
                                                    </p>
                                                @endif

                                                @if ($method->account_number)
                                                    <div class="mt-2 flex flex-wrap items-center gap-2">
                                                        <p class="text-xs text-slate-500">
                                                            Nomor:
                                                            <span class="font-bold text-slate-900">
                                                                {{ $method->account_number }}
                                                            </span>
                                                        </p>

                                                        <button
                                                            type="button"
                                                            onclick="copyPaymentNumber('{{ $method->account_number }}')"
                                                            class="text-[11px] font-bold text-emerald-700 transition hover:text-emerald-900"
                                                        >
                                                            Salin nomor
                                                        </button>
                                                    </div>
                                                @endif
                                            </div>

                                            @if ($method->image_path)
                                                <img
                                                    src="{{ asset('storage/' . $method->image_path) }}"
                                                    alt="QR atau informasi pembayaran {{ $method->provider_name }}"
                                                    class="h-32 w-32 shrink-0 rounded-lg border border-slate-200 bg-white object-contain p-1"
                                                >
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Payment description --}}
                        <div>
                            <label for="payment_description" class="mb-2 block text-xs font-bold text-slate-700">
                                Keterangan Pembayaran
                            </label>

                            <textarea
                                id="payment_description"
                                name="payment_description"
                                rows="3"
                                placeholder="Contoh: Transfer dari rekening atas nama ..."
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-500/10"
                            >{{ old('payment_description') }}</textarea>

                            @error('payment_description')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Payment proof --}}
                        <div>
                            <label for="payment_proof" class="mb-2 block text-xs font-bold text-slate-700">
                                Bukti Pembayaran <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="file"
                                id="payment_proof"
                                name="payment_proof"
                                accept=".jpg,.jpeg,.png,.webp,.pdf"
                                required
                                class="block w-full rounded-xl border border-slate-200 text-xs text-slate-600 file:mr-4 file:cursor-pointer file:border-0 file:bg-emerald-50 file:px-4 file:py-3 file:font-bold file:text-emerald-800 hover:file:bg-emerald-100"
                            >

                            <p class="mt-2 text-[11px] leading-5 text-slate-400">
                                Format JPG, JPEG, PNG, WEBP, atau PDF. Maksimal 5 MB.
                            </p>

                            @error('payment_proof')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>
            @endif

            {{-- SECTION 04: Agreement --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                <div class="p-5 sm:p-7">

                    <div class="flex items-start gap-3 rounded-xl border border-amber-100 bg-amber-50 p-4">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 8v4m0 4h.01"/>
                        </svg>

                        <div>
                            <p class="text-xs font-bold text-amber-900">
                                Periksa kembali data pendaftaran
                            </p>

                            <p class="mt-1 text-xs leading-5 text-amber-800">
                                Pastikan seluruh informasi sudah benar. Setelah formulir dikirim,
                                pendaftaran akan masuk ke tahap pemeriksaan oleh panitia.
                            </p>
                        </div>
                    </div>

                    <label class="mt-5 flex cursor-pointer items-start gap-3">
                        <input
                            type="checkbox"
                            id="registration_agreement"
                            name="registration_agreement"
                            value="1"
                            required
                            @checked(old('registration_agreement'))
                            class="mt-0.5 h-4 w-4 shrink-0 accent-emerald-700"
                        >

                        <span class="text-xs leading-6 text-slate-600">
                            Saya menyatakan bahwa informasi yang diberikan benar dan
                            bersedia mengikuti ketentuan kompetisi.
                        </span>
                    </label>

                    @error('registration_agreement')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <button
                        type="submit"
                        class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-700 px-6 py-4 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-500/20"
                    >
                        Kirim Pendaftaran

                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </button>

                    <p class="mt-4 text-center text-[10px] font-medium uppercase tracking-[0.18em] text-slate-400">
                        Festival Teknologi UNUSIA
                    </p>
                </div>
            </section>

        </form>
    </div>
</div>

{{-- Script interaksi form --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const minimumMembers = {{ max(0, (int) ($competition->min_team_members ?? 1) - 1) }};
        const maximumMembers = {{ max(0, (int) ($competition->max_team_members ?? 10) - 1) }};

        const container = document.getElementById('members-container');
        const addButton = document.getElementById('add-member');

        function updateMemberButtons() {
            if (!container || !addButton) {
                return;
            }

            const rows = container.querySelectorAll('.member-row');
            const currentCount = rows.length;

            addButton.disabled = currentCount >= maximumMembers;
            addButton.classList.toggle('opacity-50', addButton.disabled);
            addButton.classList.toggle('cursor-not-allowed', addButton.disabled);

            rows.forEach((row) => {
                const removeButton = row.querySelector('button');

                if (removeButton) {
                    removeButton.disabled = currentCount <= minimumMembers;
                    removeButton.classList.toggle('opacity-40', removeButton.disabled);
                    removeButton.classList.toggle('cursor-not-allowed', removeButton.disabled);
                }
            });
        }

        if (addButton && container) {
            addButton.addEventListener('click', function () {
                const currentCount = container.querySelectorAll('.member-row').length;

                if (currentCount >= maximumMembers) {
                    return;
                }

                const row = document.createElement('div');

                row.className = 'member-row flex items-center gap-2';

                row.innerHTML = `
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-500">
                        ${String(currentCount + 2).padStart(2, '0')}
                    </div>

                    <input
                        type="text"
                        name="members[]"
                        placeholder="Nama anggota tim"
                        required
                        class="min-w-0 flex-1 rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-500/10"
                    >

                    <button
                        type="button"
                        onclick="removeMember(this)"
                        class="rounded-xl border border-red-100 px-3 py-3 text-xs font-semibold text-red-600 transition hover:bg-red-50"
                        aria-label="Hapus anggota"
                    >
                        Hapus
                    </button>
                `;

                container.appendChild(row);
                updateMemberButtons();
            });

            updateMemberButtons();
        }
    });

    function removeMember(button) {
        const container = document.getElementById('members-container');

        if (!container) {
            return;
        }

        const rows = container.querySelectorAll('.member-row');

        const minimumMembers = {{ max(0, (int) ($competition->min_team_members ?? 1) - 1) }};

        if (rows.length <= minimumMembers) {
            return;
        }

        button.closest('.member-row').remove();

        const addButton = document.getElementById('add-member');

        if (addButton) {
            const currentCount = container.querySelectorAll('.member-row').length;

            const maximumMembers = {{ max(0, (int) ($competition->max_team_members ?? 10) - 1) }};

            addButton.disabled = currentCount >= maximumMembers;
            addButton.classList.toggle('opacity-50', addButton.disabled);
            addButton.classList.toggle('cursor-not-allowed', addButton.disabled);
        }

        const currentRows = container.querySelectorAll('.member-row');

        currentRows.forEach((row) => {
            const removeButton = row.querySelector('button');

            if (removeButton) {
                removeButton.disabled = currentRows.length <= minimumMembers;
                removeButton.classList.toggle('opacity-40', removeButton.disabled);
                removeButton.classList.toggle('cursor-not-allowed', removeButton.disabled);
            }
        });

        // Perbarui nomor urut anggota setelah penghapusan.
        currentRows.forEach((row, index) => {
            const number = row.querySelector('div');

            if (number) {
                number.textContent = String(index + 2).padStart(2, '0');
            }
        });
    }

    function copyPaymentNumber(number) {
        navigator.clipboard.writeText(number)
            .then(() => {
                alert('Nomor pembayaran berhasil disalin.');
            })
            .catch(() => {
                alert('Tidak dapat menyalin nomor pembayaran.');
            });
    }
</script>
@endsection
