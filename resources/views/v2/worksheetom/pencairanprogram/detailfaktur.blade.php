@php
    $total_qty = 0;
    $total_diskon = 0;
@endphp

<div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
    <div class="overflow-x-auto">
        <table class="w-full text-xs whitespace-nowrap border-collapse">
            <thead>
                <tr class="bg-[#284c9a] text-white">
                    <th colspan="9" class="px-3.5 py-2 text-left">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <i data-lucide="receipt" class="w-3.5 h-3.5 text-blue-200"></i>
                                <span class="text-xs font-bold text-white">Rincian Faktur Penjualan</span>
                            </div>
                            <span class="px-2 py-0.5 rounded-md bg-white/15 text-white text-[10px] font-bold font-mono-num">
                                {{ count($detailpenjualan) }} Faktur
                            </span>
                        </div>
                    </th>
                </tr>
                <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                    <th class="py-2 px-3 text-center w-10">No</th>
                    <th class="py-2 px-3 text-left">No. Faktur</th>
                    <th class="py-2 px-3 text-left">Tanggal</th>
                    <th class="py-2 px-3 text-left">Pelunasan</th>
                    <th class="py-2 px-3 text-center">TOP</th>
                    <th class="py-2 px-3 text-right">Qty</th>
                    <th class="py-2 px-3 text-right">Diskon</th>
                    <th class="py-2 px-3 text-right">Jml Diskon</th>
                    <th class="py-2 px-3 text-center">JT</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                @forelse ($detailpenjualan as $d)
                    @php
                        $total_qty += $d->jml_dus;
                        $total_diskon += $d->diskon_reguler;
                    @endphp
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition">
                        <td class="py-1.5 px-3 text-center text-slate-500 font-mono-num">{{ $loop->iteration }}</td>
                        <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-800 dark:text-slate-100">{{ $d->no_faktur }}</td>
                        <td class="py-1.5 px-3 text-slate-600 dark:text-slate-300">{{ formatIndo($d->tanggal) }}</td>
                        <td class="py-1.5 px-3 text-slate-600 dark:text-slate-300">{{ formatIndo($d->tanggal_pelunasan) }}</td>
                        <td class="py-1.5 px-3 text-center font-mono-num text-slate-700 dark:text-slate-200">
                            {{ hitungHari($d->tanggal, $d->tanggal_pelunasan) - 1 }} hari
                        </td>
                        <td class="py-1.5 px-3 text-right font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($d->jml_dus) }}</td>
                        <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->diskon) }}</td>
                        <td class="py-1.5 px-3 text-right font-mono-num font-semibold text-slate-800 dark:text-slate-100">{{ formatAngka($d->diskon_reguler) }}</td>
                        <td class="py-1.5 px-3 text-center">
                            @if ($d->jenis_transaksi == 'T')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-800 text-[10px] font-bold">
                                    Tunai
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-rose-50 dark:bg-rose-950/50 text-rose-700 dark:text-rose-300 border border-rose-200/80 dark:border-rose-800 text-[10px] font-bold">
                                    Kredit
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="py-6 px-3 text-center text-xs text-slate-400">
                            Tidak ada faktur ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="bg-slate-50 dark:bg-slate-800/80 border-t border-slate-200 dark:border-slate-700">
                    <td colspan="5" class="py-2 px-3 text-right text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                        Total
                    </td>
                    <td class="py-2 px-3 text-right text-xs font-black font-mono-num text-slate-800 dark:text-slate-100">
                        {{ formatAngka($total_qty) }}
                    </td>
                    <td></td>
                    <td class="py-2 px-3 text-right text-xs font-black font-mono-num text-[#284c9a] dark:text-blue-400">
                        {{ formatAngka($total_diskon) }}
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="flex items-center justify-end pt-3 mt-3 border-t border-slate-100 dark:border-slate-800">
    <button type="button" data-close-modal="modalDetailfaktur"
            class="h-[34px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition cursor-pointer">
        Tutup
    </button>
</div>
