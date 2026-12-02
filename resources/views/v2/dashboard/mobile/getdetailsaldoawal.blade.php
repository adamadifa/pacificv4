<div class="space-y-2.5">
    @php $total = 0; @endphp
    @forelse ($details as $d)
        @php $total += $d->jumlah; @endphp
        <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-3 shadow-2xs flex items-center justify-between gap-3">
            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold text-slate-800 dark:text-slate-100 leading-snug">{{ $d->nama_bank }}</p>
                <p class="text-[11px] font-mono-num text-slate-400 mt-0.5">{{ $d->no_rekening }}</p>
            </div>
            <span class="text-xs font-black font-mono-num text-[#284c9a] dark:text-blue-400 whitespace-nowrap shrink-0">
                Rp {{ formatAngka($d->jumlah) }}
            </span>
        </div>
    @empty
        <div class="flex flex-col items-center justify-center py-8 text-center rounded-xl border border-dashed border-slate-200 dark:border-slate-800">
            <i data-lucide="database-zap" class="w-6 h-6 text-slate-300 mb-2"></i>
            <p class="text-xs font-bold text-slate-400">Data tidak ditemukan</p>
        </div>
    @endforelse

    @if (count($details) > 0)
        <div class="rounded-xl bg-[#284c9a] p-3.5 text-white flex items-center justify-between gap-2 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-white/75">Total Saldo</span>
            <span class="text-base font-black font-mono-num whitespace-nowrap">Rp {{ formatAngka($total) }}</span>
        </div>
    @endif
</div>
