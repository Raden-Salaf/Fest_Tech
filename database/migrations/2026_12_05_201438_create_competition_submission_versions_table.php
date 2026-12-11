<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel riwayat setiap versi pengumpulan karya.
     */
    public function up(): void
    {
        Schema::create('competition_submission_versions', function (Blueprint $table) {
            $table->id();

            // Menghubungkan versi dengan identitas pengumpulan tim.
            $table->foreignId('submission_id')
                ->constrained('competition_submissions')
                ->cascadeOnDelete();

            // Nomor versi dimulai dari 1 dan terus bertambah.
            $table->unsignedInteger('version_number');

            // Membedakan pengumpulan pertama dan revisi berikutnya.
            $table->string('revision_type', 20)->default('initial');

            // Waktu karya dikirim oleh peserta.
            $table->timestamp('submitted_at');

            // Catatan opsional dari peserta ketika mengirim atau merevisi.
            $table->text('participant_note')->nullable();

            $table->timestamps();

            // Mencegah nomor versi yang sama dalam satu pengumpulan.
            $table->unique(
                ['submission_id', 'version_number'],
                'submission_versions_number_unique'
            );

            // Mempermudah pengambilan riwayat terbaru.
            $table->index(
                ['submission_id', 'submitted_at'],
                'submission_versions_history_index'
            );
        });
    }

    /**
     * Menghapus tabel ketika migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('competition_submission_versions');
    }
};
