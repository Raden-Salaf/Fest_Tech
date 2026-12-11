<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom logo khusus UNUSIA untuk navbar.
     */
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('logo_unusia')
                ->nullable()
                ->after('logo');
        });
    }

    /**
     * Menghapus kolom logo UNUSIA jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn('logo_unusia');
        });
    }
};
