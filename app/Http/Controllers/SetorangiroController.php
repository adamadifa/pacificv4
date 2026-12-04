<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Giro;
use App\Models\Ledgergiro;
use App\Models\Ledgersetoranpusat;
use App\Models\Setoranpusat;
use App\Models\Setoranpusatgiro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Jenssegers\Agent\Agent;

class SetorangiroController extends Controller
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

        $baseQuery = DB::table('marketing_penjualan_giro')
            ->select('marketing_penjualan_giro.kode_giro');

        $needsSalesmanJoin = !$user->hasRole($roles_access_all_cabang)
            || !empty($request->kode_cabang_search);

        if ($needsSalesmanJoin) {
            $baseQuery->join('salesman', 'marketing_penjualan_giro.kode_salesman', '=', 'salesman.kode_salesman');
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
            $baseQuery->where('marketing_penjualan_giro.kode_salesman', $request->kode_salesman_search);
        }

        if (!empty($request->nama_pelanggan_search)) {
            $baseQuery->join('pelanggan', 'marketing_penjualan_giro.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
                ->where('pelanggan.nama_pelanggan', 'like', '%' . $request->nama_pelanggan_search . '%');
        }

        if (!empty($request->no_giro)) {
            $baseQuery->where('marketing_penjualan_giro.no_giro', $request->no_giro);
        }

        if ($request->filled('status')) {
            $baseQuery->where('marketing_penjualan_giro.status', $request->status);
        }

        if ($request->status_setor === 'sudah') {
            $baseQuery->whereExists(function ($q) {
                $q->select(DB::raw(1))
                    ->from('keuangan_setoranpusat_giro as kspg')
                    ->whereColumn('kspg.kode_giro', 'marketing_penjualan_giro.kode_giro');
            });
        } elseif ($request->status_setor === 'belum') {
            $baseQuery->whereNotExists(function ($q) {
                $q->select(DB::raw(1))
                    ->from('keuangan_setoranpusat_giro as kspg')
                    ->whereColumn('kspg.kode_giro', 'marketing_penjualan_giro.kode_giro');
            });
        }

        if (!empty($request->dari) && !empty($request->sampai)) {
            $baseQuery->whereBetween('marketing_penjualan_giro.tanggal', [$request->dari, $request->sampai]);
        } else {
            $baseQuery->whereBetween('marketing_penjualan_giro.tanggal', [$start_date, $end_date]);
        }

        $giro = $baseQuery
            ->orderBy('marketing_penjualan_giro.tanggal', 'desc')
            ->orderBy('marketing_penjualan_giro.kode_giro', 'desc')
            ->simplePaginate(15)
            ->appends(request()->all());

        $pageIds = $giro->getCollection()->pluck('kode_giro')->toArray();
        if (!empty($pageIds)) {
            $gr = new Giro();
            $rows = $gr->getGiro(request: $request)
                ->whereIn('marketing_penjualan_giro.kode_giro', $pageIds)
                ->get()
                ->keyBy('kode_giro');

            $ordered = collect($pageIds)->map(fn($id) => $rows->get($id))->filter()->values();
            $giro->setCollection($ordered);
        }

        $data['giro'] = $giro;

        $cbg = new Cabang();
        $cabang = $cbg->getCabang();
        $data['cabang'] = $cabang;

        $agent = new Agent();
        if ($agent->isMobile()) {
            return view('keuangan.kasbesar.setorangiro.index_mobile', $data);
        }

        return view('keuangan.kasbesar.setorangiro.index', $data);
    }


    public function create($kode_giro)
    {
        $kode_giro = Crypt::decrypt($kode_giro);
        $gr = new Giro();
        $data['giro'] = $gr->getGiro(kode_giro: $kode_giro)->first();
        return view('keuangan.kasbesar.setorangiro.create', $data);
    }


    public function store($kode_giro, Request $request)
    {

        $request->validate([
            'tanggal' => 'required'
        ]);
        $kode_giro = Crypt::decrypt($kode_giro);
        $gr = new Giro();
        $giro = $gr->getGiro(kode_giro: $kode_giro)->first();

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
                'kode_cabang' => $giro->kode_cabang,
                'setoran_giro' => $giro->total,
                'keterangan' => 'SETOR GIRO PELANGGAN ' . $giro->nama_pelanggan,
                'status' => $giro->status,
                'omset_bulan' => $giro->omset_bulan,
                'omset_tahun' => $giro->omset_tahun
            ]);

            Setoranpusatgiro::create([
                'kode_setoran' => $kode_setoran,
                'kode_giro' => $kode_giro
            ]);

            //Cek Ledger Transfer
            $ledgergiro = Ledgergiro::where('kode_giro', $kode_giro)->first();
            if ($ledgergiro) {
                Ledgersetoranpusat::create([
                    'no_bukti' => $ledgergiro->no_bukti,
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
