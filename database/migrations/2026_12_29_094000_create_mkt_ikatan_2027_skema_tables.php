<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('mkt_ikatan_2027_tier')) {
            Schema::create('mkt_ikatan_2027_tier', function (Blueprint $table) {
                $table->id();
                $table->string('kode_program', 15)->default('PRIK271');
                $table->tinyInteger('tier_ke');
                $table->string('label', 60);
                $table->bigInteger('min_omzet')->default(0);
                $table->bigInteger('max_omzet')->nullable();
                $table->boolean('is_new_outlet')->default(false);
                $table->timestamps();

                $table->unique(['kode_program', 'tier_ke'], 'uq_ikatan_2027_tier');
            });
        }

        if (!Schema::hasTable('mkt_ikatan_2027_reward_matrix')) {
            Schema::create('mkt_ikatan_2027_reward_matrix', function (Blueprint $table) {
                $table->id();
                $table->string('kode_program', 15)->default('PRIK271');
                $table->tinyInteger('tier_ke');
                $table->bigInteger('growth_target');
                $table->bigInteger('reward')->default(0);
                $table->timestamps();

                $table->unique(['kode_program', 'tier_ke', 'growth_target'], 'uq_ikatan_2027_matrix');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mkt_ikatan_2027_reward_matrix');
        Schema::dropIfExists('mkt_ikatan_2027_tier');
    }
};
