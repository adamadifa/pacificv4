<div class="space-y-2.5">
    @php $total = 0; @endphp
    @forelse ($details as $d)
        @php $total += $d->jumlah; @endphp
        <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-3 shadow-2xs flex items-start justify-between gap-3">
            <div class="min-w-0 flex-1 space-y-1.5">
                <p class="text-xs font-bold text-slate-800 dark:text-slate-100 leading-snug">{{ $d->keterangan }}</p>
                <div class="flex items-center gap-1.5 flex-wrap">
                    <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-[10px] font-bold uppercase">{{ $d->nama_bank }}</span>
                    <span class="px-2 py-0.5 rounded-md bg-blue-50 dark:bg-blue-950/50 text-[#284c9a] dark:text-blue-300 text-[10px] font-bold uppercase">{{ $d->nama_kategori }}</span>
                </div>
            </div>
            <div class="text-right shrink-0">
                <span class="text-xs font-black font-mono-num whitespace-nowrap {{ $jenis == 'K' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                    {{ $jenis == 'K' ? '+' : '-' }} Rp {{ formatAngka($d->jumlah) }}
                </span>
                <p class="text-[10px] font-mono-num text-slate-400 mt-0.5">{{ date('H:i', strtotime($d->created_at ?? now())) }} WIB</p>
            </div>
        </div>
    @empty
        <div class="flex flex-col items-center justify-center py-8 text-center rounded-xl border border-dashed border-slate-200 dark:border-slate-800">
            <i data-lucide="receipt" class="w-6 h-6 text-slate-300 mb-2"></i>
            <p class="text-xs font-bold text-slate-400">Data tidak ditemukan</p>
        </div>
    @endforelse

    @if (count($details) > 0)
        <div class="rounded-xl {{ $jenis == 'K' ? 'bg-emerald-600' : 'bg-rose-600' }} p-3.5 text-white flex items-center justify-between gap-2 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-white/80">Total {{ $jenis == 'K' ? 'Penerimaan' : 'Pengeluaran' }}</span>
            <span class="text-base font-black font-mono-num whitespace-nowrap">Rp {{ formatAngka($total) }}</span>
        </div>
    @endif
</div>
