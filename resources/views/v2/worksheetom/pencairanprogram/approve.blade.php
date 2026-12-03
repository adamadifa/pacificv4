@php
    $metode_pembayaran = [
        'TN' => 'Tunai',
        'TF' => 'Transfer',
        'VC' => 'Voucher',
        'SM' => 'Simpanan',
    ];
    $grandtotal = 0;
@endphp

<form action="{{ route('pencairanprogram.storeapprove', Crypt::encrypt($pencairanprogram->kode_pencairan)) }}"
      id="formApprovePencairan" method="POST" class="space-y-3">
    @csrf

    <!-- Pacific Navy Summary Strip -->
    <div class="relative bg-[#284c9a] rounded-xl overflow-hidden shadow-xs text-white">
        <svg class="absolute right-0 top-0 h-full w-48 text-white/[0.06] pointer-events-none" viewBox="0 0 200 120" fill="none">
            <circle cx="170" cy="20" r="90" stroke="currentColor" stroke-width="28"/>
            <circle cx="170" cy="20" r="48" stroke="currentColor" stroke-width="16"/>
        </svg>
        <div class="relative grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Kode Pencairan</div>
                <div class="text-xs sm:text-sm font-black font-mono-num mt-0.5">{{ $pencairanprogram->kode_pencairan }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">{{ DateToIndo($pencairanprogram->tanggal) }}</div>
            </div>
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Program &amp; Cabang</div>
                <div class="text-xs sm:text-sm font-black mt-0.5">{{ $pencairanprogram->kode_program == 'PR001' ? 'BB & DP' : 'AIDA' }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">{{ $pencairanprogram->kode_cabang }}</div>
            </div>
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Periode Penjualan</div>
                <div class="text-xs sm:text-sm font-black mt-0.5">{{ ($namabulan[$pencairanprogram->bulan] ?? $pencairanprogram->bulan) . ' ' . $pencairanprogram->tahun }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">{{ count($detailpencairan) }} Pelanggan</div>
            </div>
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Total Cashback</div>
                @php
                    $totalCashbackSummary = collect($detailpencairan)->sum(fn($item) => ($item->diskon_kumulatif ?? 0) - ($item->diskon_reguler ?? 0));
                @endphp
                <div class="text-xs sm:text-sm font-black font-mono-num mt-0.5">Rp {{ formatAngka($totalCashbackSummary) }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">Akumulasi Kumulatif</div>
            </div>
        </div>
    </div>

    <!-- Detail Pelanggan Table -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs whitespace-nowrap border-collapse">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="9" class="px-3.5 py-2 text-left">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="users" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span class="text-xs font-bold text-white">Daftar Penerima Pencairan</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-white/15 text-white text-[10px] font-bold font-mono-num">
                                    {{ count($detailpencairan) }} Pelanggan
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                        <th class="py-2 px-3 text-center w-10">No</th>
                        <th class="py-2 px-3 text-left">Kode Pel</th>
                        <th class="py-2 px-3 text-left min-w-[180px]">Nama Pelanggan</th>
                        <th class="py-2 px-3 text-right">Qty</th>
                        <th class="py-2 px-3 text-right">Diskon Reguler</th>
                        <th class="py-2 px-3 text-right">Diskon Kumulatif</th>
                        <th class="py-2 px-3 text-right">Cashback</th>
                        <th class="py-2 px-3 text-center">Metode</th>
                        <th class="py-2 px-3 text-center w-14">Faktur</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                    @forelse ($detailpencairan as $d)
                        @php
                            $cashback = ($d->diskon_kumulatif ?? 0) - ($d->diskon_reguler ?? 0);
                            $grandtotal += $cashback;
                        @endphp
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition">
                            <td class="py-1.5 px-3 text-center text-slate-500 font-mono-num">{{ $loop->iteration }}</td>
                            <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-700 dark:text-slate-200">{{ $d->kode_pelanggan }}</td>
                            <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d->nama_pelanggan }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($d->jumlah) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->diskon_reguler) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->diskon_kumulatif) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400">{{ formatAngka($cashback) }}</td>
                            <td class="py-1.5 px-3 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-[10px] font-bold">
                                    {{ $metode_pembayaran[$d->metode_bayar] ?? $d->metode_bayar }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <button type="button"
                                            class="btnDetailfaktur w-6 h-6 rounded-md bg-blue-50 dark:bg-blue-950/60 hover:bg-blue-100 dark:hover:bg-blue-900/60 text-[#284c9a] dark:text-blue-300 inline-flex items-center justify-center transition cursor-pointer"
                                            kode_pelanggan="{{ $d->kode_pelanggan }}"
                                            kode_pencairan="{{ Crypt::encrypt($pencairanprogram->kode_pencairan) }}"
                                            title="Lihat Detail Faktur">
                                        <i data-lucide="file-search" class="w-3 h-3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-6 px-3 text-center text-xs text-slate-400">
                                Belum ada detail pelanggan pada pencairan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 dark:bg-slate-800/80 border-t border-slate-200 dark:border-slate-700">
                        <th colspan="6" class="py-2 px-3 text-right text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                            Grand Total Cashback
                        </th>
                        <th class="py-2 px-3 text-right text-xs font-black font-mono-num text-emerald-600 dark:text-emerald-400">
                            {{ formatAngka($grandtotal) }}
                        </th>
                        <th colspan="2"></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Right-Aligned Action Buttons -->
    <div class="flex flex-wrap items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
        <button type="button" data-close-modal="modalApprove"
                class="h-[34px] px-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition cursor-pointer">
            Tutup
        </button>

        @if ($level_user == 'manager keuangan')
            <button type="submit" name="cancel" value="1"
                    class="btnApproveAction inline-flex items-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                <span>Batalkan</span>
            </button>
        @else
            <button type="submit" name="decline" value="1"
                    class="btnApproveAction inline-flex items-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                <span>Tolak</span>
            </button>
        @endif

        <button type="submit" name="approve" value="1"
                class="btnApproveAction inline-flex items-center gap-1.5 h-[34px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
            <span>Approve</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $('#formApprovePencairan');
        let clickedButton = null;

        $form.find('.btnApproveAction').on('click', function() {
            clickedButton = $(this);
        });

        $form.on('submit', function() {
            if (clickedButton && clickedButton.attr('name')) {
                $form.find('input.dynamic-action-input').remove();
                $('<input>', {
                    type: 'hidden',
                    class: 'dynamic-action-input',
                    name: clickedButton.attr('name'),
                    value: clickedButton.val()
                }).appendTo($form);
            }

            $form.find('.btnApproveAction').prop('disabled', true)
                .addClass('opacity-75 cursor-not-allowed pointer-events-none');

            if (clickedButton) {
                clickedButton.html(`
                    <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    <span>Memproses...</span>
                `);
            }
        });
    });
</script>
