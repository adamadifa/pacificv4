<form action="{{ route('pencairanprogramikatan2026.storeapprove', Crypt::encrypt($pencairanprogram->kode_pencairan)) }}" method="POST" id="formApprovePencairan2026V2" class="space-y-3.5">
    @csrf

    <!-- Executive Summary Strip -->
    <div class="relative rounded-xl overflow-hidden bg-[#284c9a] text-white shadow-xs">
        <svg class="absolute -right-8 -top-10 w-48 h-48 text-white/[0.06] pointer-events-none" viewBox="0 0 200 200" fill="none">
            <circle cx="100" cy="100" r="85" stroke="currentColor" stroke-width="18" />
        </svg>
        <div class="relative z-10 grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-white/15 text-xs">
            <div class="p-3.5 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                </div>
                <div>
                    <span class="block text-[10px] text-white/75 font-bold uppercase">Kode Pencairan</span>
                    <span class="block text-sm font-black font-mono-num">{{ $pencairanprogram->kode_pencairan }}</span>
                    <span class="block text-[11px] text-white/60">{{ DateToIndo($pencairanprogram->tanggal) }}</span>
                </div>
            </div>
            <div class="p-3.5 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                    <i data-lucide="tag" class="w-4 h-4"></i>
                </div>
                <div class="min-w-0">
                    <span class="block text-[10px] text-white/75 font-bold uppercase">Program & Cabang</span>
                    <span class="block text-sm font-black truncate">{{ $pencairanprogram->nama_program }}</span>
                    <span class="inline-block mt-0.5 px-2 py-0.2 rounded bg-white/20 text-[10.5px] font-bold">{{ strtoupper($pencairanprogram->nama_cabang) }}</span>
                </div>
            </div>
            <div class="p-3.5 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                    <i data-lucide="calendar-range" class="w-4 h-4"></i>
                </div>
                <div>
                    <span class="block text-[10px] text-white/75 font-bold uppercase">Periode Penjualan</span>
                    <span class="block text-sm font-black">Semester {{ $pencairanprogram->semester }} {{ $pencairanprogram->tahun }}</span>
                    <span class="block text-[11px] text-white/60">{{ $detail->count() }} Pelanggan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Customer Table (Compact V2) -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden bg-white dark:bg-slate-900">
        <div class="overflow-x-auto max-h-[50vh] overflow-y-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap text-xs" id="loaddetailpencairan">
                <thead class="sticky top-0 z-20">
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="14" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 text-xs font-bold text-white">
                                    <i data-lucide="users" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span>Rincian Pencairan Pelanggan</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-white/15 text-[11px] font-bold font-mono-num text-white">
                                    {{ $detail->count() }} Pelanggan
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-2 px-3 border-r border-white/10 text-center w-10">No</th>
                        <th class="py-2 px-3 border-r border-white/10">Kode</th>
                        <th class="py-2 px-3 border-r border-white/10 min-w-[160px]">Nama Pelanggan</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Avg</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Target</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Total</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Incr</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Realisasi</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Rate</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Reward</th>
                        <th class="py-2 px-3 border-r border-white/10 text-center">Metode</th>
                        <th class="py-2 px-3 border-r border-white/10">Bank</th>
                        <th class="py-2 px-3 border-r border-white/10">No. Rekening</th>
                        <th class="py-2 px-3">Pemilik Rekening</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                    @php $grandTotalReward = 0; @endphp
                    @forelse ($detail as $d)
                        @php
                            $total_reward = $d->reward;
                            $grandTotalReward += $total_reward;
                        @endphp
                        <tr class="hover:bg-slate-50/90 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-500">{{ $loop->iteration }}</td>
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ $d->kode_pelanggan }}</td>
                            <td class="py-1.5 px-3 font-semibold text-slate-800 dark:text-slate-100">{{ $d->nama_pelanggan }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->avg ?? 0) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->target_perbulan ?? 0) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ formatAngka(($d->avg ?? 0) + ($d->target_perbulan ?? 0)) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-sky-600 dark:text-sky-400">{{ formatAngka($d->kenaikan_per_bulan) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-amber-600">
                                {{ formatAngka($d->realisasi) }}
                                @if (($d->kredit_melebihi_top ?? 0) > 0)
                                    <span class="ml-1 px-1.5 py-0.2 rounded bg-rose-100 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 text-[10px] font-bold">-{{ formatAngka($d->kredit_melebihi_top) }}</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-sky-600 dark:text-sky-400">{{ formatAngka($d->rate) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-extrabold text-emerald-600 dark:text-emerald-400">{{ formatAngka($total_reward) }}</td>
                            <td class="py-1.5 px-3 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-300 text-[10.5px] font-bold">
                                    {{ $d->metode_pembayaran }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3 font-medium text-slate-700 dark:text-slate-200">{{ $d->bank ?: '-' }}</td>
                            <td class="py-1.5 px-3 font-mono-num text-slate-600 dark:text-slate-300">{{ $d->no_rekening ?: '-' }}</td>
                            <td class="py-1.5 px-3 text-slate-600 dark:text-slate-300">{{ $d->pemilik_rekening ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="14" class="py-6 text-center text-xs text-slate-400">Belum ada detail pelanggan.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="sticky bottom-0 z-10">
                    <tr class="bg-[#1e3a78] text-white text-xs font-bold">
                        <td colspan="9" class="py-2 px-3 text-right uppercase tracking-wider">Total Reward</td>
                        <td class="py-2 px-3 text-right font-mono-num text-amber-300">{{ formatAngka($grandTotalReward) }}</td>
                        <td colspan="4"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Right-Aligned Approval Buttons -->
    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="$('#modalDetailApprovePencairan2026').addClass('hidden'); $('#modalContentDetailApprovePencairan2026').html('');"
            class="inline-flex items-center justify-center h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-bold transition cursor-pointer">
            Tutup
        </button>
        <button type="submit" name="decline" value="1"
            class="btnApprovePencairan2026Action inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="thumbs-down" class="w-3.5 h-3.5"></i>
            <span>Tolak</span>
        </button>
        <button type="submit"
            class="btnApprovePencairan2026Action inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="thumbs-up" class="w-3.5 h-3.5"></i>
            <span>Setujui</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        $("#formApprovePencairan2026V2").on("submit", function() {
            const $btns = $(this).find(".btnApprovePencairan2026Action");
            setTimeout(function() {
                $btns.prop("disabled", true).addClass("opacity-75 cursor-not-allowed pointer-events-none");
            }, 10);
        });
    });
</script>
