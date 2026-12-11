<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom untuk menyimpan nama asli file peserta.
     */
    public function up(): void
    {
        Schema::table('competition_registration_answers', function (Blueprint $table) {
            $table->string('original_filename')->nullable()->after('answer');
        });
    }

    /**
     * Menghapus kolom nama asli jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::table('competition_registration_answers', function (Blueprint $table) {
            $table->dropColumn('original_filename');
        });
    }
};
