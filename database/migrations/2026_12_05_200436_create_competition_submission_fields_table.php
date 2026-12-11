<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel definisi field formulir pengumpulan karya.
     */
    public function up(): void
    {
        Schema::create('competition_submission_fields', function (Blueprint $table) {
            $table->id();

            // Field dimiliki oleh satu konfigurasi pengumpulan.
            $table->foreignId('setting_id')
                ->constrained('competition_submission_settings')
                ->cascadeOnDelete();

            // Identitas internal field, misalnya github_url atau project_demo.
            $table->string('field_key', 100);

            // Nama dan petunjuk yang ditampilkan kepada peserta.
            $table->string('label');
            $table->string('type', 30);
            $table->text('help_text')->nullable();

            // Pengaturan validasi formulir.
            $table->boolean('is_required')->default(false);

            // Pilihan untuk select atau checkbox.
            $table->json('options')->nullable();

            // Format dan batas ukuran untuk field bertipe file.
            $table->json('allowed_file_types')->nullable();
            $table->unsignedInteger('max_file_size_kb')->nullable();

            // Mengatur urutan tampilan dan status field.
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Satu konfigurasi tidak boleh memiliki field_key yang sama.
            $table->unique(
                ['setting_id', 'field_key'],
                'submission_fields_setting_key_unique'
            );

            // Mempercepat pengambilan field aktif sesuai urutannya.
            $table->index(
                ['setting_id', 'is_active', 'sort_order'],
                'submission_fields_display_index'
            );
        });
    }

    /**
     * Menghapus tabel ketika migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('competition_submission_fields');
    }
};
