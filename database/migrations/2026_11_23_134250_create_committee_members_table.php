<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel untuk menyimpan profil anggota panitia.
     */
    public function up(): void
    {
        Schema::create('committee_members', function (Blueprint $table) {
            $table->id();

            // Identitas utama anggota panitia
            $table->string('name');
            $table->string('photo')->nullable();

            // Jabatan dan divisi dalam kepanitiaan
            $table->string('position')->nullable();
            $table->string('division')->nullable();

            // Informasi tambahan anggota panitia
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->text('bio')->nullable();

            // Pengaturan tampilan dan status anggota
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel ketika migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('committee_members');
    }
};
