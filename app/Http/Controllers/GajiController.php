<?php

namespace App\Http\Controllers;

use App\Exports\GajiTemplateExport;
use App\Models\Cabang;
use App\Models\Departemen;
use App\Models\Gaji;
use App\Models\Group;
use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class GajiController extends Controller
{
    public function index(Request $request)
    {

        $user = User::findorfail(auth()->user()->id);
        $roles_access_all_pjp = config('global.roles_access_all_pjp');
        $cbg = new Cabang();
        $cabang = $cbg->getCabang();
        $departemen = Departemen::orderBy('kode_dept')->get();
        $group = Group::orderBy('kode_group')->get();

        $query = Gaji::query();
        $query->select('hrd_gaji.*', 'hrd_karyawan.*', 'lastgaji.kode_gaji as kode_lastgaji');
        if (!empty($request->kode_cabang)) {
            $query->where('hrd_karyawan.kode_cabang', $request->kode_cabang);
        }

        if (!empty($request->kode_dept)) {
            $query->where('hrd_karyawan.kode_dept', $request->kode_dept);
        }
        if (!empty($request->kode_group)) {
            $query->where('hrd_karyawan.kode_group', $request->kode_group);
        }

        if (!empty($request->nama_karyawan)) {
            $query->where('nama_karyawan', 'like', '%' . $request->nama_karyawan . '%');
        }
        $query->join('hrd_karyawan', 'hrd_gaji.nik', '=', 'hrd_karyawan.nik');
        $query->join('hrd_jabatan', 'hrd_karyawan.kode_jabatan', '=', 'hrd_jabatan.kode_jabatan');
        $query->leftJoin(
            DB::raw("(
                SELECT
                kode_gaji,
                MAX(tanggal_berlaku) as tanggal_berlaku
                FROM hrd_gaji
                GROUP BY kode_gaji
            ) lastgaji"),
            function ($join) {
                $join->on('hrd_gaji.kode_gaji', '=', 'lastgaji.kode_gaji');
            }
        );
        if (!$user->hasRole($roles_access_all_pjp)) {
            $query->where('hrd_jabatan.kategori', 'NM');
        }
        $query->orderBy('tanggal_berlaku', 'desc');
        $query->orderBy('kode_gaji', 'desc');
        $gaji = $query->paginate('15');
        return view('datamaster.gaji.index', compact(
            'cabang',
            'departemen',
            'group',
            'gaji'
        ));
    }


    public function create()
    {

        $karyawan = Karyawan::orderBy('nama_karyawan')->get();
        return view('datamaster.gaji.create', compact('karyawan'));
    }


    public function store(Request $request)
    {

        $request->validate([
            'tanggal_berlaku' => 'required',
            'nik' => 'required',
            'gaji_pokok' => 'required',
            't_jabatan' => 'required',
            't_masakerja' => 'required',
            't_tanggungjawab' => 'required',
            't_makan' => 'required',
            't_istri' => 'required',
            't_skill' => 'required'
        ]);

        try {
            $tgl = explode("-", $request->tanggal_berlaku);
            $tahun = substr($tgl[0], 2, 2);
            $lastgaji = Gaji::select('kode_gaji')
                ->whereRaw('LEFT(kode_gaji,3)="S' . date('y', strtotime($request->tanggal_berlaku)) . '"')
                ->orderBy("kode_gaji", "desc")
                ->first();

            $last_kode_gaji = $lastgaji != null ? $lastgaji->kode_gaji : '';
            $kode_gaji  = buatkode($last_kode_gaji, "S" . date('y', strtotime($request->tanggal_berlaku)), 4);

            Gaji::create([
                'kode_gaji' => $kode_gaji,
                'nik' => $request->nik,
                'tanggal_berlaku' => $request->tanggal_berlaku,
                'gaji_pokok' => toNumber($request->gaji_pokok),
                't_jabatan' => toNumber($request->t_jabatan),
                't_masakerja' => toNumber($request->t_masakerja),
                't_tanggungjawab' => toNumber($request->t_tanggungjawab),
                't_makan' => toNumber($request->t_makan),
                't_istri' => toNumber($request->t_istri),
                't_skill' => toNumber($request->t_skill)
            ]);

            return Redirect::back()->with(messageSuccess('Data Berhasil Disimpan'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }

    public function edit($kode_gaji)
    {
        $kode_gaji = Crypt::decrypt($kode_gaji);
        $gaji = Gaji::where('kode_gaji', $kode_gaji)->first();
        $karyawan = Karyawan::orderBy('nama_karyawan')->get();
        return view('datamaster.gaji.edit', compact('karyawan', 'gaji'));
    }


    public function update(Request $request, $kode_gaji)
    {
        $kode_gaji = Crypt::decrypt($kode_gaji);
        //dd($kode_gaji);
        $request->validate([
            'tanggal_berlaku' => 'required',
            'nik' => 'required',
            'gaji_pokok' => 'required',
            't_jabatan' => 'required',
            't_masakerja' => 'required',
            't_tanggungjawab' => 'required',
            't_makan' => 'required',
            't_istri' => 'required',
            't_skill' => 'required'
        ]);

        try {


            Gaji::where('kode_gaji', $kode_gaji)->update([
                'nik' => $request->nik,
                'tanggal_berlaku' => $request->tanggal_berlaku,
                'gaji_pokok' => toNumber($request->gaji_pokok),
                't_jabatan' => toNumber($request->t_jabatan),
                't_masakerja' => toNumber($request->t_masakerja),
                't_tanggungjawab' => toNumber($request->t_tanggungjawab),
                't_makan' => toNumber($request->t_makan),
                't_istri' => toNumber($request->t_istri),
                't_skill' => toNumber($request->t_skill)
            ]);

            return Redirect::back()->with(messageSuccess('Data Berhasil Diupdate'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }


    public function destroy($kode_gaji)
    {
        $kode_gaji = Crypt::decrypt($kode_gaji);
        try {
            Gaji::where('kode_gaji', $kode_gaji)->delete();
            return Redirect::back()->with(messageSuccess('Data Berhasil Dihapus'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }

    public function downloadTemplate()
    {
        $user = User::findorfail(auth()->user()->id);
        $roles_access_all_pjp = config('global.roles_access_all_pjp');

        $query = Karyawan::select(
            'hrd_karyawan.nik',
            'hrd_karyawan.nama_karyawan',
            'cabang.nama_cabang'
        )
            ->leftJoin('cabang', 'hrd_karyawan.kode_cabang', '=', 'cabang.kode_cabang')
            ->leftJoin('hrd_jabatan', 'hrd_karyawan.kode_jabatan', '=', 'hrd_jabatan.kode_jabatan')
            ->where('hrd_karyawan.status_aktif_karyawan', '1');

        if (!$user->hasRole($roles_access_all_pjp)) {
            $query->where('hrd_jabatan.kategori', 'NM');
        }

        $today = date('Y-m-d');
        $rows = $query->orderBy('hrd_karyawan.nama_karyawan')->get()->map(function ($k) use ($today) {
            return [
                'nik' => $k->nik,
                'nama_karyawan' => $k->nama_karyawan,
                'cabang' => $k->nama_cabang ?? '-',
                'tanggal_berlaku' => $today,
                'gaji_pokok' => 0,
                't_jabatan' => 0,
                't_masakerja' => 0,
                't_tanggungjawab' => 0,
                't_makan' => 0,
                't_istri' => 0,
                't_skill' => 0,
            ];
        });

        return Excel::download(
            new GajiTemplateExport($rows),
            'template_import_gaji_' . date('Y-m-d') . '.xlsx'
        );
    }

    private function parseExcelDate($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_numeric($value)) {
            try {
                return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
            } catch (\Throwable $e) {
                return null;
            }
        }
        $str = trim((string) $value);
        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d'] as $fmt) {
            $dt = \DateTime::createFromFormat($fmt, $str);
            if ($dt && $dt->format($fmt) === $str) {
                return $dt->format('Y-m-d');
            }
        }
        $ts = strtotime($str);
        return $ts ? date('Y-m-d', $ts) : null;
    }

    private function parseExcelNumber($value): int
    {
        if ($value === null || $value === '') {
            return 0;
        }
        if (is_numeric($value)) {
            return (int) round((float) $value);
        }
        $clean = preg_replace('/[^0-9\-]/', '', str_replace(['.', ','], ['', '.'], (string) $value));
        return (int) $clean;
    }

    public function previewImport(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        $sheets = Excel::toArray([], $request->file('file'));
        $rawRows = $sheets[0] ?? [];

        if (count($rawRows) < 2) {
            return response()->json([
                'status' => 'error',
                'message' => 'File Excel kosong atau tidak memiliki data.',
            ], 422);
        }

        $headers = array_map(fn($h) => strtolower(trim((string) $h)), $rawRows[0]);
        $colIdx = array_flip($headers);

        if (!isset($colIdx['nik']) || !isset($colIdx['tanggal_berlaku'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Format kolom tidak sesuai. Wajib memiliki kolom "nik" dan "tanggal_berlaku".',
            ], 422);
        }

        $parsed = [];
        $nikList = [];
        foreach (array_slice($rawRows, 1) as $i => $r) {
            $rowNumber = $i + 2;
            $nik = trim((string) ($r[$colIdx['nik']] ?? ''));
            if ($nik === '') {
                continue;
            }

            $gajiPokok = $this->parseExcelNumber($r[$colIdx['gaji_pokok'] ?? -1] ?? 0);
            $tJabatan = $this->parseExcelNumber($r[$colIdx['t_jabatan'] ?? -1] ?? 0);
            $tMasakerja = $this->parseExcelNumber($r[$colIdx['t_masakerja'] ?? -1] ?? 0);
            $tTanggungjawab = $this->parseExcelNumber($r[$colIdx['t_tanggungjawab'] ?? -1] ?? 0);
            $tMakan = $this->parseExcelNumber($r[$colIdx['t_makan'] ?? -1] ?? 0);
            $tIstri = $this->parseExcelNumber($r[$colIdx['t_istri'] ?? -1] ?? 0);
            $tSkill = $this->parseExcelNumber($r[$colIdx['t_skill'] ?? -1] ?? 0);

            // Lewati baris template yang nominalnya belum diisi sama sekali
            if (($gajiPokok + $tJabatan + $tMasakerja + $tTanggungjawab + $tMakan + $tIstri + $tSkill) === 0) {
                continue;
            }

            $tgl = $this->parseExcelDate($r[$colIdx['tanggal_berlaku']] ?? null);
            $nikList[] = $nik;

            $parsed[] = [
                'row_number' => $rowNumber,
                'nik' => $nik,
                'tanggal_berlaku' => $tgl,
                'gaji_pokok' => $gajiPokok,
                't_jabatan' => $tJabatan,
                't_masakerja' => $tMasakerja,
                't_tanggungjawab' => $tTanggungjawab,
                't_makan' => $tMakan,
                't_istri' => $tIstri,
                't_skill' => $tSkill,
            ];
        }

        if (empty($parsed)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tidak ada baris gaji yang terisi nominalnya di file Excel.',
            ], 422);
        }

        $nikUnique = array_values(array_unique($nikList));
        $karyawanMap = Karyawan::whereIn('nik', $nikUnique)
            ->pluck('nama_karyawan', 'nik')
            ->toArray();

        $existingGaji = Gaji::whereIn('nik', $nikUnique)
            ->get()
            ->keyBy(fn($g) => $g->nik . '|' . $g->tanggal_berlaku);

        $resultRows = [];
        $summary = ['total' => 0, 'new' => 0, 'duplicate' => 0, 'error' => 0];

        foreach ($parsed as $item) {
            $summary['total']++;
            $nama = $karyawanMap[$item['nik']] ?? null;

            if (!$nama) {
                $summary['error']++;
                $resultRows[] = array_merge($item, [
                    'nama_karyawan' => '-',
                    'status' => 'error',
                    'error_message' => 'NIK tidak terdaftar di data karyawan',
                    'old' => null,
                ]);
                continue;
            }

            if (!$item['tanggal_berlaku']) {
                $summary['error']++;
                $resultRows[] = array_merge($item, [
                    'nama_karyawan' => $nama,
                    'status' => 'error',
                    'error_message' => 'Format tanggal_berlaku tidak valid',
                    'old' => null,
                ]);
                continue;
            }

            $key = $item['nik'] . '|' . $item['tanggal_berlaku'];
            $old = $existingGaji->get($key);

            if ($old) {
                $summary['duplicate']++;
                $resultRows[] = array_merge($item, [
                    'nama_karyawan' => $nama,
                    'status' => 'duplicate',
                    'error_message' => null,
                    'old' => [
                        'kode_gaji' => $old->kode_gaji,
                        'gaji_pokok' => (int) $old->gaji_pokok,
                        't_jabatan' => (int) $old->t_jabatan,
                        't_masakerja' => (int) $old->t_masakerja,
                        't_tanggungjawab' => (int) $old->t_tanggungjawab,
                        't_makan' => (int) $old->t_makan,
                        't_istri' => (int) $old->t_istri,
                        't_skill' => (int) $old->t_skill,
                    ],
                ]);
            } else {
                $summary['new']++;
                $resultRows[] = array_merge($item, [
                    'nama_karyawan' => $nama,
                    'status' => 'new',
                    'error_message' => null,
                    'old' => null,
                ]);
            }
        }

        return response()->json([
            'status' => 'success',
            'summary' => $summary,
            'rows' => $resultRows,
        ]);
    }

    public function processImport(Request $request)
    {
        $request->validate([
            'rows' => 'required|array|min:1',
            'duplicate_action' => 'required|in:update,skip,insert',
        ]);

        $duplicateAction = $request->duplicate_action;
        $inserted = 0;
        $updated = 0;
        $skipped = 0;
        $batchItems = [];

        DB::beginTransaction();
        try {
            $seqByYear = [];

            foreach ($request->rows as $row) {
                $status = $row['status'] ?? '';
                if ($status === 'error') {
                    continue;
                }

                if ($status === 'duplicate' && $duplicateAction === 'skip') {
                    $skipped++;
                    continue;
                }

                $payload = [
                    'nik' => $row['nik'],
                    'tanggal_berlaku' => $row['tanggal_berlaku'],
                    'gaji_pokok' => (int) ($row['gaji_pokok'] ?? 0),
                    't_jabatan' => (int) ($row['t_jabatan'] ?? 0),
                    't_masakerja' => (int) ($row['t_masakerja'] ?? 0),
                    't_tanggungjawab' => (int) ($row['t_tanggungjawab'] ?? 0),
                    't_makan' => (int) ($row['t_makan'] ?? 0),
                    't_istri' => (int) ($row['t_istri'] ?? 0),
                    't_skill' => (int) ($row['t_skill'] ?? 0),
                ];

                if ($status === 'duplicate' && $duplicateAction === 'update' && !empty($row['old']['kode_gaji'])) {
                    $existing = Gaji::where('kode_gaji', $row['old']['kode_gaji'])->first();
                    if ($existing) {
                        $oldSnapshot = [
                            'nik' => $existing->nik,
                            'tanggal_berlaku' => $existing->tanggal_berlaku,
                            'gaji_pokok' => (int) $existing->gaji_pokok,
                            't_jabatan' => (int) $existing->t_jabatan,
                            't_masakerja' => (int) $existing->t_masakerja,
                            't_tanggungjawab' => (int) $existing->t_tanggungjawab,
                            't_makan' => (int) $existing->t_makan,
                            't_istri' => (int) $existing->t_istri,
                            't_skill' => (int) $existing->t_skill,
                        ];
                        $existing->update($payload);
                        $batchItems[] = [
                            'kode_gaji' => $existing->kode_gaji,
                            'action' => 'updated',
                            'old_data' => json_encode($oldSnapshot),
                        ];
                        $updated++;
                        continue;
                    }
                }

                $yy = date('y', strtotime($row['tanggal_berlaku']));
                $prefix = 'S' . $yy;
                if (!isset($seqByYear[$yy])) {
                    $last = Gaji::select('kode_gaji')
                        ->whereRaw('LEFT(kode_gaji, 3) = ?', [$prefix])
                        ->orderBy('kode_gaji', 'desc')
                        ->lockForUpdate()
                        ->first();
                    $seqByYear[$yy] = $last ? (int) substr($last->kode_gaji, -4) : 0;
                }
                $seqByYear[$yy]++;
                $kodeGaji = $prefix . str_pad($seqByYear[$yy], 4, '0', STR_PAD_LEFT);

                Gaji::create(array_merge(['kode_gaji' => $kodeGaji], $payload));
                $batchItems[] = [
                    'kode_gaji' => $kodeGaji,
                    'action' => 'inserted',
                    'old_data' => null,
                ];
                $inserted++;
            }

            $kodeBatch = null;
            if (!empty($batchItems)) {
                $batchPrefix = 'IMP' . date('ymd');
                $lastBatch = DB::table('hrd_gaji_import_batches')
                    ->where('kode_batch', 'like', $batchPrefix . '%')
                    ->orderBy('kode_batch', 'desc')
                    ->lockForUpdate()
                    ->first();
                $lastSeq = $lastBatch ? (int) substr($lastBatch->kode_batch, -4) : 0;
                $kodeBatch = $batchPrefix . str_pad($lastSeq + 1, 4, '0', STR_PAD_LEFT);

                $now = now();
                $batchId = DB::table('hrd_gaji_import_batches')->insertGetId([
                    'kode_batch' => $kodeBatch,
                    'id_user' => auth()->user()->id,
                    'duplicate_action' => $duplicateAction,
                    'total_inserted' => $inserted,
                    'total_updated' => $updated,
                    'total_skipped' => $skipped,
                    'status' => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $insertItems = array_map(function ($it) use ($batchId, $now) {
                    return [
                        'batch_id' => $batchId,
                        'kode_gaji' => $it['kode_gaji'],
                        'action' => $it['action'],
                        'old_data' => $it['old_data'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }, $batchItems);

                DB::table('hrd_gaji_import_batch_items')->insert($insertItems);
            }

            DB::commit();

            $batchNote = $kodeBatch ? " (Batch: {$kodeBatch})" : '';
            return response()->json([
                'status' => 'success',
                'message' => "Import selesai{$batchNote}: {$inserted} data baru, {$updated} data diupdate, {$skipped} dilewati.",
                'kode_batch' => $kodeBatch,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function importBatches()
    {
        $batches = DB::table('hrd_gaji_import_batches as b')
            ->leftJoin('users as u', 'b.id_user', '=', 'u.id')
            ->leftJoin('users as cu', 'b.cancelled_by', '=', 'cu.id')
            ->select(
                'b.id',
                'b.kode_batch',
                'b.duplicate_action',
                'b.total_inserted',
                'b.total_updated',
                'b.total_skipped',
                'b.status',
                'b.created_at',
                'b.cancelled_at',
                'u.name as user_name',
                'cu.name as cancelled_by_name'
            )
            ->orderBy('b.id', 'desc')
            ->limit(30)
            ->get()
            ->map(function ($b) {
                $b->created_at_fmt = $b->created_at ? date('d-m-Y H:i', strtotime($b->created_at)) : '-';
                $b->cancelled_at_fmt = $b->cancelled_at ? date('d-m-Y H:i', strtotime($b->cancelled_at)) : null;
                return $b;
            });

        return response()->json(['batches' => $batches]);
    }

    public function cancelImportBatch($id)
    {
        DB::beginTransaction();
        try {
            $batch = DB::table('hrd_gaji_import_batches')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$batch) {
                DB::rollBack();
                return response()->json(['status' => 'error', 'message' => 'Batch tidak ditemukan.'], 404);
            }

            if ($batch->status === 'cancelled') {
                DB::rollBack();
                return response()->json(['status' => 'error', 'message' => 'Batch ini sudah dibatalkan sebelumnya.'], 422);
            }

            $items = DB::table('hrd_gaji_import_batch_items')
                ->where('batch_id', $batch->id)
                ->orderBy('id', 'desc')
                ->get();

            foreach ($items as $item) {
                if ($item->action === 'inserted') {
                    Gaji::where('kode_gaji', $item->kode_gaji)->delete();
                } elseif ($item->action === 'updated' && !empty($item->old_data)) {
                    $oldData = json_decode($item->old_data, true);
                    if (is_array($oldData)) {
                        Gaji::where('kode_gaji', $item->kode_gaji)->update($oldData);
                    }
                }
            }

            DB::table('hrd_gaji_import_batches')
                ->where('id', $batch->id)
                ->update([
                    'status' => 'cancelled',
                    'cancelled_by' => auth()->user()->id,
                    'cancelled_at' => now(),
                    'updated_at' => now(),
                ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => "Batch {$batch->kode_batch} berhasil dibatalkan & data telah dikembalikan.",
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
