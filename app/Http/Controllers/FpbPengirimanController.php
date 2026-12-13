<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\DetailPengirimanDriver;
use App\Models\Driverhelper;
use App\Models\Fpb;
use App\Models\FpbFaktur;
use App\Models\FpbHelper;
use App\Models\Kendaraan;
use App\Models\PengirimanDriver;
use App\Models\PengirimanDriverHelper;
use App\Models\Produk;
use App\Models\Salesman;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FpbPengirimanController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $userCabang = $user->kode_cabang;
        $canSelectAllCabang = $userCabang === 'PST' || $user->hasRole(config('global.roles_access_all_cabang'));

        $cbg = new Cabang();
        $cabang = $cbg->getCabang();

        if ($canSelectAllCabang) {
            $salesman = collect();
            $wilayah = collect();
            $drivers = collect();
            $helpers = collect();
            $kendaraan = collect();
        } else {
            $salesman = Salesman::where('status_aktif_salesman', 1)
                ->where('kode_cabang', $userCabang)
                ->orderBy('nama_salesman')
                ->get();

            $wilayah = Wilayah::select('kode_wilayah', 'nama_wilayah')
                ->where('kode_cabang', $userCabang)
                ->where('status_aktif_wilayah', '1')
                ->orderBy('nama_wilayah')
                ->get();

            $allDriverHelper = Driverhelper::where('kode_cabang', $userCabang)
                ->where('status_aktif_driver_helper', 1)
                ->orderBy('nama_driver_helper')
                ->get();

            $drivers = $allDriverHelper->values();
            $helpers = $allDriverHelper->values();

            $kendaraan = Kendaraan::where('kode_cabang', $userCabang)
                ->where('status_aktif_kendaraan', 1)
                ->orderBy('no_polisi')
                ->get();
        }

        $produk = Produk::select('kode_produk', 'nama_produk')
            ->where('status_aktif_produk', 1)
            ->orderBy('urutan')
            ->orderBy('kode_produk')
            ->get();

        return view('v2.marketing.fpbpengiriman.index', compact(
            'cabang',
            'salesman',
            'wilayah',
            'drivers',
            'helpers',
            'kendaraan',
            'produk',
            'canSelectAllCabang',
            'userCabang'
        ));
    }

    public function getbycabang(Request $request)
    {
        $kode_cabang = $request->get('kode_cabang');
        if (empty($kode_cabang)) {
            return response()->json(['salesman' => [], 'wilayah' => [], 'drivers' => [], 'helpers' => [], 'kendaraan' => []]);
        }

        $salesman = Salesman::select('kode_salesman', 'nama_salesman')
            ->where('status_aktif_salesman', 1)
            ->where('kode_cabang', $kode_cabang)
            ->orderBy('nama_salesman')
            ->get();

        $wilayah = Wilayah::select('kode_wilayah', 'nama_wilayah')
            ->where('kode_cabang', $kode_cabang)
            ->where('status_aktif_wilayah', '1')
            ->orderBy('nama_wilayah')
            ->get();

        $allDriverHelper = Driverhelper::select('kode_driver_helper', 'nama_driver_helper', 'posisi')
            ->where('kode_cabang', $kode_cabang)
            ->where('status_aktif_driver_helper', 1)
            ->orderBy('nama_driver_helper')
            ->get();

        $drivers = $allDriverHelper->values();
        $helpers = $allDriverHelper->values();

        $kendaraan = Kendaraan::select('kode_kendaraan', 'no_polisi', 'merek')
            ->where('kode_cabang', $kode_cabang)
            ->where('status_aktif_kendaraan', 1)
            ->orderBy('no_polisi')
            ->get();

        return response()->json([
            'salesman' => $salesman,
            'wilayah' => $wilayah,
            'drivers' => $drivers,
            'helpers' => $helpers,
            'kendaraan' => $kendaraan,
        ]);
    }

    public function getfaktur(Request $request)
    {
        $user = auth()->user();
        $canSelectAllCabang = $user->kode_cabang === 'PST' || $user->hasRole(config('global.roles_access_all_cabang'));

        $kode_cabang = $canSelectAllCabang ? $request->get('kode_cabang') : $user->kode_cabang;
        $kode_salesman = $request->get('kode_salesman');
        $kode_wilayah = $request->get('kode_wilayah');
        $status_fpb = $request->get('status_fpb');
        $tanggal = $request->get('tanggal');

        if (empty($kode_cabang) || empty($tanggal)) {
            return response()->json(['fakturs' => []]);
        }

        $query = DB::table('marketing_penjualan as mp')
            ->join('pelanggan as p', 'mp.kode_pelanggan', '=', 'p.kode_pelanggan')
            ->leftJoin('wilayah as w', 'p.kode_wilayah', '=', 'w.kode_wilayah')
            ->join('salesman as s', 'mp.kode_salesman', '=', 's.kode_salesman')
            ->leftJoin('marketing_fpb_faktur as ff', 'mp.no_faktur', '=', 'ff.no_faktur')
            ->select(
                'mp.no_faktur',
                'mp.tanggal',
                'mp.kode_pelanggan',
                'p.nama_pelanggan',
                'p.kode_wilayah',
                'w.nama_wilayah',
                'mp.kode_salesman',
                's.nama_salesman',
                'mp.jenis_transaksi',
                DB::raw('MAX(ff.no_fpb) as no_fpb')
            )
            ->where('s.kode_cabang', $kode_cabang)
            ->where('mp.tanggal', $tanggal)
            ->where('mp.status_batal', '0')
            ->groupBy(
                'mp.no_faktur',
                'mp.tanggal',
                'mp.kode_pelanggan',
                'p.nama_pelanggan',
                'p.kode_wilayah',
                'w.nama_wilayah',
                'mp.kode_salesman',
                's.nama_salesman',
                'mp.jenis_transaksi'
            )
            ->orderBy('mp.tanggal')
            ->orderBy('mp.no_faktur');

        if (!empty($kode_salesman)) {
            $query->where('mp.kode_salesman', $kode_salesman);
        }

        if (!empty($kode_wilayah)) {
            $query->where('p.kode_wilayah', $kode_wilayah);
        }

        if ($status_fpb === 'sudah') {
            $query->whereNotNull('ff.no_fpb');
        } elseif ($status_fpb === 'belum') {
            $query->whereNull('ff.no_fpb');
        }

        $fakturs = $query->get();

        if ($fakturs->isEmpty()) {
            return response()->json(['fakturs' => []]);
        }

        $noFakturList = $fakturs->pluck('no_faktur')->toArray();

        $details = DB::table('marketing_penjualan_detail as d')
            ->join('produk_harga as ph', 'd.kode_harga', '=', 'ph.kode_harga')
            ->join('produk as pr', 'ph.kode_produk', '=', 'pr.kode_produk')
            ->select(
                'd.no_faktur',
                'pr.kode_produk',
                DB::raw('SUM(d.jumlah / pr.isi_pcs_dus) as qty_dus')
            )
            ->whereIn('d.no_faktur', $noFakturList)
            ->groupBy('d.no_faktur', 'pr.kode_produk')
            ->get()
            ->groupBy('no_faktur');

        $result = $fakturs->map(function ($f) use ($details) {
            $qtyByProduk = [];
            foreach ($details->get($f->no_faktur) ?? [] as $item) {
                $qtyByProduk[$item->kode_produk] = round((float) $item->qty_dus, 2);
            }

            return [
                'no_faktur' => $f->no_faktur,
                'tanggal' => DateToIndo($f->tanggal),
                'kode_pelanggan' => $f->kode_pelanggan,
                'nama_pelanggan' => strtoupper($f->nama_pelanggan),
                'kode_wilayah' => $f->kode_wilayah,
                'nama_wilayah' => $f->nama_wilayah ?? '-',
                'kode_salesman' => $f->kode_salesman,
                'nama_salesman' => $f->nama_salesman,
                'jenis_transaksi' => $f->jenis_transaksi == 'T' ? 'TUNAI' : 'KREDIT',
                'no_fpb' => $f->no_fpb,
                'sudah_fpb' => !empty($f->no_fpb),
                'qty_by_produk' => $qtyByProduk,
            ];
        });

        return response()->json(['fakturs' => $result]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $canSelectAllCabang = $user->kode_cabang === 'PST' || $user->hasRole(config('global.roles_access_all_cabang'));

        $rules = [
            'no_faktur' => 'required|array|min:1',
            'teams' => 'required|array|min:1',
            'teams.*.tanggal' => 'required|date',
            'teams.*.kode_driver' => 'required|exists:driver_helper,kode_driver_helper',
            'teams.*.kode_kendaraan' => 'nullable|exists:kendaraan,kode_kendaraan',
            'teams.*.kode_helper' => 'nullable|array',
            'teams.*.produk' => 'required|array|min:1',
        ];
        if ($canSelectAllCabang) {
            $rules['kode_cabang'] = 'required|exists:cabang,kode_cabang';
        }
        $request->validate($rules);

        $noFakturList = array_values(array_unique(array_filter($request->no_faktur)));
        if (empty($noFakturList)) {
            return response()->json(['status' => 'error', 'message' => 'Minimal pilih 1 faktur!'], 422);
        }

        // Cek apakah ada faktur yang sudah masuk FPB
        $existingFpb = FpbFaktur::whereIn('no_faktur', $noFakturList)->pluck('no_faktur')->toArray();
        if (!empty($existingFpb)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Faktur berikut sudah memiliki FPB: ' . implode(', ', $existingFpb),
            ], 422);
        }

        $kode_cabang = $canSelectAllCabang ? $request->kode_cabang : $user->kode_cabang;

        DB::beginTransaction();
        try {
            $fpbSeqByYm = [];
            $pdSeqByYm = [];
            $createdFpbs = [];
            $createdPds = [];

            foreach (array_values($request->teams) as $teamIdx => $team) {
                $tanggal = $team['tanggal'];
                $ym = date('ym', strtotime($tanggal));

                // 1. Simpan ke marketing_fpb
                $prefixFpb = 'FPB' . $ym;
                if (!isset($fpbSeqByYm[$ym])) {
                    $lastFpb = Fpb::where('no_fpb', 'like', $prefixFpb . '%')
                        ->orderBy('no_fpb', 'desc')
                        ->lockForUpdate()
                        ->first();
                    $fpbSeqByYm[$ym] = $lastFpb ? (int) substr($lastFpb->no_fpb, -4) : 0;
                }
                $fpbSeqByYm[$ym]++;
                $no_fpb = $prefixFpb . str_pad($fpbSeqByYm[$ym], 4, '0', STR_PAD_LEFT);

                Fpb::create([
                    'no_fpb' => $no_fpb,
                    'tanggal' => $tanggal,
                    'kode_cabang' => $kode_cabang,
                    'area_rute' => $team['area_rute'] ?? null,
                    'kode_driver' => $team['kode_driver'],
                    'kode_kendaraan' => !empty($team['kode_kendaraan']) ? $team['kode_kendaraan'] : null,
                    'catatan' => $team['catatan'] ?? null,
                    'id_user' => $user->id,
                ]);

                $helperCodes = (!empty($team['kode_helper']) && is_array($team['kode_helper']))
                    ? array_values(array_unique(array_filter($team['kode_helper'])))
                    : [];

                foreach ($helperCodes as $kodeHelper) {
                    FpbHelper::create([
                        'no_fpb' => $no_fpb,
                        'kode_driver_helper' => $kodeHelper,
                        'posisi' => 'H',
                    ]);
                }

                foreach ($noFakturList as $noFaktur) {
                    FpbFaktur::create([
                        'no_fpb' => $no_fpb,
                        'no_faktur' => $noFaktur,
                    ]);
                }

                // 2. Simpan ke marketing_pengiriman_driver
                $prefixPd = 'PD' . $ym;
                if (!isset($pdSeqByYm[$ym])) {
                    $lastPd = PengirimanDriver::where('no_pengiriman', 'like', $prefixPd . '%')
                        ->orderBy('no_pengiriman', 'desc')
                        ->lockForUpdate()
                        ->first();
                    $pdSeqByYm[$ym] = $lastPd ? (int) substr($lastPd->no_pengiriman, -4) : 0;
                }
                $pdSeqByYm[$ym]++;
                $no_pengiriman = $prefixPd . str_pad($pdSeqByYm[$ym], 4, '0', STR_PAD_LEFT);

                $keteranganPd = trim(implode(' | ', array_filter([
                    $no_fpb,
                    !empty($team['area_rute']) ? 'Rute: ' . $team['area_rute'] : null,
                    $team['catatan'] ?? null,
                ])));

                PengirimanDriver::create([
                    'no_pengiriman' => $no_pengiriman,
                    'tanggal' => $tanggal,
                    'kode_cabang' => $kode_cabang,
                    'kode_driver' => $team['kode_driver'],
                    'keterangan' => $keteranganPd ?: null,
                    'id_user' => $user->id,
                ]);

                foreach ($helperCodes as $kodeHelper) {
                    PengirimanDriverHelper::create([
                        'no_pengiriman' => $no_pengiriman,
                        'kode_driver_helper' => $kodeHelper,
                        'posisi' => 'H',
                    ]);
                }

                $noUrut = 1;
                $hasDetail = false;
                if (!empty($team['produk']) && is_array($team['produk'])) {
                    foreach ($team['produk'] as $kodeProduk => $qtyRaw) {
                        $qtyVal = str_replace(',', '.', trim((string) $qtyRaw));
                        if ($qtyVal !== '' && is_numeric($qtyVal) && (float) $qtyVal > 0) {
                            DetailPengirimanDriver::create([
                                'no_pengiriman' => $no_pengiriman,
                                'no_urut' => $noUrut,
                                'kode_produk' => $kodeProduk,
                                'qty' => (float) $qtyVal,
                            ]);
                            $hasDetail = true;
                        }
                    }
                }

                if (!$hasDetail) {
                    DB::rollBack();
                    $timNo = $teamIdx + 1;
                    return response()->json([
                        'status' => 'error',
                        'message' => "Tim Pengiriman #{$timNo}: minimal 1 qty produk harus lebih dari 0!",
                    ], 422);
                }

                $createdFpbs[] = $no_fpb;
                $createdPds[] = $no_pengiriman;
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Berhasil membuat FPB (' . implode(', ', $createdFpbs) . ') & Pengiriman Driver (' . implode(', ', $createdPds) . ').',
                'no_fpb' => $createdFpbs,
                'no_pengiriman' => $createdPds,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function cetaklaporan(Request $request)
    {
        $user = auth()->user();
        $canSelectAllCabang = $user->kode_cabang === 'PST' || $user->hasRole(config('global.roles_access_all_cabang'));

        $rules = [
            'dari' => 'required|date',
            'sampai' => 'required|date',
        ];
        if ($canSelectAllCabang) {
            $rules['kode_cabang'] = 'required|exists:cabang,kode_cabang';
        }
        $request->validate($rules);

        $kode_cabang = $canSelectAllCabang ? $request->kode_cabang : $user->kode_cabang;
        $dari = $request->dari;
        $sampai = $request->sampai;
        $cabang = Cabang::where('kode_cabang', $kode_cabang)->first();

        $driverQtySub = DB::table('marketing_pengiriman_driver as pd')
            ->join('marketing_pengiriman_driver_detail as pdd', 'pd.no_pengiriman', '=', 'pdd.no_pengiriman')
            ->where('pd.kode_cabang', $kode_cabang)
            ->whereBetween('pd.tanggal', [$dari, $sampai])
            ->groupBy('pd.kode_driver')
            ->select('pd.kode_driver as kode_driver_helper', DB::raw('SUM(pdd.qty) as qty_driver'));

        $pengirimanTotalsSub = DB::table('marketing_pengiriman_driver as pd')
            ->join('marketing_pengiriman_driver_detail as pdd', 'pd.no_pengiriman', '=', 'pdd.no_pengiriman')
            ->where('pd.kode_cabang', $kode_cabang)
            ->whereBetween('pd.tanggal', [$dari, $sampai])
            ->groupBy('pd.no_pengiriman')
            ->select('pd.no_pengiriman', DB::raw('SUM(pdd.qty) as total_qty'));

        $helperCountSub = DB::table('marketing_pengiriman_driver_helper')
            ->groupBy('no_pengiriman')
            ->select('no_pengiriman', DB::raw('COUNT(*) as jml_helper'));

        $helperQtySub = DB::table('marketing_pengiriman_driver_helper as pdh')
            ->join('marketing_pengiriman_driver as pd', 'pdh.no_pengiriman', '=', 'pd.no_pengiriman')
            ->joinSub($pengirimanTotalsSub, 'pt', 'pdh.no_pengiriman', '=', 'pt.no_pengiriman')
            ->joinSub($helperCountSub, 'hc', 'pdh.no_pengiriman', '=', 'hc.no_pengiriman')
            ->where('pd.kode_cabang', $kode_cabang)
            ->whereBetween('pd.tanggal', [$dari, $sampai])
            ->groupBy('pdh.kode_driver_helper')
            ->select('pdh.kode_driver_helper', DB::raw('SUM(ROUND(pt.total_qty / hc.jml_helper, 3)) as qty_helper'));

        $rekap = DB::table('driver_helper as dh')
            ->leftJoinSub($driverQtySub, 'dq', 'dh.kode_driver_helper', '=', 'dq.kode_driver_helper')
            ->leftJoinSub($helperQtySub, 'hq', 'dh.kode_driver_helper', '=', 'hq.kode_driver_helper')
            ->where('dh.kode_cabang', $kode_cabang)
            ->where(function ($q) {
                $q->whereNotNull('dq.qty_driver')
                    ->orWhereNotNull('hq.qty_helper');
            })
            ->select(
                'dh.kode_driver_helper',
                'dh.nama_driver_helper',
                'dh.posisi',
                DB::raw('COALESCE(dq.qty_driver, 0) as qty_driver'),
                DB::raw('COALESCE(hq.qty_helper, 0) as qty_helper')
            )
            ->orderBy('dh.nama_driver_helper')
            ->get();

        $produk = Produk::select('kode_produk', 'nama_produk')
            ->where('status_aktif_produk', 1)
            ->orderBy('urutan')
            ->orderBy('kode_produk')
            ->get();

        $pengirimanPerProduk = DB::table('marketing_pengiriman_driver as pd')
            ->join('marketing_pengiriman_driver_detail as pdd', 'pd.no_pengiriman', '=', 'pdd.no_pengiriman')
            ->where('pd.kode_cabang', $kode_cabang)
            ->whereBetween('pd.tanggal', [$dari, $sampai])
            ->groupBy('pdd.kode_produk')
            ->select('pdd.kode_produk', DB::raw('SUM(pdd.qty) as total_qty'))
            ->pluck('total_qty', 'kode_produk')
            ->toArray();

        $fpbFakturList = DB::table('marketing_fpb_faktur as ff')
            ->join('marketing_fpb as f', 'ff.no_fpb', '=', 'f.no_fpb')
            ->where('f.kode_cabang', $kode_cabang)
            ->whereBetween('f.tanggal', [$dari, $sampai])
            ->distinct()
            ->pluck('ff.no_faktur')
            ->toArray();

        $fpbPerProduk = empty($fpbFakturList)
            ? []
            : DB::table('marketing_penjualan_detail as d')
                ->join('produk_harga as ph', 'd.kode_harga', '=', 'ph.kode_harga')
                ->join('produk as pr', 'ph.kode_produk', '=', 'pr.kode_produk')
                ->whereIn('d.no_faktur', $fpbFakturList)
                ->groupBy('pr.kode_produk')
                ->select('pr.kode_produk', DB::raw('SUM(d.jumlah / pr.isi_pcs_dus) as total_qty'))
                ->pluck('total_qty', 'kode_produk')
                ->toArray();

        if ($request->export === 'true') {
            header('Content-type: application/vnd-ms-excel');
            header("Content-Disposition: attachment; filename=Laporan_Pengiriman_Driver_{$kode_cabang}_{$dari}_{$sampai}.xls");
        }

        return view('v2.marketing.fpbpengiriman.cetak_laporan', compact(
            'cabang',
            'kode_cabang',
            'dari',
            'sampai',
            'rekap',
            'produk',
            'pengirimanPerProduk',
            'fpbPerProduk'
        ));
    }
}
