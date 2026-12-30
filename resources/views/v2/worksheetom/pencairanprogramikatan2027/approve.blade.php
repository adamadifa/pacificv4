<form action="{{ route('pencairanprogramikatan2027.storeapprove', Crypt::encrypt($pencairan->kode_pencairan)) }}" method="POST" class="space-y-3.5">
    @csrf

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-xs">
        <div>
            <div class="text-[11px] text-slate-400">Kode Pencairan</div>
            <div class="font-bold font-mono-num">{{ $pencairan->kode_pencairan }}</div>
        </div>
        <div>
            <div class="text-[11px] text-slate-400">Cabang</div>
            <div class="font-bold">{{ textUpperCase($pencairan->nama_cabang) }}</div>
        </div>
        <div>
            <div class="text-[11px] text-slate-400">Semester / Tahun</div>
            <div class="font-bold">Sem {{ $pencairan->semester }} / {{ $pencairan->tahun }}</div>
        </div>
        <div>
            <div class="text-[11px] text-slate-400">Total Pencairan</div>
            <div class="font-black font-mono-num text-emerald-600">Rp {{ formatAngka($detail->sum('reward_dibayar')) }}</div>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto max-h-[340px]">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-2 px-3">Kode</th>
                        <th class="py-2 px-3">Nama Pelanggan</th>
                        <th class="py-2 px-3 text-right">Omzet Sah</th>
                        <th class="py-2 px-3 text-right">Growth Tercapai</th>
                        <th class="py-2 px-3 text-center">Status</th>
                        <th class="py-2 px-3 text-right">Reward Dibayar</th>
                        <th class="py-2 px-3">Rekening</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @foreach ($detail as $d)
                        <tr>
                            <td class="py-1.5 px-3 font-mono-num">{{ $d->kode_pelanggan }}</td>
                            <td class="py-1.5 px-3 font-semibold">{{ $d->nama_pelanggan }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num">{{ formatAngka($d->realisasi_omzet_sah) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num">{{ formatAngka($d->growth_tercapai) }}</td>
                            <td class="py-1.5 px-3 text-center font-bold">{{ $d->status_pencapaian }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-emerald-600">{{ formatAngka($d->reward_dibayar) }}</td>
                            <td class="py-1.5 px-3">{{ $d->bank ? $d->bank . ' • ' . $d->no_rekening : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
        <button type="button" onclick="closeModalPencairan2027()"
            class="h-[36px] px-4 rounded-lg border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-100 transition cursor-pointer">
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
