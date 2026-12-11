@extends('layouts.app')

@section('title', 'Twibbon ' . $competition->name . ' - FEST.TECH')

@section('content')
@php
    // Mengambil lokasi file template Twibbon dari public storage.
    $templateUrl = asset('storage/' . $twibbon->template_path);
@endphp

<div class="min-h-screen overflow-hidden bg-[#F4F8F6] text-[#102D25]">

    {{-- =====================================================
        HERO SECTION
    ====================================================== --}}
    <section class="relative overflow-hidden bg-[#06251D] px-5 py-14 text-white sm:px-8 lg:py-20">
        <div class="pointer-events-none absolute -right-24 -top-32 h-96 w-96 rounded-full bg-emerald-400/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-40 left-1/4 h-96 w-96 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl">
            <a href="{{ route('kompetisi.show', $competition->slug) }}"
               class="mb-8 inline-flex items-center gap-2 text-sm font-semibold text-emerald-300 transition hover:text-white">
                <span>←</span>
                Kembali ke Kompetisi
            </a>

            <div class="max-w-3xl">
                <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-emerald-200">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
                    Official Twibbon FEST.TECH
                </div>

                <h1 class="text-4xl font-black leading-tight tracking-tight sm:text-5xl lg:text-6xl">
                    Make Your
                    <span class="text-emerald-300">Creativity</span>
                    Visible.
                </h1>

                <p class="mt-5 max-w-2xl text-sm leading-7 text-emerald-50/70 sm:text-base">
                    Tunjukkan semangat dan kreativitasmu sebagai bagian dari
                    <strong class="text-white">{{ $competition->name }}</strong>.
                    Gunakan Twibbon resmi FEST.TECH dan bagikan ke media sosialmu!
                </p>
            </div>
        </div>
    </section>


    {{-- =====================================================
        TWIBBON EDITOR
    ====================================================== --}}
    <section class="px-5 py-10 sm:px-8 lg:py-14">
        <div class="mx-auto grid max-w-7xl gap-8 lg:grid-cols-[minmax(0,1fr)_400px]">

            {{-- AREA PREVIEW --}}
            <div class="min-w-0">

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.2em] text-emerald-700">
                            Step 01
                        </p>
                        <h2 class="mt-1 text-2xl font-black text-[#06251D]">
                            Preview Twibbon
                        </h2>
                    </div>

                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-800">
                        PNG Transparent
                    </span>
                </div>

                <div class="overflow-hidden rounded-3xl border border-emerald-100 bg-white p-4 shadow-xl shadow-emerald-950/5 sm:p-7">

                    <div class="relative mx-auto flex min-h-[320px] max-w-[560px] items-center justify-center overflow-hidden rounded-2xl bg-[#E8F0EC] p-3 sm:p-5">

                        <canvas
                            id="twibbonCanvas"
                            class="block h-auto w-full max-w-full touch-none rounded-lg shadow-2xl"
                            aria-label="Preview hasil Twibbon"
                        ></canvas>

                        {{-- Placeholder sebelum foto dipilih --}}
                        <div id="canvasPlaceholder"
                             class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center px-6 text-center">

                            <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white text-3xl shadow-lg">
                                📸
                            </div>

                            <p class="font-bold text-[#06251D]">
                                Preview Twibbon
                            </p>

                            <p class="mt-2 max-w-xs text-xs leading-5 text-slate-500">
                                Upload foto terlebih dahulu untuk melihat hasil Twibbon kamu.
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500">
                        <p>
                            Geser foto pada preview untuk mengatur posisinya.
                        </p>

                        <p id="canvasStatus" class="font-semibold text-emerald-700">
                            Menunggu foto
                        </p>
                    </div>
                </div>


                {{-- PETUNJUK PENGGUNAAN --}}
                <div class="mt-5 grid gap-3 sm:grid-cols-3">

                    <div class="rounded-2xl border border-blue-100 bg-blue-50 p-4">
                        <div class="text-xl">📤</div>
                        <p class="mt-2 text-sm font-bold text-blue-950">
                            Upload Foto
                        </p>
                        <p class="mt-1 text-xs leading-5 text-blue-800/70">
                            Pilih foto terbaik dari perangkatmu.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-violet-100 bg-violet-50 p-4">
                        <div class="text-xl">🖐️</div>
                        <p class="mt-2 text-sm font-bold text-violet-950">
                            Atur Posisi
                        </p>
                        <p class="mt-1 text-xs leading-5 text-violet-800/70">
                            Geser dan zoom sampai terlihat pas.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-amber-100 bg-amber-50 p-4">
                        <div class="text-xl">✨</div>
                        <p class="mt-2 text-sm font-bold text-amber-950">
                            Download
                        </p>
                        <p class="mt-1 text-xs leading-5 text-amber-800/70">
                            Simpan hasil Twibbon dalam format PNG.
                        </p>
                    </div>

                </div>
            </div>


            {{-- PANEL KONTROL --}}
            <aside class="space-y-5">

                {{-- UPLOAD FOTO --}}
                <div class="overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-lg shadow-blue-950/5">

                    <div class="border-b border-blue-100 bg-blue-50/80 px-6 py-5">
                        <p class="text-xs font-black uppercase tracking-[0.2em] text-blue-700">
                            Step 02
                        </p>

                        <h3 class="mt-1 text-lg font-black text-blue-950">
                            Upload Foto Kamu
                        </h3>

                        <p class="mt-1 text-xs leading-5 text-blue-800/70">
                            Gunakan foto dengan pencahayaan yang baik.
                        </p>
                    </div>

                    <div class="p-6">

                        <label for="photoInput"
                               class="group flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-blue-200 bg-blue-50/50 px-5 py-8 text-center transition hover:border-blue-400 hover:bg-blue-50">

                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-2xl shadow-sm transition group-hover:-translate-y-1">
                                🖼️
                            </div>

                            <span class="mt-4 text-sm font-black text-blue-950">
                                Pilih Foto dari Perangkat
                            </span>

                            <span class="mt-2 text-xs text-blue-800/60">
                                JPG, JPEG, PNG, atau WebP
                            </span>

                            <span class="mt-1 text-xs text-blue-800/60">
                                Maksimal 10 MB
                            </span>
                        </label>

                        <input
                            type="file"
                            id="photoInput"
                            accept="image/jpeg,image/png,image/webp"
                            class="hidden"
                        >

                        <div id="selectedPhotoInfo"
                             class="mt-4 hidden rounded-xl border border-blue-100 bg-blue-50 p-3">

                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white text-lg">
                                    📷
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-blue-950">
                                        Foto berhasil dipilih
                                    </p>

                                    <p id="photoFileName"
                                       class="mt-1 truncate text-xs text-blue-700">
                                    </p>
                                </div>

                                <button
                                    type="button"
                                    id="removePhotoButton"
                                    class="cursor-pointer rounded-lg px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-100"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- ZOOM DAN RESET --}}
                <div class="overflow-hidden rounded-3xl border border-violet-100 bg-white shadow-lg shadow-violet-950/5">

                    <div class="border-b border-violet-100 bg-violet-50/80 px-6 py-5">
                        <p class="text-xs font-black uppercase tracking-[0.2em] text-violet-700">
                            Step 03
                        </p>

                        <h3 class="mt-1 text-lg font-black text-violet-950">
                            Atur Posisi Foto
                        </h3>

                        <p class="mt-1 text-xs leading-5 text-violet-800/70">
                            Sesuaikan ukuran dan posisi foto sesuai keinginanmu.
                        </p>
                    </div>

                    <div class="space-y-5 p-6">

                        {{-- Zoom --}}
                        <div>
                            <div class="mb-3 flex items-center justify-between">
                                <label for="zoomSlider"
                                       class="text-sm font-bold text-slate-800">
                                    Zoom Foto
                                </label>

                                <span id="zoomValue"
                                      class="rounded-lg bg-violet-50 px-3 py-1 text-xs font-black text-violet-700">
                                    100%
                                </span>
                            </div>

                            <input
                                type="range"
                                id="zoomSlider"
                                min="100"
                                max="300"
                                value="100"
                                step="1"
                                disabled
                                class="w-full cursor-pointer accent-violet-600 disabled:cursor-not-allowed disabled:opacity-40"
                            >

                            <div class="mt-2 flex justify-between text-[11px] text-slate-400">
                                <span>100%</span>
                                <span>200%</span>
                                <span>300%</span>
                            </div>
                        </div>

                        {{-- Reset --}}
                        <button
                            type="button"
                            id="resetButton"
                            disabled
                            class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl border border-violet-200 bg-violet-50 px-4 py-3 text-sm font-bold text-violet-800 transition hover:border-violet-300 hover:bg-violet-100 disabled:cursor-not-allowed disabled:opacity-40"
                        >
                            <span>↺</span>
                            Reset Posisi Foto
                        </button>

                        <p class="text-xs leading-5 text-slate-500">
                            Tips: Kamu juga bisa menggeser foto secara langsung pada area preview menggunakan mouse atau layar sentuh.
                        </p>
                    </div>
                </div>


                {{-- DOWNLOAD --}}
                <div class="overflow-hidden rounded-3xl border border-emerald-100 bg-white shadow-lg shadow-emerald-950/5">

                    <div class="border-b border-emerald-100 bg-emerald-50/80 px-6 py-5">
                        <p class="text-xs font-black uppercase tracking-[0.2em] text-emerald-700">
                            Final Step
                        </p>

                        <h3 class="mt-1 text-lg font-black text-emerald-950">
                            Download Twibbon
                        </h3>

                        <p class="mt-1 text-xs leading-5 text-emerald-800/70">
                            Sudah puas dengan hasilnya? Simpan Twibbon kamu!
                        </p>
                    </div>

                    <div class="p-6">

                        <button
                            type="button"
                            id="downloadButton"
                            disabled
                            class="flex w-full cursor-pointer items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-[#047857] to-[#059669] px-5 py-4 text-sm font-black text-white shadow-lg shadow-emerald-700/20 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-emerald-700/30 disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:translate-y-0"
                        >
                            <span class="text-lg">⬇</span>
                            Download PNG
                        </button>

                        <p class="mt-3 text-center text-xs leading-5 text-slate-500">
                            Hasil akan disimpan sebagai gambar PNG dengan transparansi asli template.
                        </p>
                    </div>
                </div>

            </aside>
        </div>
    </section>


    {{-- =====================================================
        BROADCAST CAPTION
    ====================================================== --}}
    <section class="px-5 pb-14 sm:px-8 lg:pb-20">
        <div class="mx-auto max-w-7xl">

            <div class="overflow-hidden rounded-3xl border border-amber-200 bg-white shadow-xl shadow-amber-950/5">

                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-amber-100 bg-amber-50/80 px-6 py-5 sm:px-8">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.2em] text-amber-700">
                            Share Your Creativity
                        </p>

                        <h2 class="mt-1 text-xl font-black text-amber-950 sm:text-2xl">
                            Broadcast & Caption
                        </h2>

                        <p class="mt-1 text-xs text-amber-800/70">
                            Gunakan caption resmi dari panitia untuk membagikan Twibbon kamu.
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-2xl shadow-sm">
                        📢
                    </div>
                </div>

                <div class="p-6 sm:p-8">

                    <div id="broadcastCaption"
                         class="whitespace-pre-wrap break-words rounded-2xl border border-slate-200 bg-slate-50 p-5 text-sm leading-7 text-slate-700">{{ $twibbon->caption ?: 'Caption belum tersedia.' }}</div>

                    <div class="mt-5 flex flex-wrap items-center justify-between gap-4">

                        <p class="text-xs leading-5 text-slate-500">
                            Jangan lupa tag akun resmi FEST.TECH saat membagikan hasil Twibbon kamu!
                        </p>

                        <button
                            type="button"
                            id="copyCaptionButton"
                            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#06251D] px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-800"
                        >
                            <span>📋</span>
                            <span id="copyCaptionLabel">Salin Caption</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- FOOTER MINI --}}
    <section class="border-t border-emerald-100 bg-white px-5 py-8 text-center">
        <p class="text-sm font-black tracking-wide text-[#06251D]">
            FEST.TECH
        </p>

        <p class="mt-1 text-xs text-slate-500">
            Festival Teknologi UNUSIA
        </p>

        <p class="mt-3 text-[11px] text-slate-400">
            Ekspresikan Ide, Wujudkan Karya, Bersama FEST.TECH!
        </p>
    </section>

