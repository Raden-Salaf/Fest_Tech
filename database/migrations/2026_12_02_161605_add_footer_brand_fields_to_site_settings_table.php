<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom identitas khusus footer.
     */
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            // Logo footer terpisah dari logo UNUSIA dan Festival di navbar.
            $table->string('footer_logo')->nullable()->after('logo');

            // Nama dan tagline footer memiliki pengaturan sendiri.
            $table->string('footer_brand_name')->nullable()->after('footer_logo');
            $table->string('footer_brand_tagline')->nullable()->after('footer_brand_name');
        });
    }

    /**
     * Menghapus kolom identitas footer jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'footer_logo',
                'footer_brand_name',
                'footer_brand_tagline',
            ]);
        });
    }
};
