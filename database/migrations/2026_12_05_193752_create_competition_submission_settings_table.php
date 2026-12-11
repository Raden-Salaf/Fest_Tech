<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel pengaturan pengumpulan karya per kompetisi.
     */
    public function up(): void
    {
        Schema::create('competition_submission_settings', function (Blueprint $table) {
            $table->id();

            // Satu kompetisi hanya memiliki satu konfigurasi pengumpulan.
            $table->foreignId('competition_id')
                ->unique()
                ->constrained('competitions')
                ->cascadeOnDelete();

            // Admin dapat mengaktifkan atau menonaktifkan pengumpulan karya.
            $table->boolean('is_enabled')->default(false);

            // Jadwal pembukaan dan batas akhir pengumpulan karya.
            $table->dateTime('opens_at')->nullable();
            $table->dateTime('deadline_at')->nullable();

            // Peserta boleh memperbarui karya sebelum batas akhir.
            $table->boolean('allow_revisions')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel ketika migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('competition_submission_settings');
    }
};
