<?php

namespace App\Http\Controllers;

use App\Exports\InsentifTemplateExport;
use App\Models\Cabang;
use App\Models\Departemen;
use App\Models\Group;
use App\Models\Insentif;
use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class InsentifController extends Controller
{
    public function index(Request $request)
    {
        $user = User::findorfail(auth()->user()->id);
        $roles_access_all_pjp = config('global.roles_access_all_pjp');
        $cbg = new Cabang();
        $cabang = $cbg->getCabang();
        $departemen = Departemen::orderBy('kode_dept')->get();
        $group = Group::orderBy('kode_group')->get();

        $query = Insentif::query();
        $query->select('hrd_insentif.*', 'hrd_karyawan.*', 'lastinsentif.kode_insentif as kode_lastinsentif');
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
        $query->join('hrd_karyawan', 'hrd_insentif.nik', '=', 'hrd_karyawan.nik');
        $query->join('hrd_jabatan', 'hrd_karyawan.kode_jabatan', '=', 'hrd_jabatan.kode_jabatan');

        $query->leftJoin(
            DB::raw("(
                SELECT
                max(kode_insentif) as kode_insentif
                FROM hrd_insentif
                GROUP BY nik
            ) lastinsentif"),
            function ($join) {
                $join->on('hrd_insentif.kode_insentif', '=', 'lastinsentif.kode_insentif');
            }
        );

        if (!$user->hasRole($roles_access_all_pjp)) {
            $query->where('hrd_jabatan.kategori', 'NM');
        }
        $query->orderBy('kode_insentif', 'desc');
        $insentif = $query->paginate('15');
        return view('datamaster.insentif.index', compact('cabang', 'departemen', 'group', 'insentif'));
    }

    public function create()
    {
        $karyawan = Karyawan::orderBy('nama_karyawan')->get();
        return view('datamaster.insentif.create', compact('karyawan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_berlaku' => 'required',
            'nik' => 'required',
            'iu_masakerja' => 'required',
            'iu_lembur' => 'required',
            'iu_penempatan' => 'required',
            'iu_kpi' => 'required',
            'im_ruanglingkup' => 'required',
            'im_penempatan' => 'required',
            'im_kinerja' => 'required',
            'im_kendaraan' => 'required'
        ]);

        try {
            $tgl = explode("-", $request->tanggal_berlaku);
            $tahun = substr($tgl[0], 2, 2);
            $insentif = DB::table("hrd_insentif")
                ->whereRaw('YEAR(tanggal_berlaku)="' . $tgl[0] . '"')
                ->orderBy("kode_insentif", "desc")
                ->first();

            $last_kodeinsentif = $insentif != null ? $insentif->kode_insentif : '';
            $kode_insentif  = buatkode($last_kodeinsentif, "IS" . $tahun, 3);

            Insentif::create([
                'kode_insentif' => $kode_insentif,
                'tanggal_berlaku' => $request->tanggal_berlaku,
                'nik' => $request->nik,
                'iu_masakerja' => toNumber($request->iu_masakerja),
                'iu_lembur' => toNumber($request->iu_lembur),
                'iu_penempatan' => toNumber($request->iu_penempatan),
                'iu_kpi' => toNumber($request->iu_kpi),
                'im_ruanglingkup' => toNumber($request->im_ruanglingkup),
                'im_penempatan' => toNumber($request->im_penempatan),
                'im_kinerja' => toNumber($request->im_kinerja),
                'im_kendaraan' => toNumber($request->im_kendaraan)
            ]);

            return Redirect::back()->with(messageSuccess('Data Berhasil Disimpan'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }


    public function edit($kode_insentif)
    {
        $kode_insentif = Crypt::decrypt($kode_insentif);
        $karyawan = Karyawan::orderBy('nama_karyawan')->get();
        $insentif = Insentif::where('kode_insentif', $kode_insentif)->first();
        return view('datamaster.insentif.edit', compact('karyawan', 'insentif'));
    }


    public function update(Request $request, $kode_insentif)
    {

        $kode_insentif = Crypt::decrypt($kode_insentif);
        $request->validate([
            'tanggal_berlaku' => 'required',
            'nik' => 'required',
            'iu_masakerja' => 'required',
            'iu_lembur' => 'required',
            'iu_penempatan' => 'required',
            'iu_kpi' => 'required',
            'im_ruanglingkup' => 'required',
            'im_penempatan' => 'required',
            'im_kinerja' => 'required',
            'im_kendaraan' => 'required'
        ]);

        try {


            Insentif::where('kode_insentif', $kode_insentif)->update([

                'tanggal_berlaku' => $request->tanggal_berlaku,
                'nik' => $request->nik,
                'iu_masakerja' => toNumber($request->iu_masakerja),
                'iu_lembur' => toNumber($request->iu_lembur),
                'iu_penempatan' => toNumber($request->iu_penempatan),
                'iu_kpi' => toNumber($request->iu_kpi),
                'im_ruanglingkup' => toNumber($request->im_ruanglingkup),
                'im_penempatan' => toNumber($request->im_penempatan),
                'im_kinerja' => toNumber($request->im_kinerja),
                'im_kendaraan' => toNumber($request->im_kendaraan)
            ]);

            return Redirect::back()->with(messageSuccess('Data Berhasil Disimpan'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }


    public function destroy($kode_insentif)
    {
        $kode_insentif = Crypt::decrypt($kode_insentif);
        try {
            Insentif::where('kode_insentif', $kode_insentif)->delete();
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
                'iu_masakerja' => 0,
                'iu_lembur' => 0,
                'iu_penempatan' => 0,
                'iu_kpi' => 0,
                'im_ruanglingkup' => 0,
                'im_penempatan' => 0,
                'im_kinerja' => 0,
                'im_kendaraan' => 0,
            ];
        });

        return Excel::download(
            new InsentifTemplateExport($rows),
            'template_import_insentif_' . date('Y-m-d') . '.xlsx'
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

        $fields = [
            'iu_masakerja',
            'iu_lembur',
            'iu_penempatan',
            'iu_kpi',
            'im_ruanglingkup',
            'im_penempatan',
            'im_kinerja',
            'im_kendaraan',
        ];

        $parsed = [];
        $nikList = [];
        foreach (array_slice($rawRows, 1) as $i => $r) {
            $rowNumber = $i + 2;
            $nik = trim((string) ($r[$colIdx['nik']] ?? ''));
            if ($nik === '') {
                continue;
            }

            $values = [];
            $sumAll = 0;
            foreach ($fields as $f) {
                $val = $this->parseExcelNumber($r[$colIdx[$f] ?? -1] ?? 0);
                $values[$f] = $val;
                $sumAll += $val;
            }

            if ($sumAll === 0) {
                continue;
            }

            $tgl = $this->parseExcelDate($r[$colIdx['tanggal_berlaku']] ?? null);
            $nikList[] = $nik;

            $parsed[] = array_merge([
                'row_number' => $rowNumber,
                'nik' => $nik,
                'tanggal_berlaku' => $tgl,
            ], $values);
        }

        if (empty($parsed)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tidak ada baris insentif yang terisi nominalnya di file Excel.',
            ], 422);
        }

        $nikUnique = array_values(array_unique($nikList));
        $karyawanMap = Karyawan::whereIn('nik', $nikUnique)
            ->pluck('nama_karyawan', 'nik')
            ->toArray();

        $existingInsentif = Insentif::whereIn('nik', $nikUnique)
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
            $old = $existingInsentif->get($key);

            if ($old) {
                $summary['duplicate']++;
                $oldArr = ['kode_insentif' => $old->kode_insentif];
                foreach ($fields as $f) {
                    $oldArr[$f] = (int) $old->{$f};
                }
                $resultRows[] = array_merge($item, [
                    'nama_karyawan' => $nama,
                    'status' => 'duplicate',
                    'error_message' => null,
                    'old' => $oldArr,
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
                    'iu_masakerja' => (int) ($row['iu_masakerja'] ?? 0),
                    'iu_lembur' => (int) ($row['iu_lembur'] ?? 0),
                    'iu_penempatan' => (int) ($row['iu_penempatan'] ?? 0),
                    'iu_kpi' => (int) ($row['iu_kpi'] ?? 0),
                    'im_ruanglingkup' => (int) ($row['im_ruanglingkup'] ?? 0),
                    'im_penempatan' => (int) ($row['im_penempatan'] ?? 0),
                    'im_kinerja' => (int) ($row['im_kinerja'] ?? 0),
                    'im_kendaraan' => (int) ($row['im_kendaraan'] ?? 0),
                ];

                if ($status === 'duplicate' && $duplicateAction === 'update' && !empty($row['old']['kode_insentif'])) {
                    $existing = Insentif::where('kode_insentif', $row['old']['kode_insentif'])->first();
                    if ($existing) {
                        $oldSnapshot = [
                            'nik' => $existing->nik,
                            'tanggal_berlaku' => $existing->tanggal_berlaku,
                            'iu_masakerja' => (int) $existing->iu_masakerja,
                            'iu_lembur' => (int) $existing->iu_lembur,
                            'iu_penempatan' => (int) $existing->iu_penempatan,
                            'iu_kpi' => (int) $existing->iu_kpi,
                            'im_ruanglingkup' => (int) $existing->im_ruanglingkup,
                            'im_penempatan' => (int) $existing->im_penempatan,
                            'im_kinerja' => (int) $existing->im_kinerja,
                            'im_kendaraan' => (int) $existing->im_kendaraan,
                        ];
                        $existing->update($payload);
                        $batchItems[] = [
                            'kode_insentif' => $existing->kode_insentif,
                            'action' => 'updated',
                            'old_data' => json_encode($oldSnapshot),
                        ];
                        $updated++;
                        continue;
                    }
                }

                $yearFull = date('Y', strtotime($row['tanggal_berlaku']));
                $yy = substr($yearFull, 2, 2);
                $prefix = 'IS' . $yy;
                if (!isset($seqByYear[$yy])) {
                    $last = DB::table('hrd_insentif')
                        ->whereRaw('YEAR(tanggal_berlaku) = ?', [$yearFull])
                        ->orderBy('kode_insentif', 'desc')
                        ->lockForUpdate()
                        ->first();
                    $seqByYear[$yy] = $last ? (int) substr($last->kode_insentif, -3) : 0;
                }
                $seqByYear[$yy]++;
                $kodeInsentif = $prefix . str_pad($seqByYear[$yy], 3, '0', STR_PAD_LEFT);

                Insentif::create(array_merge(['kode_insentif' => $kodeInsentif], $payload));
                $batchItems[] = [
                    'kode_insentif' => $kodeInsentif,
                    'action' => 'inserted',
                    'old_data' => null,
                ];
                $inserted++;
            }

            $kodeBatch = null;
            if (!empty($batchItems)) {
                $batchPrefix = 'IMPIS' . date('ymd');
                $lastBatch = DB::table('hrd_insentif_import_batches')
                    ->where('kode_batch', 'like', $batchPrefix . '%')
                    ->orderBy('kode_batch', 'desc')
                    ->lockForUpdate()
                    ->first();
                $lastSeq = $lastBatch ? (int) substr($lastBatch->kode_batch, -4) : 0;
                $kodeBatch = $batchPrefix . str_pad($lastSeq + 1, 4, '0', STR_PAD_LEFT);

                $now = now();
                $batchId = DB::table('hrd_insentif_import_batches')->insertGetId([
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
                        'kode_insentif' => $it['kode_insentif'],
                        'action' => $it['action'],
                        'old_data' => $it['old_data'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }, $batchItems);

                DB::table('hrd_insentif_import_batch_items')->insert($insertItems);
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
        $batches = DB::table('hrd_insentif_import_batches as b')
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
            $batch = DB::table('hrd_insentif_import_batches')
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

            $items = DB::table('hrd_insentif_import_batch_items')
                ->where('batch_id', $batch->id)
                ->orderBy('id', 'desc')
                ->get();

            foreach ($items as $item) {
                if ($item->action === 'inserted') {
                    Insentif::where('kode_insentif', $item->kode_insentif)->delete();
                } elseif ($item->action === 'updated' && !empty($item->old_data)) {
                    $oldData = json_decode($item->old_data, true);
                    if (is_array($oldData)) {
                        Insentif::where('kode_insentif', $item->kode_insentif)->update($oldData);
                    }
                }
            }

            DB::table('hrd_insentif_import_batches')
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