</div>


{{-- =========================================================
    CANVAS EDITOR JAVASCRIPT
========================================================= --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // -----------------------------------------------------
    // ELEMENT REFERENCES
    // -----------------------------------------------------

    const canvas = document.getElementById('twibbonCanvas');
    const context = canvas.getContext('2d');

    const photoInput = document.getElementById('photoInput');
    const placeholder = document.getElementById('canvasPlaceholder');

    const selectedPhotoInfo = document.getElementById('selectedPhotoInfo');
    const photoFileName = document.getElementById('photoFileName');

    const removePhotoButton = document.getElementById('removePhotoButton');
    const zoomSlider = document.getElementById('zoomSlider');
    const zoomValue = document.getElementById('zoomValue');
    const resetButton = document.getElementById('resetButton');
    const downloadButton = document.getElementById('downloadButton');

    const canvasStatus = document.getElementById('canvasStatus');

    const copyCaptionButton = document.getElementById('copyCaptionButton');
    const copyCaptionLabel = document.getElementById('copyCaptionLabel');

    // -----------------------------------------------------
    // TEMPLATE CONFIGURATION
    // -----------------------------------------------------

    const templateUrl = @json($templateUrl);

    const templateImage = new Image();

    let templateLoaded = false;
    let photoImage = null;
    let photoObjectUrl = null;

    // Posisi dan ukuran foto pada canvas.
    let baseScale = 1;
    let zoom = 1;

    let offsetX = 0;
    let offsetY = 0;

    // Pointer state untuk drag mouse dan layar sentuh.
    let isDragging = false;
    let lastPointerX = 0;
    let lastPointerY = 0;

    // -----------------------------------------------------
    // LOAD TEMPLATE PNG
    // -----------------------------------------------------

    templateImage.onload = function () {

        canvas.width = templateImage.naturalWidth;
        canvas.height = templateImage.naturalHeight;

        templateLoaded = true;

        drawCanvas();

    };

    templateImage.onerror = function () {

        canvasStatus.textContent = 'Template gagal dimuat';

        canvasStatus.classList.remove('text-emerald-700');
        canvasStatus.classList.add('text-red-600');

        console.error('Gagal memuat template Twibbon:', templateUrl);

    };

    templateImage.src = templateUrl;


    // -----------------------------------------------------
    // DRAW CANVAS
    // -----------------------------------------------------

    function drawCanvas() {

        if (!templateLoaded) {
            return;
        }

        context.clearRect(0, 0, canvas.width, canvas.height);

        // Foto digambar terlebih dahulu.
        // Bagian yang tidak transparan akan ditutup oleh template.
        if (photoImage) {

            const scale = baseScale * zoom;

            const width = photoImage.naturalWidth * scale;
            const height = photoImage.naturalHeight * scale;

            const x = (canvas.width - width) / 2 + offsetX;
            const y = (canvas.height - height) / 2 + offsetY;

            context.save();

            context.imageSmoothingEnabled = true;
            context.imageSmoothingQuality = 'high';

            context.drawImage(
                photoImage,
                x,
                y,
                width,
                height
            );

            context.restore();
        }

        // Template selalu berada di atas foto.
        // Transparansi PNG memungkinkan foto terlihat melalui area kosong.
        context.save();

        context.drawImage(
            templateImage,
            0,
            0,
            canvas.width,
            canvas.height
        );

        context.restore();
    }


    // -----------------------------------------------------
    // INITIAL PHOTO POSITION
    // -----------------------------------------------------

    function resetPhotoPosition() {

        if (!photoImage) {
            return;
        }

        // Menggunakan cover agar foto memenuhi seluruh area canvas.
        baseScale = Math.max(
            canvas.width / photoImage.naturalWidth,
            canvas.height / photoImage.naturalHeight
        );

        zoom = 1;

        offsetX = 0;
        offsetY = 0;

        zoomSlider.value = 100;
        zoomValue.textContent = '100%';

        drawCanvas();
    }


    // -----------------------------------------------------
    // LOAD PARTICIPANT PHOTO
    // -----------------------------------------------------

    photoInput.addEventListener('change', function (event) {

        const file = event.target.files[0];

        if (!file) {
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {

            alert('Format foto tidak didukung. Gunakan JPG, JPEG, PNG, atau WebP.');

            photoInput.value = '';

            return;
        }

        const maxSize = 10 * 1024 * 1024;

        if (file.size > maxSize) {

            alert('Ukuran foto terlalu besar. Maksimal 10 MB.');

            photoInput.value = '';

            return;
        }

        // Bersihkan object URL sebelumnya agar tidak membebani memori.
        if (photoObjectUrl) {
            URL.revokeObjectURL(photoObjectUrl);
            photoObjectUrl = null;
        }

        const objectUrl = URL.createObjectURL(file);

        const newPhoto = new Image();

        newPhoto.onload = function () {

            photoImage = newPhoto;
            photoObjectUrl = objectUrl;

            resetPhotoPosition();

            placeholder.classList.add('hidden');
            selectedPhotoInfo.classList.remove('hidden');

            photoFileName.textContent = file.name;

            zoomSlider.disabled = false;
            resetButton.disabled = false;
            downloadButton.disabled = false;

            canvasStatus.textContent = 'Foto siap diedit';

        };

        newPhoto.onerror = function () {

            URL.revokeObjectURL(objectUrl);

            alert('Foto gagal dibaca. Silakan pilih foto lain.');

            photoInput.value = '';

        };

        newPhoto.src = objectUrl;

    });


    // -----------------------------------------------------
    // REMOVE PHOTO
    // -----------------------------------------------------

    function removePhoto() {

        photoImage = null;

        if (photoObjectUrl) {
            URL.revokeObjectURL(photoObjectUrl);
            photoObjectUrl = null;
        }

        photoInput.value = '';

        selectedPhotoInfo.classList.add('hidden');
        placeholder.classList.remove('hidden');

        zoomSlider.disabled = true;
        resetButton.disabled = true;
        downloadButton.disabled = true;

        zoom = 1;
        offsetX = 0;
        offsetY = 0;

        zoomSlider.value = 100;
        zoomValue.textContent = '100%';

        canvasStatus.textContent = 'Menunggu foto';

        drawCanvas();
    }

    removePhotoButton.addEventListener('click', removePhoto);


    // -----------------------------------------------------
    // ZOOM CONTROL
    // -----------------------------------------------------

    zoomSlider.addEventListener('input', function () {

        if (!photoImage) {
            return;
        }

        zoom = Number(this.value) / 100;

        zoomValue.textContent = this.value + '%';

        drawCanvas();

    });


    // -----------------------------------------------------
    // RESET POSITION
    // -----------------------------------------------------

    resetButton.addEventListener('click', function () {

        resetPhotoPosition();

        canvasStatus.textContent = 'Posisi foto direset';

    });


    // -----------------------------------------------------
    // POINTER DRAG
    // Mouse, touchpad, dan layar sentuh menggunakan Pointer Events.
    // -----------------------------------------------------

    canvas.addEventListener('pointerdown', function (event) {

        if (!photoImage) {
            return;
        }

        event.preventDefault();

        isDragging = true;

        lastPointerX = event.clientX;
        lastPointerY = event.clientY;

        canvas.setPointerCapture(event.pointerId);

        canvas.style.cursor = 'grabbing';

    });


    canvas.addEventListener('pointermove', function (event) {

        if (!isDragging || !photoImage) {
            return;
        }

        event.preventDefault();

        const rect = canvas.getBoundingClientRect();

        // Mengubah gerakan layar menjadi koordinat asli canvas.
        const scaleX = canvas.width / rect.width;
        const scaleY = canvas.height / rect.height;

        const movementX = (event.clientX - lastPointerX) * scaleX;
        const movementY = (event.clientY - lastPointerY) * scaleY;

        offsetX += movementX;
        offsetY += movementY;

        lastPointerX = event.clientX;
        lastPointerY = event.clientY;

        drawCanvas();

    });


    function stopDragging(event) {

        if (!isDragging) {
            return;
        }

        isDragging = false;

        canvas.style.cursor = 'default';

        if (
            event &&
            canvas.hasPointerCapture &&
            canvas.hasPointerCapture(event.pointerId)
        ) {
            canvas.releasePointerCapture(event.pointerId);
        }
    }

    canvas.addEventListener('pointerup', stopDragging);
    canvas.addEventListener('pointercancel', stopDragging);
    canvas.addEventListener('lostpointercapture', function () {
        isDragging = false;
        canvas.style.cursor = 'default';
    });


    // -----------------------------------------------------
    // DOWNLOAD FINAL PNG
    // -----------------------------------------------------

    downloadButton.addEventListener('click', function () {

        if (!photoImage || !templateLoaded) {
            alert('Silakan upload foto terlebih dahulu.');
            return;
        }

        const originalLabel = downloadButton.innerHTML;

        downloadButton.disabled = true;
        downloadButton.innerHTML = 'Menyiapkan PNG...';

        drawCanvas();

        canvas.toBlob(function (blob) {

            downloadButton.disabled = false;
            downloadButton.innerHTML = originalLabel;

            if (!blob) {

                alert('Gagal membuat gambar. Silakan coba kembali.');

                return;
            }

            const downloadUrl = URL.createObjectURL(blob);

            const link = document.createElement('a');

            link.href = downloadUrl;
            link.download = 'FESTTECH-Twibbon-{{ \Illuminate\Support\Str::slug($competition->name) }}.png';

            document.body.appendChild(link);

            link.click();

            link.remove();

            URL.revokeObjectURL(downloadUrl);

            canvasStatus.textContent = 'Twibbon berhasil disiapkan!';

        }, 'image/png');

    });


    // -----------------------------------------------------
    // COPY BROADCAST CAPTION
    // -----------------------------------------------------

    copyCaptionButton.addEventListener('click', async function () {

        const captionElement = document.getElementById('broadcastCaption');

        const caption = captionElement.innerText.trim();

        if (!caption) {
            alert('Caption belum tersedia.');
            return;
        }

        try {

            if (navigator.clipboard && window.isSecureContext) {

                await navigator.clipboard.writeText(caption);

            } else {

                // Fallback untuk browser yang belum mendukung Clipboard API.
                const temporaryTextarea = document.createElement('textarea');

                temporaryTextarea.value = caption;

                temporaryTextarea.style.position = 'fixed';
                temporaryTextarea.style.opacity = '0';

                document.body.appendChild(temporaryTextarea);

                temporaryTextarea.select();

                const copied = document.execCommand('copy');

                temporaryTextarea.remove();

                if (!copied) {
                    throw new Error('Clipboard tidak tersedia.');
                }
            }

            copyCaptionLabel.textContent = 'Berhasil Disalin!';

            copyCaptionButton.classList.remove('bg-[#06251D]');
            copyCaptionButton.classList.add('bg-emerald-700');

            setTimeout(function () {

                copyCaptionLabel.textContent = 'Salin Caption';

                copyCaptionButton.classList.remove('bg-emerald-700');
                copyCaptionButton.classList.add('bg-[#06251D]');

            }, 2000);

        } catch (error) {

            alert('Gagal menyalin caption. Silakan salin teks secara manual.');

            console.error(error);

        }

    });


    // -----------------------------------------------------
    // CLEANUP
    // -----------------------------------------------------

    window.addEventListener('beforeunload', function () {

        if (photoObjectUrl) {
            URL.revokeObjectURL(photoObjectUrl);
        }

    });

});
</script>

@endsection
