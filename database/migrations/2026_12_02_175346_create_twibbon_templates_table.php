<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration untuk membuat tabel Twibbon.
     */
    public function up(): void
    {
        Schema::create('twibbon_templates', function (Blueprint $table) {
            $table->id();

            // Setiap kompetisi hanya memiliki satu konfigurasi Twibbon.
            $table->foreignId('competition_id')
                ->unique()
                ->constrained('competitions')
                ->cascadeOnDelete();

            // Lokasi file template PNG transparan.
            $table->string('template_path');

            // Caption atau teks broadcast yang dibuat admin.
            $table->text('caption')->nullable();

            // Admin dapat mengaktifkan atau menonaktifkan Twibbon.
            $table->boolean('is_active')->default(true);

            // Waktu pembuatan dan perubahan data.
            $table->timestamps();
        });
    }

    /**
     * Membatalkan migration dan menghapus tabel Twibbon.
     */
    public function down(): void
    {
        Schema::dropIfExists('twibbon_templates');
    }
};
