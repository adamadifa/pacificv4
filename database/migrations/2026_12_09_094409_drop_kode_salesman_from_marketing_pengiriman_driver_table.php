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
        if (Schema::hasColumn('marketing_pengiriman_driver', 'kode_salesman')) {
            Schema::table('marketing_pengiriman_driver', function (Blueprint $table) {
                $table->dropForeign(['kode_salesman']);
                $table->dropColumn('kode_salesman');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasColumn('marketing_pengiriman_driver', 'kode_salesman')) {
            Schema::table('marketing_pengiriman_driver', function (Blueprint $table) {
                $table->char('kode_salesman', 7)->nullable()->after('kode_cabang');
                $table->foreign('kode_salesman')->references('kode_salesman')->on('salesman')->onUpdate('cascade')->onDelete('restrict');
            });
        }
    }
};
