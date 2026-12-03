@php
    $total = 0;
@endphp

<form action="{{ route('monitoringretur.store', Crypt::encrypt($retur->no_retur)) }}" method="POST" id="formValidasiretur" class="space-y-3">
    @csrf

    <!-- Pacific Navy Summary Strip -->
    <div class="relative bg-[#284c9a] rounded-xl overflow-hidden shadow-xs text-white">
        <svg class="absolute right-0 top-0 h-full w-56 text-white/[0.06] pointer-events-none" viewBox="0 0 220 120" fill="none">
            <circle cx="190" cy="20" r="95" stroke="currentColor" stroke-width="28"/>
            <circle cx="190" cy="20" r="52" stroke="currentColor" stroke-width="16"/>
        </svg>
        <div class="relative grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/15">
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">No. Retur</div>
                <div class="text-xs sm:text-sm font-black font-mono-num mt-0.5">{{ $retur->no_retur }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">{{ DateToIndo($retur->tanggal) }}</div>
            </div>
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">No. Faktur</div>
                <div class="text-xs sm:text-sm font-black font-mono-num mt-0.5">{{ $retur->no_faktur }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">
                    {{ $retur->jenis_retur == 'GB' ? 'Ganti Barang' : 'Potong Faktur' }}
                </div>
            </div>
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Pelanggan</div>
                <div class="text-xs font-black mt-0.5 truncate">{{ textUpperCase($retur->nama_pelanggan) }}</div>
                <div class="text-[11px] text-white/75 mt-0.5 truncate">{{ $retur->kode_pelanggan }} &bull; {{ ucwords(strtolower($retur->alamat_pelanggan)) }}</div>
            </div>
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Salesman &amp; Cabang</div>
                <div class="text-xs font-black mt-0.5">{{ $retur->nama_salesman }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">{{ textUpperCase($retur->nama_cabang) }}</div>
            </div>
        </div>
    </div>

    <!-- Checklist Validasi Card -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-900/60 p-3 sm:p-3.5">
        <div class="flex items-center gap-2 mb-2.5">
            <i data-lucide="check-square" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
            <h4 class="text-xs font-bold text-slate-700 dark:text-slate-200">Checklist Validasi Retur</h4>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
            @foreach ($validasi_item as $d)
                <label for="itemvalidasi{{ $d->kode_item }}"
                       class="flex items-center gap-2 p-2 rounded-lg border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-900 hover:border-[#284c9a]/50 transition cursor-pointer">
                    <input class="itemvalidasi{{ $d->kode_item }} w-4 h-4 rounded border-slate-300 text-[#284c9a] focus:ring-[#284c9a]/20"
                           name="kode_item[]" value="{{ $d->kode_item }}" type="checkbox" id="itemvalidasi{{ $d->kode_item }}"
                           {{ in_array($d->kode_item, $kode_item_cek) ? 'checked' : '' }}>
                    <span class="text-xs font-medium text-slate-700 dark:text-slate-200">{{ $d->item }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <!-- Detail Produk Table -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs whitespace-nowrap border-collapse">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="9" class="px-3.5 py-2 text-left">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="package" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span class="text-xs font-bold text-white">Rincian Barang Retur</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md {{ $retur->jenis_retur == 'GB' ? 'bg-emerald-500/25 text-emerald-100' : 'bg-rose-500/25 text-rose-100' }} text-[10px] font-bold">
                                    {{ $retur->jenis_retur == 'GB' ? 'GANTI BARANG' : 'POTONG FAKTUR' }}
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                        <th class="py-2 px-3 text-left">Kode</th>
                        <th class="py-2 px-3 text-left min-w-[180px]">Nama Produk</th>
                        <th class="py-2 px-3 text-center">Dus</th>
                        <th class="py-2 px-3 text-right">Harga</th>
                        <th class="py-2 px-3 text-center">Pack</th>
                        <th class="py-2 px-3 text-right">Harga</th>
                        <th class="py-2 px-3 text-center">Pcs</th>
                        <th class="py-2 px-3 text-right">Harga</th>
                        <th class="py-2 px-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                    @foreach ($detail as $d)
                        @php
                            $jumlah = explode('|', convertToduspackpcsv2($d->isi_pcs_dus, $d->isi_pcs_pack, $d->jumlah));
                            $jumlah_dus = $jumlah[0];
                            $jumlah_pack = $jumlah[1];
                            $jumlah_pcs = $jumlah[2];
                            $total += $d->subtotal;
                        @endphp
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition">
                            <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-700 dark:text-slate-200">{{ $d->kode_produk }}</td>
                            <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d->nama_produk }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($jumlah_dus) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->harga_dus) }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($jumlah_pack) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->harga_pack) }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($jumlah_pcs) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->harga_pcs) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-800 dark:text-slate-100">{{ formatAngka($d->subtotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 dark:bg-slate-800/80 border-t border-slate-200 dark:border-slate-700">
                        <td colspan="8" class="py-2 px-3 text-right text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                            Total Retur
                        </td>
                        <td class="py-2 px-3 text-right text-xs font-black font-mono-num text-[#284c9a] dark:text-blue-400">
                            {{ formatAngka($total) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
        <button type="button" data-close-modal="modal"
                class="h-[34px] px-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSimpanValidasi"
                class="inline-flex items-center gap-1.5 h-[34px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="save" class="w-3.5 h-3.5"></i>
            <span>Simpan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        $('#formValidasiretur').on('submit', function() {
            const $btn = $(this).find('#btnSimpanValidasi');
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none');
            $btn.html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                </svg>
                <span>Menyimpan...</span>
            `);
        });
    });
</script>
