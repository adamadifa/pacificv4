<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('wilayah', 'status_aktif_wilayah')) {
            Schema::table('wilayah', function (Blueprint $table) {
                $table->char('status_aktif_wilayah', 1)->default('1')->after('kode_cabang');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('wilayah', 'status_aktif_wilayah')) {
            Schema::table('wilayah', function (Blueprint $table) {
                $table->dropColumn('status_aktif_wilayah');
            });
        }
    }
};
