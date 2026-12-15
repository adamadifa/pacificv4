<?php

namespace App\Http\Controllers;

use App\Exports\BpjskesehatanTemplateExport;
use App\Models\Bpjskesehatan;
use App\Models\Cabang;
use App\Models\Departemen;
use App\Models\Group;
use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class BpjskesehatanController extends Controller
{
    public function index(Request $request)
    {

        $user = User::findorfail(auth()->user()->id);
        $cbg = new Cabang();
        $cabang = $cbg->getCabang();
        $departemen = Departemen::orderBy('kode_dept')->get();
        $group = Group::orderBy('kode_group')->get();

        $query = Bpjskesehatan::query();
        $query->select('hrd_bpjs_kesehatan.*', 'hrd_karyawan.*', 'lastbpjskesehatan.kode_bpjs_kesehatan as kode_lastbpjskesehatan');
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
        $query->join('hrd_karyawan', 'hrd_bpjs_kesehatan.nik', '=', 'hrd_karyawan.nik');
        $query->leftJoin(
            DB::raw("(
                SELECT
                max(kode_bpjs_kesehatan) as kode_bpjs_kesehatan
                FROM hrd_bpjs_kesehatan
                GROUP BY nik
            ) lastbpjskesehatan"),
            function ($join) {
                $join->on('hrd_bpjs_kesehatan.kode_bpjs_kesehatan', '=', 'lastbpjskesehatan.kode_bpjs_kesehatan');
            }
        );
        $query->orderBy('kode_bpjs_kesehatan', 'desc');
        $bpjskesehatan = $query->paginate('15');
        return view('datamaster.bpjskesehatan.index', compact('cabang', 'departemen', 'group', 'bpjskesehatan'));
    }

    public function create()
    {

        $karyawan = Karyawan::orderBy('nama_karyawan')->get();
        return view('datamaster.bpjskesehatan.create', compact('karyawan'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'tanggal_berlaku' => 'required',
            'nik' => 'required',
            'iuran' => 'required'
        ]);


        try {
            $tgl = explode("-", $request->tanggal_berlaku);
            $tahun = substr($tgl[0], 2, 2);
            $bpjskes = DB::table("hrd_bpjs_kesehatan")
                ->whereRaw('YEAR(tanggal_berlaku)="' . $tgl[0] . '"')
                ->whereRaw('LENGTH(kode_bpjs_kesehatan) = 9')
                ->orderBy("kode_bpjs_kesehatan", "desc")
                ->first();

            $last_kodebpjskes = $bpjskes != null ? $bpjskes->kode_bpjs_kesehatan : '';
            $kode_bpjs_kesehatan  = buatkode($last_kodebpjskes, "BS" . $tahun, 5);


            // dd($kode_bpjs_kesehatan);

            Bpjskesehatan::create([
                'kode_bpjs_kesehatan' => $kode_bpjs_kesehatan,
                'nik' => $request->nik,
                'iuran' => toNumber($request->iuran),
                'tanggal_berlaku' => $request->tanggal_berlaku
            ]);

            return Redirect::back()->with(messageSuccess('Data Berhasil Disimpan'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }


    public function edit($kode_bpjs_kesehatan)
    {
        $kode_bpjs_kesehatan = Crypt::decrypt($kode_bpjs_kesehatan);
        $bpjskesehatan = Bpjskesehatan::where('kode_bpjs_kesehatan', $kode_bpjs_kesehatan)->first();
        $karyawan = Karyawan::orderBy('nama_karyawan')->get();
        return view('datamaster.bpjskesehatan.edit', compact('karyawan', 'bpjskesehatan'));
    }

    public function update(Request $request, $kode_bpjs_kesehatan)
    {
        $kode_bpjs_kesehatan = Crypt::decrypt($kode_bpjs_kesehatan);
        $request->validate([
            'tanggal_berlaku' => 'required',
            'nik' => 'required',
            'iuran' => 'required'
        ]);


        try {

            Bpjskesehatan::where('kode_bpjs_kesehatan', $kode_bpjs_kesehatan)->update([
                'nik' => $request->nik,
                'iuran' => toNumber($request->iuran),
                'tanggal_berlaku' => $request->tanggal_berlaku
            ]);

            return Redirect::back()->with(messageSuccess('Data Berhasil Disimpan'));
        } catch (\Exception $e) {
            return Redirect::back()->with(messageError($e->getMessage()));
        }
    }

    public function destroy($kode_bpjs_kesehatan)
    {
        $kode_bpjs_kesehatan = Crypt::decrypt($kode_bpjs_kesehatan);
        try {
            Bpjskesehatan::where('kode_bpjs_kesehatan', $kode_bpjs_kesehatan)->delete();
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
                'iuran' => 0,
            ];
        });

        return Excel::download(
            new BpjskesehatanTemplateExport($rows),
            'template_import_bpjs_kesehatan_' . date('Y-m-d') . '.xlsx'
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

        if (!isset($colIdx['nik']) || !isset($colIdx['tanggal_berlaku']) || !isset($colIdx['iuran'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Format kolom tidak sesuai. Wajib memiliki kolom "nik", "tanggal_berlaku", dan "iuran".',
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

            $iuran = $this->parseExcelNumber($r[$colIdx['iuran']] ?? 0);
            if ($iuran === 0) {
                continue;
            }

            $tgl = $this->parseExcelDate($r[$colIdx['tanggal_berlaku']] ?? null);
            $nikList[] = $nik;

            $parsed[] = [
                'row_number' => $rowNumber,
                'nik' => $nik,
                'tanggal_berlaku' => $tgl,
                'iuran' => $iuran,
            ];
        }

        if (empty($parsed)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tidak ada baris BPJS Kesehatan yang terisi nominal iurannya di file Excel.',
            ], 422);
        }

        $nikUnique = array_values(array_unique($nikList));
        $karyawanMap = Karyawan::whereIn('nik', $nikUnique)
            ->pluck('nama_karyawan', 'nik')
            ->toArray();

        $existingData = Bpjskesehatan::whereIn('nik', $nikUnique)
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
            $old = $existingData->get($key);

            if ($old) {
                $summary['duplicate']++;
                $resultRows[] = array_merge($item, [
                    'nama_karyawan' => $nama,
                    'status' => 'duplicate',
                    'error_message' => null,
                    'old' => [
                        'kode_bpjs_kesehatan' => $old->kode_bpjs_kesehatan,
                        'iuran' => (int) $old->iuran,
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
                    'iuran' => (int) ($row['iuran'] ?? 0),
                ];

                if ($status === 'duplicate' && $duplicateAction === 'update' && !empty($row['old']['kode_bpjs_kesehatan'])) {
                    $existing = Bpjskesehatan::where('kode_bpjs_kesehatan', $row['old']['kode_bpjs_kesehatan'])->first();
                    if ($existing) {
                        $oldSnapshot = [
                            'nik' => $existing->nik,
                            'tanggal_berlaku' => $existing->tanggal_berlaku,
                            'iuran' => (int) $existing->iuran,
                        ];
                        $existing->update($payload);
                        $batchItems[] = [
                            'kode_bpjs_kesehatan' => $existing->kode_bpjs_kesehatan,
                            'action' => 'updated',
                            'old_data' => json_encode($oldSnapshot),
                        ];
                        $updated++;
                        continue;
                    }
                }

                $yearFull = date('Y', strtotime($row['tanggal_berlaku']));
                $yy = substr($yearFull, 2, 2);
                $prefix = 'BS' . $yy;
                if (!isset($seqByYear[$yy])) {
                    $last = DB::table('hrd_bpjs_kesehatan')
                        ->whereRaw('YEAR(tanggal_berlaku) = ?', [$yearFull])
                        ->whereRaw('LENGTH(kode_bpjs_kesehatan) = 9')
                        ->orderBy('kode_bpjs_kesehatan', 'desc')
                        ->lockForUpdate()
                        ->first();
                    $seqByYear[$yy] = $last ? (int) substr($last->kode_bpjs_kesehatan, -5) : 0;
                }
                $seqByYear[$yy]++;
                $kodeBpjs = $prefix . str_pad($seqByYear[$yy], 5, '0', STR_PAD_LEFT);

                Bpjskesehatan::create(array_merge(['kode_bpjs_kesehatan' => $kodeBpjs], $payload));
                $batchItems[] = [
                    'kode_bpjs_kesehatan' => $kodeBpjs,
                    'action' => 'inserted',
                    'old_data' => null,
                ];
                $inserted++;
            }

            $kodeBatch = null;
            if (!empty($batchItems)) {
                $batchPrefix = 'IMPBS' . date('ymd');
                $lastBatch = DB::table('hrd_bpjs_kesehatan_import_batches')
                    ->where('kode_batch', 'like', $batchPrefix . '%')
                    ->orderBy('kode_batch', 'desc')
                    ->lockForUpdate()
                    ->first();
                $lastSeq = $lastBatch ? (int) substr($lastBatch->kode_batch, -4) : 0;
                $kodeBatch = $batchPrefix . str_pad($lastSeq + 1, 4, '0', STR_PAD_LEFT);

                $now = now();
                $batchId = DB::table('hrd_bpjs_kesehatan_import_batches')->insertGetId([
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
                        'kode_bpjs_kesehatan' => $it['kode_bpjs_kesehatan'],
                        'action' => $it['action'],
                        'old_data' => $it['old_data'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }, $batchItems);

                DB::table('hrd_bpjs_kesehatan_import_batch_items')->insert($insertItems);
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
        $batches = DB::table('hrd_bpjs_kesehatan_import_batches as b')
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
            $batch = DB::table('hrd_bpjs_kesehatan_import_batches')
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

            $items = DB::table('hrd_bpjs_kesehatan_import_batch_items')
                ->where('batch_id', $batch->id)
                ->orderBy('id', 'desc')
                ->get();

            foreach ($items as $item) {
                if ($item->action === 'inserted') {
                    Bpjskesehatan::where('kode_bpjs_kesehatan', $item->kode_bpjs_kesehatan)->delete();
                } elseif ($item->action === 'updated' && !empty($item->old_data)) {
                    $oldData = json_decode($item->old_data, true);
                    if (is_array($oldData)) {
                        Bpjskesehatan::where('kode_bpjs_kesehatan', $item->kode_bpjs_kesehatan)->update($oldData);
                    }
                }
            }

            DB::table('hrd_bpjs_kesehatan_import_batches')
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
