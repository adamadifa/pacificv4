<?php

namespace App\Livewire;

use App\Models\Penjualan;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Penjualansalesman extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $nofaktur_search;
    public $dari;
    public $sampai;
    public $nama_pelanggan;
    public function render()
    {
        $kodeSalesman = auth()->user()->kode_salesman;
        if (empty($kodeSalesman)) {
            return view('livewire.penjualansalesman', ['datapenjualan' => collect()]);
        }

        $startDate = ($this->dari && $this->sampai) ? $this->dari : config('global.start_date');
        $endDate = ($this->dari && $this->sampai) ? $this->sampai : config('global.end_date');

        $movefakturSub = DB::table('marketing_penjualan_movefaktur as mf1')
            ->select('mf1.no_faktur', 'mf1.kode_salesman_baru')
            ->whereRaw('mf1.id = (SELECT MAX(mf2.id) FROM marketing_penjualan_movefaktur mf2 WHERE mf2.no_faktur = mf1.no_faktur)');

        $data = Penjualan::select(
            'marketing_penjualan.no_faktur',
            'marketing_penjualan.kode_pelanggan',
            'pelanggan.nama_pelanggan',
            'marketing_penjualan.tanggal',
            'marketing_penjualan.jenis_transaksi',
            'potongan',
            'potongan_istimewa',
            'penyesuaian',
            'ppn',
            'status',
            'status_batal'
        )
            ->addSelect(DB::raw('(SELECT SUM(subtotal) FROM marketing_penjualan_detail WHERE no_faktur = marketing_penjualan.no_faktur) as total_bruto'))
            ->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->leftJoinSub($movefakturSub, 'movefaktur', function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'movefaktur.no_faktur');
            })
            ->whereBetween('marketing_penjualan.tanggal', [$startDate, $endDate])
            ->where(function ($q) use ($kodeSalesman) {
                $q->where('movefaktur.kode_salesman_baru', $kodeSalesman)
                    ->orWhere(function ($q2) use ($kodeSalesman) {
                        $q2->whereNull('movefaktur.kode_salesman_baru')
                            ->where('marketing_penjualan.kode_salesman', $kodeSalesman);
                    });
            })
            ->when($this->nofaktur_search, function ($query) {
                $query->where('marketing_penjualan.no_faktur', $this->nofaktur_search);
            })
            ->when($this->nama_pelanggan, function ($query) {
                $query->where('pelanggan.nama_pelanggan', 'like', '%' . $this->nama_pelanggan . '%');
            })
            ->orderBy('marketing_penjualan.tanggal', 'desc')
            ->limit(10)
            ->get();

        return view('livewire.penjualansalesman', ['datapenjualan' => $data]);
    }
}
