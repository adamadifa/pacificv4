<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('marketing_pencairan_ikatan_2027')) {
            Schema::create('marketing_pencairan_ikatan_2027', function (Blueprint $table) {
                $table->string('kode_pencairan', 20)->primary();
                $table->date('tanggal');
                $table->string('kode_program', 15)->default('PRIK271');
                $table->char('kode_cabang', 3);
                $table->tinyInteger('semester')->default(1);
                $table->smallInteger('tahun')->default(2027);
                $table->string('keterangan', 255);
                $table->unsignedBigInteger('om')->nullable();
                $table->unsignedBigInteger('rsm')->nullable();
                $table->unsignedBigInteger('gm')->nullable();
                $table->unsignedBigInteger('direktur')->nullable();
                $table->unsignedBigInteger('keuangan')->nullable();
                $table->char('status', 1)->default('0'); // 0: pending, 1: approved, 2: rejected
                $table->timestamps();

                $table->index(['kode_cabang', 'semester', 'tahun'], 'idx_pencairan_2027_cabang_sem');
            });
        }

        if (!Schema::hasTable('marketing_pencairan_ikatan_detail_2027')) {
            Schema::create('marketing_pencairan_ikatan_detail_2027', function (Blueprint $table) {
                $table->id();
                $table->string('kode_pencairan', 20);
                $table->string('no_pengajuan', 20);
                $table->string('kode_pelanggan', 20);
                $table->unsignedBigInteger('tier_id')->nullable();
                $table->tinyInteger('baseline_tier')->default(0);
                $table->bigInteger('baseline_omzet')->default(0);
                $table->bigInteger('growth_kesepakatan')->default(0);
                $table->bigInteger('reward_kesepakatan')->default(0);
                $table->bigInteger('realisasi_omzet_total')->default(0);
                $table->bigInteger('realisasi_omzet_melebihi_top')->default(0);
                $table->bigInteger('realisasi_omzet_sah')->default(0);
                $table->bigInteger('growth_tercapai')->default(0);
                $table->bigInteger('growth_tier_tercapai')->nullable();
                $table->bigInteger('reward_hitung')->default(0);
                $table->bigInteger('reward_dibayar')->default(0);
                $table->string('status_pencapaian', 30)->default('Tidak Tercapai');
                $table->string('bukti_transfer')->nullable();
                $table->timestamps();

                $table->unique(['kode_pencairan', 'kode_pelanggan'], 'uq_pencairan_2027_pelanggan');
                $table->index('kode_pelanggan');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_pencairan_ikatan_detail_2027');
        Schema::dropIfExists('marketing_pencairan_ikatan_2027');
    }
};
