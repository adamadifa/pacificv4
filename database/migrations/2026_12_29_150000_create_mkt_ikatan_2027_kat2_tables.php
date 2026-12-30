<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('mkt_ikatan_2027_kat2')) {
            Schema::create('mkt_ikatan_2027_kat2', function (Blueprint $table) {
                $table->string('no_pengajuan', 20)->primary();
                $table->string('nomor_dokumen', 50);
                $table->date('tanggal');
                $table->string('kode_program', 15);
                $table->char('kode_cabang', 3);
                $table->date('periode_dari');
                $table->date('periode_sampai');
                $table->tinyInteger('semester')->default(1);
                $table->unsignedBigInteger('om')->nullable();
                $table->unsignedBigInteger('rsm')->nullable();
                $table->unsignedBigInteger('gm')->nullable();
                $table->unsignedBigInteger('direktur')->nullable();
                $table->char('status', 1)->default('0'); // 0: pending, 1: approved, 2: rejected
                $table->timestamps();

                $table->index(['kode_cabang', 'status']);
                $table->index('tanggal');
            });
        }

        if (!Schema::hasTable('mkt_ikatan_detail_2027_kat2')) {
            Schema::create('mkt_ikatan_detail_2027_kat2', function (Blueprint $table) {
                $table->id();
                $table->string('no_pengajuan', 20);
                $table->string('kode_pelanggan', 20);
                $table->boolean('is_new_outlet')->default(false);
                $table->tinyInteger('bulan_daftar')->default(1); // 1=Jan .. 6=Jun (for proportional new outlet calculation)
                $table->boolean('is_mitra_distribusi')->default(false);
                $table->string('nama_mitra', 100)->nullable();
                $table->decimal('qty_br20', 12, 2)->default(0);
                $table->decimal('qty_br500', 12, 2)->default(0);
                $table->decimal('qty_sc', 12, 2)->default(0);
                $table->decimal('qty_sp8', 12, 2)->default(0);
                $table->decimal('qty_co2', 12, 2)->default(0);
                $table->decimal('baseline_qty', 12, 2)->default(0);
                $table->decimal('growth_percent', 5, 2)->default(20.00);
                $table->decimal('growth_qty', 12, 2)->default(0);
                $table->decimal('total_target_qty', 12, 2)->default(0);
                $table->bigInteger('reward_estimasi')->default(0);
                $table->integer('top')->default(35);
                $table->string('metode_pembayaran', 5)->default('TF');
                $table->string('file_doc')->nullable();
                $table->char('status', 1)->default('1');
                $table->timestamps();

                $table->unique(['no_pengajuan', 'kode_pelanggan'], 'uq_ikatan_2027_kat2_pengajuan_pelanggan');
                $table->index('kode_pelanggan');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mkt_ikatan_detail_2027_kat2');
        Schema::dropIfExists('mkt_ikatan_2027_kat2');
    }
};
