@php
    $grandtotal_reward = 0;
    $namabulan = config('global.nama_bulan');
@endphp

<div class="space-y-3">
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs whitespace-nowrap border-collapse">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="4" class="px-3.5 py-2 text-left">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="history" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span class="text-xs font-bold text-white">Rincian Simpanan Kumulatif</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-white/15 text-white text-[10px] font-bold font-mono-num">
                                    {{ count($detailsimpanan) }} Transaksi
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                        <th class="py-2 px-3 text-left">Tanggal</th>
                        <th class="py-2 px-3 text-left">Periode</th>
                        <th class="py-2 px-3 text-center">Program</th>
                        <th class="py-2 px-3 text-right">Total Simpanan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                    @forelse ($detailsimpanan as $d)
                        @php $grandtotal_reward += $d->total_reward; @endphp
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition">
                            <td class="py-1.5 px-3 text-slate-700 dark:text-slate-200">{{ formatIndo($d->tanggal) }}</td>
                            <td class="py-1.5 px-3 text-slate-700 dark:text-slate-200">
                                {{ !empty($d->bulan) && isset($namabulan[(int) $d->bulan]) ? $namabulan[(int) $d->bulan] : $d->bulan }} {{ $d->tahun }}
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-[10px] font-bold">
                                    {{ $d->kode_program == 'PR001' ? 'BB & DP' : 'AIDA' }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-semibold text-emerald-600 dark:text-emerald-400">
                                {{ formatAngka($d->total_reward) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 px-3 text-center text-xs text-slate-400">
                                Belum ada rincian simpanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 dark:bg-slate-800/80 border-t border-slate-200 dark:border-slate-700">
                        <td colspan="3" class="py-2 px-3 text-right text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                            Grand Total
                        </td>
                        <td class="py-2 px-3 text-right text-xs font-black font-mono-num text-emerald-600 dark:text-emerald-400">
                            {{ formatAngka($grandtotal_reward) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="flex items-center justify-end pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" data-close-modal="modal"
                class="h-[34px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition cursor-pointer">
            Tutup
        </button>
    </div>
</div>
