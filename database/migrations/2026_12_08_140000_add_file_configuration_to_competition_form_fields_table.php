<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan konfigurasi upload file
     * pada field formulir pendaftaran kompetisi.
     */
    public function up(): void
    {
        Schema::table('competition_form_fields', function (Blueprint $table) {
            // Daftar ekstensi file yang diperbolehkan.
            $table->json('allowed_file_types')
                ->nullable()
                ->after('options');

            // Batas ukuran maksimal file dalam KB.
            $table->unsignedInteger('max_file_size_kb')
                ->nullable()
                ->after('allowed_file_types');
        });
    }

    /**
     * Menghapus konfigurasi upload jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::table('competition_form_fields', function (Blueprint $table) {
            $table->dropColumn([
                'allowed_file_types',
                'max_file_size_kb',
            ]);
        });
    }
};
