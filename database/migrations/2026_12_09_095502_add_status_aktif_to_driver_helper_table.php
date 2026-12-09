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
        if (!Schema::hasColumn('driver_helper', 'status_aktif_driver_helper')) {
            Schema::table('driver_helper', function (Blueprint $table) {
                $table->char('status_aktif_driver_helper', 1)->default('1')->after('kode_cabang');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('driver_helper', 'status_aktif_driver_helper')) {
            Schema::table('driver_helper', function (Blueprint $table) {
                $table->dropColumn('status_aktif_driver_helper');
            });
        }
    }
};
