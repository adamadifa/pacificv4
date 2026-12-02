<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = [
        'keuangan_kaskecil' => 'idx_keuangan_kaskecil_tanggal',
        'keuangan_ledger' => 'idx_keuangan_ledger_tanggal',
        'accounting_jurnalumum' => 'idx_accounting_jurnalumum_tanggal',
        'pembelian_jurnalkoreksi' => 'idx_pembelian_jurnalkoreksi_tanggal',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach ($this->tables as $tableName => $indexName) {
            if (!Schema::hasTable($tableName) || !Schema::hasColumn($tableName, 'tanggal')) {
                continue;
            }

            $existing = DB::select("SHOW INDEX FROM `{$tableName}` WHERE Column_name = 'tanggal'");
            if (empty($existing)) {
                Schema::table($tableName, function (Blueprint $table) use ($indexName) {
                    $table->index('tanggal', $indexName);
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ($this->tables as $tableName => $indexName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            $existing = DB::select("SHOW INDEX FROM `{$tableName}` WHERE Key_name = ?", [$indexName]);
            if (!empty($existing)) {
                Schema::table($tableName, function (Blueprint $table) use ($indexName) {
                    $table->dropIndex($indexName);
                });
            }
        }
    }
};
