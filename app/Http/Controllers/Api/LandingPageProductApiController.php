<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LandingPageProductApiController extends Controller
{
    /**
     * Get list of active products for landing page slider & catalog.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $products = Produk::join('produk_kategori', 'produk.kode_kategori_produk', '=', 'produk_kategori.kode_kategori_produk')
                ->join('produk_jenis', 'produk.kode_jenis_produk', '=', 'produk_jenis.kode_jenis_produk')
                ->leftJoin('produk_harga', function ($join) {
                    $join->on('produk.kode_produk', '=', 'produk_harga.kode_produk')
                         ->where('produk_harga.status_aktif_harga', '=', '1');
                })
                ->where('produk.status_aktif_produk', '1')
                ->select(
                    'produk.kode_produk',
                    'produk.nama_produk',
                    'produk.satuan',
                    'produk.isi_pcs_dus',
                    'produk.isi_pack_dus',
                    'produk.isi_pcs_pack',
                    'produk.foto',
                    'produk_kategori.kode_kategori_produk',
                    'produk_kategori.nama_kategori_produk',
                    'produk_jenis.nama_jenis_produk',
                    DB::raw('COALESCE(MIN(produk_harga.harga_dus), 0) as harga_dus'),
                    DB::raw('COALESCE(MIN(produk_harga.harga_pcs), 0) as harga_pcs')
                )
                ->groupBy(
                    'produk.kode_produk',
                    'produk.nama_produk',
                    'produk.satuan',
                    'produk.isi_pcs_dus',
                    'produk.isi_pack_dus',
                    'produk.isi_pcs_pack',
                    'produk.foto',
                    'produk_kategori.kode_kategori_produk',
                    'produk_kategori.nama_kategori_produk',
                    'produk_jenis.nama_jenis_produk'
                )
                ->orderBy('produk_kategori.kode_kategori_produk', 'ASC')
                ->orderBy('produk.nama_produk', 'ASC')
                ->get();

            $formatted = $products->map(function ($item) {
                $brand = strtoupper($item->nama_kategori_produk);
                $kode = strtoupper($item->kode_produk);
                $nama = strtoupper($item->nama_produk);

                // Map thumbnail cutout image
                if ($brand === 'SWAN') {
                    if (str_contains($nama, 'POUCH') || str_contains($kode, 'P1000') || str_contains($kode, 'PP500')) {
                        $image = 'swan-pouch.png';
                        $type = 'Standing Pouch';
                    } else {
                        $image = 'swan-sachet.png';
                        $type = 'Kemasan Sachet';
                    }
                } else {
                    $image = 'aida-pouch.png';
                    $type = 'Cabe Bubuk Alami';
                }

                $shortName = ucwords(strtolower($item->nama_produk));

                $fotoUrl = null;
                if (!empty($item->foto)) {
                    $fotoUrl = url('storage/produk/' . $item->foto);
                }

                return [
                    'kode_produk'   => $item->kode_produk,
                    'nama_produk'   => $item->nama_produk,
                    'short_name'    => $shortName,
                    'kategori'      => $brand,
                    'jenis_produk'  => $item->nama_jenis_produk,
                    'satuan'        => $item->satuan,
                    'isi_dus'       => $item->isi_pcs_dus > 0 ? "{$item->isi_pcs_dus} Pcs/Dus" : ($item->isi_pack_dus > 0 ? "{$item->isi_pack_dus} Pack/Dus" : "Kemasan {$item->satuan}"),
                    'type'          => $type,
                    'image'         => $image,
                    'foto'          => $item->foto,
                    'foto_url'      => $fotoUrl,
                    'harga_dus'     => (float) $item->harga_dus,
                    'harga_pcs'     => (float) $item->harga_pcs,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Daftar produk berhasil dimuat dari sistem PacificV4.',
                'total'   => $formatted->count(),
                'data'    => $formatted,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat produk: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get list of active branches with location coordinates for landing page map.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function cabang(Request $request): JsonResponse
    {
        try {
            $cabang = DB::table('cabang')
                ->select(
                    'kode_cabang',
                    'nama_cabang',
                    'alamat_cabang',
                    'telepon_cabang',
                    'lokasi_cabang',
                    'kode_regional',
                    'nama_pt'
                )
                ->orderBy('urutan', 'ASC')
                ->get();

            $formatted = $cabang->map(function ($item) {
                $lat = null;
                $lng = null;
                if (!empty($item->lokasi_cabang)) {
                    $coords = explode(',', $item->lokasi_cabang);
                    if (count($coords) >= 2) {
                        $lat = (float) trim($coords[0]);
                        $lng = (float) trim($coords[1]);
                    }
                }

                // Normalisasi nomor telepon agar tidak muncul angka 0
                $telp = trim((string)($item->telepon_cabang ?? ''));
                if (empty($telp) || $telp === '0' || $telp === '00' || strlen($telp) < 5) {
                    $telp = '0812-8899-0011 (Hotline CS)';
                }

                $namaCabang = ucwords(strtolower($item->nama_cabang));
                $isPusat = ($item->kode_cabang === 'PST');

                $namaPt = !empty(trim($item->nama_pt ?? ''))
                    ? trim($item->nama_pt)
                    : ($isPusat ? 'PT Makmur Permata' : 'PT Makmur Permata');

                // Pemetaan wilayah regional untuk filter tab
                $wilayah = 'Jawa Barat';
                if (in_array($item->kode_cabang, ['SMR', 'PWT', 'TGL', 'KLT'])) {
                    $wilayah = 'Jawa Tengah';
                } elseif (in_array($item->kode_cabang, ['SBY', 'MLG'])) {
                    $wilayah = 'Jawa Timur';
                } elseif (in_array($item->kode_cabang, ['BTN', 'TGR', 'BKI', 'BGR'])) {
                    $wilayah = 'Jawa Barat'; // Termasuk Banten & Jabodetabek
                }

                return [
                    'kode_cabang'    => $item->kode_cabang,
                    'nama_cabang'    => $isPusat ? 'Kantor Pusat & Pabrik Utama' : 'Cabang ' . $namaCabang,
                    'nama_cabang'    => $namaPt,
                    'nama_pt'        => $namaPt,
                    'kota'           => $namaCabang,
                    'alamat_cabang'  => $item->alamat_cabang,
                    'telepon_cabang' => $telp,
                    'wa_cabang'      => '6281288990011',
                    'lokasi_cabang'  => $item->lokasi_cabang,
                    'lat'            => $lat,
                    'lng'            => $lng,
                    'wilayah'        => $wilayah,
                    'tipe'           => $isPusat ? 'Kantor Pusat & Pabrik' : 'Pusat Distribusi Resmi',
                    'nama_pt'        => $item->nama_pt ?? 'PT Makmur Permata',
                    'tipe'           => $isPusat ? 'Kantor Pusat & Pabrik' : 'Mitra Distribusi Resmi',
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Daftar cabang berhasil dimuat.',
                'message' => 'Daftar mitra distribusi berhasil dimuat.',
                'total'   => $formatted->count(),
                'data'    => $formatted,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat cabang: ' . $e->getMessage(),
            ], 500);
        }
    }
}

