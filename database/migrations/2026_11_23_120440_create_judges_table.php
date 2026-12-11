<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration untuk membuat tabel judges.
     */
    public function up(): void
    {
        Schema::create('judges', function (Blueprint $table) {
            $table->id();

            // Identitas utama juri.
            $table->string('name');
            $table->string('photo')->nullable();

            // Informasi profesional juri.
            $table->string('position')->nullable();
            $table->string('institution')->nullable();
            $table->string('expertise')->nullable();

            // Deskripsi singkat profil juri.
            $table->text('bio')->nullable();

            // Pengaturan tampilan pada halaman publik.
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Membatalkan migration dan menghapus tabel judges.
     */
    public function down(): void
    {
        Schema::dropIfExists('judges');
    }
};
