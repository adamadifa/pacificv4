<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\WaKomplainPelanggan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class WaComplainController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'wa_number' => 'required|string',
            'nama_pelanggan' => 'required|string',
            'no_faktur' => 'nullable|string',
            'isi_komplain' => 'required|string',
            'ringkasan_ai' => 'nullable|string',
            'kategori_ai' => 'nullable|string',
            'chat_history' => 'nullable|array'
        ]);

        $waNumber = $request->wa_number;

        // Cocokkan kode_pelanggan hanya berdasarkan no_faktur jika diisi
        $noFaktur = trim((string) ($request->no_faktur ?? ''));
        if ($noFaktur === '' && preg_match('/No\.\s*Transaksi\s*\/\s*Struk:\s*([^\r\n]+)/i', (string) $request->isi_komplain, $m)) {
            $noFaktur = trim($m[1]);
        }

        $penjualan = null;
        if ($noFaktur !== '') {
            $penjualan = DB::table('marketing_penjualan as p')
                ->leftJoin('salesman as s', 'p.kode_salesman', '=', 's.kode_salesman')
                ->where('p.no_faktur', $noFaktur)
                ->select('p.kode_pelanggan', 's.kode_cabang')
                ->first();
        }

        // Generate no_komplain: KMP/MM/YY/XXXX
        $bulan = date("m");
        $tahun = date("y");
        $prefix = "KMP/" . $bulan . "/" . $tahun . "/";

        $lastKomplain = WaKomplainPelanggan::where('no_komplain', 'like', $prefix . '%')
            ->orderBy('no_komplain', 'desc')
            ->first();

        if ($lastKomplain) {
            $lastNum = (int) substr($lastKomplain->no_komplain, -4);
            $nextNum = str_pad($lastNum + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNum = "0001";
        }

        $noKomplain = $prefix . $nextNum;

        $komplain = WaKomplainPelanggan::create([
            'no_komplain' => $noKomplain,
            'wa_number' => $waNumber,
            'nama_pelanggan' => $request->nama_pelanggan,
            'kode_pelanggan' => $penjualan ? $penjualan->kode_pelanggan : null,
            'kode_cabang' => $penjualan ? $penjualan->kode_cabang : null,
            'isi_komplain' => $request->isi_komplain,
            'ringkasan_ai' => $request->ringkasan_ai,
            'kategori_ai' => $request->kategori_ai,
            'status' => 'baru',
            'chat_history' => $request->chat_history,
            'tanggal_komplain' => Carbon::now()->toDateString()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Komplain berhasil dicatat.',
            'data' => [
                'no_komplain' => $komplain->no_komplain,
                'nama_pelanggan' => $komplain->nama_pelanggan,
                'status' => $komplain->status
            ]
        ], 201);
    }
}
