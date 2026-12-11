<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel penghubung antara juri dan kompetisi.
     * Satu juri bisa terhubung ke banyak kompetisi,
     * dan satu kompetisi bisa memiliki banyak juri.
     */
    public function up(): void
    {
        Schema::create('competition_judge', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel competitions.
            $table->foreignId('competition_id')
                ->constrained()
                ->cascadeOnDelete();

            // Relasi ke tabel judges.
            $table->foreignId('judge_id')
                ->constrained()
                ->cascadeOnDelete();

            // Mencegah juri yang sama ditambahkan dua kali
            // pada kompetisi yang sama.
            $table->unique(['competition_id', 'judge_id']);

            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel penghubung ketika migration dibatalkan.
     */
    public function down(): void
    {
        Schema::dropIfExists('competition_judge');
    }
};
