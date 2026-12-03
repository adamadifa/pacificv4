@php
    $total_reward = $perolehanvoucher->sum('total_reward');
    $total_digunakan = $pemakaianvoucher->sum('jumlah');
    $sisa_saldo = $total_reward - $total_digunakan;
    $namabulan = config('global.nama_bulan');
@endphp

<div class="space-y-3">
    <!-- Pacific Navy Summary Strip -->
    <div class="relative bg-[#284c9a] rounded-xl overflow-hidden shadow-xs text-white">
        <svg class="absolute right-0 top-0 h-full w-48 text-white/[0.06] pointer-events-none" viewBox="0 0 200 120" fill="none">
            <circle cx="170" cy="20" r="90" stroke="currentColor" stroke-width="28"/>
            <circle cx="170" cy="20" r="48" stroke="currentColor" stroke-width="16"/>
        </svg>
        <div class="relative grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/15">
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Pelanggan</div>
                <div class="text-xs font-black mt-0.5 truncate">{{ $pelanggan->nama_pelanggan ?? '-' }}</div>
                <div class="text-[11px] text-white/75 font-mono-num mt-0.5">{{ $pelanggan->kode_pelanggan ?? '-' }}</div>
            </div>
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Total Reward</div>
                <div class="text-sm font-black font-mono-num mt-0.5">Rp {{ formatAngka($total_reward) }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">{{ count($perolehanvoucher) }} Pencairan</div>
            </div>
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Total Digunakan</div>
                <div class="text-sm font-black font-mono-num mt-0.5">Rp {{ formatAngka($total_digunakan) }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">{{ count($pemakaianvoucher) }} Pembayaran</div>
            </div>
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Sisa Saldo</div>
                <div class="text-sm font-black font-mono-num mt-0.5">Rp {{ formatAngka($sisa_saldo) }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">Saldo Aktif Voucher</div>
            </div>
        </div>
    </div>

    <!-- Segmented Tabs -->
    <div class="flex items-center gap-1.5 border-b border-slate-200/80 dark:border-slate-800 pb-2.5">
        <button type="button" data-voucher-tab="tabPerolehan"
                class="voucher-tab-btn inline-flex items-center gap-1.5 h-[32px] px-3.5 rounded-lg text-xs font-bold bg-[#284c9a] text-white shadow-xs transition cursor-pointer">
            <i data-lucide="award" class="w-3.5 h-3.5"></i>
            <span>Perolehan Voucher ({{ count($perolehanvoucher) }})</span>
        </button>
        <button type="button" data-voucher-tab="tabPemakaian"
                class="voucher-tab-btn inline-flex items-center gap-1.5 h-[32px] px-3.5 rounded-lg text-xs font-bold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition cursor-pointer">
            <i data-lucide="receipt" class="w-3.5 h-3.5"></i>
            <span>Pemakaian Voucher ({{ count($pemakaianvoucher) }})</span>
        </button>
    </div>

    <!-- Tab Perolehan Voucher -->
    <div id="tabPerolehan" class="voucher-tab-panel rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs whitespace-nowrap border-collapse">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="6" class="px-3.5 py-2 text-left">
                            <div class="flex items-center gap-2">
                                <i data-lucide="award" class="w-3.5 h-3.5 text-blue-200"></i>
                                <span class="text-xs font-bold text-white">Histori Perolehan Reward Voucher</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                        <th class="py-2 px-3 text-center w-10">No</th>
                        <th class="py-2 px-3 text-left">Kode Pencairan</th>
                        <th class="py-2 px-3 text-left">Tanggal</th>
                        <th class="py-2 px-3 text-left">Periode</th>
                        <th class="py-2 px-3 text-center">Program</th>
                        <th class="py-2 px-3 text-right">Reward Voucher</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                    @forelse ($perolehanvoucher as $d)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition">
                            <td class="py-1.5 px-3 text-center text-slate-500 font-mono-num">{{ $loop->iteration }}</td>
                            <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-800 dark:text-slate-100">{{ $d->kode_pencairan }}</td>
                            <td class="py-1.5 px-3 text-slate-600 dark:text-slate-300">{{ formatIndo($d->tanggal) }}</td>
                            <td class="py-1.5 px-3 text-slate-700 dark:text-slate-200">
                                {{ !empty($d->bulan) && isset($namabulan[(int) $d->bulan]) ? $namabulan[(int) $d->bulan] : $d->bulan }} {{ $d->tahun }}
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-[10px] font-bold">
                                    {{ $d->kode_program == 'PR001' ? 'BB & DP' : 'AIDA' }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400">
                                {{ formatAngka($d->total_reward) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 px-3 text-center text-xs text-slate-400">
                                Belum ada histori perolehan voucher.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 dark:bg-slate-800/80 border-t border-slate-200 dark:border-slate-700">
                        <td colspan="5" class="py-2 px-3 text-right text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                            Total Perolehan Voucher
                        </td>
                        <td class="py-2 px-3 text-right text-xs font-black font-mono-num text-emerald-600 dark:text-emerald-400">
                            {{ formatAngka($total_reward) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Tab Pemakaian Voucher -->
    <div id="tabPemakaian" class="voucher-tab-panel hidden rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs whitespace-nowrap border-collapse">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="5" class="px-3.5 py-2 text-left">
                            <div class="flex items-center gap-2">
                                <i data-lucide="receipt" class="w-3.5 h-3.5 text-blue-200"></i>
                                <span class="text-xs font-bold text-white">Histori Pemakaian Voucher pada Faktur</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                        <th class="py-2 px-3 text-center w-10">No</th>
                        <th class="py-2 px-3 text-left">No. Bukti</th>
                        <th class="py-2 px-3 text-left">Tanggal</th>
                        <th class="py-2 px-3 text-left">No. Faktur</th>
                        <th class="py-2 px-3 text-right">Jumlah Digunakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                    @forelse ($pemakaianvoucher as $p)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition">
                            <td class="py-1.5 px-3 text-center text-slate-500 font-mono-num">{{ $loop->iteration }}</td>
                            <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-800 dark:text-slate-100">{{ $p->no_bukti }}</td>
                            <td class="py-1.5 px-3 text-slate-600 dark:text-slate-300">{{ formatIndo($p->tanggal) }}</td>
                            <td class="py-1.5 px-3 font-mono-num text-slate-700 dark:text-slate-200">{{ $p->no_faktur }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-amber-600 dark:text-amber-400">
                                {{ formatAngka($p->jumlah) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 px-3 text-center text-xs text-slate-400">
                                Belum ada histori pemakaian voucher.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 dark:bg-slate-800/80 border-t border-slate-200 dark:border-slate-700">
                        <td colspan="4" class="py-2 px-3 text-right text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                            Total Digunakan
                        </td>
                        <td class="py-2 px-3 text-right text-xs font-black font-mono-num text-amber-600 dark:text-amber-400">
                            {{ formatAngka($total_digunakan) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="flex items-center justify-end pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" data-close-modal="modalDetailfaktur"
                class="h-[34px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition cursor-pointer">
            Tutup
        </button>
    </div>
</div>

<script>
    $(function() {
        $('.voucher-tab-btn').on('click', function() {
            const target = $(this).data('voucher-tab');
            $('.voucher-tab-btn')
                .removeClass('bg-[#284c9a] text-white shadow-xs')
                .addClass('bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700');
            $(this)
                .removeClass('bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700')
                .addClass('bg-[#284c9a] text-white shadow-xs');

            $('.voucher-tab-panel').addClass('hidden');
            $('#' + target).removeClass('hidden');
        });
    });
</script>
