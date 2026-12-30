<form action="{{ route('programikatan2027.storeapprove', Crypt::encrypt($programikatan->no_pengajuan)) }}" method="POST" class="space-y-3.5">
    @csrf

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700 text-xs">
        <div>
            <div class="text-[11px] text-slate-400">No. Pengajuan</div>
            <div class="font-bold font-mono-num text-slate-800 dark:text-slate-100">{{ $programikatan->no_pengajuan }}</div>
        </div>
        <div>
            <div class="text-[11px] text-slate-400">Cabang</div>
            <div class="font-bold text-slate-800 dark:text-slate-100">{{ textUpperCase($programikatan->nama_cabang) }}</div>
        </div>
        <div>
            <div class="text-[11px] text-slate-400">Periode</div>
            <div class="font-bold text-slate-800 dark:text-slate-100">
                {{ date('d/m/Y', strtotime($programikatan->periode_dari)) }} - {{ date('d/m/Y', strtotime($programikatan->periode_sampai)) }}
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">
        <div class="overflow-x-auto max-h-[340px]">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="8" class="px-3.5 py-2 text-xs font-bold">Daftar Peserta Program 2027 ({{ $detail->count() }} Pelanggan)</th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-2 px-3">Kode</th>
                        <th class="py-2 px-3">Nama Pelanggan</th>
                        <th class="py-2 px-3 text-right">Baseline 6 Bln</th>
                        <th class="py-2 px-3">Tier</th>
                        <th class="py-2 px-3 text-right">Growth</th>
                        <th class="py-2 px-3 text-right">Target 6 Bln</th>
                        <th class="py-2 px-3 text-right">Est. Reward</th>
                        <th class="py-2 px-3 text-center">Doc</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                    @foreach ($detail as $d)
                        <tr>
                            <td class="py-1.5 px-3 font-mono-num">{{ $d->kode_pelanggan }}</td>
                            <td class="py-1.5 px-3 font-semibold">{{ $d->nama_pelanggan }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num">{{ formatAngka($d->baseline_omzet) }}</td>
                            <td class="py-1.5 px-3">{{ $d->baseline_tier_label }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num">{{ formatAngka($d->growth_target) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold">{{ formatAngka($d->total_target_omzet) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-emerald-600">{{ formatAngka($d->reward_estimasi) }}</td>
                            <td class="py-1.5 px-3 text-center">
                                @if ($d->file_doc)
                                    <a href="/storage/programikatan2027/{{ $d->file_doc }}" target="_blank" class="text-sky-600 hover:underline font-bold">Lihat</a>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="closeModal2027()"
            class="h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 text-xs font-bold hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer">
            Tutup
        </button>
        <button type="submit" name="decline" value="1"
            class="h-[36px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold inline-flex items-center gap-1.5 transition cursor-pointer">
            <i data-lucide="x" class="w-3.5 h-3.5"></i>
            <span>Tolak</span>
        </button>
        <button type="submit" name="approve" value="1"
            class="h-[36px] px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold inline-flex items-center gap-1.5 transition cursor-pointer">
            <i data-lucide="check" class="w-3.5 h-3.5"></i>
            <span>Approve</span>
        </button>
    </div>
</form>
