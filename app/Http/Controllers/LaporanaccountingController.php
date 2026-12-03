<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Coa;
use App\Models\Costratio;
use App\Models\Detailbarangkeluargudangbahan;
use App\Models\Detailbarangkeluargudanglogistik;
use App\Models\Detailhargaawalhpp;
use App\Models\Detailhpp;
use App\Models\Detailmutasigudangcabang;
use App\Models\Detailmutasigudangjadi;
use App\Models\Detailmutasiproduksi;
use App\Models\Detailpembelian;
use App\Models\Detailpenjualan;
use App\Models\Detailretur;
use App\Models\Detailsaldoawalbukubesar;
use App\Models\Detailsaldoawalgudangcabang;
use App\Models\Detailsaldoawalgudangjadi;
use App\Models\Detailsaldoawalmutasiproduksi;
use App\Models\Detailsaldoawalpiutangpelanggan;
use App\Models\Historibayarpenjualan;
use App\Models\Jurnalkoreksi;
use App\Models\Jurnalumum;
use App\Models\Kaskecil;
use App\Models\Ledger;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Pembelian;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\Saldoawalgudangcabang;
use App\Models\Saldoawalkaskecil;
use App\Models\Saldoawalledger;
use App\Models\Saldoawalpiutangpelanggan;
use App\Models\User;
use App\Jobs\SendFixedNumberNotificationJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LaporanaccountingController extends Controller
{
    public function index()
    {
        $data['list_bulan'] = config('global.list_bulan');
        $data['start_year'] = config('global.start_year');
        $cbg = new Cabang();
        $data['cabang'] = $cbg->getCabang();
        $data['coa'] = Coa::orderby('kode_akun')
            ->whereNotIn('kode_akun', ['0-0000', '1'])->get();
        return view('accounting.laporan.index', $data);
    }


    public function cetakrekappersediaan(Request $request)
    {
        $dari = $request->tahun . "-" . $request->bulan . "-01";
        $sampai = date("Y-m-t", strtotime($dari));
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;
        $data['bulan'] = $request->bulan;
        $data['tahun'] = $request->tahun;

        $querysaldoawalgudang = Detailsaldoawalgudangjadi::query();
        $querysaldoawalgudang->select(
            'gudang_jadi_saldoawal_detail.kode_produk',
            'nama_produk',
            DB::raw('SUM(jumlah) as saldo_awal'),
            DB::raw('SUM(0) as jml_fsthp'),
            DB::raw('SUM(0) as jml_repack'),
            DB::raw('SUM(0) as jml_lainlain_in'),
            DB::raw('SUM(0) as jml_surat_jalan'),
            DB::raw('SUM(0) as jml_reject'),
            DB::raw('SUM(0) as jml_lainlain_out'),
            DB::raw('SUM(0) as jml_mutasi')
        );
        $querysaldoawalgudang->join('gudang_jadi_saldoawal', 'gudang_jadi_saldoawal_detail.kode_saldo_awal', 'gudang_jadi_saldoawal.kode_saldo_awal');
        $querysaldoawalgudang->join('produk', 'gudang_jadi_saldoawal_detail.kode_produk', 'produk.kode_produk');
        $querysaldoawalgudang->where('bulan', $request->bulan);
        $querysaldoawalgudang->where('tahun', $request->tahun);
        $querysaldoawalgudang->groupBy('gudang_jadi_saldoawal_detail.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack');


        $querymutasigudang = Detailmutasigudangjadi::query();
        $querymutasigudang->select(
            'gudang_jadi_mutasi_detail.kode_produk',
            'nama_produk',
            DB::raw('SUM(0) as saldo_awal'),
            DB::raw("SUM(IF(jenis_mutasi = 'FS', jumlah, 0)) as jml_fsthp"),
            DB::raw("SUM(IF(jenis_mutasi = 'RP', jumlah, 0)) as jml_repack"),
            DB::raw("SUM(IF(jenis_mutasi = 'RJ', jumlah, 0)) as jml_reject"),
            DB::raw("SUM(IF(jenis_mutasi = 'LN' AND in_out = 'I', jumlah, 0)) as jml_lainlain_in"),
            DB::raw("SUM(IF(jenis_mutasi = 'LN' AND in_out = 'O', jumlah, 0)) as jml_lainlain_out"),
            DB::raw("SUM(IF(jenis_mutasi = 'SJ', jumlah, 0)) as jml_surat_jalan"),
            DB::raw("SUM(IF(in_out = 'I', jumlah, 0)) - SUM(IF(in_out = 'O', jumlah, 0)) as jml_mutasi")
        );
        $querymutasigudang->join('gudang_jadi_mutasi', 'gudang_jadi_mutasi_detail.no_mutasi', 'gudang_jadi_mutasi.no_mutasi');
        $querymutasigudang->join('produk', 'gudang_jadi_mutasi_detail.kode_produk', 'produk.kode_produk');
        $querymutasigudang->whereBetween('gudang_jadi_mutasi.tanggal', [$dari, $sampai]);
        $querymutasigudang->groupBy('gudang_jadi_mutasi_detail.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack');
        $query_gudang = $querymutasigudang->union($querysaldoawalgudang)->get();

        $data['rekapgudang'] = $query_gudang->groupBy('kode_produk', 'nama_produk')
            ->map(function ($item) {
                return [
                    'kode_produk' => $item->first()->kode_produk,
                    'nama_produk' => $item->first()->nama_produk,
                    'saldo_awal' => $item->sum('saldo_awal'),
                    'jml_fsthp' => $item->sum('jml_fsthp'),
                    'jml_repack' => $item->sum('jml_repack'),
                    'jml_lainlain_in' => $item->sum('jml_lainlain_in'),
                    'jml_surat_jalan' => $item->sum('jml_surat_jalan'),
                    'jml_reject' => $item->sum('jml_reject'),
                    'jml_lainlain_out' => $item->sum('jml_lainlain_out'),
                    'jml_mutasi' => $item->sum('jml_mutasi'),
                ];
            })
            ->sortBy('kode_produk')
            ->values()
            ->all();


        $querysaldoawal = DB::table('gudang_cabang_saldoawal_detail');
        $querysaldoawal->select(
            'gudang_cabang_saldoawal_detail.kode_produk',
            'nama_produk',
            'isi_pcs_dus',
            'isi_pcs_pack',
            'gudang_cabang_saldoawal.kode_cabang',
            DB::raw("SUM(jumlah) as saldo_awal"),
            DB::raw("SUM(0) as pusat"),
            DB::raw("SUM(0) as transit_in"),
            DB::raw("SUM(0) as retur"),
            DB::raw("SUM(0) as hutang_kirim"),
            DB::raw("SUM(0) as pelunasan_ttr"),
            DB::raw("SUM(0) as penyesuaian_bad"),
            DB::raw("SUM(0) as repack"),
            DB::raw("SUM(0) as penyesuaian_in"),
            DB::raw("SUM(0) as penjualan"),
            DB::raw("SUM(0) as promosi"),
            DB::raw("SUM(0) as reject_pasar"),
            DB::raw("SUM(0) as reject_mobil"),
            DB::raw("SUM(0) as reject_gudang"),
            DB::raw("SUM(0) as transit_out"),
            DB::raw("SUM(0) as ttr"),
            DB::raw("SUM(0) as ganti_barang"),
            DB::raw("SUM(0) as pelunasan_hutangkirim"),
            DB::raw("SUM(0) as penyesuaian_out")
        );
        $querysaldoawal->join('gudang_cabang_saldoawal', 'gudang_cabang_saldoawal_detail.kode_saldo_awal', '=', 'gudang_cabang_saldoawal.kode_saldo_awal');
        $querysaldoawal->join('produk', 'gudang_cabang_saldoawal_detail.kode_produk', '=', 'produk.kode_produk');
        $querysaldoawal->where('kondisi', 'GS');
        $querysaldoawal->where('bulan', $request->bulan);
        $querysaldoawal->where('tahun', $request->tahun);
        $querysaldoawal->orderBy('kode_cabang');
        $querysaldoawal->groupBy('gudang_cabang_saldoawal_detail.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack', 'gudang_cabang_saldoawal.kode_cabang');


        $querymutasi = DB::table('gudang_cabang_mutasi_detail');
        $querymutasi->select(
            'gudang_cabang_mutasi_detail.kode_produk',
            'nama_produk',
            'isi_pcs_dus',
            'isi_pcs_pack',
            'gudang_cabang_mutasi.kode_cabang',
            DB::raw("SUM(0) as saldo_awal"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='SJ',gudang_cabang_mutasi_detail.jumlah,0)) as pusat"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='TI',gudang_cabang_mutasi_detail.jumlah,0)) as transit_in"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='RT',gudang_cabang_mutasi_detail.jumlah,0)) as retur"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='HK',gudang_cabang_mutasi_detail.jumlah,0)) as hutang_kirim"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='PT',gudang_cabang_mutasi_detail.jumlah,0)) as pelunasan_ttr"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='PB',gudang_cabang_mutasi_detail.jumlah,0)) as penyesuaian_bad"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='RK',gudang_cabang_mutasi_detail.jumlah,0)) as repack"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='PY' AND in_out_good='I',gudang_cabang_mutasi_detail.jumlah,0)) as penyesuaian_in"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='PJ',gudang_cabang_mutasi_detail.jumlah,0)) as penjualan"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='PR',gudang_cabang_mutasi_detail.jumlah,0)) as promosi"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='RP',gudang_cabang_mutasi_detail.jumlah,0)) as reject_pasar"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='RM',gudang_cabang_mutasi_detail.jumlah,0)) as reject_mobil"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='RG',gudang_cabang_mutasi_detail.jumlah,0)) as reject_gudang"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='TO',gudang_cabang_mutasi_detail.jumlah,0)) as transit_out"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='TR',gudang_cabang_mutasi_detail.jumlah,0)) as ttr"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='GB',gudang_cabang_mutasi_detail.jumlah,0)) as ganti_barang"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='PH',gudang_cabang_mutasi_detail.jumlah,0)) as pelunasan_hutangkirim"),
            DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='PY' AND in_out_good='O',gudang_cabang_mutasi_detail.jumlah,0)) as penyesuaian_out")
        );
        $querymutasi->join('gudang_cabang_mutasi', 'gudang_cabang_mutasi_detail.no_mutasi', '=', 'gudang_cabang_mutasi.no_mutasi');
        $querymutasi->join('produk', 'gudang_cabang_mutasi_detail.kode_produk', '=', 'produk.kode_produk');
        $querymutasi->whereNotNull('in_out_good');
        $querymutasi->whereBetween('gudang_cabang_mutasi.tanggal', [$dari, $sampai]);
        $querymutasi->orderBy('gudang_cabang_mutasi.kode_cabang', 'asc');
        $querymutasi->groupBy('gudang_cabang_mutasi_detail.kode_produk', 'nama_produk', 'isi_pcs_dus', 'isi_pcs_pack', 'gudang_cabang_mutasi.kode_cabang');
        // dd($querymutasi->get());
        $query = $querymutasi->unionAll($querysaldoawal);
        // Step 1: Eksekusi Query untuk mendapatkan hasil gabungan dari unionAll
        $datarekap = $query->get();

        // Step 2: Gabungkan data berdasarkan kode_cabang dan kode_produk
        $rekap = $datarekap->groupBy(function ($item) {
            // Menggabungkan berdasarkan kode_cabang dan kode_produk sebagai kunci
            return $item->kode_cabang . '-' . $item->kode_produk . '-' . $item->isi_pcs_dus . '-' . $item->isi_pcs_pack . '-' . $item->nama_produk;
        })->map(function ($items, $key) {
            // Step 3: Melakukan rekap dengan menghitung total dari setiap kolom yang ingin direkap
            return [
                'kode_cabang' => $items->first()->kode_cabang,
                'kode_produk' => $items->first()->kode_produk,
                'nama_produk' => $items->first()->nama_produk,
                'isi_pcs_dus' => $items->first()->isi_pcs_dus,
                'isi_pcs_pack' => $items->first()->isi_pcs_pack,
                'saldo_awal' => $items->sum('saldo_awal'),
                'pusat' => $items->sum('pusat'),
                'transit_in' => $items->sum('transit_in'),
                'retur' => $items->sum('retur'),
                'hutang_kirim' => $items->sum('hutang_kirim'),
                'pelunasan_ttr' => $items->sum('pelunasan_ttr'),
                'penyesuaian_bad' => $items->sum('penyesuaian_bad'),
                'repack' => $items->sum('repack'),
                'penyesuaian_in' => $items->sum('penyesuaian_in'),
                'penjualan' => $items->sum('penjualan'),
                'promosi' => $items->sum('promosi'),
                'reject_pasar' => $items->sum('reject_pasar'),
                'reject_mobil' => $items->sum('reject_mobil'),
                'reject_gudang' => $items->sum('reject_gudang'),
                'transit_out' => $items->sum('transit_out'),
                'ttr' => $items->sum('ttr'),
                'ganti_barang' => $items->sum('ganti_barang'),
                'pelunasan_hutangkirim' => $items->sum('pelunasan_hutangkirim'),
                'penyesuaian_out' => $items->sum('penyesuaian_out'),
            ];
        });

        // Step 4: Konversi hasil ke dalam array jika diperlukan
        $rekap = $rekap->sortBy(['kode_cabang', 'kode_produk'])->values()->toArray();

        $data['rekappersediaan'] = $rekap;
        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Rekap Persediaan $request->dari-$request->sampai.xls");
        }
        return view('accounting.laporan.rekappersediaan_cetak', $data);
    }


    public function cetakrekapbj(Request $request)
    {
        $dari = $request->tahun . "-" . $request->bulan . "-01";
        $sampai = date("Y-m-t", strtotime($dari));
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;
        $data['bulan'] = $request->bulan;
        $data['tahun'] = $request->tahun;

        $cabang = Cabang::orderBy('kode_cabang')->get();
        $selectSaldocabang = [];
        $selectMutasicabang = [];
        $selectHargaawal = [];


        $selectColumsaldocabang = [];
        $selectColumnmutasicabang = [];
        $selectColumnhargaawal = [];
        foreach ($cabang as $c) {
            $selectSaldocabang[] = DB::raw("SUM(IF(gudang_cabang_saldoawal.kode_cabang = '$c->kode_cabang',jumlah,0)) as saldoawal_" . $c->kode_cabang);
            $selectMutasicabang[] = DB::raw("SUM(IF(gudang_cabang_mutasi.kode_cabang = '$c->kode_cabang' AND in_out_good='I',jumlah,0)) - SUM(IF(gudang_cabang_mutasi.kode_cabang = '$c->kode_cabang' AND in_out_good='O',jumlah,0)) as mutasi_" . $c->kode_cabang);
            $selectMutasicabang[] = DB::raw("SUM(IF(jenis_mutasi = 'SJ' AND gudang_cabang_mutasi.kode_cabang='$c->kode_cabang', jumlah, 0)) as pusat_" . $c->kode_cabang);
            $selectMutasicabang[] = DB::raw("SUM(IF(jenis_mutasi = 'TI' AND gudang_cabang_mutasi.kode_cabang='$c->kode_cabang', jumlah, 0)) as transit_in_" . $c->kode_cabang);
            $selectMutasicabang[] = DB::raw("SUM(IF(jenis_mutasi = 'RT' AND gudang_cabang_mutasi.kode_cabang='$c->kode_cabang', jumlah, 0)) as retur_" . $c->kode_cabang);
            $selectMutasicabang[] = DB::raw("SUM(IF(jenis_mutasi = 'PY' AND gudang_cabang_mutasi.kode_cabang='$c->kode_cabang' AND in_out_good = 'I' OR jenis_mutasi = 'HK' AND gudang_cabang_mutasi.kode_cabang='$c->kode_cabang' AND in_out_good = 'I'
            OR jenis_mutasi = 'PT' AND gudang_cabang_mutasi.kode_cabang='$c->kode_cabang' AND in_out_good = 'I', jumlah, 0)) as lainlain_" . $c->kode_cabang);
            $selectMutasicabang[] = DB::raw("SUM(IF(jenis_mutasi = 'RK' AND gudang_cabang_mutasi.kode_cabang='$c->kode_cabang', jumlah, 0)) as repack_" . $c->kode_cabang);


            $selectHargaawal[] = DB::raw("SUM(IF(lokasi = '$c->kode_cabang',harga_awal,0)) as hargaawal_" . $c->kode_cabang);

            $selectColumsaldocabang[] = "saldoawal_" . $c->kode_cabang;
            $selectColumnmutasicabang[] = "mutasi_" . $c->kode_cabang;
            $selectColumnmutasicabang[] = "pusat_" . $c->kode_cabang;
            $selectColumnmutasicabang[] = "transit_in_" . $c->kode_cabang;
            $selectColumnmutasicabang[] = "retur_" . $c->kode_cabang;
            $selectColumnmutasicabang[] = "lainlain_" . $c->kode_cabang;
            $selectColumnmutasicabang[] = "repack_" . $c->kode_cabang;

            $selectColumnhargaawal[] = "hargaawal_" . $c->kode_cabang;
        }

        //Saldo cabang
        $qsaldoawal = Detailsaldoawalgudangcabang::query();
        $qsaldoawal->select(
            'gudang_cabang_saldoawal_detail.kode_produk',
            ...$selectSaldocabang
        );
        $qsaldoawal->join('gudang_cabang_saldoawal', 'gudang_cabang_saldoawal_detail.kode_saldo_awal', '=', 'gudang_cabang_saldoawal.kode_saldo_awal');
        $qsaldoawal->where('bulan', $request->bulan);
        $qsaldoawal->where('tahun', $request->tahun);
        $qsaldoawal->where('kondisi', 'GS');
        $qsaldoawal->groupBy('gudang_cabang_saldoawal_detail.kode_produk');

        //Mutasi Cabang

        $qmutasicabang = Detailmutasigudangcabang::query();
        $qmutasicabang->select(
            'gudang_cabang_mutasi_detail.kode_produk',
            ...$selectMutasicabang
        );
        $qmutasicabang->join('gudang_cabang_mutasi', 'gudang_cabang_mutasi_detail.no_mutasi', '=', 'gudang_cabang_mutasi.no_mutasi');
        $qmutasicabang->whereBetween('gudang_cabang_mutasi.tanggal', [$dari, $sampai]);
        $qmutasicabang->groupBy('gudang_cabang_mutasi_detail.kode_produk');


        $qhpp = Detailhpp::query();
        $qhpp->select('accounting_hpp_detail.kode_produk', 'harga_hpp');
        $qhpp->join('accounting_hpp', 'accounting_hpp_detail.kode_hpp', 'accounting_hpp.kode_hpp');
        $qhpp->where('bulan', $request->bulan);
        $qhpp->where('tahun', $request->tahun);

        $qsaldoawalproduksi = Detailsaldoawalmutasiproduksi::query();
        $qsaldoawalproduksi->select('produksi_mutasi_saldoawal_detail.kode_produk', 'jumlah as saldoawal_produksi');
        $qsaldoawalproduksi->join('produksi_mutasi_saldoawal', 'produksi_mutasi_saldoawal_detail.kode_saldo_awal', '=', 'produksi_mutasi_saldoawal.kode_saldo_awal');
        $qsaldoawalproduksi->where('produksi_mutasi_saldoawal.bulan', $request->bulan);
        $qsaldoawalproduksi->where('produksi_mutasi_saldoawal.tahun', $request->tahun);


        $qmutasiproduksi = Detailmutasiproduksi::query();
        $qmutasiproduksi->select(
            'produksi_mutasi_detail.kode_produk',
            DB::raw("SUM(IF(produksi_mutasi.jenis_mutasi='BPBJ',jumlah,0)) as produksi_bpbj"),
            DB::raw("SUM(IF(produksi_mutasi.jenis_mutasi='FSTHP',jumlah,0)) as produksi_fsthp"),
        );
        $qmutasiproduksi->join('produksi_mutasi', 'produksi_mutasi_detail.no_mutasi', '=', 'produksi_mutasi.no_mutasi');
        $qmutasiproduksi->whereBetween('produksi_mutasi.tanggal_mutasi', [$dari, $sampai]);
        $qmutasiproduksi->groupBy('produksi_mutasi_detail.kode_produk');

        $qhargaawal = Detailhargaawalhpp::query();
        $qhargaawal->select(
            'accounting_hpp_hargaawal_detail.kode_produk',
            DB::raw("SUM(IF(lokasi='PRD',harga_awal,0)) as hargaawal_produksi"),
            DB::raw("SUM(IF(lokasi='GDG',harga_awal,0)) as hargaawal_gudang"),
            ...$selectHargaawal
        );
        $qhargaawal->join('accounting_hpp_hargaawal', 'accounting_hpp_hargaawal_detail.kode_hargaawal', 'accounting_hpp_hargaawal.kode_hargaawal');
        $qhargaawal->where('bulan', $request->bulan);
        $qhargaawal->where('tahun', $request->tahun);
        $qhargaawal->groupBy('accounting_hpp_hargaawal_detail.kode_produk');


        //Gudang Jadi Pusat

        $qsaldoawalgudangjadi = Detailsaldoawalgudangjadi::query();
        $qsaldoawalgudangjadi->select(
            'gudang_jadi_saldoawal_detail.kode_produk',
            'jumlah as saldoawal_gudangjadi'
        );
        $qsaldoawalgudangjadi->join('gudang_jadi_saldoawal', 'gudang_jadi_saldoawal_detail.kode_saldo_awal', '=', 'gudang_jadi_saldoawal.kode_saldo_awal');
        $qsaldoawalgudangjadi->where('gudang_jadi_saldoawal.bulan', $request->bulan);
        $qsaldoawalgudangjadi->where('gudang_jadi_saldoawal.tahun', $request->tahun);


        //Mutasi Gudang Pusat

        $qmutasigudangjadi = Detailmutasigudangjadi::query();
        $qmutasigudangjadi->select(
            'gudang_jadi_mutasi_detail.kode_produk',
            DB::raw("SUM(IF(jenis_mutasi = 'FS', jumlah, 0)) as gudangjadi_fsthp"),
            DB::raw("SUM(IF(jenis_mutasi = 'RP', jumlah, 0)) as gudangjadi_repack"),
            DB::raw("SUM(IF(jenis_mutasi = 'RJ', jumlah, 0)) as gudangjadi_reject"),
            DB::raw("SUM(IF(jenis_mutasi = 'LN' AND `in_out` = 'I', jumlah, 0)) as gudangjadi_lainlain_in"),
            DB::raw("SUM(IF(jenis_mutasi = 'LN' AND `in_out` = 'O', jumlah, 0)) as gudangjadi_lainlain_out"),
            DB::raw("SUM(IF(jenis_mutasi = 'SJ', jumlah, 0)) as gudangjadi_suratjalan")
        );
        $qmutasigudangjadi->join('gudang_jadi_mutasi', 'gudang_jadi_mutasi_detail.no_mutasi', '=', 'gudang_jadi_mutasi.no_mutasi');
        $qmutasigudangjadi->whereBetween('gudang_jadi_mutasi.tanggal', [$dari, $sampai]);
        $qmutasigudangjadi->groupBy('gudang_jadi_mutasi_detail.kode_produk');

        $query = Produk::query();
        $query->select(
            'produk.kode_produk',
            'nama_produk',
            'isi_pcs_dus',
            'harga_hpp',
            'saldoawal_produksi',
            'saldoawal_gudangjadi',
            'produksi_bpbj',
            'produksi_fsthp',
            'hargaawal_produksi',
            'hargaawal_gudang',
            'gudangjadi_fsthp',
            'gudangjadi_repack',
            'gudangjadi_reject',
            'gudangjadi_lainlain_in',
            'gudangjadi_lainlain_out',
            'gudangjadi_suratjalan',
            ...$selectColumsaldocabang,
            ...$selectColumnmutasicabang,
            ...$selectColumnhargaawal
        );
        $query->leftjoinSub($qsaldoawal, 'saldoawalcabang', function ($join) {
            $join->on('produk.kode_produk', '=', 'saldoawalcabang.kode_produk');
        });

        $query->leftjoinSub($qmutasicabang, 'mutasicabang', function ($join) {
            $join->on('produk.kode_produk', '=', 'mutasicabang.kode_produk');
        });

        $query->leftjoinSub($qhpp, 'hpp', function ($join) {
            $join->on('produk.kode_produk', '=', 'hpp.kode_produk');
        });

        $query->leftjoinSub($qsaldoawalproduksi, 'saldoawalproduksi', function ($join) {
            $join->on('produk.kode_produk', '=', 'saldoawalproduksi.kode_produk');
        });

        $query->leftjoinSub($qmutasiproduksi, 'mutasiproduksi', function ($join) {
            $join->on('produk.kode_produk', '=', 'mutasiproduksi.kode_produk');
        });

        $query->leftjoinSub($qhargaawal, 'hargaawal', function ($join) {
            $join->on('produk.kode_produk', '=', 'hargaawal.kode_produk');
        });

        $query->leftjoinSub($qsaldoawalgudangjadi, 'saldoawalgudangjadi', function ($join) {
            $join->on('produk.kode_produk', '=', 'saldoawalgudangjadi.kode_produk');
        });

        $query->leftjoinSub($qmutasigudangjadi, 'mutasigudangjadi', function ($join) {
            $join->on('produk.kode_produk', '=', 'mutasigudangjadi.kode_produk');
        });

        $query->where('nama_produk', '!=', 'undifined');
        $query->orderBy('produk.kode_produk');
        $rekapbj = $query->get();

        $data['rekapbj'] = $rekapbj;
        $data['cabang'] = $cabang;
        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Rekap BJ $request->dari-$request->sampai.xls");
        }
        return view('accounting.laporan.rekapbj_cetak', $data);
    }


    public function cetakcostratio(Request $request)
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
        if (!empty($kode_cabang)) {
            $cabang = Cabang::where('kode_cabang', $kode_cabang)->get();
        } else {
            $cabang =  Cabang::orderBy('kode_cabang')->get();
        }

        $selectColumncabang = [];
        $selectColumnLogistik = [];
        $selectColumnbahan = [];
        $selectColumnbruto = [];
        $selectColumnpotongan = [];
        $selectColumnretur = [];
        $selectColumnsaldoawalpiutang = [];
        $selectColumnpenjualan = [];

        foreach ($cabang as $c) {
            $selectColumncabang[] = DB::raw("SUM(IF(accounting_costratio.kode_cabang = '$c->kode_cabang',jumlah,0)) as jmlbiaya_" . $c->kode_cabang);
            $selectColumnLogistik[] = DB::raw("SUM(IF(gudang_logistik_barang_keluar_detail.kode_cabang='$c->kode_cabang', jumlah *
            CASE
                WHEN sa.hargasaldoawal IS NULL THEN gm.hargapemasukan
                WHEN gm.hargapemasukan IS NULL THEN sa.hargasaldoawal
                ELSE (sa.totalsa + gm.totalpemasukan) / (sa.qtysaldoawal + gm.qtypemasukan)
            END, 0)) as logistik_" . $c->kode_cabang);


            $selectColumnbahan[] = DB::raw("SUM(IF(gudang_bahan_barang_keluar.kode_cabang='$c->kode_cabang',
            CASE
            WHEN satuan = 'KG' THEN qty_berat * 1000
            WHEN satuan = 'LITER' THEN qty_berat * 1000 * IFNULL((SELECT harga FROM harga_minyak WHERE bulan ='$request->bulan' AND tahun = '$request->tahun' AND kode_cabang = '$c->kode_cabang'),0)
            ELSE qty_unit
            END
            *
            CASE
            WHEN satuan ='KG' THEN (harga +totalharga + IF(qtypengganti2=0,(qtypengganti2*1000) * 0,( (qtypengganti2 *1000) * (IF(qtypemb2=0,(harga / (qtyberatsa *1000)),totalharga / (qtypemb2*1000))))) + IF(qtylainnya2=0,(qtylainnya2*1000) * 0,( (qtylainnya2 *1000) * (IF(qtypemb2=0,(harga / (qtyberatsa *1000)),totalharga / (qtypemb2*1000)))))) / ( (qtyberatsa*1000) + (qtypemb2 * 1000) + (qtylainnya2*1000) + (qtypengganti2*1000))
            ELSE
            (harga + totalharga + IF(qtylainnya1=0,qtylainnya1*0,qtylainnya1 * IF(qtylainnya1=0,0,IF(qtypemb1=0,harga/qtyunitsa,totalharga/qtypemb1 ))) + IF(qtypengganti1=0,qtypengganti1*0,qtypengganti1 * IF(qtypengganti1=0,0,IF(qtypemb1=0,harga/qtyunitsa,totalharga/qtypemb1 )))) / (qtyunitsa + qtypemb1 + qtylainnya1 + qtypengganti1)
            END,0)
            ) as bahan_" . $c->kode_cabang);


            $selectColumnbruto[] =  DB::raw("SUM(IF(salesman.kode_cabang='$c->kode_cabang' AND produk.kode_kategori_produk='P01',subtotal,0)) as bruto_aida_" . $c->kode_cabang);
            $selectColumnbruto[] =  DB::raw("SUM(IF(salesman.kode_cabang='$c->kode_cabang' AND produk.kode_kategori_produk='P02',subtotal,0)) as bruto_swan_" . $c->kode_cabang);
            $selectColumnpotongan[] =  DB::raw("SUM(IF(salesman.kode_cabang='$c->kode_cabang',(potongan_aida + potis_aida + peny_aida),0)) as potongan_aida_" . $c->kode_cabang);
            $selectColumnpotongan[] =  DB::raw("SUM(IF(salesman.kode_cabang='$c->kode_cabang',(potongan_swan + potongan_sp + potongan_sambal + potongan_stick + potis_swan + potis_stick + peny_swan + peny_stick),0)) as potongan_swan_" . $c->kode_cabang);
            $selectColumnpotongan[] =  DB::raw("SUM(IF(salesman.kode_cabang='$c->kode_cabang',ppn,0)) as ppn_" . $c->kode_cabang);
            $selectColumnretur[] =  DB::raw("SUM(IF(salesman.kode_cabang='$c->kode_cabang' AND produk.kode_kategori_produk='P01',subtotal,0)) as retur_aida_" . $c->kode_cabang);
            $selectColumnretur[] =  DB::raw("SUM(IF(salesman.kode_cabang='$c->kode_cabang' AND produk.kode_kategori_produk='P02',subtotal,0)) as retur_swan_" . $c->kode_cabang);


            $selectColumnsaldoawalpiutang[] = DB::raw("SUM(IF(salesman.kode_cabang = '$c->kode_cabang',
                IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)-

                IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
                INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur
                WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF'
                AND marketing_retur.tanggal BETWEEN '$dari' AND '$sampai'),0) -

                IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar
                WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur
                AND marketing_penjualan_historibayar.tanggal BETWEEN '$dari' AND '$sampai'),0)
                ,0)) as piutang_" . $c->kode_cabang);

            $selectColumnpenjualan[] = DB::raw("SUM(IF(salesman.kode_cabang = '$c->kode_cabang',
                    IFNULL((SELECT SUM(subtotal)
                    FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur),0) -
                    penyesuaian - potongan - potongan_istimewa + ppn -
                    IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
                    INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur
                    WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur
                    AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$dari' AND '$sampai'),0) -
                    IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar
                    WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur
                    AND marketing_penjualan_historibayar.tanggal BETWEEN '$dari' AND '$sampai'),0)
                 ,0)) as penjualan_" . $c->kode_cabang);
        }
        $query = Costratio::query();
        $query->select(
            'accounting_costratio.kode_akun',
            'nama_akun',
            'coa.kode_kategori',
            'nama_kategori',
            ...$selectColumncabang
        );
        $query->leftJoin('coa', 'accounting_costratio.kode_akun', '=', 'coa.kode_akun');
        $query->leftJoin('coa_kategori', 'coa.kode_kategori', '=', 'coa_kategori.kode_kategori');
        $query->whereBetween('tanggal', [$dari, $sampai]);
        if (!empty($kode_cabang)) {
            $query->where('kode_cabang', $kode_cabang);
        }

        if ($request->formatlaporan == 2) {
            $query->orderBy('coa.kode_kategori', 'asc');
        }

        $query->groupBy('accounting_costratio.kode_akun', 'nama_akun', 'coa.kode_kategori', 'nama_kategori');
        $query->orderBy('coa.kode_akun');
        $costratio = $query->get();

        $qlogistik = Detailbarangkeluargudanglogistik::query();
        $qlogistik->select(
            DB::raw(" SUM(IF(gudang_logistik_barang_keluar_detail.kode_cabang IS NOT NULL,jumlah *
            CASE
            WHEN sa.hargasaldoawal IS NULL THEN gm.hargapemasukan
            WHEN gm.hargapemasukan IS NULL THEN sa.hargasaldoawal
            ELSE
            (sa.totalsa + gm.totalpemasukan) / (sa.qtysaldoawal + gm.qtypemasukan)
            END ,0)) as total_logistik"),
            ...$selectColumnLogistik

        );
        $qlogistik->join('gudang_logistik_barang_keluar', 'gudang_logistik_barang_keluar_detail.no_bukti', '=', 'gudang_logistik_barang_keluar.no_bukti');
        $qlogistik->join('pembelian_barang', 'gudang_logistik_barang_keluar_detail.kode_barang', '=', 'pembelian_barang.kode_barang');
        $qlogistik->leftJoin(
            DB::raw("(
                SELECT gudang_logistik_saldoawal_detail.kode_barang,SUM(harga) AS hargasaldoawal,
                SUM( jumlah ) AS qtysaldoawal,
                SUM(harga*jumlah) AS totalsa FROM gudang_logistik_saldoawal_detail
                INNER JOIN gudang_logistik_saldoawal ON gudang_logistik_saldoawal_detail.kode_saldo_awal=gudang_logistik_saldoawal.kode_saldo_awal
                WHERE bulan = '$request->bulan' AND tahun = '$request->tahun'
                GROUP BY kode_barang
            ) sa"),
            function ($join) {
                $join->on('gudang_logistik_barang_keluar_detail.kode_barang', '=', 'sa.kode_barang');
            }
        );

        $qlogistik->leftJoin(
            DB::raw("(
                SELECT gudang_logistik_barang_masuk_detail.kode_barang,
                SUM(penyesuaian) AS penyesuaian,
                SUM( jumlah ) AS qtypemasukan,
                SUM( harga ) AS hargapemasukan,
                SUM(harga * jumlah) AS totalpemasukan FROM
                gudang_logistik_barang_masuk_detail
                INNER JOIN gudang_logistik_barang_masuk ON gudang_logistik_barang_masuk_detail.no_bukti = gudang_logistik_barang_masuk.no_bukti
                WHERE tanggal BETWEEN '$dari' AND '$sampai'
                GROUP BY kode_barang
            ) gm"),
            function ($join) {
                $join->on('gudang_logistik_barang_keluar_detail.kode_barang', '=', 'gm.kode_barang');
            }
        );

        $qlogistik->where('pembelian_barang.kode_kategori', 'K001');
        $qlogistik->whereBetween('tanggal', [$dari, $sampai]);
        $logistik = $qlogistik->first();


        $qbahan = Detailbarangkeluargudangbahan::query();
        $qbahan->select(DB::raw("SUM(
                CASE
                WHEN satuan = 'KG' THEN qty_berat * 1000
                WHEN satuan = 'LITER' THEN qty_berat * 1000 * IFNULL((SELECT harga FROM harga_minyak WHERE bulan ='$request->bulan' AND tahun = '$request->tahun'),0)
                ELSE qty_unit
                END
                *
                CASE
                WHEN satuan ='KG' THEN (harga +totalharga + IF(qtypengganti2=0,(qtypengganti2*1000) * 0,( (qtypengganti2 *1000) * (IF(qtypemb2=0,(harga / (qtyberatsa *1000)),totalharga / (qtypemb2*1000))))) + IF(qtylainnya2=0,(qtylainnya2*1000) * 0,( (qtylainnya2 *1000) * (IF(qtypemb2=0,(harga / (qtyberatsa *1000)),totalharga / (qtypemb2*1000)))))) / ( (qtyberatsa*1000) + (qtypemb2 * 1000) + (qtylainnya2*1000) + (qtypengganti2*1000))
                ELSE
                (harga + totalharga + IF(qtylainnya1=0,qtylainnya1*0,qtylainnya1 * IF(qtylainnya1=0,0,IF(qtypemb1=0,harga/qtyunitsa,totalharga/qtypemb1 ))) + IF(qtypengganti1=0,qtypengganti1*0,qtypengganti1 * IF(qtypengganti1=0,0,IF(qtypemb1=0,harga/qtyunitsa,totalharga/qtypemb1 )))) / (qtyunitsa + qtypemb1 + qtylainnya1 + qtypengganti1)
                END
            ) as total"), ...$selectColumnbahan);
        $qbahan->join('pembelian_barang', 'gudang_bahan_barang_keluar_detail.kode_barang', '=', 'pembelian_barang.kode_barang');
        $qbahan->join('gudang_bahan_barang_keluar', 'gudang_bahan_barang_keluar_detail.no_bukti', '=', 'gudang_bahan_barang_keluar.no_bukti');
        $qbahan->leftJoin(
            DB::raw("(
                SELECT
                gudang_bahan_barang_masuk_detail.kode_barang,
                SUM( IF( kode_asal_barang = 'PMB' , qty_unit ,0 )) AS qtypemb1,
                SUM( IF( kode_asal_barang = 'LNY' , qty_unit ,0 )) AS qtylainnya1,
                SUM( IF( kode_asal_barang = 'RTP' , qty_unit ,0 )) AS qtypengganti1,

                SUM( IF( kode_asal_barang = 'PMB' , qty_berat ,0 )) AS qtypemb2,
                SUM( IF( kode_asal_barang = 'LNY' , qty_berat ,0 )) AS qtylainnya2,
                SUM( IF( kode_asal_barang = 'RTP' , qty_berat ,0 )) AS qtypengganti2,
                SUM( (IF( kode_asal_barang = 'PMB' , qty_berat ,0 )) + (IF( kode_asal_barang = 'LNY' , qty_berat ,0 ))) AS pemasukanqtyberat
                FROM
                gudang_bahan_barang_masuk_detail
                INNER JOIN gudang_bahan_barang_masuk ON gudang_bahan_barang_masuk_detail.no_bukti = gudang_bahan_barang_masuk.no_bukti
                WHERE gudang_bahan_barang_masuk.tanggal BETWEEN '$dari' AND '$sampai'
                GROUP BY gudang_bahan_barang_masuk_detail.kode_barang
            ) gm"),
            function ($join) {
                $join->on('gudang_bahan_barang_keluar_detail.kode_barang', '=', 'gm.kode_barang');
            }
        );

        $qbahan->leftJoin(
            DB::raw("(
                SELECT SUM((jumlah*harga)+penyesuaian) as totalharga,kode_barang
                FROM pembelian_detail
                INNER JOIN pembelian ON pembelian_detail.no_bukti = pembelian.no_bukti
                WHERE pembelian.tanggal BETWEEN '$dari' AND '$sampai'
                GROUP BY kode_barang
            ) dp"),
            function ($join) {
                $join->on('gudang_bahan_barang_keluar_detail.kode_barang', '=', 'dp.kode_barang');
            }
        );

        $qbahan->leftJoin(
            DB::raw("(
                SELECT kode_barang,harga
                FROM gudang_bahan_saldoawal_harga_detail
                INNER JOIN gudang_bahan_saldoawal_harga ON gudang_bahan_saldoawal_harga_detail.kode_saldo_awal = gudang_bahan_saldoawal_harga.kode_saldo_awal
                WHERE bulan = '$request->bulan' AND tahun = '$request->tahun'
                GROUP BY kode_barang,harga
            ) hrgsa"),
            function ($join) {
                $join->on('gudang_bahan_barang_keluar_detail.kode_barang', '=', 'hrgsa.kode_barang');
            }
        );

        $qbahan->leftJoin(
            DB::raw("(
                SELECT gudang_bahan_saldoawal_detail.kode_barang,
                SUM( qty_unit ) AS qtyunitsa,
                SUM( qty_berat ) AS qtyberatsa
                FROM gudang_bahan_saldoawal_detail
                INNER JOIN gudang_bahan_saldoawal ON gudang_bahan_saldoawal_detail.kode_saldo_awal=gudang_bahan_saldoawal.kode_saldo_awal
                WHERE bulan = '$request->bulan' AND tahun = '$request->tahun' GROUP BY gudang_bahan_saldoawal_detail.kode_barang
            ) sa"),
            function ($join) {
                $join->on('gudang_bahan_barang_keluar_detail.kode_barang', '=', 'sa.kode_barang');
            }
        );

        $qbahan->whereBetween('gudang_bahan_barang_keluar.tanggal', [$dari, $sampai]);
        $qbahan->where('gudang_bahan_barang_keluar.kode_jenis_pengeluaran', 'CBG');
        $bahan = $qbahan->first();


        //Penjualan

        $qpenjualanbruto = Detailpenjualan::query();
        $qpenjualanbruto->select(
            DB::raw("SUM(IF(kode_kategori_produk='P01',subtotal,0)) as total_bruto_aida"),
            DB::raw("SUM(IF(kode_kategori_produk='P02',subtotal,0)) as total_bruto_swan"),
            ...$selectColumnbruto
        );
        $qpenjualanbruto->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $qpenjualanbruto->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');
        $qpenjualanbruto->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $qpenjualanbruto->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $qpenjualanbruto->whereBetween('marketing_penjualan.tanggal', [$dari, $sampai]);
        $qpenjualanbruto->where('status_batal', 0);
        $qpenjualanbruto->where('marketing_penjualan.status_batal', 0);
        $qpenjualanbruto->where('marketing_penjualan.status_sampel', 0);
        $penjualanbruto = $qpenjualanbruto->first();


        $qpenjualanpotongan = Penjualan::query();
        $qpenjualanpotongan->select(
            DB::raw("SUM(ppn) as ppn"),
            DB::raw("SUM(potongan_aida + potis_aida + peny_aida) as potongan_aida"),
            DB::raw("SUM(potongan_swan + potongan_sp + potongan_sambal + potongan_stick + potis_swan + potis_stick + peny_swan + peny_stick) as potongan_swan"),
            ...$selectColumnpotongan
        );
        $qpenjualanpotongan->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $qpenjualanpotongan->whereBetween('marketing_penjualan.tanggal', [$dari, $sampai]);
        $qpenjualanpotongan->where('status_batal', 0);
        $qpenjualanpotongan->where('marketing_penjualan.status_batal', 0);
        $qpenjualanpotongan->where('marketing_penjualan.status_sampel', 0);
        $penjualanpotongan = $qpenjualanpotongan->first();



        //Retur

        $qretur = Detailretur::query();
        $qretur->select(
            DB::raw("SUM(IF(kode_kategori_produk='P01',subtotal,0)) as total_retur_aida"),
            DB::raw("SUM(IF(kode_kategori_produk='P02',subtotal,0)) as total_retur_swan"),
            ...$selectColumnretur
        );
        $qretur->join('produk_harga', 'marketing_retur_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $qretur->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');
        $qretur->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
        $qretur->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $qretur->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman');
        $qretur->whereBetween('marketing_retur.tanggal', [$dari, $sampai]);
        $qretur->where('jenis_retur', 'PF');
        $qretur->where('marketing_penjualan.status_sampel', 0);
        $retur = $qretur->first();

        // dd($retur);


        //Piutang
        // $saldoawal = Saldoawalpiutangpelanggan::where('bulan', $bulan)->where('tahun', $tahun)->first();
        $saldoawal = Saldoawalpiutangpelanggan::where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)->first();
        $saldoawal_date = $saldoawal->tanggal;

        $saldoawal_enddate = date('Y-m-t', strtotime($saldoawal_date));
        // dd($saldoawal->kode_saldo_awal);
        $querysaldoawal = Detailsaldoawalpiutangpelanggan::query();
        $querysaldoawal->select(
            DB::raw("SUM(
             IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)-
             IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
             INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur
             WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF'
             AND marketing_retur.tanggal BETWEEN '$dari' AND '$sampai'),0) -
             IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar
             WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur
             AND marketing_penjualan_historibayar.tanggal BETWEEN '$dari' AND '$sampai'),0)) as saldo_awal_piutang"),
            ...$selectColumnsaldoawalpiutang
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
        $querysaldoawal->where('marketing_saldoawal_piutang.kode_saldo_awal', $saldoawal->kode_saldo_awal);

        $querysaldoawal->whereRaw("IFNULL(marketing_saldoawal_piutang_detail.jumlah,0)- IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
             INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$dari' AND '$sampai'),0) - IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur  AND marketing_penjualan_historibayar.tanggal BETWEEN '$dari' AND '$sampai'),0) != 0");
        $querysaldoawal->whereRaw("datediff('$sampai', marketing_penjualan.tanggal) > 31");

        $saldoawalpiutang = $querysaldoawal->first();



        $querypenjualan = Penjualan::query();
        $querypenjualan->select(

            DB::raw("SUM(
            IFNULL((SELECT SUM(subtotal)
            FROM marketing_penjualan_detail WHERE marketing_penjualan_detail.no_faktur = marketing_penjualan.no_faktur),0) -
            penyesuaian - potongan - potongan_istimewa + ppn -
            IFNULL((SELECT SUM(subtotal) FROM marketing_retur_detail
            INNER JOIN marketing_retur ON marketing_retur_detail.no_retur = marketing_retur.no_retur
            WHERE marketing_retur.no_faktur = marketing_penjualan.no_faktur
            AND jenis_retur ='PF' AND marketing_retur.tanggal BETWEEN '$dari' AND '$sampai'),0) -
            IFNULL((SELECT SUM(jumlah) FROM marketing_penjualan_historibayar
            WHERE marketing_penjualan_historibayar.no_faktur = marketing_penjualan.no_faktur
            AND marketing_penjualan_historibayar.tanggal BETWEEN '$dari' AND '$sampai'),0)
         ) as total_penjualan"),

            ...$selectColumnpenjualan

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
        $querypenjualan->where('marketing_penjualan.status_batal', 0);
        $querypenjualan->where('marketing_penjualan.status_sampel', 0);
        $querypenjualan->whereRaw("datediff('$sampai', marketing_penjualan.tanggal) > 31");

        $penjualan = $querypenjualan->first();

        $data['penjualan'] = $penjualan;
        $data['saldoawalpiutang'] = $saldoawalpiutang;
        $data['penjualanbruto'] = $penjualanbruto;
        $data['penjualanpotongan'] = $penjualanpotongan;
        $data['retur'] = $retur;
        $data['logistik'] = $logistik;
        $data['bahan'] = $bahan;
        $data['costratio'] = $costratio;
        $data['cabang'] = $cabang;
        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=COSTRATIO $request->dari-$request->sampai.xls");
        }

        $data['cabang'] = $cabang;
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;
        $data['costratio'] = $costratio;
        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Cost Ratio.xls");
        }
        if ($request->formatlaporan == 2) {
            return view('accounting.laporan.costratio2_cetak', $data);
        } else {

            return view('accounting.laporan.costratio_cetak', $data);
        }
    }

    public function cetakrekapcostratio(Request $request)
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

        if (!empty($kode_cabang)) {
            $cabang_list = Cabang::where('kode_cabang', $kode_cabang)->get();
        } else {
            $cbg = new Cabang();
            $cabang_list = $cbg->getCabang();
        }

        // Kategori Biaya COA yang digunakan
        $kategori_list = [
            'C01' => 'Biaya Penjualan',
            'C02' => 'Biaya Operasional',
            'C03' => 'Biaya Fasilitas',
            'C04' => 'Biaya Tenaga Kerja',
        ];

        // 1. Data Biaya Cost Ratio dari accounting_costratio
        $q_cr = Costratio::query()
            ->select(
                'accounting_costratio.kode_cabang',
                'coa.kode_kategori',
                DB::raw('YEAR(accounting_costratio.tanggal) as tahun'),
                DB::raw('MONTH(accounting_costratio.tanggal) as bulan'),
                DB::raw('SUM(accounting_costratio.jumlah) as total_biaya')
            )
            ->join('coa', 'accounting_costratio.kode_akun', '=', 'coa.kode_akun')
            ->whereIn(DB::raw('YEAR(accounting_costratio.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_cr->where('accounting_costratio.kode_cabang', $kode_cabang);
        }

        $cr_data = $q_cr->groupBy(
            'accounting_costratio.kode_cabang',
            'coa.kode_kategori',
            DB::raw('YEAR(accounting_costratio.tanggal)'),
            DB::raw('MONTH(accounting_costratio.tanggal)')
        )->get();

        // 2. Data Logistik per cabang, tahun, bulan
        $q_logistik = Detailbarangkeluargudanglogistik::query()
            ->select(
                'gudang_logistik_barang_keluar_detail.kode_cabang',
                DB::raw('YEAR(gudang_logistik_barang_keluar.tanggal) as tahun'),
                DB::raw('MONTH(gudang_logistik_barang_keluar.tanggal) as bulan'),
                DB::raw("SUM(IF(gudang_logistik_barang_keluar_detail.kode_cabang IS NOT NULL, jumlah *
                    CASE
                        WHEN sa.hargasaldoawal IS NULL THEN gm.hargapemasukan
                        WHEN gm.hargapemasukan IS NULL THEN sa.hargasaldoawal
                        ELSE (sa.totalsa + gm.totalpemasukan) / (sa.qtysaldoawal + gm.qtypemasukan)
                    END, 0)) as total_logistik")
            )
            ->join('gudang_logistik_barang_keluar', 'gudang_logistik_barang_keluar_detail.no_bukti', '=', 'gudang_logistik_barang_keluar.no_bukti')
            ->join('pembelian_barang', 'gudang_logistik_barang_keluar_detail.kode_barang', '=', 'pembelian_barang.kode_barang')
            ->leftJoin(
                DB::raw("(
                    SELECT gudang_logistik_saldoawal_detail.kode_barang, gudang_logistik_saldoawal.bulan, gudang_logistik_saldoawal.tahun,
                    SUM(harga) AS hargasaldoawal,
                    SUM(jumlah) AS qtysaldoawal,
                    SUM(harga * jumlah) AS totalsa FROM gudang_logistik_saldoawal_detail
                    INNER JOIN gudang_logistik_saldoawal ON gudang_logistik_saldoawal_detail.kode_saldo_awal=gudang_logistik_saldoawal.kode_saldo_awal
                    GROUP BY kode_barang, gudang_logistik_saldoawal.bulan, gudang_logistik_saldoawal.tahun
                ) sa"),
                function ($join) {
                    $join->on('gudang_logistik_barang_keluar_detail.kode_barang', '=', 'sa.kode_barang')
                        ->on(DB::raw('MONTH(gudang_logistik_barang_keluar.tanggal)'), '=', 'sa.bulan')
                        ->on(DB::raw('YEAR(gudang_logistik_barang_keluar.tanggal)'), '=', 'sa.tahun');
                }
            )
            ->leftJoin(
                DB::raw("(
                    SELECT gudang_logistik_barang_masuk_detail.kode_barang,
                    MONTH(gudang_logistik_barang_masuk.tanggal) as bulan,
                    YEAR(gudang_logistik_barang_masuk.tanggal) as tahun,
                    SUM(penyesuaian) AS penyesuaian,
                    SUM(jumlah) AS qtypemasukan,
                    SUM(harga) AS hargapemasukan,
                    SUM(harga * jumlah) AS totalpemasukan FROM
                    gudang_logistik_barang_masuk_detail
                    INNER JOIN gudang_logistik_barang_masuk ON gudang_logistik_barang_masuk_detail.no_bukti = gudang_logistik_barang_masuk.no_bukti
                    GROUP BY kode_barang, MONTH(gudang_logistik_barang_masuk.tanggal), YEAR(gudang_logistik_barang_masuk.tanggal)
                ) gm"),
                function ($join) {
                    $join->on('gudang_logistik_barang_keluar_detail.kode_barang', '=', 'gm.kode_barang')
                        ->on(DB::raw('MONTH(gudang_logistik_barang_keluar.tanggal)'), '=', 'gm.bulan')
                        ->on(DB::raw('YEAR(gudang_logistik_barang_keluar.tanggal)'), '=', 'gm.tahun');
                }
            )
            ->where('pembelian_barang.kode_kategori', 'K001')
            ->whereIn(DB::raw('YEAR(gudang_logistik_barang_keluar.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_logistik->where('gudang_logistik_barang_keluar_detail.kode_cabang', $kode_cabang);
        }

        $logistik_data = $q_logistik->groupBy(
            'gudang_logistik_barang_keluar_detail.kode_cabang',
            DB::raw('YEAR(gudang_logistik_barang_keluar.tanggal)'),
            DB::raw('MONTH(gudang_logistik_barang_keluar.tanggal)')
        )->get();

        // 3. Data Penggunaan Bahan Kemasan per cabang, tahun, bulan
        $q_bahan = Detailbarangkeluargudangbahan::query()
            ->select(
                'gudang_bahan_barang_keluar.kode_cabang',
                DB::raw('YEAR(gudang_bahan_barang_keluar.tanggal) as tahun'),
                DB::raw('MONTH(gudang_bahan_barang_keluar.tanggal) as bulan'),
                DB::raw("SUM(
                    CASE
                        WHEN satuan = 'KG' THEN qty_berat * 1000
                        WHEN satuan = 'LITER' THEN qty_berat * 1000 * IFNULL((SELECT harga FROM harga_minyak WHERE bulan = MONTH(gudang_bahan_barang_keluar.tanggal) AND tahun = YEAR(gudang_bahan_barang_keluar.tanggal) AND kode_cabang = gudang_bahan_barang_keluar.kode_cabang LIMIT 1), 0)
                        ELSE qty_unit
                    END
                    *
                    CASE
                        WHEN satuan = 'KG' THEN (IFNULL(hrgsa.harga, 0) + IFNULL(dp.totalharga, 0) + IF(IFNULL(gm.qtypengganti2, 0) = 0, 0, (gm.qtypengganti2 * 1000) * (IF(IFNULL(gm.qtypemb2, 0) = 0, (IFNULL(hrgsa.harga, 0) / (IFNULL(sa.qtyberatsa, 1) * 1000)), IFNULL(dp.totalharga, 0) / (gm.qtypemb2 * 1000)))) + IF(IFNULL(gm.qtylainnya2, 0) = 0, 0, (gm.qtylainnya2 * 1000) * (IF(IFNULL(gm.qtypemb2, 0) = 0, (IFNULL(hrgsa.harga, 0) / (IFNULL(sa.qtyberatsa, 1) * 1000)), IFNULL(dp.totalharga, 0) / (gm.qtypemb2 * 1000))))) / ((IFNULL(sa.qtyberatsa, 0) * 1000) + (IFNULL(gm.qtypemb2, 0) * 1000) + (IFNULL(gm.qtylainnya2, 0) * 1000) + (IFNULL(gm.qtypengganti2, 0) * 1000))
                        ELSE (IFNULL(hrgsa.harga, 0) + IFNULL(dp.totalharga, 0) + IF(IFNULL(gm.qtylainnya1, 0) = 0, 0, gm.qtylainnya1 * IF(IFNULL(gm.qtypemb1, 0) = 0, IFNULL(hrgsa.harga, 0) / IFNULL(sa.qtyunitsa, 1), IFNULL(dp.totalharga, 0) / gm.qtypemb1)) + IF(IFNULL(gm.qtypengganti1, 0) = 0, 0, gm.qtypengganti1 * IF(IFNULL(gm.qtypemb1, 0) = 0, IFNULL(hrgsa.harga, 0) / IFNULL(sa.qtyunitsa, 1), IFNULL(dp.totalharga, 0) / gm.qtypemb1))) / (IFNULL(sa.qtyunitsa, 0) + IFNULL(gm.qtypemb1, 0) + IFNULL(gm.qtylainnya1, 0) + IFNULL(gm.qtypengganti1, 0))
                    END
                ) as total_bahan")
            )
            ->join('pembelian_barang', 'gudang_bahan_barang_keluar_detail.kode_barang', '=', 'pembelian_barang.kode_barang')
            ->join('gudang_bahan_barang_keluar', 'gudang_bahan_barang_keluar_detail.no_bukti', '=', 'gudang_bahan_barang_keluar.no_bukti')
            ->leftJoin(
                DB::raw("(
                    SELECT
                    gudang_bahan_barang_masuk_detail.kode_barang,
                    MONTH(gudang_bahan_barang_masuk.tanggal) as bulan,
                    YEAR(gudang_bahan_barang_masuk.tanggal) as tahun,
                    SUM(IF(kode_asal_barang = 'PMB', qty_unit, 0)) AS qtypemb1,
                    SUM(IF(kode_asal_barang = 'LNY', qty_unit, 0)) AS qtylainnya1,
                    SUM(IF(kode_asal_barang = 'RTP', qty_unit, 0)) AS qtypengganti1,
                    SUM(IF(kode_asal_barang = 'PMB', qty_berat, 0)) AS qtypemb2,
                    SUM(IF(kode_asal_barang = 'LNY', qty_berat, 0)) AS qtylainnya2,
                    SUM(IF(kode_asal_barang = 'RTP', qty_berat, 0)) AS qtypengganti2
                    FROM
                    gudang_bahan_barang_masuk_detail
                    INNER JOIN gudang_bahan_barang_masuk ON gudang_bahan_barang_masuk_detail.no_bukti = gudang_bahan_barang_masuk.no_bukti
                    GROUP BY gudang_bahan_barang_masuk_detail.kode_barang, MONTH(gudang_bahan_barang_masuk.tanggal), YEAR(gudang_bahan_barang_masuk.tanggal)
                ) gm"),
                function ($join) {
                    $join->on('gudang_bahan_barang_keluar_detail.kode_barang', '=', 'gm.kode_barang')
                        ->on(DB::raw('MONTH(gudang_bahan_barang_keluar.tanggal)'), '=', 'gm.bulan')
                        ->on(DB::raw('YEAR(gudang_bahan_barang_keluar.tanggal)'), '=', 'gm.tahun');
                }
            )
            ->leftJoin(
                DB::raw("(
                    SELECT SUM((jumlah*harga)+penyesuaian) as totalharga, kode_barang,
                    MONTH(pembelian.tanggal) as bulan,
                    YEAR(pembelian.tanggal) as tahun
                    FROM pembelian_detail
                    INNER JOIN pembelian ON pembelian_detail.no_bukti = pembelian.no_bukti
                    GROUP BY kode_barang, MONTH(pembelian.tanggal), YEAR(pembelian.tanggal)
                ) dp"),
                function ($join) {
                    $join->on('gudang_bahan_barang_keluar_detail.kode_barang', '=', 'dp.kode_barang')
                        ->on(DB::raw('MONTH(gudang_bahan_barang_keluar.tanggal)'), '=', 'dp.bulan')
                        ->on(DB::raw('YEAR(gudang_bahan_barang_keluar.tanggal)'), '=', 'dp.tahun');
                }
            )
            ->leftJoin(
                DB::raw("(
                    SELECT kode_barang, harga, gudang_bahan_saldoawal_harga.bulan, gudang_bahan_saldoawal_harga.tahun
                    FROM gudang_bahan_saldoawal_harga_detail
                    INNER JOIN gudang_bahan_saldoawal_harga ON gudang_bahan_saldoawal_harga_detail.kode_saldo_awal = gudang_bahan_saldoawal_harga.kode_saldo_awal
                    GROUP BY kode_barang, harga, gudang_bahan_saldoawal_harga.bulan, gudang_bahan_saldoawal_harga.tahun
                ) hrgsa"),
                function ($join) {
                    $join->on('gudang_bahan_barang_keluar_detail.kode_barang', '=', 'hrgsa.kode_barang')
                        ->on(DB::raw('MONTH(gudang_bahan_barang_keluar.tanggal)'), '=', 'hrgsa.bulan')
                        ->on(DB::raw('YEAR(gudang_bahan_barang_keluar.tanggal)'), '=', 'hrgsa.tahun');
                }
            )
            ->leftJoin(
                DB::raw("(
                    SELECT gudang_bahan_saldoawal_detail.kode_barang, gudang_bahan_saldoawal.bulan, gudang_bahan_saldoawal.tahun,
                    SUM(qty_unit) AS qtyunitsa,
                    SUM(qty_berat) AS qtyberatsa
                    FROM gudang_bahan_saldoawal_detail
                    INNER JOIN gudang_bahan_saldoawal ON gudang_bahan_saldoawal_detail.kode_saldo_awal=gudang_bahan_saldoawal.kode_saldo_awal
                    GROUP BY gudang_bahan_saldoawal_detail.kode_barang, gudang_bahan_saldoawal.bulan, gudang_bahan_saldoawal.tahun
                ) sa"),
                function ($join) {
                    $join->on('gudang_bahan_barang_keluar_detail.kode_barang', '=', 'sa.kode_barang')
                        ->on(DB::raw('MONTH(gudang_bahan_barang_keluar.tanggal)'), '=', 'sa.bulan')
                        ->on(DB::raw('YEAR(gudang_bahan_barang_keluar.tanggal)'), '=', 'sa.tahun');
                }
            )
            ->where('gudang_bahan_barang_keluar.kode_jenis_pengeluaran', 'CBG')
            ->whereIn(DB::raw('YEAR(gudang_bahan_barang_keluar.tanggal)'), $years);

        if (!empty($kode_cabang)) {
            $q_bahan->where('gudang_bahan_barang_keluar.kode_cabang', $kode_cabang);
        }

        $bahan_data = $q_bahan->groupBy(
            'gudang_bahan_barang_keluar.kode_cabang',
            DB::raw('YEAR(gudang_bahan_barang_keluar.tanggal)'),
            DB::raw('MONTH(gudang_bahan_barang_keluar.tanggal)')
        )->get();

        // Mapping Data: costratio_map[kode_cabang][item_key][tahun][bulan]
        $costratio_map = [];

        foreach ($cr_data as $row) {
            $costratio_map[$row->kode_cabang][$row->kode_kategori][$row->tahun][$row->bulan] = (float) $row->total_biaya;
        }

        foreach ($logistik_data as $row) {
            $costratio_map[$row->kode_cabang]['LOGISTIK'][$row->tahun][$row->bulan] = (float) $row->total_logistik;
        }

        foreach ($bahan_data as $row) {
            $costratio_map[$row->kode_cabang]['BAHAN'][$row->tahun][$row->bulan] = (float) $row->total_bahan;
        }

        // List item kolom yang akan direkap
        $items = [
            'C01' => 'Biaya Penjualan',
            'C02' => 'Biaya Operasional',
            'C03' => 'Biaya Fasilitas',
            'C04' => 'Biaya Tenaga Kerja',
            'LOGISTIK' => 'Logistik',
            'BAHAN' => 'Penggunaan Bahan Kemasan',
        ];

        $data['cabang_list'] = $cabang_list;
        $data['years'] = $years;
        $data['items'] = $items;
        $data['costratio_map'] = $costratio_map;
        $data['cabang'] = Cabang::where('kode_cabang', $kode_cabang)->first();

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=Rekap Cost Ratio Multi Tahun.xls");
        }

        return view('accounting.laporan.rekapcostratio_cetak', $data);
    }

    public function cetakjurnalumum(Request $request)
    {
        $user = User::findorfail(auth()->user()->id);

        $query =  Jurnalumum::query();
        $query->join('coa', 'accounting_jurnalumum.kode_akun', '=', 'coa.kode_akun');
        $query->whereBetween('tanggal', [$request->dari, $request->sampai]);

        if ($user->hasRole('general affair') || $user->hasRole('manager general affair')) {
            $query->where('kode_dept', 'GAF');
        }

        $query->orderBy('tanggal');
        $query->orderBy('kode_ju');
        $jurnalumum = $query->get();

        $data['jurnalumum'] = $jurnalumum;
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
            header("Content-Disposition: attachment; filename=Jurnal Umum.xls");
        }
        return view('accounting.laporan.jurnalumum_cetak', $data);
    }

    public function cetakneracaperbandingan($request)
    {
        $tahun = $request->tahun;
        $kategori = 'NC';

        // Subquery untuk pivot data per bulan dari laporan_keuangan_detail
        $pivot_data = DB::table('laporan_keuangan_detail')
            ->join('laporan_keuangan', 'laporan_keuangan_detail.kode_lk', '=', 'laporan_keuangan.kode_lk')
            ->select(
                'laporan_keuangan_detail.kode_akun',
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 1 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as januari'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 2 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as februari'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 3 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as maret'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 4 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as april'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 5 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as mei'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 6 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as juni'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 7 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as juli'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 8 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as agustus'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 9 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as september'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 10 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as oktober'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 11 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as november'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 12 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as desember')
            )
            ->where('laporan_keuangan.tahun', $tahun)
            ->where('laporan_keuangan.kategori', $kategori)
            ->groupBy('laporan_keuangan_detail.kode_akun');

        // Join dengan COA agar struktur neraca tetap terjaga (memunculkan semua akun neraca)
        $neraca_prefixes = ['1', '2', '3'];
        $excluded_accounts = ['0-0000', '1', '2'];

        $data_perbandingan = Coa::leftJoinSub($pivot_data, 'pivot', function ($join) {
            $join->on('coa.kode_akun', '=', 'pivot.kode_akun');
        })
            ->select(
                'coa.kode_akun',
                'coa.nama_akun',
                'coa.level',
                'coa.sub_akun',
                DB::raw('IFNULL(pivot.januari, 0) as januari'),
                DB::raw('IFNULL(pivot.februari, 0) as februari'),
                DB::raw('IFNULL(pivot.maret, 0) as maret'),
                DB::raw('IFNULL(pivot.april, 0) as april'),
                DB::raw('IFNULL(pivot.mei, 0) as mei'),
                DB::raw('IFNULL(pivot.juni, 0) as juni'),
                DB::raw('IFNULL(pivot.juli, 0) as juli'),
                DB::raw('IFNULL(pivot.agustus, 0) as agustus'),
                DB::raw('IFNULL(pivot.september, 0) as september'),
                DB::raw('IFNULL(pivot.oktober, 0) as oktober'),
                DB::raw('IFNULL(pivot.november, 0) as november'),
                DB::raw('IFNULL(pivot.desember, 0) as desember')
            )
            ->whereRaw('LEFT(coa.kode_akun,1) IN (' . implode(',', $neraca_prefixes) . ')')
            ->whereNotIn('coa.kode_akun', $excluded_accounts)
            ->where(function ($q) {
                $q->where('coa.level', '!=', 3)
                ->orWhereRaw('(
                    COALESCE(pivot.januari,0) + 
                    COALESCE(pivot.februari,0) + 
                    COALESCE(pivot.maret,0) + 
                    COALESCE(pivot.april,0) + 
                    COALESCE(pivot.mei,0) + 
                    COALESCE(pivot.juni,0) + 
                    COALESCE(pivot.juli,0) + 
                    COALESCE(pivot.agustus,0) + 
                    COALESCE(pivot.september,0) + 
                    COALESCE(pivot.oktober,0) + 
                    COALESCE(pivot.november,0) + 
                    COALESCE(pivot.desember,0)
                ) != 0');
            })
            ->orderBy('coa.kode_akun')
            ->get();

        $data = [
            'data_perbandingan' => $data_perbandingan,
            'tahun' => $tahun,
            'kategori' => $kategori
        ];

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=Neraca Perbandingan $tahun.xls");
        }

        return view('accounting.laporan.lk.neraca_perbandingan', $data);
    }

    public function cetaklabarugiperbandingan($request)
    {
        $tahun = $request->tahun;
        $kategori = 'LB';

        // Subquery untuk pivot data per bulan
        $pivot_data = DB::table('laporan_keuangan_detail')
            ->join('laporan_keuangan', 'laporan_keuangan_detail.kode_lk', '=', 'laporan_keuangan.kode_lk')
            ->select(
                'laporan_keuangan_detail.kode_akun',
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 1 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as januari'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 2 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as februari'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 3 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as maret'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 4 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as april'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 5 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as mei'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 6 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as juni'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 7 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as juli'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 8 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as agustus'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 9 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as september'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 10 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as oktober'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 11 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as november'),
                DB::raw('SUM(CASE WHEN laporan_keuangan.bulan = 12 THEN laporan_keuangan_detail.jumlah ELSE 0 END) as desember')
            )
            ->where('laporan_keuangan.tahun', $tahun)
            ->where('laporan_keuangan.kategori', $kategori)
            ->groupBy('laporan_keuangan_detail.kode_akun');

        // Join dengan COA
        $labarugi_prefixes = ['4', '5', '6', '7', '8', '9'];
        $excluded_accounts = ['0-0000', '1', '2'];

        $data_perbandingan = Coa::leftJoinSub($pivot_data, 'pivot', function ($join) {
            $join->on('coa.kode_akun', '=', 'pivot.kode_akun');
        })
            ->select(
                'coa.kode_akun',
                'coa.nama_akun',
                'coa.level',
                'coa.sub_akun',
                DB::raw('IFNULL(pivot.januari, 0) as januari'),
                DB::raw('IFNULL(pivot.februari, 0) as februari'),
                DB::raw('IFNULL(pivot.maret, 0) as maret'),
                DB::raw('IFNULL(pivot.april, 0) as april'),
                DB::raw('IFNULL(pivot.mei, 0) as mei'),
                DB::raw('IFNULL(pivot.juni, 0) as juni'),
                DB::raw('IFNULL(pivot.juli, 0) as juli'),
                DB::raw('IFNULL(pivot.agustus, 0) as agustus'),
                DB::raw('IFNULL(pivot.september, 0) as september'),
                DB::raw('IFNULL(pivot.oktober, 0) as oktober'),
                DB::raw('IFNULL(pivot.november, 0) as november'),
                DB::raw('IFNULL(pivot.desember, 0) as desember')
            )
            ->whereRaw('LEFT(coa.kode_akun,1) IN (' . implode(',', $labarugi_prefixes) . ')')
            ->whereNotIn('coa.kode_akun', $excluded_accounts)
            ->where(function ($q) {
                $q->where('coa.level', '!=', 3)
                ->orWhereRaw('(
                    COALESCE(pivot.januari,0) + 
                    COALESCE(pivot.februari,0) + 
                    COALESCE(pivot.maret,0) + 
                    COALESCE(pivot.april,0) + 
                    COALESCE(pivot.mei,0) + 
                    COALESCE(pivot.juni,0) + 
                    COALESCE(pivot.juli,0) + 
                    COALESCE(pivot.agustus,0) + 
                    COALESCE(pivot.september,0) + 
                    COALESCE(pivot.oktober,0) + 
                    COALESCE(pivot.november,0) + 
                    COALESCE(pivot.desember,0)
                ) != 0');
            })
            ->orderBy('coa.kode_akun')
            ->get();

        $data = [
            'data_perbandingan' => $data_perbandingan,
            'tahun' => $tahun,
            'kategori' => $kategori
        ];

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=Laba Rugi Perbandingan $tahun.xls");
        }

        return view('accounting.laporan.lk.labarugi_perbandingan', $data);
    }

    public function cetakanalisarasio(Request $request)
    {
        $tahun = $request->tahun;
        $sampai_bulan = $request->sampai_bulan ?? 12;
        
        // Fetch monthly data for the year up to sampai_bulan (NC and LB)
        $monthly_data = DB::table('laporan_keuangan_detail')
            ->join('laporan_keuangan', 'laporan_keuangan_detail.kode_lk', '=', 'laporan_keuangan.kode_lk')
            ->select(
                'laporan_keuangan.bulan',
                'laporan_keuangan_detail.kode_akun',
                'laporan_keuangan_detail.jumlah'
            )
            ->where('laporan_keuangan.tahun', $tahun)
            ->where('laporan_keuangan.bulan', '<=', $sampai_bulan)
            ->whereIn('laporan_keuangan.kategori', ['NC', 'LB'])
            ->get();

        $ratios = [];
        for ($i = 1; $i <= $sampai_bulan; $i++) {
            $data = $monthly_data->where('bulan', $i);
            
            $current_assets = $data->filter(function($item) {
                return str_starts_with($item->kode_akun, '1-1');
            })->sum('jumlah');

            $cash_bank = $data->filter(function($item) {
                return str_starts_with($item->kode_akun, '1-11');
            })->sum('jumlah');

            $current_liabilities = $data->filter(function($item) {
                return str_starts_with($item->kode_akun, '2-1');
            })->sum('jumlah');

            $total_assets = $data->filter(function($item) {
                return str_starts_with($item->kode_akun, '1-');
            })->sum('jumlah');

            $total_liabilities = $data->filter(function($item) {
                return str_starts_with($item->kode_akun, '2-');
            })->sum('jumlah');

            $total_equity = $data->filter(function($item) {
                return str_starts_with($item->kode_akun, '3-');
            })->sum('jumlah');

            $sales = $data->filter(function($item) {
                return str_starts_with($item->kode_akun, '4-');
            })->sum('jumlah');

            $cogs = $data->filter(function($item) {
                return str_starts_with($item->kode_akun, '5-');
            })->sum('jumlah');

            $expenses = $data->filter(function($item) {
                return preg_match('/^[67]-/', $item->kode_akun);
            })->sum('jumlah');

            $other_income = $data->filter(function($item) {
                return str_starts_with($item->kode_akun, '8-');
            })->sum('jumlah');

            $other_expenses = $data->filter(function($item) {
                return str_starts_with($item->kode_akun, '9-');
            })->sum('jumlah');

            $gross_profit = $sales - $cogs;
            $net_profit = $sales - $cogs - $expenses + $other_income - $other_expenses;

            $ratios[$i] = [
                'current_ratio' => $current_liabilities != 0 ? ($current_assets / $current_liabilities) * 100 : 0,
                'cash_ratio' => $current_liabilities != 0 ? ($cash_bank / $current_liabilities) * 100 : 0,
                'gross_profit_margin' => $sales != 0 ? ($gross_profit / $sales) * 100 : 0,
                'net_profit_margin' => $sales != 0 ? ($net_profit / $sales) * 100 : 0,
                'roa' => $total_assets != 0 ? ($net_profit / $total_assets) * 100 : 0,
                'roe' => $total_equity != 0 ? ($net_profit / $total_equity) * 100 : 0,
                'der' => $total_equity != 0 ? ($total_liabilities / $total_equity) * 100 : 0,
                'dar' => $total_assets != 0 ? ($total_liabilities / $total_assets) * 100 : 0,

                // Component values
                'current_assets' => $current_assets,
                'current_liabilities' => $current_liabilities,
                'cash_bank' => $cash_bank,
                'total_assets' => $total_assets,
                'total_liabilities' => $total_liabilities,
                'total_equity' => $total_equity,
                'sales' => $sales,
                'cogs' => $cogs,
                'gross_profit' => $gross_profit,
                'net_profit' => $net_profit,
            ];
        }

        // Calculate Averages
        $avg_current_assets = collect($ratios)->avg('current_assets');
        $avg_current_liabilities = collect($ratios)->avg('current_liabilities');
        $avg_cash_bank = collect($ratios)->avg('cash_bank');
        $avg_total_assets = collect($ratios)->avg('total_assets');
        $avg_total_liabilities = collect($ratios)->avg('total_liabilities');
        $avg_total_equity = collect($ratios)->avg('total_equity');
        $avg_sales = collect($ratios)->avg('sales');
        $avg_cogs = collect($ratios)->avg('cogs');
        $avg_gross_profit = collect($ratios)->avg('gross_profit');
        $avg_net_profit = collect($ratios)->avg('net_profit');

        $averages = [
            'current_assets' => $avg_current_assets,
            'current_liabilities' => $avg_current_liabilities,
            'cash_bank' => $avg_cash_bank,
            'total_assets' => $avg_total_assets,
            'total_liabilities' => $avg_total_liabilities,
            'total_equity' => $avg_total_equity,
            'sales' => $avg_sales,
            'cogs' => $avg_cogs,
            'gross_profit' => $avg_gross_profit,
            'net_profit' => $avg_net_profit,
            'current_ratio' => $avg_current_liabilities != 0 ? ($avg_current_assets / $avg_current_liabilities) * 100 : 0,
            'cash_ratio' => $avg_current_liabilities != 0 ? ($avg_cash_bank / $avg_current_liabilities) * 100 : 0,
            'dar' => $avg_total_assets != 0 ? ($avg_total_liabilities / $avg_total_assets) * 100 : 0,
            'der' => $avg_total_equity != 0 ? ($avg_total_liabilities / $avg_total_equity) * 100 : 0,
            'gross_profit_margin' => $avg_sales != 0 ? ($avg_gross_profit / $avg_sales) * 100 : 0,
            'net_profit_margin' => $avg_sales != 0 ? ($avg_net_profit / $avg_sales) * 100 : 0,
        ];

        $data = [
            'tahun' => $tahun,
            'sampai_bulan' => $sampai_bulan,
            'ratios' => $ratios,
            'averages' => $averages,
            'is_export' => isset($_POST['exportButton'])
        ];

        if (isset($_POST['exportButton'])) {
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=Analisa Rasio Keuangan $tahun.xls");
        }

        return view('accounting.laporan.lk.analisarasio_cetak', $data);
    }

    private function buildBukubesarUnionQuery($dari, $sampai, $kode_akun_dari = null, $kode_akun_sampai = null)
    {
        if (!empty($kode_akun_dari) && empty($kode_akun_sampai)) {
            $kode_akun_sampai = $kode_akun_dari;
        }

        $bulan = !empty($dari) ? date('m', strtotime($dari)) : '';
        $tahun = !empty($dari) ? date('Y', strtotime($dari)) : '';
        $start_date = $tahun . "-" . $bulan . "-01";

        $saldoawal = Detailsaldoawalbukubesar::query();
        $saldoawal->join('bukubesar_saldoawal', 'bukubesar_saldoawal.kode_saldo_awal', '=', 'bukubesar_saldoawal_detail.kode_saldo_awal');
        $saldoawal->join('coa', 'bukubesar_saldoawal_detail.kode_akun', '=', 'coa.kode_akun');
        $saldoawal->select(
            'bukubesar_saldoawal_detail.kode_akun',
            'coa.jenis_akun',
            'nama_akun',
            DB::raw("CONCAT('$tahun-$bulan-01') as tanggal"),
            'bukubesar_saldoawal_detail.kode_saldo_awal as no_bukti',
            DB::raw("'SALDO AWAL' AS sumber"),
            DB::raw("'Saldo Awal' as keterangan"),
            DB::raw('IF(coa.jenis_akun ="1",bukubesar_saldoawal_detail.jumlah,0) as jml_kredit'),
            DB::raw('IF(coa.jenis_akun !="1" || coa.jenis_akun IS NULL,bukubesar_saldoawal_detail.jumlah,0) as jml_debet'),
            DB::raw('0 as urutan')
        );
        $saldoawal->where('bukubesar_saldoawal.bulan', $bulan);
        $saldoawal->where('bukubesar_saldoawal.tahun', $tahun);
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $saldoawal->whereBetween('bukubesar_saldoawal_detail.kode_akun', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $saldoawal->orderBy('bukubesar_saldoawal_detail.kode_akun');

        //Ledger BANK
        $ledger = Ledger::query();
        $ledger->select(
            'bank.kode_akun',
            'coa.jenis_akun',
            'nama_akun',
            'keuangan_ledger.tanggal',
            'keuangan_ledger.no_bukti',
            DB::raw('CONCAT_WS(" - ", bank.nama_bank, bank.no_rekening) AS sumber'),
            'keuangan_ledger.keterangan',
            DB::raw('IF(debet_kredit="D",jumlah,0) as jml_kredit'),
            DB::raw('IF(debet_kredit="K",jumlah,0) as jml_debet'),
            DB::raw('IF(coa.jenis_akun="1" AND debet_kredit="D",1,2) as urutan')
        );
        $ledger->join('bank', 'keuangan_ledger.kode_bank', '=', 'bank.kode_bank');
        $ledger->join('coa', 'bank.kode_akun', '=', 'coa.kode_akun');
        $ledger->whereBetween('keuangan_ledger.tanggal', [$start_date, $sampai]);
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $ledger->whereBetween('bank.kode_akun', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $ledger->orderBy('bank.kode_akun');
        $ledger->orderBy('tanggal');
        $ledger->orderBy('keuangan_ledger.no_bukti');

        $ledger_transaksi = Ledger::query();
        $ledger_transaksi->select(
            'keuangan_ledger.kode_akun',
            'coa.jenis_akun',
            'nama_akun',
            'keuangan_ledger.tanggal',
            'keuangan_ledger.no_bukti',
            DB::raw('CONCAT_WS(" - ", bank.nama_bank, bank.no_rekening) AS sumber'),
            'keuangan_ledger.keterangan',
            DB::raw('IF(debet_kredit="K",jumlah,0) as jml_kredit'),
            DB::raw('IF(debet_kredit="D",jumlah,0) as jml_debet'),
            DB::raw('IF((coa.jenis_akun = "1" AND debet_kredit = "K") OR ((coa.jenis_akun = "1" OR coa.jenis_akun IS NULL) AND debet_kredit = "D"), 1, 2) as urutan')
        );
        $ledger_transaksi->whereBetween('keuangan_ledger.tanggal', [$start_date, $sampai]);
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $ledger_transaksi->whereBetween('keuangan_ledger.kode_akun', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $ledger_transaksi->join('coa', 'keuangan_ledger.kode_akun', '=', 'coa.kode_akun');
        $ledger_transaksi->join('bank', 'keuangan_ledger.kode_bank', '=', 'bank.kode_bank');
        $ledger_transaksi->orderBy('keuangan_ledger.kode_akun');
        $ledger_transaksi->orderBy('keuangan_ledger.tanggal');
        $ledger_transaksi->orderBy('keuangan_ledger.no_bukti');

        //Pembelian
        $pembelian = Detailpembelian::query();
        $pembelian->select(
            'pembelian_detail.kode_akun',
            'coa.jenis_akun',
            'nama_akun',
            'pembelian.tanggal',
            'pembelian.no_bukti',
            DB::raw("'PEMBELIAN' AS sumber"),
            DB::raw('IF(pembelian_detail.kode_transaksi="PNJ",pembelian_detail.keterangan_penjualan,CONCAT(pembelian_barang.nama_barang, " - ", COALESCE(pembelian_detail.keterangan, ""))) as keterangan'),
            DB::raw('IF(pembelian_detail.kode_transaksi="PNJ",pembelian_detail.jumlah * harga + penyesuaian,0) as jml_kredit'),
            DB::raw('IF(pembelian_detail.kode_transaksi="PMB",pembelian_detail.jumlah * harga + penyesuaian,0) as jml_debet'),
            DB::raw('IF(pembelian_detail.kode_transaksi="PMB",2,1) as urutan')
        );
        $pembelian->join('pembelian', 'pembelian_detail.no_bukti', '=', 'pembelian.no_bukti');
        $pembelian->join('pembelian_barang', 'pembelian_detail.kode_barang', '=', 'pembelian_barang.kode_barang');
        $pembelian->join('coa', 'pembelian_detail.kode_akun', '=', 'coa.kode_akun');
        $pembelian->whereBetween('pembelian.tanggal', [$start_date, $sampai]);
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $pembelian->whereBetween('pembelian_detail.kode_akun', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $pembelian->orderBy('pembelian_detail.kode_akun');
        $pembelian->orderBy('pembelian.tanggal');
        $pembelian->orderBy('pembelian.no_bukti');

        //JURNAL UMUM
        $jurnalumum = Jurnalumum::query();
        $jurnalumum->select(
            'accounting_jurnalumum.kode_akun',
            'coa.jenis_akun',
            'nama_akun',
            'accounting_jurnalumum.tanggal',
            'accounting_jurnalumum.kode_ju as no_bukti',
            DB::raw("'JURNAL UMUM' AS sumber"),
            'accounting_jurnalumum.keterangan',
            DB::raw('IF(accounting_jurnalumum.debet_kredit="K",accounting_jurnalumum.jumlah,0) as jml_kredit'),
            DB::raw('IF(accounting_jurnalumum.debet_kredit="D",accounting_jurnalumum.jumlah,0) as jml_debet'),
            DB::raw('IF(accounting_jurnalumum.debet_kredit="D",2,1) as urutan')
        );
        $jurnalumum->whereBetween('accounting_jurnalumum.tanggal', [$start_date, $sampai]);
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $jurnalumum->whereBetween('accounting_jurnalumum.kode_akun', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $jurnalumum->join('coa', 'accounting_jurnalumum.kode_akun', '=', 'coa.kode_akun');
        $jurnalumum->orderBy('accounting_jurnalumum.kode_akun');
        $jurnalumum->orderBy('accounting_jurnalumum.tanggal');
        $jurnalumum->orderBy('accounting_jurnalumum.kode_ju');

        //JURNAL Koreksi
        $jurnalkoreksi = Jurnalkoreksi::query();
        $jurnalkoreksi->select(
            'pembelian_jurnalkoreksi.kode_akun',
            'coa.jenis_akun',
            'nama_akun',
            'pembelian_jurnalkoreksi.tanggal',
            'pembelian_jurnalkoreksi.no_bukti',
            DB::raw("'JURNAL KOREKSI' AS sumber"),
            'pembelian_jurnalkoreksi.keterangan',
            DB::raw('IF(pembelian_jurnalkoreksi.debet_kredit="K",pembelian_jurnalkoreksi.jumlah*harga,0) as jml_kredit'),
            DB::raw('IF(pembelian_jurnalkoreksi.debet_kredit="D",pembelian_jurnalkoreksi.jumlah*harga,0) as jml_debet'),
            DB::raw('IF(pembelian_jurnalkoreksi.debet_kredit="D",2,1) as urutan')
        );
        $jurnalkoreksi->whereBetween('pembelian_jurnalkoreksi.tanggal', [$start_date, $sampai]);
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $jurnalkoreksi->whereBetween('pembelian_jurnalkoreksi.kode_akun', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $jurnalkoreksi->join('coa', 'pembelian_jurnalkoreksi.kode_akun', '=', 'coa.kode_akun');
        $jurnalkoreksi->orderBy('pembelian_jurnalkoreksi.kode_akun');
        $jurnalkoreksi->orderBy('pembelian_jurnalkoreksi.tanggal');
        $jurnalkoreksi->orderBy('pembelian_jurnalkoreksi.no_bukti');

        $coa_kas_kecil = Coa::where('kode_transaksi', 'KKL');
        $coa_piutangcabang = Coa::where('kode_transaksi', 'PCB');

        //Kas Kecil
        $kaskecil = Kaskecil::query();
        $kaskecil->select(
            'coa_kas_kecil.kode_akun',
            'coa_kas_kecil.jenis_akun',
            'nama_akun',
            'keuangan_kaskecil.tanggal',
            'keuangan_kaskecil.no_bukti',
            DB::raw("CONCAT('KAS KECIL ', keuangan_kaskecil.kode_cabang) AS sumber"),
            'keuangan_kaskecil.keterangan',
            DB::raw('IF(debet_kredit="D",jumlah,0) as jml_kredit'),
            DB::raw('IF(debet_kredit="K",jumlah,0) as jml_debet'),
            DB::raw('IF(debet_kredit="D",2,1) as urutan')
        );
        $kaskecil->leftJoinSub($coa_kas_kecil, 'coa_kas_kecil', function ($join) {
            $join->on('keuangan_kaskecil.kode_cabang', '=', 'coa_kas_kecil.kode_cabang_coa');
        });
        $kaskecil->where(function ($query) {
            $query->where('keuangan_kaskecil.keterangan', '!=', 'Penerimaan Kas Kecil')
                ->orWhere('keuangan_kaskecil.kode_cabang', '=', 'PST');
        });
        $kaskecil->whereBetween('keuangan_kaskecil.tanggal', [$start_date, $sampai]);
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $kaskecil->whereBetween('coa_kas_kecil.kode_akun', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $kaskecil->orderBy('coa_kas_kecil.kode_akun');
        $kaskecil->orderBy('keuangan_kaskecil.tanggal');
        $kaskecil->orderBy('keuangan_kaskecil.no_bukti');

        $kaskecil_transaksi = Kaskecil::query();
        $kaskecil_transaksi->select(
            'keuangan_kaskecil.kode_akun',
            'coa.jenis_akun',
            'nama_akun',
            'keuangan_kaskecil.tanggal',
            'keuangan_kaskecil.no_bukti',
            DB::raw("CONCAT('KAS KECIL ', keuangan_kaskecil.kode_cabang) AS sumber"),
            'keuangan_kaskecil.keterangan',
            DB::raw('IF(debet_kredit="K",jumlah,0) as jml_kredit'),
            DB::raw('IF(debet_kredit="D",jumlah,0) as jml_debet'),
            DB::raw('IF(debet_kredit="D",1,2) as urutan')
        );
        $kaskecil_transaksi->whereBetween('keuangan_kaskecil.tanggal', [$start_date, $sampai]);
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $kaskecil_transaksi->whereBetween('keuangan_kaskecil.kode_akun', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $kaskecil_transaksi->where('keuangan_kaskecil.kode_akun', '!=', '1-1104');
        $kaskecil_transaksi->where('keuangan_kaskecil.keterangan', '!=', 'Penerimaan Kas Kecil');
        $kaskecil_transaksi->join('coa', 'keuangan_kaskecil.kode_akun', '=', 'coa.kode_akun');
        $kaskecil_transaksi->orderBy('keuangan_kaskecil.kode_akun');
        $kaskecil_transaksi->orderBy('keuangan_kaskecil.tanggal');
        $kaskecil_transaksi->orderBy('keuangan_kaskecil.no_bukti');

        //Kas Bank Perantara
        $kasbankperantara = Kaskecil::query();
        $kasbankperantara->select(
            'keuangan_kaskecil.kode_akun',
            'coa.jenis_akun',
            'nama_akun',
            'keuangan_kaskecil.tanggal',
            'keuangan_kaskecil.no_bukti',
            DB::raw("CONCAT('KAS KECIL ', keuangan_kaskecil.kode_cabang) AS sumber"),
            'keuangan_kaskecil.keterangan',
            DB::raw('IF(debet_kredit="K",jumlah,0) as jml_kredit'),
            DB::raw('IF(debet_kredit="D",jumlah,0) as jml_debet'),
            DB::raw('IF(debet_kredit="D",1,2) as urutan')
        );
        $kasbankperantara->whereBetween('keuangan_kaskecil.tanggal', [$start_date, $sampai]);
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $kasbankperantara->whereBetween('keuangan_kaskecil.kode_akun', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $kasbankperantara->where('keuangan_kaskecil.kode_akun', '1-1104');
        $kasbankperantara->join('coa', 'keuangan_kaskecil.kode_akun', '=', 'coa.kode_akun');
        $kasbankperantara->orderBy('keuangan_kaskecil.kode_akun');
        $kasbankperantara->orderBy('keuangan_kaskecil.tanggal');
        $kasbankperantara->orderBy('keuangan_kaskecil.no_bukti');

        //Piutang dari Kas Besar Penjualan
        $piutangcabang = Historibayarpenjualan::query();
        $piutangcabang->select(
            'coa_piutangcabang.kode_akun',
            'coa_piutangcabang.jenis_akun',
            'nama_akun',
            'marketing_penjualan_historibayar.tanggal',
            'marketing_penjualan_historibayar.no_bukti',
            DB::raw("'KAS BESAR PENJUALAN' AS sumber"),
            DB::raw("CONCAT(marketing_penjualan_historibayar.no_faktur, ' - ', pelanggan.nama_pelanggan) as keterangan"),
            DB::raw('0 as jml_kredit'),
            'marketing_penjualan_historibayar.jumlah as jml_debet',
            DB::raw('1 as urutan')
        );
        $piutangcabang->join('marketing_penjualan', 'marketing_penjualan_historibayar.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $piutangcabang->leftJoin(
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
                WHERE id IN (SELECT MAX(id) as id FROM marketing_penjualan_movefaktur GROUP BY no_faktur) AND tanggal <= '$start_date'
                ) movefaktur ON ( marketing_penjualan.no_faktur = movefaktur.no_faktur)
            ) pindahfaktur"),
            function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'pindahfaktur.no_faktur');
            }
        );
        $piutangcabang->join('salesman', 'pindahfaktur.kode_salesman_baru', '=', 'salesman.kode_salesman');
        $piutangcabang->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $piutangcabang->leftJoinSub($coa_piutangcabang, 'coa_piutangcabang', function ($join) {
            $join->on('salesman.kode_cabang', '=', 'coa_piutangcabang.kode_cabang_coa');
        });
        $piutangcabang->whereBetween('marketing_penjualan_historibayar.tanggal', [$start_date, $sampai]);
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $piutangcabang->whereBetween('coa_piutangcabang.kode_akun', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $piutangcabang->where('marketing_penjualan_historibayar.voucher', 0);
        $piutangcabang->where('marketing_penjualan.status_batal', 0);
        $piutangcabang->where('marketing_penjualan.status_sampel', 0);
        $piutangcabang->orderBy('coa_piutangcabang.kode_akun');
        $piutangcabang->orderBy('marketing_penjualan_historibayar.tanggal');
        $piutangcabang->orderBy('marketing_penjualan_historibayar.no_bukti');

        //Penjualan Produk
        $penjualan_produk = Detailpenjualan::query();
        $penjualan_produk->select(
            'produk.kode_akun',
            'coa.jenis_akun',
            'nama_akun',
            'marketing_penjualan.tanggal',
            'marketing_penjualan.no_faktur',
            DB::raw("'PENJUALAN' AS sumber"),
            DB::raw("CONCAT(' Penjualan Produk ',produk_harga.kode_produk, ' - ', pelanggan.nama_pelanggan) as keterangan"),
            DB::raw('subtotal as jml_kredit'),
            DB::raw('0 as jml_debet'),
            DB::raw('1 as urutan')
        );
        $penjualan_produk->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga');
        $penjualan_produk->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk');
        $penjualan_produk->join('coa', 'produk.kode_akun', '=', 'coa.kode_akun');
        $penjualan_produk->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $penjualan_produk->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $penjualan_produk->whereBetween('marketing_penjualan.tanggal', [$start_date, $sampai]);
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $penjualan_produk->whereBetween('produk.kode_akun', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $penjualan_produk->where('marketing_penjualan.status_batal', 0);
        $penjualan_produk->where('marketing_penjualan.status_sampel', 0);
        $penjualan_produk->orderBy('marketing_penjualan.tanggal');
        $penjualan_produk->orderBy('marketing_penjualan.no_faktur');

        //Retur Penjualan
        $returpenjualan = Detailretur::query();
        $returpenjualan->select('marketing_retur.no_faktur', DB::raw('SUM(subtotal) as jml_retur'));
        $returpenjualan->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
        $returpenjualan->where('jenis_retur', 'PF');
        $returpenjualan->whereBetween('marketing_retur.tanggal', [$start_date, $sampai]);
        $returpenjualan->groupBy('marketing_retur.no_faktur');

        $detailpenjualan = Detailpenjualan::query();
        $detailpenjualan->select('marketing_penjualan.no_faktur', DB::raw('SUM(subtotal) as jml_bruto_penjualan'));
        $detailpenjualan->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $detailpenjualan->whereBetween('marketing_penjualan.tanggal', [$start_date, $sampai]);
        $detailpenjualan->where('status_batal', 0);
        $detailpenjualan->where('marketing_penjualan.status_sampel', 0);
        $detailpenjualan->groupBy('marketing_penjualan.no_faktur');

        $penjualannetto = Penjualan::query();
        $penjualannetto->select(
            'marketing_penjualan.kode_akun',
            'coa.jenis_akun',
            'nama_akun',
            'marketing_penjualan.tanggal',
            'marketing_penjualan.no_faktur as no_bukti',
            DB::raw("'PENJUALAN' AS sumber"),
            DB::raw("CONCAT(' Penjualan ',pelanggan.nama_pelanggan) as keterangan"),
            DB::raw('0 as jml_kredit'),
            DB::raw('(IFNULL(jml_bruto_penjualan,0) - IFNULL(potongan,0) - IFNULL(potongan_istimewa,0) - IFNULL(penyesuaian,0) - IFNULL(jml_retur,0) + IFNULL(marketing_penjualan.ppn,0)) as jml_debet'),
            DB::raw('1 as urutan')
        );
        $penjualannetto->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $penjualannetto->join('coa', 'marketing_penjualan.kode_akun', '=', 'coa.kode_akun');
        $penjualannetto->leftJoinSub($returpenjualan, 'returpenjualan', function ($join) {
            $join->on('marketing_penjualan.no_faktur', '=', 'returpenjualan.no_faktur');
        });
        $penjualannetto->leftJoinSub($detailpenjualan, 'detailpenjualan', function ($join) {
            $join->on('marketing_penjualan.no_faktur', '=', 'detailpenjualan.no_faktur');
        });
        $penjualannetto->where('marketing_penjualan.status_batal', 0);
        $penjualannetto->where('marketing_penjualan.status_sampel', 0);
        $penjualannetto->whereBetween('marketing_penjualan.tanggal', [$start_date, $sampai]);
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $penjualannetto->whereBetween('marketing_penjualan.kode_akun', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $penjualannetto->orderBy('marketing_penjualan.kode_akun');
        $penjualannetto->orderBy('marketing_penjualan.tanggal');

        //Kas Besar
        $kasbesarpiutangdagang = Historibayarpenjualan::query();
        $kasbesarpiutangdagang->select(
            'marketing_penjualan_historibayar.kode_akun',
            'coa.jenis_akun',
            'nama_akun',
            'marketing_penjualan_historibayar.tanggal',
            'marketing_penjualan_historibayar.no_bukti',
            DB::raw("'KAS BESAR PENJUALAN' AS sumber"),
            DB::raw("CONCAT(marketing_penjualan_historibayar.no_faktur, ' - ', pelanggan.nama_pelanggan) as keterangan"),
            'marketing_penjualan_historibayar.jumlah as jml_kredit',
            DB::raw('0 as jml_debet'),
            DB::raw('2 as urutan')
        );
        $kasbesarpiutangdagang->join('marketing_penjualan', 'marketing_penjualan_historibayar.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $kasbesarpiutangdagang->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $kasbesarpiutangdagang->join('coa', 'marketing_penjualan_historibayar.kode_akun', '=', 'coa.kode_akun');
        $kasbesarpiutangdagang->whereBetween('marketing_penjualan_historibayar.tanggal', [$start_date, $sampai]);
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $kasbesarpiutangdagang->whereBetween('marketing_penjualan_historibayar.kode_akun', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $kasbesarpiutangdagang->where('voucher', 0);
        $kasbesarpiutangdagang->where('marketing_penjualan.status_sampel', 0);
        $kasbesarpiutangdagang->orderBy('marketing_penjualan_historibayar.kode_akun');
        $kasbesarpiutangdagang->orderBy('marketing_penjualan_historibayar.tanggal');
        $kasbesarpiutangdagang->orderBy('marketing_penjualan_historibayar.no_bukti');

        //Retur Piutang Dagang
        $returpenjualanpiutangdagang = Detailretur::query();
        $returpenjualanpiutangdagang->select(
            'marketing_retur.kode_akun_piutang_dagang',
            'coa.jenis_akun',
            'nama_akun',
            'marketing_retur.tanggal',
            DB::raw("marketing_retur.no_retur as no_bukti"),
            DB::raw("'RETUR PENJUALAN' AS sumber"),
            DB::raw("CONCAT(marketing_retur.no_faktur, ' - ', pelanggan.nama_pelanggan) as keterangan"),
            DB::raw('SUM(marketing_retur_detail.subtotal) as jml_kredit'),
            DB::raw('0 as jml_debet'),
            DB::raw('2 as urutan')
        );
        $returpenjualanpiutangdagang->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
        $returpenjualanpiutangdagang->join('coa', 'marketing_retur.kode_akun_piutang_dagang', '=', 'coa.kode_akun');
        $returpenjualanpiutangdagang->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $returpenjualanpiutangdagang->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $returpenjualanpiutangdagang->where('jenis_retur', 'PF');
        $returpenjualanpiutangdagang->whereBetween('marketing_retur.tanggal', [$start_date, $sampai]);
        $returpenjualanpiutangdagang->where('marketing_penjualan.status_batal', 0);
        $returpenjualanpiutangdagang->where('marketing_penjualan.status_sampel', 0);
        $returpenjualanpiutangdagang->where('marketing_penjualan.tanggal', '<', $start_date);
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $returpenjualanpiutangdagang->whereBetween('marketing_retur.kode_akun_piutang_dagang', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $returpenjualanpiutangdagang->groupBy('marketing_retur.kode_akun_piutang_dagang', 'coa.jenis_akun', 'nama_akun', 'marketing_retur.tanggal', 'marketing_retur.no_retur', 'marketing_retur.no_faktur', 'pelanggan.nama_pelanggan');
        $returpenjualanpiutangdagang->orderBy('marketing_retur.tanggal');
        $returpenjualanpiutangdagang->orderBy('marketing_retur.no_retur');

        $retur_penjualan = Detailretur::query();
        $retur_penjualan->select(
            'marketing_retur.kode_akun',
            'coa.jenis_akun',
            'nama_akun',
            'marketing_retur.tanggal',
            DB::raw("marketing_retur.no_retur as no_bukti"),
            DB::raw("'RETUR PENJUALAN' AS sumber"),
            DB::raw("CONCAT(marketing_retur.no_faktur, ' - ', pelanggan.nama_pelanggan) as keterangan"),
            DB::raw('0 as jml_kredit'),
            'marketing_retur_detail.subtotal as jml_debet',
            DB::raw('1 as urutan')
        );
        $retur_penjualan->join('marketing_retur', 'marketing_retur_detail.no_retur', '=', 'marketing_retur.no_retur');
        $retur_penjualan->join('coa', 'marketing_retur.kode_akun', '=', 'coa.kode_akun');
        $retur_penjualan->join('marketing_penjualan', 'marketing_retur.no_faktur', '=', 'marketing_penjualan.no_faktur');
        $retur_penjualan->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $retur_penjualan->whereBetween('marketing_retur.tanggal', [$dari, $sampai]);
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $retur_penjualan->whereBetween('marketing_retur.kode_akun', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $retur_penjualan->where('marketing_retur.jenis_retur', 'PF');
        $retur_penjualan->where('marketing_penjualan.status_sampel', 0);
        $retur_penjualan->orderBy('marketing_retur.tanggal');
        $retur_penjualan->orderBy('marketing_retur.no_retur');

        $potongan_penjualan = Penjualan::query();
        $potongan_penjualan->select(
            'marketing_penjualan.kode_akun_potongan',
            'coa.jenis_akun',
            'nama_akun',
            'marketing_penjualan.tanggal',
            'marketing_penjualan.no_faktur as no_bukti',
            DB::raw("'PENJUALAN' AS sumber"),
            DB::raw("CONCAT(' Penjualan ',marketing_penjualan.no_faktur, ' - ', pelanggan.nama_pelanggan) as keterangan"),
            DB::raw('0 as jml_kredit'),
            DB::raw('IFNULL(potongan,0) + IFNULL(potongan_istimewa,0) as jml_debet'),
            DB::raw('1 as urutan')
        );
        $potongan_penjualan->join('coa', 'marketing_penjualan.kode_akun_potongan', '=', 'coa.kode_akun');
        $potongan_penjualan->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $potongan_penjualan->whereBetween('marketing_penjualan.tanggal', [$dari, $sampai]);
        $potongan_penjualan->where('marketing_penjualan.status_batal', 0);
        $potongan_penjualan->where('marketing_penjualan.status_sampel', 0);
        $potongan_penjualan->orderBy('marketing_penjualan.tanggal');
        $potongan_penjualan->orderBy('marketing_penjualan.no_faktur');
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $potongan_penjualan->whereBetween('marketing_penjualan.kode_akun_potongan', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $potongan_penjualan->orderBy('marketing_penjualan.tanggal');
        $potongan_penjualan->orderBy('marketing_penjualan.no_faktur');

        $penyesuaian_penjualan = Penjualan::query();
        $penyesuaian_penjualan->select(
            'marketing_penjualan.kode_akun_penyesuaian',
            'coa.jenis_akun',
            'nama_akun',
            'marketing_penjualan.tanggal',
            'marketing_penjualan.no_faktur as no_bukti',
            DB::raw("'PENJUALAN' AS sumber"),
            DB::raw("CONCAT(' Penjualan ',marketing_penjualan.no_faktur, ' - ', pelanggan.nama_pelanggan) as keterangan"),
            DB::raw('0 as jml_kredit'),
            DB::raw('IFNULL(penyesuaian,0) as jml_debet'),
            DB::raw('1 as urutan')
        );
        $penyesuaian_penjualan->join('coa', 'marketing_penjualan.kode_akun_penyesuaian', '=', 'coa.kode_akun');
        $penyesuaian_penjualan->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan');
        $penyesuaian_penjualan->whereBetween('marketing_penjualan.tanggal', [$dari, $sampai]);
        $penyesuaian_penjualan->where('marketing_penjualan.status_batal', 0);
        $penyesuaian_penjualan->where('marketing_penjualan.status_sampel', 0);
        $penyesuaian_penjualan->orderBy('marketing_penjualan.tanggal');
        $penyesuaian_penjualan->orderBy('marketing_penjualan.no_faktur');
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $penyesuaian_penjualan->whereBetween('marketing_penjualan.kode_akun_penyesuaian', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $penyesuaian_penjualan->orderBy('marketing_penjualan.tanggal');
        $penyesuaian_penjualan->orderBy('marketing_penjualan.no_faktur');

        $hutangdagangdanlainnya = Pembelian::query();
        $hutangdagangdanlainnya->select(
            'pembelian.kode_akun',
            'coa.jenis_akun',
            'nama_akun',
            'pembelian.tanggal',
            'pembelian.no_bukti',
            DB::raw("'PEMBELIAN' AS sumber"),
            DB::raw("CONCAT(' Pembelian ',pembelian.no_bukti, ' - ', supplier.nama_supplier) as keterangan"),
            DB::raw('detailpembelian.subtotal as jml_kredit'),
            DB::raw('0 as jml_debet'),
            DB::raw('1 as urutan')
        );
        $hutangdagangdanlainnya->join('supplier', 'pembelian.kode_supplier', '=', 'supplier.kode_supplier');
        $hutangdagangdanlainnya->join('coa', 'pembelian.kode_akun', '=', 'coa.kode_akun');
        $hutangdagangdanlainnya->leftJoin(
            DB::raw('(
                SELECT no_bukti, SUM( IF ( kode_transaksi = "PMB", ( ( jumlah * harga ) + penyesuaian ), 0 ) ) - SUM( IF ( kode_transaksi = "PNJ", ( jumlah * harga ), 0 ) ) as subtotal
                FROM pembelian_detail
                GROUP BY no_bukti
            ) detailpembelian'),
            function ($join) {
                $join->on('pembelian.no_bukti', '=', 'detailpembelian.no_bukti');
            }
        );
        $hutangdagangdanlainnya->whereBetween('pembelian.tanggal', [$dari, $sampai]);
        if (!empty($kode_akun_dari) && !empty($kode_akun_sampai)) {
            $hutangdagangdanlainnya->whereBetween('pembelian.kode_akun', [$kode_akun_dari, $kode_akun_sampai]);
        }
        $hutangdagangdanlainnya->orderBy('pembelian.tanggal');
        $hutangdagangdanlainnya->orderBy('pembelian.no_bukti');
        $hutangdagangdanlainnya->orderBy('urutan');

        return $ledger->unionAll($saldoawal)
            ->unionAll($kaskecil)
            ->unionAll($kaskecil_transaksi)
            ->unionAll($kasbankperantara)
            ->unionAll($ledger_transaksi)
            ->unionAll($piutangcabang)
            ->unionAll($pembelian)
            ->unionAll($jurnalumum)
            ->unionAll($jurnalkoreksi)
            ->unionAll($penjualan_produk)
            ->unionAll($penjualannetto)
            ->unionAll($kasbesarpiutangdagang)
            ->unionAll($returpenjualanpiutangdagang)
            ->unionAll($retur_penjualan)
            ->unionAll($potongan_penjualan)
            ->unionAll($penyesuaian_penjualan)
            ->unionAll($hutangdagangdanlainnya);
    }

    public function getbukubesarbyakun(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(120);

        $dari = $request->dari;
        $sampai = $request->sampai;
        $kode_akun = $request->kode_akun;

        if (empty($kode_akun)) {
            return response()->json(['status' => false, 'has_data' => false, 'html' => '']);
        }

        $union_data = $this->buildBukubesarUnionQuery($dari, $sampai, $kode_akun, $kode_akun);
        $bukubesar = DB::query()->fromSub($union_data, 'bukubesar')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('kode_akun')->orderBy('tanggal')->orderBy('urutan')->orderBy('no_bukti')->get();

        if ($bukubesar->isEmpty()) {
            return response()->json([
                'status' => true,
                'has_data' => false,
                'html' => ''
            ]);
        }

        $html = view('accounting.laporan.lk.bukubesar_row_akun', [
            'bukubesar' => $bukubesar,
            'dari' => $dari,
            'sampai' => $sampai
        ])->render();

        return response()->json([
            'status' => true,
            'has_data' => true,
            'html' => $html
        ]);
    }

    public function cetakbukubesar(Request $request)
    {
        ini_set('memory_limit', '1024M');
        set_time_limit(300);

        if($request->formatlaporan==4){
            return $this->cetakneracaperbandingan($request);
        } else if($request->formatlaporan==5){
            return $this->cetaklabarugiperbandingan($request);
        } else if($request->formatlaporan==6){
            return $this->cetakanalisarasio($request);
        }
        if (in_array($request->formatlaporan, ['2', '3', '4', '5']) && !Auth::user()->hasRole(['super admin', 'direktur', 'gm administrasi'])) {
            abort(403, 'Anda tidak memiliki akses untuk mencetak laporan ini.');
        }

        $user = Auth::user();
        $userName = $user->name ?? 'Unknown User';
        $userEmail = $user->email ?? 'No Email';
        $tanggalAkses = date('d-m-Y H:i:s');

        $kategoriLaporan = 'BUKU BESAR';
        if ($request->formatlaporan == 2) {
            $kategoriLaporan = 'NERACA';
        } elseif ($request->formatlaporan == 3) {
            $kategoriLaporan = 'LABA RUGI';
        } elseif ($request->formatlaporan == 4) {
            $kategoriLaporan = 'NERACA PERBANDINGAN';
        } elseif ($request->formatlaporan == 5) {
            $kategoriLaporan = 'LABA RUGI PERBANDINGAN';
        }

        $bulan = !empty($request->dari) ? date('m', strtotime($request->dari)) : '';
        $tahun = !empty($request->dari) ? date('Y', strtotime($request->dari)) : '';

        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;

        if ($request->formatlaporan == '1') {
            if (isset($_POST['exportButton'])) {
                header("Content-type: application/vnd-ms-excel");
                header("Content-Disposition: attachment; filename=Buku Besar.xls");
            }

            if ($request->jenis_laporan == '2') {
                $union_data = $this->buildBukubesarUnionQuery($request->dari, $request->sampai, $request->kode_akun_dari, $request->kode_akun_sampai);
                $mutasi_subquery = DB::query()->fromSub($union_data, 'mutasi')
                    ->where('tanggal', '>=', $tahun . '-' . $bulan . '-01')
                    ->where('tanggal', '<', $request->dari);

                $mutasiakun = $mutasi_subquery
                    ->selectRaw('kode_akun, SUM(jml_debet) as total_debet, SUM(jml_kredit) as total_kredit')
                    ->groupBy('kode_akun')
                    ->get()->toArray();
                $data['mutasiakunCollection'] = collect($mutasiakun);
                $data['bukubesar'] = DB::query()->fromSub($union_data, 'bukubesar')
                    ->whereBetween('tanggal', [$request->dari, $request->sampai])
                    ->orderBy('kode_akun')->orderBy('tanggal')->orderBy('urutan')->orderBy('no_bukti')->get();

                return view('accounting.laporan.lk.bukubesar_rekap_cetak', $data);
            }

            // Jika format Detail & Semua Akun (kode_akun_dari & kode_akun_sampai kosong) & Bukan Export Excel -> Lazy Load bertahap
            if (empty($request->kode_akun_dari) && empty($request->kode_akun_sampai) && !isset($_POST['exportButton'])) {
                $data['is_lazyload'] = true;
                $data['daftar_akun'] = Coa::whereNotIn('kode_akun', ['0-0000', '1'])
                    ->orderBy('kode_akun')
                    ->get(['kode_akun', 'nama_akun']);
                return view('accounting.laporan.lk.bukubesar_cetak', $data);
            }

            // Normal / Akun Tertentu / Export Excel
            $union_data = $this->buildBukubesarUnionQuery($request->dari, $request->sampai, $request->kode_akun_dari, $request->kode_akun_sampai);
            $bukubesar = DB::query()->fromSub($union_data, 'bukubesar')
                ->whereBetween('tanggal', [$request->dari, $request->sampai])
                ->orderBy('kode_akun')->orderBy('tanggal')->orderBy('urutan')->orderBy('no_bukti')->get();

            $data['bukubesar'] = $bukubesar;
            $data['is_lazyload'] = false;
            return view('accounting.laporan.lk.bukubesar_cetak', $data);
        } else if ($request->formatlaporan == '2' || $request->formatlaporan == '4' || $request->formatlaporan == '3' || $request->formatlaporan == '5') {
            $union_data = $this->buildBukubesarUnionQuery($request->dari, $request->sampai, $request->kode_akun_dari, $request->kode_akun_sampai);



            //Labarugi
            $kode_laba_rugi = array('4,5,6,7,8,9');
            $akun_jangan_ditampilkan = ['0-0000', '1', '2'];
            // Ambil hasil union sebagai subquery, lalu lakukan SUM group by kode_akun

            $rekapakunlabarugi = DB::query()->fromSub($union_data, 'rekap')
                ->selectRaw('kode_akun, nama_akun,
                    SUM(IF(jenis_akun = 1, jml_kredit - jml_debet, jml_debet - jml_kredit)) as saldo_akhir')
                ->whereRaw('LEFT(kode_akun,1) IN (' . implode(',', $kode_laba_rugi) . ')')
                ->groupBy('kode_akun', 'nama_akun')
                ->orderBy('kode_akun');

            $labarugi = Coa::leftJoinSub($rekapakunlabarugi, 'rekapakun', function ($join) {
                $join->on('coa.kode_akun', '=', 'rekapakun.kode_akun');
            })
                ->select('coa.kode_akun', 'coa.nama_akun', 'coa.level', 'coa.sub_akun', 'rekapakun.saldo_akhir')
                ->whereRaw('LEFT(coa.kode_akun,1) IN (' . implode(',', $kode_laba_rugi) . ')')
                ->whereNotIn('coa.kode_akun', $akun_jangan_ditampilkan)
                ->where(function ($query) {
                    // Hanya tampilkan saldo_akhir yang tidak null,
                    // atau jika null hanya untuk level 0 dan 1
                    $query->whereNotNull('rekapakun.saldo_akhir')
                        ->orWhere(function ($q) {
                            $q->whereNull('rekapakun.saldo_akhir')
                                ->whereIn('coa.level', [0, 1, 2]);
                        });
                })
                ->get();
            $kode_akun_pendapatan = 4;
            $kode_akun_pokok_penjualan = 5;
            $kode_akun_pendapatanlain = 8;
            $kode_akun_biayalain = 9;

            $kode_akun_biaya_penjualan = '6-1';
            $kode_akun_biaya_adm = '6-2';

            $subtotal_akun_pendapatan = 0;
            $subtotal_akun_pokok_penjualan = 0;
            $subtotal_akun_pendapatanlain = 0;
            $subtotal_akun_biayalain = 0;
            $subtotal_akun_biaya_penjualan = 0;
            $subtotal_akun_biaya_adm = 0;
            foreach ($labarugi as $index => $d) {

                $kode_akun_minus = [
                    '4-2101',
                    '4-2201',
                    '4-2202',
                    '5-1202',
                    '5-3200',
                    '5-3400',
                    '5-3800',
                    '5-1203',
                ];
                // Hitung indentasi berdasarkan level (misal: 20px per level)
                // $indent = ($d->level ?? 0) * 20;
                if (in_array($d->kode_akun, $kode_akun_minus)) {
                    $saldo_akhir = $d->saldo_akhir * -1;
                    $test = 'minus';
                } else {
                    $saldo_akhir = $d->saldo_akhir;
                    $test = 'plus';
                }



                if (substr($d->kode_akun, 0, 1) == $kode_akun_pendapatan) {
                    $subtotal_akun_pendapatan += $saldo_akhir;
                }

                if (substr($d->kode_akun, 0, 1) == $kode_akun_pokok_penjualan || substr($d->kode_akun, 0, 3) == '6-1') {
                    $subtotal_akun_pokok_penjualan += $saldo_akhir;
                }

                if (substr($d->kode_akun, 0, 1) == $kode_akun_pendapatanlain) {
                    $subtotal_akun_pendapatanlain += $saldo_akhir;
                }

                if (substr($d->kode_akun, 0, 1) == $kode_akun_biayalain) {
                    $subtotal_akun_biayalain += $saldo_akhir;
                }

                if (substr($d->kode_akun, 0, 3) == $kode_akun_biaya_adm) {
                    $subtotal_akun_biaya_adm += $saldo_akhir;
                }
            }

            $gross_profit = $subtotal_akun_pendapatan - $subtotal_akun_pokok_penjualan;
            $biaya_operasional = $subtotal_akun_biaya_adm;
            $operating_profit = $gross_profit - $biaya_operasional;
            $net_profit_loss = $operating_profit + $subtotal_akun_pendapatanlain - $subtotal_akun_biayalain;
            // echo "Pendapatan: " . $subtotal_akun_pendapatan . "<br>";
            // echo "Pokok Penjualan: " . $subtotal_akun_pokok_penjualan . "<br>";
            // echo "Gross Profit: " . $gross_profit . "<br>";
            // echo "Biaya Operasional: " . $biaya_operasional . "<br>";
            // echo "Operating Profit: " . $operating_profit . "<br>";
            // echo "Pendapatan Lain: " . $subtotal_akun_pendapatanlain . "<br>";
            // echo "Biaya Lain: " . $subtotal_akun_biayalain . "<br>";
            // echo "Net Profit Loss: " . $net_profit_loss . "<br>";
            // die;

            $data['net_profit_loss'] = $net_profit_loss;
            //Neraca
            $neraca = array('1,2,3');
            $akun_jangan_ditampilkan = ['0-0000', '1', '2'];
            // Ambil hasil union sebagai subquery, lalu lakukan SUM group by kode_akun

            $rekapakun = DB::query()->fromSub($union_data, 'rekap')
                ->selectRaw('kode_akun, nama_akun,
                    SUM(IF(jenis_akun = 1, jml_kredit - jml_debet, jml_debet - jml_kredit)) as saldo_akhir')
                ->whereRaw('LEFT(kode_akun,1) IN (' . implode(',', $neraca) . ')')
                ->groupBy('kode_akun', 'nama_akun')
                ->orderBy('kode_akun');

            $data['neraca'] = Coa::leftJoinSub($rekapakun, 'rekapakun', function ($join) {
                $join->on('coa.kode_akun', '=', 'rekapakun.kode_akun');
            })
                ->select('coa.kode_akun', 'coa.nama_akun', 'coa.level', 'coa.sub_akun', 'rekapakun.saldo_akhir')
                ->whereRaw('LEFT(coa.kode_akun,1) IN (' . implode(',', $neraca) . ')')
                ->whereNotIn('coa.kode_akun', $akun_jangan_ditampilkan)
                ->where(function ($query) {
                    // Hanya tampilkan saldo_akhir yang tidak null,
                    // atau jika null hanya untuk level 0 dan 1
                    $query->whereNotNull('rekapakun.saldo_akhir')
                        ->orWhere(function ($q) {
                            $q->whereNull('rekapakun.saldo_akhir')
                                ->whereIn('coa.level', [0, 1, 2]);
                        });
                })
                ->get();




            $data['labarugi'] = $labarugi;
            if ($request->formatlaporan == '3' || $request->formatlaporan == '5') {
                if (isset($_POST['exportButton'])) {
                    header("Content-type: application/vnd-ms-excel");
                    header("Content-Disposition: attachment; filename=Laba Rugi.xls");
                }
                if ($request->formatcetak == '1') {
                    return view('accounting.laporan.lk.labarugi_cetak_export', $data);
                }
                return view('accounting.laporan.lk.labarugi_cetak', $data);
            }

            if (isset($_POST['exportButton'])) {
                header("Content-type: application/vnd-ms-excel");
                // Mendefinisikan nama file ekspor "-SahabatEkspor.xls"
                header("Content-Disposition: attachment; filename=Neraca.xls");
            }
            if ($request->formatcetak == '1') {
                return view('accounting.laporan.lk.neraca_cetak_export', $data);
            }
            return view('accounting.laporan.lk.neraca_cetak', $data);

        } 
    }

    public function updatestatuspajakjurnalumum(Request $request)
    {
        $request->validate([
            'kode_ju' => 'required',
            'status_pajak' => 'required|in:0,1'
        ]);

        try {
            // Cari data jurnal umum dari kode_ju
            $jurnalumum = Jurnalumum::findOrFail($request->kode_ju);
            //dd($jurnalumum->kode_peruntukan);
            // Ambil base URL dari .env
            $baseUrl = config('services.sync_api.base_url');

            if (empty($baseUrl)) {
                return response()->json([
                    'success' => false,
                    'message' => 'SYNC_API_BASE_URL tidak di-set di konfigurasi'
                ], 500);
            }

            // Pastikan base URL tidak ada trailing slash
            $baseUrl = rtrim($baseUrl, '/');

            // Jika status_pajak = 1 (dicentang), kirim data ke API external terlebih dahulu
            if ($request->status_pajak == 1) {
                //dd($jurnalumum->kode_pruntukan);
                // Siapkan data sesuai format API (sesuai dokumentasi)
                $data = [
                    'kode_ju' => $jurnalumum->kode_ju,
                    'tanggal' => $jurnalumum->tanggal,
                    'keterangan' => $jurnalumum->keterangan,
                    'jumlah' => $jurnalumum->jumlah,
                    'debet_kredit' => $jurnalumum->debet_kredit,
                    'kode_akun' => $jurnalumum->kode_akun,
                    'kode_dept' => $jurnalumum->kode_dept,
                    'kode_peruntukan' => $jurnalumum->kode_peruntukan ?? '',
                    'id_user' => $jurnalumum->id_user,
                    'kode_cabang' => $jurnalumum->kode_cabang ?? ''
                ];

                //dd($jurnalumum->kode_peruntukan);
                //dd($data);
                // Kirim data ke API dengan timeout 30 detik
                $response = Http::timeout(30)->post($baseUrl . '/jurnalumum', $data);
                //dd($response->json());
                // Cek response dari API
                if (!$response->successful()) {
                    $errorMessage = 'Gagal sync ke API';

                    if ($response->status() == 422) {
                        $errors = $response->json('errors');
                        if ($errors) {
                            $errorMessage .= ': ' . json_encode($errors);
                        } else {
                            $errorMessage .= ': ' . $response->json('message');
                            if ($response->json('error')) {
                                $errorMessage .= ' | Detail: ' . $response->json('error');
                            }
                            if ($response->json('sql_error')) {
                                $errorMessage .= ' | SQL: ' . $response->json('sql_error');
                            }
                        }
                    } else {
                        $errorMessage .= ' (Status: ' . $response->status() . ')';
                        if ($response->json('message')) {
                            $errorMessage .= ' - ' . $response->json('message');
                        }
                        if ($response->json('error')) {
                            $errorMessage .= ' | Detail: ' . $response->json('error');
                        }
                    }

                    // Log error untuk debugging
                    Log::error("Sync jurnal umum gagal: {$jurnalumum->kode_ju}", [
                        'status' => $response->status(),
                        'response' => $response->json()
                    ]);

                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage
                    ], 422);
                }

                // Log success
                Log::info("Sync jurnal umum berhasil: {$jurnalumum->kode_ju}");
            }
            // Jika status_pajak = 0 (uncheck), hapus data dari API external
            elseif ($request->status_pajak == 0 && $jurnalumum->status_pajak == 1) {
                // Hapus data dari API
                $response = Http::timeout(30)->delete($baseUrl . '/jurnalumum', [
                    'kode_ju' => $jurnalumum->kode_ju
                ]);

                // Cek response dari API
                if (!$response->successful()) {
                    $errorMessage = 'Gagal hapus dari API';

                    if ($response->status() == 404) {
                        // Jika data tidak ditemukan di API, tetap lanjutkan update status_pajak
                        Log::warning("Jurnal umum tidak ditemukan di API saat delete: {$jurnalumum->kode_ju}");
                    } else {
                        $errorMessage .= ' (Status: ' . $response->status() . ')';
                        if ($response->json('message')) {
                            $errorMessage .= ' - ' . $response->json('message');
                        }

                        // Log error untuk debugging
                        Log::error("Delete jurnal umum dari API gagal: {$jurnalumum->kode_ju}", [
                            'status' => $response->status(),
                            'response' => $response->json()
                        ]);

                        return response()->json([
                            'success' => false,
                            'message' => $errorMessage
                        ], 422);
                    }
                } else {
                    Log::info("Delete jurnal umum dari API berhasil: {$jurnalumum->kode_ju}");
                }
            }

            // Jika sampai sini berarti sync/delete berhasil, update status_pajak
            $jurnalumum->status_pajak = $request->status_pajak;
            $jurnalumum->save();

            $message = 'Status pajak jurnal umum berhasil diupdate';
            if ($request->status_pajak == 1) {
                $message = 'Status pajak jurnal umum berhasil diupdate dan data berhasil di-sync ke API';
            } elseif ($request->status_pajak == 0) {
                $message = 'Status pajak jurnal umum berhasil diupdate dan data berhasil dihapus dari API';
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'status_pajak' => $jurnalumum->status_pajak
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error("Jurnal umum tidak ditemukan: {$request->kode_ju}");
            return response()->json([
                'success' => false,
                'message' => 'Data jurnal umum tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            Log::error("Error updatestatuspajakjurnalumum: {$request->kode_ju}", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate status pajak jurnal umum: ' . $e->getMessage()
            ], 500);
        }
    }
    

    public function syncAllPajakJurnalUmum(Request $request) {
        $user = User::findOrFail(auth()->user()->id);
        $roles_access_all_cabang = config('global.roles_access_all_cabang');

        $query = Jurnalumum::query();
        $query->join('coa', 'accounting_jurnalumum.kode_akun', '=', 'coa.kode_akun');
        $query->whereBetween('tanggal', [$request->dari, $request->sampai]);

        if ($user->hasRole('general affair') || $user->hasRole('manager general affair')) {
            $query->where('kode_dept', 'GAF');
        }

        // Hanya yang status_pajak = 1 (sudah dicentang/aktif)
        $query->where('status_pajak', 1);

        $jurnalumumList = $query->get();

        $baseUrl = config('services.sync_api.base_url');
        if (empty($baseUrl)) {
            return response()->json([
                'success' => false,
                'message' => 'SYNC_API_BASE_URL belum dikonfigurasi di .env'
            ], 500);
        }

        $successCount = 0;
        $failedCount = 0;
        $batchData = [];

        foreach ($jurnalumumList as $ju) {
            $kode_cabang = $ju->kode_cabang;
             if(empty($kode_cabang)){
                 $kode_cabang = 'PST'; 
             }
             
            $data = [
                'kode_ju' => $ju->kode_ju,
                'tanggal' => $ju->tanggal,
                'keterangan' => $ju->keterangan,
                'jumlah' => $ju->jumlah,
                'debet_kredit' => $ju->debet_kredit,
                'kode_akun' => $ju->kode_akun,
                'kode_dept' => $ju->kode_dept,
                'kode_peruntukan' => $ju->kode_peruntukan,
                'kode_cabang' => $kode_cabang,
                'id_user' => $user->id 
            ];
            $batchData[] = $data;
        }

        if (empty($batchData)) {
             return response()->json([
                'success' => true,
                'message' => 'Tidak ada data jurnal umum (status pajak aktif) yang perlu disync.'
            ]);
        }


        // Process Batches (Chunk data to avoid payload too large)
        $chunks = array_chunk($batchData, 50);
        $errors = [];

        foreach ($chunks as $chunk) {
            try {
                // Use the new Batch Endpoint
                $response = Http::timeout(60)->post($baseUrl . '/jurnalumum/batch', ['data' => $chunk]);

                if ($response->successful()) {
                    $result = $response->json();
                    $successCount += $result['summary']['success'] ?? 0;
                    $failedCount += $result['summary']['failed'] ?? 0;

                    if (isset($result['results'])) {
                        foreach ($result['results'] as $res) {
                            if (isset($res['status']) && $res['status'] === 'failed') {
                                $errors[] = "{$res['kode_ju']}: " . ($res['message'] ?? 'Unknown error');
                            }
                        }
                    }

                } else {
                     // Jika batch request gagal total (misal 500), anggap semua failed
                     $failedCount += count($chunk);
                     $errorMsg = $response->json('message') ?? $response->body();
                     $errors[] = "Batch Request Failed (Status {$response->status()}): {$errorMsg}";
                     Log::error('Batch sync jurnal umum failed', ['status' => $response->status(), 'response' => $response->body()]);
                }
            } catch (\Exception $e) {
                // Handle exception
                $failedCount += count($chunk);
                $errors[] = "Exception: " . $e->getMessage();
                 Log::error('Batch sync jurnal umum exception', ['error' => $e->getMessage()]);
            }
        }

        $message = "Sync selesai. Sukses: {$successCount}, Gagal: {$failedCount}";
        
        if (!empty($errors)) {
            $message .= "\n\nDetail Error:\n" . implode("\n", array_slice($errors, 0, 10));
            if (count($errors) > 10) {
                $message .= "\n...dan " . (count($errors) - 10) . " error lainnya.";
            }
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    public function lockNeraca(Request $request)
    {
        $request->validate([
            'dari' => 'required|date',
            'sampai' => 'required|date',
            'details' => 'required|array',
            'details.*.kode_akun' => 'required',
            'details.*.jumlah' => 'required'
        ]);

        $dari = $request->dari;
        $bulan = date('m', strtotime($dari));
        $tahun = date('Y', strtotime($dari));
        $kategori = 'NC';
        $kode_lk = 'LK' . $kategori . $bulan . $tahun;

        try {
            DB::beginTransaction();

            $user_id = Auth::user()->id;

            // Simpan atau update Header Laporan Keuangan
            \App\Models\LaporanKeuangan::updateOrCreate(
                ['kode_lk' => $kode_lk],
                [
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'kategori' => $kategori,
                    'user_id' => $user_id,
                    'updated_at' => now()
                ]
            );

            // Hapus detail sebelumnya untuk kode_lk ini agar tidak duplikat/conflict
            \App\Models\LaporanKeuanganDetail::where('kode_lk', $kode_lk)->delete();

            // Insert detail baru
            $details = [];
            foreach ($request->details as $item) {
                // Skip jika jumlah 0
                if ($item['jumlah'] == 0) {
                    continue;
                }

                $details[] = [
                    'kode_lk' => $kode_lk,
                    'kode_akun' => $item['kode_akun'],
                    'jumlah' => $item['jumlah'],
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }

            if (!empty($details)) {
                \App\Models\LaporanKeuanganDetail::insert($details);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Laporan Neraca Berhasil Dikunci!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal Mengunci Laporan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function lockLabaRugi(Request $request)
    {
        $request->validate([
            'dari' => 'required|date',
            'sampai' => 'required|date',
            'details' => 'required|array',
            'details.*.kode_akun' => 'required',
            'details.*.jumlah' => 'required'
        ]);

        $dari = $request->dari;
        $bulan = date('m', strtotime($dari));
        $tahun = date('Y', strtotime($dari));
        $kategori = 'LB'; // Laba Rugi
        $kode_lk = 'LK' . $kategori . $bulan . $tahun;

        try {
            DB::beginTransaction();

            $user_id = Auth::user()->id;

            // Simpan atau update Header Laporan Keuangan
            \App\Models\LaporanKeuangan::updateOrCreate(
                ['kode_lk' => $kode_lk],
                [
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'kategori' => $kategori,
                    'user_id' => $user_id,
                    'updated_at' => now()
                ]
            );

            // Hapus detail sebelumnya
            \App\Models\LaporanKeuanganDetail::where('kode_lk', $kode_lk)->delete();

            // Insert detail baru
            $details = [];
            foreach ($request->details as $item) {
                // Skip jika jumlah 0
                if ($item['jumlah'] == 0) {
                    continue;
                }

                $details[] = [
                    'kode_lk' => $kode_lk,
                    'kode_akun' => $item['kode_akun'],
                    'jumlah' => $item['jumlah'],
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }

            if (!empty($details)) {
                \App\Models\LaporanKeuanganDetail::insert($details);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Laporan Laba Rugi Berhasil Dikunci!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal Mengunci Laporan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function syncallcostratio(Request $request)
    {
        $dari = $request->dari;
        $sampai = $request->sampai;
        $kode_cabang = $request->kode_cabang;
        $kode_cr_list = $request->kode_cr;

        $query = Costratio::query();
        $query->select(
            'accounting_costratio.kode_cr',
            'keuangan_kaskecil_costratio.id as id_kaskecil',
            'keuangan_ledger_costratio.no_bukti as no_bukti_ledger',
            'accounting_jurnalumum_costratio.kode_ju as kode_ju_jurnalumum'
        );
        $query->leftJoin('keuangan_kaskecil_costratio', 'accounting_costratio.kode_cr', '=', 'keuangan_kaskecil_costratio.kode_cr');
        $query->leftJoin('keuangan_ledger_costratio', 'accounting_costratio.kode_cr', '=', 'keuangan_ledger_costratio.kode_cr');
        $query->leftJoin('accounting_jurnalumum_costratio', 'accounting_costratio.kode_cr', '=', 'accounting_jurnalumum_costratio.kode_cr');

        $query->whereBetween('accounting_costratio.tanggal', [$dari, $sampai]);
        if (!empty($kode_cabang)) {
            $query->where('accounting_costratio.kode_cabang', $kode_cabang);
        }

        if (!empty($kode_cr_list)) {
            $query->whereIn('accounting_costratio.kode_cr', $kode_cr_list);
        }

        $costratioList = $query->get();
        $baseUrl = rtrim(config('services.sync_api.base_url'), '/');

        if (empty($baseUrl)) {
            return response()->json([
                'success' => false,
                'message' => 'SYNC_API_BASE_URL belum dikonfigurasi di .env'
            ], 500);
        }

        // Kelompokkan kode_cr berdasarkan ID transaksi sumber
        $mapKaskecil = [];
        $mapLedger = [];
        $mapJurnalumum = [];

        foreach ($costratioList as $cr) {
            if ($cr->id_kaskecil) {
                $mapKaskecil[$cr->id_kaskecil][] = $cr->kode_cr;
            }
            if ($cr->no_bukti_ledger) {
                $mapLedger[$cr->no_bukti_ledger][] = $cr->kode_cr;
            }
            if ($cr->kode_ju_jurnalumum) {
                $mapJurnalumum[$cr->kode_ju_jurnalumum][] = $cr->kode_cr;
            }
        }

        try {
            // 0. Pre-Sync Cleanup (Hapus data hasil sync lama di Portax untuk periode ini)
            $cleanupParams = [
                'dari' => $dari,
                'sampai' => $sampai,
                'kode_cabang' => $kode_cabang
            ];

            // 0. Reset data di Portax sebelum sync baru
            $resReset = Http::timeout(60)->post($baseUrl . '/costratio/reset-batch', $cleanupParams);
            
            if (!$resReset->successful()) {
                $errorDetail = $resReset->json('error') ?? '';
                $errorMessage = $resReset->json('message') ?? 'Internal Server Error';
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mereset data di Portax: ' . $errorMessage . ($errorDetail ? ' | Detail: ' . $errorDetail : '')
                ], 500);
            }

            // 1. Sinkronisasi Data Baru berdasarkan Ceklist (Abaikan status_pajak, cukup push data)

            // 1. Sync Batch Kas Kecil
            $responses = [];
            $kaskecilSuccess = 0;
            $kaskecilFailed = 0;
            
            if (!empty($mapKaskecil)) {
                $ids = array_keys($mapKaskecil);
                $kaskecils = Kaskecil::whereIn('id', $ids)->get();
                $batchKaskecil = [];
                foreach ($kaskecils as $kk) {
                    $batchKaskecil[] = [
                        'id' => $kk->id,
                        'no_bukti' => $kk->no_bukti,
                        'tanggal' => $kk->tanggal,
                        'jumlah' => $kk->jumlah,
                        'debet_kredit' => $kk->debet_kredit,
                        'kode_akun' => $kk->kode_akun,
                        'kode_cabang' => $kk->kode_cabang,
                        'keterangan' => $kk->keterangan,
                        'status_pajak' => 1,
                        'kode_peruntukan' => $kk->kode_peruntukan,
                        'cost_ratio' => $mapKaskecil[$kk->id] ?? []
                    ];
                }
                foreach (array_chunk($batchKaskecil, 50) as $chunk) {
                    $res = Http::timeout(60)->post($baseUrl . '/kaskecil/batch', [
                        'data' => $chunk,
                        'kode_cabang' => $kode_cabang
                    ]);
                    
                    if ($res->successful()) {
                        $result = $res->json();
                        $kaskecilSuccess += $result['summary']['success'] ?? count($chunk);
                        $kaskecilFailed += $result['summary']['failed'] ?? 0;
                    } else {
                        $kaskecilFailed += count($chunk);
                        $responses['kaskecil'][] = $res->json();
                    }
                }
            }

            // 2. Sync Batch Ledger
            $ledgerSuccess = 0;
            $ledgerFailed = 0;
            
            if (!empty($mapLedger)) {
                $noBuktis = array_keys($mapLedger);
                $ledgers = Ledger::whereIn('no_bukti', $noBuktis)->get();
                $batchLedger = [];
                foreach ($ledgers as $l) {
                    $batchLedger[] = [
                        'no_bukti' => $l->no_bukti,
                        'tanggal' => $l->tanggal,
                        'pelanggan' => $l->pelanggan,
                        'kode_bank' => $l->kode_bank,
                        'kode_akun' => $l->kode_akun,
                        'keterangan' => $l->keterangan,
                        'jumlah' => $l->jumlah,
                        'debet_kredit' => $l->debet_kredit,
                        'kode_peruntukan' => $l->kode_peruntukan,
                        'keterangan_peruntukan' => $l->keterangan_peruntukan,
                        'cost_ratio' => $mapLedger[$l->no_bukti] ?? []
                    ];
                }
                foreach (array_chunk($batchLedger, 50) as $chunk) {
                    $res = Http::timeout(60)->post($baseUrl . '/ledger/batch', [
                        'data' => $chunk,
                        'kode_cabang' => $kode_cabang
                    ]);
                    
                    if ($res->successful()) {
                        $result = $res->json();
                        $ledgerSuccess += $result['summary']['success'] ?? count($chunk);
                        $ledgerFailed += $result['summary']['failed'] ?? 0;
                    } else {
                        $ledgerFailed += count($chunk);
                        $responses['ledger'][] = $res->json();
                    }
                }
            }

            // 3. Sync Batch Jurnal Umum
            $juSuccess = 0;
            $juFailed = 0;
            
            if (!empty($mapJurnalumum)) {
                $kodeJus = array_keys($mapJurnalumum);
                $jurnalumums = Jurnalumum::whereIn('kode_ju', $kodeJus)->get();
                $batchJU = [];
                foreach ($jurnalumums as $ju) {
                    $batchJU[] = [
                        'kode_ju' => $ju->kode_ju,
                        'tanggal' => $ju->tanggal,
                        'keterangan' => $ju->keterangan,
                        'jumlah' => $ju->jumlah,
                        'debet_kredit' => $ju->debet_kredit,
                        'kode_akun' => $ju->kode_akun,
                        'kode_dept' => $ju->kode_dept,
                        'kode_peruntukan' => $ju->kode_peruntukan,
                        'kode_cabang' => $ju->kode_cabang,
                        'id_user' => $ju->id_user ?? 1,
                        'cost_ratio' => $mapJurnalumum[$ju->kode_ju] ?? []
                    ];
                }
                foreach (array_chunk($batchJU, 50) as $chunk) {
                    $res = Http::timeout(60)->post($baseUrl . '/jurnalumum/batch', [
                        'data' => $chunk,
                        'kode_cabang' => $kode_cabang
                    ]);
                    
                    if ($res->successful()) {
                        $result = $res->json();
                        $juSuccess += $result['summary']['success'] ?? count($chunk);
                        $juFailed += $result['summary']['failed'] ?? 0;
                    } else {
                        $juFailed += count($chunk);
                        $responses['jurnalumum'][] = $res->json();
                    }
                }
            }

            $resetSummary = $resReset->json('summary');
            $message = "Sinkronisasi Selesai.\n";
            $message .= "Data di Portax Berhasil di-Reset:\n";
            $message .= "- Kas Kecil: " . ($resetSummary['kaskecil'] ?? 0) . " dihapus\n";
            $message .= "- Ledger: " . ($resetSummary['ledger'] ?? 0) . " dihapus\n";
            $message .= "- Jurnal Umum: " . ($resetSummary['jurnalumum'] ?? 0) . " dihapus\n\n";
            
            $message .= "Hasil Sinkronisasi Baru:\n";
            $message .= "Kas Kecil: {$kaskecilSuccess} Sukses, {$kaskecilFailed} Gagal\n";
            $message .= "Ledger: {$ledgerSuccess} Sukses, {$ledgerFailed} Gagal\n";
            $message .= "Jurnal Umum: {$juSuccess} Sukses, {$juFailed} Gagal";

            return response()->json([
                'success' => true,
                'message' => $message,
                'errors' => $responses
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sync Gagal: ' . $e->getMessage()
            ], 500);
        }
    }

    public function resetcostratio(Request $request)
    {
        $dari = $request->dari;
        $sampai = $request->sampai;
        $kode_cabang = $request->kode_cabang;

        $baseUrl = rtrim(config('services.sync_api.base_url'), '/');

        if (empty($baseUrl)) {
            return response()->json([
                'success' => false,
                'message' => 'SYNC_API_BASE_URL belum dikonfigurasi di .env'
            ], 500);
        }

        try {
            // 1. Reset data di Portax
            $params = [
                'dari' => $dari,
                'sampai' => $sampai,
                'kode_cabang' => $kode_cabang
            ];

            $response = Http::timeout(60)->post($baseUrl . '/costratio/reset-batch', $params);

            if (!$response->successful()) {
                $errorDetail = $response->json('error') ?? '';
                $errorMessage = $response->json('message') ?? 'Internal Server Error';
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mereset data di Portax: ' . $errorMessage . ($errorDetail ? ' | Detail: ' . $errorDetail : '')
                ], 500);
            }

            $resetSummary = $response->json('summary');

            $message = "Reset Data Portax Berhasil.\n";
            $message .= "Data di Portax Berhasil dihapus:\n";
            $message .= "- Kas Kecil: " . ($resetSummary['kaskecil'] ?? 0) . "\n";
            $message .= "- Ledger: " . ($resetSummary['ledger'] ?? 0) . "\n";
            $message .= "- Jurnal Umum: " . ($resetSummary['jurnalumum'] ?? 0) . "\n\n";
            $message .= "Status Sync di Portal tetap dipertahankan.";

            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Reset Gagal: ' . $e->getMessage()
            ], 500);
        }
    }

    public function cetakaruskas(Request $request)
    {
        ini_set('memory_limit', '1024M');
        set_time_limit(300);

        if (!Auth::user()->hasRole(['super admin', 'gm administrasi']) && !Auth::user()->can('akt.aruskas')) {
            abort(403, 'Anda tidak memiliki akses untuk mencetak laporan ini.');
        }

        $bulan = str_pad($request->bulan, 2, '0', STR_PAD_LEFT);
        $tahun = $request->tahun;

        $dari = $tahun . '-' . $bulan . '-01';
        $sampai = date("Y-m-t", strtotime($dari));

        // Bulan sebelumnya
        $time_sebelum = strtotime("$dari -1 month");
        $bulan_sebelum = date('m', $time_sebelum);
        $tahun_sebelum = date('Y', $time_sebelum);
        $dari_sebelum = $tahun_sebelum . '-' . $bulan_sebelum . '-01';
        $sampai_sebelum = date("Y-m-t", strtotime($dari_sebelum));

        $nama_bulan_list = config('global.nama_bulan');
        $nama_bulan = $nama_bulan_list[(int)$bulan] ?? '';
        $nama_bulan_sebelum = $nama_bulan_list[(int)$bulan_sebelum] ?? '';

        // Union data buku besar bulan berjalan
        $union_data = $this->buildBukubesarUnionQuery($dari, $sampai);

        // 1. Hitung Laba Rugi (Net Profit Berjalan)
        $kode_laba_rugi = array('4,5,6,7,8,9');
        $rekapakunlabarugi = DB::query()->fromSub($union_data, 'rekap')
            ->selectRaw('kode_akun, nama_akun,
                SUM(IF(jenis_akun = 1, jml_kredit - jml_debet, jml_debet - jml_kredit)) as saldo_akhir')
            ->whereRaw('LEFT(kode_akun,1) IN (' . implode(',', $kode_laba_rugi) . ')')
            ->groupBy('kode_akun', 'nama_akun')
            ->get();

        $kode_akun_pendapatan = 4;
        $kode_akun_pokok_penjualan = 5;
        $kode_akun_pendapatanlain = 8;
        $kode_akun_biayalain = 9;
        $kode_akun_biaya_adm = '6-2';

        $subtotal_akun_pendapatan = 0;
        $subtotal_akun_pokok_penjualan = 0;
        $subtotal_akun_pendapatanlain = 0;
        $subtotal_akun_biayalain = 0;
        $subtotal_akun_biaya_adm = 0;

        $kode_akun_minus = [
            '4-2101', '4-2201', '4-2202', '5-1202', '5-3200', '5-3400', '5-3800', '5-1203',
        ];

        foreach ($rekapakunlabarugi as $d) {
            $saldo_akhir = in_array($d->kode_akun, $kode_akun_minus) ? $d->saldo_akhir * -1 : $d->saldo_akhir;
            if (substr($d->kode_akun, 0, 1) == $kode_akun_pendapatan) {
                $subtotal_akun_pendapatan += $saldo_akhir;
            }
            if (substr($d->kode_akun, 0, 1) == $kode_akun_pokok_penjualan || substr($d->kode_akun, 0, 3) == '6-1') {
                $subtotal_akun_pokok_penjualan += $saldo_akhir;
            }
            if (substr($d->kode_akun, 0, 1) == $kode_akun_pendapatanlain) {
                $subtotal_akun_pendapatanlain += $saldo_akhir;
            }
            if (substr($d->kode_akun, 0, 1) == $kode_akun_biayalain) {
                $subtotal_akun_biayalain += $saldo_akhir;
            }
            if (substr($d->kode_akun, 0, 3) == $kode_akun_biaya_adm) {
                $subtotal_akun_biaya_adm += $saldo_akhir;
            }
        }
        $gross_profit = $subtotal_akun_pendapatan - $subtotal_akun_pokok_penjualan;
        $biaya_operasional = $subtotal_akun_biaya_adm;
        $operating_profit = $gross_profit - $biaya_operasional;
        $net_profit_loss = $operating_profit + $subtotal_akun_pendapatanlain - $subtotal_akun_biayalain;

        // 2. Mutasi transaksi (Debet & Kredit per akun di luar Saldo Awal)
        $mutasi = DB::query()->fromSub($union_data, 'u')
            ->where('sumber', '!=', 'SALDO AWAL')
            ->selectRaw('kode_akun, nama_akun, SUM(jml_debet) as debet, SUM(jml_kredit) as kredit')
            ->groupBy('kode_akun', 'nama_akun')
            ->get()
            ->keyBy('kode_akun');

        // 3. Kas & Bank Neraca Bulan Berjalan
        $rekapKasBank = DB::query()->fromSub($union_data, 'rekap')
            ->selectRaw('SUM(IF(jenis_akun = 1, jml_kredit - jml_debet, jml_debet - jml_kredit)) as saldo_akhir')
            ->where(function($q) {
                $q->where('kode_akun', 'like', '1-11%')->orWhere('kode_akun', 'like', '1-12%');
            })
            ->value('saldo_akhir') ?? 0;

        // 4. Kas & Bank Neraca Bulan Sebelumnya
        $union_data_sebelum = $this->buildBukubesarUnionQuery($dari_sebelum, $sampai_sebelum);
        $rekapKasBankSebelum = DB::query()->fromSub($union_data_sebelum, 'rekap')
            ->selectRaw('SUM(IF(jenis_akun = 1, jml_kredit - jml_debet, jml_debet - jml_kredit)) as saldo_akhir')
            ->where(function($q) {
                $q->where('kode_akun', 'like', '1-11%')->orWhere('kode_akun', 'like', '1-12%');
            })
            ->value('saldo_akhir') ?? 0;

        $data = [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'nama_bulan' => $nama_bulan,
            'bulan_sebelum' => $bulan_sebelum,
            'tahun_sebelum' => $tahun_sebelum,
            'nama_bulan_sebelum' => $nama_bulan_sebelum,
            'dari' => $dari,
            'sampai' => $sampai,
            'net_profit_loss' => $net_profit_loss,
            'mutasi' => $mutasi,
            'kas_bank_sebelum' => $rekapKasBankSebelum,
            'kas_bank_berjalan' => $rekapKasBank,
        ];

        if (isset($_POST['exportButton']) || $request->has('exportButton')) {
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=Laporan Arus Kas " . $nama_bulan . " " . $tahun . ".xls");
        }

        return view('accounting.laporan.aruskas_cetak', $data);
    }
}