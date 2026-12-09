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
use App\Models\Salesman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class FpbController extends Controller
{
    public function index(Request $request)
    {
        $query = Fpb::with(['cabang', 'driver', 'helpers.driverhelper', 'kendaraan'])
            ->withCount('fakturs')
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc');

        if (!empty($request->dari) && !empty($request->sampai)) {
            $query->whereBetween('tanggal', [$request->dari, $request->sampai]);
        }

        if (!empty($request->kode_cabang)) {
            $query->where('kode_cabang', $request->kode_cabang);
        } elseif (!auth()->user()->hasRole(config('global.roles_access_all_cabang'))) {
            $query->where('kode_cabang', auth()->user()->kode_cabang);
        }

        $fpb = $query->paginate(15)->appends($request->all());

        $cbg = new Cabang();
        $cabang = $cbg->getCabang();

        return view('v2.marketing.fpb.index', compact('fpb', 'cabang'));
    }

    public function create()
    {
        $userCabang = auth()->user()->kode_cabang;
        $isPst = $userCabang === 'PST';

        $cbg = new Cabang();
        $cabang = $cbg->getCabang();

        if ($isPst) {
            $salesman = collect();
            $drivers = collect();
            $helpers = collect();
            $kendaraan = collect();
        } else {
            $salesman = Salesman::where('status_aktif_salesman', 1)
                ->where('kode_cabang', $userCabang)
                ->orderBy('nama_salesman')
                ->get();

            $allDriverHelper = Driverhelper::where('kode_cabang', $userCabang)
                ->where('status_aktif_driver_helper', 1)
                ->orderBy('nama_driver_helper')
                ->get();

            $drivers = $allDriverHelper;
            $helpers = $allDriverHelper;

            $kendaraan = Kendaraan::where('kode_cabang', $userCabang)
                ->where('status_aktif_kendaraan', 1)
                ->orderBy('no_polisi')
                ->get();
        }

        $produk = \App\Models\Produk::select('kode_produk', 'nama_produk')
            ->where('status_aktif_produk', 1)
            ->orderBy('urutan')
            ->orderBy('kode_produk')
            ->toBase()
            ->get();

        return view('v2.marketing.fpb.create', compact('cabang', 'salesman', 'drivers', 'helpers', 'kendaraan', 'produk', 'isPst', 'userCabang'));
    }

    public function getbycabang(Request $request)
    {
        $kode_cabang = $request->get('kode_cabang');
        if (empty($kode_cabang)) {
            return response()->json(['salesman' => [], 'drivers' => [], 'helpers' => [], 'kendaraan' => []]);
        }

        $salesman = Salesman::select('kode_salesman', 'nama_salesman')
            ->where('status_aktif_salesman', 1)
            ->where('kode_cabang', $kode_cabang)
            ->orderBy('nama_salesman')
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
            'drivers' => $drivers,
            'helpers' => $helpers,
            'kendaraan' => $kendaraan,
        ]);
    }

    public function getfaktur(Request $request)
    {
        $isPst = auth()->user()->kode_cabang === 'PST';
        $kode_cabang = $isPst ? $request->get('kode_cabang') : auth()->user()->kode_cabang;
        $kode_salesman = $request->get('kode_salesman');
        $dari = $request->get('dari');
        $sampai = $request->get('sampai');

        if (empty($kode_cabang) || empty($dari) || empty($sampai)) {
            return response()->json(['fakturs' => []]);
        }

        $query = DB::table('marketing_penjualan as mp')
            ->join('pelanggan as p', 'mp.kode_pelanggan', '=', 'p.kode_pelanggan')
            ->join('salesman as s', 'mp.kode_salesman', '=', 's.kode_salesman')
            ->select('mp.no_faktur', 'mp.tanggal', 'mp.kode_pelanggan', 'p.nama_pelanggan', 'mp.jenis_transaksi')
            ->where('s.kode_cabang', $kode_cabang)
            ->whereBetween('mp.tanggal', [$dari, $sampai])
            ->where('mp.status_batal', '0')
            ->orderBy('mp.tanggal')
            ->orderBy('mp.no_faktur');

        if (!empty($kode_salesman)) {
            $query->where('mp.kode_salesman', $kode_salesman);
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
                'pr.nama_produk',
                DB::raw('SUM(d.jumlah / pr.isi_pcs_dus) as qty_dus')
            )
            ->whereIn('d.no_faktur', $noFakturList)
            ->groupBy('d.no_faktur', 'pr.kode_produk', 'pr.nama_produk')
            ->get()
            ->groupBy('no_faktur');

        $result = $fakturs->map(function ($f) use ($details) {
            return [
                'no_faktur' => $f->no_faktur,
                'tanggal' => DateToIndo($f->tanggal),
                'kode_pelanggan' => $f->kode_pelanggan,
                'nama_pelanggan' => strtoupper($f->nama_pelanggan),
                'jenis_transaksi' => $f->jenis_transaksi == 'T' ? 'TUNAI' : 'KREDIT',
                'items' => ($details->get($f->no_faktur) ?? collect())->values(),
            ];
        });

        return response()->json(['fakturs' => $result]);
    }

    public function store(Request $request)
    {
        $isPst = auth()->user()->kode_cabang === 'PST';

        $rules = [
            'tanggal' => 'required|date',
            'kode_driver' => 'required|exists:driver_helper,kode_driver_helper',
            'kode_kendaraan' => 'nullable|exists:kendaraan,kode_kendaraan',
            'kode_helper' => 'nullable|array',
            'no_faktur' => 'required|array|min:1',
        ];
        if ($isPst) {
            $rules['kode_cabang'] = 'required|exists:cabang,kode_cabang';
        }
        $request->validate($rules);

        DB::beginTransaction();
        try {
            $prefix = 'FPB' . date('ym', strtotime($request->tanggal));
            $last = Fpb::where('no_fpb', 'like', $prefix . '%')
                ->orderBy('no_fpb', 'desc')
                ->first();
            $lastNum = $last ? (int) substr($last->no_fpb, -4) : 0;
            $no_fpb = $prefix . str_pad($lastNum + 1, 4, '0', STR_PAD_LEFT);

            $kode_cabang = $isPst ? $request->kode_cabang : auth()->user()->kode_cabang;

            Fpb::create([
                'no_fpb' => $no_fpb,
                'tanggal' => $request->tanggal,
                'kode_cabang' => $kode_cabang,
                'area_rute' => $request->area_rute,
                'kode_driver' => $request->kode_driver,
                'kode_kendaraan' => $request->kode_kendaraan ?: null,
                'catatan' => $request->catatan,
                'id_user' => auth()->user()->id,
            ]);

            if (!empty($request->kode_helper) && is_array($request->kode_helper)) {
                foreach (array_unique($request->kode_helper) as $kodeHelper) {
                    if (!empty($kodeHelper)) {
                        FpbHelper::create([
                            'no_fpb' => $no_fpb,
                            'kode_driver_helper' => $kodeHelper,
                            'posisi' => 'H',
                        ]);
                    }
                }
            }

            foreach (array_unique($request->no_faktur) as $noFaktur) {
                if (!empty($noFaktur)) {
                    FpbFaktur::create([
                        'no_fpb' => $no_fpb,
                        'no_faktur' => $noFaktur,
                    ]);
                }
            }

            DB::commit();
            return Redirect::route('fpb.index')->with(messageSuccess('Data FPB Berhasil Disimpan'));
        } catch (\Exception $e) {
            DB::rollBack();
            return Redirect::back()->withInput()->with(messageError($e->getMessage()));
        }
    }

    public function show($no_fpb)
    {
        $no_fpb = Crypt::decrypt($no_fpb);
        $fpb = Fpb::with(['helpers.driverhelper', 'driver', 'kendaraan', 'cabang'])
            ->where('no_fpb', $no_fpb)
            ->firstOrFail();

        $fakturs = DB::table('marketing_fpb_faktur as ff')
            ->join('marketing_penjualan as mp', 'ff.no_faktur', '=', 'mp.no_faktur')
            ->join('pelanggan as p', 'mp.kode_pelanggan', '=', 'p.kode_pelanggan')
            ->select('ff.no_faktur', 'mp.tanggal', 'mp.kode_pelanggan', 'p.nama_pelanggan')
            ->where('ff.no_fpb', $no_fpb)
            ->orderBy('mp.tanggal')
            ->orderBy('ff.no_faktur')
            ->get();

        $items = DB::table('marketing_fpb_faktur as ff')
            ->join('marketing_penjualan_detail as d', 'ff.no_faktur', '=', 'd.no_faktur')
            ->join('produk_harga as ph', 'd.kode_harga', '=', 'ph.kode_harga')
            ->join('produk as pr', 'ph.kode_produk', '=', 'pr.kode_produk')
            ->select(
                'pr.kode_produk',
                'pr.nama_produk',
                DB::raw('SUM(d.jumlah / pr.isi_pcs_dus) as jml_permintaan')
            )
            ->where('ff.no_fpb', $no_fpb)
            ->groupBy('pr.kode_produk', 'pr.nama_produk', 'pr.urutan')
            ->orderBy('pr.urutan')
            ->orderBy('pr.kode_produk')
            ->get();

        $pengirimanDriver = DB::table('marketing_pengiriman_driver')
            ->where('keterangan', 'like', $no_fpb . '%')
            ->select('no_pengiriman', 'tanggal', 'keterangan')
            ->first();

        $pengirimanProduk = collect();
        $pengirimanQtyMap = [];
        if ($pengirimanDriver) {
            $pengirimanProduk = \App\Models\Produk::select('kode_produk', 'nama_produk')
                ->where('status_aktif_produk', 1)
                ->orderBy('urutan')
                ->orderBy('kode_produk')
                ->toBase()
                ->get();

            $details = DB::table('marketing_pengiriman_driver_detail as d')
                ->select('d.kode_produk', 'd.qty')
                ->where('d.no_pengiriman', $pengirimanDriver->no_pengiriman)
                ->orderBy('d.no_urut')
                ->get();

            foreach ($details as $item) {
                $pengirimanQtyMap[$item->kode_produk] = ($pengirimanQtyMap[$item->kode_produk] ?? 0) + (float) $item->qty;
            }
        }

        return view('v2.marketing.fpb.show', compact(
            'fpb',
            'fakturs',
            'items',
            'pengirimanDriver',
            'pengirimanProduk',
            'pengirimanQtyMap'
        ));
    }

    public function edit($no_fpb)
    {
        $no_fpb = Crypt::decrypt($no_fpb);
        $fpb = Fpb::with(['helpers'])->where('no_fpb', $no_fpb)->firstOrFail();

        $userCabang = auth()->user()->kode_cabang;
        $isPst = $userCabang === 'PST';

        $cbg = new Cabang();
        $cabang = $cbg->getCabang();

        $activeCabang = $fpb->kode_cabang;

        $salesman = Salesman::where('status_aktif_salesman', 1)
            ->where('kode_cabang', $activeCabang)
            ->orderBy('nama_salesman')
            ->get();

        $allDriverHelper = Driverhelper::where('kode_cabang', $activeCabang)
            ->where('status_aktif_driver_helper', 1)
            ->orderBy('nama_driver_helper')
            ->get();

        $drivers = $allDriverHelper;
        $helpers = $allDriverHelper;

        $kendaraan = Kendaraan::where('kode_cabang', $activeCabang)
            ->where('status_aktif_kendaraan', 1)
            ->orderBy('no_polisi')
            ->get();

        $produk = \App\Models\Produk::select('kode_produk', 'nama_produk')
            ->where('status_aktif_produk', 1)
            ->orderBy('urutan')
            ->orderBy('kode_produk')
            ->toBase()
            ->get();

        $selectedHelperCodes = $fpb->helpers->pluck('kode_driver_helper')->toArray();

        $existingFakturRows = DB::table('marketing_fpb_faktur as ff')
            ->join('marketing_penjualan as mp', 'ff.no_faktur', '=', 'mp.no_faktur')
            ->join('pelanggan as p', 'mp.kode_pelanggan', '=', 'p.kode_pelanggan')
            ->select('mp.no_faktur', 'mp.tanggal', 'mp.kode_pelanggan', 'p.nama_pelanggan', 'mp.jenis_transaksi')
            ->where('ff.no_fpb', $no_fpb)
            ->orderBy('mp.tanggal')
            ->orderBy('mp.no_faktur')
            ->get();

        $noFakturList = $existingFakturRows->pluck('no_faktur')->toArray();
        $details = !empty($noFakturList)
            ? DB::table('marketing_penjualan_detail as d')
                ->join('produk_harga as ph', 'd.kode_harga', '=', 'ph.kode_harga')
                ->join('produk as pr', 'ph.kode_produk', '=', 'pr.kode_produk')
                ->select(
                    'd.no_faktur',
                    'pr.kode_produk',
                    'pr.nama_produk',
                    DB::raw('SUM(d.jumlah / pr.isi_pcs_dus) as qty_dus')
                )
                ->whereIn('d.no_faktur', $noFakturList)
                ->groupBy('d.no_faktur', 'pr.kode_produk', 'pr.nama_produk')
                ->get()
                ->groupBy('no_faktur')
            : collect();

        $existingFakturs = $existingFakturRows->map(function ($f) use ($details) {
            return [
                'no_faktur' => $f->no_faktur,
                'tanggal' => DateToIndo($f->tanggal),
                'kode_pelanggan' => $f->kode_pelanggan,
                'nama_pelanggan' => strtoupper($f->nama_pelanggan),
                'jenis_transaksi' => $f->jenis_transaksi == 'T' ? 'TUNAI' : 'KREDIT',
                'items' => ($details->get($f->no_faktur) ?? collect())->values(),
            ];
        })->values();

        $pengirimanDriver = PengirimanDriver::where('keterangan', 'like', $no_fpb . '%')->first();
        $pengirimanQtyMap = [];
        if ($pengirimanDriver) {
            $pdDetails = DB::table('marketing_pengiriman_driver_detail as d')
                ->select('d.kode_produk', 'd.qty')
                ->where('d.no_pengiriman', $pengirimanDriver->no_pengiriman)
                ->orderBy('d.no_urut')
                ->get();

            foreach ($pdDetails as $item) {
                $pengirimanQtyMap[$item->kode_produk] = ($pengirimanQtyMap[$item->kode_produk] ?? 0) + (float) $item->qty;
            }
        }

        return view('v2.marketing.fpb.edit', compact(
            'fpb',
            'cabang',
            'salesman',
            'drivers',
            'helpers',
            'kendaraan',
            'produk',
            'isPst',
            'userCabang',
            'selectedHelperCodes',
            'existingFakturs',
            'pengirimanDriver',
            'pengirimanQtyMap'
        ));
    }

    public function update(Request $request, $no_fpb)
    {
        $no_fpb = Crypt::decrypt($no_fpb);
        $fpb = Fpb::where('no_fpb', $no_fpb)->firstOrFail();
        $isPst = auth()->user()->kode_cabang === 'PST';

        $rules = [
            'tanggal' => 'required|date',
            'kode_driver' => 'required|exists:driver_helper,kode_driver_helper',
            'kode_kendaraan' => 'nullable|exists:kendaraan,kode_kendaraan',
            'kode_helper' => 'nullable|array',
            'no_faktur' => 'required|array|min:1',
        ];
        if ($isPst) {
            $rules['kode_cabang'] = 'required|exists:cabang,kode_cabang';
        }
        $request->validate($rules);

        DB::beginTransaction();
        try {
            $kode_cabang = $isPst ? $request->kode_cabang : $fpb->kode_cabang;

            $fpb->update([
                'tanggal' => $request->tanggal,
                'kode_cabang' => $kode_cabang,
                'area_rute' => $request->area_rute,
                'kode_driver' => $request->kode_driver,
                'kode_kendaraan' => $request->kode_kendaraan ?: null,
                'catatan' => $request->catatan,
            ]);

            FpbHelper::where('no_fpb', $no_fpb)->delete();
            if (!empty($request->kode_helper) && is_array($request->kode_helper)) {
                foreach (array_unique($request->kode_helper) as $kodeHelper) {
                    if (!empty($kodeHelper)) {
                        FpbHelper::create([
                            'no_fpb' => $no_fpb,
                            'kode_driver_helper' => $kodeHelper,
                            'posisi' => 'H',
                        ]);
                    }
                }
            }

            FpbFaktur::where('no_fpb', $no_fpb)->delete();
            foreach (array_unique($request->no_faktur) as $noFaktur) {
                if (!empty($noFaktur)) {
                    FpbFaktur::create([
                        'no_fpb' => $no_fpb,
                        'no_faktur' => $noFaktur,
                    ]);
                }
            }

            // Sinkronkan ke Pengiriman Driver terkait (jika dibuat dari /fpbpengiriman)
            $pengirimanDriver = PengirimanDriver::where('keterangan', 'like', $no_fpb . '%')->first();
            if ($pengirimanDriver) {
                $keteranganPd = trim(implode(' | ', array_filter([
                    $no_fpb,
                    !empty($request->area_rute) ? 'Rute: ' . $request->area_rute : null,
                    $request->catatan ?: null,
                ])));

                $pengirimanDriver->update([
                    'tanggal' => $request->tanggal,
                    'kode_cabang' => $kode_cabang,
                    'kode_driver' => $request->kode_driver,
                    'keterangan' => $keteranganPd ?: $no_fpb,
                ]);

                PengirimanDriverHelper::where('no_pengiriman', $pengirimanDriver->no_pengiriman)->delete();
                if (!empty($request->kode_helper) && is_array($request->kode_helper)) {
                    foreach (array_unique($request->kode_helper) as $kodeHelper) {
                        if (!empty($kodeHelper)) {
                            PengirimanDriverHelper::create([
                                'no_pengiriman' => $pengirimanDriver->no_pengiriman,
                                'kode_driver_helper' => $kodeHelper,
                                'posisi' => 'H',
                            ]);
                        }
                    }
                }

                if ($request->has('pengiriman_produk') && is_array($request->pengiriman_produk)) {
                    DetailPengirimanDriver::where('no_pengiriman', $pengirimanDriver->no_pengiriman)->delete();
                    $hasPdDetail = false;
                    foreach ($request->pengiriman_produk as $kodeProduk => $qtyRaw) {
                        $clean = str_replace('.', '', trim((string) $qtyRaw));
                        $qtyVal = str_replace(',', '.', $clean);
                        if ($qtyVal !== '' && is_numeric($qtyVal) && (float) $qtyVal > 0) {
                            DetailPengirimanDriver::create([
                                'no_pengiriman' => $pengirimanDriver->no_pengiriman,
                                'no_urut' => 1,
                                'kode_produk' => $kodeProduk,
                                'qty' => (float) $qtyVal,
                            ]);
                            $hasPdDetail = true;
                        }
                    }

                    if (!$hasPdDetail) {
                        DB::rollBack();
                        return Redirect::back()->withInput()->with(messageError('Minimal 1 qty pengiriman driver harus lebih dari 0.'));
                    }
                }
            }

            DB::commit();
            return Redirect::route('fpb.index')->with(messageSuccess('Data FPB Berhasil Diperbarui'));
        } catch (\Exception $e) {
            DB::rollBack();
            return Redirect::back()->withInput()->with(messageError($e->getMessage()));
        }
    }

    public function destroy($no_fpb)
    {
        $no_fpb = Crypt::decrypt($no_fpb);
        DB::beginTransaction();
        try {
            FpbFaktur::where('no_fpb', $no_fpb)->delete();
            FpbHelper::where('no_fpb', $no_fpb)->delete();
            Fpb::where('no_fpb', $no_fpb)->delete();
            DB::commit();
            return Redirect::back()->with(messageSuccess('Data FPB Berhasil Dihapus'));
        } catch (\Exception $e) {
            DB::rollBack();
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }
}
