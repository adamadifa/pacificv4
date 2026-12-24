<form action="{{ route('hpp.store') }}" id="formHppCreate" method="POST" class="space-y-3">
    @csrf

    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 p-3 sm:p-3.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
            <div class="field-group">
                <label for="bulan_hpp_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                    Bulan <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="input-prefix-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="bulan" id="bulan_hpp_create"
                        class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a] transition">
                        <option value="">Pilih Bulan</option>
                        @foreach ($list_bulan as $d)
                            <option value="{{ $d['kode_bulan'] }}">{{ $d['nama_bulan'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="field-group">
                <label for="tahun_hpp_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                    Tahun <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="input-prefix-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="calendar-days" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="tahun" id="tahun_hpp_create"
                        class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a] transition">
                        <option value="">Pilih Tahun</option>
                        @for ($t = $start_year; $t <= date('Y'); $t++)
                            <option value="{{ $t }}" @selected($t == date('Y'))>{{ $t }}</option>
                        @endfor
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">
        <div class="overflow-x-auto max-h-[340px] overflow-y-auto scrollbar-thin">
            <table class="w-full text-xs text-left border-collapse whitespace-nowrap">
                <thead class="sticky top-0 z-10">
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="3" class="px-3.5 py-2 font-bold text-xs uppercase tracking-wider">Daftar Produk HPP</th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90">
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider w-28">Kode</th>
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider">Nama Produk</th>
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-right w-44">Harga HPP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                    @foreach ($produk as $d)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">
                                <input type="hidden" name="kode_produk[]" value="{{ $d->kode_produk }}">
                                {{ $d->kode_produk }}
                            </td>
                            <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d->nama_produk }}</td>
                            <td class="py-1.5 px-3 text-right">
                                <input type="text" name="harga_hpp[]"
                                    class="number-separator w-full h-[30px] px-2.5 text-right text-xs font-mono-num font-bold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a]"
                                    placeholder="0">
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
        <button type="submit" id="btnSimpanHppCreate"
            class="inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold transition shadow-xs cursor-pointer">
            <i data-lucide="save" class="w-3.5 h-3.5"></i>
            <span>Simpan Harga HPP</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $('#formHppCreate');

        if (typeof easyNumberSeparator === 'function') {
            easyNumberSeparator({
                selector: '#formHppCreate .number-separator',
                separator: '.',
                decimalSeparator: ',',
            });
        }

        function clearErr($el) {
            const $g = $el.closest('.field-group');
            $el.removeClass('border-rose-500 ring-1 ring-rose-500');
            $g.find('.input-prefix-icon').removeClass('text-rose-500').addClass('text-slate-400');
            $g.find('.field-error-msg').remove();
        }

        function showErr($el, msg) {
            const $g = $el.closest('.field-group');
            clearErr($el);
            $el.addClass('border-rose-500 ring-1 ring-rose-500');
            $g.find('.input-prefix-icon').removeClass('text-slate-400').addClass('text-rose-500');
            $g.append(`<p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1"><svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg><span>${msg}</span></p>`);
        }

        $form.find('#bulan_hpp_create, #tahun_hpp_create').on('input change', function() {
            clearErr($(this));
        });

        $form.on('submit', function(e) {
            let firstErr = null;
            const $bulan = $form.find('#bulan_hpp_create');
            const $tahun = $form.find('#tahun_hpp_create');

            if (!$bulan.val()) {
                showErr($bulan, 'Bulan wajib dipilih');
                if (!firstErr) firstErr = $bulan;
            }
            if (!$tahun.val()) {
                showErr($tahun, 'Tahun wajib dipilih');
                if (!firstErr) firstErr = $tahun;
            }

            if (firstErr) {
                e.preventDefault();
                firstErr.focus();
                return false;
            }

            const $btn = $form.find('#btnSimpanHppCreate');
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(
                '<svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg><span>Menyimpan...</span>'
            );
        });
    });
</script>
