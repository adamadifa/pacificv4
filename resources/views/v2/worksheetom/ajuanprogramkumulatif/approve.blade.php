<form action="{{ route('ajuankumulatif.storeapprove', Crypt::encrypt($programkumulatif->no_pengajuan)) }}" method="POST" id="formApproveKumulatifV2" class="space-y-3.5">
    @csrf

    <!-- Executive Summary Strip -->
    <div class="relative rounded-xl overflow-hidden bg-[#284c9a] text-white shadow-xs">
        <svg class="absolute -right-8 -top-10 w-44 h-44 text-white/[0.06] pointer-events-none" viewBox="0 0 200 200" fill="none">
            <circle cx="100" cy="100" r="85" stroke="currentColor" stroke-width="18" />
        </svg>
        <div class="relative z-10 grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15 text-xs">
            <div class="p-3">
                <span class="block text-[10px] text-white/75 font-bold uppercase">No. Pengajuan</span>
                <span class="block text-sm font-black font-mono-num mt-0.5">{{ $programkumulatif->no_pengajuan }}</span>
            </div>
            <div class="p-3">
                <span class="block text-[10px] text-white/75 font-bold uppercase">No. Dokumen</span>
                <span class="block text-sm font-black font-mono-num mt-0.5">{{ $programkumulatif->nomor_dokumen ?: '-' }}</span>
            </div>
            <div class="p-3">
                <span class="block text-[10px] text-white/75 font-bold uppercase">Tanggal</span>
                <span class="block text-sm font-black mt-0.5">{{ DateToIndo($programkumulatif->tanggal) }}</span>
            </div>
            <div class="p-3">
                <span class="block text-[10px] text-white/75 font-bold uppercase">Cabang</span>
                <span class="block text-sm font-black mt-0.5">{{ strtoupper($programkumulatif->kode_cabang) }}</span>
            </div>
        </div>
    </div>

    <!-- Detail Pelanggan Table -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden bg-white dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap text-xs">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="6" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 text-xs font-bold text-white">
                                    <i data-lucide="users" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span>Daftar Pelanggan Program Kumulatif</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-white/15 text-[11px] font-bold font-mono-num">
                                    {{ $detail->count() }} Pelanggan
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-2 px-3 border-r border-white/10 text-center w-10">No.</th>
                        <th class="py-2 px-3 border-r border-white/10">Kode</th>
                        <th class="py-2 px-3 border-r border-white/10 min-w-[180px]">Nama Pelanggan</th>
                        <th class="py-2 px-3 border-r border-white/10">Pembayaran</th>
                        <th class="py-2 px-3 border-r border-white/10">No. Rekening</th>
                        <th class="py-2 px-3 text-center">Doc</th>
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
                        <tr class="hover:bg-slate-50/90 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-500">{{ $loop->iteration }}</td>
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ $d->kode_pelanggan }}</td>
                            <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d->nama_pelanggan }}</td>
                            <td class="py-1.5 px-3 text-slate-700 dark:text-slate-200">{{ $metode_pembayaran[$d->metode_pembayaran] ?? $d->metode_pembayaran }}</td>
                            <td class="py-1.5 px-3 font-mono-num text-slate-600 dark:text-slate-300">{{ $d->no_rekening ?: '-' }}</td>
                            <td class="py-1.5 px-3 text-center">
                                @if ($d->file_doc != null)
                                    <a href="/storage/ajuanprogramkumulatif/{{ $d->file_doc }}" target="_blank" title="Lihat Dokumen"
                                       class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400 hover:bg-sky-100 transition">
                                        <i data-lucide="file-text" class="w-3 h-3"></i>
                                    </a>
                                @else
                                    <span class="text-slate-300 dark:text-slate-600">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-xs text-slate-400">Belum ada detail pelanggan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right-Aligned Action Buttons -->
    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="$('#modalApproveKumulatif').addClass('hidden'); $('#modalContentApproveKumulatif').html('');"
            class="inline-flex items-center justify-center h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-bold transition cursor-pointer">
            Tutup
        </button>
        <button type="submit" name="decline" value="1"
            class="btnApproveKumulatifAction inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="thumbs-down" class="w-3.5 h-3.5"></i>
            <span>Tolak</span>
        </button>
        <button type="submit"
            class="btnApproveKumulatifAction inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="thumbs-up" class="w-3.5 h-3.5"></i>
            <span>Approve</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        $("#formApproveKumulatifV2").on("submit", function() {
            const $btns = $(this).find(".btnApproveKumulatifAction");
            setTimeout(function() {
                $btns.prop("disabled", true).addClass("opacity-75 cursor-not-allowed pointer-events-none");
            }, 10);
        });
    });
</script>
