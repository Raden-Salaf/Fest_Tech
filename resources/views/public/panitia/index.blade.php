@extends('layouts.app')

@section('title', 'Panitia - Festival Teknologi UNUSIA')

@section('content')

    <main class="mx-auto max-w-6xl px-6 py-12">

        <h1 class="text-3xl font-bold text-slate-900">
            Panitia Festival Teknologi UNUSIA
        </h1>

        <p class="mt-3 text-slate-600">
            Kenali anggota panitia yang berperan dalam penyelenggaraan Festival Teknologi UNUSIA.
        </p>

        @if ($committeeMembers->isNotEmpty())

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

                @foreach ($committeeMembers as $member)

                    <article class="rounded-xl border border-slate-200 p-5">

                        {{-- Foto anggota panitia --}}
                        @if ($member->photo)
                            <img
                                src="{{ asset('storage/' . $member->photo) }}"
                                alt="{{ $member->name }}"
                                class="h-48 w-full rounded-lg object-cover"
                                loading="lazy"
                            >
                        @endif

                        {{-- Identitas anggota --}}
                        <h2 class="mt-4 text-lg font-bold text-slate-900">
                            {{ $member->name }}
                        </h2>

                        @if ($member->position)
                            <p class="mt-1 font-medium text-emerald-700">
                                {{ $member->position }}
                            </p>
                        @endif

                        @if ($member->division)
                            <p class="mt-1 text-sm text-slate-500">
                                Divisi: {{ $member->division }}
                            </p>
                        @endif

                        @if ($member->bio)
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                                {{ $member->bio }}
                            </p>
                        @endif

                        {{-- Informasi kontak jika tersedia --}}
                        @if ($member->email || $member->phone)
                            <div class="mt-4 border-t border-slate-200 pt-3 text-sm text-slate-600">

                                @if ($member->email)
                                    <p>
                                        Email:
                                        <a href="mailto:{{ $member->email }}" class="break-all hover:text-emerald-700">
                                            {{ $member->email }}
                                        </a>
                                    </p>
                                @endif

                                @if ($member->phone)
                                    <p class="mt-2">
                                        Telepon:
                                        <a href="tel:{{ $member->phone }}" class="hover:text-emerald-700">
                                            {{ $member->phone }}
                                        </a>
                                    </p>
                                @endif

                            </div>
                        @endif

                    </article>

                @endforeach

            </div>

        @else

            <p class="mt-8 rounded-lg border border-slate-200 p-6 text-center text-slate-600">
                Informasi panitia belum tersedia.
            </p>

        @endif

    </main>

@endsection
