<form action="{{ route('ajuanprogramikatan.storeapprove', Crypt::encrypt($programikatan->no_pengajuan)) }}" method="POST" id="formApproveAjuan" class="space-y-3.5">
    @csrf

    <!-- Executive Summary Strip -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-800/40 p-3 sm:p-3.5">
        <div class="flex items-center justify-between pb-2 mb-2.5 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-200">
                <i data-lucide="file-text" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
                <span>Ringkasan Pengajuan Program</span>
            </div>
            <span class="px-2 py-0.5 rounded-md bg-[#284c9a] text-white text-[11px] font-bold font-mono-num">
                {{ $programikatan->no_pengajuan }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5 text-xs">
            <div>
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">No. Dokumen</span>
                <span class="font-bold text-slate-700 dark:text-slate-200 font-mono-num">{{ $programikatan->nomor_dokumen }}</span>
            </div>
            <div>
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Tanggal</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ DateToIndo($programikatan->tanggal) }}</span>
            </div>
            <div>
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Periode Penjualan</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ DateToIndo($programikatan->periode_dari) }} s.d {{ DateToIndo($programikatan->periode_sampai) }}</span>
            </div>
            <div>
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Program</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ $programikatan->nama_program }}</span>
            </div>
            <div>
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Cabang</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ $programikatan->kode_cabang }}</span>
            </div>
        </div>
    </div>

    <!-- Detail Pelanggan Table -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden bg-white dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="15" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 text-xs font-bold text-white">
                                    <i data-lucide="users" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span>Daftar Pelanggan Program</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-white/15 text-[11px] font-bold font-mono-num">
                                    {{ $detail->count() }} Pelanggan
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-center">No.</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10">Kode</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 min-w-[160px]">Nama Pelanggan</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-center">Avg</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-center">Target</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-center">%</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-right">Reward</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-right">TOP</th>
                        <th colspan="3" class="py-1.5 px-3 border-b border-r border-white/10 text-center">Budget</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10">PMB</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-right">Pencairan</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-center">Doc</th>
                        <th rowspan="2" class="py-2 px-3 text-center">Target</th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[10.5px] font-bold uppercase tracking-wider">
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-right">SMM</th>
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-right">RSM</th>
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-right">GM</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                    @php
                        $metode_pembayaran = [
                            'TN' => 'Tunai',
                            'TF' => 'Transfer',
                            'VC' => 'Voucher',
                        ];
                    @endphp
                    @forelse ($detail as $d)
                        @php
                            $kenaikan = $d->qty_target - $d->qty_rata_rata;
                            $persentase = !empty($d->qty_rata_rata) ? ($kenaikan / $d->qty_rata_rata) * 100 : 0;
                        @endphp
                        <tr class="hover:bg-slate-50/90 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-500">{{ $loop->iteration }}</td>
                            <td class="py-1.5 px-3 font-mono-num font-bold text-slate-700 dark:text-slate-200">{{ $d->kode_pelanggan }}</td>
                            <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d->nama_pelanggan }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->qty_rata_rata) }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ formatAngka($d->qty_target) }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num font-semibold text-emerald-600 dark:text-emerald-400">{{ number_format($persentase, 2) }}%</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($d->reward) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ $d->top }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->budget_smm) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->budget_rsm) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->budget_gm) }}</td>
                            <td class="py-1.5 px-3 text-slate-700 dark:text-slate-200">{{ $metode_pembayaran[$d->metode_pembayaran] ?? $d->metode_pembayaran }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ $d->periode_pencairan }} Bulan</td>
                            <td class="py-1.5 px-3 text-center">
                                @if ($d->file_doc != null)
                                    <a href="/storage/ajuanprogramikatan/{{ $d->file_doc }}" target="_blank" title="Lihat Dokumen"
                                       class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400 hover:bg-sky-100 transition">
                                        <i data-lucide="file-text" class="w-3 h-3"></i>
                                    </a>
                                @else
                                    <span class="text-slate-300 dark:text-slate-600">-</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <button type="button" title="Detail Target Bulanan"
                                    class="btnDetailTarget w-6 h-6 rounded-md bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 hover:bg-blue-100 inline-flex items-center justify-center transition cursor-pointer"
                                    data-kode-pelanggan="{{ Crypt::encrypt($d->kode_pelanggan) }}"
                                    data-no-pengajuan="{{ Crypt::encrypt($d->no_pengajuan) }}">
                                    <i data-lucide="list" class="w-3 h-3"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="15" class="py-6 text-center text-xs text-slate-400">Belum ada detail pelanggan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Action Buttons (Right-Aligned) -->
    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="$('#modalApproveAjuan').addClass('hidden'); $('#modalContentApproveAjuan').html('');"
            class="inline-flex items-center justify-center h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-bold transition cursor-pointer">
            Tutup
        </button>
        <button type="submit" name="decline" value="1"
            class="btnApproveAction inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="thumbs-down" class="w-3.5 h-3.5"></i>
            <span>Tolak</span>
        </button>
        <button type="submit"
            class="btnApproveAction inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="thumbs-up" class="w-3.5 h-3.5"></i>
            <span>Approve</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        $("#formApproveAjuan").on("submit", function() {
            const $btns = $(this).find(".btnApproveAction");
            setTimeout(function() {
                $btns.prop("disabled", true).addClass("opacity-75 cursor-not-allowed pointer-events-none");
            }, 10);
        });
    });
</script>
