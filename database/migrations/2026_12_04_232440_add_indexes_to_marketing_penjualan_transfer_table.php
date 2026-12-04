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
        Schema::table('marketing_penjualan_transfer', function (Blueprint $table) {
            $table->index(['tanggal', 'kode_transfer'], 'idx_mpt_tanggal_kode');
            $table->index(['kode_salesman', 'tanggal', 'kode_transfer'], 'idx_mpt_salesman_tanggal_kode');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('marketing_penjualan_transfer', function (Blueprint $table) {
            $table->dropIndex('idx_mpt_tanggal_kode');
            $table->dropIndex('idx_mpt_salesman_tanggal_kode');
        });
    }
};
