<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Jobs\SendNotifAgenKomplainJob;
use App\Models\Cabang;
use App\Models\Pelanggan;
use App\Models\User;
use App\Models\WaKomplainKategori;
use App\Models\WaKomplainPelanggan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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
        $kategoris = Schema::hasTable('wa_komplain_kategoris')
            ? WaKomplainKategori::where('is_active', true)->orderBy('nama_kategori', 'asc')->get()
            : collect();

        $stats = [
            'total' => WaKomplainPelanggan::count(),
            'baru' => WaKomplainPelanggan::where('status', 'baru')->count(),
            'diproses' => WaKomplainPelanggan::where('status', 'diproses')->count(),
            'selesai' => WaKomplainPelanggan::where('status', 'selesai')->count(),
        ];

        return view('wa_komplain.index', compact('komplains', 'cabangs', 'kategoris', 'stats'));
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

        $komplain = WaKomplainPelanggan::with('cabang')->findOrFail($id);
        $agent = User::findOrFail($request->user_id);

        $komplain->update([
            'ditangani_oleh' => $agent->id,
            'status' => 'diproses' // Automatically move to in-progress when assigned
        ]);

        if (!empty($agent->no_hp)) {
            SendNotifAgenKomplainJob::dispatch(
                $agent->name,
                $agent->no_hp,
                $komplain->no_komplain,
                $komplain->nama_pelanggan,
                $komplain->cabang->nama_cabang ?? ($komplain->kode_cabang ?: '-'),
                $komplain->kategori_ai ?: 'Umum',
                $komplain->isi_komplain,
                route('wa-komplain.show', $komplain->id)
            );

            return redirect()->back()->with('success', 'Komplain berhasil ditugaskan & notifikasi WA dikirim ke agen.');
        }

        return redirect()->back()->with('success', 'Komplain berhasil ditugaskan (No. HP agen belum diisi, notifikasi WA tidak dikirim).');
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
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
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
            $fotoPath = $request->hasFile('foto')
                ? $request->file('foto')->store('komplain', 'public')
                : null;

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
                'foto' => $fotoPath,
                'ditangani_oleh' => $status !== 'baru' ? auth()->id() : null,
            ]);

            DB::commit();
            return redirect()->route('wa-komplain.index')->with(messageSuccess('Komplain manual berhasil disimpan.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with(messageError('Gagal menyimpan komplain: ' . $e->getMessage()));
        }
    }

    public function kategoriList()
    {
        $items = WaKomplainKategori::orderBy('nama_kategori', 'asc')->get();
        return response()->json(['success' => true, 'data' => $items]);
    }

    public function kategoriStore(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:wa_komplain_kategoris,nama_kategori',
            'keterangan' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah terdaftar.',
        ]);

        $kategori = WaKomplainKategori::create([
            'nama_kategori' => trim($validated['nama_kategori']),
            'keterangan' => $validated['keterangan'] ?? null,
            'is_active' => $request->has('is_active') ? (bool) $request->is_active : true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kategori komplain berhasil ditambahkan.',
            'data' => $kategori,
        ]);
    }

    public function kategoriUpdate(Request $request, $id)
    {
        $kategori = WaKomplainKategori::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:wa_komplain_kategoris,nama_kategori,' . $kategori->id,
            'keterangan' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah terdaftar.',
        ]);

        $kategori->update([
            'nama_kategori' => trim($validated['nama_kategori']),
            'keterangan' => $validated['keterangan'] ?? null,
            'is_active' => $request->has('is_active') ? (bool) $request->is_active : $kategori->is_active,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kategori komplain berhasil diperbarui.',
            'data' => $kategori,
        ]);
    }

    public function kategoriDestroy($id)
    {
        $kategori = WaKomplainKategori::findOrFail($id);
        $kategori->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori komplain berhasil dihapus.',
        ]);
    }
}
