{{-- Menggunakan layout utama email FEST.TECH. --}}
@extends('emails.layout')

{{-- Judul email pada tab atau preview browser. --}}
@section('title', $heading . ' - FEST.TECH')

{{-- Ringkasan singkat yang muncul di preview inbox. --}}
@section('preheader', $preheader ?? 'Informasi terbaru dari Festival Teknologi UNUSIA.')

{{-- Judul utama notifikasi. --}}
@section('heading', $heading)

{{-- Badge status, misalnya MENUNGGU VERIFIKASI atau DISETUJUI. --}}
@if ($statusLabel)
    @section('status')
        <span style="
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            background-color: {{ $statusColor ?? '#ecfdf5' }};
            color: #065f46;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.7px;
        ">
            {{ $statusLabel }}
        </span>
    @endsection
@endif

{{-- Isi utama email. --}}
@section('content')
    <p style="margin: 0; white-space: pre-line;">
        {{ $messageText }}
    </p>
@endsection

{{-- Tombol aksi hanya ditampilkan jika URL tersedia. --}}
@if ($actionUrl && $actionLabel)
    @section('action_url', $actionUrl)
    @section('action_label', $actionLabel)
@endif

{{-- Informasi tambahan, seperti alasan penolakan atau catatan admin. --}}
@if ($additional)
    @section('additional')
        {{ $additional }}
    @endsection
@endif
