<form action="{{ route('hpp.update', Crypt::encrypt($hpp->kode_hpp)) }}" id="formHppEdit" method="POST" class="space-y-3">
    @csrf
    @method('PUT')

    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-800/40 p-3 sm:p-3.5">
        <div class="grid grid-cols-3 gap-3 text-xs">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Kode HPP</span>
                <span class="font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ $hpp->kode_hpp }}</span>
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Bulan</span>
                <span class="font-bold text-slate-800 dark:text-slate-100">{{ $namabulan[$hpp->bulan] ?? $hpp->bulan }}</span>
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Tahun</span>
                <span class="font-mono-num font-bold text-slate-800 dark:text-slate-100">{{ $hpp->tahun }}</span>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">
        <div class="overflow-x-auto max-h-[340px] overflow-y-auto scrollbar-thin">
            <table class="w-full text-xs text-left border-collapse whitespace-nowrap">
                <thead class="sticky top-0 z-10">
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="3" class="px-3.5 py-2 font-bold text-xs uppercase tracking-wider">Edit Harga Produk HPP</th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90">
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider w-28">Kode</th>
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider">Nama Produk</th>
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-right w-44">Harga HPP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                    @foreach ($detail as $d)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">
                                <input type="hidden" name="kode_produk[]" value="{{ $d->kode_produk }}">
                                {{ $d->kode_produk }}
                            </td>
                            <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d->nama_produk }}</td>
                            <td class="py-1.5 px-3 text-right">
                                <input type="text" name="harga_hpp[]" value="{{ formatAngkaDesimal($d->harga_hpp) }}"
                                    class="number-separator w-full h-[30px] px-2.5 text-right text-xs font-mono-num font-bold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a]">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" class="btn-close-hpp-modal h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-bold hover:bg-slate-50 transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSimpanHppEdit"
            class="inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold transition shadow-xs cursor-pointer">
            <i data-lucide="save" class="w-3.5 h-3.5"></i>
            <span>Perbarui Harga HPP</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $('#formHppEdit');

        if (typeof easyNumberSeparator === 'function') {
            easyNumberSeparator({
                selector: '#formHppEdit .number-separator',
                separator: '.',
                decimalSeparator: ',',
            });
        }

        $form.on('submit', function() {
            const $btn = $form.find('#btnSimpanHppEdit');
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(
                '<svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg><span>Menyimpan...</span>'
            );
        });
    });
</script>
