<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wa_komplain_kategoris', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori', 100)->unique();
            $table->string('keterangan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        DB::table('wa_komplain_kategoris')->insert([
            ['nama_kategori' => 'Kualitas Produk', 'keterangan' => 'Keluhan mutu, kemasan, atau kondisi produk', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nama_kategori' => 'Pengiriman', 'keterangan' => 'Keterlambatan atau kendala pengiriman barang', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nama_kategori' => 'Harga & Tagihan', 'keterangan' => 'Selisih harga, diskon, faktur, atau piutang', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nama_kategori' => 'Pelayanan', 'keterangan' => 'Pelayanan salesman, driver, atau CS', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nama_kategori' => 'Lainnya', 'keterangan' => 'Kategori komplain umum lainnya', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('wa_komplain_kategoris');
    }
};
