<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Departemen;
use App\Models\IzinApprovalConfig;
use App\Models\Jabatan;
use App\Services\IzinApprovalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class IzinApprovalConfigController extends Controller
{
    public function index()
    {
        $config = IzinApprovalConfig::select(
            'hrd_izin_config_approval.*',
            'nama_dept',
            'nama_jabatan',
            'nama_cabang'
        )
            ->leftJoin('hrd_departemen', 'hrd_izin_config_approval.kode_dept', '=', 'hrd_departemen.kode_dept')
            ->leftJoin('hrd_jabatan', 'hrd_izin_config_approval.kode_jabatan', '=', 'hrd_jabatan.kode_jabatan')
            ->leftJoin('cabang', 'hrd_izin_config_approval.kode_cabang', '=', 'cabang.kode_cabang')
            ->orderBy('hrd_izin_config_approval.id', 'desc')
            ->get();

        return view('v2.hrd.pengajuanizin.config.index', ['config' => $config]);
    }

    public function create()
    {
        return view('v2.hrd.pengajuanizin.config.create', [
            'departemen' => Departemen::orderBy('nama_dept')->get(),
            'jabatan' => Jabatan::orderBy('nama_jabatan')->get(),
            'cabang' => Cabang::orderBy('nama_cabang')->get(),
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'roles' => 'required|array|min:1',
        ]);

        try {
            IzinApprovalConfig::create([
                'kode_dept' => $request->kode_dept ?: null,
                'kode_cabang' => $request->kode_cabang ?: null,
                'kategori_jabatan' => $request->kategori_jabatan ?: null,
                'kode_jabatan' => $request->kode_jabatan ?: null,
                'roles' => array_values($request->roles),
            ]);

            return redirect()->route('pengajuanizinconfig.index')->with(messageSuccess('Config Approval Izin Berhasil Disimpan'));
        } catch (\Exception $e) {
            return redirect()->back()->with(messageError($e->getMessage()));
        }
    }

    public function edit(string $id)
    {
        return view('v2.hrd.pengajuanizin.config.edit', [
            'config' => IzinApprovalConfig::findOrFail($id),
            'departemen' => Departemen::orderBy('nama_dept')->get(),
            'jabatan' => Jabatan::orderBy('nama_jabatan')->get(),
            'cabang' => Cabang::orderBy('nama_cabang')->get(),
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'roles' => 'required|array|min:1',
        ]);

        try {
            IzinApprovalConfig::findOrFail($id)->update([
                'kode_dept' => $request->kode_dept ?: null,
                'kode_cabang' => $request->kode_cabang ?: null,
                'kategori_jabatan' => $request->kategori_jabatan ?: null,
                'kode_jabatan' => $request->kode_jabatan ?: null,
                'roles' => array_values($request->roles),
            ]);

            return redirect()->route('pengajuanizinconfig.index')->with(messageSuccess('Config Approval Izin Berhasil Diupdate'));
        } catch (\Exception $e) {
            return redirect()->back()->with(messageError($e->getMessage()));
        }
    }

    public function destroy(string $id)
    {
        try {
            IzinApprovalConfig::findOrFail($id)->delete();
            return redirect()->route('pengajuanizinconfig.index')->with(messageSuccess('Config Approval Izin Berhasil Dihapus'));
        } catch (\Exception $e) {
            return redirect()->back()->with(messageError($e->getMessage()));
        }
    }

    public function editposisi(string $jenis, string $kode)
    {
        if (!auth()->user()->hasRole('super admin')) {
            abort(403, 'Hanya Super Admin yang dapat memindahkan posisi ajuan.');
        }

        $meta = IzinApprovalService::TYPES[$jenis] ?? null;
        if (!$meta) {
            abort(404);
        }

        $kode = Crypt::decrypt($kode);
        $table = $meta['table'];
        $pk = $meta['pk'];

        $izin = DB::table($table)
            ->join('hrd_karyawan', "{$table}.nik", '=', 'hrd_karyawan.nik')
            ->join('hrd_jabatan', "{$table}.kode_jabatan", '=', 'hrd_jabatan.kode_jabatan')
            ->where("{$table}.{$pk}", $kode)
            ->select("{$table}.*", 'hrd_karyawan.nama_karyawan', 'hrd_jabatan.kategori as kategori_jabatan', 'hrd_jabatan.nama_jabatan')
            ->first();

        if (!$izin) {
            abort(404);
        }

        $flow = IzinApprovalService::getApprovalFlow(
            $izin->kode_dept ?? null,
            $izin->kode_cabang ?? null,
            $izin->kategori_jabatan ?? '',
            $izin->kode_jabatan ?? null
        ) ?? [];

        return view('v2.hrd.pengajuanizin.config.editposisi', [
            'jenis' => $jenis,
            'label' => $meta['label'],
            'kode' => $kode,
            'izin' => $izin,
            'flow' => $flow,
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function updateposisi(Request $request, string $jenis, string $kode)
    {
        if (!auth()->user()->hasRole('super admin')) {
            abort(403, 'Hanya Super Admin yang dapat memindahkan posisi ajuan.');
        }

        $meta = IzinApprovalService::TYPES[$jenis] ?? null;
        if (!$meta) {
            abort(404);
        }

        $request->validate([
            'posisi_ajuan' => 'required|string|max:100',
        ]);

        $kode = Crypt::decrypt($kode);
        $table = $meta['table'];
        $pk = $meta['pk'];

        $izin = DB::table($table)->where($pk, $kode)->first();
        if (!$izin) {
            return redirect()->back()->with(messageError('Data pengajuan izin tidak ditemukan.'));
        }

        $history = is_string($izin->approval_history ?? null)
            ? (json_decode($izin->approval_history, true) ?? [])
            : [];

        $history[] = [
            'user_id' => auth()->id(),
            'user_name' => auth()->user()->name,
            'role' => 'super admin',
            'action' => 'moved',
            'from' => $izin->posisi_ajuan,
            'to' => $request->posisi_ajuan,
            'timestamp' => now()->toDateTimeString(),
        ];

        DB::table($table)->where($pk, $kode)->update([
            'posisi_ajuan' => $request->posisi_ajuan,
            'approval_history' => json_encode($history),
        ]);

        return redirect()->back()->with(messageSuccess('Posisi ajuan berhasil dipindahkan ke ' . strtoupper($request->posisi_ajuan) . '.'));
    }
}
