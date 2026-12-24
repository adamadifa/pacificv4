<div class="space-y-3">
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-800/40 p-3 sm:p-3.5">
        <div class="grid grid-cols-3 gap-3 text-xs">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Kode HPP</span>
                <span class="font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ $hpp->kode_hpp }}</span>
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Bulan</span>
                <span class="font-bold text-slate-800 dark:text-slate-100">{{ $namabulan[$hpp->bulan] ?? $hpp->bulan }}</span>
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Tahun</span>
                <span class="font-mono-num font-bold text-slate-800 dark:text-slate-100">{{ $hpp->tahun }}</span>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">
        <div class="overflow-x-auto max-h-[360px] overflow-y-auto scrollbar-thin">
            <table class="w-full text-xs text-left border-collapse whitespace-nowrap">
                <thead class="sticky top-0 z-10">
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="3" class="px-3.5 py-2 font-bold text-xs uppercase tracking-wider">Rincian Harga HPP</th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90">
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider w-28">Kode Produk</th>
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider">Nama Produk</th>
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-right">Harga</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                    @foreach ($detail as $d)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ $d->kode_produk }}</td>
                            <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d->nama_produk }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-800 dark:text-slate-100">{{ formatAngka($d->harga_hpp) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
