<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel penugasan penanggung jawab kompetisi.
     */
    public function up(): void
    {
        Schema::create('competition_person_in_charges', function (Blueprint $table) {
            $table->id();

            // Setiap penugasan wajib terhubung ke satu kompetisi.
            // Cascade hanya berlaku jika kompetisi benar-benar dihapus,
            // bukan ketika kompetisi mengalami soft delete.
            $table->foreignId('competition_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            // Nullable karena PJ boleh berasal dari luar kepanitiaan.
            $table->foreignId('committee_member_id')
                ->nullable()
                ->constrained('committee_members')
                ->nullOnDelete();

            // Identitas PJ disimpan di sini agar bisa diisi manual.
            // Untuk PJ dari panitia, data ini akan disalin dari profil panitia.
            $table->string('name');
            $table->string('position')->nullable();
            $table->string('institution')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->text('bio')->nullable();
            $table->string('photo')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel penugasan PJ ketika migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('competition_person_in_charges');
    }
};
