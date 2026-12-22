<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cabang', function (Blueprint $table) {
            if (!Schema::hasColumn('cabang', 'contact_1')) {
                $table->string('contact_1', 20)->nullable()->after('telepon_cabang');
            }
            if (!Schema::hasColumn('cabang', 'contact_2')) {
                $table->string('contact_2', 20)->nullable()->after('contact_1');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cabang', function (Blueprint $table) {
            if (Schema::hasColumn('cabang', 'contact_2')) {
                $table->dropColumn('contact_2');
            }
            if (Schema::hasColumn('cabang', 'contact_1')) {
                $table->dropColumn('contact_1');
            }
        });
    }
};
