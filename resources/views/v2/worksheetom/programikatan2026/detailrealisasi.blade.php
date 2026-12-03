<div class="space-y-4">
    <!-- Detail Realisasi Penjualan Table -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden bg-white dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap text-xs">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="9" class="px-3.5 py-2">
                            <div class="flex items-center gap-2 text-xs font-bold text-white">
                                <i data-lucide="receipt" class="w-3.5 h-3.5 text-blue-200"></i>
                                <span>Rincian Realisasi Penjualan</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-2 px-3 border-r border-white/10 text-center w-10">No.</th>
                        <th class="py-2 px-3 border-r border-white/10">No. Faktur</th>
                        <th class="py-2 px-3 border-r border-white/10">Tanggal</th>
                        <th class="py-2 px-3 border-r border-white/10">Nama Produk</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Qty (Pcs)</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Isi/Dus</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Qty (Dus)</th>
                        <th class="py-2 px-3 border-r border-white/10 text-center">Jenis Transaksi</th>
                        <th class="py-2 px-3">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                    @php
                        $total_pcs = 0;
                        $total_dus_equivalent = 0;
                    @endphp
                    @forelse ($detailpenjualan as $d)
                        @php
                            $total_pcs += $d->jumlah;
                            $dus_equivalent = $d->isi_pcs_dus > 0 ? $d->jumlah / $d->isi_pcs_dus : 0;
                            $total_dus_equivalent += $dus_equivalent;
                        @endphp
                        <tr class="hover:bg-slate-50/90 dark:hover:bg-slate-800/50">
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-500">{{ $loop->iteration }}</td>
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ $d->no_faktur }}</td>
                            <td class="py-1.5 px-3 text-slate-600 dark:text-slate-300">{{ formatIndo($d->tanggal) }}</td>
                            <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d->nama_produk }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($d->jumlah) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->isi_pcs_dus) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-800 dark:text-slate-100">{{ round($dus_equivalent, 2) }}</td>
                            <td class="py-1.5 px-3 text-center">
                                @if ($d->jenis_transaksi == 'T')
                                    <span class="inline-flex px-2 py-0.5 rounded-full bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 text-[10.5px] font-bold">Tunai</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-full bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 text-[10.5px] font-bold">Kredit</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3">
                                @if ($d->jenis_transaksi == 'K')
                                    @php
                                        $start = \Carbon\Carbon::parse($d->tanggal);
                                        $end = !empty($d->tanggal_pelunasan) ? \Carbon\Carbon::parse($d->tanggal_pelunasan) : \Carbon\Carbon::now();
                                        $lama_bayar = $start->diffInDays($end);
                                        $is_lunas = !empty($d->tanggal_pelunasan);
                                    @endphp
                                    @if ($lama_bayar > ($top + 3))
                                        <span class="inline-flex px-2 py-0.5 rounded-full bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 text-[10.5px] font-bold">
                                            Melebihi TOP ({{ $lama_bayar }} Hari) {{ !$is_lunas ? '[Belum Lunas]' : '' }}
                                        </span>
                                    @else
                                        <span class="inline-flex px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-[10.5px] font-bold">
                                            Aman ({{ $lama_bayar }} Hari) {{ !$is_lunas ? '[Belum Lunas]' : '' }}
                                        </span>
                                    @endif
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-6 text-center text-xs text-slate-400">Tidak ada data realisasi.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-[#1e3a78] text-white text-xs font-bold">
                        <td colspan="4" class="py-2 px-3 uppercase tracking-wider">Total</td>
                        <td class="py-2 px-3 text-right font-mono-num">{{ formatAngka($total_pcs) }}</td>
                        <td></td>
                        <td class="py-2 px-3 text-right font-mono-num">{{ round($total_dus_equivalent, 2) }}</td>
                        <td></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    @php
        $recap = [];
        foreach ($detailpenjualan as $d) {
            $key = $d->kode_produk;
            if (!isset($recap[$key])) {
                $recap[$key] = [
                    'nama_produk' => $d->nama_produk,
                    'isi_pcs_dus' => $d->isi_pcs_dus,
                    'total_pcs' => 0,
                ];
            }
            $recap[$key]['total_pcs'] += $d->jumlah;
        }
    @endphp

    <!-- Rekapitulasi Per Produk -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden bg-white dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap text-xs">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="6" class="px-3.5 py-2">
                            <div class="flex items-center gap-2 text-xs font-bold text-white">
                                <i data-lucide="layers" class="w-3.5 h-3.5 text-blue-200"></i>
                                <span>Rekapitulasi Per Produk (Akumulasi Dus)</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-2 px-3 border-r border-white/10 text-center w-10">No.</th>
                        <th class="py-2 px-3 border-r border-white/10">Nama Produk</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Total Pcs</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Isi / Dus</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Total Dus</th>
                        <th class="py-2 px-3 text-right">Sisa Pcs</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                    @php
                        $grand_total_dus = 0;
                        $grand_total_pcs = 0;
                    @endphp
                    @forelse ($recap as $r)
                        @php
                            $dus = $r['isi_pcs_dus'] > 0 ? floor($r['total_pcs'] / $r['isi_pcs_dus']) : 0;
                            $sisa_pcs = $r['isi_pcs_dus'] > 0 ? $r['total_pcs'] % $r['isi_pcs_dus'] : 0;
                            $grand_total_dus += $dus;
                            $grand_total_pcs += $r['total_pcs'];
                        @endphp
                        <tr class="hover:bg-slate-50/90 dark:hover:bg-slate-800/50">
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-500">{{ $loop->iteration }}</td>
                            <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $r['nama_produk'] }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-700 dark:text-slate-200">{{ formatAngka($r['total_pcs']) }} Pcs</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($r['isi_pcs_dus']) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400">{{ formatAngka($dus) }} Dus</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-500 dark:text-slate-400">{{ formatAngka($sisa_pcs) }} Pcs</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-5 text-center text-xs text-slate-400">Tidak ada data rekapitulasi.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-[#1e3a78] text-white text-xs font-bold">
                        <td colspan="2" class="py-2 px-3 uppercase tracking-wider">Total Realisasi Dus (Dibulatkan)</td>
                        <td class="py-2 px-3 text-right font-mono-num">{{ formatAngka($grand_total_pcs) }} Pcs</td>
                        <td></td>
                        <td class="py-2 px-3 text-right font-mono-num text-amber-300">{{ formatAngka($grand_total_dus) }} Dus</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
