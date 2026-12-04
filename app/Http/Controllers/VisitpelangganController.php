<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Penjualan;
use App\Models\User;
use App\Models\Visitpelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class VisitpelangganController extends Controller
{

    public function index(Request $request)
    {

        $start_date = config('global.start_date');
        $end_date = config('global.end_date');
        $user = User::findorfail(auth()->user()->id);
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        if (!empty($request->dari) && !empty($request->sampai)) {
            if (lockreport($request->dari) == "error") {
                return Redirect::back()->with(messageError('Data Tidak Ditemukan'));
            }
        }

        $cbg = new Cabang();
        $data['cabang'] = $cbg->getCabang();


        $tanggal_column = $request->berdasarkan_tanggal == 'tanggal_faktur' ? 'marketing_penjualan.tanggal' : 'worksheetom_visitpelanggan.tanggal';

        // TAHAP 1: Ambil 15 kode_visit saja tanpa memindai 850rb+ baris marketing_penjualan di subquery pindahfaktur
        $baseQuery = DB::table('worksheetom_visitpelanggan')
            ->select('worksheetom_visitpelanggan.kode_visit');

        $needsPenjualan = $request->berdasarkan_tanggal == 'tanggal_faktur'
            || !empty($request->no_faktur_search)
            || !empty($request->kode_pelanggan_search)
            || !empty($request->nama_pelanggan_search)
            || !$user->hasRole($roles_access_all_cabang)
            || !empty($request->kode_cabang_search)
            || !empty($request->kode_salesman_search);

        if ($needsPenjualan) {
            $baseQuery->join('marketing_penjualan', 'worksheetom_visitpelanggan.no_faktur', '=', 'marketing_penjualan.no_faktur');
        }

        $needsPindahFaktur = !$user->hasRole($roles_access_all_cabang)
            || !empty($request->kode_cabang_search)
            || !empty($request->kode_salesman_search);

        if ($needsPindahFaktur) {
            $baseQuery->leftJoin(
                DB::raw("(
                    SELECT
                        mp.no_faktur,
                        IF(mf.salesbaru IS NULL, mp.kode_salesman, mf.salesbaru) AS kode_salesman_baru,
                        IF(mf.cabangbaru IS NULL, s.kode_cabang, mf.cabangbaru) AS kode_cabang_baru
                    FROM marketing_penjualan mp
                    INNER JOIN salesman s ON mp.kode_salesman = s.kode_salesman
                    LEFT JOIN (
                        SELECT
                            no_faktur,
                            kode_salesman_baru AS salesbaru,
                            s2.kode_cabang AS cabangbaru
                        FROM marketing_penjualan_movefaktur
                        INNER JOIN salesman s2 ON marketing_penjualan_movefaktur.kode_salesman_baru = s2.kode_salesman
                        WHERE id IN (SELECT MAX(id) FROM marketing_penjualan_movefaktur GROUP BY no_faktur)
                    ) mf ON mp.no_faktur = mf.no_faktur
                ) pindahfaktur"),
                fn($join) => $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur')
            );
            $baseQuery->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');

            if (!$user->hasRole($roles_access_all_cabang)) {
                if ($user->hasRole('regional sales manager')) {
                    $baseQuery->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
                        ->where('cabang.kode_regional', auth()->user()->kode_regional);
                } else {
                    $baseQuery->where('kode_cabang_baru', auth()->user()->kode_cabang);
                }
            }

            if (!empty($request->kode_cabang_search)) {
                $baseQuery->where('kode_cabang_baru', $request->kode_cabang_search);
            }

            if (!empty($request->kode_salesman_search)) {
                $baseQuery->where('kode_salesman_baru', $request->kode_salesman_search);
            }
        }

        if (!empty($request->dari) && !empty($request->sampai)) {
            $baseQuery->whereBetween($tanggal_column, [$request->dari, $request->sampai]);
        } else {
            $baseQuery->whereBetween($tanggal_column, [$start_date, $end_date]);
        }

        if (!empty($request->no_faktur_search)) {
            $baseQuery->where('marketing_penjualan.no_faktur', $request->no_faktur_search);
        }

        if (!empty($request->kode_pelanggan_search)) {
            $baseQuery->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan_search);
        }

        if (!empty($request->nama_pelanggan_search)) {
            $baseQuery->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
                ->where('pelanggan.nama_pelanggan', 'like', '%' . $request->nama_pelanggan_search . '%');
        }

        $visit = $baseQuery
            ->orderBy('worksheetom_visitpelanggan.tanggal', 'desc')
            ->paginate(15)
            ->appends($request->all());

        // TAHAP 2: Ambil detail lengkap + pindahfaktur HANYA untuk 15 kode_visit pada halaman aktif
        $pageIds = $visit->getCollection()->pluck('kode_visit')->toArray();
        if (!empty($pageIds)) {
            $rows = Visitpelanggan::select(
                'worksheetom_visitpelanggan.*',
                'nama_pelanggan',
                'nama_salesman',
                'salesman.kode_cabang',
                'marketing_penjualan.tanggal as tanggal_faktur',
                'marketing_penjualan.jenis_transaksi',
                'marketing_penjualan.potongan',
                'marketing_penjualan.potongan_istimewa',
                DB::raw('(SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn as total_netto')
            )
                ->join('marketing_penjualan', 'worksheetom_visitpelanggan.no_faktur', '=', 'marketing_penjualan.no_faktur')
                ->leftJoin(
                    DB::raw("(
                        SELECT
                            marketing_penjualan.no_faktur,
                            IF(salesbaru IS NULL, marketing_penjualan.kode_salesman, salesbaru) AS kode_salesman_baru,
                            IF(cabangbaru IS NULL, salesman.kode_cabang, cabangbaru) AS kode_cabang_baru
                        FROM marketing_penjualan
                        INNER JOIN salesman ON marketing_penjualan.kode_salesman = salesman.kode_salesman
                        LEFT JOIN (
                            SELECT
                                no_faktur,
                                marketing_penjualan_movefaktur.kode_salesman_baru AS salesbaru,
                                salesman.kode_cabang AS cabangbaru
                            FROM marketing_penjualan_movefaktur
                            INNER JOIN salesman ON marketing_penjualan_movefaktur.kode_salesman_baru = salesman.kode_salesman
                            WHERE id IN (SELECT MAX(id) FROM marketing_penjualan_movefaktur GROUP BY no_faktur)
                        ) movefaktur ON marketing_penjualan.no_faktur = movefaktur.no_faktur
                        WHERE marketing_penjualan.no_faktur IN (SELECT no_faktur FROM worksheetom_visitpelanggan WHERE kode_visit IN (" . implode(',', array_map(fn($v) => DB::getPdo()->quote($v), $pageIds)) . "))
                    ) pindahfaktur"),
                    fn($join) => $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur')
                )
                ->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
                ->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman')
                ->whereIn('worksheetom_visitpelanggan.kode_visit', $pageIds)
                ->get()
                ->keyBy('kode_visit');

            $ordered = collect($pageIds)->map(fn($id) => $rows->get($id))->filter()->values();
            $visit->setCollection($ordered);
        }

        $data['visit'] = $visit;

        return view('worksheetom.visitpelanggan.index', $data);
    }
    public function create($no_faktur)
    {
        $no_faktur = Crypt::decrypt($no_faktur);
        $penjualan = new Penjualan();
        $data['faktur'] = $penjualan->getFaktur($no_faktur);
        return view('worksheetom.visitpelanggan.create', $data);
    }

    public function store(Request $request, $no_faktur)
    {

        $no_faktur = Crypt::decrypt($no_faktur);
        $penjualan = new Penjualan();
        $faktur = $penjualan->getFaktur($no_faktur);


        $request->validate([
            'tanggal' => 'required',
            'jenis_kunjungan' => 'required|in:OTD,OTS',
            'hasil_konfirmasi' => 'required',
            'note' => 'required',
            'saran' => 'required',
            'act_om' => 'required',
        ]);

        if ($request->jenis_kunjungan == 'OTS') {
            $visitDate = strtotime($request->tanggal);
            $firstDayOfCurrentMonth = date('Y-m-01', $visitDate);
            $prevMonthDate = strtotime('-1 month', strtotime($firstDayOfCurrentMonth));
            $prevMonth = date('m', $prevMonthDate);
            $prevYear = date('Y', $prevMonthDate);

            $existsOTS = Visitpelanggan::join('marketing_penjualan', 'worksheetom_visitpelanggan.no_faktur', '=', 'marketing_penjualan.no_faktur')
                ->where('marketing_penjualan.kode_pelanggan', $faktur->kode_pelanggan)
                ->where('worksheetom_visitpelanggan.jenis_kunjungan', 'OTS')
                ->whereYear('worksheetom_visitpelanggan.tanggal', $prevYear)
                ->whereMonth('worksheetom_visitpelanggan.tanggal', $prevMonth)
                ->exists();

            if ($existsOTS) {
                return Redirect::back()->with(messageError('Tidak bisa melakukan OTS kembali pada pelanggan tersebut karena sudah dikunjungi secara OTS pada bulan sebelumnya.'));
            }
        }

        $lastvisit = Visitpelanggan::select('kode_visit')
            ->join('marketing_penjualan', 'worksheetom_visitpelanggan.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->where('salesman.kode_cabang', $faktur->kode_cabang)
            ->whereRaw('YEAR(worksheetom_visitpelanggan.tanggal) = "' . date('Y', strtotime($request->tanggal)) . '"')
            ->orderBy('kode_visit', 'desc')->first();

        $last_kode_visit = $lastvisit != null ? $lastvisit->kode_visit : '';
        $kode_visit = buatkode($last_kode_visit, 'VST' . $faktur->kode_cabang . substr(date('Y', strtotime($request->tanggal)), 2, 2), 5);
        try {
            Visitpelanggan::create([
                'kode_visit' => $kode_visit,
                'no_faktur' => $no_faktur,
                'tanggal' => $request->tanggal,
                'jenis_kunjungan' => $request->jenis_kunjungan,
                'hasil_konfirmasi' => $request->hasil_konfirmasi,
                'note' => $request->note,
                'saran' => $request->saran,
                'act_om' => $request->act_om,
            ]);
            return Redirect::back()->with(messageSuccess('Visit pelanggan berhasil ditambahkan'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }


    public function edit($kode_visit)
    {
        $kode_visit = Crypt::decrypt($kode_visit);
        $visit = Visitpelanggan::where('kode_visit', $kode_visit)->first();
        $penjualan = new Penjualan();
        $data['faktur'] = $penjualan->getFaktur($visit->no_faktur);
        $data['visit'] = $visit;
        return view('worksheetom.visitpelanggan.edit', $data);
    }


    public function update(Request $request, $kode_visit)
    {
        $kode_visit = Crypt::decrypt($kode_visit);
        $request->validate([
            'tanggal' => 'required',
            'jenis_kunjungan' => 'required|in:OTD,OTS',
            'hasil_konfirmasi' => 'required',
            'note' => 'required',
            'saran' => 'required',
            'act_om' => 'required',
        ]);

        $visit = Visitpelanggan::where('kode_visit', $kode_visit)->first();
        if (!$visit) {
            return Redirect::back()->with(messageError('Data Visit tidak ditemukan.'));
        }
        $penjualan = new Penjualan();
        $faktur = $penjualan->getFaktur($visit->no_faktur);

        if ($request->jenis_kunjungan == 'OTS') {
            $visitDate = strtotime($request->tanggal);
            $firstDayOfCurrentMonth = date('Y-m-01', $visitDate);
            $prevMonthDate = strtotime('-1 month', strtotime($firstDayOfCurrentMonth));
            $prevMonth = date('m', $prevMonthDate);
            $prevYear = date('Y', $prevMonthDate);

            $existsOTS = Visitpelanggan::join('marketing_penjualan', 'worksheetom_visitpelanggan.no_faktur', '=', 'marketing_penjualan.no_faktur')
                ->where('marketing_penjualan.kode_pelanggan', $faktur->kode_pelanggan)
                ->where('worksheetom_visitpelanggan.jenis_kunjungan', 'OTS')
                ->where('worksheetom_visitpelanggan.kode_visit', '!=', $kode_visit)
                ->whereYear('worksheetom_visitpelanggan.tanggal', $prevYear)
                ->whereMonth('worksheetom_visitpelanggan.tanggal', $prevMonth)
                ->exists();

            if ($existsOTS) {
                return Redirect::back()->with(messageError('Tidak bisa melakukan OTS kembali pada pelanggan tersebut karena sudah dikunjungi secara OTS pada bulan sebelumnya.'));
            }
        }
        try {
            Visitpelanggan::where('kode_visit', $kode_visit)->update([
                'tanggal' => $request->tanggal,
                'jenis_kunjungan' => $request->jenis_kunjungan,
                'hasil_konfirmasi' => $request->hasil_konfirmasi,
                'note' => $request->note,
                'saran' => $request->saran,
                'act_om' => $request->act_om,
            ]);
            return Redirect::back()->with(messageSuccess('Visit pelanggan berhasil diupdate'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }

    public function show($kode_visit)
    {
        $kode_visit = Crypt::decrypt($kode_visit);
        $visit = Visitpelanggan::where('kode_visit', $kode_visit)->first();
        $penjualan = new Penjualan();
        $data['faktur'] = $penjualan->getFaktur($visit->no_faktur);
        $data['visit'] = $visit;
        return view('worksheetom.visitpelanggan.show', $data);
    }

    public function destroy($kode_visit)
    {
        $kode_visit = Crypt::decrypt($kode_visit);
        try {
            Visitpelanggan::where('kode_visit', $kode_visit)->delete();
            return Redirect::back()->with(messageSuccess('Visit pelanggan berhasil dihapus'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }

    public function cetak(Request $request)
    {

        $start_date = config('global.start_date');
        $end_date = config('global.end_date');
        $user = User::findorfail(auth()->user()->id);
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        if (!empty($request->dari) && !empty($request->sampai)) {
            if (lockreport($request->dari) == "error") {
                return Redirect::back()->with(messageError('Data Tidak Ditemukan'));
            }
        }

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $query = Visitpelanggan::query();
        $query->select(
            'worksheetom_visitpelanggan.*',
            'marketing_penjualan.kode_pelanggan',
            'nama_pelanggan',
            'alamat_pelanggan',
            'nama_salesman',
            'marketing_penjualan.tanggal as tanggal_faktur',
            'marketing_penjualan.jenis_transaksi',
            'marketing_penjualan.potongan',
            'marketing_penjualan.potongan_istimewa',
            DB::raw('(SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn as total_netto'),
        );
        $query->join('marketing_penjualan', 'worksheetom_visitpelanggan.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $query->leftJoin(
            DB::raw("(
                SELECT
                    marketing_penjualan.no_faktur,
                    IF( salesbaru IS NULL, marketing_penjualan.kode_salesman, salesbaru ) AS kode_salesman_baru,
                    IF( cabangbaru IS NULL, salesman.kode_cabang, cabangbaru ) AS kode_cabang_baru
                FROM
                    marketing_penjualan
                INNER JOIN salesman ON marketing_penjualan.kode_salesman = salesman.kode_salesman
                LEFT JOIN (
                SELECT
                    no_faktur,
                    marketing_penjualan_movefaktur.kode_salesman_baru AS salesbaru,
                    salesman.kode_cabang AS cabangbaru
                FROM
                    marketing_penjualan_movefaktur
                    INNER JOIN salesman ON marketing_penjualan_movefaktur.kode_salesman_baru = salesman.kode_salesman
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur)
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $query->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $query->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');
        $query->orderBy('worksheetom_visitpelanggan.tanggal', 'desc');
        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $query->where('cabang.kode_regional', auth()->user()->kode_regional);
            } else {
                $query->where('kode_cabang_baru', auth()->user()->kode_cabang);
            }
        }

        $tanggal_column = $request->berdasarkan_tanggal == 'tanggal_faktur' ? 'marketing_penjualan.tanggal' : 'worksheetom_visitpelanggan.tanggal';

        if (!empty($request->dari) && !empty($request->sampai)) {
            $query->whereBetween($tanggal_column, [$request->dari, $request->sampai]);
        } else {
            $query->whereBetween($tanggal_column, [$start_date, $end_date]);
        }

        if (!empty($request->no_faktur)) {
            $query->where('marketing_penjualan.no_faktur', $request->no_faktur);
        }

        if (!empty($request->kode_cabang)) {
            $query->where('kode_cabang_baru', $request->kode_cabang);
        }

        if (!empty($request->kode_salesman)) {
            $query->where('kode_salesman_baru', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $query->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }


        if (!empty($request->nama_pelanggan)) {
            $query->where('nama_pelanggan', 'like', '%' . $request->nama_pelanggan . '%');
        }
        $visit = $query->get();
        $data['visit'] = $visit;

        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;

        if (isset($_GET['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "hasil-export.xls"
            header("Content-Disposition: attachment; filename=Data Visit Pelanggan $request->dari-$request->sampai.xls");
        }
        return view('worksheetom.visitpelanggan.cetak', $data);
    }
}
