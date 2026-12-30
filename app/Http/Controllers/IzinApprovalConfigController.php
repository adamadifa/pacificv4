<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Departemen;
use App\Models\IzinApprovalConfig;
use App\Models\Jabatan;
use Illuminate\Http\Request;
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
}
