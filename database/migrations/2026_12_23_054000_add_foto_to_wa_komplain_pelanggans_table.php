<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('wa_komplain_pelanggans', 'foto')) {
            Schema::table('wa_komplain_pelanggans', function (Blueprint $table) {
                $table->string('foto')->nullable()->after('catatan_cs');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('wa_komplain_pelanggans', 'foto')) {
            Schema::table('wa_komplain_pelanggans', function (Blueprint $table) {
                $table->dropColumn('foto');
            });
        }
    }
};
