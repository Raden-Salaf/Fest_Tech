<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel jawaban untuk setiap versi pengumpulan karya.
     */
    public function up(): void
    {
        Schema::create('competition_submission_answers', function (Blueprint $table) {
            $table->id();

            // Menghubungkan jawaban dengan versi pengumpulan tertentu.
            $table->foreignId('version_id')
                ->constrained('competition_submission_versions')
                ->cascadeOnDelete();

            // Referensi field formulir. Nullable agar riwayat tetap aman
            // jika field aslinya suatu saat dihapus secara permanen.
            $table->foreignId('field_id')
                ->nullable()
                ->constrained('competition_submission_fields')
                ->nullOnDelete();

            // Snapshot identitas field ketika peserta mengirim karya.
            $table->string('field_key', 100);
            $table->string('field_label');
            $table->string('field_type', 30);

            // Nilai jawaban berupa teks, URL, pilihan, atau path file.
            $table->longText('answer_value')->nullable();

            // Metadata file jika jawaban berupa unggahan dokumen.
            $table->string('original_file_name')->nullable();
            $table->string('stored_file_path')->nullable();
            $table->string('mime_type', 150)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            $table->timestamps();

            // Satu field hanya memiliki satu jawaban dalam satu versi.
            $table->unique(
                ['version_id', 'field_key'],
                'submission_answers_version_field_unique'
            );

            // Mempercepat pengambilan jawaban berdasarkan versi.
            $table->index('version_id', 'submission_answers_version_index');
        });
    }

    /**
     * Menghapus tabel ketika migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('competition_submission_answers');
    }
};
