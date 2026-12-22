<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Pelanggan;
use App\Models\Salesman;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResetlimitkreditController extends Controller
{
    public function index(Request $request)
    {
        $user = User::findOrFail(auth()->user()->id);
        $roles_access_all_cabang = config('global.roles_access_all_cabang');

        $bulan = (int) ($request->bulan ?: date('n'));
        $tahun = (int) ($request->tahun ?: date('Y'));
        if ($bulan < 1 || $bulan > 12) {
            $bulan = (int) date('n');
        }

        // 6 bulan terakhir sebelum bulan reset yang dipilih
        $targetDate = Carbon::createFromDate($tahun, $bulan, 1)->startOfDay();
        $startDateObj = $targetDate->copy()->subMonths(6)->startOfMonth();
        $endDateObj = $targetDate->copy()->subMonth()->endOfMonth();

        $startDate = $startDateObj->format('Y-m-d');
        $endDate = $endDateObj->format('Y-m-d');

        $namaBulanShort = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $namaBulanFull = config('global.nama_bulan', [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ]);

        $months = [];
        $monthSelects = [];
        $monthCols = [];
        for ($i = 0; $i < 6; $i++) {
            $dt = $startDateObj->copy()->addMonths($i);
            $m = (int) $dt->format('n');
            $y = (int) $dt->format('Y');
            $col = 'm_' . ($i + 1);
            $months[] = [
                'm' => $m,
                'y' => $y,
                'col' => $col,
                'label' => ($namaBulanShort[$m] ?? $dt->format('M')) . ' ' . $y,
            ];
            $monthCols[] = "COALESCE(omset.{$col}, 0)";
            $monthSelects[] = DB::raw(
                "SUM(CASE WHEN YEAR(mp.tanggal) = {$y} AND MONTH(mp.tanggal) = {$m} " .
                "THEN (COALESCE(dp.bruto, 0) - mp.potongan - mp.penyesuaian + mp.ppn) ELSE 0 END) as {$col}"
            );
        }

        $hasFilter = !empty($request->kode_cabang);

        $cbg = new Cabang();
        $cabang = $cbg->getCabang();

        $periodeLabel = ($namaBulanFull[$startDateObj->month] ?? $startDateObj->format('F')) . ' ' . $startDateObj->year
            . ' s/d '
            . ($namaBulanFull[$endDateObj->month] ?? $endDateObj->format('F')) . ' ' . $endDateObj->year;
        $bulanResetLabel = ($namaBulanFull[$bulan] ?? $targetDate->format('F')) . ' ' . $tahun;

        if (!$hasFilter) {
            return view('v2.marketing.resetlimitkredit.index', [
                'pelanggan' => collect(),
                'hasFilter' => false,
                'months' => $months,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'namaBulanFull' => $namaBulanFull,
                'periodeLabel' => $periodeLabel,
                'bulanResetLabel' => $bulanResetLabel,
                'cabang' => $cabang,
                'salesman' => collect(),
                'start_year' => config('global.start_year', 2020),
            ]);
        }

        // Subquery bruto per faktur dalam periode 6 bulan
        $subDetail = DB::table('marketing_penjualan_detail as mpd')
            ->join('marketing_penjualan as mp2', 'mpd.no_faktur', '=', 'mp2.no_faktur')
            ->whereBetween('mp2.tanggal', [$startDate, $endDate])
            ->where('mp2.status_batal', 0)
            ->where('mp2.status_sampel', 0)
            ->select('mpd.no_faktur', DB::raw('SUM(mpd.subtotal) as bruto'))
            ->groupBy('mpd.no_faktur');

        // Subquery omset netto per pelanggan per bulan (6 bulan)
        $subOmset = DB::table('marketing_penjualan as mp')
            ->leftJoinSub($subDetail, 'dp', function ($join) {
                $join->on('mp.no_faktur', '=', 'dp.no_faktur');
            })
            ->whereBetween('mp.tanggal', [$startDate, $endDate])
            ->where('mp.status_batal', 0)
            ->where('mp.status_sampel', 0)
            ->select('mp.kode_pelanggan', ...$monthSelects)
            ->groupBy('mp.kode_pelanggan');

        $avgSql = '(' . implode(' + ', $monthCols) . ') / 6';
        $anomaliParts = array_map(fn($c) => "IF({$c} <= (({$avgSql}) * 0.2), 1, 0)", $monthCols);
        $anomaliSql = implode(' + ', $anomaliParts);

        $query = Pelanggan::query()
            ->select(
                'pelanggan.kode_pelanggan',
                'pelanggan.nama_pelanggan',
                'pelanggan.limit_pelanggan',
                'pelanggan.kode_cabang',
                'cabang.nama_cabang',
                'salesman.kode_salesman',
                'salesman.nama_salesman',
                'marketing_klasifikasi_outlet.klasifikasi',
                DB::raw('COALESCE(omset.m_1, 0) as m_1'),
                DB::raw('COALESCE(omset.m_2, 0) as m_2'),
                DB::raw('COALESCE(omset.m_3, 0) as m_3'),
                DB::raw('COALESCE(omset.m_4, 0) as m_4'),
                DB::raw('COALESCE(omset.m_5, 0) as m_5'),
                DB::raw('COALESCE(omset.m_6, 0) as m_6'),
                DB::raw("({$avgSql}) as rata_rata"),
                DB::raw("({$anomaliSql}) as jumlah_anomali")
            )
            ->join('salesman', 'pelanggan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'pelanggan.kode_cabang', '=', 'cabang.kode_cabang')
            ->leftJoin('marketing_klasifikasi_outlet', 'pelanggan.kode_klasifikasi', '=', 'marketing_klasifikasi_outlet.kode_klasifikasi')
            ->leftJoinSub($subOmset, 'omset', function ($join) {
                $join->on('pelanggan.kode_pelanggan', '=', 'omset.kode_pelanggan');
            })
            ->where('pelanggan.limit_pelanggan', '>', 0)
            ->where('pelanggan.status_aktif_pelanggan', '1');

        // Scope akses cabang
        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $query->where('cabang.kode_regional', $user->kode_regional);
            } else {
                $query->where('pelanggan.kode_cabang', $user->kode_cabang);
            }
        }

        if (!empty($request->kode_cabang)) {
            $query->where('pelanggan.kode_cabang', $request->kode_cabang);
        }

        if (!empty($request->kode_salesman)) {
            $query->where('pelanggan.kode_salesman', $request->kode_salesman);
        }

        if (!empty($request->nama_pelanggan)) {
            $search = $request->nama_pelanggan;
            $query->where(function ($q) use ($search) {
                $q->where('pelanggan.nama_pelanggan', 'like', "%{$search}%")
                    ->orWhere('pelanggan.kode_pelanggan', 'like', "%{$search}%");
            });
        }

        if ($request->filter_anomali === 'ada') {
            $query->whereRaw("({$anomaliSql}) >= 1");
        } elseif ($request->filter_anomali === 'tidak') {
            $query->whereRaw("({$anomaliSql}) = 0");
        }

        $query->orderByDesc('jumlah_anomali')
            ->orderBy('pelanggan.nama_pelanggan', 'asc');

        $pelanggan = $query->paginate(25)->withQueryString();

        $salesmanQuery = Salesman::where('status_aktif_salesman', 1)
            ->where('kode_cabang', $request->kode_cabang)
            ->orderBy('nama_salesman');
        $salesman = $salesmanQuery->get();

        return view('v2.marketing.resetlimitkredit.index', [
            'pelanggan' => $pelanggan,
            'hasFilter' => true,
            'months' => $months,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'namaBulanFull' => $namaBulanFull,
            'periodeLabel' => $periodeLabel,
            'bulanResetLabel' => $bulanResetLabel,
            'cabang' => $cabang,
            'salesman' => $salesman,
            'start_year' => config('global.start_year', 2020),
        ]);
    }
}
