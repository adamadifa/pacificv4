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
        $txCols = [];
        for ($i = 0; $i < 6; $i++) {
            $dt = $startDateObj->copy()->addMonths($i);
            $m = (int) $dt->format('n');
            $y = (int) $dt->format('Y');
            $col = 'm_' . ($i + 1);
            $txCol = 'tx_' . ($i + 1);
            $months[] = [
                'm' => $m,
                'y' => $y,
                'col' => $col,
                'label' => ($namaBulanShort[$m] ?? $dt->format('M')) . ' ' . $y,
            ];
            $monthCols[] = "COALESCE(omset.{$col}, 0)";
            $txCols[] = "COALESCE(omset.{$txCol}, 0)";
            $monthSelects[] = DB::raw(
                "SUM(CASE WHEN YEAR(mp.tanggal) = {$y} AND MONTH(mp.tanggal) = {$m} " .
                "THEN (COALESCE(dp.bruto, 0) - mp.potongan - mp.penyesuaian + mp.ppn) ELSE 0 END) as {$col}"
            );
            $monthSelects[] = DB::raw(
                "MAX(CASE WHEN YEAR(mp.tanggal) = {$y} AND MONTH(mp.tanggal) = {$m} THEN 1 ELSE 0 END) as {$txCol}"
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

        $pembagiSql = '(' . implode(' + ', $txCols) . ')';
        $avgSql = "IF({$pembagiSql} > 0, (" . implode(' + ', $monthCols) . ") / {$pembagiSql}, 0)";
        $anomaliParts = array_map(fn($c) => "IF({$c} <= (({$avgSql}) * 0.2), 1, 0)", $monthCols);
        $anomaliSql = implode(' + ', $anomaliParts);

        $nonAnomaliSumParts = [];
        $nonAnomaliCntParts = [];
        for ($i = 0; $i < 6; $i++) {
            $mCol = $monthCols[$i];
            $tCol = $txCols[$i];
            $nonAnomaliSumParts[] = "IF({$tCol} = 1 AND {$mCol} > (({$avgSql}) * 0.2), {$mCol}, 0)";
            $nonAnomaliCntParts[] = "IF({$tCol} = 1 AND {$mCol} > (({$avgSql}) * 0.2), 1, 0)";
        }
        $nonAnomaliSumSql = '(' . implode(' + ', $nonAnomaliSumParts) . ')';
        $nonAnomaliCntSql = '(' . implode(' + ', $nonAnomaliCntParts) . ')';
        $avgNonAnomaliSql = "IF({$nonAnomaliCntSql} > 0, {$nonAnomaliSumSql} / {$nonAnomaliCntSql}, 0)";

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
                DB::raw("({$anomaliSql}) as jumlah_anomali"),
                DB::raw("({$avgNonAnomaliSql}) as rata_rata_non_anomali")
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

        // Hitung jumlah faktur belum lunas & usia piutang hanya untuk pelanggan pada halaman aktif
        $kodePelanggans = $pelanggan->pluck('kode_pelanggan')->filter()->values()->toArray();
        $unpaidMap = collect();
        $lastPaidMap = collect();

        if (!empty($kodePelanggans)) {
            $subBruto = DB::table('marketing_penjualan_detail as mpd')
                ->join('marketing_penjualan as mp', 'mpd.no_faktur', '=', 'mp.no_faktur')
                ->whereIn('mp.kode_pelanggan', $kodePelanggans)
                ->where('mp.status_batal', 0)
                ->select('mpd.no_faktur', DB::raw('SUM(mpd.subtotal) as total_bruto'))
                ->groupBy('mpd.no_faktur');

            $subRetur = DB::table('marketing_retur_detail as mrd')
                ->join('marketing_retur as mr', 'mrd.no_retur', '=', 'mr.no_retur')
                ->join('marketing_penjualan as mp', 'mr.no_faktur', '=', 'mp.no_faktur')
                ->whereIn('mp.kode_pelanggan', $kodePelanggans)
                ->where('mp.status_batal', 0)
                ->where('mr.jenis_retur', 'PF')
                ->select('mr.no_faktur', DB::raw('SUM(mrd.subtotal) as total_retur'))
                ->groupBy('mr.no_faktur');

            $subBayar = DB::table('marketing_penjualan_historibayar as mph')
                ->join('marketing_penjualan as mp', 'mph.no_faktur', '=', 'mp.no_faktur')
                ->whereIn('mp.kode_pelanggan', $kodePelanggans)
                ->where('mp.status_batal', 0)
                ->select('mph.no_faktur', DB::raw('SUM(mph.jumlah) as total_pembayaran'))
                ->groupBy('mph.no_faktur');

            $unpaidMap = DB::table('marketing_penjualan as mp')
                ->leftJoinSub($subBruto, 'bruto', 'mp.no_faktur', '=', 'bruto.no_faktur')
                ->leftJoinSub($subRetur, 'retur', 'mp.no_faktur', '=', 'retur.no_faktur')
                ->leftJoinSub($subBayar, 'pembayaran', 'mp.no_faktur', '=', 'pembayaran.no_faktur')
                ->whereIn('mp.kode_pelanggan', $kodePelanggans)
                ->where('mp.status_batal', 0)
                ->whereRaw('(COALESCE(bruto.total_bruto, 0) - COALESCE(retur.total_retur, 0) - COALESCE(mp.potongan, 0) - COALESCE(mp.potongan_istimewa, 0) - COALESCE(mp.penyesuaian, 0) + COALESCE(mp.ppn, 0) - COALESCE(pembayaran.total_pembayaran, 0)) > 0')
                ->select(
                    'mp.kode_pelanggan',
                    DB::raw('COUNT(*) as jml'),
                    DB::raw('MIN(mp.tanggal) as oldest_unpaid_date')
                )
                ->groupBy('mp.kode_pelanggan')
                ->get()
                ->keyBy('kode_pelanggan');

            $paidKodePelanggans = array_values(array_diff($kodePelanggans, $unpaidMap->keys()->toArray()));
            if (!empty($paidKodePelanggans)) {
                $rankedLast = DB::table('marketing_penjualan')
                    ->whereIn('kode_pelanggan', $paidKodePelanggans)
                    ->where('status_batal', 0)
                    ->select(
                        'kode_pelanggan',
                        'no_faktur',
                        'tanggal',
                        'tanggal_pelunasan',
                        DB::raw('ROW_NUMBER() OVER (PARTITION BY kode_pelanggan ORDER BY tanggal DESC, created_at DESC) as rn')
                    );

                $lastPaidMap = DB::query()
                    ->fromSub($rankedLast, 'lp')
                    ->leftJoin('marketing_penjualan_historibayar as mph', 'lp.no_faktur', '=', 'mph.no_faktur')
                    ->where('lp.rn', 1)
                    ->select(
                        'lp.kode_pelanggan',
                        'lp.no_faktur',
                        'lp.tanggal',
                        'lp.tanggal_pelunasan',
                        DB::raw('MAX(mph.tanggal) as last_payment_date')
                    )
                    ->groupBy('lp.kode_pelanggan', 'lp.no_faktur', 'lp.tanggal', 'lp.tanggal_pelunasan')
                    ->get()
                    ->keyBy('kode_pelanggan');
            }
        }

        $today = Carbon::today();
        $pelanggan->getCollection()->transform(function ($row) use ($unpaidMap, $lastPaidMap, $today) {
            $unpaid = $unpaidMap->get($row->kode_pelanggan);
            $row->jml_faktur_belum_lunas = $unpaid ? (int) $unpaid->jml : 0;

            $usiaHari = null;
            $sumberUsia = null;
            if ($row->jml_faktur_belum_lunas > 0 && !empty($unpaid->oldest_unpaid_date)) {
                $diff = Carbon::parse($unpaid->oldest_unpaid_date)->startOfDay()->diffInDays($today, false);
                $usiaHari = max(0, (int) $diff);
                $sumberUsia = 'Belum Lunas (Faktur terlama: ' . date('d-m-Y', strtotime($unpaid->oldest_unpaid_date)) . ')';
            } else {
                $lastPaid = $lastPaidMap->get($row->kode_pelanggan);
                if ($lastPaid && !empty($lastPaid->tanggal)) {
                    $tglLunas = $lastPaid->last_payment_date ?: ($lastPaid->tanggal_pelunasan ?: $lastPaid->tanggal);
                    $diff = Carbon::parse($lastPaid->tanggal)->startOfDay()->diffInDays(Carbon::parse($tglLunas)->startOfDay(), false);
                    $usiaHari = max(0, (int) $diff);
                    $sumberUsia = 'Lunas (Faktur ' . $lastPaid->no_faktur . ': ' . date('d-m-Y', strtotime($lastPaid->tanggal)) . ' s/d ' . date('d-m-Y', strtotime($tglLunas)) . ')';
                }
            }

            $row->usia_piutang_hari = $usiaHari;
            $row->usia_piutang_info = $sumberUsia;
            if ($usiaHari === null) {
                $row->kategori_piutang = null;
                $row->kategori_piutang_level = null;
            } elseif ($usiaHari <= 17) {
                $row->kategori_piutang = '<= 17 Hari';
                $row->kategori_piutang_level = 'low';
            } elseif ($usiaHari <= 35) {
                $row->kategori_piutang = '18 - 35 Hari';
                $row->kategori_piutang_level = 'medium';
            } else {
                $row->kategori_piutang = '> 35 Hari';
                $row->kategori_piutang_level = 'high';
            }

            // Hitung % kenaikan & limit baru berdasarkan rata-rata non-anomali + kategori usia piutang
            $avgNonAnomali = (float) ($row->rata_rata_non_anomali ?? 0);
            $persenKenaikan = 0;
            $limitBaru = 0;

            if ($row->kategori_piutang_level === 'high' || $row->kategori_piutang_level === null || $avgNonAnomali <= 0) {
                $persenKenaikan = 0;
                $limitBaru = 0;
            } else {
                $isLow = $row->kategori_piutang_level === 'low';
                $juta = $avgNonAnomali / 1000000;

                if ($juta <= 10) {
                    $persenKenaikan = $isLow ? 50 : 35;
                } elseif ($juta <= 25) {
                    $persenKenaikan = $isLow ? 40 : 25;
                } elseif ($juta <= 50) {
                    $persenKenaikan = $isLow ? 30 : 20;
                } elseif ($juta <= 75) {
                    $persenKenaikan = $isLow ? 25 : 15;
                } elseif ($juta <= 100) {
                    $persenKenaikan = $isLow ? 20 : 10;
                } elseif ($juta <= 200) {
                    $persenKenaikan = $isLow ? 15 : 10;
                } else {
                    $persenKenaikan = 10;
                }

                $limitBaru = (int) round($avgNonAnomali + ($avgNonAnomali * $persenKenaikan / 100));
            }

            $row->persen_kenaikan = $persenKenaikan;
            $row->limit_baru = $limitBaru;

            return $row;
        });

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
