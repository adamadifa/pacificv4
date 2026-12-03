<div class="space-y-3">
    <!-- Pacific Navy Summary Strip -->
    <div class="relative bg-[#284c9a] rounded-xl overflow-hidden shadow-xs text-white">
        <svg class="absolute right-0 top-0 h-full w-44 text-white/[0.06] pointer-events-none" viewBox="0 0 200 120" fill="none">
            <circle cx="170" cy="20" r="90" stroke="currentColor" stroke-width="28"/>
            <circle cx="170" cy="20" r="48" stroke="currentColor" stroke-width="16"/>
        </svg>
        <div class="relative grid grid-cols-2 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">No. Faktur</div>
                <div class="text-xs sm:text-sm font-black font-mono-num mt-0.5">{{ $faktur->no_faktur }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">{{ DateToIndo($faktur->tanggal) }}</div>
            </div>
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Pelanggan</div>
                <div class="text-xs font-black mt-0.5 truncate">{{ textUpperCase($faktur->nama_pelanggan) }}</div>
                <div class="text-[11px] text-white/75 mt-0.5 truncate">{{ $faktur->kode_pelanggan }} &bull; {{ $faktur->alamat_pelanggan }}</div>
            </div>
            <div class="p-3 col-span-2 sm:col-span-1">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Transaksi &amp; Kunjungan</div>
                <div class="text-xs font-black mt-0.5">{{ $faktur->jenis_transaksi == 'T' ? 'Tunai' : 'Kredit' }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">{{ $visit->jenis_kunjungan == 'OTD' ? 'OTD (On The Desk)' : 'OTS (On The Spot)' }}</div>
            </div>
        </div>
    </div>

    <!-- Detail Visit Card -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-900/60 p-3 sm:p-3.5 space-y-2.5">
        <div class="flex items-center gap-2 mb-2.5">
            <i data-lucide="clipboard-check" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
            <h4 class="text-xs font-bold text-slate-700 dark:text-slate-200">Rincian Hasil Kunjungan</h4>
        </div>

        <div class="grid grid-cols-1 gap-2 text-xs">
            <div class="p-2.5 rounded-lg border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900">
                <div class="text-[11px] font-bold text-slate-400 mb-0.5">Hasil Konfirmasi</div>
                <div class="text-slate-700 dark:text-slate-200 font-medium">{{ $visit->hasil_konfirmasi ?: '-' }}</div>
            </div>
            <div class="p-2.5 rounded-lg border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900">
                <div class="text-[11px] font-bold text-slate-400 mb-0.5">Note</div>
                <div class="text-slate-700 dark:text-slate-200 font-medium">{{ $visit->note ?: '-' }}</div>
            </div>
            <div class="p-2.5 rounded-lg border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900">
                <div class="text-[11px] font-bold text-slate-400 mb-0.5">Saran / Keluhan</div>
                <div class="text-slate-700 dark:text-slate-200 font-medium">{{ $visit->saran ?: '-' }}</div>
            </div>
            <div class="p-2.5 rounded-lg border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900">
                <div class="text-[11px] font-bold text-slate-400 mb-0.5">Action OM</div>
                <div class="text-slate-700 dark:text-slate-200 font-medium">{{ $visit->act_om ?: '-' }}</div>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" data-close-modal="modal"
                class="h-[34px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition cursor-pointer">
            Tutup
        </button>
    </div>
</div>
