<div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden bg-white dark:bg-slate-900">
    <table class="w-full text-left border-collapse whitespace-nowrap" id="targetperbulantable">
        <thead>
            <tr class="bg-[#284c9a] text-white">
                <th colspan="3" class="px-3.5 py-2">
                    <div class="flex items-center gap-2 text-xs font-bold text-white">
                        <i data-lucide="target" class="w-3.5 h-3.5 text-blue-200"></i>
                        <span>Rincian Target Per Bulan</span>
                    </div>
                </th>
            </tr>
            <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                <th class="py-2 px-3 border-r border-white/10">Bulan</th>
                <th class="py-2 px-3 border-r border-white/10 text-center">Tahun</th>
                <th class="py-2 px-3 text-right">Target</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
            @php
                $total_target = 0;
            @endphp
            @forelse ($detailtarget as $d)
                @php
                    $total_target += $d->target_perbulan;
                @endphp
                <tr class="targetbulanan hover:bg-slate-50/90 dark:hover:bg-slate-800/50 transition-colors">
                    <td class="py-1.5 px-3 font-medium text-slate-700 dark:text-slate-200">
                        {{ getMonthName($d->bulan) }}
                    </td>
                    <td class="py-1.5 px-3 text-center font-mono-num text-slate-600 dark:text-slate-300">
                        {{ $d->tahun }}
                    </td>
                    <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-800 dark:text-slate-100">
                        {{ formatAngka($d->target_perbulan) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="py-5 text-center text-xs text-slate-400">Belum ada rincian target.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="bg-[#1e3a78] text-white text-xs font-bold">
                <td colspan="2" class="py-2 px-3 uppercase tracking-wider">Total Target</td>
                <td class="py-2 px-3 text-right font-mono-num" id="gradTotaltarget">{{ formatAngka($total_target) }}</td>
            </tr>
        </tfoot>
    </table>
</div>
