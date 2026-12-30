<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Detailpenjualan;
use App\Models\MktIkatan2027Kat2;
use App\Models\MktIkatanDetail2027Kat2;
use App\Models\Pelanggan;
use App\Models\Programikatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;

class ProgramIkatan2027Kat2Controller extends Controller
{
    /**
     * Resolve % Growth from 6-month baseline Qty (dus) based on Memo 2026/MARK/IM/XII/086.
     */
    private function resolveGrowthPercent(float $baselineQty): float
    {
        $tiers = config('programikatan2027_kat2.growth_tiers', []);
        if ($baselineQty < 60) {
            return (float) ($tiers[0]['growth_percent'] ?? 20.0);
        }

        foreach ($tiers as $tier) {
            $min = (float) $tier['min'];
            $max = $tier['max'] !== null ? (float) $tier['max'] : null;
            if ($baselineQty >= $min && ($max === null || $baselineQty <= $max)) {
                return (float) $tier['growth_percent'];
            }
        }

        $last = end($tiers);
        return (float) ($last['growth_percent'] ?? 3.0);
    }

    /**
     * Compute target Qty & estimasi reward for Kat 2.
     */
    private function computeTargetAndReward(array $qtyPerProduk, bool $isNewOutlet, int $bulanDaftar = 1): array
    {
        $rewards = config('programikatan2027_kat2.reward_per_dus', []);
        $monthlyMin = (float) config('programikatan2027_kat2.new_outlet_monthly_qty', 10);

        $qBr20  = (float) ($qtyPerProduk['BR20'] ?? 0);
        $qBr500 = (float) ($qtyPerProduk['BR500'] ?? 0);
        $qSc    = (float) ($qtyPerProduk['SC'] ?? 0);
        $qSp8   = (float) ($qtyPerProduk['SP8'] ?? 0);
        $qCo2   = (float) ($qtyPerProduk['CO2'] ?? 0);

        $baselineQty = $qBr20 + $qBr500 + $qSc + $qSp8 + $qCo2;

        if ($isNewOutlet) {
            $bulanDaftar = max(1, min(6, $bulanDaftar));
            $jumlahBulan = 7 - $bulanDaftar; // Jan=6, Feb=5, Mar=4, Apr=3, Mei=2, Jun=1
            $targetQty = $monthlyMin * $jumlahBulan;
            $growthPercent = 0.0;
            $growthQty = $targetQty;

            // Estimasi reward baseline menggunakan rata-rata minimal (atau SP8/BR20 proporsional) jika belum ada rincian produk
            $estimasiReward = (int) round($targetQty * (float) ($rewards['BR20'] ?? 6500));
        } else {
            $growthPercent = $this->resolveGrowthPercent($baselineQty);
            $growthQty = round($baselineQty * ($growthPercent / 100), 2);
            $targetQty = round($baselineQty + $growthQty, 2);

            // Estimasi reward berdasarkan komposisi produk baseline dikalikan faktor target (1 + growth%)
            $factor = $baselineQty > 0 ? ($targetQty / $baselineQty) : 0;
            $estimasiReward = (int) round(
                ($qBr20 * $factor * (float) ($rewards['BR20'] ?? 6500)) +
                ($qBr500 * $factor * (float) ($rewards['BR500'] ?? 17000)) +
                ($qSc * $factor * (float) ($rewards['SC'] ?? 7000)) +
                ($qSp8 * $factor * (float) ($rewards['SP8'] ?? 3000)) +
                ($qCo2 * $factor * (float) ($rewards['CO2'] ?? 11500))
            );
        }

        return [
            'baseline_qty' => $baselineQty,
            'growth_percent' => $growthPercent,
            'growth_qty' => $growthQty,
            'total_target_qty' => $targetQty,
            'reward_estimasi' => $estimasiReward,
        ];
    }

