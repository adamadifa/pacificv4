<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Checkinpenjualan;
use App\Models\Detailbelumsetor;
use App\Models\Detaildpb;
use App\Models\Detailgiro;
use App\Models\Detailmutasigudangcabang;
use App\Models\Detailpenjualan;
use App\Models\Detailratiodriverhelper;
use App\Models\Detailretur;
use App\Models\Detailsaldoawalpiutangpelanggan;
use App\Models\Detailsaldoawalpiutangsalesman;
use App\Models\Detailtargetkomisi;
use App\Models\Detailtransfer;
use App\Models\Dpb;
use App\Models\Dpbdriverhelper;
use App\Models\Driverhelper;
use App\Models\Historibayarpenjualan;
use App\Models\Harga;
use App\Models\Kategorikomisi;
use App\Models\Kendaraan;
use App\Models\Movefaktur;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\Ratiokomisidriverhelper;
use App\Models\Retur;
use App\Models\Regional;
use App\Models\Saldoawalpiutangpelanggan;
use App\Models\Saldoawalpiutangsalesman;
use App\Models\Salesman;
use App\Models\Setoranpenjualan;
use App\Models\Setoranpusat;
use App\Models\Targetkomisi;
use App\Models\User;
use App\Models\Wilayah;
use App\Models\Visitpelanggan;
use App\Models\Dokumenopname;
use DateInterval;
use DatePeriod;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;

class LaporanmarketingController extends Controller
{
    public function __construct()
    {
    }

    public function index()
    {
        $data['list_bulan'] = config('global.list_bulan');
        $data['start_year'] = config('global.start_year');
        $cbg = new Cabang();
        $data['cabang'] = $cbg->getCabang();
        return view('marketing.laporan.index', $data);
    }


    public function cetakpenjualan(Request $request)
    {
        ini_set('memory_limit', '1536M');
        set_time_limit(0);

        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        if (empty($kode_cabang) && $request->status_sampel != '1') {
            return $this->cetakrekappenjualanallcabang($request);
        } else {
            if ($request->formatlaporan == '2') {
                return $this->cetakpenjualanformatsatubaris($request);
            } else if ($request->formatlaporan == '5') {
                return $this->cetakpenjualanformatkomisi($request);
            } else if ($request->formatlaporan == '3') {
                return $this->cetakpenjualanformatpo($request);
            } else if ($request->formatlaporan == '1') {
                return $this->cetakpenjualanformatstandar($request);
            }
        }
    }


    public function cetakpenjualanformatstandar(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }




        $subqueryRetur = Detailretur::select('marketing_retur.no_faktur', DB::raw('SUM(subtotal) as total_retur'))
            ->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->whereBetween('marketing_retur.tanggal', [$request->dari, $request->sampai])
            ->when(!empty($kode_cabang), function ($q) use ($kode_cabang) {
                $q->where('salesman.kode_cabang', $kode_cabang);
            })
            ->where('jenis_retur', 'PF')
            ->groupBy('marketing_retur.no_faktur');

        $subqueryHistoribayar = DB::table('marketing_penjualan_historibayar as mph')
            ->join('marketing_penjualan as mp_hb', 'mph.no_faktur', '=', 'mp_hb.no_faktur')
            ->join('salesman as s_hb', 'mp_hb.kode_salesman', '=', 's_hb.kode_salesman')
            ->whereBetween('mp_hb.tanggal', [$request->dari, $request->sampai])
            ->when(!empty($kode_cabang), function ($q) use ($kode_cabang) {
                $q->where('s_hb.kode_cabang', $kode_cabang);
            })
            ->groupBy('mph.no_faktur')
            ->select(
                'mph.no_faktur',
                DB::raw('SUM(mph.jumlah) as total_bayar'),
                DB::raw('MAX(mph.tanggal) as lastpayment')
            );




        // dd($subqueryRetur->get());

        $qpenjualan = Detailpenjualan::query();
        $qpenjualan->select(
            'marketing_penjualan.no_faktur',
            'marketing_penjualan.tanggal',
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'pelanggan.hari',
            'salesman.nama_salesman',
            'klasifikasi',
            'nama_wilayah',
            'produk.nama_produk',
            'marketing_penjualan_detail.jumlah',
            'marketing_penjualan_detail.harga_dus',
            'marketing_penjualan_detail.harga_pack',
            'marketing_penjualan_detail.harga_pcs',
            'marketing_penjualan_detail.status_promosi',
            'produk.isi_pcs_dus',
            'produk.isi_pcs_pack',
            'marketing_penjualan_detail.subtotal',
            'total_retur',
            'potongan_aida',
            'potongan_swan',
            'potongan_stick',
            'potongan_sp',
            'potongan_sambal',
            'potongan_istimewa',
            'penyesuaian',
            'potongan',
            'ppn',
            'jenis_transaksi',
            'marketing_penjualan.status',
            'marketing_penjualan.created_at',
            'marketing_penjualan.updated_at',
            'users.name as nama_user',
            'marketing_penjualan.status_batal'
        );
        $qpenjualan->addSelect(DB::raw('(SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) as total_bruto'));


        $qpenjualan->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $qpenjualan->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');

        $qpenjualan->rightjoin('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $qpenjualan->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $qpenjualan->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $qpenjualan->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
        $qpenjualan->leftJoin('marketing_klasifikasi_outlet', 'pelanggan.kode_klasifikasi', 'marketing_klasifikasi_outlet.kode_klasifikasi');
        $qpenjualan->leftJoin('wilayah', 'pelanggan.kode_wilayah', 'wilayah.kode_wilayah');
        $qpenjualan->leftJoinsub($subqueryRetur, 'retur', function ($join) {
            $join->on('marketing_penjualan.no_faktur', '=', 'retur.no_faktur');
        });

        $qpenjualan->leftJoin('users', 'marketing_penjualan.id_user', '=', 'users.id');


        $qpenjualan->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
        if (!empty($kode_cabang)) {
            $qpenjualan->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $qpenjualan->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $qpenjualan->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }

        if (!empty($request->jenis_transaksi)) {
            $qpenjualan->where('marketing_penjualan.jenis_transaksi', $request->jenis_transaksi);
        }

        if (!empty($request->status_penjualan)) {
            if ($request->status_penjualan == '1') {
                $qpenjualan->where('status_batal', 1);
            } else if ($request->status_penjualan == '2') {
                $qpenjualan->where('status_batal', 0);
            }
        }

        if (!empty($request->status_sampel)) {
            if ($request->status_sampel == '1') {
                $qpenjualan->where('marketing_penjualan.status_sampel', 1);
            } else if ($request->status_sampel == '2') {
                $qpenjualan->where('marketing_penjualan.status_sampel', 0);
            }
        }

        if ($request->status_pajak_pelanggan === '1') {
            $qpenjualan->where('marketing_penjualan.status_pajak_faktur', 1);
        } elseif ($request->status_pajak_pelanggan === '0') {
            $qpenjualan->where('marketing_penjualan.status_pajak_faktur', 0);
        }

        $qpenjualan->orderBy('marketing_penjualan.tanggal');
        $qpenjualan->orderBy('marketing_penjualan.no_faktur');





        $penjualan = $qpenjualan->get();

        //dd($penjualan);

        $data['penjualan'] = $penjualan;
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;

        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Laporan Penjualan Format Satu Baris $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.penjualan_formatstandar_cetak', $data);
    }
    public function cetakrekappenjualanallcabang(Request $request)
    {

        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);


        // dd($subqueryRetur->get());

        $status_sampel_query = " AND marketing_penjualan.status_sampel = 0";
        if (!empty($request->status_sampel)) {
            if ($request->status_sampel == '1') {
                $status_sampel_query = " AND marketing_penjualan.status_sampel = 1";
            } else if ($request->status_sampel == '2') {
                $status_sampel_query = " AND marketing_penjualan.status_sampel = 0";
            }
        }

        $status_pajak_query = "";
        if ($request->status_pajak_pelanggan === '1') {
            $status_pajak_query = " AND marketing_penjualan.status_pajak_faktur = 1";
        } elseif ($request->status_pajak_pelanggan === '0') {
            $status_pajak_query = " AND marketing_penjualan.status_pajak_faktur = 0";
        }

        $qpenjualan = Cabang::query();
        $qpenjualan->select(
            'cabang.kode_cabang',
            'nama_cabang',
            'total_bruto',
            'total_retur',
            'total_penyesuaian',
            'total_potongan',
            'total_potongan_istimewa',
            'total_ppn'

        );
        $qpenjualan->leftJoin(
            DB::raw("(
                    SELECT salesman.kode_cabang, SUM(subtotal) as total_bruto
                    FROM marketing_penjualan_detail
                    INNER JOIN marketing_penjualan ON marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur
                    INNER JOIN salesman ON marketing_penjualan.kode_salesman = salesman.kode_salesman
                    WHERE tanggal BETWEEN '$request->dari' AND '$request->sampai' AND status_batal = 0" . $status_sampel_query . $status_pajak_query . "
                    GROUP BY salesman.kode_cabang
                ) detailpenjualan"),
            function ($join) {
                $join->on('cabang.kode_cabang', '=', 'detailpenjualan.kode_cabang');
            }
        );

        $qpenjualan->leftJoin(
            DB::raw("(
                    SELECT salesman.kode_cabang, SUM(potongan) as total_potongan,
                    SUM(penyesuaian) as total_penyesuaian,
                    SUM(potongan_istimewa) as total_potongan_istimewa,
                    SUM(ppn) as total_ppn
                    FROM marketing_penjualan
                    INNER JOIN salesman ON marketing_penjualan.kode_salesman = salesman.kode_salesman
                    WHERE tanggal BETWEEN '$request->dari' AND '$request->sampai' AND status_batal = 0" . $status_sampel_query . $status_pajak_query . "
                    GROUP BY salesman.kode_cabang
                ) penjualan"),
            function ($join) {
                $join->on('cabang.kode_cabang', '=', 'penjualan.kode_cabang');
            }
        );
        $qpenjualan->leftJoin(
            DB::raw("(
                    SELECT salesman.kode_cabang, SUM(subtotal) as total_retur
                    FROM marketing_retur_detail
                    INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur
                    INNER JOIN marketing_penjualan ON marketing_retur.no_faktur = marketing_penjualan.no_faktur
                    INNER JOIN salesman ON marketing_penjualan.kode_salesman = salesman.kode_salesman
                    WHERE marketing_retur.tanggal BETWEEN '$request->dari' AND '$request->sampai'
                    AND jenis_retur = 'PF'" . $status_sampel_query . $status_pajak_query . "
                    GROUP BY salesman.kode_cabang
                ) detailretur"),
            function ($join) {
                $join->on('cabang.kode_cabang', '=', 'detailretur.kode_cabang');
            }
        );

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $qpenjualan->where('cabang.kode_regional', $user->kode_regional);
            } else {
                $qpenjualan->where('cabang.kode_cabang', $user->kode_cabang);
            }
        }
        $penjualan = $qpenjualan->get();
        $data['penjualan'] = $penjualan;
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        return view('marketing.laporan.penjualan_rekapallcabang_cetak', $data);
    }

    public function cetakpenjualanformatsatubaris(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $produk = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->select('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
            ->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai])
            ->when(!empty($kode_cabang), function ($q) use ($kode_cabang) {
                $q->where('salesman.kode_cabang', $kode_cabang);
            })
            ->orderBy('produk_harga.kode_produk')
            ->groupBy('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->toBase()
            ->get();


        $selectColumnkodeproduk = [];
        foreach ($produk as $d) {
            $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '",jumlah,0)) as `qty_' . $d->kode_produk . '`');
            $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '",marketing_penjualan_detail.harga_dus,0)) as `harga_dus_' . $d->kode_produk . '`');
            $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '",marketing_penjualan_detail.harga_pack,0)) as `harga_pack_' . $d->kode_produk . '`');
            $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '",marketing_penjualan_detail.harga_pcs,0)) as `harga_pcs_' . $d->kode_produk . '`');
            $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '",marketing_penjualan_detail.subtotal,0)) as `subtotal_' . $d->kode_produk . '`');

            // $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '" AND status_promosi="1",jumlah,0)) as `qty_promosi_' . $d->kode_produk . '`');
        }


        $subqueryRetur = Detailretur::select('marketing_retur.no_faktur', DB::raw('SUM(subtotal) as total_retur'))
            ->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->whereBetween('marketing_retur.tanggal', [$request->dari, $request->sampai])
            ->when(!empty($kode_cabang), function ($q) use ($kode_cabang) {
                $q->where('salesman.kode_cabang', $kode_cabang);
            })
            ->where('jenis_retur', 'PF')
            ->groupBy('marketing_retur.no_faktur');

        $subqueryHistoribayar = DB::table('marketing_penjualan_historibayar as mph')
            ->join('marketing_penjualan as mp_hb', 'mph.no_faktur', '=', 'mp_hb.no_faktur')
            ->join('salesman as s_hb', 'mp_hb.kode_salesman', '=', 's_hb.kode_salesman')
            ->whereBetween('mp_hb.tanggal', [$request->dari, $request->sampai])
            ->when(!empty($kode_cabang), function ($q) use ($kode_cabang) {
                $q->where('s_hb.kode_cabang', $kode_cabang);
            })
            ->groupBy('mph.no_faktur')
            ->select(
                'mph.no_faktur',
                DB::raw('SUM(mph.jumlah) as total_bayar'),
                DB::raw('MAX(mph.tanggal) as lastpayment')
            );




        // dd($subqueryRetur->get());

        $qpenjualan = Detailpenjualan::query();
        $qpenjualan->select(
            'marketing_penjualan_detail.no_faktur',
            'marketing_penjualan.no_faktur',
            'marketing_penjualan.tanggal',
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'pelanggan.hari',
            'salesman.nama_salesman',
            'klasifikasi',
            'nama_wilayah',
            DB::raw('SUM(subtotal) as bruto'),
            'total_retur',
            'potongan_aida',
            'potongan_swan',
            'potongan_stick',
            'potongan_sp',
            'potongan_sambal',
            'potongan_istimewa',
            'penyesuaian',
            'potongan',
            'ppn',
            'jenis_transaksi',
            'jenis_bayar',
            'status',
            'status_batal',
            'marketing_penjualan.status_pajak',
            ...$selectColumnkodeproduk
        );

        $qpenjualan->addSelect('hb.total_bayar', 'hb.lastpayment');
        $qpenjualan->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $qpenjualan->rightjoin('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $qpenjualan->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $qpenjualan->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $qpenjualan->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
        $qpenjualan->leftJoin('marketing_klasifikasi_outlet', 'pelanggan.kode_klasifikasi', 'marketing_klasifikasi_outlet.kode_klasifikasi');
        $qpenjualan->leftJoin('wilayah', 'pelanggan.kode_wilayah', 'wilayah.kode_wilayah');
        $qpenjualan->leftJoinsub($subqueryRetur, 'retur', function ($join) {
            $join->on('marketing_penjualan.no_faktur', '=', 'retur.no_faktur');
        });
        $qpenjualan->leftJoinSub($subqueryHistoribayar, 'hb', function ($join) {
            $join->on('marketing_penjualan.no_faktur', '=', 'hb.no_faktur');
        });




        $qpenjualan->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
        if (!empty($kode_cabang)) {
            $qpenjualan->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $qpenjualan->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $qpenjualan->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }

        if (!empty($request->jenis_transaksi)) {
            $qpenjualan->where('marketing_penjualan.jenis_transaksi', $request->jenis_transaksi);
        }

        if (!empty($request->status_penjualan)) {
            if ($request->status_penjualan == '1') {
                $qpenjualan->where('status_batal', 1);
            } else if ($request->status_penjualan == '2') {
                $qpenjualan->where('status_batal', 0);
            }
        }

        if (!empty($request->status_sampel)) {
            if ($request->status_sampel == '1') {
                $qpenjualan->where('marketing_penjualan.status_sampel', 1);
            } else if ($request->status_sampel == '2') {
                $qpenjualan->where('marketing_penjualan.status_sampel', 0);
            }
        }

        if ($request->status_pajak_pelanggan === '1') {
            $qpenjualan->where('marketing_penjualan.status_pajak_faktur', 1);
        } elseif ($request->status_pajak_pelanggan === '0') {
            $qpenjualan->where('marketing_penjualan.status_pajak_faktur', 0);
        }

        $qpenjualan->orderBy('marketing_penjualan.tanggal');
        $qpenjualan->orderBy('marketing_penjualan.no_faktur');

        $qpenjualan->groupBy(
            'marketing_penjualan_detail.no_faktur',
            'marketing_penjualan.no_faktur',
            'marketing_penjualan.tanggal',
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'pelanggan.hari',
            'salesman.nama_salesman',
            'klasifikasi',
            'nama_wilayah',
            'total_retur',
            'potongan_aida',
            'potongan_swan',
            'potongan_stick',
            'potongan_sp',
            'potongan_sambal',
            'potongan_istimewa',
            'penyesuaian',
            'potongan',
            'ppn',
            'jenis_transaksi',
            'jenis_bayar',
            'status',
            'status_batal',
            'marketing_penjualan.status_pajak',
            'hb.total_bayar',
            'hb.lastpayment'
        );

        //dd($subqueryDetailpenjualan->first());

        // $qpenjualan = Penjualan::query();
        // $qpenjualan->select(
        //     'marketing_penjualan.no_faktur',
        //     'marketing_penjualan.tanggal',
        //     'marketing_penjualan.kode_pelanggan',
        //     'pelanggan.nama_pelanggan',
        //     'pelanggan.hari',
        //     'salesman.nama_salesman',
        //     'klasifikasi',
        //     'nama_wilayah',
        //     ...$selectColumns,

        // );
        // $qpenjualan->leftJoinsub($subqueryDetailpenjualan, 'detailpenjualan', function ($join) {
        //     $join->on('marketing_penjualan.no_faktur', '=', 'detailpenjualan.no_faktur');
        // });
        // $qpenjualan->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        // $qpenjualan->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        // $qpenjualan->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
        // $qpenjualan->leftJoin('marketing_klasifikasi_outlet', 'pelanggan.kode_klasifikasi', 'marketing_klasifikasi_outlet.kode_klasifikasi');
        // $qpenjualan->leftJoin('wilayah', 'pelanggan.kode_wilayah', 'wilayah.kode_wilayah');
        // $qpenjualan->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
        // $qpenjualan->where('salesman.kode_cabang', $kode_cabang);

        $penjualan = $qpenjualan->toBase()->get();

        // dd($penjualan);

        $data['penjualan'] = $penjualan;
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['produk'] = $produk;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Laporan Penjualan Format Satu Baris $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.penjualan_formatsatubaris_cetak', $data);
    }

    public function cetakpenjualanformatkomisi(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $produk = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->select('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
            ->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai])
            ->when(!empty($kode_cabang), function ($q) use ($kode_cabang) {
                $q->where('salesman.kode_cabang', $kode_cabang);
            })
            ->orderBy('produk_harga.kode_produk')
            ->groupBy('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->get();


        $selectColumnkodeproduk = [];
        foreach ($produk as $d) {
            $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '" AND status_promosi="0",jumlah,0)) as `qty_' . $d->kode_produk . '`');
            // $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '",marketing_penjualan_detail.harga_dus,0)) as `harga_dus_' . $d->kode_produk . '`');
            // $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '",marketing_penjualan_detail.harga_pack,0)) as `harga_pack_' . $d->kode_produk . '`');
            // $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '",marketing_penjualan_detail.harga_pcs,0)) as `harga_pcs_' . $d->kode_produk . '`');
            // $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '",marketing_penjualan_detail.subtotal,0)) as `subtotal_' . $d->kode_produk . '`');

            // $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '" AND status_promosi="1",jumlah,0)) as `qty_promosi_' . $d->kode_produk . '`');
        }


        $subqueryRetur = Detailretur::select('marketing_retur.no_faktur', DB::raw('SUM(subtotal) as total_retur'))
            ->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->whereBetween('marketing_retur.tanggal', [$request->dari, $request->sampai])
            ->when(!empty($kode_cabang), function ($q) use ($kode_cabang) {
                $q->where('salesman.kode_cabang', $kode_cabang);
            })
            ->where('jenis_retur', 'PF')
            ->groupBy('marketing_retur.no_faktur');

        $subqueryHistoribayar = DB::table('marketing_penjualan_historibayar as mph')
            ->join('marketing_penjualan as mp_hb', 'mph.no_faktur', '=', 'mp_hb.no_faktur')
            ->join('salesman as s_hb', 'mp_hb.kode_salesman', '=', 's_hb.kode_salesman')
            ->whereBetween('mp_hb.tanggal', [$request->dari, $request->sampai])
            ->when(!empty($kode_cabang), function ($q) use ($kode_cabang) {
                $q->where('s_hb.kode_cabang', $kode_cabang);
            })
            ->groupBy('mph.no_faktur')
            ->select(
                'mph.no_faktur',
                DB::raw('SUM(mph.jumlah) as total_bayar'),
                DB::raw('MAX(mph.tanggal) as lastpayment')
            );




        // dd($subqueryRetur->get());

        $qpenjualan = Detailpenjualan::query();
        $qpenjualan->select(
            'marketing_penjualan_detail.no_faktur',
            'marketing_penjualan.no_faktur',
            'marketing_penjualan.tanggal',
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'pelanggan.hari',
            'salesman.nama_salesman',
            'klasifikasi',
            'nama_wilayah',
            DB::raw('SUM(subtotal) as bruto'),
            'total_retur',
            'potongan_aida',
            'potongan_swan',
            'potongan_stick',
            'potongan_sp',
            'potongan_sambal',
            'potongan_istimewa',
            'penyesuaian',
            'potongan',
            'ppn',
            'jenis_transaksi',
            'status',
            ...$selectColumnkodeproduk
        );

        $qpenjualan->addSelect(DB::raw('(SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE no_faktur = marketing_penjualan.no_faktur) as total_bayar'));
        $qpenjualan->addSelect(DB::raw('(SELECT MAX(tanggal) FROM marketing_penjualan_historibayar WHERE no_faktur = marketing_penjualan.no_faktur) as lastpayment'));
        $qpenjualan->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $qpenjualan->rightjoin('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $qpenjualan->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $qpenjualan->leftJoin(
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$request->dari'
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $qpenjualan->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');
        $qpenjualan->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
        $qpenjualan->leftJoin('marketing_klasifikasi_outlet', 'pelanggan.kode_klasifikasi', 'marketing_klasifikasi_outlet.kode_klasifikasi');
        $qpenjualan->leftJoin('wilayah', 'pelanggan.kode_wilayah', 'wilayah.kode_wilayah');
        $qpenjualan->leftJoinsub($subqueryRetur, 'retur', function ($join) {
            $join->on('marketing_penjualan.no_faktur', '=', 'retur.no_faktur');
        });




        $qpenjualan->whereBetween('marketing_penjualan.tanggal_pelunasan', [$request->dari, $request->sampai]);
        $qpenjualan->where('marketing_penjualan.status_batal', 0);
        if (!empty($kode_cabang)) {
            $qpenjualan->where('kode_cabang_baru', $kode_cabang);
        }

        if (!empty($request->kode_salesman)) {
            $qpenjualan->where('kode_salesman_baru', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $qpenjualan->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }

        if (!empty($request->jenis_transaksi)) {
            $qpenjualan->where('marketing_penjualan.jenis_transaksi', $request->jenis_transaksi);
        }

        if (!empty($request->status_sampel)) {
            if ($request->status_sampel == '1') {
                $qpenjualan->where('marketing_penjualan.status_sampel', 1);
            } else if ($request->status_sampel == '2') {
                $qpenjualan->where('marketing_penjualan.status_sampel', 0);
            }
        }

        if ($request->status_pajak_pelanggan === '1') {
            $qpenjualan->where('marketing_penjualan.status_pajak_faktur', 1);
        } elseif ($request->status_pajak_pelanggan === '0') {
            $qpenjualan->where('marketing_penjualan.status_pajak_faktur', 0);
        }

        $qpenjualan->orderBy('marketing_penjualan.tanggal');
        $qpenjualan->orderBy('marketing_penjualan.no_faktur');

        $qpenjualan->groupBy(
            'marketing_penjualan_detail.no_faktur',
            'marketing_penjualan.no_faktur',
            'marketing_penjualan.tanggal',
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'pelanggan.hari',
            'salesman.nama_salesman',
            'klasifikasi',
            'nama_wilayah',
            'total_retur',
            'potongan_aida',
            'potongan_swan',
            'potongan_stick',
            'potongan_sp',
            'potongan_sambal',
            'potongan_istimewa',
            'penyesuaian',
            'potongan',
            'ppn',
            'jenis_transaksi',
            'status'
        );

        $penjualan = $qpenjualan->get();

        // dd($penjualan);

        $data['penjualan'] = $penjualan;
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['produk'] = $produk;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Laporan Penjualan Format Satu Baris $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.penjualan_formatkomisi_cetak', $data);
    }


    public function cetakpenjualanformatpo(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $produk = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->select('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
            ->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai])
            ->when(!empty($kode_cabang), function ($q) use ($kode_cabang) {
                $q->where('salesman.kode_cabang', $kode_cabang);
            })
            ->orderBy('produk_harga.kode_produk')
            ->groupBy('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->toBase()
            ->get();


        $selectColumnkodeproduk = [];
        foreach ($produk as $d) {
            $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '",jumlah,0)) as `qty_' . $d->kode_produk . '`');
            $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '",marketing_penjualan_detail.harga_dus,0)) as `harga_dus_' . $d->kode_produk . '`');
            $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '",marketing_penjualan_detail.harga_pack,0)) as `harga_pack_' . $d->kode_produk . '`');
            $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '",marketing_penjualan_detail.harga_pcs,0)) as `harga_pcs_' . $d->kode_produk . '`');
            $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '",marketing_penjualan_detail.subtotal,0)) as `subtotal_' . $d->kode_produk . '`');

            // $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '" AND status_promosi="1",jumlah,0)) as `qty_promosi_' . $d->kode_produk . '`');
        }


        $subqueryRetur = Detailretur::select('marketing_retur.no_faktur', DB::raw('SUM(subtotal) as total_retur'))
            ->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->whereBetween('marketing_retur.tanggal', [$request->dari, $request->sampai])
            ->when(!empty($kode_cabang), function ($q) use ($kode_cabang) {
                $q->where('salesman.kode_cabang', $kode_cabang);
            })
            ->where('jenis_retur', 'PF')
            ->groupBy('marketing_retur.no_faktur');

        $subqueryHistoribayar = DB::table('marketing_penjualan_historibayar as mph')
            ->join('marketing_penjualan as mp_hb', 'mph.no_faktur', '=', 'mp_hb.no_faktur')
            ->join('salesman as s_hb', 'mp_hb.kode_salesman', '=', 's_hb.kode_salesman')
            ->whereBetween('mp_hb.tanggal', [$request->dari, $request->sampai])
            ->when(!empty($kode_cabang), function ($q) use ($kode_cabang) {
                $q->where('s_hb.kode_cabang', $kode_cabang);
            })
            ->groupBy('mph.no_faktur')
            ->select(
                'mph.no_faktur',
                DB::raw('SUM(mph.jumlah) as total_bayar'),
                DB::raw('MAX(mph.tanggal) as lastpayment')
            );




        // dd($subqueryRetur->get());

        $qpenjualan = Detailpenjualan::query();
        $qpenjualan->select(
            'marketing_penjualan_detail.no_faktur',
            'marketing_penjualan.no_faktur',
            'marketing_penjualan.tanggal',
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'pelanggan.hari',
            'salesman.nama_salesman',
            'klasifikasi',
            'nama_wilayah',
            DB::raw('SUM(subtotal) as bruto'),
            'total_retur',
            'potongan_aida',
            'potongan_swan',
            'potongan_stick',
            'potongan_sp',
            'potongan_sambal',
            'potongan_istimewa',
            'penyesuaian',
            'potongan',
            'ppn',
            'jenis_transaksi',
            'status',
            ...$selectColumnkodeproduk
        );

        $qpenjualan->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $qpenjualan->rightjoin('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $qpenjualan->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $qpenjualan->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $qpenjualan->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
        $qpenjualan->leftJoin('marketing_klasifikasi_outlet', 'pelanggan.kode_klasifikasi', 'marketing_klasifikasi_outlet.kode_klasifikasi');
        $qpenjualan->leftJoin('wilayah', 'pelanggan.kode_wilayah', 'wilayah.kode_wilayah');
        $qpenjualan->leftJoinsub($subqueryRetur, 'retur', function ($join) {
            $join->on('marketing_penjualan.no_faktur', '=', 'retur.no_faktur');
        });




        $qpenjualan->whereBetween('marketing_penjualan.created_at', [$request->dari, $request->sampai]);
        if (!empty($kode_cabang)) {
            $qpenjualan->where('salesman.kode_cabang', $kode_cabang);
        }
        $qpenjualan->where('salesman.kode_kategori_salesman', 'TO');
        if (!empty($request->kode_salesman)) {
            $qpenjualan->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $qpenjualan->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }

        if (!empty($request->jenis_transaksi)) {
            $qpenjualan->where('marketing_penjualan.jenis_transaksi', $request->jenis_transaksi);
        }

        if (!empty($request->status_sampel)) {
            if ($request->status_sampel == '1') {
                $qpenjualan->where('marketing_penjualan.status_sampel', 1);
            } else if ($request->status_sampel == '2') {
                $qpenjualan->where('marketing_penjualan.status_sampel', 0);
            }
        }

        if ($request->status_pajak_pelanggan === '1') {
            $qpenjualan->where('marketing_penjualan.status_pajak_faktur', 1);
        } elseif ($request->status_pajak_pelanggan === '0') {
            $qpenjualan->where('marketing_penjualan.status_pajak_faktur', 0);
        }

        $qpenjualan->orderBy('marketing_penjualan.created_at');
        $qpenjualan->orderBy('marketing_penjualan.no_faktur');

        $qpenjualan->groupBy(
            'marketing_penjualan_detail.no_faktur',
            'marketing_penjualan.no_faktur',
            'marketing_penjualan.tanggal',
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'pelanggan.hari',
            'salesman.nama_salesman',
            'klasifikasi',
            'nama_wilayah',
            'total_retur',
            'potongan_aida',
            'potongan_swan',
            'potongan_stick',
            'potongan_sp',
            'potongan_sambal',
            'potongan_istimewa',
            'penyesuaian',
            'potongan',
            'ppn',
            'jenis_transaksi',
            'status'
        );


        $penjualan = $qpenjualan->get();

        // dd($penjualan);

        $data['penjualan'] = $penjualan;
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['produk'] = $produk;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Laporan Penjualan Format Satu Baris $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.penjualan_formatpo_cetak', $data);
    }

    //Kasbesar

    public function cetakkasbesar(Request $request)
    {
        if ($request->formatlaporan == '1') {
            return $this->cetakkasbesardetail($request);
        } else if ($request->formatlaporan == '2') {
            return $this->cetakkasbesbesarrekap($request);
        } else if ($request->formatlaporan == '3') {
            return $this->cetakkasbesarlhp($request);
        }
    }

    public function cetakkasbesardetail(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $query = Historibayarpenjualan::query();
        $query->select(
            'marketing_penjualan_historibayar.no_faktur',
            DB::raw('datediff(marketing_penjualan_historibayar.tanggal,marketing_penjualan.tanggal) as ljt'),
            'salesman.nama_salesman',
            'nama_wilayah',
            'penagih.nama_salesman as penagih',
            'marketing_penjualan.tanggal as tgltransaksi',
            'marketing_penjualan_historibayar.tanggal as tglbayar',
            'marketing_penjualan_historibayar.jumlah as jmlbayar',
            'marketing_penjualan_historibayar.jumlah as lastpayment',
            'giro_to_cash',
            'voucher',
            'jenis_voucher',
            'marketing_penjualan.status',
            'marketing_penjualan.status_pajak',
            'marketing_penjualan.jenis_transaksi',
            'marketing_penjualan_historibayar.jenis_bayar',
            'marketing_penjualan_historibayar.status_pajak_hb',
            'marketing_penjualan_giro.no_giro',
            'marketing_penjualan_giro.bank_pengirim as bank_pengirim_giro',
            'marketing_penjualan_giro_detail.jumlah as jumlah_giro',

            'marketing_penjualan_transfer.bank_pengirim as bank_pengirim_transfer',
            'marketing_penjualan_transfer_detail.jumlah as jumlah_transfer',
            'marketing_penjualan_historibayar.kode_salesman',
            'marketing_penjualan.kode_pelanggan',
            'nama_pelanggan',
            'users.name as nama_user',
            'marketing_penjualan_historibayar.created_at',
            'marketing_penjualan_historibayar.no_bukti',

            'marketing_penjualan.potongan',
            'marketing_penjualan.penyesuaian',
            'marketing_penjualan.potongan_istimewa',
            'marketing_penjualan.ppn',
        );
        $query->addSelect(DB::raw('(SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan_historibayar.no_faktur) as total_bruto'));
        $query->addSelect(DB::raw('(SELECT SUM(subtotal) FROM marketing_retur_detail
        INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur
        WHERE no_faktur = marketing_penjualan_historibayar.no_faktur AND jenis_retur="PF") as total_retur'));
        $query->addSelect(DB::raw('(SELECT SUM(jumlah)
        FROM marketing_penjualan_historibayar as historibayar
        WHERE historibayar.no_faktur = marketing_penjualan_historibayar.no_faktur
        AND historibayar.tanggal <= marketing_penjualan_historibayar.tanggal AND historibayar.tanggal >= marketing_penjualan.tanggal) as totalbayar'));

        $query->join('marketing_penjualan', 'marketing_penjualan_historibayar.no_faktur', '=', 'marketing_penjualan.no_faktur');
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$request->dari'
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                WHERE marketing_penjualan.status_sampel = 0
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $query->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $query->join('wilayah', 'pelanggan.kode_wilayah', '=', 'wilayah.kode_wilayah');
        $query->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $query->join('salesman as penagih', 'marketing_penjualan_historibayar.kode_salesman', '=', 'penagih.kode_salesman');

        $query->leftJoin('marketing_penjualan_historibayar_giro', 'marketing_penjualan_historibayar.no_bukti', '=', 'marketing_penjualan_historibayar_giro.no_bukti');
        $query->leftJoin('marketing_penjualan_giro', 'marketing_penjualan_historibayar_giro.kode_giro', '=', 'marketing_penjualan_giro.kode_giro');
        $query->leftJoin('marketing_penjualan_giro_detail', function ($join) {
            $join->on('marketing_penjualan_giro_detail.kode_giro', '=', 'marketing_penjualan_giro.kode_giro')
                ->on('marketing_penjualan_giro_detail.no_faktur', '=', 'marketing_penjualan_historibayar.no_faktur');
        });

        $query->leftJoin('marketing_penjualan_historibayar_transfer', 'marketing_penjualan_historibayar.no_bukti', '=', 'marketing_penjualan_historibayar_transfer.no_bukti');
        $query->leftJoin('marketing_penjualan_transfer', 'marketing_penjualan_historibayar_transfer.kode_transfer', '=', 'marketing_penjualan_transfer.kode_transfer');
        $query->leftJoin('marketing_penjualan_transfer_detail', function ($join) {
            $join->on('marketing_penjualan_transfer_detail.kode_transfer', '=', 'marketing_penjualan_transfer.kode_transfer')
                ->on('marketing_penjualan_transfer_detail.no_faktur', '=', 'marketing_penjualan_historibayar.no_faktur');
        });

        $query->leftJoin('users', 'marketing_penjualan_historibayar.id_user', '=', 'users.id');
        $query->join('cabang', 'pindahfaktur.kode_cabang_baru', '=', 'cabang.kode_cabang');
        $query->orderBy('marketing_penjualan_historibayar.tanggal');
        $query->orderBy('marketing_penjualan_historibayar.no_faktur');
        $query->whereBetween('marketing_penjualan_historibayar.tanggal', [$request->dari, $request->sampai]);
        $query->where('marketing_penjualan.status_sampel', 0);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if (empty($kode_cabang)) {
                if ($user->hasRole('regional sales manager')) {
                    $query->where('cabang.kode_regional', $user->kode_regional);
                } else {
                    $query->where('kode_cabang_baru', $kode_cabang);
                }
            } else {
                $query->where('kode_cabang_baru', $kode_cabang);
            }
        } else {
            $query->where('kode_cabang_baru', $kode_cabang);
        }

        if (!empty($request->kode_salesman)) {
            $query->where('marketing_penjualan_historibayar.kode_salesman', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $query->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }

        if (!empty($request->jenis_bayar)) {
            $query->where('marketing_penjualan_historibayar.jenis_bayar', $request->jenis_bayar);
        }
        $query->where('voucher', 0);

        $data['kasbesar'] = $query->get();

        $qvoucher = Historibayarpenjualan::query();
        $qvoucher->select(
            'marketing_penjualan_historibayar.tanggal as tglbayar',
            'marketing_penjualan_historibayar.no_faktur',
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'marketing_penjualan_historibayar.jumlah as jmlbayar',
            'nama_voucher',
            'marketing_penjualan_historibayar.keterangan',
            'marketing_penjualan.status_pajak',
            'marketing_penjualan_historibayar.status_pajak_hb'

        );
        $qvoucher->join('marketing_penjualan', 'marketing_penjualan_historibayar.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $qvoucher->leftJoin(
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$request->dari'
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                WHERE marketing_penjualan.status_sampel = 0
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $qvoucher->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $qvoucher->join('cabang', 'pindahfaktur.kode_cabang_baru', '=', 'cabang.kode_cabang');
        $qvoucher->join('jenis_voucher', 'marketing_penjualan_historibayar.jenis_voucher', '=', 'jenis_voucher.id');
        $qvoucher->whereBetween('marketing_penjualan_historibayar.tanggal', [$request->dari, $request->sampai]);
        $qvoucher->where('marketing_penjualan.status_sampel', 0);
        $qvoucher->where('voucher', 1);
        if (!$user->hasRole($roles_access_all_cabang)) {
            if (empty($kode_cabang)) {
                if ($user->hasRole('regional sales manager')) {
                    $qvoucher->where('cabang.kode_regional', $user->kode_regional);
                } else {
                    $qvoucher->where('kode_cabang_baru', $user->kode_cabang);
                }
            } else {
                $qvoucher->where('kode_cabang_baru', $kode_cabang);
            }
        } else {
            $qvoucher->where('kode_cabang_baru', $request->kode_cabang);
        }

        if (!empty($request->kode_salesman)) {
            $qvoucher->where('marketing_penjualan_historibayar.kode_salesman', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $qvoucher->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }

        if (!empty($request->jenis_bayar)) {
            $qvoucher->where('marketing_penjualan_historibayar.jenis_bayar', $request->jenis_bayar);
        }
        $query->orderBy('marketing_penjualan_historibayar.tanggal');
        $query->orderBy('marketing_penjualan_historibayar.no_faktur');

        $data['voucher'] = $qvoucher->get();
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Kas Besar $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.kasbesar_cetak', $data);
    }

    public function cetakkasbesbesarrekap(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        if (empty($kode_cabang)) {
            $query = Historibayarpenjualan::query();
            $query->select(
                'cabang.kode_cabang',
                'cabang.nama_cabang',
                DB::raw("SUM(IF(voucher=1,jumlah,0)) as voucher"),
                DB::raw("SUM(IF(voucher=0,jumlah,0)) as cash_in"),
                DB::raw("SUM(jumlah) as total"),
            );
            $query->join('salesman', 'marketing_penjualan_historibayar.kode_salesman', '=', 'salesman.kode_salesman');
            $query->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
            $query->join('marketing_penjualan', 'marketing_penjualan_historibayar.no_faktur', '=', 'marketing_penjualan.no_faktur');
            $query->whereBetween('marketing_penjualan_historibayar.tanggal', [$request->dari, $request->sampai]);
            $query->where('marketing_penjualan.status_sampel', 0);
            if (!$user->hasRole($roles_access_all_cabang)) {
                if ($user->hasRole('regional sales manager')) {
                    $query->where('cabang.kode_regional', $user->kode_regional);
                } else {
                    $query->where('cabang.kode_cabang', $user->kode_cabang);
                }
            }
            if (!empty($request->jenis_bayar)) {
                $query->where('marketing_penjualan_historibayar.jenis_bayar', $request->jenis_bayar);
            }

            $query->groupBy('cabang.kode_cabang', 'cabang.nama_cabang');
            $query->orderBy('cabang.kode_cabang');
            $data['rekap'] = $query->get();
            $data['dari'] = $request->dari;
            $data['sampai'] = $request->sampai;
            if (isset($_POST['exportButton'])) {
                header("Content-type: application/vnd-ms-excel");
                // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
                header("Content-Disposition: attachment; filename=Rekap Kas Besar Cabang  $request->dari-$request->sampai.xls");
            }
            return view('marketing.laporan.kasbesar_rekapcabang_cetak', $data);
        } else {
            $query = Historibayarpenjualan::query();
            $query->select(
                'marketing_penjualan_historibayar.kode_salesman',
                'salesman.nama_salesman',
                DB::raw("SUM(IF(voucher=1,jumlah,0)) as voucher"),
                DB::raw("SUM(IF(voucher=0,jumlah,0)) as cash_in"),
                DB::raw("SUM(jumlah) as total"),
            );
            $query->join('salesman', 'marketing_penjualan_historibayar.kode_salesman', '=', 'salesman.kode_salesman');
            $query->join('marketing_penjualan', 'marketing_penjualan_historibayar.no_faktur', '=', 'marketing_penjualan.no_faktur');
            $query->whereBetween('marketing_penjualan_historibayar.tanggal', [$request->dari, $request->sampai]);
            $query->where('marketing_penjualan.status_sampel', 0);

            if (!$user->hasRole($roles_access_all_cabang)) {
                if ($user->hasRole('regional sales manager')) {
                    $query->where('salesman.kode_cabang', $request->kode_cabang);
                } else {
                    $query->where('salesman.kode_cabang', $user->kode_cabang);
                }
            } else {
                $query->where('salesman.kode_cabang', $request->kode_cabang);
            }
            if (!empty($request->jenis_bayar)) {
                $query->where('marketing_penjualan_historibayar.jenis_bayar', $request->jenis_bayar);
            }

            $query->groupBy('marketing_penjualan_historibayar.kode_salesman', 'salesman.nama_salesman');
            $query->orderBy('salesman.nama_salesman');
            $data['rekap'] = $query->get();
            $data['dari'] = $request->dari;
            $data['sampai'] = $request->sampai;
            if (isset($_POST['exportButton'])) {
                header("Content-type: application/vnd-ms-excel");
                // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
                header("Content-Disposition: attachment; filename=Rekap Kas Besar Salesman  $request->dari-$request->sampai.xls");
            }
            return view('marketing.laporan.kasbesar_rekapsalesman_cetak', $data);
        }
    }

    public function cetakkasbesarlhp(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $query = Historibayarpenjualan::query();
        $query->select(
            'marketing_penjualan_historibayar.no_faktur',
            'marketing_penjualan_historibayar.tanggal',
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'marketing_penjualan.jenis_transaksi',
            'marketing_penjualan_historibayar.jumlah as jmlbayar',
            'marketing_penjualan_historibayar_giro.giro_to_cash',
            'voucher',
            'nama_voucher',
            'marketing_penjualan_historibayar.jenis_bayar',
        );
        $query->join('marketing_penjualan', 'marketing_penjualan_historibayar.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $query->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $query->join('salesman', 'marketing_penjualan_historibayar.kode_salesman', '=', 'salesman.kode_salesman');
        $query->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
        $query->leftJoin('marketing_penjualan_historibayar_giro', 'marketing_penjualan_historibayar.no_bukti', '=', 'marketing_penjualan_historibayar_giro.no_bukti');
        $query->leftJoin('marketing_penjualan_historibayar_transfer', 'marketing_penjualan_historibayar.no_bukti', '=', 'marketing_penjualan_historibayar_transfer.no_bukti');
        $query->leftJoin('jenis_voucher', 'marketing_penjualan_historibayar.jenis_voucher', '=', 'jenis_voucher.id');
        $query->orderBy('marketing_penjualan_historibayar.tanggal');
        $query->orderBy('marketing_penjualan_historibayar.no_faktur');

        $query->whereBetween('marketing_penjualan_historibayar.tanggal', [$request->dari, $request->sampai]);
        $query->where('marketing_penjualan.status_sampel', 0);
        $query->where('voucher', 0);
        $query->whereNull('marketing_penjualan_historibayar_giro.kode_giro');
        $query->whereNull('marketing_penjualan_historibayar_transfer.kode_transfer');



        if (!$user->hasRole($roles_access_all_cabang)) {
            if (empty($kode_cabang)) {
                if ($user->hasRole('regional sales manager')) {
                    $query->where('cabang.kode_regionald', $user->kode_regional);
                } else {
                    $query->where('salesman.kode_cabang', $user->kode_cabang);
                }
            } else {
                $query->where('salesman.kode_cabang', $kode_cabang);
            }
        } else {
            $query->where('salesman.kode_cabang', $request->kode_cabang);
        }

        if (!empty($request->kode_salesman)) {
            $query->where('marketing_penjualan_historibayar.kode_salesman', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $query->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }

        if (!empty($request->jenis_bayar)) {
            $query->where('marketing_penjualan_historibayar.jenis_bayar', $request->jenis_bayar);
        }


        $query->orwhereBetween('marketing_penjualan_historibayar.tanggal', [$request->dari, $request->sampai]);
        $query->where('marketing_penjualan.status_sampel', 0);
        $query->where('voucher', 0);
        $query->whereNotNull('marketing_penjualan_historibayar_giro.kode_giro');
        $query->whereNull('marketing_penjualan_historibayar_transfer.kode_transfer');
        $query->where('marketing_penjualan_historibayar_giro.giro_to_cash', 1);


        if (!$user->hasRole($roles_access_all_cabang)) {
            if (empty($kode_cabang)) {
                if ($user->hasRole('regional sales manager')) {
                    $query->where('cabang.kode_regional', $user->kode_regional);
                } else {
                    $query->where('salesman.kode_cabang', $user->kode_cabang);
                }
            } else {
                $query->where('salesman.kode_cabang', $kode_cabang);
            }
        } else {
            $query->where('salesman.kode_cabang', $request->kode_cabang);
        }

        if (!empty($request->kode_salesman)) {
            $query->where('marketing_penjualan_historibayar.kode_salesman', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $query->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }

        if (!empty($request->jenis_bayar)) {
            $query->where('marketing_penjualan_historibayar.jenis_bayar', $request->jenis_bayar);
        }


        $querygiro = Detailgiro::query();
        $querygiro->select(
            'marketing_penjualan_giro_detail.no_faktur',
            'marketing_penjualan.kode_pelanggan',
            'nama_pelanggan',
            'marketing_penjualan_giro.tanggal',
            'no_giro',
            'bank_pengirim',
            'jumlah as jmlbayar',
            'marketing_penjualan_giro.jatuh_tempo',
            'marketing_penjualan_giro.status'
        );
        $querygiro->join('marketing_penjualan_giro', 'marketing_penjualan_giro_detail.kode_giro', '=', 'marketing_penjualan_giro.kode_giro');
        $querygiro->join('marketing_penjualan', 'marketing_penjualan_giro_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $querygiro->join('salesman', 'marketing_penjualan_giro.kode_salesman', '=', 'salesman.kode_salesman');
        $querygiro->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
        $querygiro->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $querygiro->where('marketing_penjualan.status_sampel', 0);
        $querygiro->whereBetween('marketing_penjualan_giro.tanggal', [$request->dari, $request->sampai]);
        if (!$user->hasRole($roles_access_all_cabang)) {
            if (empty($kode_cabang)) {
                if ($user->hasRole('regional sales manager')) {
                    $querygiro->where('cabang.kode_regional', $user->kode_regional);
                } else {
                    $querygiro->where('salesman.kode_cabang', $user->kode_cabang);
                }
            } else {
                $querygiro->where('salesman.kode_cabang', $kode_cabang);
            }
        } else {
            $querygiro->where('salesman.kode_cabang', $kode_cabang);
        }

        if (!empty($request->kode_salesman)) {
            $querygiro->where('marketing_penjualan_giro.kode_salesman', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $querygiro->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }



        $querytransfer = Detailtransfer::query();
        $querytransfer->select(
            'marketing_penjualan_transfer_detail.kode_transfer',
            'marketing_penjualan_transfer_detail.no_faktur',
            'marketing_penjualan.kode_pelanggan',
            'nama_pelanggan',
            'marketing_penjualan_transfer.tanggal',
            'bank_pengirim',
            'jumlah as jmlbayar',
            'marketing_penjualan_transfer.jatuh_tempo',
            'marketing_penjualan_transfer.status',
            'historibayartransfer.giro_to_cash'
        );
        $querytransfer->join('marketing_penjualan_transfer', 'marketing_penjualan_transfer_detail.kode_transfer', '=', 'marketing_penjualan_transfer.kode_transfer');
        $querytransfer->leftJoin(
            DB::raw("(
                SELECT marketing_penjualan_historibayar_transfer.no_bukti,kode_transfer,no_faktur,tanggal,giro_to_cash
                FROM marketing_penjualan_historibayar_transfer
                INNER JOIN marketing_penjualan_historibayar ON marketing_penjualan_historibayar_transfer.no_bukti = marketing_penjualan_historibayar.no_bukti
                INNER JOIN marketing_penjualan_historibayar_giro ON marketing_penjualan_historibayar.no_bukti = marketing_penjualan_historibayar_giro.no_bukti
                ) historibayartransfer"),
            function ($join) {
                $join->on('marketing_penjualan_transfer_detail.kode_transfer', '=', 'historibayartransfer.kode_transfer');
                $join->on('marketing_penjualan_transfer_detail.no_faktur', '=', 'historibayartransfer.no_faktur');
            }
        );
        $querytransfer->join('marketing_penjualan', 'marketing_penjualan_transfer_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $querytransfer->join('salesman', 'marketing_penjualan_transfer.kode_salesman', '=', 'salesman.kode_salesman');
        $querytransfer->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
        $querytransfer->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $querytransfer->where('marketing_penjualan.status_sampel', 0);
        $querytransfer->whereBetween('marketing_penjualan_transfer.tanggal', [$request->dari, $request->sampai]);
        if (!$user->hasRole($roles_access_all_cabang)) {
            if (empty($kode_cabang)) {
                if ($user->hasRole('regional sales manager')) {
                    $querytransfer->where('cabang.kode_regional', $user->kode_regional);
                } else {
                    $querytransfer->where('salesman.kode_cabang', $user->kode_cabang);
                }
            } else {
                $querytransfer->where('salesman.kode_cabang', $kode_cabang);
            }
        } else {
            $querytransfer->where('salesman.kode_cabang', $kode_cabang);
        }

        if (!empty($request->kode_salesman)) {
            $querytransfer->where('marketing_penjualan_transfer.kode_salesman', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $querytransfer->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }


        $queryvoucher = Historibayarpenjualan::query();
        $queryvoucher->select(
            'marketing_penjualan_historibayar.no_faktur',
            'marketing_penjualan_historibayar.tanggal',
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'marketing_penjualan.jenis_transaksi',
            'marketing_penjualan_historibayar.jumlah as jmlbayar',
            'marketing_penjualan_historibayar_giro.giro_to_cash',
            'voucher',
            'nama_voucher',
            'marketing_penjualan_historibayar.jenis_bayar',
        );
        $queryvoucher->join('marketing_penjualan', 'marketing_penjualan_historibayar.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $queryvoucher->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $queryvoucher->join('salesman', 'marketing_penjualan_historibayar.kode_salesman', '=', 'salesman.kode_salesman');
        $queryvoucher->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
        $queryvoucher->leftJoin('marketing_penjualan_historibayar_giro', 'marketing_penjualan_historibayar.no_bukti', '=', 'marketing_penjualan_historibayar_giro.no_bukti');
        $queryvoucher->leftJoin('marketing_penjualan_historibayar_transfer', 'marketing_penjualan_historibayar.no_bukti', '=', 'marketing_penjualan_historibayar_transfer.no_bukti');
        $queryvoucher->leftJoin('jenis_voucher', 'marketing_penjualan_historibayar.jenis_voucher', '=', 'jenis_voucher.id');
        $queryvoucher->orderBy('marketing_penjualan_historibayar.tanggal');
        $queryvoucher->orderBy('marketing_penjualan_historibayar.no_faktur');

        $queryvoucher->whereBetween('marketing_penjualan_historibayar.tanggal', [$request->dari, $request->sampai]);
        $queryvoucher->where('marketing_penjualan.status_sampel', 0);
        $queryvoucher->where('voucher', 1);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if (empty($kode_cabang)) {
                if ($user->hasRole('regional sales manager')) {
                    $queryvoucher->where('cabang.kode_regional', $user->kode_regional);
                } else {
                    $queryvoucher->where('salesman.kode_cabang', $user->kode_cabang);
                }
            } else {
                $queryvoucher->where('salesman.kode_cabang', $kode_cabang);
            }
        } else {
            $queryvoucher->where('salesman.kode_cabang', $kode_cabang);
        }

        if (!empty($request->kode_salesman)) {
            $queryvoucher->where('marketing_penjualan_historibayar.kode_salesman', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $queryvoucher->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }


        $data['kasbesar'] = $query->get();
        $data['kasbesargiro'] = $querygiro->get();
        $data['kasbesartransfer'] = $querytransfer->get();
        $data['kasbesarvoucher'] = $queryvoucher->get();
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();
        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Kas Besar LHP  $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.kasbesar_lhp_cetak', $data);
    }


    public function cetakretur(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $qretur = Detailretur::query();
        $qretur->select(
            'marketing_retur.no_retur',
            'marketing_retur.tanggal',
            'marketing_retur.no_faktur',
            'marketing_retur.no_ref',
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'nama_wilayah',
            'hari',
            'produk.nama_produk',
            'produk.isi_pcs_dus',
            'produk.isi_pcs_pack',
            'marketing_retur_detail.jumlah',
            'marketing_retur_detail.harga_dus',
            'marketing_retur_detail.harga_pack',
            'marketing_retur_detail.harga_pcs',
            'marketing_retur_detail.subtotal',
            'marketing_penjualan.jenis_transaksi',
            'marketing_retur.jenis_retur',
            'marketing_retur.status_pajak',
            'marketing_retur.created_at',
            'marketing_retur.updated_at',

        );


        $qretur->addSelect(DB::raw('(SELECT SUM(subtotal) FROM marketing_retur_detail WHERE no_retur = marketing_retur.no_retur) as total'));
        $qretur->join('produk_harga', 'marketing_retur_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $qretur->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');
        $qretur->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
        $qretur->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $qretur->leftJoin(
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$request->dari'
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                WHERE marketing_penjualan.status_sampel = 0
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $qretur->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $qretur->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');
        $qretur->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
        $qretur->leftJoin('marketing_klasifikasi_outlet', 'pelanggan.kode_klasifikasi', 'marketing_klasifikasi_outlet.kode_klasifikasi');
        $qretur->leftJoin('wilayah', 'pelanggan.kode_wilayah', 'wilayah.kode_wilayah');
        $qretur->leftJoin('users', 'marketing_retur.id_user', '=', 'users.id');


        $qretur->whereBetween('marketing_retur.tanggal', [$request->dari, $request->sampai]);
        $qretur->where('marketing_penjualan.status_sampel', 0);
        if (!empty($kode_cabang)) {
            $qretur->where('salesman.kode_cabang', $kode_cabang);
        } else {
            if (!$user->hasRole($roles_access_all_cabang)) {
                if ($user->hasRole('regional sales manager')) {
                    $qretur->where('cabang.kode_regional', $user->kode_regional);
                } else {
                    $qretur->where('salesman.kode_cabang', $user->kode_cabang);
                }
            }
        }
        if (!empty($request->kode_salesman)) {
            $qretur->where('kode_salesman_baru', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $qretur->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }


        $qretur->orderBy('marketing_retur.tanggal');
        $qretur->orderBy('marketing_retur.no_faktur');




        $retur = $qretur->get();


        $data['retur'] = $retur;
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;

        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Laporan Retur  $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.retur_cetak', $data);
    }

    public function cetaktunaikredit(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $query = Detailpenjualan::select(
            'produk_harga.kode_produk',
            'produk.nama_produk',
            'produk.isi_pcs_dus',
            'produk.isi_pcs_pack',
            DB::raw("SUM(IF(jenis_transaksi = 'T', jumlah, 0)) AS qty_tunai"),
            DB::raw("SUM(IF(jenis_transaksi = 'K', jumlah, 0)) AS qty_kredit"),
            DB::raw("SUM(IF(jenis_transaksi = 'T', subtotal, 0)) AS bruto_tunai"),
            DB::raw("SUM(IF(jenis_transaksi = 'K', subtotal, 0)) AS bruto_kredit"),
            DB::raw('SUM(jumlah) as qty_total'),
            DB::raw('SUM(subtotal) as bruto_total')
        );
        $query->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $query->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');
        $query->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $query->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $query->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
        $query->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
        $query->where('marketing_penjualan.status_sampel', 0);
        $query->where('status_promosi', 0);
        $query->where('status_batal', 0);
        if (!empty($kode_cabang)) {
            $query->where('salesman.kode_cabang', $kode_cabang);
        } else {
            if (!$user->hasRole($roles_access_all_cabang)) {
                if ($user->hasRole('regional sales manager')) {
                    $query->where('cabang.kode_regional', $user->kode_regional);
                } else {
                    $query->where('salesman.kode_cabang', $user->kode_cabang);
                }
            }
        }
        if (!empty($request->kode_salesman)) {
            $query->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }


        $query->groupBy('produk_harga.kode_produk', 'produk.nama_produk', 'produk.isi_pcs_dus', 'produk.isi_pcs_pack');
        $query->orderBy('produk_harga.kode_produk');
        $penjualan = $query->get();

        $queryretur = Detailretur::select(
            DB::raw('SUM(IF(jenis_transaksi="T",subtotal,0)) as retur_tunai'),
            DB::raw('SUM(IF(jenis_transaksi="K",subtotal,0)) as retur_kredit'),
            DB::raw('SUM(subtotal) as retur_total')
        );
        $queryretur->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
        //$queryretur->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $queryretur->leftJoin(
            DB::raw("(
                SELECT
                    marketing_penjualan.no_faktur,
                    jenis_transaksi,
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur WHERE tanggal <= '$request->dari'  GROUP BY no_faktur)
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                WHERE marketing_penjualan.status_sampel = 0
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_retur.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );

        $queryretur->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');
        $queryretur->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
        $queryretur->whereBetween('marketing_retur.tanggal', [$request->dari, $request->sampai]);
        $queryretur->where('jenis_retur', 'PF');
        if (!empty($kode_cabang)) {
            $queryretur->where('salesman.kode_cabang', $kode_cabang);
        } else {
            if (!$user->hasRole($roles_access_all_cabang)) {
                if ($user->hasRole('regional sales manager')) {
                    $queryretur->where('cabang.kode_regional', $user->kode_regional);
                } else {
                    $queryretur->where('salesman.kode_cabang', $user->kode_cabang);
                }
            }
        }
        if (!empty($request->kode_salesman)) {
            $queryretur->where('salesman.kode_salesman', $request->kode_salesman);
        }

        //dd($queryretur->get());

        $queryPotongan = Penjualan::select(
            DB::raw('SUM(potongan) as potongan_total'),
            DB::raw('SUM(potongan_istimewa) as potongan_istimewa_total'),
            DB::raw('SUM(penyesuaian) as penyesuaian_total'),
            DB::raw('SUM(ppn) as ppn_total'),
            DB::raw('SUM(IF(jenis_transaksi="T", potongan, 0)) as potongan_tunai'),
            DB::raw('SUM(IF(jenis_transaksi="T", potongan_istimewa, 0)) as potongan_istimewa_tunai'),
            DB::raw('SUM(IF(jenis_transaksi="T", penyesuaian, 0)) as penyesuaian_tunai'),
            DB::raw('SUM(IF(jenis_transaksi="T", ppn, 0)) as ppn_tunai'),
            DB::raw('SUM(IF(jenis_transaksi="K", potongan, 0)) as potongan_kredit'),
            DB::raw('SUM(IF(jenis_transaksi="K", potongan_istimewa, 0)) as potongan_istimewa_kredit'),
            DB::raw('SUM(IF(jenis_transaksi="K", penyesuaian, 0)) as penyesuaian_kredit'),
            DB::raw('SUM(IF(jenis_transaksi="K", ppn, 0)) as ppn_kredit')
        );
        $queryPotongan->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $queryPotongan->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
        $queryPotongan->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
        $queryPotongan->where('marketing_penjualan.status_sampel', 0);
        $queryPotongan->where('status_batal', 0);
        if (!empty($kode_cabang)) {
            $queryPotongan->where('salesman.kode_cabang', $kode_cabang);
        } else {
            if (!$user->hasRole($roles_access_all_cabang)) {
                if ($user->hasRole('regional sales manager')) {
                    $queryPotongan->where('cabang.kode_regional', $user->kode_regional);
                } else {
                    $queryPotongan->where('salesman.kode_cabang', $user->kode_cabang);
                }
            }
        }
        if (!empty($request->kode_salesman)) {
            $queryPotongan->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }


        $data['penjualan'] = $penjualan;
        $data['retur'] = $queryretur->first();
        $data['potongan'] = $queryPotongan->first();
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;

        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();
        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Tunai Kredit  $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.tunaikredit_cetak', $data);
    }

    public function cetakdpp(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $produk = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->select('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
            ->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai])
            ->where('marketing_penjualan.status_sampel', 0)
            ->when(!empty($kode_cabang), function ($query) use ($kode_cabang) {
                return $query->where('salesman.kode_cabang', $kode_cabang);
            })
            ->orderBy('produk_harga.kode_produk')
            ->groupBy('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->toBase()
            ->get();


        $selectColumnkodeproduk = [];
        foreach ($produk as $d) {
            $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '",jumlah,0)) as `qty_' . $d->kode_produk . '`');
        }

        $query = Detailpenjualan::select(
            'marketing_penjualan.tanggal',
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'nama_wilayah',
            'klasifikasi',
            'salesman.nama_salesman',
            ...$selectColumnkodeproduk
        );
        $query->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $query->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $query->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $query->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $query->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
        $query->leftjoin('wilayah', 'pelanggan.kode_wilayah', '=', 'wilayah.kode_wilayah');
        $query->leftjoin('marketing_klasifikasi_outlet', 'pelanggan.kode_klasifikasi', '=', 'marketing_klasifikasi_outlet.kode_klasifikasi');
        $query->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
        $query->where('marketing_penjualan.status_sampel', 0);
        $query->where('status_batal', 0);
        if (!empty($kode_cabang)) {
            $query->where('salesman.kode_cabang', $kode_cabang);
        } else {
            if (!$user->hasRole($roles_access_all_cabang)) {
                if ($user->hasRole('regional sales manager')) {
                    $query->where('cabang.kode_regional', $user->kode_regional);
                } else {
                    $query->where('salesman.kode_cabang', $user->kode_cabang);
                }
            }
        }
        if (!empty($request->kode_salesman)) {
            $query->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $query->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }

        $query->orderBy('marketing_penjualan.tanggal', 'asc');
        $query->orderBy('pelanggan.nama_pelanggan', 'asc');
        $query->groupBy(
            'marketing_penjualan.tanggal',
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'nama_wilayah',
            'klasifikasi',
            'salesman.nama_salesman'
        );
        $data['dpp'] = $query->get();
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();
        $data['produk'] = $produk;

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Data Pengambilan Pelanggan  $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.dpp_cetak', $data);
    }

    public function cetakomsetpelanggan(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }


        if ($request->format_laporan == 1) {


            $qdetailpenjualan = Detailpenjualan::query();
            $qdetailpenjualan->select(
                'marketing_penjualan_detail.no_faktur',
                DB::raw('SUM(CASE WHEN kode_kategori_produk = \'P01\' THEN subtotal ELSE 0 END) as total_aida'),
                DB::raw('SUM(CASE WHEN kode_kategori_produk = \'P02\' THEN subtotal ELSE 0 END) as total_swan'),
                DB::raw('SUM(subtotal) as total_bruto'),
            );
            $qdetailpenjualan->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
            $qdetailpenjualan->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');
            $qdetailpenjualan->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
            $qdetailpenjualan->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
            $qdetailpenjualan->join('salesman', 'pelanggan.kode_salesman', '=', 'salesman.kode_salesman');
            $qdetailpenjualan->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
            $qdetailpenjualan->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
            $qdetailpenjualan->where('marketing_penjualan.status_sampel', 0);
            if (!empty($kode_cabang)) {
                $qdetailpenjualan->where('salesman.kode_cabang', $kode_cabang);
            } else {
                if (!$user->hasRole($roles_access_all_cabang)) {
                    if ($user->hasRole('regional sales manager')) {
                        $qdetailpenjualan->where('cabang.kode_regional', $user->kode_regional);
                    } else {
                        $qdetailpenjualan->where('salesman.kode_cabang', $user->kode_cabang);
                    }
                }
            }
            if (!empty($request->kode_salesman)) {
                $qdetailpenjualan->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
            }

            if (!empty($request->kode_pelanggan)) {
                $qdetailpenjualan->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
            }

            $qdetailpenjualan->groupBy('marketing_penjualan_detail.no_faktur');
            $subqueryDetailpenjualan = $qdetailpenjualan;


            $qretur = Detailretur::query();
            $qretur->select(
                'marketing_retur.no_faktur',
                DB::raw('SUM(CASE WHEN kode_kategori_produk = \'P01\' THEN subtotal ELSE 0 END) as total_retur_aida'),
                DB::raw('SUM(CASE WHEN kode_kategori_produk = \'P02\' THEN subtotal ELSE 0 END) as total__retur_swan'),
                DB::raw('SUM(subtotal) as total_retur')
            );
            $qretur->join('produk_harga', 'marketing_retur_detail.kode_harga', '=', 'produk_harga.kode_harga');
            $qretur->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');
            $qretur->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
            $qretur->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur');
            $qretur->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
            $qretur->join('salesman', 'pelanggan.kode_salesman', '=', 'salesman.kode_salesman');
            $qretur->whereBetween('marketing_retur.tanggal', [$request->dari, $request->sampai]);
            $qretur->where('marketing_penjualan.status_sampel', 0);

            $qretur->where('jenis_retur', 'PF');

            if (!empty($kode_cabang)) {
                $qretur->where('salesman.kode_cabang', $kode_cabang);
            } else {
                if (!$user->hasRole($roles_access_all_cabang)) {
                    if ($user->hasRole('regional sales manager')) {
                        $qretur->where('cabang.kode_regional', $user->kode_regional);
                    } else {
                        $qretur->where('salesman.kode_cabang', $user->kode_cabang);
                    }
                }
            }
            if (!empty($request->kode_salesman)) {
                $qretur->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
            }

            if (!empty($request->kode_pelanggan)) {
                $qretur->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
            }
            $qretur->groupBy('marketing_retur.no_faktur');

            $subqueryReteur = $qretur;



            $query = Penjualan::query();
            $query->select(
                'marketing_penjualan.kode_pelanggan',
                'nama_pelanggan',
                'nama_wilayah',
                'klasifikasi',
                DB::raw('SUM(total_retur) as total_retur'),
                DB::raw('SUM(total_bruto - potongan + penyesuaian + potongan_istimewa + ppn) as total_netto'),
                DB::raw('SUM(total_aida-potongan_aida-peny_aida) as total_netto_aida'),
                DB::raw('SUM(total_swan - potongan_swan - potongan_stick - potongan_sp - potongan_sambal - peny_swan - peny_stick ) as total_netto_swan'),
                DB::raw('SUM(total_bruto - potongan - penyesuaian - potongan_istimewa + ppn - IFNULL(retur.total_retur,0)) as total_bruto'),
                DB::raw('SUM(potongan_istimewa) as total_potongan_istimewa'),
                DB::raw('SUM(ppn) as total_ppn'),
            );




            $query->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
            $query->join('salesman', 'pelanggan.kode_salesman', '=', 'salesman.kode_salesman');
            $query->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
            $query->leftjoin('wilayah', 'pelanggan.kode_wilayah', '=', 'wilayah.kode_wilayah');
            $query->leftjoin('marketing_klasifikasi_outlet', 'pelanggan.kode_klasifikasi', '=', 'marketing_klasifikasi_outlet.kode_klasifikasi');
            $query->leftjoinSub($subqueryDetailpenjualan, 'dp', function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'dp.no_faktur');
            });
            $query->leftjoinSub($subqueryReteur, 'retur', function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'retur.no_faktur');
            });
            $query->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
            $query->where('marketing_penjualan.status_sampel', 0);
            $query->where('status_batal', 0);
            if (!empty($kode_cabang)) {
                $query->where('salesman.kode_cabang', $kode_cabang);
            } else {
                if (!$user->hasRole($roles_access_all_cabang)) {
                    if ($user->hasRole('regional sales manager')) {
                        $query->where('cabang.kode_regional', $user->kode_regional);
                    } else {
                        $query->where('salesman.kode_cabang', $user->kode_cabang);
                    }
                }
            }
            if (!empty($request->kode_salesman)) {
                $query->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
            }

            if (!empty($request->kode_pelanggan)) {
                $query->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
            }
            $query->groupBy(
                'marketing_penjualan.kode_pelanggan',
                'nama_pelanggan',
                'nama_wilayah',
                'klasifikasi',
            );
            $query->orderBy('pelanggan.nama_pelanggan', 'asc');

            $data['omsetpelanggan'] = $query->get();
            $data['dari'] = $request->dari;
            $data['sampai'] = $request->sampai;
            $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
            $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();

            if (isset($_POST['exportButton'])) {
                header("Content-type: application/vnd-ms-excel");
                // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
                header("Content-Disposition: attachment; filename=Rekap Omset Pelanggan $request->dari-$request->sampai.xls");
            }

            return view('marketing.laporan.omsetpelanggan_cetak', $data);
        } else {

            $start = new DateTime($request->dari);
            $end = new DateTime($request->sampai);
            $interval = new DateInterval('P1M'); // Interval 1 bulan
            $period = new DatePeriod($start, $interval, $end->modify('+1 day'));

            $select_bruto = [];
            $select_bruto_tunai = [];
            $select_bruto_kredit = [];

            $select_field_bruto = [];

            $select_potongan = [];
            $select_potongan_tunai = [];
            $select_potongan_kredit = [];

            $select_penyesuaian = [];
            $select_penyesuaian_tunai = [];
            $select_penyesuaian_kredit = [];

            $select_ppn = [];
            $select_ppn_tunai = [];
            $select_ppn_kredit = [];

            $select_field_potongan = [];
            $select_field_penyesuaian = [];
            $select_field_ppn = [];
            foreach ($period as $date) {

                $bulan = $date->format('m');
                $tahun = $date->format('Y');

                // echo $bulan;

                $select_bruto[] = DB::raw("SUM(CASE WHEN MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun THEN subtotal ELSE 0 END) as bruto_$bulan$tahun");

                $select_bruto_tunai[] = DB::raw("SUM(CASE WHEN MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun AND jenis_transaksi='T' THEN subtotal ELSE 0 END) as bruto_tunai_$bulan$tahun");

                $select_bruto_kredit[] = DB::raw("SUM(CASE WHEN MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun AND jenis_transaksi='K' THEN subtotal ELSE 0 END) as bruto_kredit_$bulan$tahun");





                $select_potongan[] = DB::raw("SUM(CASE WHEN MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun THEN potongan ELSE 0 END) as potongan_$bulan$tahun");
                $select_potongan_tunai[] = DB::raw("SUM(CASE WHEN MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun AND jenis_transaksi='T' THEN potongan ELSE 0 END) as potongan_tunai_$bulan$tahun");
                $select_potongan_kredit[] = DB::raw("SUM(CASE WHEN MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun AND jenis_transaksi='K' THEN potongan ELSE 0 END) as potongan_kredit_$bulan$tahun");

                $select_penyesuaian[] = DB::raw("SUM(CASE WHEN MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun THEN penyesuaian ELSE 0 END) as penyesuaian_$bulan$tahun");
                $select_penyesuaian_tunai[] = DB::raw("SUM(CASE WHEN MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun AND jenis_transaksi='T' THEN penyesuaian ELSE 0 END) as penyesuaian_tunai_$bulan$tahun");
                $select_penyesuaian_kredit[] = DB::raw("SUM(CASE WHEN MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun AND jenis_transaksi='K' THEN penyesuaian ELSE 0 END) as penyesuaian_kredit_$bulan$tahun");

                $select_ppn[] = DB::raw("SUM(CASE WHEN MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun THEN ppn ELSE 0 END) as ppn_$bulan$tahun");
                $select_ppn_tunai[] = DB::raw("SUM(CASE WHEN MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun AND jenis_transaksi='T' THEN ppn ELSE 0 END) as ppn_tunai_$bulan$tahun");
                $select_ppn_kredit[] = DB::raw("SUM(CASE WHEN MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun AND jenis_transaksi='K' THEN ppn ELSE 0 END) as ppn_kredit_$bulan$tahun");




                $select_field_bruto[] = DB::raw("SUM(bruto_$bulan$tahun) as bruto_$bulan$tahun");
                $select_field_bruto_tunai[] = DB::raw("SUM(bruto_tunai_$bulan$tahun) as bruto_tunai_$bulan$tahun");
                $select_field_bruto_kredit[] = DB::raw("SUM(bruto_kredit_$bulan$tahun) as bruto_kredit_$bulan$tahun");


                $select_field_potongan[] = "potongan_$bulan$tahun";
                $select_field_potongan_tunai[] = "potongan_tunai_$bulan$tahun";
                $select_field_potongan_kredit[] = "potongan_kredit_$bulan$tahun";

                $select_field_penyesuaian[] = "penyesuaian_$bulan$tahun";
                $select_field_penyesuaian_tunai[] = "penyesuaian_tunai_$bulan$tahun";
                $select_field_penyesuaian_kredit[] = "penyesuaian_kredit_$bulan$tahun";

                $select_field_ppn[] = "ppn_$bulan$tahun";
                $select_field_ppn_tunai[] = "ppn_tunai_$bulan$tahun";
                $select_field_ppn_kredit[] = "ppn_kredit_$bulan$tahun";
            }

            //die;


            $qdetailpenjualan = Detailpenjualan::query();
            $qdetailpenjualan->select(
                'marketing_penjualan_detail.no_faktur',
                ...$select_bruto,
                ...$select_bruto_tunai,
                ...$select_bruto_kredit

            );
            $qdetailpenjualan->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
            $qdetailpenjualan->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');
            $qdetailpenjualan->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
            $qdetailpenjualan->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
            $qdetailpenjualan->join('salesman', 'pelanggan.kode_salesman', '=', 'salesman.kode_salesman');
            $qdetailpenjualan->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
            $qdetailpenjualan->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
            $qdetailpenjualan->where('marketing_penjualan.status_sampel', 0);
            if (!empty($kode_cabang)) {
                $qdetailpenjualan->where('salesman.kode_cabang', $kode_cabang);
            } else {
                if (!$user->hasRole($roles_access_all_cabang)) {
                    if ($user->hasRole('regional sales manager')) {
                        $qdetailpenjualan->where('cabang.kode_regional', $user->kode_regional);
                    } else {
                        $qdetailpenjualan->where('salesman.kode_cabang', $user->kode_cabang);
                    }
                }
            }
            if (!empty($request->kode_salesman)) {
                $qdetailpenjualan->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
            }

            if (!empty($request->kode_pelanggan)) {
                $qdetailpenjualan->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
            }

            $qdetailpenjualan->groupBy('marketing_penjualan_detail.no_faktur');
            $subqueryDetailpenjualan = $qdetailpenjualan;

            $query = Penjualan::query();
            $query->select(
                'marketing_penjualan.kode_pelanggan',
                'nama_pelanggan',
                'limit_pelanggan',
                'nama_wilayah',
                'klasifikasi',
                'nama_salesman',
                ...$select_field_bruto,
                ...$select_field_bruto_tunai,
                ...$select_field_bruto_kredit,


                ...$select_potongan,
                ...$select_potongan_tunai,
                ...$select_potongan_kredit,

                ...$select_penyesuaian,
                ...$select_penyesuaian_tunai,
                ...$select_penyesuaian_kredit,

                ...$select_ppn,
                ...$select_ppn_tunai,
                ...$select_ppn_kredit
            );




            $query->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
            $query->join('salesman', 'pelanggan.kode_salesman', '=', 'salesman.kode_salesman');
            $query->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
            $query->leftjoin('wilayah', 'pelanggan.kode_wilayah', '=', 'wilayah.kode_wilayah');
            $query->leftjoin('marketing_klasifikasi_outlet', 'pelanggan.kode_klasifikasi', '=', 'marketing_klasifikasi_outlet.kode_klasifikasi');
            $query->leftjoinSub($subqueryDetailpenjualan, 'dp', function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'dp.no_faktur');
            });

            $query->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
            $query->where('marketing_penjualan.status_sampel', 0);
            $query->where('status_batal', 0);
            if (!empty($kode_cabang)) {
                $query->where('salesman.kode_cabang', $kode_cabang);
            } else {
                if (!$user->hasRole($roles_access_all_cabang)) {
                    if ($user->hasRole('regional sales manager')) {
                        $query->where('cabang.kode_regional', $user->kode_regional);
                    } else {
                        $query->where('salesman.kode_cabang', $user->kode_cabang);
                    }
                }
            }
            if (!empty($request->kode_salesman)) {
                $query->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
            }

            if (!empty($request->kode_pelanggan)) {
                $query->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
            }
            $query->groupBy(
                'marketing_penjualan.kode_pelanggan',
                'nama_pelanggan',
                'limit_pelanggan',
                'nama_wilayah',
                'klasifikasi',
                'nama_salesman'
            );
            $query->orderBy('pelanggan.nama_pelanggan', 'asc');

            //dd($query->get());
            $data['omsetpelanggan'] = $query->get();
            $data['dari'] = $request->dari;
            $data['sampai'] = $request->sampai;
            $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
            $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();
            if (isset($_POST['exportButton'])) {
                header("Content-type: application/vnd-ms-excel");
                // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
                header("Content-Disposition: attachment; filename=Rekap Omset Pelanggan $request->dari-$request->sampai.xls");
            }
            return view('marketing.laporan.omsetpelanggan_perbulan_cetak', $data);
        }
    }


    public function cetakrekappelanggan(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $produk = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->select('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->join('salesman', 'pelanggan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
            ->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai])
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan_detail.status_promosi', 0)
            ->when(!empty($kode_cabang), function ($query) use ($kode_cabang) {
                return $query->where('salesman.kode_cabang', $kode_cabang);
            })
            ->orderBy('produk_harga.kode_produk')
            ->groupBy('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->get();


        $selectColumnkodeproduk = [];
        foreach ($produk as $d) {
            $selectColumnkodeproduk[] = DB::raw('SUM(IF(produk_harga.kode_produk="' . $d->kode_produk . '",jumlah,0)) as `qty_' . $d->kode_produk . '`');
        }

        $select = [
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'nama_wilayah',
            'klasifikasi',
            DB::raw('COUNT(DISTINCT(kode_sku)) as total_sku'),
            DB::raw('SUM(subtotal) as total_bruto'),
            ...$selectColumnkodeproduk
        ];

        $groupBy = [
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'nama_wilayah',
            'klasifikasi',
        ];

        if ($request->group_by != 'pelanggan') {
            $select[] = 'salesman.nama_salesman';
            $groupBy[] = 'salesman.nama_salesman';
        }

        $query = Detailpenjualan::select($select);
        $query->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $query->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');
        $query->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $query->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $query->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $query->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang');
        $query->leftjoin('wilayah', 'pelanggan.kode_wilayah', '=', 'wilayah.kode_wilayah');
        $query->leftjoin('marketing_klasifikasi_outlet', 'pelanggan.kode_klasifikasi', '=', 'marketing_klasifikasi_outlet.kode_klasifikasi');
        $query->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
        $query->where('marketing_penjualan.status_sampel', 0);
        $query->where('marketing_penjualan_detail.status_promosi', 0);
        $query->where('status_batal', 0);
        if (!empty($kode_cabang)) {
            $query->where('salesman.kode_cabang', $kode_cabang);
        } else {
            if (!$user->hasRole($roles_access_all_cabang)) {
                if ($user->hasRole('regional sales manager')) {
                    $query->where('cabang.kode_regional', $user->kode_regional);
                } else {
                    $query->where('salesman.kode_cabang', $user->kode_cabang);
                }
            }
        }
        if (!empty($request->kode_salesman)) {
            $query->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $query->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }


        $query->orderBy('pelanggan.nama_pelanggan', 'asc');
        $query->groupBy($groupBy);
        $data['rekappelanggan'] = $query->get();
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();
        $data['produk'] = $produk;
        $data['group_by'] = $request->group_by;

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Rekap Pelanggan  $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.rekappelanggan_cetak', $data);
    }

    public function cetakrekapkendaraan(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $query = Detaildpb::query();
        $query->select(
            'gudang_cabang_dpb_detail.kode_produk',
            'produk.nama_produk',
            'produk.isi_pcs_dus',
            DB::raw('SUM(jml_ambil) as jml_ambil'),
            DB::raw('SUM(jml_kembali) as jml_kembali'),
            'mutasigudangcabang.jml_penjualan',
            'mutasigudangcabang.jml_gantibarang',
            'mutasigudangcabang.jml_pelunasanhutangkirim',
            'mutasigudangcabang.jml_promosi',
            'mutasigudangcabang.jml_ttr',
            'gudang_cabang_dpb.kode_kendaraan'
        );
        $query->join('gudang_cabang_dpb', 'gudang_cabang_dpb_detail.no_dpb', '=', 'gudang_cabang_dpb.no_dpb');
        $query->join('produk', 'gudang_cabang_dpb_detail.kode_produk', '=', 'produk.kode_produk');
        $query->join('salesman', 'gudang_cabang_dpb.kode_salesman', '=', 'salesman.kode_salesman');
        $query->leftJoin(
            DB::raw("(
                    SELECT kode_produk,
                    SUM(IF(jenis_mutasi = 'PJ',jumlah,0)) as jml_penjualan,
                    SUM(IF(jenis_mutasi = 'PH',jumlah,0)) as jml_pelunasanhutangkirim,
                    SUM(IF(jenis_mutasi = 'PR',jumlah,0)) as jml_promosi,
                    SUM(IF(jenis_mutasi = 'TR',jumlah,0)) as jml_ttr,
                    SUM(IF(jenis_mutasi = 'GB',jumlah,0)) as jml_gantibarang,
                    SUM(IF(jenis_mutasi = 'RT',jumlah,0)) as jml_retur,
                    SUM(IF(jenis_mutasi = 'PT',jumlah,0)) as jml_pelunasanttr,
                    SUM(IF(jenis_mutasi = 'HK',jumlah,0)) as jml_hutangkirim,
                    kode_kendaraan
                    FROM gudang_cabang_mutasi_detail
                    INNER JOIN gudang_cabang_mutasi ON gudang_cabang_mutasi_detail.no_mutasi = gudang_cabang_mutasi.no_mutasi
                    INNER JOIN gudang_cabang_dpb ON gudang_cabang_mutasi.no_dpb = gudang_cabang_dpb.no_dpb
                    WHERE gudang_cabang_mutasi.tanggal BETWEEN '$request->dari' AND '$request->sampai' AND gudang_cabang_dpb.kode_kendaraan = '$request->kode_kendaraan'
                    GROUP BY kode_produk,kode_kendaraan
                ) mutasigudangcabang"),
            function ($join) {
                $join->on('gudang_cabang_dpb_detail.kode_produk', '=', 'mutasigudangcabang.kode_produk');
            }
        );
        $query->whereBetween('tanggal_ambil', [$request->dari, $request->sampai]);
        $query->where('gudang_cabang_dpb.kode_kendaraan', $request->kode_kendaraan);
        $query->where('salesman.kode_cabang', $kode_cabang);
        $query->orderBy('gudang_cabang_dpb_detail.kode_produk', 'asc');
        $query->groupBy(
            'gudang_cabang_dpb_detail.kode_produk',
            'produk.nama_produk',
            'gudang_cabang_dpb.kode_kendaraan',
            'produk.isi_pcs_dus',
            'jml_penjualan',
            'jml_gantibarang',
            'jml_pelunasanhutangkirim',
            'jml_promosi',
            'jml_ttr'
        );



        $qkendaraan = Dpb::query();
        $qkendaraan->select(
            'gudang_cabang_dpb.tanggal_ambil',
            'kode_kendaraan',
            DB::raw('count(no_dpb) as jml_ambil')
        );
        $qkendaraan->join('salesman', 'gudang_cabang_dpb.kode_salesman', '=', 'salesman.kode_salesman');
        $qkendaraan->where('kode_kendaraan', $request->kode_kendaraan);
        $qkendaraan->where('salesman.kode_cabang', $kode_cabang);
        $qkendaraan->wherebetween('tanggal_ambil', [$request->dari, $request->sampai]);
        $qkendaraan->groupBy('tanggal_ambil', 'kode_kendaraan');
        $qkendaraan->orderBy('tanggal_ambil');



        $data['rekapkendaraan'] = $query->get();
        $data['historikendaraan'] = $qkendaraan->get();
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['kendaraan'] = Kendaraan::where('kode_kendaraan', $request->kode_kendaraan)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Rekap Kendaraan  $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.rekapkendaraan_cetak', $data);
    }



    public function cetakrekapwilayah(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $selectColumns = [];


        for ($i = 1; $i <= 12; $i++) {
            $selectColumns[] = DB::raw('SUM(IF(MONTH(tanggal)=' . $i . ', (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - penyesuaian - potongan_istimewa + ppn, 0)) as bulan_' . $i);
        }
        $query = Penjualan::query();
        $query->select(
            'pelanggan.kode_wilayah',
            'nama_wilayah',
            DB::raw('SUM((SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - penyesuaian - potongan_istimewa + ppn) as total'),
            ...$selectColumns

        );
        $query->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $query->join('wilayah', 'pelanggan.kode_wilayah', '=', 'wilayah.kode_wilayah');
        $query->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $query->whereRaw('YEAR(tanggal)="' . $request->tahun . '"');
        $query->where('marketing_penjualan.status_sampel', 0);
        $query->where('salesman.kode_cabang', $kode_cabang);
        $query->where('status_batal', 0);
        $query->groupBy('pelanggan.kode_wilayah', 'nama_wilayah');
        $query->groupBy('nama_wilayah');

        $data['rekapwilayah'] = $query->get();
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['tahun'] = $request->tahun;

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Rekap Wilayah  $request->tahun.xls");
        }
        return view('marketing.laporan.rekapwilayah_cetak', $data);
    }


    public function cetakanalisatransaksi(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $dari = $request->tahun . '-' . $request->bulan . '-01';
        $sampai = date('Y-m-t', strtotime($dari));

        $querypenjualan = Penjualan::query();
        $querypenjualan->select(
            'marketing_penjualan.kode_pelanggan',
            'nama_pelanggan',
            DB::raw('SUM(IF(DAY(tanggal) BETWEEN 1 AND 7 AND jenis_transaksi="T", (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - penyesuaian - potongan_istimewa + ppn, 0)) as tunai_minggu_1'),
            DB::raw('SUM(IF(DAY(tanggal) BETWEEN 8 AND 14 AND jenis_transaksi="T", (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - penyesuaian - potongan_istimewa + ppn, 0)) as tunai_minggu_2'),
            DB::raw('SUM(IF(DAY(tanggal) BETWEEN 15 AND 21 AND jenis_transaksi="T", (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - penyesuaian - potongan_istimewa + ppn, 0)) as tunai_minggu_3'),
            DB::raw('SUM(IF(DAY(tanggal) BETWEEN 22 AND 31 AND jenis_transaksi="T", (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - penyesuaian - potongan_istimewa + ppn, 0)) as tunai_minggu_4'),

            DB::raw('SUM(IF(DAY(tanggal) BETWEEN 1 AND 7 AND jenis_transaksi="K", (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - penyesuaian - potongan_istimewa + ppn, 0)) as kredit_minggu_1'),
            DB::raw('SUM(IF(DAY(tanggal) BETWEEN 8 AND 14 AND jenis_transaksi="K", (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - penyesuaian - potongan_istimewa + ppn, 0)) as kredit_minggu_2'),
            DB::raw('SUM(IF(DAY(tanggal) BETWEEN 15 AND 21 AND jenis_transaksi="K", (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - penyesuaian - potongan_istimewa + ppn, 0)) as kredit_minggu_3'),
            DB::raw('SUM(IF(DAY(tanggal) BETWEEN 22 AND 31 AND jenis_transaksi="K", (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - penyesuaian - potongan_istimewa + ppn, 0)) as kredit_minggu_4'),

            DB::raw('SUM((SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - penyesuaian - potongan_istimewa + ppn) as total_penjualan'),


            DB::raw('0 as cash_minggu_1'),
            DB::raw('0 as cash_minggu_2'),
            DB::raw('0 as cash_minggu_3'),
            DB::raw('0 as cash_minggu_4'),

            DB::raw('0 as titipan_minggu_1'),
            DB::raw('0 as titipan_minggu_2'),
            DB::raw('0 as titipan_minggu_3'),
            DB::raw('0 as titipan_minggu_4'),

            DB::raw('0 as transfer_minggu_1'),
            DB::raw('0 as transfer_minggu_2'),
            DB::raw('0 as transfer_minggu_3'),
            DB::raw('0 as transfer_minggu_4'),


            DB::raw('0 as giro_minggu_1'),
            DB::raw('0 as giro_minggu_2'),
            DB::raw('0 as giro_minggu_3'),
            DB::raw('0 as giro_minggu_4'),

            DB::raw('0 as total_pembayaran'),
            DB::raw('0 as qty'),

        );
        $querypenjualan->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $querypenjualan->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $querypenjualan->whereBetween('marketing_penjualan.tanggal', [$dari, $sampai]);
        $querypenjualan->where('marketing_penjualan.status_sampel', 0);
        if (!empty($kode_cabang)) {
            $querypenjualan->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $querypenjualan->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }
        $querypenjualan->where('status_batal', 0);
        $querypenjualan->groupBy('marketing_penjualan.kode_pelanggan', 'nama_pelanggan');
        $querypenjualan->groupBy('nama_pelanggan');

        $querypembayaran = Historibayarpenjualan::query();
        $querypembayaran->select(
            'marketing_penjualan.kode_pelanggan',
            'nama_pelanggan',


            DB::raw('0 as tunai_minggu_1'),
            DB::raw('0 as tunai_minggu_2'),
            DB::raw('0 as tunai_minggu_3'),
            DB::raw('0 as tunai_minggu_4'),

            DB::raw('0 as kredit_minggu_1'),
            DB::raw('0 as kredit_minggu_2'),
            DB::raw('0 as kredit_minggu_3'),
            DB::raw('0 as kredit_minggu_4'),

            DB::raw('0 as total_penjualan'),

            DB::raw('SUM(IF(DAY(marketing_penjualan_historibayar.tanggal) BETWEEN 1 AND 7 AND marketing_penjualan_historibayar.jenis_bayar="TN", marketing_penjualan_historibayar.jumlah, 0)) as cash_minggu_1'),
            DB::raw('SUM(IF(DAY(marketing_penjualan_historibayar.tanggal) BETWEEN 8 AND 14 AND marketing_penjualan_historibayar.jenis_bayar="TN", marketing_penjualan_historibayar.jumlah, 0)) as cash_minggu_2'),
            DB::raw('SUM(IF(DAY(marketing_penjualan_historibayar.tanggal) BETWEEN 15 AND 21 AND marketing_penjualan_historibayar.jenis_bayar="TN", marketing_penjualan_historibayar.jumlah, 0)) as cash_minggu_3'),
            DB::raw('SUM(IF(DAY(marketing_penjualan_historibayar.tanggal) BETWEEN 22 AND 31 AND marketing_penjualan_historibayar.jenis_bayar="TN", marketing_penjualan_historibayar.jumlah, 0)) as cash_minggu_4'),

            DB::raw('SUM(IF(DAY(marketing_penjualan_historibayar.tanggal) BETWEEN 1 AND 7 AND marketing_penjualan_historibayar.jenis_bayar="TP", marketing_penjualan_historibayar.jumlah, 0)) as titipan_minggu_1'),
            DB::raw('SUM(IF(DAY(marketing_penjualan_historibayar.tanggal) BETWEEN 8 AND 14 AND marketing_penjualan_historibayar.jenis_bayar="TP", marketing_penjualan_historibayar.jumlah, 0)) as titipan_minggu_2'),
            DB::raw('SUM(IF(DAY(marketing_penjualan_historibayar.tanggal) BETWEEN 15 AND 21 AND marketing_penjualan_historibayar.jenis_bayar="TP", marketing_penjualan_historibayar.jumlah, 0)) as titipan_minggu_3'),
            DB::raw('SUM(IF(DAY(marketing_penjualan_historibayar.tanggal) BETWEEN 22 AND 31 AND marketing_penjualan_historibayar.jenis_bayar="TP", marketing_penjualan_historibayar.jumlah, 0)) as titipan_minggu_4'),

            DB::raw('SUM(IF(DAY(marketing_penjualan_historibayar.tanggal) BETWEEN 1 AND 7 AND marketing_penjualan_historibayar.jenis_bayar="TR", marketing_penjualan_historibayar.jumlah, 0)) as transfer_minggu_1'),
            DB::raw('SUM(IF(DAY(marketing_penjualan_historibayar.tanggal) BETWEEN 8 AND 14 AND marketing_penjualan_historibayar.jenis_bayar="TR", marketing_penjualan_historibayar.jumlah, 0)) as transfer_minggu_2'),
            DB::raw('SUM(IF(DAY(marketing_penjualan_historibayar.tanggal) BETWEEN 15 AND 21 AND marketing_penjualan_historibayar.jenis_bayar="TR", marketing_penjualan_historibayar.jumlah, 0)) as transfer_minggu_3'),
            DB::raw('SUM(IF(DAY(marketing_penjualan_historibayar.tanggal) BETWEEN 22 AND 31 AND marketing_penjualan_historibayar.jenis_bayar="TR", marketing_penjualan_historibayar.jumlah, 0)) as transfer_minggu_4'),

            DB::raw('SUM(IF(DAY(marketing_penjualan_historibayar.tanggal) BETWEEN 1 AND 7 AND marketing_penjualan_historibayar.jenis_bayar="GR", marketing_penjualan_historibayar.jumlah, 0)) as giro_minggu_1'),
            DB::raw('SUM(IF(DAY(marketing_penjualan_historibayar.tanggal) BETWEEN 8 AND 14 AND marketing_penjualan_historibayar.jenis_bayar="GR", marketing_penjualan_historibayar.jumlah, 0)) as giro_minggu_2'),
            DB::raw('SUM(IF(DAY(marketing_penjualan_historibayar.tanggal) BETWEEN 15 AND 21 AND marketing_penjualan_historibayar.jenis_bayar="GR", marketing_penjualan_historibayar.jumlah, 0)) as giro_minggu_3'),
            DB::raw('SUM(IF(DAY(marketing_penjualan_historibayar.tanggal) BETWEEN 22 AND 31 AND marketing_penjualan_historibayar.jenis_bayar="GR", marketing_penjualan_historibayar.jumlah, 0)) as giro_minggu_4'),

            DB::raw('SUM(marketing_penjualan_historibayar.jumlah) as total_pembayaran'),

            DB::raw("0 as qty")
        );
        $querypembayaran->join('marketing_penjualan', 'marketing_penjualan_historibayar.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $querypembayaran->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $querypembayaran->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $querypembayaran->whereBetween('marketing_penjualan_historibayar.tanggal', [$dari, $sampai]);
        $querypembayaran->where('marketing_penjualan.status_sampel', 0);
        if (!empty($kode_cabang)) {
            $querypembayaran->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $querypembayaran->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }
        $querypembayaran->where('status_batal', 0);
        $querypembayaran->groupBy('marketing_penjualan.kode_pelanggan', 'nama_pelanggan');
        $querypembayaran->groupBy('nama_pelanggan');


        $queryqty = Detailpenjualan::query();
        $queryqty->select(
            'marketing_penjualan.kode_pelanggan',
            'nama_pelanggan',
            DB::raw("0 as tunai_minggu_1"),
            DB::raw("0 as tunai_minggu_2"),
            DB::raw("0 as tunai_minggu_3"),
            DB::raw("0 as tunai_minggu_4"),

            DB::raw('0 as kredit_minggu_1'),
            DB::raw('0 as kredit_minggu_2'),
            DB::raw('0 as kredit_minggu_3'),
            DB::raw('0 as kredit_minggu_4'),

            DB::raw('0 as total_penjualan'),

            DB::raw('0 as cash_minggu_1'),
            DB::raw('0 as cash_minggu_2'),
            DB::raw('0 as cash_minggu_3'),
            DB::raw('0 as cash_minggu_4'),

            DB::raw('0 as titipan_minggu_1'),
            DB::raw('0 as titipan_minggu_2'),
            DB::raw('0 as titipan_minggu_3'),
            DB::raw('0 as titipan_minggu_4'),


            DB::raw('0 as transfer_minggu_1'),
            DB::raw('0 as transfer_minggu_2'),
            DB::raw('0 as transfer_minggu_3'),
            DB::raw('0 as transfer_minggu_4'),

            DB::raw('0 as giro_minggu_1'),
            DB::raw('0 as giro_minggu_2'),
            DB::raw('0 as giro_minggu_3'),
            DB::raw('0 as giro_minggu_4'),

            DB::raw('0 as total_pembayaran'),

            DB::raw('SUM(ROUND(jumlah/isi_pcs_dus)) as qty')
        );
        $queryqty->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $queryqty->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');
        $queryqty->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $queryqty->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $queryqty->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $queryqty->whereBetween('marketing_penjualan.tanggal', [$dari, $sampai]);
        $queryqty->where('marketing_penjualan.status_sampel', 0);
        if (!empty($kode_cabang)) {
            $queryqty->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $queryqty->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }
        $queryqty->where('status_batal', 0);
        $queryqty->groupBy('marketing_penjualan.kode_pelanggan', 'nama_pelanggan');
        $queryqty->groupBy('nama_pelanggan');


        $query_analisa = $querypenjualan->unionAll($querypembayaran)->unionAll($queryqty)->get();

        $analisatransaksi = $query_analisa->groupBy('kode_pelanggan', 'nama_pelanggan')
            ->map(function ($item) {
                return [
                    'kode_pelanggan' => $item->first()->kode_pelanggan,
                    'nama_pelanggan' => $item->first()->nama_pelanggan,
                    'tunai_minggu_1' => $item->sum('tunai_minggu_1'),
                    'tunai_minggu_2' => $item->sum('tunai_minggu_2'),
                    'tunai_minggu_3' => $item->sum('tunai_minggu_3'),
                    'tunai_minggu_4' => $item->sum('tunai_minggu_4'),
                    'kredit_minggu_1' => $item->sum('kredit_minggu_1'),
                    'kredit_minggu_2' => $item->sum('kredit_minggu_2'),
                    'kredit_minggu_3' => $item->sum('kredit_minggu_3'),
                    'kredit_minggu_4' => $item->sum('kredit_minggu_4'),
                    'cash_minggu_1' => $item->sum('cash_minggu_1'),
                    'cash_minggu_2' => $item->sum('cash_minggu_2'),
                    'cash_minggu_3' => $item->sum('cash_minggu_3'),
                    'cash_minggu_4' => $item->sum('cash_minggu_4'),
                    'titipan_minggu_1' => $item->sum('titipan_minggu_1'),
                    'titipan_minggu_2' => $item->sum('titipan_minggu_2'),
                    'titipan_minggu_3' => $item->sum('titipan_minggu_3'),
                    'titipan_minggu_4' => $item->sum('titipan_minggu_4'),
                    'transfer_minggu_1' => $item->sum('transfer_minggu_1'),
                    'transfer_minggu_2' => $item->sum('transfer_minggu_2'),
                    'transfer_minggu_3' => $item->sum('transfer_minggu_3'),
                    'transfer_minggu_4' => $item->sum('transfer_minggu_4'),
                    'giro_minggu_1' => $item->sum('giro_minggu_1'),
                    'giro_minggu_2' => $item->sum('giro_minggu_2'),
                    'giro_minggu_3' => $item->sum('giro_minggu_3'),
                    'giro_minggu_4' => $item->sum('giro_minggu_4'),
                    'total_pembayaran' => $item->sum('total_pembayaran'),
                    'total_penjualan' => $item->sum('total_penjualan'),
                    'qty' => $item->sum('qty'),
                ];
            })
            ->sortBy('nama_pelanggan')
            ->values()
            ->all();

        $data['analisatransaksi'] = $analisatransaksi;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();
        $data['bulan'] = $request->bulan;
        $data['tahun'] = $request->tahun;
        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Analisa Transaksi  $request->bulan-$request->tahun.xls");
        }
        return view('marketing.laporan.analisatransaksi_cetak', $data);
    }


    public function cetaktunaitransfer(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $query = Penjualan::query();
        $query->select(
            'marketing_penjualan.no_faktur',
            'tanggal',
            'marketing_penjualan.kode_pelanggan',
            'nama_pelanggan',
            'nama_salesman',
            DB::raw("(SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - penyesuaian - potongan_istimewa + ppn  as total"),
            DB::raw("(SELECT SUM(subtotal) FROM marketing_retur_detail INNER JOIN marketing_retur ON marketing_retur_detail.no_retur= marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur='PF') as totalretur"),
            'totalbayar'
        );

        $query->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $query->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $query->leftJoin(
            DB::raw("(
            SELECT no_faktur, SUM(jumlah) as totalbayar
            FROM marketing_penjualan_historibayar
            WHERE tanggal BETWEEN '$request->dari' AND '$request->sampai'
            GROUP BY no_faktur
        ) historibayar"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'historibayar.no_faktur');
            }
        );
        $query->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
        $query->where('marketing_penjualan.status_sampel', 0);
        $query->where('jenis_transaksi', 'T');
        $query->where('marketing_penjualan.jenis_bayar', 'TR');
        $query->where('marketing_penjualan.status_batal', 0);
        if (!empty($kode_cabang)) {
            $query->where('salesman.kode_cabang', $kode_cabang);
        }

        if (!empty($request->kode_salesman)) {
            $query->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }
        $query->orderBy('marketing_penjualan.tanggal');

        $data['tunaitransfer'] = $query->get();
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();
        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Tunai Transfer  $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.tunaitransfer_cetak', $data);
    }


    public function cetakeffectivecall(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Effective Call  $request->dari-$request->sampai.xls");
        }

        if ($request->formatlaporan == '1') {
            $query = Penjualan::query();
            $query->select(
                'marketing_penjualan.kode_salesman',
                'salesman.nama_salesman',
                DB::raw('COUNT(no_faktur) as total_ec')
            );
            $query->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
            $query->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
            $query->where('marketing_penjualan.status_sampel', 0);
            $query->where('salesman.kode_cabang', $kode_cabang);
            $query->where('status_batal', 0);
            $query->groupBy('marketing_penjualan.kode_salesman', 'salesman.nama_salesman');
            $ec = $query->get();
            $data['ec'] = $ec;
            return view('marketing.laporan.effectivecall_cetak', $data);
        } else {
            $produk = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
                ->select('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
                ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
                ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
                ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
                ->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai])
                ->where('marketing_penjualan.status_sampel', 0)
                ->where('salesman.kode_cabang', $kode_cabang)
                ->orderBy('produk_harga.kode_produk')
                ->groupBy('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
                ->get();

            $selectColumn = [];
            foreach ($produk as $p) {
                $selectColumn[] = DB::raw("SUM(IF(produk_harga.kode_produk = '$p->kode_produk',1,0)) as ec_" . $p->kode_produk);
            }

            $query = Detailpenjualan::query();
            $query->select(
                'marketing_penjualan.kode_salesman',
                'nama_salesman',
                ...$selectColumn
            );
            $query->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
            $query->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
            $query->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
            $query->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
            $query->where('marketing_penjualan.status_sampel', 0);
            $query->where('status_promosi', 0);
            $query->where('status_batal', 0);
            $query->where('salesman.kode_cabang', $kode_cabang);
            $query->groupBy('marketing_penjualan.kode_salesman', 'salesman.nama_salesman');
            $ec = $query->get();
            $data['ec'] = $ec;
            $data['produk'] = $produk;
            return view('marketing.laporan.effectivecall_produk_cetak', $data);
        }
    }

    public function cetakkartupiutang(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $bulan = date('m', strtotime($request->dari));
        $tahun = date('Y', strtotime($request->dari));


        // $saldoawal = Saldoawalpiutangpelanggan::where('bulan', $bulan)->where('tahun', $tahun)->first();
        $saldoawal = Saldoawalpiutangpelanggan::where('tanggal', '<=', $request->dari)->orderBy('tanggal', 'desc')->first();
        $saldoawal_date = $saldoawal->tanggal;

        $querysaldoawal = Detailsaldoawalpiutangpelanggan::query();
        $querysaldoawal->select(
            'marketing_saldoawal_piutang_detail.no_faktur',
            'marketing_penjualan.tanggal',
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'salesman.nama_salesman',
            'wilayah.nama_wilayah',
            'pelanggan.hari',
            'pelanggan.ljt',
            'kode_cabang_baru',
            DB::raw("IFNULL((SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur),0) - potongan - potongan_istimewa - penyesuaian + ppn -  IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal < '$request->dari'),0)
            as total_piutang"),


            DB::raw("IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)- IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal >= '$saldoawal_date' AND marketing_retur.tanggal < '$request->dari'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal >= '$saldoawal_date' AND marketing_penjualan_historibayar.tanggal < '$request->dari'),0) as saldo_awal"),
            DB::raw('0 as bruto'),
            DB::raw('0 as penyesuaian'),
            DB::raw('0 as potongan'),
            DB::raw('0 as potongan_istimewa'),
            DB::raw('0 as ppn'),
            DB::raw("(SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$request->dari' AND '$request->sampai') as retur"),
            DB::raw('0 as netto'),
            DB::raw("(SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$request->dari' AND '$request->sampai') as jmlbayar"),

            DB::raw("(SELECT MAX(tanggal) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal <= '$request->sampai') as last_payment"),

            DB::raw("datediff('$request->sampai', marketing_penjualan.tanggal) as usia_piutang")
        );
        $querysaldoawal->join('marketing_saldoawal_piutang', 'marketing_saldoawal_piutang_detail.kode_saldo_awal', '=', 'marketing_saldoawal_piutang.kode_saldo_awal');
        $querysaldoawal->join('marketing_penjualan', 'marketing_saldoawal_piutang_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $querysaldoawal->leftJoin(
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur WHERE tanggal <= '$request->dari' GROUP BY no_faktur) AND tanggal <= '$request->dari'
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                WHERE marketing_penjualan.status_sampel = 0
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $querysaldoawal->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');
        $querysaldoawal->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $querysaldoawal->join('wilayah', 'pelanggan.kode_wilayah', '=', 'wilayah.kode_wilayah');
        // $querysaldoawal->where('bulan', $bulan);
        // $querysaldoawal->where('tahun', $tahun);
        $querysaldoawal->where('marketing_penjualan.status_sampel', 0);
        $querysaldoawal->where('marketing_saldoawal_piutang.kode_saldo_awal', $saldoawal->kode_saldo_awal);
        $querysaldoawal->whereRaw("IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)- IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal >= '$saldoawal_date' AND marketing_retur.tanggal < '$request->dari'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal >= '$saldoawal_date' AND marketing_penjualan_historibayar.tanggal < '$request->dari'),0) != 0");

        $querysaldoawal->orderBy('marketing_penjualan.tanggal', 'asc');
        $querysaldoawal->orderBy('marketing_penjualan.no_faktur', 'asc');
        if (!empty($kode_cabang)) {
            $querysaldoawal->where('kode_cabang_baru', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $querysaldoawal->where('kode_salesman_baru', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $querysaldoawal->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }

        if ($request->formatlaporan == '1') {
            $querysaldoawal->whereRaw("datediff('$request->sampai', marketing_penjualan.tanggal) > 30");
        } else if ($request->formatlaporan == '2') {
            $querysaldoawal->whereRaw("datediff('$request->sampai', marketing_penjualan.tanggal) <= 30");
        }


        $querysaldoawalbulanini = Penjualan::query();
        $querysaldoawalbulanini->select(
            'marketing_penjualan.no_faktur',
            'marketing_penjualan.tanggal',
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'salesman.nama_salesman',
            'wilayah.nama_wilayah',
            'pelanggan.hari',
            'pelanggan.ljt',
            'kode_cabang_baru',


            DB::raw("IFNULL((SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur),0) - potongan - potongan_istimewa - penyesuaian + ppn -  IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal >= '$saldoawal_date' AND marketing_retur.tanggal < '$request->dari'),0)
            as total_piutang"),


            DB::raw("IFNULL((SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur),0) - potongan - potongan_istimewa - penyesuaian + ppn -  IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal >= '$saldoawal_date' AND marketing_retur.tanggal < '$request->dari'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal >= '$saldoawal_date' AND marketing_penjualan_historibayar.tanggal < '$request->dari'),0)
            as saldo_awal"),

            DB::raw('0 as bruto'),
            DB::raw('0 as penyesuaian'),
            DB::raw('0 as potongan'),
            DB::raw('0 as potongan_istimewa'),
            DB::raw('0 as ppn'),

            DB::raw("(SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$request->dari' AND '$request->sampai') as retur"),
            DB::raw('0 as netto'),

            DB::raw("(SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$request->dari' AND '$request->sampai') as jmlbayar"),

            DB::raw("(SELECT MAX(tanggal) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal <= '$request->sampai') as last_payment"),

            DB::raw("datediff('$request->sampai', marketing_penjualan.tanggal) as usia_piutang")
        );
        $querysaldoawalbulanini->leftJoin(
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$request->dari'
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                WHERE marketing_penjualan.status_sampel = 0
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $querysaldoawalbulanini->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');
        $querysaldoawalbulanini->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $querysaldoawalbulanini->join('wilayah', 'pelanggan.kode_wilayah', '=', 'wilayah.kode_wilayah');
        $querysaldoawalbulanini->where('marketing_penjualan.tanggal', '>=', $saldoawal_date);
        $querysaldoawalbulanini->where('marketing_penjualan.tanggal', '<', $request->dari);
        $querysaldoawalbulanini->where('marketing_penjualan.status_sampel', 0);
        $querysaldoawalbulanini->where('jenis_transaksi', 'K');
        $querysaldoawalbulanini->where('status_batal', 0);
        $querysaldoawalbulanini->whereRaw("IFNULL((SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur),0) - potongan - potongan_istimewa - penyesuaian + ppn -  IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal >= '$saldoawal_date' AND marketing_retur.tanggal < '$request->dari'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal >= '$saldoawal_date' AND marketing_penjualan_historibayar.tanggal < '$request->dari'),0) != 0");
        if (!empty($kode_cabang)) {
            $querysaldoawalbulanini->where('kode_cabang_baru', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $querysaldoawalbulanini->where('kode_salesman_baru', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $querysaldoawalbulanini->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }
        if ($request->formatlaporan == '1') {
            $querysaldoawalbulanini->whereRaw("datediff('$request->sampai', marketing_penjualan.tanggal) > 30");
        } else if ($request->formatlaporan == '2') {
            $querysaldoawalbulanini->whereRaw("datediff('$request->sampai', marketing_penjualan.tanggal) <= 30");
        }

        $querysaldoawalbulanini->orderBy('marketing_penjualan.tanggal', 'asc');



        $querypenjualan = Penjualan::query();
        $querypenjualan->select(
            'marketing_penjualan.no_faktur',
            'marketing_penjualan.tanggal',
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'salesman.nama_salesman',
            'wilayah.nama_wilayah',
            'pelanggan.hari',
            'pelanggan.ljt',
            'kode_cabang_baru',


            DB::raw("IFNULL((SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur),0) - potongan - potongan_istimewa - penyesuaian + ppn -  IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$request->dari' AND '$request->sampai'),0)
            as total_piutang"),


            DB::raw('0 as saldo_awal'),

            DB::raw('(SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) as bruto'),
            'penyesuaian',
            'potongan',
            'potongan_istimewa',
            'ppn',

            DB::raw("(SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$request->dari' AND '$request->sampai') as retur"),

            DB::raw("((SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) ) as netto"),

            DB::raw("(SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$request->dari' AND '$request->sampai') as jmlbayar"),

            DB::raw("(SELECT MAX(tanggal) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$request->dari' AND '$request->sampai') as last_payment"),

            DB::raw("datediff('$request->sampai', marketing_penjualan.tanggal) as usia_piutang")
        );
        $querypenjualan->leftJoin(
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$request->dari'
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $querypenjualan->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');
        $querypenjualan->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $querypenjualan->join('wilayah', 'pelanggan.kode_wilayah', '=', 'wilayah.kode_wilayah');
        $querypenjualan->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
        $querypenjualan->where('marketing_penjualan.status_sampel', 0);
        $querypenjualan->where('jenis_transaksi', 'K');
        $querypenjualan->where('status_batal', 0);
        if (!empty($kode_cabang)) {
            $querypenjualan->where('kode_cabang_baru', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $querypenjualan->where('kode_salesman_baru', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $querypenjualan->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }

        if ($request->formatlaporan == '1') {
            $querypenjualan->whereRaw("datediff('$request->sampai', marketing_penjualan.tanggal) > 30");
        } else if ($request->formatlaporan == '2') {
            $querypenjualan->whereRaw("datediff('$request->sampai', marketing_penjualan.tanggal) <= 30");
        }
        $querypenjualan->orderBy('marketing_penjualan.tanggal', 'asc');


        // dd($querypenjualan->get());

        $querykartupiutang = $querysaldoawal->unionAll($querysaldoawalbulanini)->unionAll($querypenjualan)->orderBy('tanggal')->orderBy('no_faktur')->get();



        $data['kartupiutang'] = $querykartupiutang;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Kartu Piutang  $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.kartupiutang_cetak', $data);
    }


    public function cetakaup(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }



        // $saldoawal = Saldoawalpiutangpelanggan::where('bulan', $bulan)->where('tahun', $tahun)->first();
        $saldoawal = Saldoawalpiutangpelanggan::where('tanggal', '<=', $request->tanggal)->orderBy('tanggal', 'desc')->first();
        $saldoawal_date = $saldoawal->tanggal;

        $querysaldoawal = Detailsaldoawalpiutangpelanggan::query();
        $querysaldoawal->select(
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'salesman.nama_salesman',
            'wilayah.nama_wilayah',
            'pelanggan.ljt',



            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 0 and 15,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_0_15"),



            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 16 and 31,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_16_31"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 32 and 45,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_32_45"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 46 and 60,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_46_60"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 61 and 90,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_61_90"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 91 and 180,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_91_180"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 181 and 360,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_181_360"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 361 and 720,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_361_720"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) > 720,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_lebih_720"),

            DB::raw("SUM( IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)- IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0)) as total")
        );
        $querysaldoawal->join('marketing_saldoawal_piutang', 'marketing_saldoawal_piutang_detail.kode_saldo_awal', '=', 'marketing_saldoawal_piutang.kode_saldo_awal');
        $querysaldoawal->join('marketing_penjualan', 'marketing_saldoawal_piutang_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $querysaldoawal->leftJoin(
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$request->tanggal'
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                WHERE marketing_penjualan.status_sampel = 0
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $querysaldoawal->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');
        $querysaldoawal->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $querysaldoawal->join('wilayah', 'pelanggan.kode_wilayah', '=', 'wilayah.kode_wilayah');

        // $querysaldoawal->where('bulan', $bulan);
        // $querysaldoawal->where('tahun', $tahun);
        $querysaldoawal->where('marketing_saldoawal_piutang.kode_saldo_awal', $saldoawal->kode_saldo_awal);
        $querysaldoawal->where('marketing_penjualan.status_sampel', 0);
        if (!empty($kode_cabang)) {
            $querysaldoawal->where('kode_cabang_baru', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $querysaldoawal->where('kode_salesman_baru', $request->kode_salesman);
        }

        if (!empty($request->kode_pelanggan)) {
            $querysaldoawal->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }

        $querysaldoawal->groupBy(
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'salesman.nama_salesman',
            'wilayah.nama_wilayah',
            'pelanggan.ljt',
        );




        $querypenjualan = Penjualan::query();
        $querypenjualan->select(
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'salesman.nama_salesman',
            'wilayah.nama_wilayah',
            'pelanggan.ljt',

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 0 and 15,
            (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_0_15"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 16 and 31,
        (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
        INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_16_31"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 32 and 45,
        (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
        INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_32_45"),


            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 46 and 60,
        (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
        INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_46_60"),


            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 61 and 90,
        (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
        INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_61_90"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 91 and 180,
        (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
        INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_91_180"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 181 and 360,
        (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
        INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_181_360"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 361 and 720,
        (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
        INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_361_720"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal)  > 720,
        (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
        INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_lebih_720"),

            DB::raw("SUM((SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0)) as total")



        );
        $querypenjualan->leftJoin(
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$request->tanggal'
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                WHERE marketing_penjualan.status_sampel = 0
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $querypenjualan->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');
        $querypenjualan->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $querypenjualan->join('wilayah', 'pelanggan.kode_wilayah', '=', 'wilayah.kode_wilayah');
        $querypenjualan->whereBetween('marketing_penjualan.tanggal', [$saldoawal_date, $request->tanggal]);
        $querypenjualan->where('marketing_penjualan.status_sampel', 0);
        $querypenjualan->where('jenis_transaksi', 'K');
        $querypenjualan->where('status_batal', 0);
        if (!empty($kode_cabang)) {
            $querypenjualan->where('kode_cabang_baru', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $querypenjualan->where('kode_salesman_baru', $request->kode_salesman);
        }


        if (!empty($request->kode_pelanggan)) {
            $querypenjualan->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
        }

        $querypenjualan->groupBy(
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'salesman.nama_salesman',
            'wilayah.nama_wilayah',
            'pelanggan.ljt',
        );


        $queryaup = $querysaldoawal->unionAll($querypenjualan)->get();

        $data['aup'] = $queryaup->groupBy('kode_pelanggan')
            ->map(function ($item) {
                return [
                    'kode_pelanggan' => $item->first()->kode_pelanggan,
                    'nama_pelanggan' => $item->first()->nama_pelanggan,
                    'nama_salesman' => $item->first()->nama_salesman,
                    'nama_wilayah' => $item->first()->nama_wilayah,
                    'ljt' => $item->first()->ljt,

                    'umur_0_15' => $item->sum(function ($row) {
                        return $row->umur_0_15;
                    }),
                    'umur_16_31' => $item->sum(function ($row) {
                        return $row->umur_16_31;
                    }),

                    'umur_32_45' => $item->sum(function ($row) {
                        return $row->umur_32_45;
                    }),
                    'umur_46_60' => $item->sum(function ($row) {
                        return $row->umur_46_60;
                    }),
                    'umur_61_90' => $item->sum(function ($row) {
                        return $row->umur_61_90;
                    }),
                    'umur_91_180' => $item->sum(function ($row) {
                        return $row->umur_91_180;
                    }),
                    'umur_181_360' => $item->sum(function ($row) {
                        return $row->umur_181_360;
                    }),

                    'umur_361_720' => $item->sum(function ($row) {
                        return $row->umur_361_720;
                    }),

                    'umur_lebih_720' => $item->sum(function ($row) {
                        return $row->umur_lebih_720;
                    }),

                    'total' => $item->sum(function ($row) {
                        return $row->total;
                    }),

                ];
            })
            ->sortBy('nama_pelanggan')
            ->values()
            ->all();


        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();
        $data['tanggal'] = $request->tanggal;

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=AUP  $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.aup_cetak', $data);
    }

    public function cetaklebihsatufaktur(Request $request)
    {

        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }



        //Cari Pelanggan Yang Memiliki Lebih dari 2 faktur
        $qpelangganBelumlunas2faktur = Penjualan::query();
        $qpelangganBelumlunas2faktur->select('kode_pelanggan');
        $qpelangganBelumlunas2faktur->groupBy('kode_pelanggan');
        $qpelangganBelumlunas2faktur->join('salesman', 'salesman.kode_salesman', '=', 'marketing_penjualan.kode_salesman');
        $qpelangganBelumlunas2faktur->where('status_batal', 0);
        $qpelangganBelumlunas2faktur->where('marketing_penjualan.status_sampel', 0);
        // $qpelangganBelumlunas2faktur->where('status', 0);
        $qpelangganBelumlunas2faktur->whereRaw("(SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - penyesuaian - potongan_istimewa + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal <= '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal <= '$request->tanggal'),0)  > 0");
        $qpelangganBelumlunas2faktur->where('marketing_penjualan.tanggal', '<=', $request->tanggal);
        $qpelangganBelumlunas2faktur->having(DB::raw('COUNT(no_faktur)'), '>', 1);
        if (!empty($kode_cabang)) {
            $qpelangganBelumlunas2faktur->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $qpelangganBelumlunas2faktur->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        $pelangganBelumlunas2faktur = $qpelangganBelumlunas2faktur->get();
        $kode_pelanggan = [];
        foreach ($pelangganBelumlunas2faktur as $d) {
            $kode_pelanggan[] = $d->kode_pelanggan;
        }

        //dd($kode_pelanggan);

        // dd($kode_pelanggan);
        //Tampilkan Fakturnya
        $query = Penjualan::query();
        $query->select(
            'marketing_penjualan.no_faktur',
            'tanggal',
            'marketing_penjualan.kode_pelanggan',
            'nama_pelanggan',
            'nama_wilayah',
            'keterangan',
            DB::raw("(SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - penyesuaian - potongan_istimewa + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal <= '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal <= '$request->tanggal'),0) as sisa_piutang")
        );
        $query->join('salesman', 'salesman.kode_salesman', '=', 'marketing_penjualan.kode_salesman');
        $query->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $query->join('wilayah', 'pelanggan.kode_wilayah', '=', 'wilayah.kode_wilayah');
        $query->where('status_batal', 0);
        $query->where('marketing_penjualan.status_sampel', 0);

        $query->whereRaw("(SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - penyesuaian - potongan_istimewa + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal <= '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal <= '$request->tanggal'),0)  > 0");

        $query->whereIn('marketing_penjualan.kode_pelanggan', $kode_pelanggan);
        $query->where('marketing_penjualan.tanggal', '<=', $request->tanggal);
        if (!empty($kode_cabang)) {
            $query->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $query->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }
        $query->orderBy('marketing_penjualan.kode_pelanggan');
        $query->orderBy('marketing_penjualan.tanggal');

        $lebihsatufaktur = $query->get();
        $data['lebihsatufaktur'] = $lebihsatufaktur;
        $data['tanggal'] = $request->tanggal;
        $data['cabang'] = Cabang::where('kode_cabang', $request->kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();
        return view('marketing.laporan.lebihsatufaktur_cetak', $data);
    }


    public function cetaklhp(Request $request)
    {

        $request->validate([
            'kode_salesman' => 'required',
            'tanggal' => 'required'
        ]);

        if (lockreport($request->tanggal) == "error") {
            return Redirect::back()->with(messageError('Data Tidak Ditemukan'));
        }

        $produk = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->select('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
            ->where('marketing_penjualan.tanggal', $request->tanggal)
            ->where('marketing_penjualan.kode_salesman', $request->kode_salesman)
            ->where('marketing_penjualan.status_sampel', 0)
            ->orderBy('produk_harga.kode_produk')
            ->groupBy('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->get();


        $selectColumnkodeproduk = [];
        $selectColumnkodeprodukhb = [];
        foreach ($produk as $d) {
            $selectColumnkodeproduk[] = DB::raw('SUM(IF(kode_produk="' . $d->kode_produk . '",jumlah,0)) as `qty_' . $d->kode_produk . '`');
            $selectColumnkodeprodukhb[] = DB::raw('SUM(0) as `qty_' . $d->kode_produk . '`');
        }


        $qdetailpenjualan = Detailpenjualan::query();
        $qdetailpenjualan->select(
            'marketing_penjualan_detail.no_faktur',
            'nama_pelanggan',
            DB::raw("SUM(0) as jml_tunai"),
            DB::raw("SUM(IF(jenis_transaksi='K',subtotal,0)) - IF(jenis_transaksi='K',potongan + potongan_istimewa + penyesuaian - ppn,0)  as jml_kredit"),
            DB::raw("SUM(0) as jml_titipan"),
            DB::raw("SUM(0) as jml_giro"),
            DB::raw("SUM(0) as jml_transfer"),
            DB::raw("SUM(0) as jml_voucher"),
            'status_batal',

            ...$selectColumnkodeproduk

        );
        $qdetailpenjualan->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $qdetailpenjualan->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $qdetailpenjualan->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $qdetailpenjualan->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        $qdetailpenjualan->where('marketing_penjualan.tanggal', $request->tanggal);
        $qdetailpenjualan->where('marketing_penjualan.status_sampel', 0);
        $qdetailpenjualan->groupBy(
            'marketing_penjualan_detail.no_faktur',
            'nama_pelanggan',
            'status_batal',
            'jenis_transaksi',
            'potongan',
            'potongan_istimewa',
            'penyesuaian',
            'ppn'
        );
        $qdetailpenjualan->orderBy('marketing_penjualan_detail.no_faktur');



        $qhistoribayar = Historibayarpenjualan::query();
        $qhistoribayar->select(
            'marketing_penjualan_historibayar.no_faktur',
            'nama_pelanggan',
            DB::raw("SUM(IF(marketing_penjualan_historibayar.jenis_bayar = 'TN' AND voucher='0',jumlah,0)) as jml_tunai"),
            DB::raw("SUM(0) as jml_kredit"),
            DB::raw("SUM(IF( marketing_penjualan_historibayar.jenis_bayar = 'TP' AND voucher = '0',jumlah,0)) as jml_titipan"),
            DB::raw("SUM(0) as jml_giro"),
            DB::raw("SUM(0) as jml_transfer"),
            DB::raw("SUM(IF( marketing_penjualan_historibayar.voucher = '1',jumlah,0)) as jml_voucher"),
            DB::raw('0 as status_batal'),
            ...$selectColumnkodeprodukhb
        );
        $qhistoribayar->join('marketing_penjualan', 'marketing_penjualan_historibayar.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $qhistoribayar->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $qhistoribayar->whereNotIN('marketing_penjualan_historibayar.jenis_bayar', ['TR', 'GR']);

        $qhistoribayar->where('marketing_penjualan_historibayar.kode_salesman', $request->kode_salesman);
        $qhistoribayar->where('marketing_penjualan_historibayar.tanggal', $request->tanggal);
        $qhistoribayar->where('marketing_penjualan.status_sampel', 0);
        $qhistoribayar->groupBy('marketing_penjualan_historibayar.no_faktur', 'nama_pelanggan', 'status_batal');


        $qgiro = Detailgiro::query();
        $qgiro->select(
            'no_faktur',
            'nama_pelanggan',
            DB::raw("SUM(0) as jml_tunai"),
            DB::raw("SUM(0) as jml_kredit"),
            DB::raw("SUM(0) as jml_titipan"),
            DB::raw("SUM(jumlah) as jml_giro"),
            DB::raw("SUM(0) as jml_transfer"),
            DB::raw("SUM(0) as jml_voucher"),
            DB::raw('0 as status_batal'),
            ...$selectColumnkodeprodukhb
        );
        $qgiro->join('marketing_penjualan_giro', 'marketing_penjualan_giro_detail.kode_giro', '=', 'marketing_penjualan_giro.kode_giro');
        $qgiro->join('pelanggan', 'marketing_penjualan_giro.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $qgiro->where('marketing_penjualan_giro.kode_salesman', $request->kode_salesman);
        $qgiro->where('marketing_penjualan_giro.tanggal', $request->tanggal);
        $qgiro->groupBy('marketing_penjualan_giro_detail.no_faktur', 'nama_pelanggan', 'status_batal');

        $qtransfer = Detailtransfer::query();
        $qtransfer->select(
            'no_faktur',
            'nama_pelanggan',
            DB::raw("SUM(0) as jml_tunai"),
            DB::raw("SUM(0) as jml_kredit"),
            DB::raw("SUM(0) as jml_titipan"),
            DB::raw("SUM(0) as jml_giro"),
            DB::raw("SUM(jumlah) as jml_transfer"),
            DB::raw("SUM(0) as jml_voucher"),
            DB::raw('0 as status_batal'),
            ...$selectColumnkodeprodukhb
        );
        $qtransfer->join('marketing_penjualan_transfer', 'marketing_penjualan_transfer_detail.kode_transfer', '=', 'marketing_penjualan_transfer.kode_transfer');
        $qtransfer->join('pelanggan', 'marketing_penjualan_transfer.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $qtransfer->where('marketing_penjualan_transfer.kode_salesman', $request->kode_salesman);
        $qtransfer->where('marketing_penjualan_transfer.tanggal', $request->tanggal);
        $qtransfer->groupBy('marketing_penjualan_transfer_detail.no_faktur', 'nama_pelanggan', 'status_batal');

        $query_lhp = $qdetailpenjualan->unionAll($qhistoribayar)->unionAll($qgiro)->unionAll($qtransfer)->get();
        $lhp = $query_lhp->groupBy('no_faktur', 'nama_pelanggan')
            ->map(function ($item) use ($produk) {
                $result = [
                    'no_faktur' => $item->first()->no_faktur,
                    'nama_pelanggan' => $item->first()->nama_pelanggan,
                    'jml_tunai' => $item->sum('jml_tunai'),
                    'jml_kredit' => $item->sum('jml_kredit'),
                    'jml_titipan' => $item->sum('jml_titipan'),
                    'jml_giro' => $item->sum('jml_giro'),
                    'jml_transfer' => $item->sum('jml_transfer'),
                    'jml_voucher' => $item->sum('jml_voucher'),
                    'status_batal' => $item->first()->status_batal,
                ];
                foreach ($produk as $p) {
                    $result['qty_' . $p->kode_produk] = $item->sum('qty_' . $p->kode_produk);
                }

                return $result;
            })
            ->sortBy('no_faktur')
            ->values()
            ->all();

        $detailproduk = Detailpenjualan::join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
            ->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->select('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack', DB::raw('SUM(jumlah) as qty'))
            ->where('marketing_penjualan.kode_salesman', $request->kode_salesman)
            ->where('marketing_penjualan.tanggal', $request->tanggal)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('status_batal', 0)
            ->groupBy('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->orderBy('produk_harga.kode_produk')
            ->get();
        $data['detailproduk'] = $detailproduk;
        $data['lhp'] = $lhp;
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();
        $data['cabang'] = Cabang::where('kode_cabang', $data['salesman']->kode_cabang)->first();
        $data['tanggal'] = $request->tanggal;
        $data['produk'] = $produk;
        return view('marketing.laporan.lhp_cetak', $data);
    }

    public function cetakdppp(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $lastyear = $request->tahun - 1;
        $start_date_lastyear = $lastyear . "-" . $request->bulan . "-01";
        $end_date_lastyear = date('Y-m-t', strtotime($start_date_lastyear));

        $start_date = $request->tahun . "-" . $request->bulan . "-01";
        $end_date = date('Y-m-t', strtotime($start_date));

        $start_year_date_lastyear = $lastyear . "-01-01";
        $start_year_date = $request->tahun . "-01-01";

        $produk_now = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->select('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
            ->whereBetween('marketing_penjualan.tanggal', [$start_date, $end_date])
            ->where('marketing_penjualan.status_sampel', 0)
            ->orderBy('produk_harga.kode_produk')
            ->groupBy('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack');

        $produk_last = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->select('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
            ->whereBetween('marketing_penjualan.tanggal', [$start_date_lastyear, $end_date_lastyear])
            ->where('marketing_penjualan.status_sampel', 0)
            ->orderBy('produk_harga.kode_produk')
            ->groupBy('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack');


        $qproduk = $produk_now->unionAll($produk_last)->get();

        $produk = $qproduk->groupBy('kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->map(function ($item) {
                return [
                    'kode_produk' => $item->first()->kode_produk,
                    'nama_produk' => $item->first()->nama_produk,
                    'isi_pcs_dus' => $item->first()->isi_pcs_dus,
                ];
            })
            ->sortBy('nama_produk')
            ->values()
            ->all();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Laporan Data Pertumbuhan Produk $request->bulan - $request->tahun.xls");
        }
        if (empty($kode_cabang) && $user->hasRole($roles_access_all_cabang) || $user->hasRole('regional sales manager')) {
            return $this->cetakdppallcabang($request, $produk);
        } else {
            return $this->cetakdppcabang($request, $produk, $kode_cabang);
        }
    }

    public function cetakdppallcabang(Request $request, $produk)
    {

        $user = User::findorfail(auth()->user()->id);
        $lastyear = $request->tahun - 1;
        $start_date_lastyear = $lastyear . "-" . $request->bulan . "-01";
        $end_date_lastyear = date('Y-m-t', strtotime($start_date_lastyear));

        $start_date = $request->tahun . "-" . $request->bulan . "-01";
        $end_date = date('Y-m-t', strtotime($start_date));

        $start_year_date_lastyear = $lastyear . "-01-01";
        $start_year_date = $request->tahun . "-01-01";

        $formatlaporan = $request->formatlaporan;

        $selectColumnproduklastyear = [];
        $selectcolumnproduk = [];
        $selectColumntarget = [];
        foreach ($produk as $d) {
            $selectColumnproduklastyear[] = DB::raw('SUM(0) as `realisasi_' . $d['kode_produk'] . '`');
            $selectColumnproduklastyear[] = DB::raw('SUM(0) as `realisasi_sampaidengan_' . $d['kode_produk'] . '`');

            $selectColumnproduklastyear[] = DB::raw('SUM(IF(produk_harga.kode_produk="' . $d['kode_produk'] . '" AND marketing_penjualan.tanggal BETWEEN "' . $start_date_lastyear . '" AND "' . $end_date_lastyear . '", marketing_penjualan_detail.jumlah, 0))  as `realisasi_lastyear_' . $d['kode_produk'] . '`');
            $selectColumnproduklastyear[] = DB::raw('SUM(IF(marketing_penjualan.tanggal BETWEEN "' . $start_year_date_lastyear . '" AND "' . $end_date_lastyear . '" AND produk_harga.kode_produk="' . $d['kode_produk'] . '", marketing_penjualan_detail.jumlah, 0)) as `realisasi_lastyear_sampaidengan_' . $d['kode_produk'] . '`');
            $selectColumnproduklastyear[] = DB::raw('SUM(0) as `target_' . $d['kode_produk'] . '`');
            $selectColumnproduklastyear[] = DB::raw('SUM(0) as `target_sampaidengan_' . $d['kode_produk'] . '`');


            $selectcolumnproduk[] = DB::raw('SUM(IF(produk_harga.kode_produk="' . $d['kode_produk'] . '" AND marketing_penjualan.tanggal BETWEEN "' . $start_date . '" AND "' . $end_date . '", marketing_penjualan_detail.jumlah, 0))  as `realisasi_' . $d['kode_produk'] . '`');

            $selectcolumnproduk[] = DB::raw('SUM(IF(marketing_penjualan.tanggal BETWEEN "' . $start_year_date . '" AND "' . $end_date . '" AND produk_harga.kode_produk="' . $d['kode_produk'] . '", marketing_penjualan_detail.jumlah, 0)) as `realisasi_sampaidengan_' . $d['kode_produk'] . '`');

            $selectcolumnproduk[] = DB::raw('SUM(0) as `realisasi_lastyear_' . $d['kode_produk'] . '`');
            $selectcolumnproduk[] = DB::raw('SUM(0) as `realisasi_lastyear_sampaidengan_' . $d['kode_produk'] . '`');
            $selectcolumnproduk[] = DB::raw('SUM(0) as `target_' . $d['kode_produk'] . '`');
            $selectcolumnproduk[] = DB::raw('SUM(0) as `target_sampaidengan_' . $d['kode_produk'] . '`');

            $selectColumntarget[] = DB::raw('SUM(0) as `realisasi_' . $d['kode_produk'] . '`');
            $selectColumntarget[] = DB::raw('SUM(0) as `realisasi_sampaidengan_' . $d['kode_produk'] . '`');
            $selectColumntarget[] = DB::raw('SUM(0) as `realisasi_lastyear_' . $d['kode_produk'] . '`');
            $selectColumntarget[] = DB::raw('SUM(0) as `realisasi_lastyear_sampaidengan_' . $d['kode_produk'] . '`');
            $selectColumntarget[] = DB::raw('SUM(IF(kode_produk="' . $d['kode_produk'] . '" AND bulan="' . $request->bulan . '",jumlah,0)) as `target_' . $d['kode_produk'] . '`');
            $selectColumntarget[] = DB::raw('SUM(IF(kode_produk="' . $d['kode_produk'] . '" AND bulan BETWEEN 1 AND ' . $request->bulan . ',jumlah,0)) as `target_sampaidengan_' . $d['kode_produk'] . '`');
        }

        $penjualanlastyear = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->select(
                'salesman.kode_cabang',
                'cabang.nama_cabang',
                ...$selectColumnproduklastyear
            )

            ->whereBetween('marketing_penjualan.tanggal', [$start_year_date_lastyear, $end_date_lastyear])
            ->when($user->hasRole('regional sales manager'), function ($query) {
                return $query->where('cabang.kode_regional', auth()->user()->kode_regional);
            })
            ->where('status_promosi', 0)
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->groupBy('salesman.kode_cabang', 'nama_cabang');

        //dd($penjualanlastyear->get());
        $penjualan = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->select(
                'salesman.kode_cabang',
                'cabang.nama_cabang',
                ...$selectcolumnproduk
            )


            ->whereBetween('marketing_penjualan.tanggal', [$start_year_date, $end_date])
            ->when($user->hasRole('regional sales manager'), function ($query) {
                return $query->where('cabang.kode_regional', auth()->user()->kode_regional);
            })
            ->where('status_promosi', 0)
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->groupBy('salesman.kode_cabang', 'nama_cabang');

        $target = Detailtargetkomisi::join('marketing_komisi_target', 'marketing_komisi_target_detail.kode_target', '=', 'marketing_komisi_target.kode_target')
            ->join('cabang', 'marketing_komisi_target.kode_cabang', '=', 'cabang.kode_cabang')
            ->select(
                'marketing_komisi_target.kode_cabang',
                'nama_cabang',
                ...$selectColumntarget
            )

            ->where('marketing_komisi_target.tahun', $request->tahun)
            ->where('marketing_komisi_target.bulan', '<=', $request->bulan)
            ->when($user->hasRole('regional sales manager'), function ($query) {
                return $query->where('cabang.kode_regional', auth()->user()->kode_regional);
            })
            ->groupBy('marketing_komisi_target.kode_cabang', 'nama_cabang');

        // dd($penjualan->get());
        $qdppp = $penjualan->unionAll($penjualanlastyear)->unionAll($target)->get();

        $dppp = $qdppp->groupBy('kode_cabang', 'nama_cabang')
            ->map(function ($item) use ($produk) {
                $result = [
                    'kode_cabang' => $item->first()->kode_cabang,
                    'nama_cabang' => $item->first()->nama_cabang,
                ];

                foreach ($produk as $p) {
                    $result['realisasi_lastyear_' . $p['kode_produk']] = $item->sum('realisasi_lastyear_' . $p['kode_produk']);
                    $result['realisasi_lastyear_sampaidengan_' . $p['kode_produk']] = $item->sum('realisasi_lastyear_sampaidengan_' . $p['kode_produk']);
                    $result['realisasi_' . $p['kode_produk']] = $item->sum('realisasi_' . $p['kode_produk']);
                    $result['realisasi_sampaidengan_' . $p['kode_produk']] = $item->sum('realisasi_sampaidengan_' . $p['kode_produk']);
                    $result['target_' . $p['kode_produk']] = $item->sum('target_' . $p['kode_produk']);
                    $result['target_sampaidengan_' . $p['kode_produk']] = $item->sum('target_sampaidengan_' . $p['kode_produk']);
                }

                return $result;
            })
            ->sortBy('kode_cabang')
            ->values()
            ->all();



        $data['dppp'] = $dppp;
        $data['produk'] = $produk;
        $data['bulan'] = $request->bulan;
        $data['tahun'] = $request->tahun;
        $data['lastyear'] = $lastyear;
        $data['cabang'] = Cabang::where('kode_cabang', $request->kode_cabang)->first();
        return view('marketing.laporan.dppp_all_cabang_cetak', $data);
    }


    public function cetakdppcabang(Request $request, $produk, $kode_cabang)
    {

        $user = User::findorfail(auth()->user()->id);
        $lastyear = $request->tahun - 1;
        $start_date_lastyear = $lastyear . "-" . $request->bulan . "-01";
        $end_date_lastyear = date('Y-m-t', strtotime($start_date_lastyear));

        $start_date = $request->tahun . "-" . $request->bulan . "-01";
        $end_date = date('Y-m-t', strtotime($start_date));

        $start_year_date_lastyear = $lastyear . "-01-01";
        $start_year_date = $request->tahun . "-01-01";

        $formatlaporan = $request->formatlaporan;

        $selectColumnproduklastyear = [];
        $selectcolumnproduk = [];
        $selectColumntarget = [];
        foreach ($produk as $d) {
            $selectColumnproduklastyear[] = DB::raw('SUM(0) as `realisasi_' . $d['kode_produk'] . '`');
            $selectColumnproduklastyear[] = DB::raw('SUM(0) as `realisasi_sampaidengan_' . $d['kode_produk'] . '`');

            $selectColumnproduklastyear[] = DB::raw('SUM(IF(produk_harga.kode_produk="' . $d['kode_produk'] . '" AND marketing_penjualan.tanggal BETWEEN "' . $start_date_lastyear . '" AND "' . $end_date_lastyear . '", marketing_penjualan_detail.jumlah, 0))  as `realisasi_lastyear_' . $d['kode_produk'] . '`');
            $selectColumnproduklastyear[] = DB::raw('SUM(IF(marketing_penjualan.tanggal BETWEEN "' . $start_year_date_lastyear . '" AND "' . $end_date_lastyear . '" AND produk_harga.kode_produk="' . $d['kode_produk'] . '", marketing_penjualan_detail.jumlah, 0)) as `realisasi_lastyear_sampaidengan_' . $d['kode_produk'] . '`');
            $selectColumnproduklastyear[] = DB::raw('SUM(0) as `target_' . $d['kode_produk'] . '`');
            $selectColumnproduklastyear[] = DB::raw('SUM(0) as `target_sampaidengan_' . $d['kode_produk'] . '`');


            $selectcolumnproduk[] = DB::raw('SUM(IF(produk_harga.kode_produk="' . $d['kode_produk'] . '" AND marketing_penjualan.tanggal BETWEEN "' . $start_date . '" AND "' . $end_date . '", marketing_penjualan_detail.jumlah, 0))  as `realisasi_' . $d['kode_produk'] . '`');

            $selectcolumnproduk[] = DB::raw('SUM(IF(marketing_penjualan.tanggal BETWEEN "' . $start_year_date . '" AND "' . $end_date . '" AND produk_harga.kode_produk="' . $d['kode_produk'] . '", marketing_penjualan_detail.jumlah, 0)) as `realisasi_sampaidengan_' . $d['kode_produk'] . '`');

            $selectcolumnproduk[] = DB::raw('SUM(0) as `realisasi_lastyear_' . $d['kode_produk'] . '`');
            $selectcolumnproduk[] = DB::raw('SUM(0) as `realisasi_lastyear_sampaidengan_' . $d['kode_produk'] . '`');
            $selectcolumnproduk[] = DB::raw('SUM(0) as `target_' . $d['kode_produk'] . '`');
            $selectcolumnproduk[] = DB::raw('SUM(0) as `target_sampaidengan_' . $d['kode_produk'] . '`');

            $selectColumntarget[] = DB::raw('SUM(0) as `realisasi_' . $d['kode_produk'] . '`');
            $selectColumntarget[] = DB::raw('SUM(0) as `realisasi_sampaidengan_' . $d['kode_produk'] . '`');
            $selectColumntarget[] = DB::raw('SUM(0) as `realisasi_lastyear_' . $d['kode_produk'] . '`');
            $selectColumntarget[] = DB::raw('SUM(0) as `realisasi_lastyear_sampaidengan_' . $d['kode_produk'] . '`');
            $selectColumntarget[] = DB::raw('SUM(IF(kode_produk="' . $d['kode_produk'] . '" AND bulan="' . $request->bulan . '",jumlah,0)) as `target_' . $d['kode_produk'] . '`');
            $selectColumntarget[] = DB::raw('SUM(IF(kode_produk="' . $d['kode_produk'] . '" AND bulan BETWEEN 1 AND ' . $request->bulan . ',jumlah,0)) as `target_sampaidengan_' . $d['kode_produk'] . '`');
        }

        $penjualanlastyear = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->select(
                'marketing_penjualan.kode_salesman',
                'salesman.nama_salesman',
                ...$selectColumnproduklastyear
            )

            ->whereBetween('marketing_penjualan.tanggal', [$start_year_date_lastyear, $end_date_lastyear])
            ->where('salesman.kode_cabang', $kode_cabang)
            ->where('status_promosi', 0)
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->groupBy('marketing_penjualan.kode_salesman', 'nama_salesman');

        //dd($penjualanlastyear->get());
        $penjualan = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->select(
                'marketing_penjualan.kode_salesman',
                'salesman.nama_salesman',
                ...$selectcolumnproduk
            )


            ->whereBetween('marketing_penjualan.tanggal', [$start_year_date, $end_date])
            ->where('salesman.kode_cabang', $kode_cabang)
            ->where('status_promosi', 0)
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->groupBy('marketing_penjualan.kode_salesman', 'nama_salesman');

        $target = Detailtargetkomisi::join('marketing_komisi_target', 'marketing_komisi_target_detail.kode_target', '=', 'marketing_komisi_target.kode_target')
            ->join('salesman', 'marketing_komisi_target_detail.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'marketing_komisi_target.kode_cabang', '=', 'cabang.kode_cabang')
            ->select(
                'marketing_komisi_target_detail.kode_salesman',
                'nama_salesman',
                ...$selectColumntarget
            )
            ->where('salesman.kode_cabang', $kode_cabang)
            ->where('marketing_komisi_target.tahun', $request->tahun)
            ->where('marketing_komisi_target.bulan', '<=', $request->bulan)
            ->groupBy('marketing_komisi_target_detail.kode_salesman', 'nama_salesman');

        // dd($penjualan->get());
        $qdppp = $penjualan->unionAll($penjualanlastyear)->unionAll($target)->get();

        $dppp = $qdppp->groupBy('kode_salesman', 'nama_salesman')
            ->map(function ($item) use ($produk) {
                $result = [
                    'kode_salesman' => $item->first()->kode_salesman,
                    'nama_salesman' => $item->first()->nama_salesman,
                ];

                foreach ($produk as $p) {
                    $result['realisasi_lastyear_' . $p['kode_produk']] = $item->sum('realisasi_lastyear_' . $p['kode_produk']);
                    $result['realisasi_lastyear_sampaidengan_' . $p['kode_produk']] = $item->sum('realisasi_lastyear_sampaidengan_' . $p['kode_produk']);
                    $result['realisasi_' . $p['kode_produk']] = $item->sum('realisasi_' . $p['kode_produk']);
                    $result['realisasi_sampaidengan_' . $p['kode_produk']] = $item->sum('realisasi_sampaidengan_' . $p['kode_produk']);
                    $result['target_' . $p['kode_produk']] = $item->sum('target_' . $p['kode_produk']);
                    $result['target_sampaidengan_' . $p['kode_produk']] = $item->sum('target_sampaidengan_' . $p['kode_produk']);
                }

                return $result;
            })
            ->sortBy('kode_salesman')
            ->values()
            ->all();



        $data['dppp'] = $dppp;
        $data['produk'] = $produk;
        $data['bulan'] = $request->bulan;
        $data['tahun'] = $request->tahun;
        $data['lastyear'] = $lastyear;
        $data['cabang'] = Cabang::where('kode_cabang', $request->kode_cabang)->first();
        return view('marketing.laporan.dppp_cabang_cetak', $data);
    }


    public function cetakharganet(Request $request)
    {
        $dari = $request->tahun . "-" . $request->bulan . "-01";
        $sampai = date('Y-m-t', strtotime($dari));

        $produk = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->select('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack', 'kode_kategori_produk')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
            ->whereBetween('marketing_penjualan.tanggal', [$dari, $sampai])
            ->where('marketing_penjualan.status_sampel', 0)
            ->orderBy('produk_harga.kode_produk')
            ->groupBy('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack', 'kode_kategori_produk')
            ->get();


        $selectColumnproduk = [];
        $selectColumprodukretur = [];
        foreach ($produk as $p) {
            $selectColumnproduk[] = DB::raw("SUM(IF(produk_harga.kode_produk='$p->kode_produk',marketing_penjualan_detail.subtotal,0)) as `bruto_$p->kode_produk`");
            $selectColumnproduk[] = DB::raw("SUM(IF(produk_harga.kode_produk='$p->kode_produk' AND jenis_transaksi='T',marketing_penjualan_detail.subtotal,0)) as `bruto_tunai_$p->kode_produk`");
            $selectColumnproduk[] = DB::raw("SUM(IF(produk_harga.kode_produk='$p->kode_produk' AND jenis_transaksi='K',marketing_penjualan_detail.subtotal,0)) as `bruto_kredit_$p->kode_produk`");
            $selectColumnproduk[] = DB::raw("SUM(IF(produk_harga.kode_produk='$p->kode_produk',floor(marketing_penjualan_detail.jumlah /isi_pcs_dus),0)) as `qtydus_$p->kode_produk`");
            $selectColumnproduk[] = DB::raw("SUM(IF(produk_harga.kode_produk='$p->kode_produk',jumlah,0)) as `qty_$p->kode_produk`");

            $selectColumnkodeprodukretur[] = DB::raw("SUM(IF(produk_harga.kode_produk='$p->kode_produk' AND jenis_retur ='GB',marketing_retur_detail.subtotal,0)) as `retur_gb_$p->kode_produk`");
            $selectColumnkodeprodukretur[] = DB::raw("SUM(IF(produk_harga.kode_produk='$p->kode_produk' ,marketing_retur_detail.subtotal,0)) as `retur_total_$p->kode_produk`");
        }


        $detail = Detailpenjualan::select(
            DB::raw("SUM(subtotal) as bruto_total"),
            DB::raw("SUM(IF(jenis_transaksi='T',subtotal,0)) as bruto_total_tunai"),
            DB::raw("SUM(IF(jenis_transaksi='K',subtotal,0)) as bruto_total_kredit"),
            DB::raw("SUM(IF( produk.kode_kategori_produk='P01' ,floor(marketing_penjualan_detail.jumlah /isi_pcs_dus),0)) as `qtyAida`"),
            DB::raw("SUM(IF( produk.kode_kategori_produk='P02' ,floor(marketing_penjualan_detail.jumlah /isi_pcs_dus),0)) as `qtySwan`"),
            DB::raw("SUM((marketing_penjualan_detail.jumlah /isi_pcs_dus)) as `qtyTotal`"),
            ...$selectColumnproduk
        )
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
            ->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->where('status_promosi', 0)
            ->whereBetween('marketing_penjualan.tanggal', [$dari, $sampai])
            ->where('marketing_penjualan.status_sampel', 0)
            ->first();

        $penjualan = Penjualan::select(
            DB::raw("SUM(ppn) as ppn_total"),
            DB::raw("SUM(IF(jenis_transaksi='T',ppn,0)) as ppn_total_tunai"),
            DB::raw("SUM(IF(jenis_transaksi='K',ppn,0)) as ppn_total_kredit"),
            DB::raw("SUM(potongan_aida) as potongan_aida"),
            DB::raw("SUM(potongan_swan + potongan_stick + potongan_sp + potongan_sambal) as potongan_swan"),
            DB::raw("SUM(penyesuaian) as penyesuaian"),

        )
            ->whereBetween('marketing_penjualan.tanggal', [$dari, $sampai])
            ->where('status_sampel', 0)
            ->first();


        $retur = Detailretur::select(
            ...$selectColumnkodeprodukretur
        )
            ->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('produk_harga', 'marketing_retur_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->whereBetween('marketing_retur.tanggal', [$dari, $sampai])
            ->where('marketing_penjualan.status_sampel', 0)
            ->first();

        $data['detail'] = $detail;
        $data['penjualan'] = $penjualan;
        $data['retur'] = $retur;
        $data['bulan'] = $request->bulan;
        $data['tahun'] = $request->tahun;
        $data['produk'] = $produk;

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Harga Net.xls");
        }
        return view('marketing.laporan.harganet_cetak', $data);
    }

    public function cetakkomisisalesman(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $bulanlalu = getbulandantahunlalu($request->bulan, $request->tahun, 'bulan');
        $tahunlalu = getbulandantahunlalu($request->bulan, $request->tahun, 'tahun');


        $duabulanlalu = getbulandantahunlalu($bulanlalu, $tahunlalu, 'bulan');
        $duabulantahunlalu = getbulandantahunlalu($bulanlalu, $tahunlalu, 'tahun');

        $tigabulanlalu = getbulandantahunlalu($duabulanlalu, $duabulantahunlalu, 'bulan');
        $tigabulanlalu = str_pad($tigabulanlalu, 2, '0', STR_PAD_LEFT);
        $tigabulantahunlalu = getbulandantahunlalu($duabulanlalu, $duabulantahunlalu, 'tahun');


        $start_tigabulanlalu = $tigabulantahunlalu . "-" . $tigabulanlalu . "-01";

        if ($bulanlalu == 1) {
            $blnlast1 = 12;
            $thnlast1 = $request->tahun - 1;
        } else {
            $blnlast1 = $bulanlalu - 1;
            $thnlast1 = $request->tahun;
        }

        if ($request->bulan == 12) {
            $bln = 1;
            $thn = $request->tahun + 1;
        } else {
            $bln = $request->bulan + 1;
            $thn = $request->tahun;
        }

        $start_date_bulanlalu = $tahunlalu . "-" . $bulanlalu . "-01";
        $end_date_bulanlalu = date('Y-m-t', strtotime($start_date_bulanlalu));
        $hariini = date('Y-m-d');
        $dari = $request->tahun . "-" . $request->bulan . "-01";
        $sampai = date('Y-m-t', strtotime($dari));
        // $sampai = $hari

        if ($hariini < $sampai) {
            $sampai = $hariini;
        } else {
            $sampai = $sampai;
        }

        // $ceknextBulan = DB::table('keuangan_setoranpusat')->where('omset_bulan', $request->bulan)->where('omset_tahun', $request->tahun)
        //     ->select('keuangan_ledger.tanggal as tgl_diterimapusat')
        //     ->leftJoin('keuangan_ledger_setoranpusat', 'keuangan_setoranpusat.kode_setoran', '=', 'keuangan_ledger_setoranpusat.kode_setoran')
        //     ->leftJoin('keuangan_ledger', 'keuangan_ledger_setoranpusat.no_bukti', '=', 'keuangan_ledger.no_bukti')
        //     ->whereRaw('MONTH(keuangan_ledger.tanggal) = ' . $bln)
        //     ->whereRaw('YEAR(keuangan_ledger.tanggal) = ' . $thn)
        //     ->where('kode_cabang', $kode_cabang)
        //     ->orderBy('tgl_diterimapusat', 'desc')
        //     ->first();

        // if ($ceknextBulan ==  null) {
        //     $end = date("Y-m-t", strtotime($dari));
        // } else {
        //     $end = $ceknextBulan->tgl_diterimapusat;
        // }

        //REALISASI CASHIN


        $setoran_dari = $request->tahun . "-" . $request->bulan . "-01";
        $setoran_sampai = date('Y-m-t', strtotime($setoran_dari));
        $tgl_awal_setoran = $setoran_dari;
        $tgl_akhir_setoran = $setoran_sampai;


        $nextbulan = getbulandantahunberikutnya($request->bulan, $request->tahun, "bulan");
        $nexttahun = getbulandantahunberikutnya($request->bulan, $request->tahun, "tahun");

        $lastbulan = getbulandantahunlalu($request->bulan, $request->tahun, "bulan");
        $lasttahun = getbulandantahunlalu($request->bulan, $request->tahun, "tahun");
        $dari_lastbulan = $lasttahun . "-" . $lastbulan . "-01";
        $sampai_lastbulan = date('Y-m-t', strtotime($dari_lastbulan));

        $lastduabulan = getbulandantahunlalu($lastbulan, $lasttahun, "bulan");
        $lastduabulantahun = getbulandantahunlalu($lastbulan, $lasttahun, "tahun");
        $dari_lastduabulan = $lastduabulantahun . "-" . $lastduabulan . "-01";
        $sampai_lastduabulan = date('Y-m-t', strtotime($dari_lastduabulan));


        //Jika Ada Setoran Omset Bulan Ini yang disetorkan di Bulan Berikutnya
        $ceksetordibulanberikutnya = Setoranpusat::where('omset_bulan', $request->bulan)->where('omset_tahun', $request->tahun)
            ->select('keuangan_ledger.tanggal as tanggal')
            ->leftJoin('keuangan_ledger_setoranpusat', 'keuangan_setoranpusat.kode_setoran', '=', 'keuangan_ledger_setoranpusat.kode_setoran')
            ->leftJoin('keuangan_ledger', 'keuangan_ledger_setoranpusat.no_bukti', '=', 'keuangan_ledger.no_bukti')
            ->whereRaw('MONTH(keuangan_ledger.tanggal) = ' . $nextbulan)
            ->whereRaw('YEAR(keuangan_ledger.tanggal) = ' . $nexttahun)
            ->where('kode_cabang', $kode_cabang)
            ->orderBy('keuangan_ledger.tanggal', 'desc')
            ->first();

        if ($ceksetordibulanberikutnya) {
            $setoran_sampai = $ceksetordibulanberikutnya->tanggal;
        }


        //Jika Ada Setoran Omset Bulan Ini yang disetorkan di Bulan Lalu
        $ceksetordibulanlalu = Setoranpusat::where('omset_bulan', $request->bulan)->where('omset_tahun', $request->tahun)
            ->select('keuangan_ledger.tanggal as tanggal')
            ->leftJoin('keuangan_ledger_setoranpusat', 'keuangan_setoranpusat.kode_setoran', '=', 'keuangan_ledger_setoranpusat.kode_setoran')
            ->leftJoin('keuangan_ledger', 'keuangan_ledger_setoranpusat.no_bukti', '=', 'keuangan_ledger.no_bukti')
            ->whereRaw('MONTH(keuangan_ledger.tanggal) = ' . $lastbulan)
            ->whereRaw('YEAR(keuangan_ledger.tanggal) = ' . $lasttahun)
            ->where('kode_cabang', $kode_cabang)
            ->orderBy('keuangan_ledger.tanggal', 'desc')
            ->first();

        if ($ceksetordibulanlalu) {
            $setoran_dari = $ceksetordibulanlalu->tanggal;
        }


        $querylhp = Setoranpenjualan::select('keuangan_setoranpenjualan.kode_salesman', DB::raw('SUM(lhp_tunai + lhp_tagihan) as total_lhp'))
            ->join('salesman', 'keuangan_setoranpenjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->where('salesman.kode_cabang', $kode_cabang)
            ->whereBetween('keuangan_setoranpenjualan.tanggal', [$tgl_awal_setoran, $setoran_sampai])
            ->groupBy('keuangan_setoranpenjualan.kode_salesman');

        $querygirobulanlalu = Detailgiro::join('marketing_penjualan_giro', 'marketing_penjualan_giro_detail.kode_giro', '=', 'marketing_penjualan_giro.kode_giro')
            ->join('salesman', 'marketing_penjualan_giro.kode_salesman', '=', 'salesman.kode_salesman')
            ->leftJoin(
                DB::raw("(SELECT kode_giro,kode_salesman,marketing_penjualan_historibayar.tanggal
            FROM marketing_penjualan_historibayar_giro
            INNER JOIN marketing_penjualan_historibayar ON marketing_penjualan_historibayar_giro.no_bukti = marketing_penjualan_historibayar.no_bukti
            GROUP BY kode_giro,kode_salesman,marketing_penjualan_historibayar.tanggal
            ) historibayar"),
                function ($join) {
                    $join->on('marketing_penjualan_giro.kode_giro', '=', 'historibayar.kode_giro');
                }
            )
            ->select(
                DB::raw('IFNULL(historibayar.kode_salesman,marketing_penjualan_giro.kode_salesman) as kode_salesman'),
                DB::raw('SUM(jumlah) as totalgiro_bulanlalu')
            )
            ->whereBetween('marketing_penjualan_giro.tanggal', [$dari_lastduabulan, $sampai_lastbulan])
            ->where('salesman.kode_cabang', $kode_cabang)
            ->where('omset_bulan', $request->bulan)
            ->where('omset_tahun', $request->tahun)
            ->orWherebetween('marketing_penjualan_giro.tanggal', [$dari_lastbulan, $sampai_lastbulan])
            ->whereBetween('historibayar.tanggal', [$tgl_awal_setoran, $tgl_akhir_setoran])
            ->where('salesman.kode_cabang', $kode_cabang)
            ->groupByRaw('IFNULL(historibayar.kode_salesman,marketing_penjualan_giro.kode_salesman)');

        $querygirobulanini = Detailgiro::join('marketing_penjualan_giro', 'marketing_penjualan_giro_detail.kode_giro', '=', 'marketing_penjualan_giro.kode_giro')
            ->join('salesman', 'marketing_penjualan_giro.kode_salesman', '=', 'salesman.kode_salesman')
            ->leftJoin(
                DB::raw("(SELECT kode_giro,kode_salesman,marketing_penjualan_historibayar.tanggal
            FROM marketing_penjualan_historibayar_giro
            INNER JOIN marketing_penjualan_historibayar ON marketing_penjualan_historibayar_giro.no_bukti = marketing_penjualan_historibayar.no_bukti
            GROUP BY kode_giro,kode_salesman,marketing_penjualan_historibayar.tanggal
            ) historibayar"),
                function ($join) {
                    $join->on('marketing_penjualan_giro.kode_giro', '=', 'historibayar.kode_giro');
                }
            )
            ->select(
                DB::raw('IFNULL(historibayar.kode_salesman,marketing_penjualan_giro.kode_salesman) as kode_salesman'),
                DB::raw('SUM(jumlah) as totalgiro_bulanini')
            )
            ->whereBetween('marketing_penjualan_giro.tanggal', [$tgl_awal_setoran, $tgl_akhir_setoran])
            ->where('salesman.kode_cabang', $kode_cabang)
            ->whereNull('historibayar.tanggal')
            ->whereNull('omset_bulan')
            ->whereNull('omset_tahun')
            ->whereNull('penggantian')
            ->orWherebetween('marketing_penjualan_giro.tanggal', [$tgl_awal_setoran, $tgl_akhir_setoran])
            ->where('historibayar.tanggal', '>', $tgl_akhir_setoran)
            ->where('salesman.kode_cabang', $kode_cabang)
            //Tambahkan Where Jika $request->bulan == 12
            ->where(function ($query) use ($request) {
                if ($request->bulan == 12) {
                    $query->where('omset_bulan', '>=', 1);
                    $query->where('omset_tahun', '>=', $request->tahun);
                } else {
                    $query->where('omset_bulan', '>', $request->bulan);
                    $query->where('omset_tahun', '>=', $request->tahun);
                }
            })
            ->whereNull('penggantian')
            ->orWherebetween('marketing_penjualan_giro.tanggal', [$tgl_awal_setoran, $tgl_akhir_setoran])
            ->whereNull('historibayar.tanggal')
            ->where('salesman.kode_cabang', $kode_cabang)
            ->where(function ($query) use ($request) {
                if ($request->bulan == 12) {
                    $query->where('omset_bulan', '>=', 1);
                    $query->where('omset_tahun', '>=', $request->tahun);
                } else {
                    $query->where('omset_bulan', '>', $request->bulan);
                    $query->where('omset_tahun', '>=', $request->tahun);
                }
            })
            ->where('penggantian', 1)
            ->orWherebetween('marketing_penjualan_giro.tanggal', [$tgl_awal_setoran, $tgl_akhir_setoran])
            ->where('historibayar.tanggal', '>', $tgl_akhir_setoran)
            ->where('salesman.kode_cabang', $kode_cabang)
            ->whereNull('omset_bulan')
            ->whereNull('omset_tahun')
            ->whereNull('penggantian')
            ->groupByRaw('IFNULL(historibayar.kode_salesman,marketing_penjualan_giro.kode_salesman)');


        $querybelumsetorbulanini = Detailbelumsetor::select('keuangan_belumsetor_detail.kode_salesman', DB::raw('SUM(jumlah) as totalbelumsetor_bulanini'))
            ->join('keuangan_belumsetor', 'keuangan_belumsetor_detail.kode_belumsetor', '=', 'keuangan_belumsetor.kode_belumsetor')
            ->where('kode_cabang', $kode_cabang)
            ->where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->groupBy('keuangan_belumsetor_detail.kode_salesman');

        $querybelumsetorbulanlalu = Detailbelumsetor::select('keuangan_belumsetor_detail.kode_salesman', DB::raw('SUM(jumlah) as totalbelumsetor_bulanlalu'))
            ->join('keuangan_belumsetor', 'keuangan_belumsetor_detail.kode_belumsetor', '=', 'keuangan_belumsetor.kode_belumsetor')
            ->where('kode_cabang', $kode_cabang)
            ->where('bulan', $lastbulan)
            ->where('tahun', $lasttahun)
            ->groupBy('keuangan_belumsetor_detail.kode_salesman');


        $kategori_komisi = Kategorikomisi::orderBy('kode_kategori')->where('status', 1)->get();
        $produk = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->select('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
            ->whereBetween('marketing_penjualan.tanggal', [$dari, $sampai])
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('salesman.kode_cabang', $kode_cabang)
            ->orderBy('produk_harga.kode_produk')
            ->groupBy('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack')
            ->get();

        $selectColumntarget = [];
        $selectColumnRealisasi = [];
        $selectColumnRealisasikendaraan = [];

        $selectTarget = [];
        $selectRealisasi = [];
        $selectKendaraan = [];
        foreach ($kategori_komisi as $k) {
            $selectColumntarget[] = DB::raw("SUM(IF(produk.kode_kategori_komisi='$k->kode_kategori',jumlah,0)) as `target_$k->kode_kategori`");
            $selectColumnRealisasi[] = DB::raw("SUM(IF(produk.kode_kategori_komisi='$k->kode_kategori',jumlah / isi_pcs_dus,0)) as `realisasi_$k->kode_kategori`");
            $selectTarget[] = "target_$k->kode_kategori";
            $selectRealisasi[] = "realisasi_$k->kode_kategori";
        }

        foreach ($produk as $p) {
            $selectColumnRealisasikendaraan[] = DB::raw("SUM(IF(produk_harga.kode_produk='$p->kode_produk',jumlah/isi_pcs_dus,0)) as `qty_kendaraan_$p->kode_produk`");
            $selectKendaraan[] = "qty_kendaraan_$p->kode_produk";
        }
        if ($request->format_komisi == '2') {
            // Target dihitung dari rata-rata realisasi Januari - Juni tahun berjalan
            $jan_juni_dari = $request->tahun . "-01-01";
            $jan_juni_sampai = $request->tahun . "-06-30";

            $selectColumntarget_avg = [];
            foreach ($kategori_komisi as $k) {
                // Rata-rata target = Total realisasi qty (jumlah / isi_pcs_dus) dari Jan-Jun dibagi 6 bulan
                $selectColumntarget_avg[] = DB::raw("SUM(IF(produk.kode_kategori_komisi='$k->kode_kategori', jumlah / isi_pcs_dus, 0)) / 6 as `target_$k->kode_kategori`");
            }

            // Salesman yang memiliki target adalah salesman yang aktif di cabang tersebut
            $salesman_target = Salesman::select('kode_salesman')
                ->where('kode_cabang', $kode_cabang)
                ->where('status_aktif_salesman', 1);

            $subqueryTarget = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
                ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
                ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
                ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
                ->where('salesman.kode_cabang', $kode_cabang)
                ->whereBetween('marketing_penjualan.tanggal_pelunasan', [$jan_juni_dari, $jan_juni_sampai])
                ->where('status_promosi', 0)
                ->where('status_batal', 0)
                ->where('marketing_penjualan.status_sampel', 0)
                ->select('marketing_penjualan.kode_salesman', ...$selectColumntarget_avg)
                ->groupBy('marketing_penjualan.kode_salesman');
        } else {
            $salesman_target = Detailtargetkomisi::join('marketing_komisi_target', 'marketing_komisi_target_detail.kode_target', '=', 'marketing_komisi_target.kode_target')
                ->select('kode_salesman')
                ->where('kode_cabang', $kode_cabang)
                ->where('bulan', $request->bulan)
                ->where('tahun', $request->tahun)
                ->groupBy('kode_salesman');

            $subqueryTarget = Detailtargetkomisi::join('marketing_komisi_target', 'marketing_komisi_target_detail.kode_target', '=', 'marketing_komisi_target.kode_target')
                ->join('produk', 'marketing_komisi_target_detail.kode_produk', '=', 'produk.kode_produk')
                ->where('marketing_komisi_target.kode_cabang', $kode_cabang)
                ->where('marketing_komisi_target.bulan', $request->bulan)
                ->where('marketing_komisi_target.tahun', $request->tahun)
                ->select('kode_salesman', ...$selectColumntarget)
                ->groupBy('kode_salesman');
        }

        $subqueryRealisasi = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
            ->leftJoin(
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
                    WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$dari'
                    ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                    WHERE marketing_penjualan.status_sampel = 0
                ) pindahfaktur"),
                function ($join) {
                    $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
                }
            )
            ->where('kode_cabang_baru', $kode_cabang)
            ->whereBetween('marketing_penjualan.tanggal_pelunasan', [$dari, $sampai])
            ->where('status_promosi', 0)
            ->where('status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->select(
                'kode_salesman_baru',
                DB::raw("SUM(IF(produk_harga.kode_produk='BR500',jumlah,0)) as `realisasi_BR500`"),
                ...$selectColumnRealisasi
            )
            ->groupBy('kode_salesman_baru');

        $subqueryKendaraan = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->where('status_promosi', 0)
            ->where('status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('salesman.kode_cabang', $kode_cabang)
            ->whereBetween('marketing_penjualan.tanggal', [$dari, $sampai])
            ->select('marketing_penjualan.kode_salesman', ...$selectColumnRealisasikendaraan)
            ->groupBy('marketing_penjualan.kode_salesman');
        // dd($subqueryRealisasi->get());

        $subqueryOA = Penjualan::select('pelanggan.kode_salesman', DB::raw('COUNT(DISTINCT(marketing_penjualan.kode_pelanggan)) as realisasi_oa'))
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->where('salesman.kode_cabang', $kode_cabang)
            ->whereBetween('marketing_penjualan.tanggal', [$dari, $sampai])
            ->where('status_batal', 0)
            ->where('status_sampel', 0)
            ->groupBy('pelanggan.kode_salesman');

        $subqueryOA3bulan = Penjualan::select('pelanggan.kode_salesman', DB::raw('COUNT(DISTINCT(marketing_penjualan.kode_pelanggan)) as realisasi_oa3bulan'))
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->where('salesman.kode_cabang', $kode_cabang)
            ->whereBetween('marketing_penjualan.tanggal', [$start_tigabulanlalu, $end_date_bulanlalu])
            ->where('status_batal', 0)
            ->where('status_sampel', 0)
            ->groupBy('pelanggan.kode_salesman');

        //Penjualan vs AVG
        $subqueryPenjvsavgdata = DB::table('marketing_penjualan')->select(
            'marketing_penjualan.kode_pelanggan',
            'salesbulanini.kode_salesman',
            DB::raw("SUM(IF(marketing_penjualan.tanggal BETWEEN '$start_date_bulanlalu' AND '$end_date_bulanlalu',(SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur GROUP BY no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn,0)) as penjualanbulanlalu"),
            DB::raw("SUM(IF(marketing_penjualan.tanggal BETWEEN '$dari' AND '$sampai',(SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur GROUP BY no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn,0)) as penjualanbulanini"),
        )
            // ->leftJoin(
            //     DB::raw("(
            //          SELECT
            //             marketing_penjualan.no_faktur,
            //             IF( salesbaru IS NULL, marketing_penjualan.kode_salesman, salesbaru ) AS kode_salesman_baru,
            //             IF( cabangbaru IS NULL, salesman.kode_cabang, cabangbaru ) AS kode_cabang_baru
            //         FROM
            //             marketing_penjualan
            //         INNER JOIN salesman ON marketing_penjualan.kode_salesman = salesman.kode_salesman
            //         LEFT JOIN (
            //         SELECT
            //             no_faktur,
            //             marketing_penjualan_movefaktur.kode_salesman_baru AS salesbaru,
            //             salesman.kode_cabang AS cabangbaru
            //         FROM
            //             marketing_penjualan_movefaktur
            //             INNER JOIN salesman ON marketing_penjualan_movefaktur.kode_salesman_baru = salesman.kode_salesman
            //         WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$sampai'
            //         ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
            //     ) pindahfaktur"),
            //     function ($join) {
            //         $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            //     }
            // )
            ->leftJoin(
                DB::raw("(
                SELECT
                    marketing_penjualan.kode_pelanggan,
                    marketing_penjualan.kode_salesman
                FROM
                    marketing_penjualan
                WHERE
                    marketing_penjualan.tanggal BETWEEN '$dari' AND '$sampai'
                    AND marketing_penjualan.status_sampel = 0
                GROUP BY
                    marketing_penjualan.kode_pelanggan,
                    marketing_penjualan.kode_salesman
            ) salesbulanini"),
                function ($join) {
                    $join->on('marketing_penjualan.kode_pelanggan', '=', 'salesbulanini.kode_pelanggan');
                }
            )
            ->join('salesman', 'salesbulanini.kode_salesman', '=', 'salesman.kode_salesman')
            ->where('salesman.kode_cabang', $kode_cabang)
            ->whereBetween('marketing_penjualan.tanggal', [$start_date_bulanlalu, $sampai])
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('status_batal', 0)
            ->groupBy('marketing_penjualan.kode_pelanggan', 'salesbulanini.kode_salesman');

        $subqueryPenjvsavg = DB::table(DB::raw("({$subqueryPenjvsavgdata->toSql()}) as sub"))
            ->mergeBindings($subqueryPenjvsavgdata) // Bind subquery bindings
            ->select('kode_salesman', DB::raw('COUNT(kode_pelanggan) as realisasi_penjvsavg'))
            ->whereRaw('penjualanbulanini >= penjualanbulanlalu')
            ->where('penjualanbulanlalu', '>', 0)
            ->groupBy('kode_salesman');




        // $saldoawal = Saldoawalpiutangpelanggan::where('bulan', $bulan)->where('tahun', $tahun)->first();
        $saldoawal = Saldoawalpiutangpelanggan::where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)->first();

        if ($saldoawal == null) {
            $saldoawal = Saldoawalpiutangpelanggan::orderBy('tanggal', 'desc')->first();
        }

        if ($saldoawal) {
            $saldoawal_date = $saldoawal->tanggal;
            $saldoawal_enddate = date('Y-m-t', strtotime($saldoawal_date));
            $kode_saldo_awal = $saldoawal->kode_saldo_awal;
        } else {
            $saldoawal_date = $request->tahun . '-' . $request->bulan . '-01';
            $saldoawal_enddate = date('Y-m-t', strtotime($saldoawal_date));
            $kode_saldo_awal = null;
        }

        $querysaldoawal = Detailsaldoawalpiutangpelanggan::query();
        $querysaldoawal->select(
            'kode_salesman_baru',

            DB::raw("SUM(IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)-
                IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
                INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$dari' AND '$sampai'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$dari' AND '$sampai'),0)) as saldo_awal_piutang"),
        );
        $querysaldoawal->join('marketing_saldoawal_piutang', 'marketing_saldoawal_piutang_detail.kode_saldo_awal', '=', 'marketing_saldoawal_piutang.kode_saldo_awal');
        $querysaldoawal->join('marketing_penjualan', 'marketing_saldoawal_piutang_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $querysaldoawal->leftJoin(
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
                     WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$sampai'
                     ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                     WHERE marketing_penjualan.status_sampel = 0
                 ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $querysaldoawal->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');

        // $querysaldoawal->where('bulan', $bulan);
        // $querysaldoawal->where('tahun', $tahun);
        if ($kode_saldo_awal) {
            $querysaldoawal->where('marketing_saldoawal_piutang.kode_saldo_awal', $kode_saldo_awal);
        } else {
            $querysaldoawal->whereNull('marketing_saldoawal_piutang.kode_saldo_awal');
        }
        $querysaldoawal->where('marketing_penjualan.status_sampel', 0);

        $querysaldoawal->whereRaw("IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)- IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
                INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$dari' AND '$sampai'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur  AND marketing_penjualan_historibayar.tanggal BETWEEN '$dari' AND '$sampai'),0) != 0");
        $querysaldoawal->where('salesman.kode_cabang', $kode_cabang);
        $querysaldoawal->whereNotIn('marketing_penjualan.no_faktur', ['BGRE002560', 'BGRE003164']);
        $querysaldoawal->whereRaw("datediff('$sampai', marketing_penjualan.tanggal) > 30");
        $querysaldoawal->groupBy('kode_salesman_baru');

        // dd($sampai);
        //dd($querysaldoawal->get());

        $querypenjualan = Penjualan::query();
        $querypenjualan->select(
            'kode_salesman_baru as kode_salesman',
            DB::raw('SUM((SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur)) as bruto'),
            DB::raw('SUM(penyesuaian) as penyesuaian'),
            DB::raw('SUM(potongan) as potongan'),
            DB::raw('SUM(potongan_istimewa) as potongan_istimewa'),
            DB::raw('SUM(ppn) as ppn'),

            DB::raw("SUM((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$dari' AND '$sampai')) as retur"),

            DB::raw("SUM((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$dari' AND '$sampai')) as jmlbayar"),


        );
        $querypenjualan->leftJoin(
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$sampai'
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                WHERE marketing_penjualan.status_sampel = 0
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $querypenjualan->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');
        $querypenjualan->whereBetween('marketing_penjualan.tanggal', [$dari, $sampai]);
        $querypenjualan->where('marketing_penjualan.status_sampel', 0);
        $querypenjualan->where('jenis_transaksi', 'K');
        $querypenjualan->where('status_batal', 0);
        $querypenjualan->where('salesman.kode_cabang', $kode_cabang);
        $querypenjualan->whereNotIn('marketing_penjualan.no_faktur', ['BGRE002560', 'BGRE003164']);
        $querypenjualan->whereRaw("datediff('$sampai', marketing_penjualan.tanggal) > 30");
        $querypenjualan->groupBy('kode_salesman_baru');


        // dd($querypenjualan->get());


        $semester_program = $request->bulan >= 7 && $request->bulan <= 12 ? '2' : '1';
        $tahun_program = $request->tahun;

        $query_program_ikatan = DB::table('mkt_ikatan_detail_2026')
            ->join('mkt_ikatan_2026', 'mkt_ikatan_detail_2026.no_pengajuan', '=', 'mkt_ikatan_2026.no_pengajuan')
            ->join('pelanggan', 'mkt_ikatan_detail_2026.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->select('pelanggan.kode_salesman', DB::raw('COUNT(mkt_ikatan_detail_2026.kode_pelanggan) as total_peserta'))
            ->where('mkt_ikatan_2026.status', 1)
            ->where('mkt_ikatan_2026.semester', $semester_program)
            ->whereYear('mkt_ikatan_2026.periode_dari', $tahun_program)
            ->whereMonth('mkt_ikatan_2026.tanggal', '<=', $request->bulan)
            ->whereNotNull('mkt_ikatan_detail_2026.file_doc')
            ->where('mkt_ikatan_detail_2026.file_doc', '!=', '')
            ->groupBy('pelanggan.kode_salesman');

        $data['kategori_komisi'] = $kategori_komisi;
        $data['komisi'] = Salesman::select(
            'salesman.kode_salesman',
            'salesman.nama_salesman',
            'status_komisi_salesman as status_komisi',
            'realisasi_oa',
            'realisasi_oa3bulan',
            'realisasi_penjvsavg',
            'jmlkunjungan',
            'jmlsesuaijadwal',
            'realisasi_BR500',
            // 'realisasi_cashin',
            DB::raw('IFNULL(total_lhp, 0) + IFNULL(totalbelumsetor_bulanlalu, 0) + IFNULL(totalgiro_bulanlalu, 0) - IFNULL(totalgiro_bulanini, 0) - IFNULL(totalbelumsetor_bulanini, 0) as realisasi_cashin'),
            DB::raw('IFNULL(saldo_awal_piutang,0) + IFNULL(bruto,0) - IFNULL(penyesuaian,0) - IFNULL(potongan,0) - IFNULL(potongan_istimewa,0) + IFNULL(ppn,0) - IFNULL(retur,0) - IFNULL(jmlbayar,0) as saldo_akhir_piutang'),
            DB::raw('IFNULL(total_peserta, 0) as total_peserta'),
            ...$selectTarget,
            ...$selectRealisasi,
            ...$selectKendaraan
        )
            ->leftjoinSub($subqueryTarget, 'target', function ($join) {
                $join->on('salesman.kode_salesman', '=', 'target.kode_salesman');
            })
            ->leftjoinSub($subqueryRealisasi, 'realisasi', function ($join) {
                $join->on('salesman.kode_salesman', '=', 'realisasi.kode_salesman_baru');
            })
            ->leftjoinSub($subqueryKendaraan, 'kendaraan', function ($join) {
                $join->on('salesman.kode_salesman', '=', 'kendaraan.kode_salesman');
            })
            ->leftjoinSub($query_program_ikatan, 'program_ikatan_2026', function ($join) {
                $join->on('salesman.kode_salesman', '=', 'program_ikatan_2026.kode_salesman');
            })

            ->leftjoinSub($subqueryOA, 'oa', function ($join) {
                $join->on('salesman.kode_salesman', '=', 'oa.kode_salesman');
            })

            ->leftjoinSub($subqueryOA3bulan, 'oatigabulan', function ($join) {
                $join->on('salesman.kode_salesman', '=', 'oatigabulan.kode_salesman');
            })

            ->leftjoinSub($subqueryPenjvsavg, 'penjvsavg', function ($join) {
                $join->on('salesman.kode_salesman', '=', 'penjvsavg.kode_salesman');
            })


            ->leftjoinSub($querysaldoawal, 'saldoawalpiutang', function ($join) {
                $join->on('salesman.kode_salesman', '=', 'saldoawalpiutang.kode_salesman_baru');
            })

            ->leftjoinSub($querypenjualan, 'penjualan', function ($join) {
                $join->on('salesman.kode_salesman', '=', 'penjualan.kode_salesman');
            })

            ->leftJoinsub($querylhp, 'lhp', function ($join) {
                $join->on('salesman.kode_salesman', '=', 'lhp.kode_salesman');
            })

            ->leftJoinsub($querygirobulanlalu, 'girobulanlalu', function ($join) {
                $join->on('salesman.kode_salesman', '=', 'girobulanlalu.kode_salesman');
            })

            ->leftJoinsub($querygirobulanini, 'girobulanini', function ($join) {
                $join->on('salesman.kode_salesman', '=', 'girobulanini.kode_salesman');
            })

            ->leftJoinsub($querybelumsetorbulanini, 'belumsetorbulanini', function ($join) {
                $join->on('salesman.kode_salesman', '=', 'belumsetorbulanini.kode_salesman');
            })

            ->leftJoinsub($querybelumsetorbulanlalu, 'belumsetorbulanlalu', function ($join) {
                $join->on('salesman.kode_salesman', '=', 'belumsetorbulanlalu.kode_salesman');
            })

            ->leftJoin(
                DB::raw("(
                    SELECT
                    marketing_penjualan.kode_salesman,
                    COUNT(no_faktur) as jmlkunjungan,
                    COUNT(
                    CASE WHEN
                    DAYNAME(tanggal)='Monday' AND routing like '%Senin%' OR
                    DAYNAME(tanggal)='Tuesday' AND routing like '%Selasa%' OR
                    DAYNAME(tanggal)='Wednesday' AND routing like '%Rabu%' OR
                    DAYNAME(tanggal)='Thursday' AND routing like '%Kamis%' OR
                    DAYNAME(tanggal)='Friday' AND routing like '%Jumat%' OR
                    DAYNAME(tanggal)='Saturday' AND routing like '%Sabtu%' OR
                    DAYNAME(tanggal)='Sunday' AND routing like '%Minggu%'  THEN  marketing_penjualan.no_faktur END ) as jmlsesuaijadwal
                    FROM
                    `marketing_penjualan`
                    INNER JOIN `salesman` ON `marketing_penjualan`.`kode_salesman` = `salesman`.`kode_salesman`
                    WHERE `tanggal` BETWEEN '$dari' AND '$sampai' AND `status_batal` = '0' AND marketing_penjualan.status_sampel = 0 AND salesman.kode_cabang = '$kode_cabang'
                    GROUP BY
                        marketing_penjualan.kode_salesman
                ) kunjungan"),
                function ($join) {
                    $join->on('salesman.kode_salesman', '=', 'kunjungan.kode_salesman');
                }
            )
            // ->leftJoin(
            //     DB::raw("(
            //     SELECT salesman.kode_salesman,
            //     (IFNULL(jml_belumsetorbulanlalu,0)+IFNULL(totalsetoran,0)) + IFNULL(jml_gmlast,0) - IFNULL(jml_gmnow,0) - IFNULL(jml_belumsetorbulanini,0) as realisasi_cashin
            //     FROM salesman
            //     LEFT JOIN (
            //         SELECT kode_salesman,jumlah as jml_belumsetorbulanlalu FROM keuangan_belumsetor_detail
            //         INNER JOIN keuangan_belumsetor ON keuangan_belumsetor_detail.kode_belumsetor = keuangan_belumsetor.kode_belumsetor
            //         WHERE bulan='$bulanlalu' AND tahun='$tahunlalu'
            //     ) bs ON (salesman.kode_salesman = bs.kode_salesman)

            //     LEFT JOIN (
            //         SELECT kode_salesman, SUM(lhp_tunai+lhp_tagihan) as totalsetoran FROM keuangan_setoranpenjualan
            //         WHERE tanggal BETWEEN '$dari' AND '$sampai' GROUP BY kode_salesman
            //     ) sp ON (salesman.kode_salesman = sp.kode_salesman)

            //     LEFT JOIN (
            //         SELECT
            //         IFNULL(hb.kode_salesman,marketing_penjualan_giro.kode_salesman) as kode_salesman,
            //         SUM(jumlah) AS jml_gmlast
            //         FROM
            //         marketing_penjualan_giro_detail
            //         INNER JOIN marketing_penjualan_giro ON marketing_penjualan_giro_detail.kode_giro = marketing_penjualan_giro.kode_giro
            //         INNER JOIN marketing_penjualan ON marketing_penjualan_giro_detail.no_faktur = marketing_penjualan.no_faktur
            //         LEFT JOIN ( SELECT kode_giro,kode_salesman, tanggal as tglbayar FROM marketing_penjualan_historibayar
            //         LEFT JOIN marketing_penjualan_historibayar_giro ON marketing_penjualan_historibayar.no_bukti = marketing_penjualan_historibayar_giro.no_bukti
            //         GROUP BY kode_giro, tanggal,kode_salesman ) AS hb ON marketing_penjualan_giro.kode_giro = hb.kode_giro
            //         WHERE
            //         MONTH (marketing_penjualan_giro.tanggal) = '$bulanlalu'
            //         AND YEAR (marketing_penjualan_giro.tanggal) = '$tahunlalu'
            //         AND omset_tahun = '$request->tahun'
            //         AND omset_bulan = '$request->bulan'
            //         OR  MONTH (marketing_penjualan_giro.tanggal) = '$blnlast1'
            //         AND YEAR (marketing_penjualan_giro.tanggal) = '$thnlast1'
            //         AND omset_tahun = '$request->tahun'
            //         AND omset_bulan = '$request->bulan'
            //         GROUP BY
            //         IFNULL( hb.kode_salesman, marketing_penjualan_giro.kode_salesman )
            //     ) gmlast ON (salesman.kode_salesman = gmlast.kode_salesman)
            //     LEFT JOIN (
            //     SELECT
            //         IFNULL(hb.kode_salesman,marketing_penjualan_giro.kode_salesman) as kode_salesman,
            //         SUM(jumlah) AS jml_gmnow
            //     FROM
            //         marketing_penjualan_giro_detail
            //         INNER JOIN marketing_penjualan_giro ON marketing_penjualan_giro_detail.kode_giro = marketing_penjualan_giro.kode_giro
            //         INNER JOIN marketing_penjualan ON marketing_penjualan_giro_detail.no_faktur = marketing_penjualan.no_faktur
            //         LEFT JOIN ( SELECT kode_giro,kode_salesman, tanggal as tglbayar FROM marketing_penjualan_historibayar
            //         LEFT JOIN marketing_penjualan_historibayar_giro ON marketing_penjualan_historibayar.no_bukti = marketing_penjualan_historibayar_giro.no_bukti
            //         GROUP BY kode_giro, tanggal,kode_salesman ) AS hb ON marketing_penjualan_giro.kode_giro = hb.kode_giro
            //     WHERE
            //         marketing_penjualan_giro.tanggal >= '$dari'
            //         AND marketing_penjualan_giro.tanggal <= '$sampai' AND tglbayar IS NULL AND omset_bulan = '0' AND omset_tahun = '0'
            //         OR  marketing_penjualan_giro.tanggal >= '$dari'
            //         AND marketing_penjualan_giro.tanggal <= '$sampai' AND tglbayar >= '$end'
            //         AND omset_bulan > '$request->bulan'
            //         AND omset_tahun >= '$request->tahun'
            //     GROUP BY
            //     IFNULL( hb.kode_salesman, marketing_penjualan_giro.kode_salesman )
            //     ) gmnow ON (salesman.kode_salesman = gmnow.kode_salesman)

            //     LEFT JOIN (
            //         SELECT keuangan_belumsetor_detail.kode_salesman, SUM(jumlah) as jml_belumsetorbulanini
            //         FROM keuangan_belumsetor_detail
            //         INNER JOIN keuangan_belumsetor ON keuangan_belumsetor_detail.kode_belumsetor = keuangan_belumsetor.kode_belumsetor
            //         WHERE bulan ='$request->bulan' AND tahun ='$request->tahun' GROUP BY kode_salesman
            //     ) bsnow ON (salesman.kode_salesman = bsnow.kode_salesman)
            //     ) hb"),
            //     function ($join) {
            //         $join->on('salesman.kode_salesman', '=', 'hb.kode_salesman');
            //     }
            // )



            ->whereIn('salesman.kode_salesman', $salesman_target)
            ->orderBy('nama_salesman')
            ->get();

        $semester_program = $request->bulan >= 7 && $request->bulan <= 12 ? '2' : '1';
        $tahun_program = $request->tahun;

        // Fetch all candidate program participants for the semester and year
        $candidates = DB::table('mkt_ikatan_detail_2026')
            ->join('mkt_ikatan_2026', 'mkt_ikatan_detail_2026.no_pengajuan', '=', 'mkt_ikatan_2026.no_pengajuan')
            ->join('pelanggan', 'mkt_ikatan_detail_2026.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->join('program_ikatan', 'mkt_ikatan_2026.kode_program', '=', 'program_ikatan.kode_program')
            ->leftJoin('mkt_ikatan_target_2026', function ($join) use ($request) {
                $join->on('mkt_ikatan_detail_2026.no_pengajuan', '=', 'mkt_ikatan_target_2026.no_pengajuan')
                    ->on('mkt_ikatan_detail_2026.kode_pelanggan', '=', 'mkt_ikatan_target_2026.kode_pelanggan')
                    ->where('mkt_ikatan_target_2026.bulan', $request->bulan)
                    ->where('mkt_ikatan_target_2026.tahun', $request->tahun);
            })
            ->select(
                'mkt_ikatan_detail_2026.no_pengajuan',
                'mkt_ikatan_detail_2026.kode_pelanggan',
                'pelanggan.nama_pelanggan',
                'pelanggan.kode_salesman',
                'program_ikatan.produk',
                'program_ikatan.nama_program',
                'mkt_ikatan_target_2026.avg',
                'mkt_ikatan_target_2026.target_perbulan'
            )
            ->where('mkt_ikatan_2026.status', 1)
            ->where('mkt_ikatan_2026.semester', $semester_program)
            ->whereYear('mkt_ikatan_2026.periode_dari', $tahun_program)
            ->whereMonth('mkt_ikatan_2026.tanggal', '<=', $request->bulan)
            ->whereNotNull('mkt_ikatan_detail_2026.file_doc')
            ->where('mkt_ikatan_detail_2026.file_doc', '!=', '')
            ->get();

        $unachieved_participants = collect();
        $salesman_unachieved_counts = [];

        $is_first_month_of_semester = ($request->bulan == 7 || $request->bulan == 1);

        if (!$is_first_month_of_semester) {
            $prev_bulan = $request->bulan - 1;
            $prev_tahun = $request->tahun;
            $prev_dari = $prev_tahun . '-' . str_pad($prev_bulan, 2, '0', STR_PAD_LEFT) . '-01';
            $prev_sampai = date('Y-m-t', strtotime($prev_dari));

            $candidates_prev = DB::table('mkt_ikatan_detail_2026')
                ->join('mkt_ikatan_2026', 'mkt_ikatan_detail_2026.no_pengajuan', '=', 'mkt_ikatan_2026.no_pengajuan')
                ->join('pelanggan', 'mkt_ikatan_detail_2026.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
                ->join('program_ikatan', 'mkt_ikatan_2026.kode_program', '=', 'program_ikatan.kode_program')
                ->leftJoin('mkt_ikatan_target_2026', function ($join) use ($prev_bulan, $prev_tahun) {
                    $join->on('mkt_ikatan_detail_2026.no_pengajuan', '=', 'mkt_ikatan_target_2026.no_pengajuan')
                        ->on('mkt_ikatan_detail_2026.kode_pelanggan', '=', 'mkt_ikatan_target_2026.kode_pelanggan')
                        ->where('mkt_ikatan_target_2026.bulan', $prev_bulan)
                        ->where('mkt_ikatan_target_2026.tahun', $prev_tahun);
                })
                ->select(
                    'mkt_ikatan_detail_2026.no_pengajuan',
                    'mkt_ikatan_detail_2026.kode_pelanggan',
                    'pelanggan.nama_pelanggan',
                    'pelanggan.kode_salesman',
                    'program_ikatan.produk',
                    'program_ikatan.nama_program',
                    'mkt_ikatan_target_2026.avg',
                    'mkt_ikatan_target_2026.target_perbulan'
                )
                ->where('mkt_ikatan_2026.status', 1)
                ->where('mkt_ikatan_2026.semester', $semester_program)
                ->whereYear('mkt_ikatan_2026.periode_dari', $prev_tahun)
                ->whereMonth('mkt_ikatan_2026.tanggal', '<=', $prev_bulan)
                ->whereNotNull('mkt_ikatan_detail_2026.file_doc')
                ->where('mkt_ikatan_detail_2026.file_doc', '!=', '')
                ->get();

            $customer_codes_prev = $candidates_prev->pluck('kode_pelanggan')->unique()->toArray();

            $sales_prev = collect();
            if (!empty($customer_codes_prev)) {
                $sales_prev = DB::table('marketing_penjualan_detail')
                    ->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
                    ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
                    ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
                    ->whereIn('marketing_penjualan.kode_pelanggan', $customer_codes_prev)
                    ->whereBetween('marketing_penjualan.tanggal', [$prev_dari, $prev_sampai])
                    ->where('marketing_penjualan.status_sampel', 0)
                    ->where('marketing_penjualan.status_batal', 0)
                    ->select(
                        'marketing_penjualan.kode_pelanggan',
                        'produk_harga.kode_produk',
                        'produk.isi_pcs_dus',
                        DB::raw('SUM(marketing_penjualan_detail.jumlah) as total_pcs')
                    )
                    ->groupBy('marketing_penjualan.kode_pelanggan', 'produk_harga.kode_produk', 'produk.isi_pcs_dus')
                    ->get()
                    ->groupBy('kode_pelanggan');
            }

            foreach ($candidates_prev as $c) {
                if (is_null($c->target_perbulan)) {
                    continue;
                }
                $target = ($c->avg ?? 0) + ($c->target_perbulan ?? 0);
                $allowed_products = json_decode($c->produk, true) ?? [];
                $realisasi = 0;

                if (isset($sales_prev[$c->kode_pelanggan])) {
                    $cust_sales = $sales_prev[$c->kode_pelanggan];
                    foreach ($cust_sales as $s) {
                        if (in_array($s->kode_produk, $allowed_products)) {
                            $realisasi += floor($s->total_pcs / $s->isi_pcs_dus);
                        }
                    }
                }

                if ($realisasi < $target) {
                    $unachieved_participants->push((object)[
                        'no_pengajuan' => $c->no_pengajuan,
                        'kode_pelanggan' => $c->kode_pelanggan,
                        'nama_pelanggan' => $c->nama_pelanggan,
                        'kode_salesman' => $c->kode_salesman,
                        'nama_program' => $c->nama_program,
                    ]);
                    $salesman_unachieved_counts[$c->kode_salesman] = ($salesman_unachieved_counts[$c->kode_salesman] ?? 0) + 1;
                }
            }
        }

        $program_participants = $candidates->groupBy('kode_salesman');
        $program_participants_tidak_tercapai = $unachieved_participants->groupBy('kode_salesman');

        $data['komisi']->transform(function ($item) use ($salesman_unachieved_counts) {
            $item->total_peserta_tidak_tercapai = $salesman_unachieved_counts[$item->kode_salesman] ?? 0;
            return $item;
        });

        $data['program_participants'] = $program_participants;
        $data['program_participants_tidak_tercapai'] = $program_participants_tidak_tercapai;
        $data['bulan'] = $request->bulan;
        $data['tahun'] = $request->tahun;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['produk'] = $produk;

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Komisi Salesman.xls");
        }
        if ($request->bulan <= 3 && $request->tahun <= 2025) {
            return view('marketing.laporan.komisi_salesman_cetak', $data);
        } else if ($request->bulan == 4 && $request->tahun == 2025) {
            return view('marketing.laporan.komisi_salesman_april_cetak', $data);
        } else if ($request->bulan >= 5 && $request->bulan < 8 && $request->tahun == 2025) {
            return view('marketing.laporan.komisi_salesman_mei_cetak', $data);
        } else if ($request->tahun < 2026 || ($request->tahun == 2026 && $request->bulan < 7)) {
            return view('marketing.laporan.komisi_salesman_agustus_cetak', $data);
        } else {
            return view('marketing.laporan.komisi_salesman_juli26_cetak', $data);
        }
    }

    public function cetakkomisidriverhelper(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $last_ratio = Ratiokomisidriverhelper::where('kode_cabang', $kode_cabang)->orderBy('tanggal_berlaku', 'desc')->first();
        if ($last_ratio == null) {
            return Redirect::back()->with(messageError('Ratio Belum Diset'));
        }


        $subqueryRatio = Detailratiodriverhelper::where('kode_ratio', $last_ratio->kode_ratio);
        $data['komisi'] = Dpbdriverhelper::select(
            'gudang_cabang_dpb_driverhelper.kode_driver_helper',
            'posisi',
            'driver_helper.nama_driver_helper',
            'ratio_default',
            'ratio_helper',
            DB::raw('SUM(CASE WHEN gudang_cabang_dpb_driverhelper.kode_posisi = \'D\' THEN (SELECT SUM(ROUND(gudang_cabang_dpb_detail.jml_penjualan / produk.isi_pcs_dus, 3)) FROM gudang_cabang_dpb_detail JOIN produk ON gudang_cabang_dpb_detail.kode_produk = produk.kode_produk WHERE gudang_cabang_dpb_detail.no_dpb = gudang_cabang_dpb_driverhelper.no_dpb) ELSE 0 END) AS qty_driver'),
            DB::raw('SUM(CASE WHEN gudang_cabang_dpb_driverhelper.kode_posisi = \'H\' THEN gudang_cabang_dpb_driverhelper.jumlah ELSE 0 END) AS qty_helper')
        )
            ->join('gudang_cabang_dpb', 'gudang_cabang_dpb_driverhelper.no_dpb', '=', 'gudang_cabang_dpb.no_dpb')
            ->join('driver_helper', 'gudang_cabang_dpb_driverhelper.kode_driver_helper', '=', 'driver_helper.kode_driver_helper')
            ->leftjoinSub($subqueryRatio, 'ratio', function ($join) {
                $join->on('gudang_cabang_dpb_driverhelper.kode_driver_helper', '=', 'ratio.kode_driver_helper');
            })
            ->whereBetween('gudang_cabang_dpb.tanggal_ambil', [$request->dari, $request->sampai])
            ->where('driver_helper.kode_cabang', $kode_cabang)
            ->groupBy('gudang_cabang_dpb_driverhelper.kode_driver_helper', 'driver_helper.nama_driver_helper', 'ratio_default', 'ratio_helper', 'posisi')
            ->get();

        $data['komisigudang'] = Driverhelper::select(
            'driver_helper.kode_driver_helper',
            'nama_driver_helper',
            'posisi',
            'ratio_default',
            DB::raw('(SELECT SUM(gudang_cabang_dpb_detail.jml_penjualan / produk.isi_pcs_dus)
            FROM gudang_cabang_dpb_detail
            JOIN produk ON gudang_cabang_dpb_detail.kode_produk = produk.kode_produk
            INNER JOIN gudang_cabang_dpb ON gudang_cabang_dpb_detail.no_dpb = gudang_cabang_dpb.no_dpb
            INNER JOIN salesman ON gudang_cabang_dpb.kode_salesman = salesman.kode_salesman
            WHERE tanggal_ambil BETWEEN "' . $request->dari . '" AND "' . $request->sampai . '" AND salesman.kode_cabang = "' . $kode_cabang . '" ) AS qty_gudang'),
        )

            ->leftjoinSub($subqueryRatio, 'ratio', function ($join) {
                $join->on('driver_helper.kode_driver_helper', '=', 'ratio.kode_driver_helper');
            })
            ->where('kode_cabang', $kode_cabang)
            ->where('posisi', 'G')
            ->get();

        //dd($data['komisigudang']);


        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        return view('marketing.laporan.komisidriverhelper_cetak', $data);
    }


    public function cetakrekappenjualan(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }



        if ($request->jenis_laporan == 4) {
            return $this->cetakrekappenjualanproduk($kode_cabang, $request);
        } else if ($request->jenis_laporan == 3) {
            return $this->cetakrekappenjualanqty($kode_cabang, $request);
        } else if ($request->jenis_laporan == 2) {
            return $this->cetakrekapretur($kode_cabang, $request);
        } else if ($request->jenis_laporan == 1) {
            return $this->cetak_rekappenjualan($kode_cabang, $request);
        } else if ($request->jenis_laporan == 5) {
            return $this->cetak_rekapaup($kode_cabang, $request);
        } else if ($request->jenis_laporan == 6) {
            return $this->cetakrekappenjualanmultitahun($kode_cabang, $request);
        } else if ($request->jenis_laporan == 7) {
            return $this->cetakrekappenjualanmultitahun_percabang($kode_cabang, $request);
        } else if ($request->jenis_laporan == 8) {
            return $this->cetakrekappenjualanmultitahun_perregional($kode_cabang, $request);
        } else if ($request->jenis_laporan == 9) {
            return $this->cetakrekappenjualan_omset_multitahun($kode_cabang, $request);
        } else if ($request->jenis_laporan == 10) {
            return $this->cetakrekappenjualan_omset_multitahun_percabang($kode_cabang, $request);
        } else if ($request->jenis_laporan == 11) {
            return $this->cetakrekappenjualan_omset_multitahun_perregional($kode_cabang, $request);
        } else if ($request->jenis_laporan == 12) {
            return $this->cetakrekapretur_netto_multitahun($kode_cabang, $request);
        } else if ($request->jenis_laporan == 13) {
            return $this->cetakrekapretur_netto_multitahun_percabang($kode_cabang, $request);
        } else if ($request->jenis_laporan == 14) {
            return $this->cetakrekapretur_netto_multitahun_perregional($kode_cabang, $request);
        } else if ($request->jenis_laporan == 15) {
            return $this->cetakrekappiutang_multitahun($kode_cabang, $request);
        } else if ($request->jenis_laporan == 16) {
            return $this->cetakrekappiutang_multitahun_percabang($kode_cabang, $request);
        } else if ($request->jenis_laporan == 17) {
            return $this->cetakrekappiutang_multitahun_perregional($kode_cabang, $request);
        }
    }

    public function cetakrekappenjualanmultitahun($kode_cabang, Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $years = $request->tahun;
        if (empty($years)) {
            $years = [date('Y')];
        }
        sort($years);

        // Fetch salesmen who have transactions in those years from marketing_penjualan
        $q_salesman = DB::table('marketing_penjualan')
            ->select('marketing_penjualan.kode_salesman', 'salesman.nama_salesman', 'salesman.status_aktif_salesman', 'salesman.kode_cabang', 'cabang.nama_cabang')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_salesman->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $q_salesman->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        $salesmen = $q_salesman->groupBy('marketing_penjualan.kode_salesman', 'salesman.nama_salesman', 'salesman.status_aktif_salesman', 'salesman.kode_cabang', 'cabang.nama_cabang')
            ->orderBy('salesman.kode_cabang', 'asc')
            ->orderBy('salesman.nama_salesman', 'asc')
            ->get();

        $netto_map = [];

        // Get Qty data grouped by salesman, product, year, and month
        $q_qty = DB::table('marketing_penjualan')
            ->select(
                'marketing_penjualan.kode_salesman',
                'ph.kode_produk',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(mpd.jumlah / pr.isi_pcs_dus) as qty')
            )
            ->join('marketing_penjualan_detail as mpd', 'marketing_penjualan.no_faktur', '=', 'mpd.no_faktur')
            ->join('produk_harga as ph', 'mpd.kode_harga', '=', 'ph.kode_harga')
            ->join('produk as pr', 'ph.kode_produk', '=', 'pr.kode_produk')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_qty->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
                ->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $q_qty->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        $qty_data = $q_qty->groupBy('marketing_penjualan.kode_salesman', 'ph.kode_produk', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        $qty_map = [];
        $active_product_ids = [];
        foreach ($qty_data as $q) {
            $qty_map[$q->kode_salesman][$q->kode_produk][$q->tahun][$q->bulan] = $q->qty;
            if ($q->qty > 0) {
                $active_product_ids[] = $q->kode_produk;
            }
        }
        $active_product_ids = array_unique($active_product_ids);

        // Get only products that have sales
        if (!empty($active_product_ids)) {
            $produk = DB::table('produk')
                ->whereIn('kode_produk', $active_product_ids)
                ->orderBy('nama_produk', 'asc')
                ->get();
        } else {
            $produk = collect();
        }

        $data['salesmen'] = $salesmen;
        $data['years'] = $years;
        $data['produk'] = $produk;
        $data['netto_map'] = $netto_map;
        $data['qty_map'] = $qty_map;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['selected_salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=Rekap Penjualan Qty Multi Tahun.xls");
        }

        return view('marketing.laporan.rekappenjualan_multitahun_cetak', $data);
    }

    public function cetakrekappenjualanmultitahun_percabang($kode_cabang, Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $years = $request->tahun;
        if (empty($years)) {
            $years = [date('Y')];
        }
        sort($years);

        // Fetch cabang yang memiliki transaksi di tahun-tahun yang dipilih
        $q_cabang = DB::table('marketing_penjualan')
            ->select('cabang.kode_cabang', 'cabang.nama_cabang')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_cabang->where('salesman.kode_cabang', $kode_cabang);
        }

        $cabang_list = $q_cabang
            ->groupBy('cabang.kode_cabang', 'cabang.nama_cabang')
            ->orderBy('cabang.nama_cabang', 'asc')
            ->get();

        // Get Qty data grouped by cabang, product, year, and month
        $q_qty = DB::table('marketing_penjualan')
            ->select(
                'salesman.kode_cabang',
                'ph.kode_produk',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(mpd.jumlah / pr.isi_pcs_dus) as qty')
            )
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('marketing_penjualan_detail as mpd', 'marketing_penjualan.no_faktur', '=', 'mpd.no_faktur')
            ->join('produk_harga as ph', 'mpd.kode_harga', '=', 'ph.kode_harga')
            ->join('produk as pr', 'ph.kode_produk', '=', 'pr.kode_produk')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_qty->where('salesman.kode_cabang', $kode_cabang);
        }

        $qty_data = $q_qty
            ->groupBy('salesman.kode_cabang', 'ph.kode_produk', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        $qty_map = [];
        $active_product_ids = [];
        foreach ($qty_data as $q) {
            $qty_map[$q->kode_cabang][$q->kode_produk][$q->tahun][$q->bulan] = $q->qty;
            if ($q->qty > 0) {
                $active_product_ids[] = $q->kode_produk;
            }
        }
        $active_product_ids = array_unique($active_product_ids);

        // Get only products that have sales
        if (!empty($active_product_ids)) {
            $produk = DB::table('produk')
                ->whereIn('kode_produk', $active_product_ids)
                ->orderBy('nama_produk', 'asc')
                ->get();
        } else {
            $produk = collect();
        }

        $data['cabang_list'] = $cabang_list;
        $data['years'] = $years;
        $data['produk'] = $produk;
        $data['qty_map'] = $qty_map;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=Rekap Penjualan Qty per Cabang Multi Tahun.xls");
        }

        return view('marketing.laporan.rekappenjualan_multitahun_percabang_cetak', $data);
    }

    public function cetakrekappenjualanmultitahun_perregional($kode_cabang, Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $years = $request->tahun;
        if (empty($years)) {
            $years = [date('Y')];
        }
        sort($years);

        // Fetch regional yang memiliki transaksi di tahun-tahun yang dipilih
        $q_regional = DB::table('marketing_penjualan')
            ->select('regional.kode_regional', 'regional.nama_regional')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->join('regional', 'cabang.kode_regional', '=', 'regional.kode_regional')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_regional->where('salesman.kode_cabang', $kode_cabang);
        }

        $regional_list = $q_regional
            ->groupBy('regional.kode_regional', 'regional.nama_regional')
            ->orderBy('regional.nama_regional', 'asc')
            ->get();

        // Get Qty data grouped by regional, product, year, and month
        $q_qty = DB::table('marketing_penjualan')
            ->select(
                'cabang.kode_regional',
                'ph.kode_produk',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(mpd.jumlah / pr.isi_pcs_dus) as qty')
            )
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->join('marketing_penjualan_detail as mpd', 'marketing_penjualan.no_faktur', '=', 'mpd.no_faktur')
            ->join('produk_harga as ph', 'mpd.kode_harga', '=', 'ph.kode_harga')
            ->join('produk as pr', 'ph.kode_produk', '=', 'pr.kode_produk')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_qty->where('salesman.kode_cabang', $kode_cabang);
        }

        $qty_data = $q_qty
            ->groupBy('cabang.kode_regional', 'ph.kode_produk', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        $qty_map = [];
        $active_product_ids = [];
        foreach ($qty_data as $q) {
            $qty_map[$q->kode_regional][$q->kode_produk][$q->tahun][$q->bulan] = $q->qty;
            if ($q->qty > 0) {
                $active_product_ids[] = $q->kode_produk;
            }
        }
        $active_product_ids = array_unique($active_product_ids);

        // Get only products that have sales
        if (!empty($active_product_ids)) {
            $produk = DB::table('produk')
                ->whereIn('kode_produk', $active_product_ids)
                ->orderBy('nama_produk', 'asc')
                ->get();
        } else {
            $produk = collect();
        }

        $data['regional_list'] = $regional_list;
        $data['years'] = $years;
        $data['produk'] = $produk;
        $data['qty_map'] = $qty_map;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=Rekap Penjualan Qty per Regional Multi Tahun.xls");
        }

        return view('marketing.laporan.rekappenjualan_multitahun_perregional_cetak', $data);
    }

    public function cetakrekappenjualan_omset_multitahun($kode_cabang, Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $years = $request->tahun;
        if (empty($years)) {
            $years = [date('Y')];
        }
        sort($years);

        // Fetch salesmen who have transactions in those years from marketing_penjualan
        $q_salesman = DB::table('marketing_penjualan')
            ->select('marketing_penjualan.kode_salesman', 'salesman.nama_salesman', 'salesman.status_aktif_salesman', 'salesman.kode_cabang', 'cabang.nama_cabang')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_salesman->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $q_salesman->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        $salesmen = $q_salesman->groupBy('marketing_penjualan.kode_salesman', 'salesman.nama_salesman', 'salesman.status_aktif_salesman', 'salesman.kode_cabang', 'cabang.nama_cabang')
            ->orderBy('salesman.kode_cabang', 'asc')
            ->orderBy('salesman.nama_salesman', 'asc')
            ->get();

        // 1. Sales Bruto
        $q_bruto = DB::table('marketing_penjualan_detail')
            ->select(
                'marketing_penjualan.kode_salesman',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(marketing_penjualan_detail.subtotal) as total_bruto')
            )
            ->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_bruto->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
                ->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $q_bruto->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        $bruto_data = $q_bruto->groupBy('marketing_penjualan.kode_salesman', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        // 2. Potongan, Potongan Istimewa, Penyesuaian, PPN
        $q_penjualan = DB::table('marketing_penjualan')
            ->select(
                'marketing_penjualan.kode_salesman',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(marketing_penjualan.potongan) as total_potongan'),
                DB::raw('SUM(marketing_penjualan.potongan_istimewa) as total_potongan_istimewa'),
                DB::raw('SUM(marketing_penjualan.penyesuaian) as total_penyesuaian'),
                DB::raw('SUM(marketing_penjualan.ppn) as total_ppn')
            )
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_penjualan->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
                ->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $q_penjualan->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        $penjualan_data = $q_penjualan->groupBy('marketing_penjualan.kode_salesman', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        // 3. Retur (PF)
        $q_retur = DB::table('marketing_retur_detail')
            ->select(
                'marketing_penjualan.kode_salesman',
                DB::raw('YEAR(marketing_retur.tanggal) as tahun'),
                DB::raw('MONTH(marketing_retur.tanggal) as bulan'),
                DB::raw('SUM(marketing_retur_detail.subtotal) as total_retur')
            )
            ->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_retur.jenis_retur', 'PF')
            ->whereIn(DB::raw('YEAR(marketing_retur.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_retur->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
                ->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $q_retur->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        $retur_data = $q_retur->groupBy('marketing_penjualan.kode_salesman', DB::raw('YEAR(marketing_retur.tanggal)'), DB::raw('MONTH(marketing_retur.tanggal)'))
            ->get();

        // Calculate Netto per Salesman per Year per Month
        $netto_map = [];

        foreach ($bruto_data as $b) {
            if (!isset($netto_map[$b->kode_salesman][$b->tahun][$b->bulan])) {
                $netto_map[$b->kode_salesman][$b->tahun][$b->bulan] = 0;
            }
            $netto_map[$b->kode_salesman][$b->tahun][$b->bulan] += $b->total_bruto;
        }

        foreach ($penjualan_data as $p) {
            if (!isset($netto_map[$p->kode_salesman][$p->tahun][$p->bulan])) {
                $netto_map[$p->kode_salesman][$p->tahun][$p->bulan] = 0;
            }
            $netto_map[$p->kode_salesman][$p->tahun][$p->bulan] += (- $p->total_potongan - $p->total_potongan_istimewa - $p->total_penyesuaian + $p->total_ppn);
        }

        foreach ($retur_data as $r) {
            if (!isset($netto_map[$r->kode_salesman][$r->tahun][$r->bulan])) {
                $netto_map[$r->kode_salesman][$r->tahun][$r->bulan] = 0;
            }
            $netto_map[$r->kode_salesman][$r->tahun][$r->bulan] -= $r->total_retur;
        }

        $data['salesmen'] = $salesmen;
        $data['years'] = $years;
        $data['netto_map'] = $netto_map;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['selected_salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=Rekap Penjualan Omset Multi Tahun.xls");
        }

        return view('marketing.laporan.rekappenjualan_omset_multitahun_cetak', $data);
    }

    public function cetakrekappenjualan_omset_multitahun_percabang($kode_cabang, Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $years = $request->tahun;
        if (empty($years)) {
            $years = [date('Y')];
        }
        sort($years);

        // Fetch cabang yang memiliki transaksi di tahun-tahun yang dipilih
        $q_cabang = DB::table('marketing_penjualan')
            ->select('cabang.kode_cabang', 'cabang.nama_cabang')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_cabang->where('salesman.kode_cabang', $kode_cabang);
        }

        $cabang_list = $q_cabang
            ->groupBy('cabang.kode_cabang', 'cabang.nama_cabang')
            ->orderBy('cabang.nama_cabang', 'asc')
            ->get();

        // 1. Sales Bruto
        $q_bruto = DB::table('marketing_penjualan_detail')
            ->select(
                'salesman.kode_cabang',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(marketing_penjualan_detail.subtotal) as total_bruto')
            )
            ->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_bruto->where('salesman.kode_cabang', $kode_cabang);
        }

        $bruto_data = $q_bruto->groupBy('salesman.kode_cabang', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        // 2. Potongan, Potongan Istimewa, Penyesuaian, PPN
        $q_penjualan = DB::table('marketing_penjualan')
            ->select(
                'salesman.kode_cabang',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(marketing_penjualan.potongan) as total_potongan'),
                DB::raw('SUM(marketing_penjualan.potongan_istimewa) as total_potongan_istimewa'),
                DB::raw('SUM(marketing_penjualan.penyesuaian) as total_penyesuaian'),
                DB::raw('SUM(marketing_penjualan.ppn) as total_ppn')
            )
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_penjualan->where('salesman.kode_cabang', $kode_cabang);
        }

        $penjualan_data = $q_penjualan->groupBy('salesman.kode_cabang', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        // 3. Retur (PF)
        $q_retur = DB::table('marketing_retur_detail')
            ->select(
                'salesman.kode_cabang',
                DB::raw('YEAR(marketing_retur.tanggal) as tahun'),
                DB::raw('MONTH(marketing_retur.tanggal) as bulan'),
                DB::raw('SUM(marketing_retur_detail.subtotal) as total_retur')
            )
            ->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_retur.jenis_retur', 'PF')
            ->whereIn(DB::raw('YEAR(marketing_retur.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_retur->where('salesman.kode_cabang', $kode_cabang);
        }

        $retur_data = $q_retur->groupBy('salesman.kode_cabang', DB::raw('YEAR(marketing_retur.tanggal)'), DB::raw('MONTH(marketing_retur.tanggal)'))
            ->get();

        // Calculate Netto per Cabang per Year per Month
        $netto_map = [];

        foreach ($bruto_data as $b) {
            if (!isset($netto_map[$b->kode_cabang][$b->tahun][$b->bulan])) {
                $netto_map[$b->kode_cabang][$b->tahun][$b->bulan] = 0;
            }
            $netto_map[$b->kode_cabang][$b->tahun][$b->bulan] += $b->total_bruto;
        }

        foreach ($penjualan_data as $p) {
            if (!isset($netto_map[$p->kode_cabang][$p->tahun][$p->bulan])) {
                $netto_map[$p->kode_cabang][$p->tahun][$p->bulan] = 0;
            }
            $netto_map[$p->kode_cabang][$p->tahun][$p->bulan] += (- $p->total_potongan - $p->total_potongan_istimewa - $p->total_penyesuaian + $p->total_ppn);
        }

        foreach ($retur_data as $r) {
            if (!isset($netto_map[$r->kode_cabang][$r->tahun][$r->bulan])) {
                $netto_map[$r->kode_cabang][$r->tahun][$r->bulan] = 0;
            }
            $netto_map[$r->kode_cabang][$r->tahun][$r->bulan] -= $r->total_retur;
        }

        $data['cabang_list'] = $cabang_list;
        $data['years'] = $years;
        $data['netto_map'] = $netto_map;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=Rekap Penjualan Omset per Cabang Multi Tahun.xls");
        }

        return view('marketing.laporan.rekappenjualan_omset_multitahun_percabang_cetak', $data);
    }

    public function cetakrekappenjualan_omset_multitahun_perregional($kode_cabang, Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $years = $request->tahun;
        if (empty($years)) {
            $years = [date('Y')];
        }
        sort($years);

        // Fetch regional yang memiliki transaksi di tahun-tahun yang dipilih
        $q_regional = DB::table('marketing_penjualan')
            ->select('regional.kode_regional', 'regional.nama_regional')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->join('regional', 'cabang.kode_regional', '=', 'regional.kode_regional')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_regional->where('salesman.kode_cabang', $kode_cabang);
        }

        $regional_list = $q_regional
            ->groupBy('regional.kode_regional', 'regional.nama_regional')
            ->orderBy('regional.nama_regional', 'asc')
            ->get();

        // 1. Sales Bruto
        $q_bruto = DB::table('marketing_penjualan_detail')
            ->select(
                'cabang.kode_regional',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(marketing_penjualan_detail.subtotal) as total_bruto')
            )
            ->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_bruto->where('salesman.kode_cabang', $kode_cabang);
        }

        $bruto_data = $q_bruto->groupBy('cabang.kode_regional', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        // 2. Potongan, Potongan Istimewa, Penyesuaian, PPN
        $q_penjualan = DB::table('marketing_penjualan')
            ->select(
                'cabang.kode_regional',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(marketing_penjualan.potongan) as total_potongan'),
                DB::raw('SUM(marketing_penjualan.potongan_istimewa) as total_potongan_istimewa'),
                DB::raw('SUM(marketing_penjualan.penyesuaian) as total_penyesuaian'),
                DB::raw('SUM(marketing_penjualan.ppn) as total_ppn')
            )
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_penjualan->where('salesman.kode_cabang', $kode_cabang);
        }

        $penjualan_data = $q_penjualan->groupBy('cabang.kode_regional', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        // 3. Retur (PF)
        $q_retur = DB::table('marketing_retur_detail')
            ->select(
                'cabang.kode_regional',
                DB::raw('YEAR(marketing_retur.tanggal) as tahun'),
                DB::raw('MONTH(marketing_retur.tanggal) as bulan'),
                DB::raw('SUM(marketing_retur_detail.subtotal) as total_retur')
            )
            ->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_retur.jenis_retur', 'PF')
            ->whereIn(DB::raw('YEAR(marketing_retur.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_retur->where('salesman.kode_cabang', $kode_cabang);
        }

        $retur_data = $q_retur->groupBy('cabang.kode_regional', DB::raw('YEAR(marketing_retur.tanggal)'), DB::raw('MONTH(marketing_retur.tanggal)'))
            ->get();

        // Calculate Netto per Regional per Year per Month
        $netto_map = [];

        foreach ($bruto_data as $b) {
            if (!isset($netto_map[$b->kode_regional][$b->tahun][$b->bulan])) {
                $netto_map[$b->kode_regional][$b->tahun][$b->bulan] = 0;
            }
            $netto_map[$b->kode_regional][$b->tahun][$b->bulan] += $b->total_bruto;
        }

        foreach ($penjualan_data as $p) {
            if (!isset($netto_map[$p->kode_regional][$p->tahun][$p->bulan])) {
                $netto_map[$p->kode_regional][$p->tahun][$p->bulan] = 0;
            }
            $netto_map[$p->kode_regional][$p->tahun][$p->bulan] += (- $p->total_potongan - $p->total_potongan_istimewa - $p->total_penyesuaian + $p->total_ppn);
        }

        foreach ($retur_data as $r) {
            if (!isset($netto_map[$r->kode_regional][$r->tahun][$r->bulan])) {
                $netto_map[$r->kode_regional][$r->tahun][$r->bulan] = 0;
            }
            $netto_map[$r->kode_regional][$r->tahun][$r->bulan] -= $r->total_retur;
        }

        $data['regional_list'] = $regional_list;
        $data['years'] = $years;
        $data['netto_map'] = $netto_map;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=Rekap Penjualan Omset per Regional Multi Tahun.xls");
        }

        return view('marketing.laporan.rekappenjualan_omset_multitahun_perregional_cetak', $data);
    }

    public function cetakrekapretur_netto_multitahun($kode_cabang, Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $years = $request->tahun;
        if (empty($years)) {
            $years = [date('Y')];
        }
        sort($years);

        // Fetch salesmen who have retur in those years
        $q_salesman = DB::table('marketing_retur')
            ->select('marketing_penjualan.kode_salesman', 'salesman.nama_salesman', 'salesman.status_aktif_salesman', 'salesman.kode_cabang', 'cabang.nama_cabang')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_retur.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_salesman->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $q_salesman->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        $salesmen = $q_salesman->groupBy('marketing_penjualan.kode_salesman', 'salesman.nama_salesman', 'salesman.status_aktif_salesman', 'salesman.kode_cabang', 'cabang.nama_cabang')
            ->orderBy('salesman.kode_cabang', 'asc')
            ->orderBy('salesman.nama_salesman', 'asc')
            ->get();

        // Query Retur Netto (subtotal)
        $q_retur = DB::table('marketing_retur_detail')
            ->select(
                'marketing_penjualan.kode_salesman',
                DB::raw('YEAR(marketing_retur.tanggal) as tahun'),
                DB::raw('MONTH(marketing_retur.tanggal) as bulan'),
                DB::raw('SUM(marketing_retur_detail.subtotal) as total_retur')
            )
            ->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_retur.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_retur->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
                ->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $q_retur->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        $retur_data = $q_retur->groupBy('marketing_penjualan.kode_salesman', DB::raw('YEAR(marketing_retur.tanggal)'), DB::raw('MONTH(marketing_retur.tanggal)'))
            ->get();

        $retur_map = [];
        foreach ($retur_data as $r) {
            $retur_map[$r->kode_salesman][$r->tahun][$r->bulan] = $r->total_retur;
        }

        $data['salesmen'] = $salesmen;
        $data['years'] = $years;
        $data['retur_map'] = $retur_map;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['selected_salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=Rekap Retur Netto Multi Tahun.xls");
        }

        return view('marketing.laporan.rekapretur_netto_multitahun_cetak', $data);
    }

    public function cetakrekapretur_netto_multitahun_percabang($kode_cabang, Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $years = $request->tahun;
        if (empty($years)) {
            $years = [date('Y')];
        }
        sort($years);

        // Fetch cabang yang memiliki transaksi retur di tahun-tahun yang dipilih
        $q_cabang = DB::table('marketing_retur')
            ->select('cabang.kode_cabang', 'cabang.nama_cabang')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_retur.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_cabang->where('salesman.kode_cabang', $kode_cabang);
        }

        $cabang_list = $q_cabang
            ->groupBy('cabang.kode_cabang', 'cabang.nama_cabang')
            ->orderBy('cabang.nama_cabang', 'asc')
            ->get();

        // Query Retur Netto (subtotal)
        $q_retur = DB::table('marketing_retur_detail')
            ->select(
                'salesman.kode_cabang',
                DB::raw('YEAR(marketing_retur.tanggal) as tahun'),
                DB::raw('MONTH(marketing_retur.tanggal) as bulan'),
                DB::raw('SUM(marketing_retur_detail.subtotal) as total_retur')
            )
            ->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_retur.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_retur->where('salesman.kode_cabang', $kode_cabang);
        }

        $retur_data = $q_retur->groupBy('salesman.kode_cabang', DB::raw('YEAR(marketing_retur.tanggal)'), DB::raw('MONTH(marketing_retur.tanggal)'))
            ->get();

        $retur_map = [];
        foreach ($retur_data as $r) {
            $retur_map[$r->kode_cabang][$r->tahun][$r->bulan] = $r->total_retur;
        }

        $data['cabang_list'] = $cabang_list;
        $data['years'] = $years;
        $data['retur_map'] = $retur_map;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=Rekap Retur Netto per Cabang Multi Tahun.xls");
        }

        return view('marketing.laporan.rekapretur_netto_multitahun_percabang_cetak', $data);
    }

    public function cetakrekapretur_netto_multitahun_perregional($kode_cabang, Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $years = $request->tahun;
        if (empty($years)) {
            $years = [date('Y')];
        }
        sort($years);

        // Fetch regional yang memiliki transaksi retur di tahun-tahun yang dipilih
        $q_regional = DB::table('marketing_retur')
            ->select('regional.kode_regional', 'regional.nama_regional')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->join('regional', 'cabang.kode_regional', '=', 'regional.kode_regional')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_retur.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_regional->where('salesman.kode_cabang', $kode_cabang);
        }

        $regional_list = $q_regional
            ->groupBy('regional.kode_regional', 'regional.nama_regional')
            ->orderBy('regional.nama_regional', 'asc')
            ->get();

        // Query Retur Netto (subtotal)
        $q_retur = DB::table('marketing_retur_detail')
            ->select(
                'cabang.kode_regional',
                DB::raw('YEAR(marketing_retur.tanggal) as tahun'),
                DB::raw('MONTH(marketing_retur.tanggal) as bulan'),
                DB::raw('SUM(marketing_retur_detail.subtotal) as total_retur')
            )
            ->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->whereIn(DB::raw('YEAR(marketing_retur.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_retur->where('salesman.kode_cabang', $kode_cabang);
        }

        $retur_data = $q_retur->groupBy('cabang.kode_regional', DB::raw('YEAR(marketing_retur.tanggal)'), DB::raw('MONTH(marketing_retur.tanggal)'))
            ->get();

        $retur_map = [];
        foreach ($retur_data as $r) {
            $retur_map[$r->kode_regional][$r->tahun][$r->bulan] = $r->total_retur;
        }

        $data['regional_list'] = $regional_list;
        $data['years'] = $years;
        $data['retur_map'] = $retur_map;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=Rekap Retur Netto per Regional Multi Tahun.xls");
        }

        return view('marketing.laporan.rekapretur_netto_multitahun_perregional_cetak', $data);
    }

    public function cetakrekappiutang_multitahun($kode_cabang, Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $years = $request->tahun;
        if (empty($years)) {
            $years = [date('Y')];
        }
        sort($years);

        // Fetch salesmen who have credit sales in those years
        $q_salesman = DB::table('marketing_penjualan')
            ->select('marketing_penjualan.kode_salesman', 'salesman.nama_salesman', 'salesman.status_aktif_salesman', 'salesman.kode_cabang', 'cabang.nama_cabang')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan.jenis_transaksi', 'K')
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_salesman->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $q_salesman->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        $salesmen = $q_salesman->groupBy('marketing_penjualan.kode_salesman', 'salesman.nama_salesman', 'salesman.status_aktif_salesman', 'salesman.kode_cabang', 'cabang.nama_cabang')
            ->orderBy('salesman.kode_cabang', 'asc')
            ->orderBy('salesman.nama_salesman', 'asc')
            ->get();

        // 1. Credit Sales Bruto
        $q_bruto = DB::table('marketing_penjualan_detail')
            ->select(
                'marketing_penjualan.kode_salesman',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(marketing_penjualan_detail.subtotal) as total_bruto')
            )
            ->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan.jenis_transaksi', 'K')
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_bruto->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
                ->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $q_bruto->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        $bruto_data = $q_bruto->groupBy('marketing_penjualan.kode_salesman', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        // 2. Credit Sales Potongan, Potongan Istimewa, Penyesuaian, PPN
        $q_penjualan = DB::table('marketing_penjualan')
            ->select(
                'marketing_penjualan.kode_salesman',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(marketing_penjualan.potongan) as total_potongan'),
                DB::raw('SUM(marketing_penjualan.potongan_istimewa) as total_potongan_istimewa'),
                DB::raw('SUM(marketing_penjualan.penyesuaian) as total_penyesuaian'),
                DB::raw('SUM(marketing_penjualan.ppn) as total_ppn')
            )
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan.jenis_transaksi', 'K')
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_penjualan->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
                ->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $q_penjualan->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        $penjualan_data = $q_penjualan->groupBy('marketing_penjualan.kode_salesman', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        // 3. Retur on Credit Sales (PF)
        $q_retur = DB::table('marketing_retur_detail')
            ->select(
                'marketing_penjualan.kode_salesman',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(marketing_retur_detail.subtotal) as total_retur')
            )
            ->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan.jenis_transaksi', 'K')
            ->where('marketing_retur.jenis_retur', 'PF')
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_retur->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
                ->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $q_retur->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }

        $retur_data = $q_retur->groupBy('marketing_penjualan.kode_salesman', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        // Calculate Piutang (Total Piutang = Bruto - Potongan - Potongan Istimewa - Penyesuaian + PPN - Retur)
        $piutang_map = [];

        foreach ($bruto_data as $b) {
            if (!isset($piutang_map[$b->kode_salesman][$b->tahun][$b->bulan])) {
                $piutang_map[$b->kode_salesman][$b->tahun][$b->bulan] = 0;
            }
            $piutang_map[$b->kode_salesman][$b->tahun][$b->bulan] += $b->total_bruto;
        }

        foreach ($penjualan_data as $p) {
            if (!isset($piutang_map[$p->kode_salesman][$p->tahun][$p->bulan])) {
                $piutang_map[$p->kode_salesman][$p->tahun][$p->bulan] = 0;
            }
            $piutang_map[$p->kode_salesman][$p->tahun][$p->bulan] += (- $p->total_potongan - $p->total_potongan_istimewa - $p->total_penyesuaian + $p->total_ppn);
        }

        foreach ($retur_data as $r) {
            if (!isset($piutang_map[$r->kode_salesman][$r->tahun][$r->bulan])) {
                $piutang_map[$r->kode_salesman][$r->tahun][$r->bulan] = 0;
            }
            $piutang_map[$r->kode_salesman][$r->tahun][$r->bulan] -= $r->total_retur;
        }

        $data['salesmen'] = $salesmen;
        $data['years'] = $years;
        $data['piutang_map'] = $piutang_map;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['selected_salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=Rekap Piutang Multi Tahun.xls");
        }

        return view('marketing.laporan.rekappiutang_multitahun_cetak', $data);
    }

    public function cetakrekappiutang_multitahun_percabang($kode_cabang, Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $years = $request->tahun;
        if (empty($years)) {
            $years = [date('Y')];
        }
        sort($years);

        // Fetch cabang yang memiliki transaksi piutang di tahun-tahun yang dipilih
        $q_cabang = DB::table('marketing_penjualan')
            ->select('cabang.kode_cabang', 'cabang.nama_cabang')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan.jenis_transaksi', 'K')
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_cabang->where('salesman.kode_cabang', $kode_cabang);
        }

        $cabang_list = $q_cabang
            ->groupBy('cabang.kode_cabang', 'cabang.nama_cabang')
            ->orderBy('cabang.nama_cabang', 'asc')
            ->get();

        // 1. Credit Sales Bruto
        $q_bruto = DB::table('marketing_penjualan_detail')
            ->select(
                'salesman.kode_cabang',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(marketing_penjualan_detail.subtotal) as total_bruto')
            )
            ->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan.jenis_transaksi', 'K')
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_bruto->where('salesman.kode_cabang', $kode_cabang);
        }

        $bruto_data = $q_bruto->groupBy('salesman.kode_cabang', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        // 2. Credit Sales Potongan, Potongan Istimewa, Penyesuaian, PPN
        $q_penjualan = DB::table('marketing_penjualan')
            ->select(
                'salesman.kode_cabang',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(marketing_penjualan.potongan) as total_potongan'),
                DB::raw('SUM(marketing_penjualan.potongan_istimewa) as total_potongan_istimewa'),
                DB::raw('SUM(marketing_penjualan.penyesuaian) as total_penyesuaian'),
                DB::raw('SUM(marketing_penjualan.ppn) as total_ppn')
            )
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan.jenis_transaksi', 'K')
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_penjualan->where('salesman.kode_cabang', $kode_cabang);
        }

        $penjualan_data = $q_penjualan->groupBy('salesman.kode_cabang', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        // 3. Retur on Credit Sales (PF)
        $q_retur = DB::table('marketing_retur_detail')
            ->select(
                'salesman.kode_cabang',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(marketing_retur_detail.subtotal) as total_retur')
            )
            ->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan.jenis_transaksi', 'K')
            ->where('marketing_retur.jenis_retur', 'PF')
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_retur->where('salesman.kode_cabang', $kode_cabang);
        }

        $retur_data = $q_retur->groupBy('salesman.kode_cabang', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        // Calculate Piutang per Cabang per Year per Month
        $piutang_map = [];

        foreach ($bruto_data as $b) {
            if (!isset($piutang_map[$b->kode_cabang][$b->tahun][$b->bulan])) {
                $piutang_map[$b->kode_cabang][$b->tahun][$b->bulan] = 0;
            }
            $piutang_map[$b->kode_cabang][$b->tahun][$b->bulan] += $b->total_bruto;
        }

        foreach ($penjualan_data as $p) {
            if (!isset($piutang_map[$p->kode_cabang][$p->tahun][$p->bulan])) {
                $piutang_map[$p->kode_cabang][$p->tahun][$p->bulan] = 0;
            }
            $piutang_map[$p->kode_cabang][$p->tahun][$p->bulan] += (- $p->total_potongan - $p->total_potongan_istimewa - $p->total_penyesuaian + $p->total_ppn);
        }

        foreach ($retur_data as $r) {
            if (!isset($piutang_map[$r->kode_cabang][$r->tahun][$r->bulan])) {
                $piutang_map[$r->kode_cabang][$r->tahun][$r->bulan] = 0;
            }
            $piutang_map[$r->kode_cabang][$r->tahun][$r->bulan] -= $r->total_retur;
        }

        $data['cabang_list'] = $cabang_list;
        $data['years'] = $years;
        $data['piutang_map'] = $piutang_map;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=Rekap Piutang per Cabang Multi Tahun.xls");
        }

        return view('marketing.laporan.rekappiutang_multitahun_percabang_cetak', $data);
    }

    public function cetakrekappiutang_multitahun_perregional($kode_cabang, Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $years = $request->tahun;
        if (empty($years)) {
            $years = [date('Y')];
        }
        sort($years);

        // Fetch regional yang memiliki transaksi piutang di tahun-tahun yang dipilih
        $q_regional = DB::table('marketing_penjualan')
            ->select('regional.kode_regional', 'regional.nama_regional')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->join('regional', 'cabang.kode_regional', '=', 'regional.kode_regional')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan.jenis_transaksi', 'K')
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_regional->where('salesman.kode_cabang', $kode_cabang);
        }

        $regional_list = $q_regional
            ->groupBy('regional.kode_regional', 'regional.nama_regional')
            ->orderBy('regional.nama_regional', 'asc')
            ->get();

        // 1. Credit Sales Bruto
        $q_bruto = DB::table('marketing_penjualan_detail')
            ->select(
                'cabang.kode_regional',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(marketing_penjualan_detail.subtotal) as total_bruto')
            )
            ->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan.jenis_transaksi', 'K')
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_bruto->where('salesman.kode_cabang', $kode_cabang);
        }

        $bruto_data = $q_bruto->groupBy('cabang.kode_regional', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        // 2. Credit Sales Potongan, Potongan Istimewa, Penyesuaian, PPN
        $q_penjualan = DB::table('marketing_penjualan')
            ->select(
                'cabang.kode_regional',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(marketing_penjualan.potongan) as total_potongan'),
                DB::raw('SUM(marketing_penjualan.potongan_istimewa) as total_potongan_istimewa'),
                DB::raw('SUM(marketing_penjualan.penyesuaian) as total_penyesuaian'),
                DB::raw('SUM(marketing_penjualan.ppn) as total_ppn')
            )
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan.jenis_transaksi', 'K')
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_penjualan->where('salesman.kode_cabang', $kode_cabang);
        }

        $penjualan_data = $q_penjualan->groupBy('cabang.kode_regional', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        // 3. Retur on Credit Sales (PF)
        $q_retur = DB::table('marketing_retur_detail')
            ->select(
                'cabang.kode_regional',
                DB::raw('YEAR(marketing_penjualan.tanggal) as tahun'),
                DB::raw('MONTH(marketing_penjualan.tanggal) as bulan'),
                DB::raw('SUM(marketing_retur_detail.subtotal) as total_retur')
            )
            ->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('cabang', 'salesman.kode_cabang', '=', 'cabang.kode_cabang')
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan.jenis_transaksi', 'K')
            ->where('marketing_retur.jenis_retur', 'PF')
            ->whereIn(DB::raw('YEAR(marketing_penjualan.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_retur->where('salesman.kode_cabang', $kode_cabang);
        }

        $retur_data = $q_retur->groupBy('cabang.kode_regional', DB::raw('YEAR(marketing_penjualan.tanggal)'), DB::raw('MONTH(marketing_penjualan.tanggal)'))
            ->get();

        // Calculate Piutang per Regional per Year per Month
        $piutang_map = [];

        foreach ($bruto_data as $b) {
            if (!isset($piutang_map[$b->kode_regional][$b->tahun][$b->bulan])) {
                $piutang_map[$b->kode_regional][$b->tahun][$b->bulan] = 0;
            }
            $piutang_map[$b->kode_regional][$b->tahun][$b->bulan] += $b->total_bruto;
        }

        foreach ($penjualan_data as $p) {
            if (!isset($piutang_map[$p->kode_regional][$p->tahun][$p->bulan])) {
                $piutang_map[$p->kode_regional][$p->tahun][$p->bulan] = 0;
            }
            $piutang_map[$p->kode_regional][$p->tahun][$p->bulan] += (- $p->total_potongan - $p->total_potongan_istimewa - $p->total_penyesuaian + $p->total_ppn);
        }

        foreach ($retur_data as $r) {
            if (!isset($piutang_map[$r->kode_regional][$r->tahun][$r->bulan])) {
                $piutang_map[$r->kode_regional][$r->tahun][$r->bulan] = 0;
            }
            $piutang_map[$r->kode_regional][$r->tahun][$r->bulan] -= $r->total_retur;
        }

        $data['regional_list'] = $regional_list;
        $data['years'] = $years;
        $data['piutang_map'] = $piutang_map;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=Rekap Piutang per Regional Multi Tahun.xls");
        }

        return view('marketing.laporan.rekappiutang_multitahun_perregional_cetak', $data);
    }

    public function cetak_rekapaup($kode_cabang, Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }



        // $saldoawal = Saldoawalpiutangpelanggan::where('bulan', $bulan)->where('tahun', $tahun)->first();
        $saldoawal = Saldoawalpiutangpelanggan::where('tanggal', '<=', $request->tanggal)->orderBy('tanggal', 'desc')->first();
        $saldoawal_date = $saldoawal->tanggal;

        $querysaldoawal = Detailsaldoawalpiutangpelanggan::query();
        $querysaldoawal->select(
            'kode_salesman_baru',
            'salesman.nama_salesman',
            'salesman.kode_cabang',
            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 0 and 15,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_0_15"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 16 and 31,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_16_31"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 32 and 45,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_32_45"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 46 and 60,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_46_60"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 61 and 90,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_61_90"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 91 and 180,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_91_180"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 181 and 360,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_181_360"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 361 and 720,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_361_720"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) > 720,
            IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)
            - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_lebih_720"),

            DB::raw("SUM( IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)- IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0)) as total")
        );
        $querysaldoawal->join('marketing_saldoawal_piutang', 'marketing_saldoawal_piutang_detail.kode_saldo_awal', '=', 'marketing_saldoawal_piutang.kode_saldo_awal');
        $querysaldoawal->join('marketing_penjualan', 'marketing_saldoawal_piutang_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $querysaldoawal->leftJoin(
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur WHERE tanggal <= '$request->tanggal' GROUP BY no_faktur) AND tanggal <= '$request->tanggal'
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                WHERE marketing_penjualan.status_sampel = 0
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $querysaldoawal->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');
        $querysaldoawal->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $querysaldoawal->join('wilayah', 'pelanggan.kode_wilayah', '=', 'wilayah.kode_wilayah');

        // $querysaldoawal->where('bulan', $bulan);
        // $querysaldoawal->where('tahun', $tahun);
        $querysaldoawal->where('marketing_saldoawal_piutang.kode_saldo_awal', $saldoawal->kode_saldo_awal);
        $querysaldoawal->where('marketing_penjualan.status_sampel', 0);
        if (!empty($kode_cabang)) {
            $querysaldoawal->where('kode_cabang_baru', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $querysaldoawal->where('kode_salesman_baru', $request->kode_salesman);
        }



        $querysaldoawal->groupBy(
            'kode_salesman_baru',
            'salesman.nama_salesman',
            'salesman.kode_cabang',
        );



        $querypenjualan = Penjualan::query();
        $querypenjualan->select(
            'kode_salesman_baru',
            'salesman.nama_salesman',
            'salesman.kode_cabang',

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 0 and 15,
            (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_0_15"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 16 and 31,
        (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
        INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_16_31"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 32 and 45,
        (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
        INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_32_45"),


            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 46 and 60,
        (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
        INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_46_60"),


            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 61 and 90,
        (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
        INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_61_90"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 91 and 180,
        (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
        INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_91_180"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 181 and 360,
        (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
        INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_181_360"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal) between 361 and 720,
        (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
        INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_361_720"),

            DB::raw("SUM(IF(datediff('$request->tanggal',marketing_penjualan.tanggal)  > 720,
        (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
        INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0),0)) as umur_lebih_720"),

            DB::raw("SUM((SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn - IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$saldoawal_date' AND '$request->tanggal'),0)) as total")



        );
        $querypenjualan->leftJoin(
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$request->tanggal'
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                WHERE marketing_penjualan.status_sampel = 0
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $querypenjualan->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');
        $querypenjualan->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $querypenjualan->join('wilayah', 'pelanggan.kode_wilayah', '=', 'wilayah.kode_wilayah');
        $querypenjualan->whereBetween('marketing_penjualan.tanggal', [$saldoawal_date, $request->tanggal]);
        $querypenjualan->where('marketing_penjualan.status_sampel', 0);
        $querypenjualan->where('jenis_transaksi', 'K');
        $querypenjualan->where('status_batal', 0);
        if (!empty($kode_cabang)) {
            $querypenjualan->where('kode_cabang_baru', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $querypenjualan->where('kode_salesman_baru', $request->kode_salesman);
        }


        $querypenjualan->groupBy(
            'kode_salesman_baru',
            'salesman.nama_salesman',
            'salesman.kode_cabang',
        );


        $queryaup = $querysaldoawal->unionAll($querypenjualan)->get();

        $data['aup'] = $queryaup->groupBy('kode_salesman_baru')
            ->map(function ($item) {
                return [
                    'kode_salesman' => $item->first()->kode_salesman_baru,
                    'nama_salesman' => $item->first()->nama_salesman,
                    'kode_cabang' => $item->first()->kode_cabang,
                    'umur_0_15' => $item->sum(function ($row) {
                        return $row->umur_0_15;
                    }),
                    'umur_16_31' => $item->sum(function ($row) {
                        return $row->umur_16_31;
                    }),

                    'umur_32_45' => $item->sum(function ($row) {
                        return $row->umur_32_45;
                    }),
                    'umur_46_60' => $item->sum(function ($row) {
                        return $row->umur_46_60;
                    }),
                    'umur_61_90' => $item->sum(function ($row) {
                        return $row->umur_61_90;
                    }),
                    'umur_91_180' => $item->sum(function ($row) {
                        return $row->umur_91_180;
                    }),
                    'umur_181_360' => $item->sum(function ($row) {
                        return $row->umur_181_360;
                    }),

                    'umur_361_720' => $item->sum(function ($row) {
                        return $row->umur_361_720;
                    }),

                    'umur_lebih_720' => $item->sum(function ($row) {
                        return $row->umur_lebih_720;
                    }),

                    'total' => $item->sum(function ($row) {
                        return $row->total;
                    }),

                ];
            })
            ->sortBy(['kode_cabang', 'kode_salesman'])
            ->values()
            ->all();


        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();
        $data['tanggal'] = $request->tanggal;

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=AUP  $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.rekapaup_cetak', $data);
    }

    public function cetakrekappenjualanproduk($kode_cabang, $request)
    {
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();

        $query = Detailpenjualan::query();
        $query->select(
            'produk_harga.kode_produk',
            'produk.nama_produk',
            'produk.kode_jenis_produk',
            'nama_jenis_produk',
            DB::raw('SUM(marketing_penjualan_detail.subtotal) as jumlah')
        );
        $query->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $query->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');
        $query->join('produk_jenis', 'produk.kode_jenis_produk', '=', 'produk_jenis.kode_jenis_produk');
        $query->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $query->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $query->whereBetween('tanggal', [$request->dari, $request->sampai]);
        $query->where('marketing_penjualan.status_sampel', 0);
        if (!empty($request->kode_cabang)) {
            $query->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $query->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }
        $query->where('status_batal', 0);
        $query->groupBy('produk.nama_produk', 'produk_harga.kode_produk', 'produk.kode_jenis_produk', 'nama_jenis_produk');
        $query->orderBy('kode_jenis_produk', 'asc');

        $querypenjualan = Penjualan::query();
        $querypenjualan->select(
            DB::raw('SUM(potongan) as potongan'),
            DB::raw('SUM(potongan_istimewa) as potongan_istimewa'),
            DB::raw('SUM(penyesuaian) as penyesuaian'),
            DB::raw('SUM(ppn) as ppn'),
        );
        $querypenjualan->whereBetween('tanggal', [$request->dari, $request->sampai]);
        $querypenjualan->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $querypenjualan->where('marketing_penjualan.status_sampel', 0);
        if ($request->kode_cabang != "") {
            $querypenjualan->where('salesman.kode_cabang', $request->kode_cabang);
        }
        if ($request->id_karyawan != "") {
            $querypenjualan->where('marketing_penjualan.kode_salesman', $request->id_karyawan);
        }
        $querypenjualan->where('status_batal', 0);
        $data['penjualan'] = $querypenjualan->first();

        $queryretur = Detailretur::query();
        $queryretur->select(DB::raw('SUM(subtotal) as total_retur'));
        $queryretur->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
        $queryretur->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $queryretur->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $queryretur->whereBetween('marketing_retur.tanggal', [$request->dari, $request->sampai]);
        $queryretur->where('marketing_penjualan.status_sampel', 0);
        if (!empty($request->kode_cabang)) {
            $queryretur->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $queryretur->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }
        $queryretur->where('jenis_retur', 'PF');
        $data['retur'] = $queryretur->first();

        $data['rekappenjualan'] = $query->get();
        return view('marketing.laporan.rekappenjualan_produk_cetak', $data);
    }


    public function cetakrekappenjualanqty($kode_cabang, Request $request)
    {

        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);


        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();


        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }
        if (!empty($kode_cabang)) {
            $cabang = Cabang::where('kode_cabang', $kode_cabang)->get();
        } else {
            $cabang = Cabang::orderBy('kode_cabang', 'asc')->get();
        }
        $selectColumncabang = [];
        foreach ($cabang as $c) {
            $selectColumncabang[] = DB::raw("SUM(IF(salesman.kode_cabang = '$c->kode_cabang',jumlah,0)) as qty_" . $c->kode_cabang);
            $selectColumncabang[] = DB::raw("SUM(IF(salesman.kode_cabang = '$c->kode_cabang',subtotal,0)) as subtotal_" . $c->kode_cabang);
        }
        $query = Detailpenjualan::query();
        $query->select(
            'produk_harga.kode_produk',
            'produk.nama_produk',
            'produk.isi_pcs_dus',
            DB::raw('SUM(jumlah) as total_qty'),
            DB::raw('SUM(subtotal) as total_subtotal'),
            ...$selectColumncabang
        );
        $query->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $query->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');
        $query->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $query->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $query->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
        $query->where('marketing_penjualan.status_sampel', 0);
        if (!empty($request->kode_cabang)) {
            $query->where('salesman.kode_cabang', $request->kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $query->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }
        $query->where('status_promosi', 0);
        $query->where('status_batal', 0);
        $query->orderBy('produk.nama_produk', 'asc');
        $query->groupBy('produk_harga.kode_produk', 'produk.nama_produk', 'produk.isi_pcs_dus');
        $data['rekappenjualan'] = $query->get();
        $data['cbg'] = $cabang;
        return view('marketing.laporan.rekappenjualan_qty_cetak', $data);
    }

    public function cetakrekapretur($kode_cabang, Request $request)
    {
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();


        $qproduk = Detailretur::query();
        $qproduk->select('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus');
        $qproduk->join('produk_harga', 'marketing_retur_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $qproduk->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');
        $qproduk->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
        $qproduk->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $qproduk->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $qproduk->whereBetween('marketing_retur.tanggal', [$request->dari, $request->sampai]);
        $qproduk->where('marketing_penjualan.status_sampel', 0);
        if (!empty($request->kode_cabang)) {
            $qproduk->where('salesman.kode_cabang', $request->kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $qproduk->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }
        $qproduk->orderBy('produk_harga.kode_produk');
        $qproduk->groupby('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus');
        $produk = $qproduk->get();

        $selecColumproduct = [];
        foreach ($produk as $p) {
            $selecColumproduct[] = DB::raw("SUM(IF(produk_harga.kode_produk = '$p->kode_produk',jumlah,0)) as qty_" . $p->kode_produk);
            $selecColumproduct[] = DB::raw("SUM(IF(produk_harga.kode_produk = '$p->kode_produk',subtotal,0)) as subtotal_" . $p->kode_produk);
        }
        $query = Detailretur::query();
        $query->select(
            'marketing_penjualan.kode_salesman',
            'nama_salesman',
            'salesman.kode_cabang',
            DB::raw('SUM(subtotal) as total_retur'),
            DB::raw('SUM(IF(jenis_retur = "GB", subtotal, 0)) as total_retur_gb'),
            DB::raw('SUM(IF(jenis_retur = "PF", subtotal, 0)) as total_retur_pf'),
            ...$selecColumproduct
        );
        $query->join('produk_harga', 'marketing_retur_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $query->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
        $query->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $query->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $query->whereBetween('marketing_retur.tanggal', [$request->dari, $request->sampai]);
        $query->where('marketing_penjualan.status_sampel', 0);
        if (!empty($request->kode_cabang)) {
            $query->where('salesman.kode_cabang', $request->kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $query->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }
        $query->orderBy('salesman.kode_cabang', 'asc');
        $query->orderBy('salesman.nama_salesman', 'asc');
        $query->groupBy('marketing_penjualan.kode_salesman', 'salesman.kode_cabang', 'nama_salesman');
        $data['rekappenjualan'] = $query->get();
        $data['produk'] = $produk;
        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Rekap Retur $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.rekappenjualan_retur_cetak', $data);
    }

    public function cetak_rekappenjualan($kode_cabang, Request $request)
    {
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['cabang'] = Cabang::where('kode_cabang', $request->kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();
        $qproduk = Detailpenjualan::query();
        $qproduk->select('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus');
        $qproduk->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $qproduk->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');
        $qproduk->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $qproduk->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $qproduk->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
        $qproduk->where('marketing_penjualan.status_sampel', 0);
        if (!empty($request->kode_cabang)) {
            $qproduk->where('salesman.kode_cabang', $request->kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $qproduk->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }
        $qproduk->orderBy('produk_harga.kode_produk');
        $qproduk->groupby('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus');
        $produk = $qproduk->get();

        $selecColumproduct = [];
        $selectColumproductNull = [];
        foreach ($produk as $p) {
            $selecColumproduct[] = DB::raw("SUM(IF(produk_harga.kode_produk = '$p->kode_produk',subtotal,0)) as bruto_" . $p->kode_produk);
            $selectColumproductNull[] = DB::raw("SUM(0) as bruto_" . $p->kode_produk);
        }

        $querydetail = Detailpenjualan::query();
        $querydetail->select(
            'marketing_penjualan.kode_salesman',
            'nama_salesman',
            'salesman.kode_cabang',
            DB::raw('SUM(0) as potongan'),
            DB::raw('SUM(0) as potongan_istimewa'),
            DB::raw('SUM(0) as ppn'),
            DB::raw('SUM(0) as penyesuaian'),
            DB::raw('SUM(subtotal) as bruto'),
            DB::raw('SUM(0) as retur'),
            DB::raw('SUM(0) as penerimaanuang'),
            DB::raw('SUM(0) as penghapusanpiutang'),
            DB::raw('SUM(0) as diskonprogram'),
            DB::raw('SUM(0) as pps'),
            DB::raw('SUM(0) as pphk'),
            DB::raw('SUM(0) as vsp'),
            DB::raw('SUM(0) as kpbpb'),
            DB::raw('SUM(0) as wapu'),
            DB::raw('SUM(0) as pph22'),
            DB::raw('SUM(0) as lainnya'),
            DB::raw('SUM(0) as totalbayarpiutang'),
            DB::raw('SUM(0) as saldoawalpiutang'),
            DB::raw('SUM(0) as saldopiutangpindahan'),
            DB::raw('SUM(0) as saldopiutangpindahkesaleslain'),
            ...$selecColumproduct
        );
        $querydetail->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $querydetail->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $querydetail->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $querydetail->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
        $querydetail->where('marketing_penjualan.status_sampel', 0);
        $querydetail->where('status_batal', 0);
        if (!empty($kode_cabang)) {
            $querydetail->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $querydetail->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }
        $querydetail->groupBy('marketing_penjualan.kode_salesman', 'salesman.kode_cabang', 'nama_salesman');


        $querypenjualan = Penjualan::query();
        $querypenjualan->select(
            'marketing_penjualan.kode_salesman',
            'nama_salesman',
            'salesman.kode_cabang',
            DB::raw('SUM(potongan) as potongan'),
            DB::raw('SUM(potongan_istimewa) as potongan_istimewa'),
            DB::raw('SUM(ppn) as ppn'),
            DB::raw('SUM(penyesuaian) as penyesuaian'),
            DB::raw('SUM(0) as bruto'),
            DB::raw('SUM(0) as retur'),
            DB::raw('SUM(0) as penerimaanuang'),
            DB::raw('SUM(0) as penghapusanpiutang'),
            DB::raw('SUM(0) as diskonprogram'),
            DB::raw('SUM(0) as pps'),
            DB::raw('SUM(0) as pphk'),
            DB::raw('SUM(0) as vsp'),
            DB::raw('SUM(0) as kpbpb'),
            DB::raw('SUM(0) as wapu'),
            DB::raw('SUM(0) as pph22'),
            DB::raw('SUM(0) as lainnya'),
            DB::raw('SUM(0) as totalbayarpiutang'),
            DB::raw('SUM(0) as saldoawalpiutang'),
            DB::raw('SUM(0) as saldopiutangpindahan'),
            DB::raw('SUM(0) as saldopiutangpindahkesaleslain'),
            ...$selectColumproductNull
        );
        $querypenjualan->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $querypenjualan->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $querypenjualan->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
        $querypenjualan->where('marketing_penjualan.status_sampel', 0);
        $querypenjualan->where('status_batal', 0);
        $querypenjualan->where('nama_pelanggan', '!=', 'BATAL');
        if (!empty($kode_cabang)) {
            $querypenjualan->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $querypenjualan->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
        }
        $querypenjualan->groupBy('marketing_penjualan.kode_salesman', 'salesman.kode_cabang', 'nama_salesman');


        $queryretur = Detailretur::query();
        $queryretur->select(
            'salesman.kode_salesman',
            'salesman.nama_salesman',
            'salesman.kode_cabang',
            DB::raw('SUM(0) as potongan'),
            DB::raw('SUM(0) as potongan_istimewa'),
            DB::raw('SUM(0) as ppn'),
            DB::raw('SUM(0) as penyesuaian'),
            DB::raw('SUM(0) as bruto'),
            DB::raw('SUM(subtotal) as retur'),
            DB::raw('SUM(0) as penerimaanuang'),
            DB::raw('SUM(0) as penghapusanpiutang'),
            DB::raw('SUM(0) as diskonprogram'),
            DB::raw('SUM(0) as pps'),
            DB::raw('SUM(0) as pphk'),
            DB::raw('SUM(0) as vsp'),
            DB::raw('SUM(0) as kpbpb'),
            DB::raw('SUM(0) as wapu'),
            DB::raw('SUM(0) as pph22'),
            DB::raw('SUM(0) as lainnya'),
            DB::raw('SUM(0) as totalbayarpiutang'),
            DB::raw('SUM(0) as saldoawalpiutang'),
            DB::raw('SUM(0) as saldopiutangpindahan'),
            DB::raw('SUM(0) as saldopiutangpindahkesaleslain'),
            ...$selectColumproductNull
        );
        $queryretur->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
        $queryretur->leftJoin(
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur WHERE tanggal <= '$request->dari'  GROUP BY no_faktur)
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                WHERE marketing_penjualan.status_sampel = 0
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_retur.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $queryretur->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');
        $queryretur->whereBetween('marketing_retur.tanggal', [$request->dari, $request->sampai]);
        $queryretur->where('jenis_retur', 'PF');
        if (!empty($kode_cabang)) {
            $queryretur->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $queryretur->where('salesman.kode_salesman', $request->kode_salesman);
        }
        $queryretur->groupBy('salesman.kode_salesman', 'salesman.kode_cabang', 'nama_salesman');

        //dd($queryretur->get());

        $queryhistoribayar = Historibayarpenjualan::query();
        $queryhistoribayar->select(
            'marketing_penjualan_historibayar.kode_salesman',
            'salesman.nama_salesman',
            'salesman.kode_cabang',
            DB::raw('SUM(0) as potongan'),
            DB::raw('SUM(0) as potongan_istimewa'),
            DB::raw('SUM(0) as ppn'),
            DB::raw('SUM(0) as penyesuaian'),
            DB::raw('SUM(0) as bruto'),
            DB::raw('SUM(0) as retur'),
            DB::raw('SUM(IF(voucher = 0, jumlah, 0)) as penerimaanuang'),
            DB::raw('SUM(IF(jenis_voucher =\'1\', jumlah, 0)) as penghapusanpiutang'),
            DB::raw('SUM(IF(jenis_voucher =\'2\', jumlah, 0)) as diskonprogram'),
            DB::raw('SUM(IF(jenis_voucher =\'3\', jumlah, 0)) as pps'),
            DB::raw('SUM(IF(jenis_voucher =\'4\', jumlah, 0)) as pphk'),
            DB::raw('SUM(IF(jenis_voucher =\'6\', jumlah, 0)) as vsp'),
            DB::raw('SUM(IF(jenis_voucher =\'7\', jumlah, 0)) as kpbpb'),
            DB::raw('SUM(IF(jenis_voucher =\'8\', jumlah, 0)) as wapu'),
            DB::raw('SUM(IF(jenis_voucher =\'9\', jumlah, 0)) as pph22'),
            DB::raw('SUM(IF(jenis_voucher =\'5\', jumlah, 0)) as lainnya'),
            DB::raw('SUM(0) as totalbayarpiutang'),
            DB::raw('SUM(0) as saldoawalpiutang'),
            DB::raw('SUM(0) as saldopiutangpindahan'),
            DB::raw('SUM(0) as saldopiutangpindahkesaleslain'),
            ...$selectColumproductNull
        );
        $queryhistoribayar->join('salesman', 'marketing_penjualan_historibayar.kode_salesman', '=', 'salesman.kode_salesman');
        $queryhistoribayar->join('marketing_penjualan', 'marketing_penjualan_historibayar.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $queryhistoribayar->where('marketing_penjualan.status_sampel', 0);
        $queryhistoribayar->whereBetween('marketing_penjualan_historibayar.tanggal', [$request->dari, $request->sampai]);
        if (!empty($kode_cabang)) {
            $queryhistoribayar->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $queryhistoribayar->where('marketing_penjualan_historibayar.kode_salesman', $request->kode_salesman);
        }
        $queryhistoribayar->groupBy('marketing_penjualan_historibayar.kode_salesman', 'salesman.kode_cabang', 'nama_salesman');


        $bulan = date('m', strtotime($request->dari));
        $tahun = date('Y', strtotime($request->dari));
        //Saldoawal Piutang
        $querysaldoawalpiutang = Detailsaldoawalpiutangsalesman::query();
        $querysaldoawalpiutang->select(
            'salesman.kode_salesman',
            'salesman.nama_salesman',
            'salesman.kode_cabang',
            DB::raw('SUM(0) as potongan'),
            DB::raw('SUM(0) as potongan_istimewa'),
            DB::raw('SUM(0) as ppn'),
            DB::raw('SUM(0) as penyesuaian'),
            DB::raw('SUM(0) as bruto'),
            DB::raw('SUM(0) as retur'),
            DB::raw('SUM(0) as penerimaanuang'),
            DB::raw('SUM(0) as penghapusanpiutang'),
            DB::raw('SUM(0) as diskonprogram'),
            DB::raw('SUM(0) as pps'),
            DB::raw('SUM(0) as pphk'),
            DB::raw('SUM(0) as vsp'),
            DB::raw('SUM(0) as kpbpb'),
            DB::raw('SUM(0) as wapu'),
            DB::raw('SUM(0) as pph22'),
            DB::raw('SUM(0) as lainnya'),
            DB::raw('SUM(0) as totalbayarpiutang'),
            DB::raw('SUM(jumlah) as saldoawalpiutang'),
            DB::raw('SUM(0) as saldopiutangpindahan'),
            DB::raw('SUM(0) as saldopiutangpindahkesaleslain'),
            ...$selectColumproductNull
        );
        $querysaldoawalpiutang->join('salesman', 'marketing_sa_piutangsales_detail.kode_salesman', '=', 'salesman.kode_salesman');
        $querysaldoawalpiutang->join('marketing_sa_piutangsales', 'marketing_sa_piutangsales_detail.kode_saldo_awal', '=', 'marketing_sa_piutangsales.kode_saldo_awal');
        $querysaldoawalpiutang->where('bulan', $bulan);
        $querysaldoawalpiutang->where('tahun', $tahun);
        if (!empty($kode_cabang)) {
            $querysaldoawalpiutang->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $querysaldoawalpiutang->where('marketing_sa_piutangsales_detail.kode_salesman', $request->kode_salesman);
        }
        $querysaldoawalpiutang->groupBy('salesman.kode_salesman', 'salesman.kode_cabang', 'nama_salesman');

        // dd($querysaldoawalpiutang->get());

        $querybayarpiutang = Historibayarpenjualan::query();
        $querybayarpiutang->select(
            'salesman.kode_salesman',
            'salesman.nama_salesman',
            'salesman.kode_cabang',
            DB::raw('SUM(0) as potongan'),
            DB::raw('SUM(0) as potongan_istimewa'),
            DB::raw('SUM(0) as ppn'),
            DB::raw('SUM(0) as penyesuaian'),
            DB::raw('SUM(0) as bruto'),
            DB::raw('SUM(0) as retur'),
            DB::raw('SUM(0) as penerimaanuang'),
            DB::raw('SUM(0) as penghapusanpiutang'),
            DB::raw('SUM(0) as diskonprogram'),
            DB::raw('SUM(0) as pps'),
            DB::raw('SUM(0) as pphk'),
            DB::raw('SUM(0) as vsp'),
            DB::raw('SUM(0) as kpbpb'),
            DB::raw('SUM(0) as wapu'),
            DB::raw('SUM(0) as pph22'),
            DB::raw('SUM(0) as lainnya'),
            DB::raw('SUM(jumlah) as totalbayarpiutang'),
            DB::raw('SUM(0) as saldoawalpiutang'),
            DB::raw('SUM(0) as saldopiutangpindahan'),
            DB::raw('SUM(0) as saldopiutangpindahkesaleslain'),
            ...$selectColumproductNull
        );
        // $querybayarpiutang->join('marketing_penjualan', 'marketing_penjualan_historibayar.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $querybayarpiutang->leftJoin(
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur WHERE tanggal <= '$request->dari' GROUP BY no_faktur)
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                WHERE marketing_penjualan.status_sampel = 0
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan_historibayar.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $querybayarpiutang->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');

        $querybayarpiutang->whereBetween('marketing_penjualan_historibayar.tanggal', [$request->dari, $request->sampai]);
        if (!empty($kode_cabang)) {
            $querybayarpiutang->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $querybayarpiutang->where('salesman.kode_salesman', $request->kode_salesman);
        }
        $querybayarpiutang->groupBy('salesman.kode_salesman', 'salesman.kode_cabang', 'nama_salesman');

        // dd($querybayarpiutang->get());


        //Pindahan Piutang ke Sales Baru
        $querypiutangpindahan = Movefaktur::query();
        $querypiutangpindahan->select(
            'salesman.kode_salesman',
            'salesman.nama_salesman',
            'salesman.kode_cabang',
            DB::raw('SUM(0) as potongan'),
            DB::raw('SUM(0) as potongan_istimewa'),
            DB::raw('SUM(0) as ppn'),
            DB::raw('SUM(0) as penyesuaian'),
            DB::raw('SUM(0) as bruto'),
            DB::raw('SUM(0) as retur'),
            DB::raw('SUM(0) as penerimaanuang'),
            DB::raw('SUM(0) as penghapusanpiutang'),
            DB::raw('SUM(0) as diskonprogram'),
            DB::raw('SUM(0) as pps'),
            DB::raw('SUM(0) as pphk'),
            DB::raw('SUM(0) as vsp'),
            DB::raw('SUM(0) as kpbpb'),
            DB::raw('SUM(0) as wapu'),
            DB::raw('SUM(0) as pph22'),
            DB::raw('SUM(0) as lainnya'),
            DB::raw('SUM(0) as totalbayarpiutang'),
            DB::raw('SUM(0) as saldoawalpiutang'),
            DB::raw('SUM(saldopiutangpindahan) as saldopiutangpindahan'),
            DB::raw('SUM(0) as saldopiutangpindahkesaleslain'),
            ...$selectColumproductNull
        );

        $querypiutangpindahan->leftJoin(
            DB::raw("(
                    SELECT marketing_saldoawal_piutang_detail.no_faktur,
                    jumlah as saldopiutangpindahan
                    FROM
                    marketing_saldoawal_piutang_detail
                    INNER JOIN marketing_saldoawal_piutang ON marketing_saldoawal_piutang_detail.kode_saldo_awal = marketing_saldoawal_piutang.kode_saldo_awal
                    WHERE bulan = '$bulan' AND tahun = '$tahun'
            ) saldoawalfaktur"),
            function ($join) {
                $join->on('marketing_penjualan_movefaktur.no_faktur', '=', 'saldoawalfaktur.no_faktur');
            }
        );
        $querypiutangpindahan->join('salesman', 'marketing_penjualan_movefaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');

        $querypiutangpindahan->where('marketing_penjualan_movefaktur.tanggal', $request->dari);
        if (!empty($kode_cabang)) {
            $querypiutangpindahan->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $querypiutangpindahan->where('salesman.kode_salesman', $request->kode_salesman);
        }
        $querypiutangpindahan->groupBy('salesman.kode_salesman', 'salesman.kode_cabang', 'nama_salesman');



        $querypiutangpindahankesaleslain = Movefaktur::query();
        $querypiutangpindahankesaleslain->select(
            'salesman.kode_salesman',
            'salesman.nama_salesman',
            'salesman.kode_cabang',
            DB::raw('SUM(0) as potongan'),
            DB::raw('SUM(0) as potongan_istimewa'),
            DB::raw('SUM(0) as ppn'),
            DB::raw('SUM(0) as penyesuaian'),
            DB::raw('SUM(0) as bruto'),
            DB::raw('SUM(0) as retur'),
            DB::raw('SUM(0) as penerimaanuang'),
            DB::raw('SUM(0) as penghapusanpiutang'),
            DB::raw('SUM(0) as diskonprogram'),
            DB::raw('SUM(0) as pps'),
            DB::raw('SUM(0) as pphk'),
            DB::raw('SUM(0) as vsp'),
            DB::raw('SUM(0) as kpbpb'),
            DB::raw('SUM(0) as wapu'),
            DB::raw('SUM(0) as pph22'),
            DB::raw('SUM(0) as lainnya'),
            DB::raw('SUM(0) as totalbayarpiutang'),
            DB::raw('SUM(0) as saldoawalpiutang'),
            DB::raw('SUM(0) as saldopiutangpindahan'),
            DB::raw('SUM(saldopiutangpindahankesaleslain) as saldopiutangpindahkesaleslain'),
            ...$selectColumproductNull
        );

        $querypiutangpindahankesaleslain->leftJoin(
            DB::raw("(
                    SELECT marketing_saldoawal_piutang_detail.no_faktur,
                    jumlah as saldopiutangpindahankesaleslain
                    FROM
                    marketing_saldoawal_piutang_detail
                    INNER JOIN marketing_saldoawal_piutang ON marketing_saldoawal_piutang_detail.kode_saldo_awal = marketing_saldoawal_piutang.kode_saldo_awal
                    WHERE bulan = '$bulan' AND tahun = '$tahun'
            ) saldoawalfaktur"),
            function ($join) {
                $join->on('marketing_penjualan_movefaktur.no_faktur', '=', 'saldoawalfaktur.no_faktur');
            }
        );
        $querypiutangpindahankesaleslain->join('salesman', 'marketing_penjualan_movefaktur.kode_salesman_lama', '=', 'salesman.kode_salesman');

        $querypiutangpindahankesaleslain->where('marketing_penjualan_movefaktur.tanggal', $request->dari);
        if (!empty($kode_cabang)) {
            $querypiutangpindahankesaleslain->where('salesman.kode_cabang', $kode_cabang);
        }
        if (!empty($request->kode_salesman)) {
            $querypiutangpindahankesaleslain->where('salesman.kode_salesman', $request->kode_salesman);
        }
        $querypiutangpindahankesaleslain->groupBy('salesman.kode_salesman', 'salesman.kode_cabang', 'nama_salesman');


        $query_rekappenjualan = $querydetail->unionAll($querypenjualan)->unionAll($queryretur)->unionAll($queryhistoribayar)
            ->unionAll($querysaldoawalpiutang)
            ->unionAll($querybayarpiutang)
            ->unionAll($querypiutangpindahan)
            ->unionAll($querypiutangpindahankesaleslain)
            ->get();

        $rekappenjualan = $query_rekappenjualan->groupBy('kode_salesman', 'kode_cabang', 'nama_salesman')
            ->map(function ($item) use ($produk) {
                $result = [
                    'kode_salesman' => $item->first()->kode_salesman,
                    'kode_cabang' => $item->first()->kode_cabang,
                    'nama_salesman' => $item->first()->nama_salesman,
                    'potongan' => $item->sum('potongan'),
                    'potongan_istimewa' => $item->sum('potongan_istimewa'),
                    'ppn' => $item->sum('ppn'),
                    'penyesuaian' => $item->sum('penyesuaian'),
                    'bruto' => $item->sum('bruto'),
                    'retur' => $item->sum('retur'),
                    'penerimaanuang' => $item->sum('penerimaanuang'),
                    'pp' => $item->sum('penghapusanpiutang'),
                    'dp' => $item->sum('diskonprogram'),
                    'pps' => $item->sum('pps'),
                    'pphk' => $item->sum('pphk'),
                    'sp' => $item->sum('vsp'),
                    'kp' => $item->sum('kpbpb'),
                    'wapu' => $item->sum('wapu'),
                    'pph22' => $item->sum('pph22'),
                    'lain' => $item->sum('lainnya'),
                    'totalbayarpiutang' => $item->sum('totalbayarpiutang'),
                    'saldoawalpiutang' => $item->sum('saldoawalpiutang'),
                    'saldopiutangpindahan' => $item->sum('saldopiutangpindahan'),
                    'saldopiutangpindahkesaleslain' => $item->sum('saldopiutangpindahkesaleslain'),
                ];
                foreach ($produk as $p) {
                    $result['bruto_' . $p->kode_produk] = $item->sum('bruto_' . $p->kode_produk);
                }

                return $result;
            })
            ->sortBy(['kode_cabang', 'kode_salesman'])
            ->values()
            ->all();

        // dd($rekappenjualan);
        $data['rekappenjualan'] = $rekappenjualan;
        $data['produk'] = $produk;
        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Rekap Penjualan $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.rekappenjualan_cetak', $data);
    }


    public function cetakroutingsalesman(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }


        if ($request->formatlaporan == '1') {
            $query = Penjualan::query();
            $query->select(
                'marketing_penjualan.no_faktur',
                'tanggal',
                'marketing_penjualan.kode_pelanggan',
                'nama_pelanggan',
                'nama_wilayah',
                'routing'
            );
            $query->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
            $query->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
            $query->join('wilayah', 'pelanggan.kode_wilayah', '=', 'wilayah.kode_wilayah');
            $query->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
            $query->where('status_batal', 0);
            if (!empty($kode_cabang)) {
                $query->where('salesman.kode_cabang', $kode_cabang);
            }

            if (!empty($request->kode_salesman)) {
                $query->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
            }

            $routing = $query->get();

            $data['dari'] = $request->dari;
            $data['sampai'] = $request->sampai;
            $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();
            $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
            $data['routing'] = $routing;
            if (isset($_POST['exportButton'])) {
                header("Content-type: application/vnd-ms-excel");
                // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
                header("Content-Disposition: attachment; filename=Routing Salesman $request->dari-$request->sampai.xls");
            }
            return view('marketing.laporan.routingsalesman_cetak', $data);
        } else {
            $query = Penjualan::query();
            $query->select(
                'marketing_penjualan.kode_salesman',
                'nama_salesman',
                DB::raw('COUNT(no_faktur) as jmlkunjungan'),
                DB::raw("COUNT(
                CASE WHEN
                DAYNAME(tanggal)='Monday' AND routing like '%Senin%' OR
                DAYNAME(tanggal)='Tuesday' AND routing like '%Selasa%' OR
                DAYNAME(tanggal)='Wednesday' AND routing like '%Rabu%' OR
                DAYNAME(tanggal)='Thursday' AND routing like '%Kamis%' OR
                DAYNAME(tanggal)='Friday' AND routing like '%Jumat%' OR
                DAYNAME(tanggal)='Saturday' AND routing like '%Sabtu%' OR
                DAYNAME(tanggal)='Sunday' AND routing like '%Minggu%'  THEN no_faktur END ) as jmlsesuaijadwal"),
            );
            $query->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
            $query->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
            $query->where('status_batal', 0);
            if (!empty($kode_cabang)) {
                $query->where('salesman.kode_cabang', $kode_cabang);
            }
            $query->groupBy('marketing_penjualan.kode_salesman');
            $routing = $query->get();

            $data['dari'] = $request->dari;
            $data['sampai'] = $request->sampai;
            $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
            $data['routing'] = $routing;

            if (isset($_POST['exportButton'])) {
                header("Content-type: application/vnd-ms-excel");
                // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
                header("Content-Disposition: attachment; filename=Rekap Routing Salesman $request->dari-$request->sampai.xls");
            }
            return view('marketing.laporan.rekaproutingsalesman_cetak', $data);
        }
    }


    public function insentifom()
    {
        $data['list_bulan'] = config('global.list_bulan');
        $data['start_year'] = config('global.start_year');
        $cbg = new Cabang();
        $data['cabang'] = $cbg->getCabang();
        return view('marketing.laporan.insentifom', $data);
    }


    public function cetakinsentifom(Request $request)
    {
        if ($request->format == 'perjuli2026') {
            return $this->cetakinsentifomperjuli2026($request);
        }

        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $bulanlalu = getbulandantahunlalu($request->bulan, $request->tahun, 'bulan');
        $tahunlalu = getbulandantahunlalu($request->bulan, $request->tahun, 'tahun');

        if ($bulanlalu == 1) {
            $blnlast1 = 12;
            $thnlast1 = $request->tahun - 1;
        } else {
            $blnlast1 = $bulanlalu - 1;
            $thnlast1 = $request->tahun;
        }

        if ($request->bulan == 12) {
            $bln = 1;
            $thn = $request->tahun + 1;
        } else {
            $bln = $request->bulan + 1;
            $thn = $request->tahun;
        }

        $start_date_bulanlalu = $tahunlalu . "-" . $bulanlalu . "-01";
        $end_date_bulanlalu = date('Y-m-t', strtotime($start_date_bulanlalu));
        $hariini = date('Y-m-d');
        $dari = $request->tahun . "-" . $request->bulan . "-01";
        $sampai = date('Y-m-t', strtotime($dari));
        // $sampai = $hari

        if ($hariini < $sampai) {
            $sampai = $hariini;
        } else {
            $sampai = $sampai;
        }



        $lastmonth = date('Y-m-d', strtotime(date($dari) . '- 1 month'));
        $enddate_until_lastmonth = date('Y-m-t', strtotime($lastmonth));
        // if (date("d", strtotime($enddate)) == 31) {
        //     $enddate = date("Y-m", strtotime($enddate)) . "-30";
        // }


        //dd($lastdateofmonth);
        // $last3month = date('Y-m-d', strtotime('-3 month', strtotime($sampai)));
        $bulansampai = date('m', strtotime($sampai));
        $tahunsampai = date('Y', strtotime($sampai));
        $startmonth = $bulansampai - 3;
        $startyear = $tahunsampai;
        if ($startmonth <= 0) {
            $startmonth = $startmonth + 12;
            $startyear = $startyear - 1;
        } else {
            $startmonth = $startmonth;
            $startyear = $startyear;
        }

        $startmonth = $startmonth < 10 ? "0" . $startmonth : $startmonth;
        // $date = explode("-", $last3month);
        // dd($last3month);
        $startdate_from_3months = $startyear . "-" . $startmonth . "-01";

        // $ceknextBulan = DB::table('keuangan_setoranpusat')->where('omset_bulan', $request->bulan)->where('omset_tahun', $request->tahun)
        //     ->select('keuangan_ledger.tanggal as tgl_diterimapusat')
        //     ->leftJoin('keuangan_ledger_setoranpusat', 'keuangan_setoranpusat.kode_setoran', '=', 'keuangan_ledger_setoranpusat.kode_setoran')
        //     ->leftJoin('keuangan_ledger', 'keuangan_ledger_setoranpusat.no_bukti', '=', 'keuangan_ledger.no_bukti')
        //     ->whereRaw('MONTH(keuangan_ledger.tanggal) = ' . $bln)
        //     ->whereRaw('YEAR(keuangan_ledger.tanggal) = ' . $thn)
        //     ->where('kode_cabang', $kode_cabang)
        //     ->orderBy('tgl_diterimapusat', 'desc')
        //     ->first();

        // if ($ceknextBulan ==  null) {
        //     $end = date("Y-m-t", strtotime($dari));
        // } else {
        //     $end = $ceknextBulan->tgl_diterimapusat;
        // }

        //REALISASI CASHIN


        $setoran_dari = $request->tahun . "-" . $request->bulan . "-01";
        $setoran_sampai = date('Y-m-t', strtotime($setoran_dari));
        $tgl_awal_setoran = $setoran_dari;
        $tgl_akhir_setoran = $setoran_sampai;


        $nextbulan = getbulandantahunberikutnya($request->bulan, $request->tahun, "bulan");
        $nexttahun = getbulandantahunberikutnya($request->bulan, $request->tahun, "tahun");

        $lastbulan = getbulandantahunlalu($request->bulan, $request->tahun, "bulan");
        $lasttahun = getbulandantahunlalu($request->bulan, $request->tahun, "tahun");
        $dari_lastbulan = $lasttahun . "-" . $lastbulan . "-01";
        $sampai_lastbulan = date('Y-m-t', strtotime($dari_lastbulan));

        $lastduabulan = getbulandantahunlalu($lastbulan, $lasttahun, "bulan");
        $lastduabulantahun = getbulandantahunlalu($lastbulan, $lasttahun, "tahun");
        $dari_lastduabulan = $lastduabulantahun . "-" . $lastduabulan . "-01";
        $sampai_lastduabulan = date('Y-m-t', strtotime($dari_lastduabulan));


        //Jika Ada Setoran Omset Bulan Ini yang disetorkan di Bulan Berikutnya
        $ceksetordibulanberikutnya = Setoranpusat::where('omset_bulan', $request->bulan)->where('omset_tahun', $request->tahun)
            ->select('keuangan_ledger.tanggal as tanggal')
            ->leftJoin('keuangan_ledger_setoranpusat', 'keuangan_setoranpusat.kode_setoran', '=', 'keuangan_ledger_setoranpusat.kode_setoran')
            ->leftJoin('keuangan_ledger', 'keuangan_ledger_setoranpusat.no_bukti', '=', 'keuangan_ledger.no_bukti')
            ->whereRaw('MONTH(keuangan_ledger.tanggal) = ' . $nextbulan)
            ->whereRaw('YEAR(keuangan_ledger.tanggal) = ' . $nexttahun)
            ->where('kode_cabang', $kode_cabang)
            ->orderBy('keuangan_ledger.tanggal', 'desc')
            ->first();

        if ($ceksetordibulanberikutnya) {
            $setoran_sampai = $ceksetordibulanberikutnya->tanggal;
        }


        //Jika Ada Setoran Omset Bulan Ini yang disetorkan di Bulan Lalu
        $ceksetordibulanlalu = Setoranpusat::where('omset_bulan', $request->bulan)->where('omset_tahun', $request->tahun)
            ->select('keuangan_ledger.tanggal as tanggal')
            ->leftJoin('keuangan_ledger_setoranpusat', 'keuangan_setoranpusat.kode_setoran', '=', 'keuangan_ledger_setoranpusat.kode_setoran')
            ->leftJoin('keuangan_ledger', 'keuangan_ledger_setoranpusat.no_bukti', '=', 'keuangan_ledger.no_bukti')
            ->whereRaw('MONTH(keuangan_ledger.tanggal) = ' . $lastbulan)
            ->whereRaw('YEAR(keuangan_ledger.tanggal) = ' . $lasttahun)
            ->where('kode_cabang', $kode_cabang)
            ->orderBy('keuangan_ledger.tanggal', 'desc')
            ->first();

        if ($ceksetordibulanlalu) {
            $setoran_dari = $ceksetordibulanlalu->tanggal;
        }


        $querylhp = Setoranpenjualan::select('salesman.kode_cabang', DB::raw('SUM(lhp_tunai + lhp_tagihan) as total_lhp'))
            ->join('salesman', 'keuangan_setoranpenjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->whereBetween('keuangan_setoranpenjualan.tanggal', [$tgl_awal_setoran, $setoran_sampai])
            ->groupBy('salesman.kode_cabang');



        $querygirobulanlalu = Detailgiro::join('marketing_penjualan_giro', 'marketing_penjualan_giro_detail.kode_giro', '=', 'marketing_penjualan_giro.kode_giro')
            ->join('salesman', 'marketing_penjualan_giro.kode_salesman', '=', 'salesman.kode_salesman')
            ->leftJoin(
                DB::raw("(SELECT kode_giro,marketing_penjualan_historibayar.kode_salesman,salesman.kode_cabang,marketing_penjualan_historibayar.tanggal
            FROM marketing_penjualan_historibayar_giro
            INNER JOIN marketing_penjualan_historibayar ON marketing_penjualan_historibayar_giro.no_bukti = marketing_penjualan_historibayar.no_bukti
            INNER JOIN salesman  ON marketing_penjualan_historibayar.kode_salesman = salesman.kode_salesman
            GROUP BY kode_giro,kode_salesman,salesman.kode_cabang,marketing_penjualan_historibayar.tanggal
            ) historibayar"),
                function ($join) {
                    $join->on('marketing_penjualan_giro.kode_giro', '=', 'historibayar.kode_giro');
                }
            )

            ->select(
                DB::raw('IFNULL(historibayar.kode_cabang,salesman.kode_cabang) as kode_cabang'),
                DB::raw('SUM(jumlah) as totalgiro_bulanlalu')
            )
            ->whereBetween('marketing_penjualan_giro.tanggal', [$dari_lastduabulan, $sampai_lastbulan])
            ->where('salesman.kode_cabang', $kode_cabang)
            ->where('omset_bulan', $request->bulan)
            ->where('omset_tahun', $request->tahun)
            ->orWherebetween('marketing_penjualan_giro.tanggal', [$dari_lastbulan, $sampai_lastbulan])
            ->whereBetween('historibayar.tanggal', [$tgl_awal_setoran, $tgl_akhir_setoran])
            // ->where('salesman.kode_cabang', $kode_cabang)
            ->groupByRaw('IFNULL(historibayar.kode_cabang,salesman.kode_cabang)');


        // dd($querygirobulanlalu->get());

        $querygirobulanini = Detailgiro::join('marketing_penjualan_giro', 'marketing_penjualan_giro_detail.kode_giro', '=', 'marketing_penjualan_giro.kode_giro')
            ->join('salesman', 'marketing_penjualan_giro.kode_salesman', '=', 'salesman.kode_salesman')
            ->leftJoin(
                DB::raw("(SELECT kode_giro,kode_salesman,marketing_penjualan_historibayar.tanggal
            FROM marketing_penjualan_historibayar_giro
            INNER JOIN marketing_penjualan_historibayar ON marketing_penjualan_historibayar_giro.no_bukti = marketing_penjualan_historibayar.no_bukti
            GROUP BY kode_giro,kode_salesman,marketing_penjualan_historibayar.tanggal
            ) historibayar"),
                function ($join) {
                    $join->on('marketing_penjualan_giro.kode_giro', '=', 'historibayar.kode_giro');
                }
            )
            ->leftJoin('salesman as salesmanhb', 'historibayar.kode_salesman', '=', 'salesmanhb.kode_salesman')
            ->select(
                DB::raw('IFNULL(salesmanhb.kode_cabang,salesman.kode_cabang) as kode_cabang'),
                DB::raw('SUM(jumlah) as totalgiro_bulanini')
            )
            ->whereBetween('marketing_penjualan_giro.tanggal', [$tgl_awal_setoran, $tgl_akhir_setoran])
            ->where('salesman.kode_cabang', $kode_cabang)
            ->whereNull('historibayar.tanggal')
            ->whereNull('omset_bulan')
            ->whereNull('omset_tahun')
            ->whereNull('penggantian')
            ->orWherebetween('marketing_penjualan_giro.tanggal', [$tgl_awal_setoran, $tgl_akhir_setoran])
            ->where('historibayar.tanggal', '>', $tgl_akhir_setoran)
            // ->where('salesman.kode_cabang', $kode_cabang)
            //Tambahkan Where Jika $request->bulan == 12
            ->where(function ($query) use ($request) {
                if ($request->bulan == 12) {
                    $query->where('omset_bulan', '>=', 1);
                    $query->where('omset_tahun', '>=', $request->tahun);
                } else {
                    $query->where('omset_bulan', '>', $request->bulan);
                    $query->where('omset_tahun', '>=', $request->tahun);
                }
            })
            ->whereNull('penggantian')
            ->orWherebetween('marketing_penjualan_giro.tanggal', [$tgl_awal_setoran, $tgl_akhir_setoran])
            ->whereNull('historibayar.tanggal')
            // ->where('salesman.kode_cabang', $kode_cabang)
            ->where(function ($query) use ($request) {
                if ($request->bulan == 12) {
                    $query->where('omset_bulan', '>=', 1);
                    $query->where('omset_tahun', '>=', $request->tahun);
                } else {
                    $query->where('omset_bulan', '>', $request->bulan);
                    $query->where('omset_tahun', '>=', $request->tahun);
                }
            })
            ->where('penggantian', 1)
            ->orWherebetween('marketing_penjualan_giro.tanggal', [$tgl_awal_setoran, $tgl_akhir_setoran])
            ->where('historibayar.tanggal', '>', $tgl_akhir_setoran)
            // ->where('salesman.kode_cabang', $kode_cabang)
            ->whereNull('omset_bulan')
            ->whereNull('omset_tahun')
            ->whereNull('penggantian')
            ->groupByRaw('IFNULL(salesmanhb.kode_cabang,salesman.kode_cabang)');



        $querybelumsetorbulanini = Detailbelumsetor::select('salesman.kode_cabang', DB::raw('SUM(jumlah) as totalbelumsetor_bulanini'))
            ->join('salesman', 'keuangan_belumsetor_detail.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('keuangan_belumsetor', 'keuangan_belumsetor_detail.kode_belumsetor', '=', 'keuangan_belumsetor.kode_belumsetor')
            // ->where('kode_cabang', $kode_cabang)
            ->where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->groupBy('salesman.kode_cabang');



        $querybelumsetorbulanlalu = Detailbelumsetor::select('salesman.kode_cabang', DB::raw('SUM(jumlah) as totalbelumsetor_bulanlalu'))
            ->join('salesman', 'keuangan_belumsetor_detail.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('keuangan_belumsetor', 'keuangan_belumsetor_detail.kode_belumsetor', '=', 'keuangan_belumsetor.kode_belumsetor')
            // ->where('kode_cabang', $kode_cabang)
            ->where('bulan', $lastbulan)
            ->where('tahun', $lasttahun)
            ->groupBy('salesman.kode_cabang');



        //LJT

        $saldoawal = Saldoawalpiutangpelanggan::where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)->first();
        $saldoawal_date = $saldoawal ? $saldoawal->tanggal : $dari;
        $saldoawal_enddate = date('Y-m-t', strtotime($saldoawal_date));
        // dd($saldoawal->kode_saldo_awal);
        $querysaldoawal = Detailsaldoawalpiutangpelanggan::query();
        $querysaldoawal->select(
            'kode_cabang_baru',

            DB::raw("SUM(IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)-
                IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
                INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$dari' AND '$sampai'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$dari' AND '$sampai'),0)) as saldo_awal_piutang"),
        );
        $querysaldoawal->join('marketing_saldoawal_piutang', 'marketing_saldoawal_piutang_detail.kode_saldo_awal', '=', 'marketing_saldoawal_piutang.kode_saldo_awal');
        $querysaldoawal->join('marketing_penjualan', 'marketing_saldoawal_piutang_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $querysaldoawal->leftJoin(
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
                    WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$sampai'
                    ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $querysaldoawal->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');

        // $querysaldoawal->where('bulan', $bulan);
        // $querysaldoawal->where('tahun', $tahun);
        $querysaldoawal->where('marketing_saldoawal_piutang.kode_saldo_awal', $saldoawal ? $saldoawal->kode_saldo_awal : '');

        $querysaldoawal->whereRaw("IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)- IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
                INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$dari' AND '$sampai'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur  AND marketing_penjualan_historibayar.tanggal BETWEEN '$dari' AND '$sampai'),0) != 0");
        // $querysaldoawal->where('salesman.kode_cabang', $kode_cabang);
        $querysaldoawal->whereNotIn('marketing_penjualan.no_faktur', ['BGRE002560', 'BGRE003164']);
        $querysaldoawal->whereRaw("datediff('$sampai', marketing_penjualan.tanggal) > 30");
        $querysaldoawal->groupBy('kode_cabang_baru');


        $querypenjualan = Penjualan::query();
        $querypenjualan->select(
            'kode_cabang_baru as kode_cabang',
            DB::raw('SUM((SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur)) as bruto'),
            DB::raw('SUM(penyesuaian) as penyesuaian'),
            DB::raw('SUM(potongan) as potongan'),
            DB::raw('SUM(potongan_istimewa) as potongan_istimewa'),
            DB::raw('SUM(ppn) as ppn'),

            DB::raw("SUM((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$dari' AND '$sampai')) as retur"),

            DB::raw("SUM((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$dari' AND '$sampai')) as jmlbayar"),


        );
        $querypenjualan->leftJoin(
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$sampai'
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $querypenjualan->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');
        $querypenjualan->whereBetween('marketing_penjualan.tanggal', [$dari, $sampai]);
        $querypenjualan->where('jenis_transaksi', 'K');
        $querypenjualan->where('status_batal', 0);
        // $querypenjualan->where('salesman.kode_cabang', $kode_cabang);
        $querypenjualan->whereNotIn('marketing_penjualan.no_faktur', ['BGRE002560', 'BGRE003164']);
        $querypenjualan->whereRaw("datediff('$sampai', marketing_penjualan.tanggal) > 30");
        $querypenjualan->groupBy('kode_cabang_baru');


        $produk = Produk::orderby('kode_produk')->get();
        $selectColumretur = [];
        $selectColumnmutasi = [];
        $fieldRetur = [];
        $fieldMutasi = [];
        foreach ($produk as $p) {
            $selectColumretur[] = DB::raw("SUM(IF(produk_harga.kode_produk='$p->kode_produk',subtotal,0)) as `total_retur_" . $p->kode_produk . "`");
            $selectColumnmutasi[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RT',jumlah/isi_pcs_dus,0)) as `retur_" . $p->kode_produk . "`");
            $selectColumnmutasi[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RM',jumlah/isi_pcs_dus,0)) as `reject_mobil_" . $p->kode_produk . "`");
            $selectColumnmutasi[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RG',jumlah/isi_pcs_dus,0)) as `reject_gudang_" . $p->kode_produk . "`");
            $selectColumnmutasi[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RP',jumlah/isi_pcs_dus,0)) as `reject_pasar_" . $p->kode_produk . "`");
            $selectColumnmutasi[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RK',jumlah/isi_pcs_dus,0)) as `repack_" . $p->kode_produk . "`");
            $fieldRetur[] = "total_retur_" . $p->kode_produk;
            $fieldMutasi[] = "retur_" . $p->kode_produk;
            $fieldMutasi[] = "reject_mobil_" . $p->kode_produk;
            $fieldMutasi[] = "reject_gudang_" . $p->kode_produk;
            $fieldMutasi[] = "reject_pasar_" . $p->kode_produk;
            $fieldMutasi[] = "repack_" . $p->kode_produk;
        }
        //Retur
        $queryretur = Detailretur::query();
        $queryretur->select('salesman.kode_cabang', ...$selectColumretur);
        $queryretur->join('produk_harga', 'marketing_retur_detail.kode_harga', 'produk_harga.kode_harga');
        $queryretur->join('marketing_retur', 'marketing_retur_detail.no_retur', 'marketing_retur.no_retur');
        $queryretur->join('marketing_penjualan', 'marketing_retur.no_faktur', 'marketing_penjualan.no_faktur');
        $queryretur->join('salesman', 'marketing_penjualan.kode_salesman', 'salesman.kode_salesman');
        $queryretur->whereBetween('marketing_retur.tanggal', [$dari, $sampai]);
        $queryretur->groupBy('salesman.kode_cabang');


        $querymutasi = Detailmutasigudangcabang::query();
        $querymutasi->select('gudang_cabang_mutasi.kode_cabang', ...$selectColumnmutasi);
        $querymutasi->join('produk', 'gudang_cabang_mutasi_detail.kode_produk', '=', 'produk.kode_produk');
        $querymutasi->join('gudang_cabang_mutasi', 'gudang_cabang_mutasi_detail.no_mutasi', 'gudang_cabang_mutasi.no_mutasi');
        $querymutasi->whereBetween('gudang_cabang_mutasi.tanggal', [$dari, $sampai]);
        $querymutasi->whereIn('jenis_mutasi', ['RT', 'RM', 'RG', 'RP', 'RK']);
        $querymutasi->groupBy('gudang_cabang_mutasi.kode_cabang');


        $query = Cabang::query();
        $query->select(
            'cabang.kode_cabang',
            'nama_cabang',
            'jml_pelanggan',
            'jml_pelangan_bertransaksi',
            'jml_kapasitas',
            'jml_pengambilan',
            'penjualanbulanlalu',
            'penjualanbulanberjalan',
            'jmlkunjungan',
            'jmlsesuaijadwal',
            'lama_lpc',
            'jam_lpc',
            DB::raw('IFNULL(total_lhp, 0) + IFNULL(totalbelumsetor_bulanlalu, 0) + IFNULL(totalgiro_bulanlalu, 0) - IFNULL(totalgiro_bulanini, 0) - IFNULL(totalbelumsetor_bulanini, 0) as realisasi_cashin'),
            DB::raw('IFNULL(saldo_awal_piutang,0) + IFNULL(bruto,0) - IFNULL(penyesuaian,0) - IFNULL(potongan,0) - IFNULL(potongan_istimewa,0) + IFNULL(ppn,0) - IFNULL(retur,0) - IFNULL(jmlbayar,0) as saldo_akhir_piutang'),
            'jml_biaya',
            ...$fieldRetur,
            ...$fieldMutasi
        );
        $query->leftJoin(
            DB::raw("(
                SELECT salesman.kode_cabang, COUNT(DISTINCT IF(tanggal BETWEEN '$startdate_from_3months' AND '$enddate_until_lastmonth', kode_pelanggan, NULL)) AS jml_pelanggan,
                COUNT(DISTINCT IF(tanggal BETWEEN '$dari' AND '$sampai', kode_pelanggan, NULL)) AS jml_pelangan_bertransaksi
                FROM marketing_penjualan
                INNER JOIN salesman ON marketing_penjualan.kode_salesman = salesman.kode_salesman
                WHERE tanggal BETWEEN '$startdate_from_3months' AND '$sampai'  AND status_batal = 0
                GROUP BY salesman.kode_cabang
            ) pelangganaktif"),
            function ($join) {
                $join->on('cabang.kode_cabang', '=', 'pelangganaktif.kode_cabang');
            }
        );

        $query->leftjoin(
            DB::raw("(
                SELECT salesman.kode_cabang,SUM(kapasitas) as jml_kapasitas , SUM(jml_ambil)  as jml_pengambilan
                FROM gudang_cabang_dpb
                INNER JOIN salesman ON gudang_cabang_dpb.kode_salesman = salesman.kode_salesman
                INNER JOIN kendaraan ON gudang_cabang_dpb.kode_kendaraan = kendaraan.kode_kendaraan
                LEFT JOIN (
                    SElECT gudang_cabang_dpb_detail.no_dpb,
                        SUM(jml_ambil / produk.isi_pcs_dus) as jml_ambil
                        FROM gudang_cabang_dpb_detail
                        INNER JOIN produk ON gudang_cabang_dpb_detail.kode_produk = produk.kode_produk
                        GROUP BY gudang_cabang_dpb_detail.no_dpb
                ) pengambilan ON (gudang_cabang_dpb.no_dpb = pengambilan.no_dpb)

                WHERE tanggal_ambil BETWEEN '$dari' AND '$sampai' AND gudang_cabang_dpb.kode_kendaraan !='KD0092'
                GROUP BY salesman.kode_cabang
            ) kendaraan"),
            function ($join) {
                $join->on('cabang.kode_cabang', '=', 'kendaraan.kode_cabang');
            }
        );

        $query->leftjoin(
            DB::raw("(
                SELECT salesman.kode_cabang,
                SUM(IF(tanggal BETWEEN '$dari_lastbulan' AND '$sampai_lastbulan' , (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa  - penyesuaian + ppn,0)) as penjualanbulanlalu,
                 SUM(IF(tanggal BETWEEN '$dari' AND '$sampai' , (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa  - penyesuaian + ppn,0)) as penjualanbulanberjalan
                FROM marketing_penjualan
                INNER JOIN salesman ON marketing_penjualan.kode_salesman = salesman.kode_salesman
                WHERE tanggal BETWEEN '$dari_lastbulan' AND '$sampai'
                GROUP BY salesman.kode_cabang
            ) penjualan"),
            function ($join) {
                $join->on('cabang.kode_cabang', '=', 'penjualan.kode_cabang');
            }
        );

        $query->leftJoin(
            DB::raw("(
                SELECT
                salesman.kode_cabang,
                COUNT(no_faktur) as jmlkunjungan,
                COUNT(
                CASE WHEN
                DAYNAME(tanggal)='Monday' AND routing like '%Senin%' OR
                DAYNAME(tanggal)='Tuesday' AND routing like '%Selasa%' OR
                DAYNAME(tanggal)='Wednesday' AND routing like '%Rabu%' OR
                DAYNAME(tanggal)='Thursday' AND routing like '%Kamis%' OR
                DAYNAME(tanggal)='Friday' AND routing like '%Jumat%' OR
                DAYNAME(tanggal)='Saturday' AND routing like '%Sabtu%' OR
                DAYNAME(tanggal)='Sunday' AND routing like '%Minggu%'  THEN  marketing_penjualan.no_faktur END ) as jmlsesuaijadwal
                FROM
                `marketing_penjualan`
                INNER JOIN `salesman` ON `marketing_penjualan`.`kode_salesman` = `salesman`.`kode_salesman`
                WHERE `tanggal` BETWEEN '$dari' AND '$sampai' AND `status_batal` = '0'
                GROUP BY
                    salesman.kode_cabang
            ) kunjungan"),
            function ($join) {
                $join->on('cabang.kode_cabang', '=', 'kunjungan.kode_cabang');
            }
        );

        $query->leftjoin(
            DB::raw("(
                SELECT kode_cabang,datediff(tanggal,'$sampai') as lama_lpc,jam as jam_lpc
                FROM kirim_lpc
                WHERE bulan ='$request->bulan' AND tahun = '$request->tahun'
            ) lpc"),
            function ($join) {
                $join->on('cabang.kode_cabang', '=', 'lpc.kode_cabang');
            }
        );

        $query->leftJoinsub($querylhp, 'lhp', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'lhp.kode_cabang');
        });

        $query->leftJoinsub($querygirobulanlalu, 'girobulanlalu', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'girobulanlalu.kode_cabang');
        });

        $query->leftJoinsub($querygirobulanini, 'girobulanini', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'girobulanini.kode_cabang');
        });

        $query->leftJoinsub($querybelumsetorbulanini, 'belumsetorbulanini', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'belumsetorbulanini.kode_cabang');
        });

        $query->leftJoinsub($querybelumsetorbulanlalu, 'belumsetorbulanlalu', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'belumsetorbulanlalu.kode_cabang');
        });

        $query->leftjoinSub($querysaldoawal, 'saldoawalpiutang', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'saldoawalpiutang.kode_cabang_baru');
        });

        $query->leftjoinSub($querypenjualan, 'penjualanpiutang', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'penjualanpiutang.kode_cabang');
        });

        $query->leftjoinSub($queryretur, 'retur', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'retur.kode_cabang');
        });

        $query->leftjoinSub($querymutasi, 'mutasi', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'mutasi.kode_cabang');
        });



        $query->leftJoin(
            DB::raw("(
                SELECT accounting_costratio.kode_cabang,SUM(jumlah) as jml_biaya
                FROM accounting_costratio
                WHERE tanggal BETWEEN '$dari' AND '$sampai'
                GROUP BY accounting_costratio.kode_cabang
            ) costratio"),
            function ($join) {
                $join->on('cabang.kode_cabang', '=', 'costratio.kode_cabang');
            }
        );

        if (!empty($kode_cabang)) {
            $query->where('cabang.kode_cabang', $kode_cabang);
        }

        $data['produk'] = $produk;
        $data['insentif'] = $query->get();
        $data['bulan'] = $request->bulan;
        $data['tahun'] = $request->tahun;
        $data['cabang'] = Cabang::where('kode_cabang', $request->kode_cabang)->first();
        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Insentif Omset $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.insentifom_cetak', $data);
    }


    public function cetakinsentifomperjuli2026(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $bulanlalu = getbulandantahunlalu($request->bulan, $request->tahun, 'bulan');
        $tahunlalu = getbulandantahunlalu($request->bulan, $request->tahun, 'tahun');

        if ($bulanlalu == 1) {
            $blnlast1 = 12;
            $thnlast1 = $request->tahun - 1;
        } else {
            $blnlast1 = $bulanlalu - 1;
            $thnlast1 = $request->tahun;
        }

        if ($request->bulan == 12) {
            $bln = 1;
            $thn = $request->tahun + 1;
        } else {
            $bln = $request->bulan + 1;
            $thn = $request->tahun;
        }

        $start_date_bulanlalu = $tahunlalu . "-" . $bulanlalu . "-01";
        $end_date_bulanlalu = date('Y-m-t', strtotime($start_date_bulanlalu));
        $hariini = date('Y-m-d');
        $dari = $request->tahun . "-" . $request->bulan . "-01";
        $sampai = date('Y-m-t', strtotime($dari));
        // $sampai = $hari

        if ($hariini < $sampai) {
            $sampai = $hariini;
        } else {
            $sampai = $sampai;
        }



        $lastmonth = date('Y-m-d', strtotime(date($dari) . '- 1 month'));
        $enddate_until_lastmonth = date('Y-m-t', strtotime($lastmonth));
        // if (date("d", strtotime($enddate)) == 31) {
        //     $enddate = date("Y-m", strtotime($enddate)) . "-30";
        // }


        //dd($lastdateofmonth);
        // $last3month = date('Y-m-d', strtotime('-3 month', strtotime($sampai)));
        $bulansampai = date('m', strtotime($sampai));
        $tahunsampai = date('Y', strtotime($sampai));
        $startmonth = $bulansampai - 3;
        $startyear = $tahunsampai;
        if ($startmonth <= 0) {
            $startmonth = $startmonth + 12;
            $startyear = $startyear - 1;
        } else {
            $startmonth = $startmonth;
            $startyear = $startyear;
        }

        $startmonth = $startmonth < 10 ? "0" . $startmonth : $startmonth;
        // $date = explode("-", $last3month);
        // dd($last3month);
        $startdate_from_3months = $startyear . "-" . $startmonth . "-01";

        // $ceknextBulan = DB::table('keuangan_setoranpusat')->where('omset_bulan', $request->bulan)->where('omset_tahun', $request->tahun)
        //     ->select('keuangan_ledger.tanggal as tgl_diterimapusat')
        //     ->leftJoin('keuangan_ledger_setoranpusat', 'keuangan_setoranpusat.kode_setoran', '=', 'keuangan_ledger_setoranpusat.kode_setoran')
        //     ->leftJoin('keuangan_ledger', 'keuangan_ledger_setoranpusat.no_bukti', '=', 'keuangan_ledger.no_bukti')
        //     ->whereRaw('MONTH(keuangan_ledger.tanggal) = ' . $bln)
        //     ->whereRaw('YEAR(keuangan_ledger.tanggal) = ' . $thn)
        //     ->where('kode_cabang', $kode_cabang)
        //     ->orderBy('tgl_diterimapusat', 'desc')
        //     ->first();

        // if ($ceknextBulan ==  null) {
        //     $end = date("Y-m-t", strtotime($dari));
        // } else {
        //     $end = $ceknextBulan->tgl_diterimapusat;
        // }

        //REALISASI CASHIN


        $setoran_dari = $request->tahun . "-" . $request->bulan . "-01";
        $setoran_sampai = date('Y-m-t', strtotime($setoran_dari));
        $tgl_awal_setoran = $setoran_dari;
        $tgl_akhir_setoran = $setoran_sampai;


        $nextbulan = getbulandantahunberikutnya($request->bulan, $request->tahun, "bulan");
        $nexttahun = getbulandantahunberikutnya($request->bulan, $request->tahun, "tahun");

        $lastbulan = getbulandantahunlalu($request->bulan, $request->tahun, "bulan");
        $lasttahun = getbulandantahunlalu($request->bulan, $request->tahun, "tahun");
        $dari_lastbulan = $lasttahun . "-" . $lastbulan . "-01";
        $sampai_lastbulan = date('Y-m-t', strtotime($dari_lastbulan));

        $lastduabulan = getbulandantahunlalu($lastbulan, $lasttahun, "bulan");
        $lastduabulantahun = getbulandantahunlalu($lastbulan, $lasttahun, "tahun");
        $dari_lastduabulan = $lastduabulantahun . "-" . $lastduabulan . "-01";
        $sampai_lastduabulan = date('Y-m-t', strtotime($dari_lastduabulan));


        //Jika Ada Setoran Omset Bulan Ini yang disetorkan di Bulan Berikutnya
        $ceksetordibulanberikutnya = Setoranpusat::where('omset_bulan', $request->bulan)->where('omset_tahun', $request->tahun)
            ->select('keuangan_ledger.tanggal as tanggal')
            ->leftJoin('keuangan_ledger_setoranpusat', 'keuangan_setoranpusat.kode_setoran', '=', 'keuangan_ledger_setoranpusat.kode_setoran')
            ->leftJoin('keuangan_ledger', 'keuangan_ledger_setoranpusat.no_bukti', '=', 'keuangan_ledger.no_bukti')
            ->whereRaw('MONTH(keuangan_ledger.tanggal) = ' . $nextbulan)
            ->whereRaw('YEAR(keuangan_ledger.tanggal) = ' . $nexttahun)
            ->where('kode_cabang', $kode_cabang)
            ->orderBy('keuangan_ledger.tanggal', 'desc')
            ->first();

        if ($ceksetordibulanberikutnya) {
            $setoran_sampai = $ceksetordibulanberikutnya->tanggal;
        }


        //Jika Ada Setoran Omset Bulan Ini yang disetorkan di Bulan Lalu
        $ceksetordibulanlalu = Setoranpusat::where('omset_bulan', $request->bulan)->where('omset_tahun', $request->tahun)
            ->select('keuangan_ledger.tanggal as tanggal')
            ->leftJoin('keuangan_ledger_setoranpusat', 'keuangan_setoranpusat.kode_setoran', '=', 'keuangan_ledger_setoranpusat.kode_setoran')
            ->leftJoin('keuangan_ledger', 'keuangan_ledger_setoranpusat.no_bukti', '=', 'keuangan_ledger.no_bukti')
            ->whereRaw('MONTH(keuangan_ledger.tanggal) = ' . $lastbulan)
            ->whereRaw('YEAR(keuangan_ledger.tanggal) = ' . $lasttahun)
            ->where('kode_cabang', $kode_cabang)
            ->orderBy('keuangan_ledger.tanggal', 'desc')
            ->first();

        if ($ceksetordibulanlalu) {
            $setoran_dari = $ceksetordibulanlalu->tanggal;
        }


        $querylhp = Setoranpenjualan::select('salesman.kode_cabang', DB::raw('SUM(lhp_tunai + lhp_tagihan) as total_lhp'))
            ->join('salesman', 'keuangan_setoranpenjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->whereBetween('keuangan_setoranpenjualan.tanggal', [$tgl_awal_setoran, $setoran_sampai])
            ->groupBy('salesman.kode_cabang');



        $querygirobulanlalu = Detailgiro::join('marketing_penjualan_giro', 'marketing_penjualan_giro_detail.kode_giro', '=', 'marketing_penjualan_giro.kode_giro')
            ->join('salesman', 'marketing_penjualan_giro.kode_salesman', '=', 'salesman.kode_salesman')
            ->leftJoin(
                DB::raw("(SELECT kode_giro,marketing_penjualan_historibayar.kode_salesman,salesman.kode_cabang,marketing_penjualan_historibayar.tanggal
            FROM marketing_penjualan_historibayar_giro
            INNER JOIN marketing_penjualan_historibayar ON marketing_penjualan_historibayar_giro.no_bukti = marketing_penjualan_historibayar.no_bukti
            INNER JOIN salesman  ON marketing_penjualan_historibayar.kode_salesman = salesman.kode_salesman
            GROUP BY kode_giro,kode_salesman,salesman.kode_cabang,marketing_penjualan_historibayar.tanggal
            ) historibayar"),
                function ($join) {
                    $join->on('marketing_penjualan_giro.kode_giro', '=', 'historibayar.kode_giro');
                }
            )

            ->select(
                DB::raw('IFNULL(historibayar.kode_cabang,salesman.kode_cabang) as kode_cabang'),
                DB::raw('SUM(jumlah) as totalgiro_bulanlalu')
            )
            ->whereBetween('marketing_penjualan_giro.tanggal', [$dari_lastduabulan, $sampai_lastbulan])
            ->where('salesman.kode_cabang', $kode_cabang)
            ->where('omset_bulan', $request->bulan)
            ->where('omset_tahun', $request->tahun)
            ->orWherebetween('marketing_penjualan_giro.tanggal', [$dari_lastbulan, $sampai_lastbulan])
            ->whereBetween('historibayar.tanggal', [$tgl_awal_setoran, $tgl_akhir_setoran])
            // ->where('salesman.kode_cabang', $kode_cabang)
            ->groupByRaw('IFNULL(historibayar.kode_cabang,salesman.kode_cabang)');


        // dd($querygirobulanlalu->get());

        $querygirobulanini = Detailgiro::join('marketing_penjualan_giro', 'marketing_penjualan_giro_detail.kode_giro', '=', 'marketing_penjualan_giro.kode_giro')
            ->join('salesman', 'marketing_penjualan_giro.kode_salesman', '=', 'salesman.kode_salesman')
            ->leftJoin(
                DB::raw("(SELECT kode_giro,kode_salesman,marketing_penjualan_historibayar.tanggal
            FROM marketing_penjualan_historibayar_giro
            INNER JOIN marketing_penjualan_historibayar ON marketing_penjualan_historibayar_giro.no_bukti = marketing_penjualan_historibayar.no_bukti
            GROUP BY kode_giro,kode_salesman,marketing_penjualan_historibayar.tanggal
            ) historibayar"),
                function ($join) {
                    $join->on('marketing_penjualan_giro.kode_giro', '=', 'historibayar.kode_giro');
                }
            )
            ->leftJoin('salesman as salesmanhb', 'historibayar.kode_salesman', '=', 'salesmanhb.kode_salesman')
            ->select(
                DB::raw('IFNULL(salesmanhb.kode_cabang,salesman.kode_cabang) as kode_cabang'),
                DB::raw('SUM(jumlah) as totalgiro_bulanini')
            )
            ->whereBetween('marketing_penjualan_giro.tanggal', [$tgl_awal_setoran, $tgl_akhir_setoran])
            ->where('salesman.kode_cabang', $kode_cabang)
            ->whereNull('historibayar.tanggal')
            ->whereNull('omset_bulan')
            ->whereNull('omset_tahun')
            ->whereNull('penggantian')
            ->orWherebetween('marketing_penjualan_giro.tanggal', [$tgl_awal_setoran, $tgl_akhir_setoran])
            ->where('historibayar.tanggal', '>', $tgl_akhir_setoran)
            // ->where('salesman.kode_cabang', $kode_cabang)
            //Tambahkan Where Jika $request->bulan == 12
            ->where(function ($query) use ($request) {
                if ($request->bulan == 12) {
                    $query->where('omset_bulan', '>=', 1);
                    $query->where('omset_tahun', '>=', $request->tahun);
                } else {
                    $query->where('omset_bulan', '>', $request->bulan);
                    $query->where('omset_tahun', '>=', $request->tahun);
                }
            })
            ->whereNull('penggantian')
            ->orWherebetween('marketing_penjualan_giro.tanggal', [$tgl_awal_setoran, $tgl_akhir_setoran])
            ->whereNull('historibayar.tanggal')
            // ->where('salesman.kode_cabang', $kode_cabang)
            ->where(function ($query) use ($request) {
                if ($request->bulan == 12) {
                    $query->where('omset_bulan', '>=', 1);
                    $query->where('omset_tahun', '>=', $request->tahun);
                } else {
                    $query->where('omset_bulan', '>', $request->bulan);
                    $query->where('omset_tahun', '>=', $request->tahun);
                }
            })
            ->where('penggantian', 1)
            ->orWherebetween('marketing_penjualan_giro.tanggal', [$tgl_awal_setoran, $tgl_akhir_setoran])
            ->where('historibayar.tanggal', '>', $tgl_akhir_setoran)
            // ->where('salesman.kode_cabang', $kode_cabang)
            ->whereNull('omset_bulan')
            ->whereNull('omset_tahun')
            ->whereNull('penggantian')
            ->groupByRaw('IFNULL(salesmanhb.kode_cabang,salesman.kode_cabang)');



        $querybelumsetorbulanini = Detailbelumsetor::select('salesman.kode_cabang', DB::raw('SUM(jumlah) as totalbelumsetor_bulanini'))
            ->join('salesman', 'keuangan_belumsetor_detail.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('keuangan_belumsetor', 'keuangan_belumsetor_detail.kode_belumsetor', '=', 'keuangan_belumsetor.kode_belumsetor')
            // ->where('kode_cabang', $kode_cabang)
            ->where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->groupBy('salesman.kode_cabang');



        $querybelumsetorbulanlalu = Detailbelumsetor::select('salesman.kode_cabang', DB::raw('SUM(jumlah) as totalbelumsetor_bulanlalu'))
            ->join('salesman', 'keuangan_belumsetor_detail.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('keuangan_belumsetor', 'keuangan_belumsetor_detail.kode_belumsetor', '=', 'keuangan_belumsetor.kode_belumsetor')
            // ->where('kode_cabang', $kode_cabang)
            ->where('bulan', $lastbulan)
            ->where('tahun', $lasttahun)
            ->groupBy('salesman.kode_cabang');



        //LJT

        $saldoawal = Saldoawalpiutangpelanggan::where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)->first();
        $saldoawal_date = $saldoawal ? $saldoawal->tanggal : $dari;
        $saldoawal_enddate = date('Y-m-t', strtotime($saldoawal_date));
        // dd($saldoawal->kode_saldo_awal);
        $querysaldoawal = Detailsaldoawalpiutangpelanggan::query();
        $querysaldoawal->select(
            'kode_cabang_baru',

            DB::raw("SUM(IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)-
                IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
                INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$dari' AND '$sampai'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$dari' AND '$sampai'),0)) as saldo_awal_piutang"),
        );
        $querysaldoawal->join('marketing_saldoawal_piutang', 'marketing_saldoawal_piutang_detail.kode_saldo_awal', '=', 'marketing_saldoawal_piutang.kode_saldo_awal');
        $querysaldoawal->join('marketing_penjualan', 'marketing_saldoawal_piutang_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $querysaldoawal->leftJoin(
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
                    WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$sampai'
                    ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $querysaldoawal->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');

        // $querysaldoawal->where('bulan', $bulan);
        // $querysaldoawal->where('tahun', $tahun);
        $querysaldoawal->where('marketing_saldoawal_piutang.kode_saldo_awal', $saldoawal ? $saldoawal->kode_saldo_awal : '');

        $querysaldoawal->whereRaw("IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)- IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
                INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$dari' AND '$sampai'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur  AND marketing_penjualan_historibayar.tanggal BETWEEN '$dari' AND '$sampai'),0) != 0");
        // $querysaldoawal->where('salesman.kode_cabang', $kode_cabang);
        $querysaldoawal->whereNotIn('marketing_penjualan.no_faktur', ['BGRE002560', 'BGRE003164']);
        $querysaldoawal->whereRaw("datediff('$sampai', marketing_penjualan.tanggal) > 30");
        $querysaldoawal->groupBy('kode_cabang_baru');


        $querypenjualan = Penjualan::query();
        $querypenjualan->select(
            'kode_cabang_baru as kode_cabang',
            DB::raw('SUM((SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur)) as bruto'),
            DB::raw('SUM(penyesuaian) as penyesuaian'),
            DB::raw('SUM(potongan) as potongan'),
            DB::raw('SUM(potongan_istimewa) as potongan_istimewa'),
            DB::raw('SUM(ppn) as ppn'),

            DB::raw("SUM((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$dari' AND '$sampai')) as retur"),

            DB::raw("SUM((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur AND marketing_penjualan_historibayar.tanggal BETWEEN '$dari' AND '$sampai')) as jmlbayar"),


        );
        $querypenjualan->leftJoin(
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$sampai'
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $querypenjualan->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');
        $querypenjualan->whereBetween('marketing_penjualan.tanggal', [$dari, $sampai]);
        $querypenjualan->where('jenis_transaksi', 'K');
        $querypenjualan->where('status_batal', 0);
        // $querypenjualan->where('salesman.kode_cabang', $kode_cabang);
        $querypenjualan->whereNotIn('marketing_penjualan.no_faktur', ['BGRE002560', 'BGRE003164']);
        $querypenjualan->whereRaw("datediff('$sampai', marketing_penjualan.tanggal) > 30");
        $querypenjualan->groupBy('kode_cabang_baru');


        $produk = Produk::orderby('kode_produk')->get();
        $selectColumretur = [];
        $selectColumnmutasi = [];
        $fieldRetur = [];
        $fieldMutasi = [];
        foreach ($produk as $p) {
            $selectColumretur[] = DB::raw("SUM(IF(produk_harga.kode_produk='$p->kode_produk',subtotal,0)) as `total_retur_" . $p->kode_produk . "`");
            $selectColumnmutasi[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RT',jumlah/isi_pcs_dus,0)) as `retur_" . $p->kode_produk . "`");
            $selectColumnmutasi[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RM',jumlah/isi_pcs_dus,0)) as `reject_mobil_" . $p->kode_produk . "`");
            $selectColumnmutasi[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RG',jumlah/isi_pcs_dus,0)) as `reject_gudang_" . $p->kode_produk . "`");
            $selectColumnmutasi[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RP',jumlah/isi_pcs_dus,0)) as `reject_pasar_" . $p->kode_produk . "`");
            $selectColumnmutasi[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RK',jumlah/isi_pcs_dus,0)) as `repack_" . $p->kode_produk . "`");
            $fieldRetur[] = "total_retur_" . $p->kode_produk;
            $fieldMutasi[] = "retur_" . $p->kode_produk;
            $fieldMutasi[] = "reject_mobil_" . $p->kode_produk;
            $fieldMutasi[] = "reject_gudang_" . $p->kode_produk;
            $fieldMutasi[] = "reject_pasar_" . $p->kode_produk;
            $fieldMutasi[] = "repack_" . $p->kode_produk;
        }
        //Retur
        $queryretur = Detailretur::query();
        $queryretur->select('salesman.kode_cabang', ...$selectColumretur);
        $queryretur->join('produk_harga', 'marketing_retur_detail.kode_harga', 'produk_harga.kode_harga');
        $queryretur->join('marketing_retur', 'marketing_retur_detail.no_retur', 'marketing_retur.no_retur');
        $queryretur->join('marketing_penjualan', 'marketing_retur.no_faktur', 'marketing_penjualan.no_faktur');
        $queryretur->join('salesman', 'marketing_penjualan.kode_salesman', 'salesman.kode_salesman');
        $queryretur->whereBetween('marketing_retur.tanggal', [$dari, $sampai]);
        $queryretur->groupBy('salesman.kode_cabang');


        $querymutasi = Detailmutasigudangcabang::query();
        $querymutasi->select('gudang_cabang_mutasi.kode_cabang', ...$selectColumnmutasi);
        $querymutasi->join('produk', 'gudang_cabang_mutasi_detail.kode_produk', '=', 'produk.kode_produk');
        $querymutasi->join('gudang_cabang_mutasi', 'gudang_cabang_mutasi_detail.no_mutasi', 'gudang_cabang_mutasi.no_mutasi');
        $querymutasi->whereBetween('gudang_cabang_mutasi.tanggal', [$dari, $sampai]);
        $querymutasi->whereIn('jenis_mutasi', ['RT', 'RM', 'RG', 'RP', 'RK']);
        $querymutasi->groupBy('gudang_cabang_mutasi.kode_cabang');

        // Kriteria Validasi Kunjungan (Visit Validation) untuk Insentif OM:
        // 1. Tanggal kunjungan berada dalam periode laporan ($dari s/d $sampai).
        // 2. Jenis kunjungan (jenis_kunjungan) adalah 'OTS' (On The Spot).
        // 3. Transaksi penjualan pada faktur tersebut memenuhi salah satu syarat berikut:
        //    a. Transaksi Kredit (K) dengan total penjualan bersih >= Rp 1.000.000 (Subtotal - Potongan - Potongan Istimewa - Penyesuaian + PPN).
        //    b. Transaksi Tunai (T) yang memiliki Potongan (potongan > 0) ATAU Potongan Istimewa (potongan_istimewa > 0).
        // 4. Dihitung berdasarkan jumlah pelanggan unik yang dikunjungi (COUNT(DISTINCT kode_pelanggan)).
        $queryvisit = Visitpelanggan::query()
            ->join('marketing_penjualan', 'worksheetom_visitpelanggan.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->leftJoin(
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
                    WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$sampai'
                    ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
                ) pindahfaktur"),
                function ($join) {
                    $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
                }
            )
            ->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman')
            ->select(
                'kode_cabang_baru as kode_cabang',
                DB::raw('COUNT(DISTINCT marketing_penjualan.kode_pelanggan) as total_validasi_kunjungan')
            )
            ->whereBetween('worksheetom_visitpelanggan.tanggal', [$dari, $sampai])
            ->where('worksheetom_visitpelanggan.jenis_kunjungan', 'OTS')
            ->where(function ($q) {
                // Syarat transaksi penjualan:
                $q->where(function ($q2) {
                    // Kredit (K) dengan total bersih penjualan >= Rp 1.000.000
                    $q2->where('marketing_penjualan.jenis_transaksi', 'K')
                        ->whereRaw('((SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa - penyesuaian + ppn) >= 1000000');
                })->orWhere(function ($q2) {
                    // Tunai (T) yang memiliki potongan atau potongan istimewa
                    $q2->where('marketing_penjualan.jenis_transaksi', 'T')
                        ->where(function ($q3) {
                            $q3->where('marketing_penjualan.potongan', '>', 0)
                                ->orWhere('marketing_penjualan.potongan_istimewa', '>', 0);
                        });
                });
            })
            ->groupBy('kode_cabang_baru');

        $queryopname = Dokumenopname::query()
            ->select(
                'kode_cabang',
                DB::raw('COUNT(DISTINCT tanggal) as total_opname_harian')
            )
            ->whereBetween('tanggal', [$dari, $sampai])
            ->where('status_approval', 1)
            ->groupBy('kode_cabang');

        $query = Cabang::query();
        $query->select(
            'cabang.kode_cabang',
            'nama_cabang',
            'penjualanbulanberjalan',
            'lama_lpc',
            'jam_lpc',
            'total_validasi_kunjungan',
            'total_opname_harian',
            DB::raw('IFNULL(total_lhp, 0) + IFNULL(totalbelumsetor_bulanlalu, 0) + IFNULL(totalgiro_bulanlalu, 0) - IFNULL(totalgiro_bulanini, 0) - IFNULL(totalbelumsetor_bulanini, 0) as realisasi_cashin'),
            DB::raw('IFNULL(saldo_awal_piutang,0) + IFNULL(bruto,0) - IFNULL(penyesuaian,0) - IFNULL(potongan,0) - IFNULL(potongan_istimewa,0) + IFNULL(ppn,0) - IFNULL(retur,0) - IFNULL(jmlbayar,0) as saldo_akhir_piutang'),
            'jml_biaya',
            ...$fieldRetur,
            ...$fieldMutasi
        );

        $query->leftjoin(
            DB::raw("(
                SELECT salesman.kode_cabang,
                 SUM(IF(tanggal BETWEEN '$dari' AND '$sampai' , (SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) - potongan - potongan_istimewa  - penyesuaian + ppn,0)) as penjualanbulanberjalan
                FROM marketing_penjualan
                INNER JOIN salesman ON marketing_penjualan.kode_salesman = salesman.kode_salesman
                WHERE tanggal BETWEEN '$dari_lastbulan' AND '$sampai'
                GROUP BY salesman.kode_cabang
            ) penjualan"),
            function ($join) {
                $join->on('cabang.kode_cabang', '=', 'penjualan.kode_cabang');
            }
        );

        $query->leftjoin(
            DB::raw("(
                SELECT kode_cabang,datediff(tanggal,'$sampai') as lama_lpc,jam as jam_lpc
                FROM kirim_lpc
                WHERE bulan ='$request->bulan' AND tahun = '$request->tahun'
            ) lpc"),
            function ($join) {
                $join->on('cabang.kode_cabang', '=', 'lpc.kode_cabang');
            }
        );

        $query->leftJoinsub($querylhp, 'lhp', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'lhp.kode_cabang');
        });

        $query->leftJoinsub($querygirobulanlalu, 'girobulanlalu', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'girobulanlalu.kode_cabang');
        });

        $query->leftJoinsub($querygirobulanini, 'girobulanini', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'girobulanini.kode_cabang');
        });

        $query->leftJoinsub($querybelumsetorbulanini, 'belumsetorbulanini', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'belumsetorbulanini.kode_cabang');
        });

        $query->leftJoinsub($querybelumsetorbulanlalu, 'belumsetorbulanlalu', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'belumsetorbulanlalu.kode_cabang');
        });

        $query->leftjoinSub($querysaldoawal, 'saldoawalpiutang', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'saldoawalpiutang.kode_cabang_baru');
        });

        $query->leftjoinSub($querypenjualan, 'penjualanpiutang', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'penjualanpiutang.kode_cabang');
        });

        $query->leftjoinSub($queryretur, 'retur', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'retur.kode_cabang');
        });

        $query->leftjoinSub($querymutasi, 'mutasi', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'mutasi.kode_cabang');
        });

        $query->leftjoinSub($queryvisit, 'validasikunjungan', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'validasikunjungan.kode_cabang');
        });

        $query->leftjoinSub($queryopname, 'opnameharian', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'opnameharian.kode_cabang');
        });



        $query->leftJoin(
            DB::raw("(
                SELECT accounting_costratio.kode_cabang,SUM(jumlah) as jml_biaya
                FROM accounting_costratio
                WHERE tanggal BETWEEN '$dari' AND '$sampai'
                GROUP BY accounting_costratio.kode_cabang
            ) costratio"),
            function ($join) {
                $join->on('cabang.kode_cabang', '=', 'costratio.kode_cabang');
            }
        );

        if (!empty($kode_cabang)) {
            $query->where('cabang.kode_cabang', $kode_cabang);
        }

        $ytd_start = $request->tahun . "-01-01";

        // YTD Retur
        $ytd_queryretur = Detailretur::query();
        $ytd_queryretur->select('salesman.kode_cabang', ...$selectColumretur);
        $ytd_queryretur->join('produk_harga', 'marketing_retur_detail.kode_harga', 'produk_harga.kode_harga');
        $ytd_queryretur->join('marketing_retur', 'marketing_retur_detail.no_retur', 'marketing_retur.no_retur');
        $ytd_queryretur->join('marketing_penjualan', 'marketing_retur.no_faktur', 'marketing_penjualan.no_faktur');
        $ytd_queryretur->join('salesman', 'marketing_penjualan.kode_salesman', 'salesman.kode_salesman');
        $ytd_queryretur->whereBetween('marketing_retur.tanggal', [$ytd_start, $sampai]);
        if (!empty($kode_cabang)) {
            $ytd_queryretur->where('salesman.kode_cabang', $kode_cabang);
        }
        $ytd_queryretur->groupBy('salesman.kode_cabang');
        $ytd_retur = $ytd_queryretur->get()->keyBy('kode_cabang');

        // YTD Mutasi
        $ytd_querymutasi = Detailmutasigudangcabang::query();
        $ytd_querymutasi->select('gudang_cabang_mutasi.kode_cabang', ...$selectColumnmutasi);
        $ytd_querymutasi->join('produk', 'gudang_cabang_mutasi_detail.kode_produk', '=', 'produk.kode_produk');
        $ytd_querymutasi->join('gudang_cabang_mutasi', 'gudang_cabang_mutasi_detail.no_mutasi', 'gudang_cabang_mutasi.no_mutasi');
        $ytd_querymutasi->whereBetween('gudang_cabang_mutasi.tanggal', [$ytd_start, $sampai]);
        $ytd_querymutasi->whereIn('jenis_mutasi', ['RT', 'RM', 'RG', 'RP', 'RK']);
        if (!empty($kode_cabang)) {
            $ytd_querymutasi->where('gudang_cabang_mutasi.kode_cabang', $kode_cabang);
        }
        $ytd_querymutasi->groupBy('gudang_cabang_mutasi.kode_cabang');
        $ytd_mutasi = $ytd_querymutasi->get()->keyBy('kode_cabang');

        // YTD Netto Omset
        $ytd_sales_details_query = DB::table('marketing_penjualan_detail')
            ->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->whereBetween('marketing_penjualan.tanggal', [$ytd_start, $sampai])
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan_detail.status_promosi', 0);
        if (!empty($kode_cabang)) {
            $ytd_sales_details_query->where('salesman.kode_cabang', $kode_cabang);
        }
        $ytd_sales_details = $ytd_sales_details_query->select(
                'salesman.kode_cabang',
                DB::raw('SUM(marketing_penjualan_detail.subtotal) as bruto')
            )
            ->groupBy('salesman.kode_cabang')
            ->get()
            ->keyBy('kode_cabang');

        $ytd_sales_potongan_query = DB::table('marketing_penjualan')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->whereBetween('marketing_penjualan.tanggal', [$ytd_start, $sampai])
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan.status_batal', 0);
        if (!empty($kode_cabang)) {
            $ytd_sales_potongan_query->where('salesman.kode_cabang', $kode_cabang);
        }
        $ytd_sales_potongan = $ytd_sales_potongan_query->select(
                'salesman.kode_cabang',
                DB::raw('SUM(potongan) as potongan'),
                DB::raw('SUM(potongan_istimewa) as potongan_istimewa'),
                DB::raw('SUM(penyesuaian) as penyesuaian'),
                DB::raw('SUM(ppn) as ppn')
            )
            ->groupBy('salesman.kode_cabang')
            ->get()
            ->keyBy('kode_cabang');

        $ytd_retur_pf_query = DB::table('marketing_retur_detail')
            ->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur')
            ->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->whereBetween('marketing_retur.tanggal', [$ytd_start, $sampai])
            ->where('marketing_retur.jenis_retur', 'PF');
        if (!empty($kode_cabang)) {
            $ytd_retur_pf_query->where('salesman.kode_cabang', $kode_cabang);
        }
        $ytd_retur_pf = $ytd_retur_pf_query->select(
                'salesman.kode_cabang',
                DB::raw('SUM(marketing_retur_detail.subtotal) as total_retur')
            )
            ->groupBy('salesman.kode_cabang')
            ->get()
            ->keyBy('kode_cabang');

        $cabang_keys = array_unique(array_merge(
            $ytd_sales_details->keys()->toArray(),
            $ytd_sales_potongan->keys()->toArray(),
            $ytd_retur_pf->keys()->toArray()
        ));

        $ytd_netto = [];
        foreach ($cabang_keys as $kb) {
            $bruto = $ytd_sales_details[$kb]->bruto ?? 0;
            $pot = $ytd_sales_potongan[$kb] ?? null;
            $retur = $ytd_retur_pf[$kb]->total_retur ?? 0;
            
            $potongan = $pot->potongan ?? 0;
            $potongan_istimewa = $pot->potongan_istimewa ?? 0;
            $penyesuaian = $pot->penyesuaian ?? 0;
            $ppn = $pot->ppn ?? 0;

            $netto = $bruto - $potongan - $potongan_istimewa - $penyesuaian + $ppn - $retur;
            $ytd_netto[$kb] = $netto;
        }

        $data['produk'] = $produk;
        $data['insentif'] = $query->get();
        $data['ytd_retur'] = $ytd_retur;
        $data['ytd_mutasi'] = $ytd_mutasi;
        $data['ytd_netto'] = $ytd_netto;
        $data['bulan'] = $request->bulan;
        $data['tahun'] = $request->tahun;
        $data['cabang'] = Cabang::where('kode_cabang', $request->kode_cabang)->first();
        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Insentif Omset $request->dari-$request->sampai.xls");
        }
        return view('marketing.laporan.insentifom_perjuli2026_cetak', $data);
    }


    public function ratiobs()
    {
        $data['list_bulan'] = config('global.list_bulan');
        $data['start_year'] = config('global.start_year');
        $cbg = new Cabang();
        $data['cabang'] = $cbg->getCabang();
        return view('marketing.laporan.ratiobs', $data);
    }


    // public function cetakratiobs(Request $request)
    // {

    //     $roles_access_all_cabang = config('global.roles_access_all_cabang');
    //     $user = User::findorfail(auth()->user()->id);

    //     if (!$user->hasRole($roles_access_all_cabang)) {
    //         if ($user->hasRole('regional sales manager')) {
    //             $kode_cabang = $request->kode_cabang;
    //         } else {
    //             $kode_cabang = $user->kode_cabang;
    //         }
    //     } else {
    //         $kode_cabang = $request->kode_cabang;
    //     }

    //     $dari = $request->tahun . '-' . $request->bulan . '-01';
    //     $sampai = date('Y-m-t', strtotime($dari));
    //     $qproduk = Detailretur::query();
    //     $qproduk->select('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus');
    //     $qproduk->join('produk_harga', 'marketing_retur_detail.kode_harga', '=', 'produk_harga.kode_harga');
    //     $qproduk->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');
    //     $qproduk->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
    //     $qproduk->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur');
    //     $qproduk->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
    //     $qproduk->whereBetween('marketing_retur.tanggal', [$dari, $sampai]);
    //     $qproduk->orderBy('produk_harga.kode_produk');
    //     $qproduk->groupby('produk_harga.kode_produk');
    //     $produk = $qproduk->get();


    //     $selectReject = [];
    //     $fieldReject = [];
    //     $selectTotalretur = [];
    //     $fieldTotalretur = [];
    //     foreach ($produk as $p) {
    //         $selectReject[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RT',jumlah/isi_pcs_dus,0)) as `retur_" . $p->kode_produk . "`");
    //         $selectReject[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RM',jumlah/isi_pcs_dus,0)) as `reject_mobil_" . $p->kode_produk . "`");
    //         $selectReject[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RG',jumlah/isi_pcs_dus,0)) as `reject_gudang_" . $p->kode_produk . "`");
    //         $selectReject[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RP',jumlah/isi_pcs_dus,0)) as `reject_pasar_" . $p->kode_produk . "`");
    //         $selectReject[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RK',jumlah/isi_pcs_dus,0)) as `repack_" . $p->kode_produk . "`");
    //         $fieldReject[] = "retur_" . $p->kode_produk;
    //         $fieldReject[] = "reject_mobil_" . $p->kode_produk;
    //         $fieldReject[] = "reject_gudang_" . $p->kode_produk;
    //         $fieldReject[] = "reject_pasar_" . $p->kode_produk;
    //         $fieldReject[] = "repack_" . $p->kode_produk;
    //         $selectTotalretur[] = DB::raw("SUM(IF(produk_harga.kode_produk='$p->kode_produk',subtotal,0)) as `total_retur_" . $p->kode_produk . "`");
    //         $fieldTotalretur[] = "total_retur_" . $p->kode_produk;
    //     }

    //     $qreject = Detailmutasigudangcabang::query();
    //     $qreject->select('gudang_cabang_mutasi.kode_cabang', ...$selectReject);
    //     $qreject->join('gudang_cabang_mutasi', 'gudang_cabang_mutasi_detail.no_mutasi', '=', 'gudang_cabang_mutasi.no_mutasi');
    //     $qreject->join('produk', 'gudang_cabang_mutasi_detail.kode_produk', '=', 'produk.kode_produk');
    //     $qreject->whereBetween('gudang_cabang_mutasi.tanggal', [$dari, $sampai]);
    //     $qreject->whereIn('jenis_mutasi', ['RT', 'RM', 'RG', 'RP', 'RK']);
    //     $qreject->groupBy('gudang_cabang_mutasi.kode_cabang');


    //     $qretur = Detailretur::query();
    //     $qretur->select('salesman.kode_cabang', ...$selectTotalretur);
    //     $qretur->join('produk_harga', 'marketing_retur_detail.kode_harga', '=', 'produk_harga.kode_harga');
    //     $qretur->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
    //     $qretur->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur');
    //     $qretur->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
    //     $qretur->whereBetween('marketing_retur.tanggal', [$dari, $sampai]);
    //     $qretur->groupBy('salesman.kode_cabang');

    //     $query = Cabang::query();
    //     $query->select('cabang.kode_cabang', 'nama_cabang', ...$fieldReject, ...$fieldTotalretur);
    //     $query->leftjoinSub($qreject, 'reject', function ($join) {
    //         $join->on('cabang.kode_cabang', '=', 'reject.kode_cabang');
    //     });
    //     $query->leftjoinSub($qretur, 'retur', function ($join) {
    //         $join->on('cabang.kode_cabang', '=', 'retur.kode_cabang');
    //     });
    //     $query->orderBy('cabang.kode_cabang');
    //     if (!empty($kode_cabang)) {
    //         $query->where('cabang.kode_cabang', $kode_cabang);
    //     }
    //     $ratiobs = $query->get();


    //     $data['ratiobs'] = $ratiobs;
    //     $data['bulan'] = $request->bulan;
    //     $data['tahun'] = $request->tahun;
    //     $data['produk'] = $produk;
    //     if (isset($_POST['exportButton'])) {
    //         header("Content-type: application/vnd-ms-excel");
    //         // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
    //         header("Content-Disposition: attachment; filename=Ratiobs.xls");
    //     }
    //     return view('marketing.laporan.ratiobs_cetak', $data);
    // }

    // public function cetakratiobs(Request $request)
    // {

    //     $roles_access_all_cabang = config('global.roles_access_all_cabang');
    //     $user = User::findorfail(auth()->user()->id);

    //     if (!$user->hasRole($roles_access_all_cabang)) {
    //         if ($user->hasRole('regional sales manager')) {
    //             $kode_cabang = $request->kode_cabang;
    //         } else {
    //             $kode_cabang = $user->kode_cabang;
    //         }
    //     } else {
    //         $kode_cabang = $request->kode_cabang;
    //     }

    //     $dari = $request->tahun . '-' . $request->bulan . '-01';
    //     $sampai = date('Y-m-t', strtotime($dari));
    //     $dari_lalu = date('Y-m-01', strtotime('-1 month', strtotime($dari)));
    //     $sampai_lalu = date('Y-m-t', strtotime($dari_lalu));

    //     $qproduk = Detailretur::query();
    //     $qproduk->select('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus');
    //     $qproduk->join('produk_harga', 'marketing_retur_detail.kode_harga', '=', 'produk_harga.kode_harga');
    //     $qproduk->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');
    //     $qproduk->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
    //     $qproduk->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur');
    //     $qproduk->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
    //     $qproduk->whereBetween('marketing_retur.tanggal', [$dari, $sampai]);
    //     $qproduk->orderBy('produk_harga.kode_produk');
    //     $qproduk->groupBy(
    //         'produk_harga.kode_produk',
    //         'produk.nama_produk',
    //         'produk.isi_pcs_dus'
    //     );
    //     $produk = $qproduk->get();


    //     $selectReject = [];
    //     $fieldReject = [];
    //     $selectTotalretur = [];
    //     $fieldTotalretur = [];
    //     $selectRejectLast = [];
    //     $fieldRejectLast = [];
    //     $selectTotalreturLast = [];
    //     $fieldTotalreturLast = [];
    //     foreach ($produk as $p) {
    //         $selectReject[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RT',jumlah/isi_pcs_dus,0)) as `retur_" . $p->kode_produk . "`");
    //         $selectReject[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RM',jumlah/isi_pcs_dus,0)) as `reject_mobil_" . $p->kode_produk . "`");
    //         $selectReject[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RG',jumlah/isi_pcs_dus,0)) as `reject_gudang_" . $p->kode_produk . "`");
    //         $selectReject[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RP',jumlah/isi_pcs_dus,0)) as `reject_pasar_" . $p->kode_produk . "`");
    //         $selectReject[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RK',jumlah/isi_pcs_dus,0)) as `repack_" . $p->kode_produk . "`");
    //         $fieldReject[] = "reject_mobil_" . $p->kode_produk;
    //         $fieldReject[] = "reject_gudang_" . $p->kode_produk;
    //         $fieldReject[] = "reject_pasar_" . $p->kode_produk;
    //         $fieldReject[] = "repack_" . $p->kode_produk;
    //         $selectTotalretur[] = DB::raw("SUM(IF(produk_harga.kode_produk='$p->kode_produk',subtotal,0)) as `total_retur_" . $p->kode_produk . "`");
    //         $fieldReject[] = "retur_" . $p->kode_produk;
    //         $fieldTotalretur[] = "total_retur_" . $p->kode_produk;
    //         // BULAN SEKARANG
    //         $selectRejectLast[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RT',jumlah/isi_pcs_dus,0)) as `retur_lalu_" . $p->kode_produk . "`");
    //         $fieldRejectLast[] = "retur_lalu_" . $p->kode_produk;
    //         $selectTotalreturLast[] = DB::raw("SUM(IF(produk_harga.kode_produk='$p->kode_produk',subtotal,0)) as `total_retur_lalu_" . $p->kode_produk . "`");
    //         $fieldTotalreturLast[] = "total_retur_lalu_" . $p->kode_produk;
    //     }

    //     $qreject = Detailmutasigudangcabang::query();
    //     $qreject->select('gudang_cabang_mutasi.kode_cabang', ...$selectReject);
    //     $qreject->join('gudang_cabang_mutasi', 'gudang_cabang_mutasi_detail.no_mutasi', '=', 'gudang_cabang_mutasi.no_mutasi');
    //     $qreject->join('produk', 'gudang_cabang_mutasi_detail.kode_produk', '=', 'produk.kode_produk');
    //     $qreject->whereBetween('gudang_cabang_mutasi.tanggal', [$dari, $sampai]);
    //     $qreject->whereIn('jenis_mutasi', ['RT', 'RM', 'RG', 'RP', 'RK']);
    //     $qreject->groupBy('gudang_cabang_mutasi.kode_cabang');

    //     $qreject_lalu = Detailmutasigudangcabang::query();
    //     $qreject_lalu->select('gudang_cabang_mutasi.kode_cabang', ...$selectRejectLast);
    //     $qreject_lalu->join('gudang_cabang_mutasi', 'gudang_cabang_mutasi_detail.no_mutasi', '=', 'gudang_cabang_mutasi.no_mutasi');
    //     $qreject_lalu->join('produk', 'gudang_cabang_mutasi_detail.kode_produk', '=', 'produk.kode_produk');
    //     $qreject_lalu->whereBetween('gudang_cabang_mutasi.tanggal', [$dari_lalu, $sampai_lalu]);
    //     $qreject->whereIn('jenis_mutasi', ['RT', 'RM', 'RG', 'RP', 'RK']);
    //     $qreject_lalu->groupBy('gudang_cabang_mutasi.kode_cabang');

    //     $qretur_lalu = Detailretur::query();
    //     $qretur_lalu->select('salesman.kode_cabang', ...$selectTotalreturLast);
    //     $qretur_lalu->join('produk_harga', 'marketing_retur_detail.kode_harga', '=', 'produk_harga.kode_harga');
    //     $qretur_lalu->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
    //     $qretur_lalu->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur');
    //     $qretur_lalu->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
    //     $qretur_lalu->whereBetween('marketing_retur.tanggal', [$dari_lalu, $sampai_lalu]);
    //     $qretur_lalu->groupBy('salesman.kode_cabang');

    //     $qretur = Detailretur::query();
    //     $qretur->select('salesman.kode_cabang', ...$selectTotalretur);
    //     $qretur->join('produk_harga', 'marketing_retur_detail.kode_harga', '=', 'produk_harga.kode_harga');
    //     $qretur->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
    //     $qretur->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur');
    //     $qretur->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
    //     $qretur->whereBetween('marketing_retur.tanggal', [$dari, $sampai]);
    //     $qretur->groupBy('salesman.kode_cabang');

    //     $query = Cabang::query();
    //     $query->select(
    //         'cabang.kode_cabang',
    //         'nama_cabang',
    //         ...$fieldReject,
    //         ...$fieldTotalretur,
    //         ...$fieldRejectLast,
    //         ...$fieldTotalreturLast
    //     );

    //     $query->leftjoinSub($qreject_lalu, 'reject_lalu', function ($join) {
    //         $join->on('cabang.kode_cabang', '=', 'reject_lalu.kode_cabang');
    //     });

    //     $query->leftjoinSub($qretur_lalu, 'retur_lalu', function ($join) {
    //         $join->on('cabang.kode_cabang', '=', 'retur_lalu.kode_cabang');
    //     });
    //     $query->select(
    //         'cabang.kode_cabang',
    //         'nama_cabang',
    //         ...$fieldReject,
    //         ...$fieldTotalretur,
    //         ...$fieldRejectLast,
    //         ...$fieldTotalreturLast
    //     );
    //     $query->leftjoinSub($qreject, 'reject', function ($join) {
    //         $join->on('cabang.kode_cabang', '=', 'reject.kode_cabang');
    //     });
    //     $query->leftjoinSub($qretur, 'retur', function ($join) {
    //         $join->on('cabang.kode_cabang', '=', 'retur.kode_cabang');
    //     });
    //     $query->orderBy('cabang.kode_cabang');
    //     if (!empty($kode_cabang)) {
    //         $query->where('cabang.kode_cabang', $kode_cabang);
    //     }
    //     $ratiobs = $query->get();


    //     $data['ratiobs'] = $ratiobs;
    //     $data['bulan'] = $request->bulan;
    //     $data['tahun'] = $request->tahun;
    //     $data['produk'] = $produk;
    //     if (isset($_POST['exportButton'])) {
    //         header("Content-type: application/vnd-ms-excel");
    //         // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
    //         header("Content-Disposition: attachment; filename=Ratiobs.xls");
    //     }
    //     return view('marketing.laporan.ratiobs_cetak', $data);
    // }

    public function cetakratiobs(Request $request)
    {

        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $dari = $request->tahun . '-' . $request->bulan . '-01';
        $sampai = date('Y-m-t', strtotime($dari));
        $dari_lalu = date('Y-m-01', strtotime('-1 month', strtotime($dari)));
        $sampai_lalu = date('Y-m-t', strtotime($dari_lalu));

        $qproduk = Detailretur::query();
        $qproduk->select('produk_harga.kode_produk', 'nama_produk', 'isi_pcs_dus');
        $qproduk->join('produk_harga', 'marketing_retur_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $qproduk->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');
        $qproduk->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
        $qproduk->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $qproduk->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $qproduk->whereBetween('marketing_retur.tanggal', [$dari, $sampai]);
        $qproduk->orderBy('produk_harga.kode_produk');
        $qproduk->groupBy(
            'produk_harga.kode_produk',
            'produk.nama_produk',
            'produk.isi_pcs_dus'
        );
        $produk = $qproduk->get();


        $selectReject = [];
        $fieldReject = [];
        $selectTotalretur = [];
        $fieldTotalretur = [];
        $selectRejectLast = [];
        $fieldRejectLast = [];
        $selectTotalreturLast = [];
        $fieldTotalreturLast = [];
        foreach ($produk as $p) {
            $selectReject[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RT',jumlah/isi_pcs_dus,0)) as `retur_" . $p->kode_produk . "`");
            $selectReject[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RM',jumlah/isi_pcs_dus,0)) as `reject_mobil_" . $p->kode_produk . "`");
            $selectReject[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RG',jumlah/isi_pcs_dus,0)) as `reject_gudang_" . $p->kode_produk . "`");
            $selectReject[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RP',jumlah/isi_pcs_dus,0)) as `reject_pasar_" . $p->kode_produk . "`");
            $selectReject[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RK',jumlah/isi_pcs_dus,0)) as `repack_" . $p->kode_produk . "`");
            $fieldReject[] = "reject_mobil_" . $p->kode_produk;
            $fieldReject[] = "reject_gudang_" . $p->kode_produk;
            $fieldReject[] = "reject_pasar_" . $p->kode_produk;
            $fieldReject[] = "repack_" . $p->kode_produk;
            $selectTotalretur[] = DB::raw("SUM(IF(produk_harga.kode_produk='$p->kode_produk',subtotal,0)) as `total_retur_" . $p->kode_produk . "`");
            $fieldReject[] = "retur_" . $p->kode_produk;
            $fieldTotalretur[] = "total_retur_" . $p->kode_produk;
            // BULAN SEKARANG
            $selectRejectLast[] = DB::raw("SUM(IF(gudang_cabang_mutasi_detail.kode_produk='$p->kode_produk' AND jenis_mutasi='RT',jumlah/isi_pcs_dus,0)) as `retur_lalu_" . $p->kode_produk . "`");
            $fieldRejectLast[] = "retur_lalu_" . $p->kode_produk;
            $selectTotalreturLast[] = DB::raw("SUM(IF(produk_harga.kode_produk='$p->kode_produk',subtotal,0)) as `total_retur_lalu_" . $p->kode_produk . "`");
            $fieldTotalreturLast[] = "total_retur_lalu_" . $p->kode_produk;
        }

        $qreject = Detailmutasigudangcabang::query();
        $qreject->select('gudang_cabang_mutasi.kode_cabang', ...$selectReject);
        $qreject->join('gudang_cabang_mutasi', 'gudang_cabang_mutasi_detail.no_mutasi', '=', 'gudang_cabang_mutasi.no_mutasi');
        $qreject->join('produk', 'gudang_cabang_mutasi_detail.kode_produk', '=', 'produk.kode_produk');
        $qreject->whereBetween('gudang_cabang_mutasi.tanggal', [$dari, $sampai]);
        $qreject->whereIn('jenis_mutasi', ['RT', 'RM', 'RG', 'RP', 'RK']);
        $qreject->groupBy('gudang_cabang_mutasi.kode_cabang');

        $qreject_lalu = Detailmutasigudangcabang::query();
        $qreject_lalu->select('gudang_cabang_mutasi.kode_cabang', ...$selectRejectLast);
        $qreject_lalu->join('gudang_cabang_mutasi', 'gudang_cabang_mutasi_detail.no_mutasi', '=', 'gudang_cabang_mutasi.no_mutasi');
        $qreject_lalu->join('produk', 'gudang_cabang_mutasi_detail.kode_produk', '=', 'produk.kode_produk');
        $qreject_lalu->whereBetween('gudang_cabang_mutasi.tanggal', [$dari_lalu, $sampai_lalu]);
        $qreject->whereIn('jenis_mutasi', ['RT', 'RM', 'RG', 'RP', 'RK']);
        $qreject_lalu->groupBy('gudang_cabang_mutasi.kode_cabang');

        $qretur_lalu = Detailretur::query();
        $qretur_lalu->select('salesman.kode_cabang', ...$selectTotalreturLast);
        $qretur_lalu->join('produk_harga', 'marketing_retur_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $qretur_lalu->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
        $qretur_lalu->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $qretur_lalu->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $qretur_lalu->whereBetween('marketing_retur.tanggal', [$dari_lalu, $sampai_lalu]);
        $qretur_lalu->groupBy('salesman.kode_cabang');

        $qretur = Detailretur::query();
        $qretur->select('salesman.kode_cabang', ...$selectTotalretur);
        $qretur->join('produk_harga', 'marketing_retur_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $qretur->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
        $qretur->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $qretur->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $qretur->whereBetween('marketing_retur.tanggal', [$dari, $sampai]);
        $qretur->groupBy('salesman.kode_cabang');

        $query = Cabang::query();
        $query->select(
            'cabang.kode_cabang',
            'nama_cabang',
            ...$fieldReject,
            ...$fieldTotalretur,
            ...$fieldRejectLast,
            ...$fieldTotalreturLast
        );

        $query->leftjoinSub($qreject_lalu, 'reject_lalu', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'reject_lalu.kode_cabang');
        });

        $query->leftjoinSub($qretur_lalu, 'retur_lalu', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'retur_lalu.kode_cabang');
        });
        $query->select(
            'cabang.kode_cabang',
            'nama_cabang',
            ...$fieldReject,
            ...$fieldTotalretur,
            ...$fieldRejectLast,
            ...$fieldTotalreturLast
        );
        $query->leftjoinSub($qreject, 'reject', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'reject.kode_cabang');
        });
        $query->leftjoinSub($qretur, 'retur', function ($join) {
            $join->on('cabang.kode_cabang', '=', 'retur.kode_cabang');
        });
        $query->orderBy('cabang.kode_cabang');
        if (!empty($kode_cabang)) {
            $query->where('cabang.kode_cabang', $kode_cabang);
        }
        $ratiobs = $query->get();

        $harga_master_cabang = DB::table('produk_harga')
            ->select('kode_cabang', 'kode_produk', DB::raw('AVG(IFNULL(NULLIF(harga_retur_dus, 0), harga_dus)) as harga_rata_rata'))
            ->groupBy('kode_cabang', 'kode_produk')
            ->get()
            ->groupBy('kode_cabang')
            ->map(function ($items) {
                return $items->pluck('harga_rata_rata', 'kode_produk');
            })
            ->toArray();

        $harga_master_global = DB::table('produk_harga')
            ->select('kode_produk', DB::raw('AVG(IFNULL(NULLIF(harga_retur_dus, 0), harga_dus)) as harga_rata_rata'))
            ->groupBy('kode_produk')
            ->pluck('harga_rata_rata', 'kode_produk')
            ->toArray();

        $data['ratiobs'] = $ratiobs;
        $data['bulan'] = $request->bulan;
        $data['tahun'] = $request->tahun;
        $data['produk'] = $produk;
        $data['harga_master_cabang'] = $harga_master_cabang;
        $data['harga_master_global'] = $harga_master_global;
        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Ratiobs.xls");
        }
        return view('marketing.laporan.ratiobs_cetak', $data);
    }


    public function cetaksalesperfomance(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findorfail(auth()->user()->id);
        if (!$user->hasRole($roles_access_all_cabang)) {
            $kode_cabang = $user->kode_cabang;
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $subqueryPenjualan = DB::table('marketing_penjualan')
            ->select(
                'kode_pelanggan',
                DB::raw('DATE(created_at) as tgl_penjualan'),
                DB::raw('COUNT(no_faktur) as jml_penjualan')
            )
            ->whereBetween('created_at', [$request->dari . ' 00:00:00', $request->sampai . ' 23:59:59'])
            ->groupBy('kode_pelanggan', DB::raw('DATE(created_at)'));

        $sp = DB::table('marketing_penjualan_checkin')
            ->select(
                'marketing_penjualan_checkin.tanggal',
                'marketing_penjualan_checkin.kode_pelanggan',
                'pelanggan.nama_pelanggan',
                'marketing_penjualan_checkin.checkin_time',
                'marketing_penjualan_checkin.checkout_time',
                'marketing_penjualan_checkin.latitude',
                'marketing_penjualan_checkin.longitude',
                DB::raw('COALESCE(pj.jml_penjualan, 0) as cekpenjualan')
            )
            ->join('pelanggan', 'marketing_penjualan_checkin.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->leftJoinSub($subqueryPenjualan, 'pj', function ($join) {
                $join->on('marketing_penjualan_checkin.kode_pelanggan', '=', 'pj.kode_pelanggan')
                    ->on('marketing_penjualan_checkin.tanggal', '=', 'pj.tgl_penjualan');
            })
            ->where('marketing_penjualan_checkin.kode_salesman', $request->kode_salesman)
            ->whereBetween('marketing_penjualan_checkin.tanggal', [$request->dari, $request->sampai])
            ->orderBy('marketing_penjualan_checkin.tanggal')
            ->orderBy('marketing_penjualan_checkin.checkin_time')
            ->get();

        // $cek = Checkinpenjualan::where('kode_salesmand', $request->kode_salesman)
        //     ->whereBetween('tanggal', [$request->dari, $request->sampai])
        //     ->get();
        // dd($cek);

        $data['jmlkunjungan'] = Checkinpenjualan::whereBetween('tanggal', [$request->dari, $request->sampai])
            ->where('kode_salesman', $request->kode_salesman)
            ->count();

        $data['ec'] = Penjualan::selectRaw('DISTINCT(kode_pelanggan)')
            ->whereBetween('tanggal', [$request->dari, $request->sampai])
            ->where('kode_salesman', $request->kode_salesman)
            ->count();

        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $salesman = Salesman::where('kode_salesman', $request->kode_salesman)->first();
        if (empty($kode_cabang) && $salesman) {
            $kode_cabang = $salesman->kode_cabang;
        }
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = $salesman;
        $data['salesperfomance'] = $sp;
        if (isset($_GET['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Sales Performance.xls");
        }
        return view('marketing.laporan.salesperfomance_cetak', $data);
    }

    public function cetakpersentasesfa(Request $request)
    {
        $user = User::findorfail(auth()->user()->id);
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $query = Penjualan::query();
        $query->select(
            'marketing_penjualan.kode_salesman',
            'nama_salesman',
            'salesman.kode_cabang',
            DB::raw('COUNT(no_faktur) as totaltransaksi'),
            DB::raw('SUM(IF(users.kode_salesman = marketing_penjualan.kode_salesman,1,0)) as totaltransaksi_sfa'),
        );
        $query->leftJoin('users', 'marketing_penjualan.id_user', '=', 'users.id');
        $query->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        if (!empty($kode_cabang)) {
            $query->where('salesman.kode_cabang', $kode_cabang);
        }

        $query->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai]);
        $query->orderBy('salesman.kode_cabang');
        $query->orderBy('marketing_penjualan.kode_salesman');
        $query->groupBy('marketing_penjualan.kode_salesman', 'salesman.nama_salesman', 'salesman.kode_cabang');
        $persentasesfa = $query->get();


        $data['persentasesfa'] = $persentasesfa;

        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['persentase'] = $request->persentase;
        if (isset($_GET['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Persentase SFA.xls");
        }
        return view('marketing.laporan.persentasesfa_cetak', $data);
    }



    public function cetakpersentasedatapelanggan(Request $request)
    {
        $user = User::findorfail(auth()->user()->id);
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        $query = Pelanggan::query();
        $query->select(
            'pelanggan.kode_salesman',
            'nama_salesman',
            'salesman.kode_cabang',
            DB::raw('COUNT(kode_pelanggan) as jmlpelangganaktif'),
            DB::raw('SUM(IF(latitude IS NOT NULL AND latitude !=0 AND longitude IS NOT NULL AND longitude !=0,1,0)) as lokasi'),
            DB::raw('SUM(IF(status_lokasi=1,1,0)) as updatebysfa'),
            DB::raw('SUM(IF(signature_pemilik IS NOT NULL ,1,0)) as signature_pemilik'),
            DB::raw('SUM(IF(signature_karyawan IS NOT NULL ,1,0)) as signature_karyawan'),
            DB::raw('SUM(IF(LENGTH(pelanggan.no_hp_pelanggan) >= 10,1,0)) as nohpcomplete')
        );
        $query->join('salesman', 'pelanggan.kode_salesman', '=', 'salesman.kode_salesman');
        $query->where('pelanggan.tanggal_register', '<=', $request->sampai);
        if (!empty($kode_cabang)) {
            $query->where('salesman.kode_cabang', $kode_cabang);
        }
        $query->where('status_aktif_pelanggan', 1);
        $query->where('salesman.nama_salesman', '!=', '-');
        $query->orderBy('salesman.kode_cabang');
        $query->orderBy('pelanggan.kode_salesman');
        $query->groupBy('pelanggan.kode_salesman', 'salesman.nama_salesman', 'salesman.kode_cabang');
        $persentasedatapelanggan = $query->get();



        $data['persentasedatapelanggan'] = $persentasedatapelanggan;

        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();
        $data['salesman'] = Salesman::where('kode_salesman', $request->kode_salesman)->first();
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['persentase'] = $request->persentase;
        if (isset($_GET['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Persentase SFA.xls");
        }
        return view('marketing.laporan.persentasedatapelanggan_cetak', $data);
    }

    public function updatestatuspajak(Request $request)
    {
        $request->validate([
            'no_faktur' => 'required',
            'status_pajak' => 'required|in:0,1'
        ]);

        try {
            $penjualan = Penjualan::findOrFail($request->no_faktur);

            // Ambil base URL dari .env
            $baseUrl = config('services.sync_api.base_url');

            if (empty($baseUrl)) {
                return response()->json([
                    'success' => false,
                    'message' => 'SYNC_API_BASE_URL tidak di-set di konfigurasi'
                ], 500);
            }

            // Jika status_pajak = 1 (dicentang), kirim data ke API external terlebih dahulu
            if ($request->status_pajak == 1) {

                $kode_salesman_to_send = $penjualan->kode_salesman;


                // Cek Kode Cabang PKP Pelanggan / Penjualan
                $pelanggan = Pelanggan::where('kode_pelanggan', $penjualan->kode_pelanggan)->first();
                $salesmanAsal = Salesman::where('kode_salesman', $penjualan->kode_salesman)->first();

                $kode_cabang_pkp = !empty($penjualan->kode_pkp) ? $penjualan->kode_pkp : ($pelanggan ? $pelanggan->kode_cabang_pkp : null);

                if (!empty($kode_cabang_pkp)) {
                    // Jika kode_cabang_pkp sama dengan cabang asal, jangan ubah salesman
                    if ($salesmanAsal != null && $kode_cabang_pkp != $salesmanAsal->kode_cabang) {
                        $salesman = Salesman::where('kode_cabang', $kode_cabang_pkp)
                            ->where(function ($query) {
                                $query->where('nama_salesman', 'LIKE', '%Non Sales%')
                                    ->orWhere('nama_salesman', 'LIKE', '%Nonsales%');
                            })->first();

                        if ($salesman != null) {
                            $kode_salesman_to_send = $salesman->kode_salesman;
                        }
                    }
                }
                // Ambil detail penjualan lengkap dengan info produk & harga untuk auto-sync di Portax
                $details = Detailpenjualan::select(
                    'marketing_penjualan_detail.*',
                    'produk_harga.kode_produk',
                    'produk_harga.harga_retur_dus',
                    'produk_harga.harga_retur_pack',
                    'produk_harga.harga_retur_pcs',
                    'produk_harga.status_aktif_harga',
                    'produk_harga.status_ppn',
                    'produk_harga.status_promo',
                    'produk_harga.kode_cabang as kode_cabang_harga',
                    'produk_harga.kode_kategori_salesman as kode_kategori_salesman_harga',
                    'produk_harga.kode_pelanggan as kode_pelanggan_harga',
                    'produk.nama_produk',
                    'produk.satuan',
                    'produk.isi_pcs_dus',
                    'produk.isi_pack_dus',
                    'produk.isi_pcs_pack',
                    'produk.kode_kategori_produk',
                    'produk.kode_jenis_produk',
                    'produk.status_aktif_produk',
                    'produk.kode_sku',
                    'produk.kode_kategori_diskon'
                )
                    ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
                    ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
                    ->where('no_faktur', $request->no_faktur)->get();

                if ($details->isEmpty()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Detail penjualan tidak ditemukan'
                    ], 422);
                }

                // Siapkan data sesuai format API
                $data = [
                    'no_faktur' => $penjualan->no_faktur,
                    'tanggal' => $penjualan->tanggal,
                    'kode_pelanggan' => $penjualan->kode_pelanggan,
                    'kode_salesman' => $kode_salesman_to_send,
                    'kode_akun' => $penjualan->kode_akun ?? '1-1401',
                    'kode_akun_potongan' => $penjualan->kode_akun_potongan ?? '4-2201',
                    'kode_akun_penyesuaian' => $penjualan->kode_akun_penyesuaian ?? '4-2202',
                    'potongan_aida' => $penjualan->potongan_aida ?? 0,
                    'potongan_swan' => $penjualan->potongan_swan ?? 0,
                    'potongan_stick' => $penjualan->potongan_stick ?? 0,
                    'potongan_sp' => $penjualan->potongan_sp ?? 0,
                    'potongan_sambal' => $penjualan->potongan_sambal ?? 0,
                    'potongan' => $penjualan->potongan ?? 0,
                    'potis_aida' => $penjualan->potis_aida ?? 0,
                    'potis_swan' => $penjualan->potis_swan ?? 0,
                    'potis_stick' => $penjualan->potis_stick ?? 0,
                    'potongan_istimewa' => $penjualan->potongan_istimewa ?? 0,
                    'peny_aida' => $penjualan->peny_aida ?? 0,
                    'peny_swan' => $penjualan->peny_swan ?? 0,
                    'peny_stick' => $penjualan->peny_stick ?? 0,
                    'penyesuaian' => $penjualan->penyesuaian ?? 0,
                    'ppn' => $penjualan->ppn ?? 0,
                    'jenis_transaksi' => $penjualan->jenis_transaksi,
                    'jenis_bayar' => $penjualan->jenis_bayar,
                    'jatuh_tempo' => $penjualan->jatuh_tempo,
                    'status' => $penjualan->status,
                    'routing' => $penjualan->routing,
                    'signature' => $penjualan->signature,
                    'tanggal_pelunasan' => $penjualan->tanggal_pelunasan,
                    'print' => $penjualan->print ?? 0,
                    'id_user' => $penjualan->id_user,
                    'keterangan' => $penjualan->keterangan ?? '',
                    'status_batal' => $penjualan->status_batal ?? '0',
                    'lock_print' => $penjualan->lock_print ?? '0',
                    'salesman' => Salesman::where('kode_salesman', $penjualan->kode_salesman)->first(),
                    'pelanggan' => $pelanggan,
                    'wilayah' => ($pelanggan != null && !empty($pelanggan->kode_wilayah)) ? Wilayah::where('kode_wilayah', $pelanggan->kode_wilayah)->first() : null,
                    'detail' => [],
                    'historibayar' => []
                ];

                // Tambahkan detail penjualan
                foreach ($details as $detail) {
                    $data['detail'][] = [
                        'kode_harga' => $detail->kode_harga,
                        'harga_dus' => $detail->harga_dus ?? 0,
                        'harga_pack' => $detail->harga_pack ?? 0,
                        'harga_pcs' => $detail->harga_pcs ?? 0,
                        'jumlah' => $detail->jumlah,
                        'subtotal' => $detail->subtotal,
                        'status_promosi' => $detail->status_promosi ?? '0',
                        // Additional fields for auto-sync in Portax
                        'kode_produk' => $detail->kode_produk,
                        'nama_produk' => $detail->nama_produk,
                        'satuan' => $detail->satuan,
                        'isi_pcs_dus' => $detail->isi_pcs_dus,
                        'isi_pack_dus' => $detail->isi_pack_dus,
                        'isi_pcs_pack' => $detail->isi_pcs_pack,
                        'kode_kategori_produk' => $detail->kode_kategori_produk,
                        'kode_jenis_produk' => $detail->kode_jenis_produk,
                        'status_aktif_produk' => $detail->status_aktif_produk,
                        'kode_sku' => $detail->kode_sku,
                        'kode_kategori_diskon' => $detail->kode_kategori_diskon,
                        'kode_cabang_harga' => $detail->kode_cabang_harga,
                        'kode_kategori_salesman_harga' => $detail->kode_kategori_salesman_harga,
                        'kode_pelanggan_harga' => $detail->kode_pelanggan_harga,
                        'harga_retur_dus' => $detail->harga_retur_dus,
                        'harga_retur_pack' => $detail->harga_retur_pack,
                        'harga_retur_pcs' => $detail->harga_retur_pcs,
                        'status_aktif_harga' => $detail->status_aktif_harga,
                        'status_ppn' => $detail->status_ppn,
                        'status_promo' => $detail->status_promo,
                    ];
                }

                // Tambahkan histori bayar
                $historibayar = Historibayarpenjualan::where('no_faktur', $request->no_faktur)->get();
                foreach ($historibayar as $bayar) {
                    $data['historibayar'][] = [
                        'no_bukti' => $bayar->no_bukti,
                        'tanggal' => $bayar->tanggal,
                        'kode_salesman' => $bayar->kode_salesman,
                        'jenis_bayar' => $bayar->jenis_bayar,
                        'jumlah' => $bayar->jumlah,
                        'voucher' => $bayar->voucher,
                        'jenis_voucher' => $bayar->jenis_voucher,
                        'kode_lhp' => $bayar->kode_lhp,
                        'kode_akun' => $bayar->kode_akun,
                        'keterangan' => $bayar->keterangan,
                        'id_user' => $bayar->id_user
                    ];
                }

                // Kirim data ke API dengan timeout 30 detik
                $response = Http::timeout(30)->post($baseUrl . '/penjualan', $data);
                //dd($response->json());

                // Cek response dari API
                if (!$response->successful()) {
                    $errorMessage = 'Gagal sync ke API';
                    $responseData = $response->json();

                    if ($response->status() == 422) {
                        $errors = $response->json('errors');
                        if ($errors) {
                            $errorMessage .= ': ' . json_encode($errors);
                        } else {
                            $errorMessage .= ': ' . ($responseData['message'] ?? 'Validation Error');
                        }
                    } else {
                        $errorMessage .= ' (Status: ' . $response->status() . ')';
                        if (isset($responseData['message'])) {
                            $errorMessage .= ' - ' . $responseData['message'];
                        }
                        if (isset($responseData['error'])) {
                            $errorMessage .= ' | Error: ' . $responseData['error'];
                        }
                        if (isset($responseData['sql_error'])) {
                            $errorMessage .= ' | SQL: ' . $responseData['sql_error'];
                        }

                        if (empty($responseData)) {
                            $errorMessage .= ' - ' . substr($response->body(), 0, 150);
                        }
                    }

                    // Log error untuk debugging
                    Log::error("Sync penjualan gagal: {$request->no_faktur}", [
                        'status' => $response->status(),
                        'response' => $responseData ?? $response->body()
                    ]);

                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage
                    ], 422);
                }

                // Log success
                Log::info("Sync penjualan berhasil: {$request->no_faktur}");
            }
            // Jika status_pajak = 0 (uncheck), hapus data dari API external
            elseif ($request->status_pajak == 0 && $penjualan->status_pajak == 1) {
                // Kirim request DELETE ke API
                $response = Http::timeout(30)->delete($baseUrl . '/penjualan', [
                    'no_faktur' => $request->no_faktur
                ]);

                // Cek response dari API
                if (!$response->successful()) {
                    $errorMessage = 'Gagal menghapus data dari API';

                    if ($response->status() == 404) {
                        // Data tidak ditemukan di API, tapi tetap update status_pajak = 0
                        Log::warning("Data tidak ditemukan di API saat delete: {$request->no_faktur}");
                    } else {
                        $errorMessage .= ' (Status: ' . $response->status() . ')';
                        if ($response->json('message')) {
                            $errorMessage .= ' - ' . $response->json('message');
                        }

                        // Log error
                        Log::error("Delete penjualan gagal: {$request->no_faktur}", [
                            'status' => $response->status(),
                            'response' => $response->json()
                        ]);

                        return response()->json([
                            'success' => false,
                            'message' => $errorMessage
                        ], 422);
                    }
                }

                // Log success
                Log::info("Delete penjualan berhasil: {$request->no_faktur}");
            }

            // Jika sampai sini berarti sync/delete berhasil, update status_pajak
            $penjualan->status_pajak = $request->status_pajak;
            $penjualan->save();

            $message = 'Status pajak berhasil diupdate';
            if ($request->status_pajak == 1 && isset($response) && $response->successful()) {
                $message .= ' dan data berhasil disync ke API';
            } elseif ($request->status_pajak == 0 && isset($response) && $response->successful()) {
                $message .= ' dan data berhasil dihapus dari API';
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'status_pajak' => $penjualan->status_pajak
            ]);

        } catch (\Exception $e) {
            Log::error("Error updatestatuspajak: {$request->no_faktur}", [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate status pajak: ' . $e->getMessage()
            ], 500);
        }
    }

    public function syncAllPajak(Request $request)
    {

        set_time_limit(0);
        $user = User::findorfail(auth()->user()->id);
        $roles_access_all_cabang = config('global.roles_access_all_cabang');

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $kode_cabang = $request->kode_cabang;
            } else {
                $kode_cabang = $user->kode_cabang;
            }
        } else {
            $kode_cabang = $request->kode_cabang;
        }

        try {
            // 1. Get List of Invoices to Sync
            $query = Penjualan::query();
            $query->select('marketing_penjualan.no_faktur')
                ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
                ->where('marketing_penjualan.status_batal', 0); // Only active invoices

            if (!empty($request->no_faktur)) {
                $query->whereIn('marketing_penjualan.no_faktur', $request->no_faktur);
            } else {
                $query->whereBetween('marketing_penjualan.tanggal', [$request->dari, $request->sampai])
                    ->where('marketing_penjualan.status_pajak', 1); // Only those marked as Pajak

                if (!empty($kode_cabang)) {
                    $query->where('salesman.kode_cabang', $kode_cabang);
                }

                if (!empty($request->kode_salesman)) {
                    $query->where('marketing_penjualan.kode_salesman', $request->kode_salesman);
                }

                if (!empty($request->kode_pelanggan)) {
                    $query->where('marketing_penjualan.kode_pelanggan', $request->kode_pelanggan);
                }

                if (!empty($request->jenis_transaksi)) {
                    $query->where('marketing_penjualan.jenis_transaksi', $request->jenis_transaksi);
                }
            }

            $fakturs = $query->get();

            $baseUrl = config('services.sync_api.base_url');
            if (empty($baseUrl)) {
                return response()->json(['success' => false, 'message' => 'SYNC_API_BASE_URL not configured'], 500);
            }

            // Pre-Delete: Hapus data lama di server sebelum batch sync
            $preDeletePayload = [];
            if (!empty($request->no_faktur)) {
                $preDeletePayload['no_faktur'] = $request->no_faktur;
            } else {
                if (!empty($kode_cabang)) {
                    $preDeletePayload['kode_cabang'] = $kode_cabang;
                }
                if (!empty($request->kode_salesman)) {
                    $preDeletePayload['kode_salesman'] = $request->kode_salesman;
                }
                if (!empty($request->dari)) {
                    $preDeletePayload['dari'] = $request->dari;
                }
                if (!empty($request->sampai)) {
                    $preDeletePayload['sampai'] = $request->sampai;
                }
            }

            if (!empty($preDeletePayload)) {
                $preDeleteResponse = Http::timeout(60)->post($baseUrl . '/penjualan/pre-delete', $preDeletePayload);

                if (!$preDeleteResponse->successful()) {
                    $preDeleteError = $preDeleteResponse->json('message') ?? $preDeleteResponse->body();
                    return response()->json([
                        'success' => false,
                        'message' => 'Pre-delete gagal: ' . $preDeleteError,
                        'debug' => $preDeleteResponse->json('debug')
                    ], 500);
                }

                Log::info('Pre-delete sync berhasil', $preDeleteResponse->json());
            }

            $successCount = 0;
            $failCount = 0;
            $errors = [];
            $batchData = [];

            foreach ($fakturs as $faktur) {
                $penjualan = Penjualan::find($faktur->no_faktur);
                if (!$penjualan)
                    continue;

                // Prepare Payload (Same as multipleStatusPajak)
                $details = Detailpenjualan::select(
                    'marketing_penjualan_detail.*',
                    'produk_harga.kode_produk',
                    'produk_harga.harga_retur_dus',
                    'produk_harga.harga_retur_pack',
                    'produk_harga.harga_retur_pcs',
                    'produk_harga.status_aktif_harga',
                    'produk_harga.status_ppn',
                    'produk_harga.status_promo',
                    'produk_harga.kode_cabang as kode_cabang_harga',
                    'produk_harga.kode_kategori_salesman as kode_kategori_salesman_harga',
                    'produk_harga.kode_pelanggan as kode_pelanggan_harga',
                    'produk.nama_produk',
                    'produk.satuan',
                    'produk.isi_pcs_dus',
                    'produk.isi_pack_dus',
                    'produk.isi_pcs_pack',
                    'produk.kode_kategori_produk',
                    'produk.kode_jenis_produk',
                    'produk.status_aktif_produk',
                    'produk.kode_sku',
                    'produk.kode_kategori_diskon'
                )
                    ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
                    ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
                    ->where('no_faktur', $penjualan->no_faktur)->get();
                if ($details->isEmpty())
                    continue;

                // Cek Kode Cabang PKP Pelanggan / Penjualan - hanya ubah kode_salesman yang dikirim ke API
                $kode_salesman_to_send = $penjualan->kode_salesman;
                $pelangganPkp = Pelanggan::where('kode_pelanggan', $penjualan->kode_pelanggan)->first();
                $salesmanAsal = Salesman::where('kode_salesman', $penjualan->kode_salesman)->first();

                $kode_cabang_pkp = !empty($penjualan->kode_pkp) ? $penjualan->kode_pkp : ($pelangganPkp ? $pelangganPkp->kode_cabang_pkp : null);

                if (!empty($kode_cabang_pkp)) {
                    // Jika kode_cabang_pkp sama dengan cabang asal, jangan ubah salesman
                    if ($salesmanAsal != null && $kode_cabang_pkp != $salesmanAsal->kode_cabang) {
                        $salesmanNonSales = Salesman::where('kode_cabang', $kode_cabang_pkp)
                            ->where(function ($query) {
                                $query->where('nama_salesman', 'LIKE', '%Non Sales%')
                                    ->orWhere('nama_salesman', 'LIKE', '%Nonsales%');
                            })->first();

                        if ($salesmanNonSales != null) {
                            $kode_salesman_to_send = $salesmanNonSales->kode_salesman;
                        }
                    }
                }

                $data = [
                    'no_faktur' => $penjualan->no_faktur,
                    'tanggal' => $penjualan->tanggal,
                    'kode_pelanggan' => $penjualan->kode_pelanggan,
                    'kode_salesman' => $kode_salesman_to_send,
                    'kode_akun' => $penjualan->kode_akun ?? '1-1401',
                    'kode_akun_potongan' => $penjualan->kode_akun_potongan ?? '4-2201',
                    'kode_akun_penyesuaian' => $penjualan->kode_akun_penyesuaian ?? '4-2202',
                    'potongan_aida' => $penjualan->potongan_aida ?? 0,
                    'potongan_swan' => $penjualan->potongan_swan ?? 0,
                    'potongan_stick' => $penjualan->potongan_stick ?? 0,
                    'potongan_sp' => $penjualan->potongan_sp ?? 0,
                    'potongan_sambal' => $penjualan->potongan_sambal ?? 0,
                    'potongan' => $penjualan->potongan ?? 0,
                    'potis_aida' => $penjualan->potis_aida ?? 0,
                    'potis_swan' => $penjualan->potis_swan ?? 0,
                    'potis_stick' => $penjualan->potis_stick ?? 0,
                    'potongan_istimewa' => $penjualan->potongan_istimewa ?? 0,
                    'peny_aida' => $penjualan->peny_aida ?? 0,
                    'peny_swan' => $penjualan->peny_swan ?? 0,
                    'peny_stick' => $penjualan->peny_stick ?? 0,
                    'penyesuaian' => $penjualan->penyesuaian ?? 0,
                    'ppn' => $penjualan->ppn ?? 0,
                    'jenis_transaksi' => $penjualan->jenis_transaksi,
                    'jenis_bayar' => $penjualan->jenis_bayar,
                    'jatuh_tempo' => $penjualan->jatuh_tempo,
                    'status' => $penjualan->status,
                    'routing' => $penjualan->routing,
                    'signature' => $penjualan->signature,
                    'tanggal_pelunasan' => $penjualan->tanggal_pelunasan,
                    'print' => $penjualan->print ?? 0,
                    'id_user' => $penjualan->id_user,
                    'keterangan' => $penjualan->keterangan ?? '',
                    'status_batal' => $penjualan->status_batal ?? '0',
                    'lock_print' => $penjualan->lock_print ?? '0',
                    'salesman' => Salesman::where('kode_salesman', $kode_salesman_to_send)->first(),
                    'pelanggan' => $pelangganPkp,
                    'wilayah' => ($pelangganPkp != null && !empty($pelangganPkp->kode_wilayah)) ? Wilayah::where('kode_wilayah', $pelangganPkp->kode_wilayah)->first() : null,
                    'detail' => [],
                    'historibayar' => []
                ];

                foreach ($details as $detail) {
                    $data['detail'][] = [
                        'kode_harga' => $detail->kode_harga,
                        'harga_dus' => $detail->harga_dus ?? 0,
                        'harga_pack' => $detail->harga_pack ?? 0,
                        'harga_pcs' => $detail->harga_pcs ?? 0,
                        'jumlah' => $detail->jumlah,
                        'subtotal' => $detail->subtotal,
                        'status_promosi' => $detail->status_promosi ?? '0',
                        // Additional fields for auto-sync in Portax
                        'kode_produk' => $detail->kode_produk,
                        'nama_produk' => $detail->nama_produk,
                        'satuan' => $detail->satuan,
                        'isi_pcs_dus' => $detail->isi_pcs_dus,
                        'isi_pack_dus' => $detail->isi_pack_dus,
                        'isi_pcs_pack' => $detail->isi_pcs_pack,
                        'kode_kategori_produk' => $detail->kode_kategori_produk,
                        'kode_jenis_produk' => $detail->kode_jenis_produk,
                        'status_aktif_produk' => $detail->status_aktif_produk,
                        'kode_sku' => $detail->kode_sku,
                        'kode_kategori_diskon' => $detail->kode_kategori_diskon,
                        'kode_cabang_harga' => $detail->kode_cabang_harga,
                        'kode_kategori_salesman_harga' => $detail->kode_kategori_salesman_harga,
                        'kode_pelanggan_harga' => $detail->kode_pelanggan_harga,
                        'harga_retur_dus' => $detail->harga_retur_dus,
                        'harga_retur_pack' => $detail->harga_retur_pack,
                        'harga_retur_pcs' => $detail->harga_retur_pcs,
                        'status_aktif_harga' => $detail->status_aktif_harga,
                        'status_ppn' => $detail->status_ppn,
                        'status_promo' => $detail->status_promo,
                    ];
                }

                $historibayar = Historibayarpenjualan::where('no_faktur', $penjualan->no_faktur)->get();
                foreach ($historibayar as $bayar) {
                    $data['historibayar'][] = [
                        'no_bukti' => $bayar->no_bukti,
                        'tanggal' => $bayar->tanggal,
                        'kode_salesman' => $bayar->kode_salesman,
                        'jenis_bayar' => $bayar->jenis_bayar,
                        'jumlah' => $bayar->jumlah,
                        'voucher' => $bayar->voucher,
                        'jenis_voucher' => $bayar->jenis_voucher,
                        'kode_lhp' => $bayar->kode_lhp,
                        'kode_akun' => $bayar->kode_akun,
                        'keterangan' => $bayar->keterangan,
                        'id_user' => $bayar->id_user
                    ];
                }

                $batchData[] = $data;
            }

            // Process Batches (Chunk data to avoid payload too large)
            $chunks = array_chunk($batchData, 50);

            foreach ($chunks as $chunk) {
                try {
                    // Use the new Batch Endpoint
                    $response = Http::timeout(60)->post($baseUrl . '/penjualan/batch', ['data' => $chunk]);

                    if ($response->successful()) {
                        $result = $response->json();
                        $debugInfo = $response->json('debug');
                        if (isset($result['summary'])) {
                            $successCount += $result['summary']['success'];
                            $failCount += $result['summary']['failed'];
                        } else {
                            // Fallback assumes all success if 200 OK and no summary
                            $successCount += count($chunk);
                        }

                        if (isset($result['results'])) {
                            foreach ($result['results'] as $res) {
                                if (isset($res['status']) && $res['status'] === 'failed') {
                                    $errorMsg = ($res['no_faktur'] ?? 'Unknown') . ": " . ($res['message'] ?? 'Unknown error');
                                    if (isset($res['error'])) {
                                        $errorMsg .= ' | Error: ' . $res['error'];
                                    }
                                    if (isset($res['sql_error'])) {
                                        $errorMsg .= ' | SQL: ' . $res['sql_error'];
                                    }
                                    if (!empty($debugInfo)) {
                                        $errorMsg .= ' | Debug: ' . json_encode($debugInfo);
                                    }
                                    $errors[] = $errorMsg;
                                }
                            }
                        }
                    } else {
                        // Batch Request Failed
                        $failCount += count($chunk);
                        $responseData = $response->json();
                        $errorMsg = 'Status ' . $response->status();

                        if (isset($responseData['message'])) {
                            $errorMsg .= ' - ' . $responseData['message'];
                        }
                        if (isset($responseData['error'])) {
                            $errorMsg .= ' | Error: ' . $responseData['error'];
                        }
                        if (isset($responseData['sql_error'])) {
                            $errorMsg .= ' | SQL: ' . $responseData['sql_error'];
                        }

                        $debugInfo = $response->json('debug');
                        if (!empty($debugInfo)) {
                            $errorMsg .= ' | Debug: ' . json_encode($debugInfo);
                        }

                        if (empty($responseData)) {
                            $errorMsg .= ' - ' . substr($response->body(), 0, 150);
                        }

                        $errors[] = "Batch Failed: " . $errorMsg;
                        Log::error("Batch sync failed: " . $errorMsg);
                    }
                } catch (\Exception $e) {
                    $failCount += count($chunk);
                    $errors[] = "Batch Exception: " . $e->getMessage();
                    Log::error("Batch sync exception: " . $e->getMessage());
                }
            }

            $message = "Sync selesai. Berhasil: $successCount, Gagal: $failCount";
            if (count($errors) > 0) {
                $message .= "\nDetail Error:\n" . implode("\n", array_slice($errors, 0, 10)); // Show max 10 errors
                if (count($errors) > 10) {
                    $message .= "\n...dan " . (count($errors) - 10) . " lainnya.";
                }
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'debug' => $debugInfo ?? null
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function updatestatuspajakretur(Request $request)
    {
        $request->validate([
            'no_retur' => 'required',
            'status_pajak' => 'required|in:0,1'
        ]);

        try {
            $retur = Retur::findOrFail($request->no_retur);
            $retur->status_pajak = $request->status_pajak;
            $retur->save();

            return response()->json([
                'success' => true,
                'message' => 'Status pajak retur berhasil diupdate',
                'status_pajak' => $retur->status_pajak
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate status pajak retur: ' . $e->getMessage()
            ], 500);
        }
    }

    public function syncallkasbesar(Request $request)
    {
        $request->validate([
            'no_faktur' => 'required|array',
        ]);

        try {
            $baseUrl = config('services.sync_api.base_url');
            $fakturs = $request->no_faktur;

            $batchData = [];
            // Fetch all payments for these invoices
            $historibayar = Historibayarpenjualan::whereIn('no_faktur', $fakturs)->get();

            foreach ($historibayar as $bayar) {
                $batchData[] = [
                    'no_bukti' => $bayar->no_bukti,
                    'no_faktur' => $bayar->no_faktur,
                    'tanggal' => $bayar->tanggal,
                    'kode_salesman' => $bayar->kode_salesman,
                    'jenis_bayar' => $bayar->jenis_bayar,
                    'jumlah' => $bayar->jumlah,
                    'voucher' => $bayar->voucher,
                    'jenis_voucher' => $bayar->jenis_voucher,
                    'kode_lhp' => $bayar->kode_lhp,
                    'kode_akun' => $bayar->kode_akun,
                    'keterangan' => $bayar->keterangan,
                    'id_user' => $bayar->id_user
                ];
            }

            if (empty($batchData)) {
                return response()->json(['success' => false, 'message' => 'Tidak ada data pembayaran untuk disync'], 400);
            }

            $chunks = array_chunk($batchData, 50);
            $successCount = 0;
            $failCount = 0;
            $errors = [];

            foreach ($chunks as $chunk) {
                try {
                    $response = Http::timeout(60)->post($baseUrl . '/kasbesar/batch', ['data' => $chunk]);
                    if ($response->successful()) {
                        $result = $response->json();
                        if (isset($result['summary'])) {
                            $successCount += $result['summary']['success'];
                            $failCount += $result['summary']['failed'];
                        }
                        if (isset($result['results'])) {
                            $successBuktis = [];
                            foreach ($result['results'] as $res) {
                                if ($res['status'] === 'success') {
                                    $successBuktis[] = $res['no_bukti'];
                                } else {
                                    $errors[] = ($res['no_bukti'] ?? 'Unknown') . ": " . ($res['message'] ?? 'Gagal');
                                }
                            }
                            if (!empty($successBuktis)) {
                                Historibayarpenjualan::whereIn('no_bukti', $successBuktis)->update(['status_pajak_hb' => 1]);
                            }
                        }
                    } else {
                        $failCount += count($chunk);
                        $responseData = $response->json();
                        $errorMsg = 'Status ' . $response->status();

                        if (isset($responseData['message'])) {
                            $errorMsg .= ' - ' . $responseData['message'];
                        }
                        if (isset($responseData['error'])) {
                            $errorMsg .= ' | Error: ' . $responseData['error'];
                        }
                        if (isset($responseData['sql_error'])) {
                            $errorMsg .= ' | SQL: ' . $responseData['sql_error'];
                        }

                        if (empty($responseData)) {
                            $errorMsg .= ' - ' . substr($response->body(), 0, 150);
                        }

                        $errors[] = "Batch Failed: " . $errorMsg;
                    }
                } catch (\Exception $e) {
                    $failCount += count($chunk);
                    $errors[] = "Exception: " . $e->getMessage();
                }
            }

            $message = "Sync Kas Besar selesai. Berhasil: $successCount, Gagal: $failCount";
            if (count($errors) > 0) {
                $message .= "\nDetail Error:\n" . implode("\n", array_slice($errors, 0, 5));
            }

            return response()->json([
                'success' => true,
                'message' => $message
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}

