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
        if (Schema::hasColumn('marketing_pengiriman_driver_detail', 'kode_pelanggan')) {
            Schema::table('marketing_pengiriman_driver_detail', function (Blueprint $table) {
                $table->dropForeign(['kode_pelanggan']);
                $table->dropColumn('kode_pelanggan');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasColumn('marketing_pengiriman_driver_detail', 'kode_pelanggan')) {
            Schema::table('marketing_pengiriman_driver_detail', function (Blueprint $table) {
                $table->char('kode_pelanggan', 13)->nullable()->after('no_urut');
                $table->foreign('kode_pelanggan')->references('kode_pelanggan')->on('pelanggan')->onUpdate('cascade')->onDelete('restrict');
            });
        }
    }
};
