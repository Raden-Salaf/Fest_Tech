<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel riwayat pergantian PJ kompetisi.
     */
    public function up(): void
    {
        Schema::create('competition_person_in_charge_histories', function (Blueprint $table) {
            $table->id();

            // Kompetisi yang mengalami pergantian PJ.
            $table->foreignId('competition_id');
            $table->foreign('competition_id', 'pic_hist_comp_fk')
                ->references('id')
                ->on('competitions')
                ->cascadeOnDelete();

            // Snapshot identitas PJ sebelumnya.
            $table->foreignId('previous_committee_member_id')->nullable();
            $table->foreign('previous_committee_member_id', 'pic_hist_prev_member_fk')
                ->references('id')
                ->on('committee_members')
                ->nullOnDelete();

            $table->string('previous_name')->nullable();
            $table->string('previous_position')->nullable();
            $table->string('previous_institution')->nullable();
            $table->string('previous_email')->nullable();
            $table->string('previous_phone', 30)->nullable();

            // Snapshot identitas PJ baru.
            $table->foreignId('new_committee_member_id')->nullable();
            $table->foreign('new_committee_member_id', 'pic_hist_new_member_fk')
                ->references('id')
                ->on('committee_members')
                ->nullOnDelete();

            $table->string('new_name');
            $table->string('new_position')->nullable();
            $table->string('new_institution')->nullable();
            $table->string('new_email')->nullable();
            $table->string('new_phone', 30)->nullable();

            // Admin yang melakukan pergantian.
            $table->foreignId('changed_by')->nullable();
            $table->foreign('changed_by', 'pic_hist_admin_fk')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            // Alasan dan waktu pergantian.
            $table->text('reason')->nullable();
            $table->timestamp('changed_at')->useCurrent();

            $table->timestamps();

            // Memudahkan pencarian riwayat berdasarkan kompetisi dan waktu.
            $table->index(['competition_id', 'changed_at'], 'pic_hist_comp_changed_idx');
        });
    }

    /**
     * Menghapus tabel riwayat ketika migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('competition_person_in_charge_histories');
    }
};
