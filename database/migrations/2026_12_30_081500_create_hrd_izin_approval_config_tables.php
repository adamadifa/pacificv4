<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $izinTables = [
        'hrd_izinabsen',
        'hrd_izinkeluar',
        'hrd_izinpulang',
        'hrd_izinterlambat',
        'hrd_izinsakit',
        'hrd_izincuti',
        'hrd_izindinas',
        'hrd_izinkoreksi',
    ];

    public function up(): void
    {
        if (!Schema::hasTable('hrd_izin_config_approval')) {
            Schema::create('hrd_izin_config_approval', function (Blueprint $table) {
                $table->id();
                $table->string('kode_dept', 10)->nullable();
                $table->string('kode_cabang', 10)->nullable();
                $table->string('kategori_jabatan', 10)->nullable();
                $table->string('kode_jabatan', 10)->nullable();
                $table->json('roles');
                $table->timestamps();

                $table->index(['kode_dept', 'kode_cabang', 'kategori_jabatan', 'kode_jabatan'], 'idx_izin_config_lookup');
            });
        }

        foreach ($this->izinTables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (!Schema::hasColumn($tableName, 'posisi_ajuan')) {
                        $table->string('posisi_ajuan', 100)->nullable()->after('status');
                    }
                    if (!Schema::hasColumn($tableName, 'approval_history')) {
                        $table->json('approval_history')->nullable()->after('posisi_ajuan');
                    }
                });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->izinTables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (Schema::hasColumn($tableName, 'approval_history')) {
                        $table->dropColumn('approval_history');
                    }
                    if (Schema::hasColumn($tableName, 'posisi_ajuan')) {
                        $table->dropColumn('posisi_ajuan');
                    }
                });
            }
        }

        Schema::dropIfExists('hrd_izin_config_approval');
    }
};
