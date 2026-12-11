<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel identitas pengumpulan karya setiap tim.
     */
    public function up(): void
    {
        Schema::create('competition_submissions', function (Blueprint $table) {
            $table->id();

            // Satu pengumpulan terhubung dengan satu pendaftaran tim.
            $table->foreignId('registration_id')
                ->unique()
                ->constrained('competition_registrations')
                ->cascadeOnDelete();

            // Menyimpan nomor versi terakhir yang berhasil dibuat.
            $table->unsignedInteger('latest_version')->default(0);

            // Waktu pertama kali tim mengumpulkan karya.
            $table->timestamp('first_submitted_at')->nullable();

            // Waktu revisi atau pengumpulan terakhir.
            $table->timestamp('last_submitted_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel ketika migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('competition_submissions');
    }
};
