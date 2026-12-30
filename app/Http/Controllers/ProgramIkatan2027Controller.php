<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Detailpenjualan;
use App\Models\MktIkatan2027;
use App\Models\MktIkatan2027RewardMatrix;
use App\Models\MktIkatan2027Tier;
use App\Models\MktIkatanDetail2027;
use App\Models\Pelanggan;
use App\Models\Programikatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class ProgramIkatan2027Controller extends Controller
{
    /**
     * Load dynamic baseline tiers, growth tiers, and reward matrix from DB (fallback to config).
     */
    private function getSkemaData(?string $kodeProgram = null): array
    {
        $kodeProgram = $kodeProgram ?: config('programikatan2027.kode_program_default', 'PRIK271');

        $dbTiers = MktIkatan2027Tier::where('kode_program', $kodeProgram)
            ->orderBy('tier_ke')
            ->get();

        $dbMatrix = MktIkatan2027RewardMatrix::where('kode_program', $kodeProgram)
            ->orderBy('tier_ke')
            ->orderBy('growth_target')
            ->get();

        if ($dbTiers->isEmpty() || $dbMatrix->isEmpty()) {
            return [
                'baseline_tiers' => config('programikatan2027.baseline_tiers'),
                'growth_tiers' => config('programikatan2027.growth_tiers'),
                'reward_matrix' => config('programikatan2027.reward_matrix'),
            ];
        }

        $baselineTiers = [];
        foreach ($dbTiers as $t) {
            $baselineTiers[(int) $t->tier_ke] = [
                'id' => (int) $t->id,
                'min' => (int) $t->min_omzet,
                'max' => $t->max_omzet !== null ? (int) $t->max_omzet : null,
                'label' => $t->label,
                'is_new_outlet' => (bool) $t->is_new_outlet,
            ];
        }

        $growthTiers = $dbMatrix->pluck('growth_target')->unique()->sort()->values()->map(fn ($v) => (int) $v)->all();

        $rewardMatrix = [];
        foreach ($dbMatrix as $m) {
            $rewardMatrix[(int) $m->tier_ke][(int) $m->growth_target] = (int) $m->reward;
        }

        return [
            'baseline_tiers' => $baselineTiers,
            'growth_tiers' => $growthTiers,
            'reward_matrix' => $rewardMatrix,
        ];
    }

    /**
     * Resolve baseline tier index & label from 6-month baseline omzet.
     */
    private function resolveBaselineTier(int $baselineOmzet, bool $isNewOutlet = false, ?string $kodeProgram = null): array
    {
        $skema = $this->getSkemaData($kodeProgram);
        $tiers = $skema['baseline_tiers'];
        $newTier = $tiers[0] ?? ['label' => 'New Outlet', 'min' => 0, 'max' => 2999999];

        if ($isNewOutlet || $baselineOmzet < (int) (($tiers[1]['min'] ?? 3000000))) {
            return [
                'tier_id' => $newTier['id'] ?? null,
                'tier' => 0,
                'label' => $newTier['label'],
                'is_new_outlet' => true,
            ];
        }

        $lastTierIdx = 0;
        foreach ($tiers as $tierIndex => $range) {
            if ((int) $tierIndex === 0) {
                continue;
            }
            $lastTierIdx = (int) $tierIndex;
            $min = (int) $range['min'];
            $max = $range['max'] !== null ? (int) $range['max'] : null;
            if ($baselineOmzet >= $min && ($max === null || $baselineOmzet <= $max)) {
                return [
                    'tier_id' => $range['id'] ?? null,
                    'tier' => (int) $tierIndex,
                    'label' => $range['label'],
                    'is_new_outlet' => false,
                ];
            }
        }

        return [
            'tier_id' => $tiers[$lastTierIdx]['id'] ?? null,
            'tier' => $lastTierIdx,
            'label' => $tiers[$lastTierIdx]['label'] ?? 'UP',
            'is_new_outlet' => false,
        ];
    }

    /**
     * Lookup fixed reward from 2027 matrix by baseline tier and growth target.
     */
    private function resolveReward(int $baselineTier, int $growthTarget, ?string $kodeProgram = null): int
    {
        $skema = $this->getSkemaData($kodeProgram);
        return (int) ($skema['reward_matrix'][$baselineTier][$growthTarget] ?? 0);
    }

    public function index(Request $request)
    {
        $user = User::find(auth()->user()->id);
        $roles_access_all_cabang = config('global.roles_access_all_cabang');

        $query = MktIkatan2027::query()
            ->join('cabang', 'mkt_ikatan_2027.kode_cabang', '=', 'cabang.kode_cabang')
            ->join('program_ikatan', 'mkt_ikatan_2027.kode_program', '=', 'program_ikatan.kode_program')
            ->orderBy('mkt_ikatan_2027.no_pengajuan', 'desc')
            ->select(
                'mkt_ikatan_2027.*',
                'cabang.nama_cabang',
                'program_ikatan.nama_program',
                DB::raw('(SELECT COUNT(*) FROM mkt_ikatan_detail_2027 d WHERE d.no_pengajuan = mkt_ikatan_2027.no_pengajuan) as jumlah_pelanggan'),
                DB::raw('(SELECT COALESCE(SUM(d.reward_estimasi), 0) FROM mkt_ikatan_detail_2027 d WHERE d.no_pengajuan = mkt_ikatan_2027.no_pengajuan) as total_reward_estimasi')
            );

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $query->where('cabang.kode_regional', auth()->user()->kode_regional);
            } else {
                $query->where('mkt_ikatan_2027.kode_cabang', auth()->user()->kode_cabang);
            }
        }

        if (!empty($request->kode_cabang)) {
            $query->where('mkt_ikatan_2027.kode_cabang', $request->kode_cabang);
        }

        if (!empty($request->dari) && !empty($request->sampai)) {
            $query->whereBetween('mkt_ikatan_2027.tanggal', [$request->dari, $request->sampai]);
        }

        if (!empty($request->no_pengajuan)) {
            $query->where('mkt_ikatan_2027.no_pengajuan', 'like', '%' . $request->no_pengajuan . '%');
        }

        $pendingCountQuery = clone $query;
        if ($user->hasRole('operation manager')) {
            $pendingCountQuery->whereNull('mkt_ikatan_2027.om')->where('mkt_ikatan_2027.status', '0');
        } elseif ($user->hasRole('regional sales manager')) {
            $pendingCountQuery->whereNotNull('mkt_ikatan_2027.om')->whereNull('mkt_ikatan_2027.rsm')->where('mkt_ikatan_2027.status', '0');
        } elseif ($user->hasRole('gm marketing')) {
            $pendingCountQuery->whereNotNull('mkt_ikatan_2027.rsm')->whereNull('mkt_ikatan_2027.gm')->where('mkt_ikatan_2027.status', '0');
        } elseif ($user->hasRole('direktur')) {
            $pendingCountQuery->whereNotNull('mkt_ikatan_2027.gm')->whereNull('mkt_ikatan_2027.direktur')->where('mkt_ikatan_2027.status', '0');
        } else {
            $pendingCountQuery->where('mkt_ikatan_2027.status', '0');
        }
        $pendingCount = $pendingCountQuery->count();

        $status = $request->has('status') ? $request->status : '0';

        if ($status == '0') {
            if ($user->hasRole('operation manager')) {
                $query->whereNull('mkt_ikatan_2027.om')->where('mkt_ikatan_2027.status', '0');
            } elseif ($user->hasRole('regional sales manager')) {
                $query->whereNotNull('mkt_ikatan_2027.om')->whereNull('mkt_ikatan_2027.rsm')->where('mkt_ikatan_2027.status', '0');
            } elseif ($user->hasRole('gm marketing')) {
                $query->whereNotNull('mkt_ikatan_2027.rsm')->whereNull('mkt_ikatan_2027.gm')->where('mkt_ikatan_2027.status', '0');
            } elseif ($user->hasRole('direktur')) {
                $query->whereNotNull('mkt_ikatan_2027.gm')->whereNull('mkt_ikatan_2027.direktur')->where('mkt_ikatan_2027.status', '0');
            } else {
                $query->where('mkt_ikatan_2027.status', '0');
            }
        } elseif ($status == '1') {
            if ($user->hasRole('operation manager')) {
                $query->whereNotNull('mkt_ikatan_2027.om');
            } elseif ($user->hasRole('regional sales manager')) {
                $query->whereNotNull('mkt_ikatan_2027.rsm');
            } elseif ($user->hasRole('gm marketing')) {
                $query->whereNotNull('mkt_ikatan_2027.gm');
            } elseif ($user->hasRole('direktur')) {
                $query->whereNotNull('mkt_ikatan_2027.direktur');
            } else {
                $query->where('mkt_ikatan_2027.status', '1');
            }
        } elseif ($status == '2') {
            $query->where('mkt_ikatan_2027.status', '2');
        }

        $ajuanprogramikatan = $query->paginate(15);
        $ajuanprogramikatan->appends(request()->all());

        $cbg = new Cabang();
        return view('worksheetom.programikatan2027.index', [
            'user' => $user,
            'cabang' => $cbg->getCabang(),
            'ajuanprogramikatan' => $ajuanprogramikatan,
            'pendingCount' => $pendingCount,
            'roles_access_all_cabang' => $roles_access_all_cabang,
        ]);
    }

    public function ketentuanSimulasi()
    {
        $skema = $this->getSkemaData();
        return view('worksheetom.programikatan2027.ketentuan_simulasi', [
            'baseline_tiers' => $skema['baseline_tiers'],
            'growth_tiers' => $skema['growth_tiers'],
            'reward_matrix' => $skema['reward_matrix'],
            'produk_target' => config('programikatan2027.produk_target', []),
            'top_max' => config('programikatan2027.top_max', 35),
        ]);
    }

    public function create()
    {
        $cbg = new Cabang();
        return view('worksheetom.programikatan2027.create', [
            'cabang' => $cbg->getCabang(),
            'list_bulan' => config('global.list_bulan'),
            'roles_access_all_cabang' => config('global.roles_access_all_cabang'),
            'kode_program_default' => config('programikatan2027.kode_program_default'),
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
        $kode_program = config('programikatan2027.kode_program_default', 'PRIK271');

        // Ensure master program_ikatan row exists
        Programikatan::firstOrCreate(
            ['kode_program' => $kode_program],
            [
                'nama_program' => 'PROGRAM IKATAN TARGET PRODUK 2027',
                'produk' => json_encode(config('programikatan2027.produk_target')),
                'keterangan' => 'Program Ikatan Target Produk 2027 (BB, DEP, BP500, SP, SP500, P1000, PP500)',
                'status' => 1,
            ]
        );

        $tahun = date('Y', strtotime($request->tanggal));
        $lastajuan = MktIkatan2027::select('no_pengajuan')
            ->whereRaw('YEAR(tanggal) = ?', [$tahun])
            ->where('kode_cabang', $kode_cabang)
            ->orderBy('no_pengajuan', 'desc')
            ->first();
        $lastno_pengajuan = $lastajuan ? $lastajuan->no_pengajuan : '';
        $no_pengajuan = buatkode($lastno_pengajuan, 'IK27' . $kode_cabang . substr($tahun, 2, 2), 4);

        try {
            MktIkatan2027::create([
                'no_pengajuan' => $no_pengajuan,
                'nomor_dokumen' => $no_pengajuan,
                'tanggal' => $request->tanggal,
                'kode_program' => $kode_program,
                'kode_cabang' => $kode_cabang,
                'periode_dari' => $periode_dari,
                'periode_sampai' => $periode_sampai,
                'semester' => $request->pilih_semester,
            ]);

            return Redirect::route('programikatan2027.setajuanprogramikatan', Crypt::encrypt($no_pengajuan))
                ->with(messageSuccess('Pengajuan Program 2027 berhasil dibuat. Silakan tambahkan peserta.'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }

    public function setajuanprogramikatan($no_pengajuan)
    {
        $user = User::find(auth()->user()->id);
        $no_pengajuan = Crypt::decrypt($no_pengajuan);

        $programikatan = MktIkatan2027::where('no_pengajuan', $no_pengajuan)
            ->join('program_ikatan', 'mkt_ikatan_2027.kode_program', '=', 'program_ikatan.kode_program')
            ->join('cabang', 'mkt_ikatan_2027.kode_cabang', '=', 'cabang.kode_cabang')
            ->select('mkt_ikatan_2027.*', 'program_ikatan.nama_program', 'program_ikatan.produk', 'cabang.nama_cabang')
            ->firstOrFail();

        $detail = MktIkatanDetail2027::join('pelanggan', 'mkt_ikatan_detail_2027.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->where('mkt_ikatan_detail_2027.no_pengajuan', $no_pengajuan)
            ->select('mkt_ikatan_detail_2027.*', 'pelanggan.nama_pelanggan', 'pelanggan.alamat_pelanggan')
            ->orderBy('mkt_ikatan_detail_2027.id', 'desc')
            ->get();

        return view('worksheetom.programikatan2027.setajuanprogramikatan', [
            'programikatan' => $programikatan,
            'detail' => $detail,
            'user' => $user,
        ]);
    }

    public function tambahpelanggan($no_pengajuan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $ajuanprogramikatan = MktIkatan2027::where('no_pengajuan', $no_pengajuan)->firstOrFail();
        $skema = $this->getSkemaData($ajuanprogramikatan->kode_program);

        return view('worksheetom.programikatan2027.tambahpelanggan', [
            'ajuanprogramikatan' => $ajuanprogramikatan,
            'growth_tiers' => $skema['growth_tiers'],
            'baseline_tiers' => $skema['baseline_tiers'],
            'reward_matrix' => $skema['reward_matrix'],
        ]);
    }

    public function getPelangganJson(Request $request, $no_pengajuan)
    {
        if ($request->ajax()) {
            $no_pengajuan = Crypt::decrypt($no_pengajuan);
            $ajuanprogramikatan = MktIkatan2027::where('no_pengajuan', $no_pengajuan)->firstOrFail();
            $semester = $ajuanprogramikatan->semester;
            $tahun = date('Y', strtotime($ajuanprogramikatan->tanggal));

            $query = Pelanggan::select('kode_pelanggan', 'nama_pelanggan', 'alamat_pelanggan', 'no_hp_pelanggan', 'status_aktif_pelanggan')
                ->where('kode_cabang', $ajuanprogramikatan->kode_cabang)
                ->whereNotIn('kode_pelanggan', function ($q) use ($semester, $tahun) {
                    $q->select('kode_pelanggan')
                        ->from('mkt_ikatan_detail_2027')
                        ->join('mkt_ikatan_2027', 'mkt_ikatan_detail_2027.no_pengajuan', '=', 'mkt_ikatan_2027.no_pengajuan')
                        ->where('semester', $semester)
                        ->whereRaw('YEAR(tanggal) = ?', [$tahun])
                        ->where('mkt_ikatan_2027.status', '!=', '2');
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
     * Fetch 6-month baseline omzet (Jul-Dec 2026) = Qty per product * active new price
     * using the customer's last transaction price category and customer's branch.
     */
    public function getBaselinePelanggan($kode_pelanggan)
    {
        $kode_pelanggan = Crypt::decrypt($kode_pelanggan);
        $pelanggan = Pelanggan::where('kode_pelanggan', $kode_pelanggan)->firstOrFail();

        $produk = config('programikatan2027.produk_target');
        $dari = config('programikatan2027.baseline_histori_dari', '2026-07-01');
        $sampai = config('programikatan2027.baseline_histori_sampai', '2026-12-31');

        // 1. Cek kategori harga & status_ppn dari transaksi terakhir pelanggan (non-promosi & non-sampel)
        $lastTx = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->where('marketing_penjualan.kode_pelanggan', $kode_pelanggan)
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan_detail.status_promosi', 0)
            ->where(function ($q) {
                $q->where('produk_harga.status_promo', '0')->orWhereNull('produk_harga.status_promo');
            })
            ->orderBy('marketing_penjualan.tanggal', 'desc')
            ->orderBy('marketing_penjualan.no_faktur', 'desc')
            ->select('produk_harga.kode_kategori_salesman', 'produk_harga.status_ppn')
            ->first();

        $kategoriHarga = $lastTx->kode_kategori_salesman ?? 'TO';
        $lastPpn = $lastTx->status_ppn ?? null;

        // 2. Hitung total Qty (dus) 6 bulan (Jul-Des 2026) per produk target (non-promosi & non-sampel)
        $qtyPerProduk = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->join('produk', 'produk_harga.kode_produk', '=', 'produk.kode_produk')
            ->whereIn('produk_harga.kode_produk', $produk)
            ->where('marketing_penjualan.kode_pelanggan', $kode_pelanggan)
            ->whereBetween('marketing_penjualan.tanggal', [$dari, $sampai])
            ->where('marketing_penjualan_detail.status_promosi', 0)
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where(function ($q) {
                $q->where('produk_harga.status_promo', '0')->orWhereNull('produk_harga.status_promo');
            })
            ->select(
                'produk.kode_produk',
                'produk.nama_produk',
                DB::raw('SUM(marketing_penjualan_detail.jumlah / NULLIF(produk.isi_pcs_dus, 0)) as qty_dus')
            )
            ->groupBy('produk.kode_produk', 'produk.nama_produk')
            ->get();

        // 3. Kalikan Qty 6 bln tiap produk dengan harga baru aktif sesuai cabang pelanggan & kategori harga terakhir
        $baselineOmzet = 0;
        $rincian = [];

        foreach ($qtyPerProduk as $row) {
            $qtyDus = (float) $row->qty_dus;

            $findActivePrice = function ($kategori) use ($pelanggan, $row, $kode_pelanggan, $lastPpn) {
                $q = DB::table('produk_harga')
                    ->where('kode_cabang', $pelanggan->kode_cabang)
                    ->where('kode_produk', $row->kode_produk)
                    ->where('kode_kategori_salesman', $kategori)
                    ->where('status_aktif_harga', '1')
                    ->where('status_promo', '0')
                    ->where(function ($sub) use ($kode_pelanggan) {
                        $sub->where('kode_pelanggan', $kode_pelanggan)
                            ->orWhereNull('kode_pelanggan');
                    })
                    ->orderByRaw('CASE WHEN kode_pelanggan = ? THEN 0 ELSE 1 END', [$kode_pelanggan]);

                if ($lastPpn !== null) {
                    $q->orderByRaw('CASE WHEN status_ppn = ? THEN 0 ELSE 1 END', [$lastPpn]);
                }

                return $q->first();
            };

            $hargaBaru = $findActivePrice($kategoriHarga) ?? $findActivePrice('TO');
            $hargaDus = $hargaBaru ? (int) $hargaBaru->harga_dus : 0;
            $subtotal = (int) round($qtyDus * $hargaDus);
            $baselineOmzet += $subtotal;

            $rincian[] = [
                'kode_produk' => $row->kode_produk,
                'nama_produk' => $row->nama_produk,
                'qty_dus' => round($qtyDus, 2),
                'harga_dus' => $hargaDus,
                'subtotal' => $subtotal,
            ];
        }

        $tierInfo = $this->resolveBaselineTier($baselineOmzet);

        return response()->json([
            'success' => true,
            'data' => [
                'kode_pelanggan' => $pelanggan->kode_pelanggan,
                'nama_pelanggan' => $pelanggan->nama_pelanggan,
                'kode_cabang' => $pelanggan->kode_cabang,
                'kategori_harga' => $kategoriHarga,
                'baseline_omzet' => $baselineOmzet,
                'tier_id' => $tierInfo['tier_id'],
                'baseline_tier' => $tierInfo['tier'],
                'baseline_tier_label' => $tierInfo['label'],
                'is_new_outlet' => $tierInfo['is_new_outlet'],
                'rincian' => $rincian,
            ],
        ]);
    }

    public function storepelanggan(Request $request, $no_pengajuan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $ajuan = MktIkatan2027::where('no_pengajuan', $no_pengajuan)->firstOrFail();
        $skema = $this->getSkemaData($ajuan->kode_program);
        $growthList = implode(',', $skema['growth_tiers']);

        $request->validate([
            'kode_pelanggan' => 'required',
            'baseline_omzet' => 'required',
            'growth_target' => 'required|in:' . $growthList,
            'top' => 'required|integer|min:0|max:35',
            'metode_pembayaran' => 'required|in:TF,TN',
        ]);

        $cek = MktIkatanDetail2027::join('mkt_ikatan_2027', 'mkt_ikatan_detail_2027.no_pengajuan', '=', 'mkt_ikatan_2027.no_pengajuan')
            ->where('mkt_ikatan_2027.kode_program', $ajuan->kode_program)
            ->where('mkt_ikatan_2027.semester', $ajuan->semester)
            ->whereRaw('YEAR(mkt_ikatan_2027.tanggal) = ?', [date('Y', strtotime($ajuan->tanggal))])
            ->where('mkt_ikatan_2027.status', '!=', '2')
            ->where('mkt_ikatan_detail_2027.kode_pelanggan', $request->kode_pelanggan)
            ->first();

        if ($cek) {
            return Redirect::back()->with(messageError('Pelanggan sudah terdaftar pada program ini.'));
        }

        $isNewOutlet = $request->boolean('is_new_outlet');
        $baselineOmzet = $isNewOutlet ? 0 : (int) toNumber($request->baseline_omzet);
        $growthTarget = (int) $request->growth_target;
        $tierInfo = $this->resolveBaselineTier($baselineOmzet, $isNewOutlet, $ajuan->kode_program);
        $rewardEstimasi = $this->resolveReward($tierInfo['tier'], $growthTarget, $ajuan->kode_program);
        $totalTargetOmzet = $baselineOmzet + $growthTarget;

        $file = null;
        if ($request->hasFile('file_doc')) {
            $file_name = $no_pengajuan . '-' . $request->kode_pelanggan . '.' . $request->file('file_doc')->getClientOriginalExtension();
            $request->file('file_doc')->storeAs('/public/programikatan2027', $file_name);
            $file = $file_name;
        }

        try {
            MktIkatanDetail2027::create([
                'no_pengajuan' => $no_pengajuan,
                'kode_pelanggan' => $request->kode_pelanggan,
                'tier_id' => $tierInfo['tier_id'],
                'is_new_outlet' => $tierInfo['is_new_outlet'],
                'baseline_omzet' => $baselineOmzet,
                'baseline_tier' => $tierInfo['tier'],
                'baseline_tier_label' => $tierInfo['label'],
                'growth_target' => $growthTarget,
                'total_target_omzet' => $totalTargetOmzet,
                'reward_estimasi' => $rewardEstimasi,
                'top' => (int) $request->top,
                'metode_pembayaran' => $request->metode_pembayaran,
                'file_doc' => $file,
                'status' => '1',
            ]);

            return Redirect::back()->with(messageSuccess('Peserta Program 2027 berhasil ditambahkan.'));
        } catch (\Exception $e) {
            if ($file) {
                Storage::delete('/public/programikatan2027/' . $file);
            }
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }

    public function editpelanggan($no_pengajuan, $kode_pelanggan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $kode_pelanggan = Crypt::decrypt($kode_pelanggan);

        $ajuanprogramikatan = MktIkatan2027::where('no_pengajuan', $no_pengajuan)->firstOrFail();
        $detail = MktIkatanDetail2027::where('no_pengajuan', $no_pengajuan)
            ->join('pelanggan', 'mkt_ikatan_detail_2027.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->where('mkt_ikatan_detail_2027.kode_pelanggan', $kode_pelanggan)
            ->select('mkt_ikatan_detail_2027.*', 'pelanggan.nama_pelanggan')
            ->firstOrFail();

        $skema = $this->getSkemaData($ajuanprogramikatan->kode_program);

        return view('worksheetom.programikatan2027.editpelanggan', [
            'ajuanprogramikatan' => $ajuanprogramikatan,
            'detail' => $detail,
            'growth_tiers' => $skema['growth_tiers'],
            'baseline_tiers' => $skema['baseline_tiers'],
            'reward_matrix' => $skema['reward_matrix'],
        ]);
    }

    public function updatepelanggan(Request $request, $no_pengajuan, $kode_pelanggan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $kode_pelanggan = Crypt::decrypt($kode_pelanggan);
        $ajuan = MktIkatan2027::where('no_pengajuan', $no_pengajuan)->firstOrFail();
        $skema = $this->getSkemaData($ajuan->kode_program);
        $growthList = implode(',', $skema['growth_tiers']);

        $request->validate([
            'growth_target' => 'required|in:' . $growthList,
            'top' => 'required|integer|min:0|max:35',
            'metode_pembayaran' => 'required|in:TF,TN',
        ]);

        $detail = MktIkatanDetail2027::where('no_pengajuan', $no_pengajuan)
            ->where('kode_pelanggan', $kode_pelanggan)
            ->firstOrFail();

        $isNewOutlet = $request->boolean('is_new_outlet');
        $baselineOmzet = $isNewOutlet ? 0 : (int) $detail->baseline_omzet;
        $growthTarget = (int) $request->growth_target;
        $tierInfo = $this->resolveBaselineTier($baselineOmzet, $isNewOutlet, $ajuan->kode_program);
        $rewardEstimasi = $this->resolveReward($tierInfo['tier'], $growthTarget, $ajuan->kode_program);
        $totalTargetOmzet = $baselineOmzet + $growthTarget;

        try {
            MktIkatanDetail2027::where('no_pengajuan', $no_pengajuan)
                ->where('kode_pelanggan', $kode_pelanggan)
                ->update([
                    'tier_id' => $tierInfo['tier_id'],
                    'is_new_outlet' => $tierInfo['is_new_outlet'],
                    'baseline_tier' => $tierInfo['tier'],
                    'baseline_tier_label' => $tierInfo['label'],
                    'growth_target' => $growthTarget,
                    'total_target_omzet' => $totalTargetOmzet,
                    'reward_estimasi' => $rewardEstimasi,
                    'top' => (int) $request->top,
                    'metode_pembayaran' => $request->metode_pembayaran,
                ]);

            return Redirect::back()->with(messageSuccess('Data peserta berhasil diperbarui.'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }

    public function uploadfile($no_pengajuan, $kode_pelanggan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $kode_pelanggan = Crypt::decrypt($kode_pelanggan);

        $detail = MktIkatanDetail2027::where('no_pengajuan', $no_pengajuan)
            ->join('pelanggan', 'mkt_ikatan_detail_2027.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->where('mkt_ikatan_detail_2027.kode_pelanggan', $kode_pelanggan)
            ->select('mkt_ikatan_detail_2027.*', 'pelanggan.nama_pelanggan')
            ->firstOrFail();

        return view('worksheetom.programikatan2027.uploadfile', [
            'detail' => $detail,
        ]);
    }

    public function updatefile(Request $request, $no_pengajuan, $kode_pelanggan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $kode_pelanggan = Crypt::decrypt($kode_pelanggan);

        $request->validate([
            'file_doc' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        try {
            $detail = MktIkatanDetail2027::where('no_pengajuan', $no_pengajuan)
                ->where('kode_pelanggan', $kode_pelanggan)
                ->firstOrFail();

            if ($detail->file_doc) {
                Storage::delete('/public/programikatan2027/' . $detail->file_doc);
            }

            $file_name = $no_pengajuan . '-' . $kode_pelanggan . '.' . $request->file('file_doc')->getClientOriginalExtension();
            $request->file('file_doc')->storeAs('/public/programikatan2027', $file_name);

            MktIkatanDetail2027::where('no_pengajuan', $no_pengajuan)
                ->where('kode_pelanggan', $kode_pelanggan)
                ->update(['file_doc' => $file_name]);

            return Redirect::back()->with(messageSuccess('Dokumen kesepakatan berhasil diupload.'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }

    public function deletepelanggan($no_pengajuan, $kode_pelanggan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $kode_pelanggan = Crypt::decrypt($kode_pelanggan);

        try {
            $detail = MktIkatanDetail2027::where('no_pengajuan', $no_pengajuan)
                ->where('kode_pelanggan', $kode_pelanggan)
                ->first();

            if ($detail && $detail->file_doc) {
                Storage::delete('/public/programikatan2027/' . $detail->file_doc);
            }

            MktIkatanDetail2027::where('no_pengajuan', $no_pengajuan)
                ->where('kode_pelanggan', $kode_pelanggan)
                ->delete();

            return Redirect::back()->with(messageSuccess('Peserta berhasil dihapus.'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }

    public function destroy($no_pengajuan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        try {
            $details = MktIkatanDetail2027::where('no_pengajuan', $no_pengajuan)->get();
            foreach ($details as $d) {
                if ($d->file_doc) {
                    Storage::delete('/public/programikatan2027/' . $d->file_doc);
                }
            }
            MktIkatanDetail2027::where('no_pengajuan', $no_pengajuan)->delete();
            MktIkatan2027::where('no_pengajuan', $no_pengajuan)->delete();

            return Redirect::back()->with(messageSuccess('Pengajuan Program 2027 berhasil dihapus.'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }

    public function approve($no_pengajuan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $programikatan = MktIkatan2027::where('no_pengajuan', $no_pengajuan)
            ->join('program_ikatan', 'mkt_ikatan_2027.kode_program', '=', 'program_ikatan.kode_program')
            ->join('cabang', 'mkt_ikatan_2027.kode_cabang', '=', 'cabang.kode_cabang')
            ->select('mkt_ikatan_2027.*', 'program_ikatan.nama_program', 'cabang.nama_cabang')
            ->firstOrFail();

        $detail = MktIkatanDetail2027::join('pelanggan', 'mkt_ikatan_detail_2027.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->where('mkt_ikatan_detail_2027.no_pengajuan', $no_pengajuan)
            ->select('mkt_ikatan_detail_2027.*', 'pelanggan.nama_pelanggan')
            ->get();

        return view('worksheetom.programikatan2027.approve', [
            'programikatan' => $programikatan,
            'detail' => $detail,
        ]);
    }

    public function storeapprove(Request $request, $no_pengajuan)
    {
        $user = User::find(auth()->user()->id);
        $field = null;
        if ($user->hasRole('operation manager')) {
            $field = 'om';
        } elseif ($user->hasRole('regional sales manager')) {
            $field = 'rsm';
        } elseif ($user->hasRole('gm marketing')) {
            $field = 'gm';
        } elseif ($user->hasRole('direktur')) {
            $field = 'direktur';
        }

        if ($request->has('decline')) {
            $status = '2';
        } elseif ($request->has('cancel')) {
            $status = '0';
        } else {
            $status = ($user->hasRole('direktur') || $user->hasRole('super admin')) ? '1' : '0';
        }

        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        try {
            if ($user->hasRole('super admin') || !$field) {
                MktIkatan2027::where('no_pengajuan', $no_pengajuan)->update(['status' => $status]);
            } else {
                $updateData = ['status' => $status];
                $updateData[$field] = $request->has('cancel') ? null : auth()->user()->id;
                MktIkatan2027::where('no_pengajuan', $no_pengajuan)->update($updateData);
            }

            return Redirect::back()->with(messageSuccess('Status approval berhasil diperbarui.'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }

    public function cetak($no_pengajuan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $programikatan = MktIkatan2027::where('no_pengajuan', $no_pengajuan)
            ->join('program_ikatan', 'mkt_ikatan_2027.kode_program', '=', 'program_ikatan.kode_program')
            ->join('cabang', 'mkt_ikatan_2027.kode_cabang', '=', 'cabang.kode_cabang')
            ->select('mkt_ikatan_2027.*', 'program_ikatan.nama_program', 'cabang.nama_cabang')
            ->firstOrFail();

        $detail = MktIkatanDetail2027::join('pelanggan', 'mkt_ikatan_detail_2027.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->where('mkt_ikatan_detail_2027.no_pengajuan', $no_pengajuan)
            ->select('mkt_ikatan_detail_2027.*', 'pelanggan.nama_pelanggan', 'pelanggan.alamat_pelanggan')
            ->get();

        return view('worksheetom.programikatan2027.cetak', [
            'programikatan' => $programikatan,
            'detail' => $detail,
        ]);
    }

    public function cetakkesepakatan($no_pengajuan, $kode_pelanggan)
    {
        $no_pengajuan = Crypt::decrypt($no_pengajuan);
        $kode_pelanggan = Crypt::decrypt($kode_pelanggan);

        $programikatan = MktIkatan2027::where('no_pengajuan', $no_pengajuan)
            ->join('program_ikatan', 'mkt_ikatan_2027.kode_program', '=', 'program_ikatan.kode_program')
            ->join('cabang', 'mkt_ikatan_2027.kode_cabang', '=', 'cabang.kode_cabang')
            ->select('mkt_ikatan_2027.*', 'program_ikatan.nama_program', 'cabang.nama_cabang')
            ->firstOrFail();

        $detail = MktIkatanDetail2027::join('pelanggan', 'mkt_ikatan_detail_2027.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->where('mkt_ikatan_detail_2027.no_pengajuan', $no_pengajuan)
            ->where('mkt_ikatan_detail_2027.kode_pelanggan', $kode_pelanggan)
            ->select('mkt_ikatan_detail_2027.*', 'pelanggan.nama_pelanggan', 'pelanggan.alamat_pelanggan', 'pelanggan.no_hp_pelanggan')
            ->firstOrFail();

        return view('worksheetom.programikatan2027.cetakkesepakatan', [
            'programikatan' => $programikatan,
            'detail' => $detail,
        ]);
    }

    public function skema()
    {
        $kodeProgram = config('programikatan2027.kode_program_default', 'PRIK271');
        $skema = $this->getSkemaData($kodeProgram);

        return view('worksheetom.programikatan2027.skema', [
            'kode_program' => $kodeProgram,
            'baseline_tiers' => $skema['baseline_tiers'],
            'growth_tiers' => $skema['growth_tiers'],
            'reward_matrix' => $skema['reward_matrix'],
        ]);
    }

    public function skemaUpdate(Request $request)
    {
        $kodeProgram = $request->input('kode_program', config('programikatan2027.kode_program_default', 'PRIK271'));
        $tiers = $request->input('tiers', []);
        $matrix = $request->input('matrix', []);

        DB::beginTransaction();
        try {
            foreach ($tiers as $tierKe => $t) {
                MktIkatan2027Tier::updateOrCreate(
                    ['kode_program' => $kodeProgram, 'tier_ke' => (int) $tierKe],
                    [
                        'label' => trim((string) ($t['label'] ?? 'Tier ' . $tierKe)),
                        'min_omzet' => (int) toNumber($t['min_omzet'] ?? 0),
                        'max_omzet' => isset($t['max_omzet']) && $t['max_omzet'] !== '' ? (int) toNumber($t['max_omzet']) : null,
                        'is_new_outlet' => ((int) $tierKe === 0),
                    ]
                );
            }

            foreach ($matrix as $tierKe => $growthMap) {
                foreach ($growthMap as $growthTarget => $reward) {
                    MktIkatan2027RewardMatrix::updateOrCreate(
                        [
                            'kode_program' => $kodeProgram,
                            'tier_ke' => (int) $tierKe,
                            'growth_target' => (int) $growthTarget,
                        ],
                        [
                            'reward' => (int) toNumber($reward),
                        ]
                    );
                }
            }

            DB::commit();
            return Redirect::route('programikatan2027.skema')->with(messageSuccess('Skema Tier & Matriks Reward 2027 berhasil diperbarui.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }
}
