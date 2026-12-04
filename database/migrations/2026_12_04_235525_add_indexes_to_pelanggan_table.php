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
        Schema::table('pelanggan', function (Blueprint $table) {
            $table->index(['tanggal_register', 'kode_pelanggan'], 'idx_pelanggan_tgl_kode');
            $table->index(['kode_cabang', 'tanggal_register', 'kode_pelanggan'], 'idx_pelanggan_cabang_tgl');
            $table->index('status_aktif_pelanggan', 'idx_pelanggan_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pelanggan', function (Blueprint $table) {
            $table->dropIndex('idx_pelanggan_tgl_kode');
            $table->dropIndex('idx_pelanggan_cabang_tgl');
            $table->dropIndex('idx_pelanggan_status');
        });
    }
};
