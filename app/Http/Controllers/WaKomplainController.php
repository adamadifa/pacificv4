<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Cabang;
use App\Models\Pelanggan;
use App\Models\User;
use App\Models\WaKomplainPelanggan;
use Illuminate\Support\Facades\DB;

class WaKomplainController extends Controller
{
    public function index(Request $request)
    {
        $query = WaKomplainPelanggan::query()->with(['pelanggan', 'cabang', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kode_cabang')) {
            $query->where('kode_cabang', $request->kode_cabang);
        }

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('no_komplain', 'like', "%{$keyword}%")
                  ->orWhere('wa_number', 'like', "%{$keyword}%")
                  ->orWhere('nama_pelanggan', 'like', "%{$keyword}%")
                  ->orWhere('isi_komplain', 'like', "%{$keyword}%");
            });
        }

        $komplains = $query->orderBy('created_at', 'desc')->paginate(15);
        $cabangs = Cabang::orderBy('nama_cabang', 'asc')->get();

        $stats = [
            'total' => WaKomplainPelanggan::count(),
            'baru' => WaKomplainPelanggan::where('status', 'baru')->count(),
            'diproses' => WaKomplainPelanggan::where('status', 'diproses')->count(),
            'selesai' => WaKomplainPelanggan::where('status', 'selesai')->count(),
        ];

        return view('wa_komplain.index', compact('komplains', 'cabangs', 'stats'));
    }

    public function show($id)
    {
        $komplain = WaKomplainPelanggan::with(['pelanggan', 'cabang', 'user'])->findOrFail($id);
        $csUsers = User::orderBy('name', 'asc')->get(); // list users to assign to

        return view('wa_komplain.show', compact('komplain', 'csUsers'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:baru,diproses,selesai,ditolak',
            'catatan_cs' => 'nullable|string'
        ]);

        $komplain = WaKomplainPelanggan::findOrFail($id);
        $komplain->update([
            'status' => $request->status,
            'catatan_cs' => $request->catatan_cs,
            'ditangani_oleh' => auth()->id()
        ]);

        return redirect()->back()->with('success', 'Status komplain berhasil diperbarui.');
    }

    public function assignTo(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $komplain = WaKomplainPelanggan::findOrFail($id);
        $komplain->update([
            'ditangani_oleh' => $request->user_id,
            'status' => 'diproses' // Automatically move to in-progress when assigned
        ]);

        return redirect()->back()->with('success', 'Komplain berhasil ditugaskan.');
    }

    public function searchPelanggan(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $query = Pelanggan::query()
            ->leftJoin('cabang', 'pelanggan.kode_cabang', '=', 'cabang.kode_cabang')
            ->select(
                'pelanggan.kode_pelanggan',
                'pelanggan.nama_pelanggan',
                'pelanggan.kode_cabang',
                'pelanggan.no_hp_pelanggan',
                'cabang.nama_cabang'
            )
            ->where('pelanggan.status_aktif_pelanggan', '1');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('pelanggan.kode_pelanggan', 'like', "%{$q}%")
                    ->orWhere('pelanggan.nama_pelanggan', 'like', "%{$q}%")
                    ->orWhere('pelanggan.no_hp_pelanggan', 'like', "%{$q}%");
            });
        }

        $items = $query->orderBy('pelanggan.nama_pelanggan')->limit(30)->get();

        $results = $items->map(function ($p) {
            return [
                'id' => $p->kode_pelanggan,
                'text' => $p->kode_pelanggan . ' - ' . $p->nama_pelanggan . ($p->nama_cabang ? ' (' . $p->nama_cabang . ')' : ''),
                'nama_pelanggan' => $p->nama_pelanggan,
                'kode_cabang' => $p->kode_cabang,
                'no_hp' => $p->no_hp_pelanggan,
            ];
        });

        return response()->json(['results' => $results]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_komplain' => 'required|date',
            'nama_pelanggan' => 'required|string|max:255',
            'wa_number' => 'required|string|max:50',
            'kode_pelanggan' => 'nullable|string|max:20',
            'kode_cabang' => 'nullable|string|max:10',
            'kategori_ai' => 'nullable|string|max:100',
            'status' => 'nullable|in:baru,diproses,selesai,ditolak',
            'isi_komplain' => 'required|string',
            'catatan_cs' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $ts = strtotime($request->tanggal_komplain);
            $prefix = 'KMP/' . date('m', $ts) . '/' . date('y', $ts) . '/';

            $lastKomplain = WaKomplainPelanggan::where('no_komplain', 'like', $prefix . '%')
                ->orderBy('no_komplain', 'desc')
                ->lockForUpdate()
                ->first();

            $nextNum = $lastKomplain
                ? str_pad(((int) substr($lastKomplain->no_komplain, -4)) + 1, 4, '0', STR_PAD_LEFT)
                : '0001';

            $kodePelanggan = $request->filled('kode_pelanggan') ? $request->kode_pelanggan : null;
            $kodeCabang = $request->filled('kode_cabang') ? $request->kode_cabang : null;

            if ($kodePelanggan && !$kodeCabang) {
                $pel = Pelanggan::where('kode_pelanggan', $kodePelanggan)->first();
                if ($pel) {
                    $kodeCabang = $pel->kode_cabang;
                }
            }

            $status = $request->status ?: 'baru';

            WaKomplainPelanggan::create([
                'no_komplain' => $prefix . $nextNum,
                'tanggal_komplain' => date('Y-m-d', $ts),
                'kode_pelanggan' => $kodePelanggan,
                'nama_pelanggan' => $request->nama_pelanggan,
                'wa_number' => $request->wa_number,
                'kode_cabang' => $kodeCabang,
                'kategori_ai' => $request->kategori_ai ?: 'Manual Admin',
                'isi_komplain' => $request->isi_komplain,
                'status' => $status,
                'catatan_cs' => $request->catatan_cs,
                'ditangani_oleh' => $status !== 'baru' ? auth()->id() : null,
            ]);

            DB::commit();
            return redirect()->route('wa-komplain.index')->with(messageSuccess('Komplain manual berhasil disimpan.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with(messageError('Gagal menyimpan komplain: ' . $e->getMessage()));
        }
    }
}
