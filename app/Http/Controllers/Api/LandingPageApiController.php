<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class LandingPageApiController extends Controller
{
    public function products()
    {
        $products = DB::table('produk')
            ->where('status_aktif_produk', '1')
            ->orderByRaw('COALESCE(urutan, 999) ASC')
            ->orderBy('nama_produk', 'ASC')
            ->get()
            ->map(function ($p) {
                $nameUpper = strtoupper($p->nama_produk ?? '');
                $isAida = str_contains($nameUpper, 'AIDA')
                    || str_contains($nameUpper, 'BUMBU TABUR')
                    || str_contains($nameUpper, 'CABE BUBUK')
                    || str_contains($nameUpper, 'SAMBEL');
                $isSachet = str_contains($nameUpper, 'SACHET') || str_contains($nameUpper, 'STICK');

                $image = $isAida
                    ? 'aida-pouch.png'
                    : ($isSachet ? 'swan-sachet.png' : 'swan-pouch.png');

                $satuan = strtoupper($p->satuan ?: 'DUS');
                $isiDus = !empty($p->isi_pcs_dus) ? "{$p->isi_pcs_dus} PCS/{$satuan}" : $satuan;

                return [
                    'kode_produk' => $p->kode_produk,
                    'nama_produk' => $p->nama_produk,
                    'short_name' => $p->nama_produk,
                    'kategori' => $isAida ? 'AIDA' : 'SWAN',
                    'isi_pcs_dus' => (int) ($p->isi_pcs_dus ?? 0),
                    'isi_dus' => $isiDus,
                    'type' => $satuan,
                    'image' => $image,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    public function cabang()
    {
        $regionLabels = [
            'R01' => 'Jawa Barat',
            'R02' => 'Jabodetabek & Banten',
            'R03' => 'Jawa Tengah & Jatim',
        ];

        $cabangs = DB::table('cabang')
            ->where('status_aktif_cabang', '1')
            ->orderByRaw("CASE WHEN kode_cabang = 'PST' THEN 0 ELSE 1 END")
            ->orderByRaw('COALESCE(urutan, 999) ASC')
            ->get()
            ->map(function ($c) use ($regionLabels) {
                $coords = array_map('trim', explode(',', (string) ($c->lokasi_cabang ?? '')));
                $lat = isset($coords[0]) && is_numeric($coords[0]) ? (float) $coords[0] : null;
                $lng = isset($coords[1]) && is_numeric($coords[1]) ? (float) $coords[1] : null;

                return [
                    'kode_cabang' => $c->kode_cabang,
                    'nama_cabang' => $c->nama_cabang,
                    'nama_pt' => $c->nama_pt,
                    'alamat_cabang' => $c->alamat_cabang,
                    'telepon_cabang' => $c->telepon_cabang,
                    'kode_regional' => $c->kode_regional,
                    'kota' => $c->nama_cabang === 'PUSAT' ? 'Tasikmalaya' : $c->nama_cabang,
                    'wilayah' => $regionLabels[$c->kode_regional] ?? 'Pulau Jawa',
                    'lat' => $lat,
                    'lng' => $lng,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'data' => $cabangs,
        ]);
    }
}
