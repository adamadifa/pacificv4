<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Giro;
use App\Models\Ledgersetoranpusat;
use App\Models\Ledgertransfer;
use App\Models\Setoranpusat;
use App\Models\Setoranpusattransfer;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Jenssegers\Agent\Agent;

class SetorantransferController extends Controller
{
    public function index(Request $request)
    {

        if (!empty($request->dari) && !empty($request->sampai)) {
            if (lockreport($request->dari) == "error") {
                return Redirect::back()->with(messageError('Data Tidak Ditemukan'));
            }
        }

        $user = \App\Models\User::findOrFail(auth()->user()->id);
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $start_date = config('global.start_date');
        $end_date = config('global.end_date');

        $baseQuery = DB::table('marketing_penjualan_transfer')
            ->select('marketing_penjualan_transfer.kode_transfer');

        $needsSalesmanJoin = !$user->hasRole($roles_access_all_cabang)
            || !empty($request->kode_cabang_search);

        if ($needsSalesmanJoin) {
            $baseQuery->join('salesman', 'marketing_penjualan_transfer.kode_salesman', '=', 'salesman.kode_salesman');
            if (!$user->hasRole($roles_access_all_cabang)) {
                if ($user->hasRole('regional sales manager')) {
                    $baseQuery->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
                        ->where('cabang.kode_regional', auth()->user()->kode_regional);
                } else {
                    $baseQuery->where('salesman.kode_cabang', auth()->user()->kode_cabang);
                }
            }
            if (!empty($request->kode_cabang_search)) {
                $baseQuery->where('salesman.kode_cabang', $request->kode_cabang_search);
            }
        }

        if (!empty($request->kode_salesman_search)) {
            $baseQuery->where('marketing_penjualan_transfer.kode_salesman', $request->kode_salesman_search);
        }

        if (!empty($request->nama_pelanggan_search)) {
            $baseQuery->join('pelanggan', 'marketing_penjualan_transfer.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
                ->where('pelanggan.nama_pelanggan', 'like', '%' . $request->nama_pelanggan_search . '%');
        }

        if ($request->filled('status')) {
            $baseQuery->where('marketing_penjualan_transfer.status', $request->status);
        }

        if ($request->status_setor === 'sudah') {
            $baseQuery->whereExists(function ($q) {
                $q->select(DB::raw(1))
                    ->from('keuangan_setoranpusat_transfer as kspt')
                    ->whereColumn('kspt.kode_transfer', 'marketing_penjualan_transfer.kode_transfer');
            });
        } elseif ($request->status_setor === 'belum') {
            $baseQuery->whereNotExists(function ($q) {
                $q->select(DB::raw(1))
                    ->from('keuangan_setoranpusat_transfer as kspt')
                    ->whereColumn('kspt.kode_transfer', 'marketing_penjualan_transfer.kode_transfer');
            });
        }

        if (!empty($request->dari) && !empty($request->sampai)) {
            $baseQuery->whereBetween('marketing_penjualan_transfer.tanggal', [$request->dari, $request->sampai]);
        } else {
            $baseQuery->whereBetween('marketing_penjualan_transfer.tanggal', [$start_date, $end_date]);
        }

        $transfer = $baseQuery
            ->orderBy('marketing_penjualan_transfer.tanggal', 'desc')
            ->orderBy('marketing_penjualan_transfer.kode_transfer', 'desc')
            ->simplePaginate(15)
            ->appends(request()->all());

        $pageIds = $transfer->getCollection()->pluck('kode_transfer')->toArray();
        if (!empty($pageIds)) {
            $trf = new Transfer();
            $rows = $trf->getTransfer(request: $request)
                ->whereIn('marketing_penjualan_transfer.kode_transfer', $pageIds)
                ->get()
                ->keyBy('kode_transfer');

            $ordered = collect($pageIds)->map(fn($id) => $rows->get($id))->filter()->values();
            $transfer->setCollection($ordered);
        }

        $data['transfer'] = $transfer;

        $cbg = new Cabang();
        $cabang = $cbg->getCabang();
        $data['cabang'] = $cabang;

        $agent = new Agent();
        if ($agent->isMobile()) {
            return view('keuangan.kasbesar.setorantransfer.index_mobile', $data);
        }

        return view('keuangan.kasbesar.setorantransfer.index', $data);
    }

    public function create($kode_transfer)
    {
        $kode_transfer = Crypt::decrypt($kode_transfer);
        $trf = new Transfer();
        $data['transfer'] = $trf->getTransfer(kode_transfer: $kode_transfer)->first();
        return view('keuangan.kasbesar.setorantransfer.create', $data);
    }


    public function store($kode_transfer, Request $request)
    {

        $request->validate([
            'tanggal' => 'required'
        ]);
        $kode_transfer = Crypt::decrypt($kode_transfer);
        $trf = new Transfer();
        $transfer = $trf->getTransfer(kode_transfer: $kode_transfer)->first();

        DB::beginTransaction();
        try {
            $cektutuplaporan = cektutupLaporan($request->tanggal, "penjualan");
            if ($cektutuplaporan > 0) {
                return Redirect::back()->with(messageError('Periode Laporan Sudah Ditutup'));
            }

            //Generate Kode setoran
            $lastsetoranpusat = Setoranpusat::select('kode_setoran')
                ->whereRaw('LEFT(kode_setoran,4)="SB' . date('y') . '"')
                ->orderBy('kode_setoran', 'desc')
                ->first();
            $last_kode_setoran = $lastsetoranpusat != null ?  $lastsetoranpusat->kode_setoran : '';
            $kode_setoran   = buatkode($last_kode_setoran, 'SB' . date('y'), 5);

            Setoranpusat::create([
                'kode_setoran' => $kode_setoran,
                'tanggal' => $request->tanggal,
                'kode_cabang' => $transfer->kode_cabang,
                'setoran_transfer' => $transfer->total,
                'keterangan' => 'SETOR TRANSFER PELANGGAN ' . $transfer->nama_pelanggan,
                'status' => $transfer->status,
                'omset_bulan' => $transfer->omset_bulan,
                'omset_tahun' => $transfer->omset_tahun
            ]);

            Setoranpusattransfer::create([
                'kode_setoran' => $kode_setoran,
                'kode_transfer' => $kode_transfer
            ]);

            //Cek Ledger Transfer
            $ledgertransfer = Ledgertransfer::where('kode_transfer', $kode_transfer)->first();
            if ($ledgertransfer) {
                Ledgersetoranpusat::create([
                    'no_bukti' => $ledgertransfer->no_bukti,
                    'kode_setoran' => $kode_setoran
                ]);
            }
            DB::commit();
            return Redirect::back()->with(messageSuccess('Data Berhasil Disimpan'));
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }


    public function destroy($kode_setoran)
    {
        $kode_setoran = Crypt::decrypt($kode_setoran);
        $setoranpusat = Setoranpusat::where('kode_setoran', $kode_setoran)->first();

        if (!$setoranpusat) {
            return Redirect::back()->with(messageError('Data Setoran Penjualan tidak ditemukan'));
        }

        DB::beginTransaction();
        try {
            $cektutuplaporan = cektutupLaporan($setoranpusat->tanggal, "penjualan");
            if ($cektutuplaporan > 0) {
                return Redirect::back()->with(messageError('Periode Laporan Sudah Ditutup'));
            }

            Setoranpusat::where('kode_setoran', $kode_setoran)->delete();

            DB::commit();
            return Redirect::back()->with(messageSuccess('Data Berhasil Dihapus'));
        } catch (\Exception $e) {
            //dd($e);
            DB::rollBack();
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }
}
