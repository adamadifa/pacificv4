<div class="space-y-3 text-xs">
    <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 grid grid-cols-2 sm:grid-cols-4 gap-2">
        <div><span class="text-slate-400 block text-[10px]">No. Pengajuan</span><strong class="font-mono-num">{{ $programikatan->no_pengajuan }}</strong></div>
        <div><span class="text-slate-400 block text-[10px]">Cabang</span><strong>{{ textUpperCase($programikatan->nama_cabang) }}</strong></div>
        <div><span class="text-slate-400 block text-[10px]">Total Target Qty</span><strong class="font-mono-num">{{ formatAngka($detail->sum('total_target_qty')) }} Dus</strong></div>
        <div><span class="text-slate-400 block text-[10px]">Total Est. Reward</span><strong class="font-mono-num text-emerald-600">Rp {{ formatAngka($detail->sum('reward_estimasi')) }}</strong></div>
    </div>

    <div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700 max-h-72">
        <table class="w-full text-left border-collapse whitespace-nowrap text-xs">
            <thead class="bg-[#284c9a] text-white sticky top-0">
                <tr>
                    <th class="py-2 px-3">Pelanggan</th>
                    <th class="py-2 px-3 text-right">Baseline Qty</th>
                    <th class="py-2 px-3 text-center">Growth</th>
                    <th class="py-2 px-3 text-right">Target Qty</th>
                    <th class="py-2 px-3 text-right">Est. Reward</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach ($detail as $d)
                    <tr>
                        <td class="py-2 px-3 font-semibold">{{ $d->nama_pelanggan }}</td>
                        <td class="py-2 px-3 text-right font-mono-num">{{ formatAngka($d->baseline_qty) }} dus</td>
                        <td class="py-2 px-3 text-center font-mono-num">{{ $d->is_new_outlet ? 'Proporsional' : number_format($d->growth_percent, 1) . '%' }}</td>
                        <td class="py-2 px-3 text-right font-mono-num font-bold">{{ formatAngka($d->total_target_qty) }} dus</td>
                        <td class="py-2 px-3 text-right font-mono-num font-bold text-emerald-600">Rp {{ formatAngka($d->reward_estimasi) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <form action="{{ route('programikatan2027kat2.storeapprove', Crypt::encrypt($programikatan->no_pengajuan)) }}" method="POST" class="flex justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        @csrf
        <button type="submit" name="decline" value="1" class="h-[36px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold cursor-pointer">Tolak</button>
        <button type="submit" name="approve" value="1" class="h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white font-bold cursor-pointer">Setujui Pengajuan</button>
    </form>
</div>