    public function index(Request $request)
    {
        $user = User::find(auth()->user()->id);
        $roles_access_all_cabang = config('global.roles_access_all_cabang');

        $query = MktIkatan2027Kat2::query()
            ->join('cabang', 'mkt_ikatan_2027_kat2.kode_cabang', '=', 'cabang.kode_cabang')
            ->join('program_ikatan', 'mkt_ikatan_2027_kat2.kode_program', '=', 'program_ikatan.kode_program')
            ->orderBy('mkt_ikatan_2027_kat2.no_pengajuan', 'desc')
            ->select(
                'mkt_ikatan_2027_kat2.*',
                'cabang.nama_cabang',
                'program_ikatan.nama_program',
                DB::raw('(SELECT COUNT(*) FROM mkt_ikatan_detail_2027_kat2 d WHERE d.no_pengajuan = mkt_ikatan_2027_kat2.no_pengajuan) as jumlah_pelanggan'),
                DB::raw('(SELECT COALESCE(SUM(d.total_target_qty), 0) FROM mkt_ikatan_detail_2027_kat2 d WHERE d.no_pengajuan = mkt_ikatan_2027_kat2.no_pengajuan) as total_target_qty_sum'),
                DB::raw('(SELECT COALESCE(SUM(d.reward_estimasi), 0) FROM mkt_ikatan_detail_2027_kat2 d WHERE d.no_pengajuan = mkt_ikatan_2027_kat2.no_pengajuan) as total_reward_estimasi')
            );

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $query->where('cabang.kode_regional', auth()->user()->kode_regional);
            } else {
                $query->where('mkt_ikatan_2027_kat2.kode_cabang', auth()->user()->kode_cabang);
            }
        }

        if (!empty($request->kode_cabang)) {
            $query->where('mkt_ikatan_2027_kat2.kode_cabang', $request->kode_cabang);
        }

        if (!empty($request->dari) && !empty($request->sampai)) {
            $query->whereBetween('mkt_ikatan_2027_kat2.tanggal', [$request->dari, $request->sampai]);
        }

        if (!empty($request->no_pengajuan)) {
            $query->where('mkt_ikatan_2027_kat2.no_pengajuan', 'like', '%' . $request->no_pengajuan . '%');
        }

        $pendingCountQuery = clone $query;
        if ($user->hasRole('operation manager')) {
            $pendingCountQuery->whereNull('mkt_ikatan_2027_kat2.om')->where('mkt_ikatan_2027_kat2.status', '0');
        } elseif ($user->hasRole('regional sales manager')) {
            $pendingCountQuery->whereNotNull('mkt_ikatan_2027_kat2.om')->whereNull('mkt_ikatan_2027_kat2.rsm')->where('mkt_ikatan_2027_kat2.status', '0');
        } elseif ($user->hasRole('gm marketing')) {
            $pendingCountQuery->whereNotNull('mkt_ikatan_2027_kat2.rsm')->whereNull('mkt_ikatan_2027_kat2.gm')->where('mkt_ikatan_2027_kat2.status', '0');
        } elseif ($user->hasRole('direktur')) {
            $pendingCountQuery->whereNotNull('mkt_ikatan_2027_kat2.gm')->whereNull('mkt_ikatan_2027_kat2.direktur')->where('mkt_ikatan_2027_kat2.status', '0');
        } else {
            $pendingCountQuery->where('mkt_ikatan_2027_kat2.status', '0');
        }
        $pendingCount = $pendingCountQuery->count();

        $status = $request->has('status') ? $request->status : '0';

        if ($status == '0') {
            if ($user->hasRole('operation manager')) {
                $query->whereNull('mkt_ikatan_2027_kat2.om')->where('mkt_ikatan_2027_kat2.status', '0');
            } elseif ($user->hasRole('regional sales manager')) {
                $query->whereNotNull('mkt_ikatan_2027_kat2.om')->whereNull('mkt_ikatan_2027_kat2.rsm')->where('mkt_ikatan_2027_kat2.status', '0');
            } elseif ($user->hasRole('gm marketing')) {
                $query->whereNotNull('mkt_ikatan_2027_kat2.rsm')->whereNull('mkt_ikatan_2027_kat2.gm')->where('mkt_ikatan_2027_kat2.status', '0');
            } elseif ($user->hasRole('direktur')) {
                $query->whereNotNull('mkt_ikatan_2027_kat2.gm')->whereNull('mkt_ikatan_2027_kat2.direktur')->where('mkt_ikatan_2027_kat2.status', '0');
            } else {
                $query->where('mkt_ikatan_2027_kat2.status', '0');
            }
        } elseif ($status == '1') {
            if ($user->hasRole('operation manager')) {
                $query->whereNotNull('mkt_ikatan_2027_kat2.om');
            } elseif ($user->hasRole('regional sales manager')) {
                $query->whereNotNull('mkt_ikatan_2027_kat2.rsm');
            } elseif ($user->hasRole('gm marketing')) {
                $query->whereNotNull('mkt_ikatan_2027_kat2.gm');
            } elseif ($user->hasRole('direktur')) {
                $query->whereNotNull('mkt_ikatan_2027_kat2.direktur');
            } else {
                $query->where('mkt_ikatan_2027_kat2.status', '1');
            }
        } elseif ($status == '2') {
            $query->where('mkt_ikatan_2027_kat2.status', '2');
        }

        $ajuanprogramikatan = $query->paginate(15);
        $ajuanprogramikatan->appends(request()->all());

        $cbg = new Cabang();
        return view('worksheetom.programikatan2027_kat2.index', [
            'user' => $user,
            'cabang' => $cbg->getCabang(),
            'ajuanprogramikatan' => $ajuanprogramikatan,
            'pendingCount' => $pendingCount,
            'roles_access_all_cabang' => $roles_access_all_cabang,
        ]);
    }

    public function ketentuanSimulasi()
    {
        return view('worksheetom.programikatan2027_kat2.ketentuan_simulasi', [
            'growth_tiers' => config('programikatan2027_kat2.growth_tiers', []),
            'reward_per_dus' => config('programikatan2027_kat2.reward_per_dus', []),
            'produk_labels' => config('programikatan2027_kat2.produk_labels', []),
            'top_max' => config('programikatan2027_kat2.top_max', 35),
            'new_outlet_monthly_qty' => config('programikatan2027_kat2.new_outlet_monthly_qty', 10),
        ]);
    }

    public function create()
    {
        $cbg = new Cabang();
        return view('worksheetom.programikatan2027_kat2.create', [
            'cabang' => $cbg->getCabang(),
            'list_bulan' => config('global.list_bulan'),
            'roles_access_all_cabang' => config('global.roles_access_all_cabang'),
            'kode_program_default' => config('programikatan2027_kat2.kode_program_default'),
        ]);
    }

    public function store(Request $request)
    {
        $roles_access_all_cabang = config('global.roles_access_all_cabang');
        $user = User::findOrFail(auth()->user()->id);

        $rules = [
            'tanggal' => 'required|date',
            'bulan_dari' => 'required',
            'tahun_dari' => 'required',
            'bulan_sampai' => 'required',
            'tahun_sampai' => 'required',
            'pilih_semester' => 'required',
        ];

        if ($user->hasRole($roles_access_all_cabang) || $user->hasRole('regional sales manager')) {
            $rules['kode_cabang'] = 'required';
        }

        $request->validate($rules);

        $kode_cabang = ($user->hasRole($roles_access_all_cabang) || $user->hasRole('regional sales manager'))
            ? $request->kode_cabang
            : $user->kode_cabang;

        $periode_dari = $request->tahun_dari . '-' . $request->bulan_dari . '-01';
        $periode_sampai = date('Y-m-t', strtotime($request->tahun_sampai . '-' . $request->bulan_sampai . '-01'));
        $kode_program = config('programikatan2027_kat2.kode_program_default', 'PRIK272');

        Programikatan::firstOrCreate(
            ['kode_program' => $kode_program],
            [
                'nama_program' => config('programikatan2027_kat2.nama_program_default'),
                'produk' => json_encode(config('programikatan2027_kat2.produk_target')),
                'keterangan' => 'Program Ikatan Target Produk Kategori 2 2027 (SC, BR20, BR500, CO2, SP8)',
                'status' => 1,
            ]
        );

        $tahun = date('Y', strtotime($request->tanggal));
        $lastajuan = MktIkatan2027Kat2::select('no_pengajuan')
            ->whereRaw('YEAR(tanggal) = ?', [$tahun])
            ->where('kode_cabang', $kode_cabang)
            ->orderBy('no_pengajuan', 'desc')
            ->first();
        $lastno_pengajuan = $lastajuan ? $lastajuan->no_pengajuan : '';
        $no_pengajuan = buatkode($lastno_pengajuan, 'K227' . $kode_cabang . substr($tahun, 2, 2), 4);

        try {
            MktIkatan2027Kat2::create([
                'no_pengajuan' => $no_pengajuan,
                'nomor_dokumen' => $no_pengajuan,
                'tanggal' => $request->tanggal,
                'kode_program' => $kode_program,
                'kode_cabang' => $kode_cabang,
                'periode_dari' => $periode_dari,
                'periode_sampai' => $periode_sampai,
                'semester' => $request->pilih_semester,
            ]);

            return Redirect::route('programikatan2027kat2.setajuanprogramikatan', Crypt::encrypt($no_pengajuan))
                ->with(messageSuccess('Pengajuan Program Kategori 2 (2027) berhasil dibuat. Silakan tambahkan peserta.'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }

    public function setajuanprogramikatan($no_pengajuan)
    {
        $user = User::find(auth()->user()->id);
        $no_pengajuan = Crypt::decrypt($no_pengajuan);

        $programikatan = MktIkatan2027Kat2::where('no_pengajuan', $no_pengajuan)
            ->join('program_ikatan', 'mkt_ikatan_2027_kat2.kode_program', '=', 'program_ikatan.kode_program')
            ->join('cabang', 'mkt_ikatan_2027_kat2.kode_cabang', '=', 'cabang.kode_cabang')
            ->select('mkt_ikatan_2027_kat2.*', 'program_ikatan.nama_program', 'program_ikatan.produk', 'cabang.nama_cabang')
            ->firstOrFail();

        $detail = MktIkatanDetail2027Kat2::join('pelanggan', 'mkt_ikatan_detail_2027_kat2.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->where('mkt_ikatan_detail_2027_kat2.no_pengajuan', $no_pengajuan)
            ->select('mkt_ikatan_detail_2027_kat2.*', 'pelanggan.nama_pelanggan', 'pelanggan.alamat_pelanggan')
            ->orderBy('mkt_ikatan_detail_2027_kat2.id', 'desc')
            ->get();

        return view('worksheetom.programikatan2027_kat2.setajuanprogramikatan', [
            'programikatan' => $programikatan,
            'detail' => $detail,
            'user' => $user,
            'reward_per_dus' => config('programikatan2027_kat2.reward_per_dus', []),
        ]);
    }

    public function tambahpelanggan($no_pengajuan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $ajuanprogramikatan = MktIkatan2027Kat2::where('no_pengajuan', $no_pengajuan)->firstOrFail();

        return view('worksheetom.programikatan2027_kat2.tambahpelanggan', [
            'ajuanprogramikatan' => $ajuanprogramikatan,
            'growth_tiers' => config('programikatan2027_kat2.growth_tiers', []),
            'reward_per_dus' => config('programikatan2027_kat2.reward_per_dus', []),
            'new_outlet_monthly_qty' => config('programikatan2027_kat2.new_outlet_monthly_qty', 10),
        ]);
    }

    public function getPelangganJson(Request $request, $no_pengajuan)
    {
        if ($request->ajax()) {
            $no_pengajuan = Crypt::decrypt($no_pengajuan);
            $ajuanprogramikatan = MktIkatan2027Kat2::where('no_pengajuan', $no_pengajuan)->firstOrFail();
            $semester = $ajuanprogramikatan->semester;
            $tahun = date('Y', strtotime($ajuanprogramikatan->tanggal));

            $query = Pelanggan::select('kode_pelanggan', 'nama_pelanggan', 'alamat_pelanggan', 'no_hp_pelanggan', 'status_aktif_pelanggan')
                ->where('kode_cabang', $ajuanprogramikatan->kode_cabang)
                ->whereNotIn('kode_pelanggan', function ($q) use ($semester, $tahun) {
                    $q->select('kode_pelanggan')
                        ->from('mkt_ikatan_detail_2027_kat2')
                        ->join('mkt_ikatan_2027_kat2', 'mkt_ikatan_detail_2027_kat2.no_pengajuan', '=', 'mkt_ikatan_2027_kat2.no_pengajuan')
                        ->where('semester', $semester)
                        ->whereRaw('YEAR(tanggal) = ?', [$tahun])
                        ->where('mkt_ikatan_2027_kat2.status', '!=', '2');
                });

            if (!empty($request->q)) {
                $search = trim($request->q);
                $query->where(function ($q) use ($search) {
                    $q->where('kode_pelanggan', 'like', "%{$search}%")
                        ->orWhere('nama_pelanggan', 'like', "%{$search}%")
                        ->orWhere('alamat_pelanggan', 'like', "%{$search}%");
                });
            }

            $paginated = $query->orderBy('nama_pelanggan')->paginate(12);
            $items = collect($paginated->items())->map(function ($row) {
                return [
                    'kode_enc' => Crypt::encrypt($row->kode_pelanggan),
                    'kode_pelanggan' => $row->kode_pelanggan,
                    'nama_pelanggan' => $row->nama_pelanggan,
                    'alamat_pelanggan' => $row->alamat_pelanggan ?: '-',
                    'no_hp_pelanggan' => $row->no_hp_pelanggan ?: '-',
                    'status_aktif' => (int) $row->status_aktif_pelanggan,
                ];
            });

            return response()->json([
                'data' => $items,
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'from' => $paginated->firstItem() ?? 0,
                'to' => $paginated->lastItem() ?? 0,
                'total' => $paginated->total(),
            ]);
        }
    }

    /**
     * Fetch 6-month baseline Qty (dus) per product (Jul-Dec 2026) for Kat 2 products:
     * BR20, BR500, SC, SP8, CO2.
     */
    public function getBaselinePelanggan($kode_pelanggan)
    {
        $kode_pelanggan = Crypt::decrypt($kode_pelanggan);
        Pelanggan::where('kode_pelanggan', $kode_pelanggan)->firstOrFail();

        $produkTarget = config('programikatan2027_kat2.produk_target', ['BR20', 'BR500', 'SC', 'SP8', 'CO2']);
        $dari = config('programikatan2027_kat2.baseline_histori_dari', '2026-07-01');
        $sampai = config('programikatan2027_kat2.baseline_histori_sampai', '2026-12-31');

        $rows = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
            ->where('marketing_penjualan.kode_pelanggan', $kode_pelanggan)
            ->whereBetween('marketing_penjualan.tanggal', [$dari, $sampai])
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan_detail.status_promosi', 0)
            ->whereIn('produk_harga.kode_produk', $produkTarget)
            ->groupBy('produk_harga.kode_produk', 'produk.isi_pcs_dus')
            ->select(
                'produk_harga.kode_produk',
                DB::raw('FLOOR(SUM(marketing_penjualan_detail.jumlah) / COALESCE(NULLIF(produk.isi_pcs_dus, 0), 1)) as total_qty')
            )
            ->get()
            ->keyBy('kode_produk');

        $qtyMap = [];
        foreach ($produkTarget as $kp) {
            $qtyMap[$kp] = isset($rows[$kp]) ? (float) $rows[$kp]->total_qty : 0.0;
        }

        $calc = $this->computeTargetAndReward($qtyMap, false, 1);

        return response()->json([
            'qty_per_produk' => $qtyMap,
            'baseline_qty' => $calc['baseline_qty'],
            'growth_percent' => $calc['growth_percent'],
            'growth_qty' => $calc['growth_qty'],
            'total_target_qty' => $calc['total_target_qty'],
            'reward_estimasi' => $calc['reward_estimasi'],
            'is_new_outlet_suggested' => $calc['baseline_qty'] <= 0,
        ]);
    }

    public function storepelanggan(Request $request, $no_pengajuan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $ajuanprogramikatan = MktIkatan2027Kat2::where('no_pengajuan', $no_pengajuan)->firstOrFail();

        $request->validate([
            'kode_pelanggan' => 'required',
            'top' => 'required|integer|min:1|max:35',
            'metode_pembayaran' => 'required|in:TF,TN,VC',
            'file_doc' => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $kode_pelanggan = $request->kode_pelanggan;
        $isNewOutlet = $request->boolean('is_new_outlet');
        $bulanDaftar = (int) ($request->bulan_daftar ?? 1);
        $isMitra = $request->boolean('is_mitra_distribusi');
        $namaMitra = $isMitra ? trim((string) $request->nama_mitra) : null;

        $qtyMap = [
            'BR20'  => $isNewOutlet ? 0.0 : max(0, (float) ($request->qty_br20 ?? 0)),
            'BR500' => $isNewOutlet ? 0.0 : max(0, (float) ($request->qty_br500 ?? 0)),
            'SC'    => $isNewOutlet ? 0.0 : max(0, (float) ($request->qty_sc ?? 0)),
            'SP8'   => $isNewOutlet ? 0.0 : max(0, (float) ($request->qty_sp8 ?? 0)),
            'CO2'   => $isNewOutlet ? 0.0 : max(0, (float) ($request->qty_co2 ?? 0)),
        ];

        $calc = $this->computeTargetAndReward($qtyMap, $isNewOutlet, $bulanDaftar);

        $fileName = null;
        if ($request->hasFile('file_doc')) {
            $file = $request->file('file_doc');
            $fileName = $no_pengajuan . '-' . $kode_pelanggan . '.' . $file->getClientOriginalExtension();
            $destinationPath = '/public/programikatan2027_kat2';
            $file->storeAs($destinationPath, $fileName);
        }

        try {
            $exists = MktIkatanDetail2027Kat2::where('no_pengajuan', $no_pengajuan)
                ->where('kode_pelanggan', $kode_pelanggan)
                ->exists();
            if ($exists) {
                return Redirect::back()->with(messageError('Pelanggan sudah terdaftar dalam pengajuan ini.'));
            }

            MktIkatanDetail2027Kat2::create([
                'no_pengajuan' => $no_pengajuan,
                'kode_pelanggan' => $kode_pelanggan,
                'is_new_outlet' => $isNewOutlet,
                'bulan_daftar' => $bulanDaftar,
                'is_mitra_distribusi' => $isMitra,
                'nama_mitra' => $namaMitra,
                'qty_br20' => $qtyMap['BR20'],
                'qty_br500' => $qtyMap['BR500'],
                'qty_sc' => $qtyMap['SC'],
                'qty_sp8' => $qtyMap['SP8'],
                'qty_co2' => $qtyMap['CO2'],
                'baseline_qty' => $calc['baseline_qty'],
                'growth_percent' => $calc['growth_percent'],
                'growth_qty' => $calc['growth_qty'],
                'total_target_qty' => $calc['total_target_qty'],
                'reward_estimasi' => $calc['reward_estimasi'],
                'top' => $request->top,
                'metode_pembayaran' => $request->metode_pembayaran,
                'file_doc' => $fileName,
            ]);

            return Redirect::back()->with(messageSuccess('Peserta Program Kategori 2 berhasil didaftarkan.'));
        } catch (\Exception $e) {
            if ($fileName && Storage::exists('/public/programikatan2027_kat2/' . $fileName)) {
                Storage::delete('/public/programikatan2027_kat2/' . $fileName);
            }
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }

    public function editpelanggan($no_pengajuan, $kode_pelanggan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $kode_pelanggan = Crypt::decrypt($kode_pelanggan);

        $detail = MktIkatanDetail2027Kat2::join('pelanggan', 'mkt_ikatan_detail_2027_kat2.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->where('mkt_ikatan_detail_2027_kat2.no_pengajuan', $no_pengajuan)
            ->where('mkt_ikatan_detail_2027_kat2.kode_pelanggan', $kode_pelanggan)
            ->select('mkt_ikatan_detail_2027_kat2.*', 'pelanggan.nama_pelanggan')
            ->firstOrFail();

        return view('worksheetom.programikatan2027_kat2.editpelanggan', [
            'detail' => $detail,
            'growth_tiers' => config('programikatan2027_kat2.growth_tiers', []),
            'reward_per_dus' => config('programikatan2027_kat2.reward_per_dus', []),
            'new_outlet_monthly_qty' => config('programikatan2027_kat2.new_outlet_monthly_qty', 10),
        ]);
    }

    public function updatepelanggan(Request $request, $no_pengajuan, $kode_pelanggan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $kode_pelanggan = Crypt::decrypt($kode_pelanggan);

        $request->validate([
            'top' => 'required|integer|min:1|max:35',
            'metode_pembayaran' => 'required|in:TF,TN,VC',
        ]);

        $detail = MktIkatanDetail2027Kat2::where('no_pengajuan', $no_pengajuan)
            ->where('kode_pelanggan', $kode_pelanggan)
            ->firstOrFail();

        $isNewOutlet = $request->boolean('is_new_outlet');
        $bulanDaftar = (int) ($request->bulan_daftar ?? 1);
        $isMitra = $request->boolean('is_mitra_distribusi');
        $namaMitra = $isMitra ? trim((string) $request->nama_mitra) : null;

        $qtyMap = [
            'BR20'  => $isNewOutlet ? 0.0 : max(0, (float) ($request->qty_br20 ?? $detail->qty_br20)),
            'BR500' => $isNewOutlet ? 0.0 : max(0, (float) ($request->qty_br500 ?? $detail->qty_br500)),
            'SC'    => $isNewOutlet ? 0.0 : max(0, (float) ($request->qty_sc ?? $detail->qty_sc)),
            'SP8'   => $isNewOutlet ? 0.0 : max(0, (float) ($request->qty_sp8 ?? $detail->qty_sp8)),
            'CO2'   => $isNewOutlet ? 0.0 : max(0, (float) ($request->qty_co2 ?? $detail->qty_co2)),
        ];

        $calc = $this->computeTargetAndReward($qtyMap, $isNewOutlet, $bulanDaftar);

        $detail->update([
            'is_new_outlet' => $isNewOutlet,
            'bulan_daftar' => $bulanDaftar,
            'is_mitra_distribusi' => $isMitra,
            'nama_mitra' => $namaMitra,
            'qty_br20' => $qtyMap['BR20'],
            'qty_br500' => $qtyMap['BR500'],
            'qty_sc' => $qtyMap['SC'],
            'qty_sp8' => $qtyMap['SP8'],
            'qty_co2' => $qtyMap['CO2'],
            'baseline_qty' => $calc['baseline_qty'],
            'growth_percent' => $calc['growth_percent'],
            'growth_qty' => $calc['growth_qty'],
            'total_target_qty' => $calc['total_target_qty'],
            'reward_estimasi' => $calc['reward_estimasi'],
            'top' => $request->top,
            'metode_pembayaran' => $request->metode_pembayaran,
        ]);

        return Redirect::back()->with(messageSuccess('Data peserta berhasil diperbarui.'));
    }

    public function uploadfile($no_pengajuan, $kode_pelanggan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $kode_pelanggan = Crypt::decrypt($kode_pelanggan);

        $detail = MktIkatanDetail2027Kat2::where('no_pengajuan', $no_pengajuan)
            ->where('kode_pelanggan', $kode_pelanggan)
            ->firstOrFail();

        return view('worksheetom.programikatan2027_kat2.uploadfile', [
            'detail' => $detail,
        ]);
    }

    public function updatefile(Request $request, $no_pengajuan, $kode_pelanggan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $kode_pelanggan = Crypt::decrypt($kode_pelanggan);

        $request->validate([
            'file_doc' => 'required|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $detail = MktIkatanDetail2027Kat2::where('no_pengajuan', $no_pengajuan)
            ->where('kode_pelanggan', $kode_pelanggan)
            ->firstOrFail();

        $file = $request->file('file_doc');
        $fileName = $no_pengajuan . '-' . $kode_pelanggan . '.' . $file->getClientOriginalExtension();
        $destinationPath = '/public/programikatan2027_kat2';

        if ($detail->file_doc && Storage::exists($destinationPath . '/' . $detail->file_doc)) {
            Storage::delete($destinationPath . '/' . $detail->file_doc);
        }

        $file->storeAs($destinationPath, $fileName);
        $detail->update(['file_doc' => $fileName]);

        return Redirect::back()->with(messageSuccess('Dokumen kesepakatan berhasil diunggah.'));
    }

    public function deletepelanggan($no_pengajuan, $kode_pelanggan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $kode_pelanggan = Crypt::decrypt($kode_pelanggan);

        $detail = MktIkatanDetail2027Kat2::where('no_pengajuan', $no_pengajuan)
            ->where('kode_pelanggan', $kode_pelanggan)
            ->firstOrFail();

        if ($detail->file_doc && Storage::exists('/public/programikatan2027_kat2/' . $detail->file_doc)) {
            Storage::delete('/public/programikatan2027_kat2/' . $detail->file_doc);
        }

        $detail->delete();
        return Redirect::back()->with(messageSuccess('Peserta berhasil dihapus dari pengajuan.'));
    }

    public function destroy($no_pengajuan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        DB::beginTransaction();
        try {
            $details = MktIkatanDetail2027Kat2::where('no_pengajuan', $no_pengajuan)->get();
            foreach ($details as $d) {
                if ($d->file_doc && Storage::exists('/public/programikatan2027_kat2/' . $d->file_doc)) {
                    Storage::delete('/public/programikatan2027_kat2/' . $d->file_doc);
                }
            }
            MktIkatanDetail2027Kat2::where('no_pengajuan', $no_pengajuan)->delete();
            MktIkatan2027Kat2::where('no_pengajuan', $no_pengajuan)->delete();
            DB::commit();
            return Redirect::back()->with(messageSuccess('Pengajuan Program Kategori 2 berhasil dihapus.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }

    public function approve($no_pengajuan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $programikatan = MktIkatan2027Kat2::where('no_pengajuan', $no_pengajuan)
            ->join('program_ikatan', 'mkt_ikatan_2027_kat2.kode_program', '=', 'program_ikatan.kode_program')
            ->join('cabang', 'mkt_ikatan_2027_kat2.kode_cabang', '=', 'cabang.kode_cabang')
            ->select('mkt_ikatan_2027_kat2.*', 'program_ikatan.nama_program', 'cabang.nama_cabang')
            ->firstOrFail();

        $detail = MktIkatanDetail2027Kat2::join('pelanggan', 'mkt_ikatan_detail_2027_kat2.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->where('mkt_ikatan_detail_2027_kat2.no_pengajuan', $no_pengajuan)
            ->select('mkt_ikatan_detail_2027_kat2.*', 'pelanggan.nama_pelanggan')
            ->get();

        return view('worksheetom.programikatan2027_kat2.approve', [
            'programikatan' => $programikatan,
            'detail' => $detail,
        ]);
    }

    public function storeapprove(Request $request, $no_pengajuan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $user = User::findOrFail(auth()->user()->id);
        $programikatan = MktIkatan2027Kat2::where('no_pengajuan', $no_pengajuan)->firstOrFail();

        if (isset($request->decline)) {
            $programikatan->update(['status' => '2']);
            return Redirect::back()->with(messageSuccess('Pengajuan Program Kategori 2 ditolak.'));
        }

        if ($user->hasRole('operation manager')) {
            $programikatan->update(['om' => $user->id]);
        } elseif ($user->hasRole('regional sales manager')) {
            $programikatan->update(['rsm' => $user->id]);
        } elseif ($user->hasRole('gm marketing')) {
            $programikatan->update(['gm' => $user->id]);
        } elseif ($user->hasRole('direktur')) {
            $programikatan->update(['direktur' => $user->id, 'status' => '1']);
        } else {
            $programikatan->update([
                'om' => $programikatan->om ?? $user->id,
                'rsm' => $programikatan->rsm ?? $user->id,
                'gm' => $programikatan->gm ?? $user->id,
                'direktur' => $user->id,
                'status' => '1',
            ]);
        }

        return Redirect::back()->with(messageSuccess('Pengajuan Program Kategori 2 berhasil disetujui.'));
    }

    public function cetak($no_pengajuan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $programikatan = MktIkatan2027Kat2::where('no_pengajuan', $no_pengajuan)
            ->join('program_ikatan', 'mkt_ikatan_2027_kat2.kode_program', '=', 'program_ikatan.kode_program')
            ->join('cabang', 'mkt_ikatan_2027_kat2.kode_cabang', '=', 'cabang.kode_cabang')
            ->select('mkt_ikatan_2027_kat2.*', 'program_ikatan.nama_program', 'cabang.nama_cabang')
            ->firstOrFail();

        $detail = MktIkatanDetail2027Kat2::join('pelanggan', 'mkt_ikatan_detail_2027_kat2.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->where('mkt_ikatan_detail_2027_kat2.no_pengajuan', $no_pengajuan)
            ->select('mkt_ikatan_detail_2027_kat2.*', 'pelanggan.nama_pelanggan', 'pelanggan.alamat_pelanggan')
            ->get();

        return view('worksheetom.programikatan2027_kat2.cetak', [
            'programikatan' => $programikatan,
            'detail' => $detail,
        ]);
    }

    public function cetakkesepakatan($no_pengajuan, $kode_pelanggan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $kode_pelanggan = Crypt::decrypt($kode_pelanggan);

        $programikatan = MktIkatan2027Kat2::where('no_pengajuan', $no_pengajuan)
            ->join('program_ikatan', 'mkt_ikatan_2027_kat2.kode_program', '=', 'program_ikatan.kode_program')
            ->join('cabang', 'mkt_ikatan_2027_kat2.kode_cabang', '=', 'cabang.kode_cabang')
            ->select('mkt_ikatan_2027_kat2.*', 'program_ikatan.nama_program', 'cabang.nama_cabang')
            ->firstOrFail();

        $detail = MktIkatanDetail2027Kat2::join('pelanggan', 'mkt_ikatan_detail_2027_kat2.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->where('mkt_ikatan_detail_2027_kat2.no_pengajuan', $no_pengajuan)
            ->where('mkt_ikatan_detail_2027_kat2.kode_pelanggan', $kode_pelanggan)
            ->select('mkt_ikatan_detail_2027_kat2.*', 'pelanggan.nama_pelanggan', 'pelanggan.alamat_pelanggan', 'pelanggan.no_hp_pelanggan')
            ->firstOrFail();

        return view('worksheetom.programikatan2027_kat2.cetakkesepakatan', [
            'programikatan' => $programikatan,
            'detail' => $detail,
        ]);
    }
}
