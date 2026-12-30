<div class="space-y-3">
    <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200 text-xs flex flex-wrap items-center justify-between gap-2">
        <div>
            <div class="font-bold text-slate-800 dark:text-slate-100">{{ $detail->kode_pelanggan }} — {{ $detail->nama_pelanggan }}</div>
            <div class="text-[11px] text-slate-500">Periode: {{ date('d/m/Y', strtotime($detail->periode_dari)) }} - {{ date('d/m/Y', strtotime($detail->periode_sampai)) }} • Maks TOP {{ $topMax }} hari</div>
        </div>
        <div class="text-right font-mono-num">
            <div class="text-[11px] text-slate-500">Omzet Sah / Reward</div>
            <div class="font-bold text-emerald-600">Rp {{ formatAngka($detail->realisasi_omzet_sah) }} / Rp {{ formatAngka($detail->reward_dibayar) }}</div>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto max-h-[360px]">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-2 px-3">No. Faktur</th>
                        <th class="py-2 px-3">Tanggal</th>
                        <th class="py-2 px-3 text-center">Jenis</th>
                        <th class="py-2 px-3">Tgl Lunas</th>
                        <th class="py-2 px-3 text-center">Umur (Hr)</th>
                        <th class="py-2 px-3 text-right">Omzet Produk</th>
                        <th class="py-2 px-3 text-center">Status TOP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($faktur as $f)
                        @php
                            $umur = $f->tanggal_pelunasan ? (int) round((strtotime($f->tanggal_pelunasan) - strtotime($f->tanggal)) / 86400) : null;
                            $telat = $f->jenis_transaksi === 'K' && ((int)$f->status_lunas === 0 || ($umur !== null && $umur > $topMax));
                        @endphp
                        <tr class="{{ $telat ? 'bg-rose-50/60' : '' }}">
                            <td class="py-1.5 px-3 font-mono-num font-bold">{{ $f->no_faktur }}</td>
                            <td class="py-1.5 px-3 font-mono-num">{{ DateToIndo($f->tanggal) }}</td>
                            <td class="py-1.5 px-3 text-center font-bold">{{ $f->jenis_transaksi }}</td>
                            <td class="py-1.5 px-3 font-mono-num">{{ $f->tanggal_pelunasan ? DateToIndo($f->tanggal_pelunasan) : 'Belum Lunas' }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num">{{ $umur !== null ? $umur . ' hr' : '-' }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold">{{ formatAngka($f->omzet_produk) }}</td>
                            <td class="py-1.5 px-3 text-center">
                                @if ($telat)
                                    <span class="px-2 py-0.5 rounded bg-rose-100 text-rose-700 text-[10px] font-bold">Melebihi TOP</span>
                                @else
                                    <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[10px] font-bold">Sah</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-xs text-slate-400">Tidak ada faktur produk target pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
