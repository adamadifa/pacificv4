@php
    $total_cashback = 0;
    $metode_pembayaran = [
        'TN' => 'Tunai',
        'TF' => 'Transfer',
        'VC' => 'Voucher',
        'SM' => 'Simpanan',
    ];
@endphp
@forelse ($detailpencairan as $d)
    @php
        $cashback = ($d->diskon_kumulatif ?? 0) - ($d->diskon_reguler ?? 0);
        $total_cashback += $cashback;
    @endphp
    <tr class="{{ $d->top == 30 ? 'bg-amber-50/70 dark:bg-amber-950/30 hover:bg-amber-100/70 dark:hover:bg-amber-950/50' : 'hover:bg-slate-50/80 dark:hover:bg-slate-800/50' }} transition">
        <td class="py-1.5 px-3 text-center text-slate-500 font-mono-num">{{ $loop->iteration }}</td>
        <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-700 dark:text-slate-200">{{ $d->kode_pelanggan }}</td>
        <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d->nama_pelanggan }}</td>
        <td class="py-1.5 px-3 text-right font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($d->jumlah) }}</td>
        <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->diskon_reguler) }}</td>
        <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->diskon_kumulatif) }}</td>
        <td class="py-1.5 px-3 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400">{{ formatAngka($cashback) }}</td>
        <td class="py-1.5 px-3 text-center">
            @if (!empty($d->metode_bayar))
                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-[10px] font-bold">
                    {{ $metode_pembayaran[$d->metode_bayar] ?? $d->metode_bayar }}
                </span>
            @else
                <span class="text-slate-400">-</span>
            @endif
        </td>
        <td class="py-1.5 px-3 font-mono-num text-slate-600 dark:text-slate-300">{{ $d->no_rekening ?: '-' }}</td>
        <td class="py-1.5 px-3 text-slate-700 dark:text-slate-200">{{ $d->pemilik_rekening ?: '-' }}</td>
        <td class="py-1.5 px-3 text-slate-700 dark:text-slate-200">{{ $d->bank ?: '-' }}</td>
        <td class="py-1.5 px-3 text-center">
            <div class="flex items-center justify-center gap-1">
                <button type="button"
                        class="btnDetailfaktur w-6 h-6 rounded-md bg-blue-50 dark:bg-blue-950/60 hover:bg-blue-100 dark:hover:bg-blue-900/60 text-[#284c9a] dark:text-blue-300 inline-flex items-center justify-center transition cursor-pointer"
                        kode_pelanggan="{{ $d['kode_pelanggan'] }}"
                        top="{{ $d->top }}"
                        title="Lihat Detail Faktur">
                    <i data-lucide="file-search" class="w-3 h-3"></i>
                </button>
                @if (
                    ($user->hasRole(['operation manager', 'sales marketing manager']) && $d->rsm == null)
                    || ($user->hasRole('regional sales manager') && $d->gm == null)
                    || ($user->hasRole('gm marketing') && $d->direktur == null)
                    || $user->hasRole(['super admin', 'direktur'])
                )
                    <button type="button"
                            class="deletedetailpencairan w-6 h-6 rounded-md bg-rose-50 dark:bg-rose-950/50 hover:bg-rose-100 dark:hover:bg-rose-900/60 text-rose-600 dark:text-rose-400 inline-flex items-center justify-center transition cursor-pointer"
                            kode_pelanggan="{{ $d->kode_pelanggan }}"
                            title="Hapus Pelanggan">
                        <i data-lucide="trash-2" class="w-3 h-3"></i>
                    </button>
                @endif
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="12" class="py-8 px-3 text-center text-xs text-slate-400">
            Belum ada pelanggan ditambahkan pada pencairan ini.
        </td>
    </tr>
@endforelse
<tr class="bg-slate-50 dark:bg-slate-800/80 border-t border-slate-200 dark:border-slate-700">
    <td colspan="6" class="py-2 px-3 text-right text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">
        Grand Total Cashback
    </td>
    <td class="py-2 px-3 text-right text-xs font-black font-mono-num text-emerald-600 dark:text-emerald-400">
        {{ formatAngka($total_cashback) }}
    </td>
    <td colspan="5"></td>
</tr>
