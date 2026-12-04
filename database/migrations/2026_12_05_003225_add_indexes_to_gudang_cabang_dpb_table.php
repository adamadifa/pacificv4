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
        Schema::table('gudang_cabang_dpb', function (Blueprint $table) {
            $table->index(['tanggal_ambil', 'created_at', 'no_dpb'], 'idx_dpb_tgl_created');
            $table->index(['kode_salesman', 'tanggal_ambil', 'created_at', 'no_dpb'], 'idx_dpb_salesman_tgl');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gudang_cabang_dpb', function (Blueprint $table) {
            $table->dropIndex('idx_dpb_tgl_created');
            $table->dropIndex('idx_dpb_salesman_tgl');
        });
    }
};
