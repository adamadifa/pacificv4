<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('hrd_presensi', function (Blueprint $table) {
            $table->index(['tanggal', 'nik'], 'idx_presensi_tanggal_nik');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hrd_presensi', function (Blueprint $table) {
            $table->dropIndex('idx_presensi_tanggal_nik');
        });
    }
};
