<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mkt_ikatan_detail_2027') && !Schema::hasColumn('mkt_ikatan_detail_2027', 'tier_id')) {
            Schema::table('mkt_ikatan_detail_2027', function (Blueprint $table) {
                $table->unsignedBigInteger('tier_id')->nullable()->after('kode_pelanggan');
                $table->index('tier_id', 'idx_ikatan_2027_detail_tier_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('mkt_ikatan_detail_2027') && Schema::hasColumn('mkt_ikatan_detail_2027', 'tier_id')) {
            Schema::table('mkt_ikatan_detail_2027', function (Blueprint $table) {
                $table->dropIndex('idx_ikatan_2027_detail_tier_id');
                $table->dropColumn('tier_id');
            });
        }
    }
};
