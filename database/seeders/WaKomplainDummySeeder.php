<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WaKomplainPelanggan;
use App\Models\Pelanggan;
use App\Models\Cabang;
use App\Models\User;
use Illuminate\Support\Carbon;

class WaKomplainDummySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $firstPelanggan = Pelanggan::first();
        $firstCabang = Cabang::first();
        $firstUser = User::first();

        $pelangganCode = $firstPelanggan ? $firstPelanggan->kode_pelanggan : null;
        $cabangCode = $firstCabang ? $firstCabang->kode_cabang : null;
        $userId = $firstUser ? $firstUser->id : null;

        $dummyData = [
            [
                'no_komplain' => 'KMP/11/26/0001',
                'wa_number' => '6281288990011',
                'nama_pelanggan' => 'Toko Sumber Barokah',
                'kode_pelanggan' => $pelangganCode,
                'kode_cabang' => $cabangCode,
                'kategori_ai' => 'Kualitas Produk & Makanan',
                'isi_komplain' => "Halo admin Makmur Permata, kiriman AIDA bubuk 500gr nomor PO-8821 kemarin pas dibuka ada 2 pouch yang kemasannya sedikit bocor di bagian sudut seal bawah, bubuknya ada yang tumpah ke dalam dus. Mohon tindak lanjut retur atau penggantian barangnya ya.",
                'ringkasan_ai' => "Pelanggan melaporkan 2 pouch AIDA 500gr bocor pada seal kemasan bawah saat unboxing dus pengiriman. Meminta solusi penggantian/retur barang.",
                'status' => 'baru',
                'chat_history' => [
                    ['fromMe' => false, 'message' => "Halo admin, saya mau komplain pengiriman barang kemarin ada yang bocor kemasannya.", 'time' => Carbon::now()->subHours(3)->format('Y-m-d H:i:s')],
                    ['fromMe' => true, 'message' => "Halo Kak Toko Sumber Barokah, mohon maaf atas ketidaknyamanannya. Bisa diinfokan produk apa dan berapa pcs yang mengalami kendala?", 'time' => Carbon::now()->subHours(3)->addMinutes(5)->format('Y-m-d H:i:s')],
                    ['fromMe' => false, 'message' => "AIDA bubuk 500gr ada 2 pouch seal bawahnya sobek, bubuk cabainya berhamburan di dalam dus.", 'time' => Carbon::now()->subHours(2)->format('Y-m-d H:i:s')],
                ],
                'ditangani_oleh' => null,
                'catatan_cs' => null,
                'tanggal_komplain' => Carbon::now()->toDateString(),
            ],
            [
                'no_komplain' => 'KMP/11/26/0002',
                'wa_number' => '6285712349988',
                'nama_pelanggan' => 'Warung Seblak Teh Nengsih',
                'kode_pelanggan' => null,
                'kode_cabang' => $cabangCode,
                'kategori_ai' => 'Pesanan Kurang / Salah Item',
                'isi_komplain' => "Pagi CS, orderan Saus SWAN Pouch 1000gr pesan 3 dus, tapi saat driver antar tadi dicek cuma ada 2 dus. Driver bilang suruh hubungi kantor. Mohon dicek apakah tertinggal di gudang?",
                'ringkasan_ai' => "Kekurangan pengiriman 1 dus Saus SWAN Pouch 1000gr (diterima 2 dus dari total pesanan 3 dus). Driver meminta pelanggan konfirmasi ke kantor.",
                'status' => 'diproses',
                'chat_history' => [
                    ['fromMe' => false, 'message' => "Pagi min, Saus Swan 1kg saya kurang 1 dus pas diantar tadi.", 'time' => Carbon::now()->subDays(1)->format('Y-m-d H:i:s')],
                    ['fromMe' => true, 'message' => "Selamat pagi Bu Nengsih, kami cek surat jalan nomor SJ/2026/11/0492 memang tercatat 3 dus. Tim logistik gudang sedang melakukan kroscek stok fisik. Kami kabari segera ya Bu.", 'time' => Carbon::now()->subDays(1)->addMinutes(15)->format('Y-m-d H:i:s')],
                ],
                'ditangani_oleh' => $userId,
                'catatan_cs' => "Sedang koordinasi dengan Kepala Gudang untuk pengiriman susulan 1 dus bersama rute pengantaran besok pagi.",
                'tanggal_komplain' => Carbon::now()->subDays(1)->toDateString(),
            ],
            [
                'no_komplain' => 'KMP/11/26/0003',
                'wa_number' => '6287890123456',
                'nama_pelanggan' => 'Resto Ayam Geprek Sambal Juara',
                'kode_pelanggan' => $pelangganCode,
                'kode_cabang' => $cabangCode,
                'kategori_ai' => 'Kendala Pembayaran & Faktur',
                'isi_komplain' => "Siang admin, saya sudah transfer pelunasan faktur nomor FAK/2026/10/0812 sebesar Rp 2.450.000 ke rekening BCA Makmur Permata tadi jam 10 pagi, tapi di status tagihan tadi dicek masih muncul belum bayar. Bukti transfer sudah saya simpan.",
                'ringkasan_ai' => "Konfirmasi bukti transfer pembayaran pelunasan faktur FAK/2026/10/0812 sebesar Rp 2.450.000 yang belum ter-update di portal tagihan.",
                'status' => 'selesai',
                'chat_history' => [
                    ['fromMe' => false, 'message' => "Siang, saya sudah transfer pelunasan faktur kemarin tolong diupdate ya min.", 'time' => Carbon::now()->subDays(2)->format('Y-m-d H:i:s')],
                    ['fromMe' => true, 'message' => "Terima kasih Pak, pembayaran sudah diverifikasi oleh tim Finance dan status faktur telah lunas.", 'time' => Carbon::now()->subDays(2)->addHours(1)->format('Y-m-d H:i:s')],
                ],
                'ditangani_oleh' => $userId,
                'catatan_cs' => "Sudah dicocokkan dengan mutasi rekening koran BCA. Kasir cabang telah menginputkan Histori Bayar Penjualan.",
                'tanggal_komplain' => Carbon::now()->subDays(2)->toDateString(),
            ],
            [
                'no_komplain' => 'KMP/11/26/0004',
                'wa_number' => '6289655443322',
                'nama_pelanggan' => 'Depot Bakso Mas Kumis',
                'kode_pelanggan' => null,
                'kode_cabang' => null,
                'kategori_ai' => 'Pelayanan Staf Outlet / Sales',
                'isi_komplain' => "Salesman yang biasa handle area Cibaduyut susah dihubungi 3 hari ini, toko kami kehabisan stok AIDA sachet untuk kuah bakso. Tolong infokan kontak sales pengganti atau nomor kantor cabang yang bisa dihubungi untuk order darurat.",
                'ringkasan_ai' => "Pelanggan terkendala menghubungi sales reguler area Cibaduyut selama 3 hari dan membutuhkan stok darurat AIDA sachet untuk jualan.",
                'status' => 'diproses',
                'chat_history' => [
                    ['fromMe' => false, 'message' => "Halo, salesman cabang Bandung yang biasa ke toko kami nomernya tidak aktif ya? Kami mau order darurat.", 'time' => Carbon::now()->subHours(6)->format('Y-m-d H:i:s')],
                    ['fromMe' => true, 'message' => "Halo Pak, salesman reguler sedang izin sakit. Kontak Anda sudah kami teruskan ke Supervisor Sales Cabang untuk diantar siang ini.", 'time' => Carbon::now()->subHours(5)->format('Y-m-d H:i:s')],
                ],
                'ditangani_oleh' => $userId,
                'catatan_cs' => "Diteruskan ke Spv Sales area untuk pengiriman pesanan darurat.",
                'tanggal_komplain' => Carbon::now()->toDateString(),
            ],
            [
                'no_komplain' => 'KMP/11/26/0005',
                'wa_number' => '6282199887766',
                'nama_pelanggan' => 'Ibu Heni Marlina',
                'kode_pelanggan' => null,
                'kode_cabang' => null,
                'kategori_ai' => 'Informasi Produk & Kerjasama',
                'isi_komplain' => "Selamat siang, saya mau tanya apakah produk Saus SWAN Cap Swan 1kg dan AIDA Bubuk bisa dikirim keluar pulau (Kalimantan Timur) dan berapa minimal kuantiti order untuk harga grosir?",
                'ringkasan_ai' => "Bukan komplain masalah barang, melainkan pertanyaan mengenai syarat ketentuan pengiriman luar pulau dan kuantiti minimum harga grosir/agen.",
                'status' => 'ditolak',
                'chat_history' => [
                    ['fromMe' => false, 'message' => "Siang min, kalau mau jadi agen di Samarinda minimal order berapa karton ya?", 'time' => Carbon::now()->subDays(3)->format('Y-m-d H:i:s')],
                    ['fromMe' => true, 'message' => "Halo Bu Heni, untuk pendaftaran distributor/agen luar pulau dialihkan ke divisi Marketing Kerjasama di nomor 0812-xxxx-xxxx. Tiket ini ditutup ya Bu.", 'time' => Carbon::now()->subDays(3)->addHours(2)->format('Y-m-d H:i:s')],
                ],
                'ditangani_oleh' => $userId,
                'catatan_cs' => "Dialihkan ke Divisi Business Development & Kemitraan Luar Pulau.",
                'tanggal_komplain' => Carbon::now()->subDays(3)->toDateString(),
            ],
            [
                'no_komplain' => 'KMP/11/26/0006',
                'wa_number' => '6281322334455',
                'nama_pelanggan' => 'Catering Berkah Sedap',
                'kode_pelanggan' => $pelangganCode,
                'kode_cabang' => $cabangCode,
                'kategori_ai' => 'Kualitas Produk & Makanan',
                'isi_komplain' => "Laporan komplain dari web landing page: Saus Tomat & Cabai Cap SWAN batch EXP 12/2027 ada 1 dus yang tutup botolnya kurang rapat dari pabrik sehingga ada sedikit rembesan saus di leher botol.",
                'ringkasan_ai' => "Keluhan rembesan pada tutup botol 1 dus Saus Cap SWAN batch EXP 12/2027. Diinputkan melalui formulir web landing page.",
                'status' => 'baru',
                'chat_history' => [
                    ['fromMe' => false, 'message' => "Laporan dari web landing page: 1 dus saus cap SWAN tutup botol rembes.", 'time' => Carbon::now()->subMinutes(45)->format('Y-m-d H:i:s')],
                    ['fromMe' => true, 'message' => "Terima kasih atas laporan Anda. Formulir komplain telah diterima oleh sistem dan sedang ditindaklanjuti oleh tim Customer Care PT Makmur Permata.", 'time' => Carbon::now()->subMinutes(44)->format('Y-m-d H:i:s')],
                ],
                'ditangani_oleh' => null,
                'catatan_cs' => null,
                'tanggal_komplain' => Carbon::now()->toDateString(),
            ]
        ];

        foreach ($dummyData as $row) {
            WaKomplainPelanggan::updateOrCreate(
                ['no_komplain' => $row['no_komplain']],
                $row
            );
        }

        $this->command->info("Berhasil membuat " . count($dummyData) . " data dummy komplain di tabel wa_komplain_pelanggans.");
    }
}

