<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\DetailPencairanProgramIkatan2027;
use App\Models\Detailpenjualan;
use App\Models\MktIkatan2027RewardMatrix;
use App\Models\MktIkatan2027Tier;
use App\Models\MktIkatanDetail2027;
use App\Models\PencairanProgramIkatan2027;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class PencairanProgramIkatan2027Controller extends Controller
{
    private function getSkemaData(?string $kodeProgram = null): array
    {
        $kodeProgram = $kodeProgram ?: config('programikatan2027.kode_program_default', 'PRIK271');

        $dbMatrix = MktIkatan2027RewardMatrix::where('kode_program', $kodeProgram)
            ->orderBy('tier_ke')
            ->orderBy('growth_target')
            ->get();

        if ($dbMatrix->isEmpty()) {
            return [
                'growth_tiers' => config('programikatan2027.growth_tiers'),
                'reward_matrix' => config('programikatan2027.reward_matrix'),
            ];
        }

        $growthTiers = $dbMatrix->pluck('growth_target')->unique()->sort()->values()->map(fn ($v) => (int) $v)->all();
        $rewardMatrix = [];
        foreach ($dbMatrix as $m) {
            $rewardMatrix[(int) $m->tier_ke][(int) $m->growth_target] = (int) $m->reward;
        }

        return [
            'growth_tiers' => $growthTiers,
            'reward_matrix' => $rewardMatrix,
        ];
    }

    /**
     * Compute 2027 reward based on baseline tier, growth agreement, and achieved growth.
     */
    private function calculateReward2027(int $baselineTier, int $growthKesepakatan, int $growthTercapai, array $skema): array
    {
        $growthTiers = $skema['growth_tiers'];
        $rewardMatrix = $skema['reward_matrix'];
        $minGrowth = !empty($growthTiers) ? (int) min($growthTiers) : 3000000;

        $achievedTier = null;
        foreach ($growthTiers as $gt) {
            if ($growthTercapai >= (int) $gt) {
                $achievedTier = (int) $gt;
            }
        }

        if ($achievedTier !== null) {
            $reward = (int) ($rewardMatrix[$baselineTier][$achievedTier] ?? 0);
            if ($achievedTier > $growthKesepakatan) {
                $status = 'Lampaui Target';
            } elseif ($achievedTier === $growthKesepakatan) {
                $status = 'Sesuai Target';
            } else {
                $status = 'Turun Tier';
            }
            return [
                'growth_tier_tercapai' => $achievedTier,
                'reward_hitung' => $reward,
                'status_pencapaian' => $status,
            ];
        }

        // Proportional rule: only when agreed target is smallest tier (3,000,000) and not achieved
        if ($growthKesepakatan === $minGrowth && $growthTercapai > 0 && $minGrowth > 0) {
            $reward100 = (int) ($rewardMatrix[$baselineTier][$minGrowth] ?? 0);
            $propReward = (int) round(($growthTercapai / $minGrowth) * $reward100);
            return [
                'growth_tier_tercapai' => null,
                'reward_hitung' => $propReward,
                'status_pencapaian' => 'Proporsional',
            ];
        }

        return [
            'growth_tier_tercapai' => null,
            'reward_hitung' => 0,
            'status_pencapaian' => 'Tidak Tercapai',
        ];
    }

    /**
     * Build realisasi query per customer for approved 2027 participants.
     */
    private function buildPesertaRealisasi(PencairanProgramIkatan2027 $pencairan, ?array $onlyPelanggan = null)
    {
        $produk = config('programikatan2027.produk_target');
        $topMax = (int) config('programikatan2027.top_max', 35);

        $sudahDicairkan = DetailPencairanProgramIkatan2027::join(
            'marketing_pencairan_ikatan_2027',
            'marketing_pencairan_ikatan_detail_2027.kode_pencairan',
            '=',
            'marketing_pencairan_ikatan_2027.kode_pencairan'
        )
            ->where('marketing_pencairan_ikatan_2027.semester', $pencairan->semester)
            ->where('marketing_pencairan_ikatan_2027.tahun', $pencairan->tahun)
            ->where('marketing_pencairan_ikatan_2027.kode_program', $pencairan->kode_program)
            ->where('marketing_pencairan_ikatan_2027.kode_cabang', $pencairan->kode_cabang)
            ->where('marketing_pencairan_ikatan_2027.status', '!=', '2')
            ->pluck('marketing_pencairan_ikatan_detail_2027.kode_pelanggan')
            ->all();

        $pesertaQuery = MktIkatanDetail2027::join('mkt_ikatan_2027', 'mkt_ikatan_detail_2027.no_pengajuan', '=', 'mkt_ikatan_2027.no_pengajuan')
            ->join('pelanggan', 'mkt_ikatan_detail_2027.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->where('mkt_ikatan_2027.status', '1')
            ->where('mkt_ikatan_2027.kode_program', $pencairan->kode_program)
            ->where('mkt_ikatan_2027.semester', $pencairan->semester)
            ->where('mkt_ikatan_2027.kode_cabang', $pencairan->kode_cabang)
            ->whereRaw('YEAR(mkt_ikatan_2027.tanggal) = ?', [$pencairan->tahun])
            ->whereNotIn('mkt_ikatan_detail_2027.kode_pelanggan', $sudahDicairkan)
            ->select(
                'mkt_ikatan_detail_2027.*',
                'mkt_ikatan_2027.periode_dari',
                'mkt_ikatan_2027.periode_sampai',
                'pelanggan.nama_pelanggan',
                'pelanggan.bank',
                'pelanggan.no_rekening',
                'pelanggan.pemilik_rekening'
            );

        if ($onlyPelanggan !== null) {
            $pesertaQuery->whereIn('mkt_ikatan_detail_2027.kode_pelanggan', $onlyPelanggan);
        }

        $pesertaList = $pesertaQuery->orderBy('pelanggan.nama_pelanggan')->get();
        if ($pesertaList->isEmpty()) {
            return collect();
        }

        $minDate = $pesertaList->min('periode_dari');
        $maxDate = $pesertaList->max('periode_sampai');
        $kodePelangganList = $pesertaList->pluck('kode_pelanggan')->all();

        $penjualanRows = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->whereIn('marketing_penjualan.kode_pelanggan', $kodePelangganList)
            ->whereIn('produk_harga.kode_produk', $produk)
            ->whereBetween('marketing_penjualan.tanggal', [$minDate, $maxDate])
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan_detail.status_promosi', 0)
            ->where(function ($q) {
                $q->where('produk_harga.status_promo', '0')->orWhereNull('produk_harga.status_promo');
            })
            ->select(
                'marketing_penjualan.kode_pelanggan',
                'marketing_penjualan.tanggal',
                'marketing_penjualan.jenis_transaksi',
                'marketing_penjualan.status as status_lunas',
                'marketing_penjualan.tanggal_pelunasan',
                'marketing_penjualan_detail.subtotal'
            )
            ->get()
            ->groupBy('kode_pelanggan');

        $skema = $this->getSkemaData($pencairan->kode_program);

        return $pesertaList->map(function ($p) use ($penjualanRows, $topMax, $skema) {
            $rows = ($penjualanRows[$p->kode_pelanggan] ?? collect())->filter(function ($r) use ($p) {
                return $r->tanggal >= $p->periode_dari && $r->tanggal <= $p->periode_sampai;
            });

            $omzetTotal = 0;
            $omzetMelebihiTop = 0;

            foreach ($rows as $r) {
                $sub = (float) $r->subtotal;
                $omzetTotal += $sub;
                if ($r->jenis_transaksi === 'K') {
                    $late = ((int) $r->status_lunas === 0)
                        || ($r->tanggal_pelunasan && ((strtotime($r->tanggal_pelunasan) - strtotime($r->tanggal)) / 86400) > $topMax);
                    if ($late) {
                        $omzetMelebihiTop += $sub;
                    }
                }
            }

            $omzetTotalInt = (int) round($omzetTotal);
            $omzetTelatInt = (int) round($omzetMelebihiTop);
            $omzetSah = max(0, $omzetTotalInt - $omzetTelatInt);
            $growthTercapai = max(0, $omzetSah - (int) $p->baseline_omzet);

            $calc = $this->calculateReward2027(
                (int) $p->baseline_tier,
                (int) $p->growth_target,
                $growthTercapai,
                $skema
            );

            $p->realisasi_omzet_total = $omzetTotalInt;
            $p->realisasi_omzet_melebihi_top = $omzetTelatInt;
            $p->realisasi_omzet_sah = $omzetSah;
            $p->growth_tercapai = $growthTercapai;
            $p->growth_tier_tercapai = $calc['growth_tier_tercapai'];
            $p->reward_hitung = $calc['reward_hitung'];
            $p->status_pencapaian = $calc['status_pencapaian'];

            return $p;
        });
    }

    public function index(Request $request)
    {
        $user = User::find(auth()->user()->id);
        $roles_access_all_cabang = config('global.roles_access_all_cabang');

        $query = PencairanProgramIkatan2027::query()
            ->join('cabang', 'marketing_pencairan_ikatan_2027.kode_cabang', '=', 'cabang.kode_cabang')
            ->join('program_ikatan', 'marketing_pencairan_ikatan_2027.kode_program', '=', 'program_ikatan.kode_program')
            ->orderBy('marketing_pencairan_ikatan_2027.kode_pencairan', 'desc')
            ->select(
                'marketing_pencairan_ikatan_2027.*',
                'cabang.nama_cabang',
                'program_ikatan.nama_program',
                DB::raw('(SELECT COUNT(*) FROM marketing_pencairan_ikatan_detail_2027 d WHERE d.kode_pencairan = marketing_pencairan_ikatan_2027.kode_pencairan) as jumlah_peserta'),
                DB::raw('(SELECT COALESCE(SUM(d.reward_dibayar), 0) FROM marketing_pencairan_ikatan_detail_2027 d WHERE d.kode_pencairan = marketing_pencairan_ikatan_2027.kode_pencairan) as total_pencairan')
            );

        if (!$user->hasRole($roles_access_all_cabang)) {
            if ($user->hasRole('regional sales manager')) {
                $query->where('cabang.kode_regional', auth()->user()->kode_regional);
            } else {
                $query->where('marketing_pencairan_ikatan_2027.kode_cabang', auth()->user()->kode_cabang);
            }
        }

        if (!empty($request->kode_cabang)) {
            $query->where('marketing_pencairan_ikatan_2027.kode_cabang', $request->kode_cabang);
        }

        if (!empty($request->kode_pencairan)) {
            $query->where('marketing_pencairan_ikatan_2027.kode_pencairan', 'like', '%' . $request->kode_pencairan . '%');
        }

        if (!empty($request->dari) && !empty($request->sampai)) {
            $query->whereBetween('marketing_pencairan_ikatan_2027.tanggal', [$request->dari, $request->sampai]);
        }

        $pendingCountQuery = clone $query;
        $pendingCount = $pendingCountQuery->where('marketing_pencairan_ikatan_2027.status', '0')->count();

        $status = $request->has('status') ? $request->status : '0';
        $query->where('marketing_pencairan_ikatan_2027.status', $status);

        $pencairan = $query->paginate(15);
        $pencairan->appends(request()->all());

        $cbg = new Cabang();
        return view('worksheetom.pencairanprogramikatan2027.index', [
            'user' => $user,
            'cabang' => $cbg->getCabang(),
            'pencairan' => $pencairan,
            'pendingCount' => $pendingCount,
            'roles_access_all_cabang' => $roles_access_all_cabang,
        ]);
    }

    public function create()
    {
        $cbg = new Cabang();
        return view('worksheetom.pencairanprogramikatan2027.create', [
            'cabang' => $cbg->getCabang(),
            'roles_access_all_cabang' => config('global.roles_access_all_cabang'),
        ]);
    }

    public function store(Request $request)
    {
        $user = User::findOrFail(auth()->user()->id);
        $roles_access_all_cabang = config('global.roles_access_all_cabang');

        $rules = [
            'tanggal' => 'required|date',
            'semester' => 'required|in:1,2',
            'tahun' => 'required|integer',
            'keterangan' => 'required|string|max:255',
        ];
        if ($user->hasRole($roles_access_all_cabang) || $user->hasRole('regional sales manager')) {
            $rules['kode_cabang'] = 'required';
        }
        $request->validate($rules);

        $kode_cabang = ($user->hasRole($roles_access_all_cabang) || $user->hasRole('regional sales manager'))
            ? $request->kode_cabang
            : $user->kode_cabang;

        $kode_program = config('programikatan2027.kode_program_default', 'PRIK271');
        $format = 'PC27' . $kode_cabang;
        $last = PencairanProgramIkatan2027::select('kode_pencairan')
            ->where('kode_pencairan', 'like', $format . '%')
            ->orderBy('kode_pencairan', 'desc')
            ->first();
        $kode_pencairan = buatkode($last ? $last->kode_pencairan : '', $format, 4);

        try {
            PencairanProgramIkatan2027::create([
                'kode_pencairan' => $kode_pencairan,
                'tanggal' => $request->tanggal,
                'kode_program' => $kode_program,
                'kode_cabang' => $kode_cabang,
                'semester' => $request->semester,
                'tahun' => $request->tahun,
                'keterangan' => $request->keterangan,
                'status' => '0',
            ]);

            return Redirect::route('pencairanprogramikatan2027.setpencairan', Crypt::encrypt($kode_pencairan))
                ->with(messageSuccess('Dokumen pencairan 2027 berhasil dibuat. Silakan pilih peserta yang dicairkan.'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }

    public function setpencairan($kode_pencairan)
    {
        $kode_pencairan = Crypt::decrypt($kode_pencairan);
        $pencairan = PencairanProgramIkatan2027::where('kode_pencairan', $kode_pencairan)
            ->join('cabang', 'marketing_pencairan_ikatan_2027.kode_cabang', '=', 'cabang.kode_cabang')
            ->join('program_ikatan', 'marketing_pencairan_ikatan_2027.kode_program', '=', 'program_ikatan.kode_program')
            ->select('marketing_pencairan_ikatan_2027.*', 'cabang.nama_cabang', 'program_ikatan.nama_program')
            ->firstOrFail();

        $detail = DetailPencairanProgramIkatan2027::join('pelanggan', 'marketing_pencairan_ikatan_detail_2027.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->where('marketing_pencairan_ikatan_detail_2027.kode_pencairan', $kode_pencairan)
            ->select(
                'marketing_pencairan_ikatan_detail_2027.*',
                'pelanggan.nama_pelanggan',
                'pelanggan.bank',
                'pelanggan.no_rekening',
                'pelanggan.pemilik_rekening'
            )
            ->orderBy('pelanggan.nama_pelanggan')
            ->get();

        return view('worksheetom.pencairanprogramikatan2027.setpencairan', [
            'pencairan' => $pencairan,
            'detail' => $detail,
        ]);
    }

    public function tambahpelanggan($kode_pencairan)
    {
        $kode_pencairan = Crypt::decrypt($kode_pencairan);
        $pencairan = PencairanProgramIkatan2027::where('kode_pencairan', $kode_pencairan)
            ->join('cabang', 'marketing_pencairan_ikatan_2027.kode_cabang', '=', 'cabang.kode_cabang')
            ->select('marketing_pencairan_ikatan_2027.*', 'cabang.nama_cabang')
            ->firstOrFail();

        $peserta = $this->buildPesertaRealisasi($pencairan);

        return view('worksheetom.pencairanprogramikatan2027.tambahpelanggan', [
            'pencairan' => $pencairan,
            'peserta' => $peserta,
        ]);
    }

    public function storepelanggan(Request $request, $kode_pencairan)
    {
        $kode_pencairan = Crypt::decrypt($kode_pencairan);
        $pencairan = PencairanProgramIkatan2027::where('kode_pencairan', $kode_pencairan)->firstOrFail();

        $selected = $request->input('kode_pelanggan', []);
        if (empty($selected)) {
            return Redirect::back()->with(messageError('Pilih minimal 1 pelanggan untuk dicairkan.'));
        }

        $peserta = $this->buildPesertaRealisasi($pencairan, $selected);
        if ($peserta->isEmpty()) {
            return Redirect::back()->with(messageError('Tidak ada peserta valid yang ditemukan.'));
        }

        DB::beginTransaction();
        try {
            foreach ($peserta as $p) {
                DetailPencairanProgramIkatan2027::updateOrCreate(
                    [
                        'kode_pencairan' => $kode_pencairan,
                        'kode_pelanggan' => $p->kode_pelanggan,
                    ],
                    [
                        'no_pengajuan' => $p->no_pengajuan,
                        'tier_id' => $p->tier_id,
                        'baseline_tier' => $p->baseline_tier,
                        'baseline_omzet' => $p->baseline_omzet,
                        'growth_kesepakatan' => $p->growth_target,
                        'reward_kesepakatan' => $p->reward_estimasi,
                        'realisasi_omzet_total' => $p->realisasi_omzet_total,
                        'realisasi_omzet_melebihi_top' => $p->realisasi_omzet_melebihi_top,
                        'realisasi_omzet_sah' => $p->realisasi_omzet_sah,
                        'growth_tercapai' => $p->growth_tercapai,
                        'growth_tier_tercapai' => $p->growth_tier_tercapai,
                        'reward_hitung' => $p->reward_hitung,
                        'reward_dibayar' => $p->reward_hitung,
                        'status_pencapaian' => $p->status_pencapaian,
                    ]
                );
            }
            DB::commit();
            return Redirect::back()->with(messageSuccess($peserta->count() . ' peserta berhasil ditambahkan ke pencairan.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }

    public function detailfaktur($kode_pelanggan, $kode_pencairan)
    {
        $kode_pelanggan = Crypt::decrypt($kode_pelanggan);
        $kode_pencairan = Crypt::decrypt($kode_pencairan);
        $topMax = (int) config('programikatan2027.top_max', 35);
        $produk = config('programikatan2027.produk_target');

        $detail = DetailPencairanProgramIkatan2027::join('pelanggan', 'marketing_pencairan_ikatan_detail_2027.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->join('mkt_ikatan_2027', 'marketing_pencairan_ikatan_detail_2027.no_pengajuan', '=', 'mkt_ikatan_2027.no_pengajuan')
            ->where('marketing_pencairan_ikatan_detail_2027.kode_pencairan', $kode_pencairan)
            ->where('marketing_pencairan_ikatan_detail_2027.kode_pelanggan', $kode_pelanggan)
            ->select(
                'marketing_pencairan_ikatan_detail_2027.*',
                'pelanggan.nama_pelanggan',
                'mkt_ikatan_2027.periode_dari',
                'mkt_ikatan_2027.periode_sampai'
            )
            ->firstOrFail();

        $faktur = Detailpenjualan::join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->join('produk_harga', 'marketing_penjualan_detail.kode_harga', '=', 'produk_harga.kode_harga')
            ->where('marketing_penjualan.kode_pelanggan', $kode_pelanggan)
            ->whereIn('produk_harga.kode_produk', $produk)
            ->whereBetween('marketing_penjualan.tanggal', [$detail->periode_dari, $detail->periode_sampai])
            ->where('marketing_penjualan.status_batal', 0)
            ->where('marketing_penjualan.status_sampel', 0)
            ->where('marketing_penjualan_detail.status_promosi', 0)
            ->where(function ($q) {
                $q->where('produk_harga.status_promo', '0')->orWhereNull('produk_harga.status_promo');
            })
            ->groupBy(
                'marketing_penjualan.no_faktur',
                'marketing_penjualan.tanggal',
                'marketing_penjualan.jenis_transaksi',
                'marketing_penjualan.status',
                'marketing_penjualan.tanggal_pelunasan'
            )
            ->orderBy('marketing_penjualan.tanggal')
            ->select(
                'marketing_penjualan.no_faktur',
                'marketing_penjualan.tanggal',
                'marketing_penjualan.jenis_transaksi',
                'marketing_penjualan.status as status_lunas',
                'marketing_penjualan.tanggal_pelunasan',
                DB::raw('SUM(marketing_penjualan_detail.subtotal) as omzet_produk')
            )
            ->get();

        return view('worksheetom.pencairanprogramikatan2027.detailfaktur', [
            'detail' => $detail,
            'faktur' => $faktur,
            'topMax' => $topMax,
        ]);
    }

    public function deletepelanggan($kode_pencairan, $kode_pelanggan)
    {
        $kode_pencairan = Crypt::decrypt($kode_pencairan);
        $kode_pelanggan = Crypt::decrypt($kode_pelanggan);

        DetailPencairanProgramIkatan2027::where('kode_pencairan', $kode_pencairan)
            ->where('kode_pelanggan', $kode_pelanggan)
            ->delete();

        return Redirect::back()->with(messageSuccess('Peserta pencairan berhasil dihapus.'));
    }

    public function destroy($kode_pencairan)
    {
        $kode_pencairan = Crypt::decrypt($kode_pencairan);
        DetailPencairanProgramIkatan2027::where('kode_pencairan', $kode_pencairan)->delete();
        PencairanProgramIkatan2027::where('kode_pencairan', $kode_pencairan)->delete();

        return Redirect::back()->with(messageSuccess('Dokumen pencairan berhasil dihapus.'));
    }

    public function approve($kode_pencairan)
    {
        $kode_pencairan = Crypt::decrypt($kode_pencairan);
        $pencairan = PencairanProgramIkatan2027::where('kode_pencairan', $kode_pencairan)
            ->join('cabang', 'marketing_pencairan_ikatan_2027.kode_cabang', '=', 'cabang.kode_cabang')
            ->select('marketing_pencairan_ikatan_2027.*', 'cabang.nama_cabang')
            ->firstOrFail();

        $detail = DetailPencairanProgramIkatan2027::join('pelanggan', 'marketing_pencairan_ikatan_detail_2027.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->where('marketing_pencairan_ikatan_detail_2027.kode_pencairan', $kode_pencairan)
            ->select('marketing_pencairan_ikatan_detail_2027.*', 'pelanggan.nama_pelanggan', 'pelanggan.bank', 'pelanggan.no_rekening')
            ->get();

        return view('worksheetom.pencairanprogramikatan2027.approve', [
            'pencairan' => $pencairan,
            'detail' => $detail,
        ]);
    }

    public function storeapprove(Request $request, $kode_pencairan)
    {
        $user = User::find(auth()->user()->id);
        $kode_pencairan = Crypt::decrypt($kode_pencairan);

        $field = null;
        if ($user->hasRole('operation manager')) {
            $field = 'om';
        } elseif ($user->hasRole('regional sales manager')) {
            $field = 'rsm';
        } elseif ($user->hasRole('gm marketing')) {
            $field = 'gm';
        } elseif ($user->hasRole('direktur')) {
            $field = 'direktur';
        } elseif ($user->hasRole(['manager keuangan', 'staff keuangan'])) {
            $field = 'keuangan';
        }

        if ($request->has('decline')) {
            $status = '2';
        } elseif ($request->has('cancel')) {
            $status = '0';
        } else {
            $status = ($user->hasRole(['direktur', 'super admin', 'manager keuangan'])) ? '1' : '0';
        }

        $updateData = ['status' => $status];
        if ($field) {
            $updateData[$field] = $request->has('cancel') ? null : auth()->user()->id;
        }

        PencairanProgramIkatan2027::where('kode_pencairan', $kode_pencairan)->update($updateData);
        return Redirect::back()->with(messageSuccess('Status pencairan berhasil diperbarui.'));
    }

    public function cetak($kode_pencairan)
    {
        $kode_pencairan = Crypt::decrypt($kode_pencairan);
        $pencairan = PencairanProgramIkatan2027::where('kode_pencairan', $kode_pencairan)
            ->join('cabang', 'marketing_pencairan_ikatan_2027.kode_cabang', '=', 'cabang.kode_cabang')
            ->select('marketing_pencairan_ikatan_2027.*', 'cabang.nama_cabang')
            ->firstOrFail();

        $detail = DetailPencairanProgramIkatan2027::join('pelanggan', 'marketing_pencairan_ikatan_detail_2027.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->where('marketing_pencairan_ikatan_detail_2027.kode_pencairan', $kode_pencairan)
            ->select('marketing_pencairan_ikatan_detail_2027.*', 'pelanggan.nama_pelanggan', 'pelanggan.bank', 'pelanggan.no_rekening', 'pelanggan.pemilik_rekening')
            ->orderBy('pelanggan.nama_pelanggan')
            ->get();

        return view('worksheetom.pencairanprogramikatan2027.cetak', [
            'pencairan' => $pencairan,
            'detail' => $detail,
        ]);
    }
}
