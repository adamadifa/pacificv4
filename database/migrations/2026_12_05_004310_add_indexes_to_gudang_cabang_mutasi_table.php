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
        Schema::table('gudang_cabang_mutasi', function (Blueprint $table) {
            $table->index(['tanggal', 'created_at', 'no_mutasi'], 'idx_gcm_tgl_created');
            $table->index(['kode_cabang', 'tanggal', 'created_at', 'no_mutasi'], 'idx_gcm_cabang_tgl_created');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gudang_cabang_mutasi', function (Blueprint $table) {
            $table->dropIndex('idx_gcm_tgl_created');
            $table->dropIndex('idx_gcm_cabang_tgl_created');
        });
    }
};
