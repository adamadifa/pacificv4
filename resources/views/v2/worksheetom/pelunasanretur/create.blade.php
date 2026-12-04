<style>
    .ui-autocomplete {
        position: absolute;
        z-index: 99999 !important;
        max-height: 220px;
        overflow-y: auto;
        list-style: none;
        padding: 4px;
        margin: 4px 0 0;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.15);
        font-size: 12px;
    }

    .ui-autocomplete li {
        padding: 6px 10px;
        border-radius: 0.375rem;
        cursor: pointer;
        color: #1e293b;
        font-weight: 500;
    }

    .ui-autocomplete li:hover,
    .ui-autocomplete li.ui-state-active {
        background-color: #284c9a;
        color: #ffffff;
    }
</style>

<form action="{{ route('pelunasanretur.store', Crypt::encrypt($no_retur)) }}" id="formPelunasanRetur" method="POST" class="space-y-3" novalidate>
    @csrf

    <!-- Ringkasan Retur vs Pelunasan vs Sisa -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs whitespace-nowrap border-collapse">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="11" class="px-3.5 py-2 text-left">
                            <div class="flex items-center gap-2">
                                <i data-lucide="layers" class="w-3.5 h-3.5 text-blue-200"></i>
                                <span class="text-xs font-bold text-white">Status Retur &amp; Pelunasan Barang</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                        <th rowspan="2" class="py-2 px-3 text-left border-r border-white/10">Kode</th>
                        <th rowspan="2" class="py-2 px-3 text-left min-w-[160px] border-r border-white/10">Nama Produk</th>
                        <th colspan="3" class="py-1.5 px-3 text-center border-b border-r border-white/10">Retur</th>
                        <th colspan="3" class="py-1.5 px-3 text-center border-b border-r border-white/10 bg-emerald-700/80">Pelunasan</th>
                        <th colspan="3" class="py-1.5 px-3 text-center border-b border-white/10 bg-rose-700/80">Sisa</th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-[10px] font-bold uppercase tracking-wider text-white/90">
                        <th class="py-1.5 px-2.5 text-center border-r border-white/10">Dus</th>
                        <th class="py-1.5 px-2.5 text-center border-r border-white/10">Pack</th>
                        <th class="py-1.5 px-2.5 text-center border-r border-white/10">Pcs</th>

                        <th class="py-1.5 px-2.5 text-center border-r border-white/10 bg-emerald-700/70">Dus</th>
                        <th class="py-1.5 px-2.5 text-center border-r border-white/10 bg-emerald-700/70">Pack</th>
                        <th class="py-1.5 px-2.5 text-center border-r border-white/10 bg-emerald-700/70">Pcs</th>

                        <th class="py-1.5 px-2.5 text-center border-r border-white/10 bg-rose-700/70">Dus</th>
                        <th class="py-1.5 px-2.5 text-center border-r border-white/10 bg-rose-700/70">Pack</th>
                        <th class="py-1.5 px-2.5 text-center bg-rose-700/70">Pcs</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                    @foreach ($detail as $d)
                        @php
                            $jumlah = explode('|', convertToduspackpcsv2($d->isi_pcs_dus, $d->isi_pcs_pack, $d->jumlah));
                            $jumlah_pelunasan = explode('|', convertToduspackpcsv2($d->isi_pcs_dus, $d->isi_pcs_pack, $d->jumlah_pelunasan));
                            $sisa = $d->jumlah - $d->jumlah_pelunasan;
                            $sisa_retur = explode('|', convertToduspackpcsv2($d->isi_pcs_dus, $d->isi_pcs_pack, $sisa));
                        @endphp
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition">
                            <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-700 dark:text-slate-200">{{ $d->kode_produk }}</td>
                            <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d->nama_produk }}</td>
                            <td class="py-1.5 px-2.5 text-center font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($jumlah[0]) }}</td>
                            <td class="py-1.5 px-2.5 text-center font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($jumlah[1]) }}</td>
                            <td class="py-1.5 px-2.5 text-center font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($jumlah[2]) }}</td>

                            <td class="py-1.5 px-2.5 text-center font-mono-num text-emerald-600 dark:text-emerald-400 font-semibold">{{ formatAngka($jumlah_pelunasan[0]) }}</td>
                            <td class="py-1.5 px-2.5 text-center font-mono-num text-emerald-600 dark:text-emerald-400 font-semibold">{{ formatAngka($jumlah_pelunasan[1]) }}</td>
                            <td class="py-1.5 px-2.5 text-center font-mono-num text-emerald-600 dark:text-emerald-400 font-semibold">{{ formatAngka($jumlah_pelunasan[2]) }}</td>

                            <td class="py-1.5 px-2.5 text-center font-mono-num text-rose-600 dark:text-rose-400 font-bold">{{ formatAngka($sisa_retur[0]) }}</td>
                            <td class="py-1.5 px-2.5 text-center font-mono-num text-rose-600 dark:text-rose-400 font-bold">{{ formatAngka($sisa_retur[1]) }}</td>
                            <td class="py-1.5 px-2.5 text-center font-mono-num text-rose-600 dark:text-rose-400 font-bold">{{ formatAngka($sisa_retur[2]) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Form Tambah Produk Pelunasan -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-900/60 p-3 sm:p-3.5 space-y-2.5">
        <div class="flex items-center gap-2 mb-2.5">
            <i data-lucide="plus-circle" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
            <h4 class="text-xs font-bold text-slate-700 dark:text-slate-200">Tambah Produk Pelunasan</h4>
        </div>

        <div class="grid grid-cols-12 gap-2.5 items-start">
            <div class="col-span-12 sm:col-span-6 field-group">
                <label for="kode_harga_pelunasan" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                    Pilih Produk <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                        <i data-lucide="package" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="kode_harga" id="kode_harga_pelunasan"
                            class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                        <option value="">Pilih Produk</option>
                        @foreach ($detail as $d)
                            <option value="{{ $d->kode_harga }}" isi_pcs_dus="{{ $d->isi_pcs_dus }}"
                                    isi_pcs_pack="{{ $d->isi_pcs_pack }}" jumlah="{{ $d->jumlah }}">
                                {{ $d->nama_produk }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-span-4 sm:col-span-2 field-group">
                <label for="jml_dus_pelunasan" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                    Dus
                </label>
                <div class="relative">
                    <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                        <i data-lucide="box" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="number" name="jml_dus" id="jml_dus_pelunasan" placeholder="0" min="0"
                           class="w-full h-[36px] pl-9 pr-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold font-mono-num text-right text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                </div>
            </div>

            <div class="col-span-4 sm:col-span-2 field-group">
                <label for="jml_pack_pelunasan" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                    Pack
                </label>
                <div class="relative">
                    <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                        <i data-lucide="box" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="number" name="jml_pack" id="jml_pack_pelunasan" placeholder="0" min="0"
                           class="w-full h-[36px] pl-9 pr-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold font-mono-num text-right text-slate-800 dark:text-slate-100 placeholder:text-slate-400 disabled:bg-slate-100 dark:disabled:bg-slate-800 disabled:cursor-not-allowed focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                </div>
            </div>

            <div class="col-span-4 sm:col-span-2 field-group">
                <label for="jml_pcs_pelunasan" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                    Pcs
                </label>
                <div class="relative">
                    <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                        <i data-lucide="box" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="number" name="jml_pcs" id="jml_pcs_pelunasan" placeholder="0" min="0"
                           class="w-full h-[36px] pl-9 pr-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold font-mono-num text-right text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-2.5 items-start">
            <div class="col-span-12 sm:col-span-8 field-group">
                <label for="no_dpb_pelunasan" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                    No. DPB <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                        <i data-lucide="barcode" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="text" name="no_dpb" id="no_dpb_pelunasan" placeholder="Ketik untuk mencari No. DPB..." autocomplete="off"
                           class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                    <input type="hidden" id="no_dpb_val_pelunasan" name="no_dpb_val">
                </div>
            </div>

            <div class="col-span-12 sm:col-span-4">
                <label class="hidden sm:block text-xs font-bold text-transparent mb-1 select-none pointer-events-none">&nbsp;</label>
                <button type="button" id="tambahproduk"
                        class="w-full inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Produk</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Produk Pelunasan -->
    <div id="daftarPelunasanWrapper" class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs whitespace-nowrap border-collapse">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="7" class="px-3.5 py-2 text-left">
                            <div class="flex items-center gap-2">
                                <i data-lucide="list" class="w-3.5 h-3.5 text-blue-200"></i>
                                <span class="text-xs font-bold text-white">Daftar Produk Pelunasan</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                        <th class="py-2 px-3 text-left">Kode</th>
                        <th class="py-2 px-3 text-left min-w-[180px]">Nama Produk</th>
                        <th class="py-2 px-3 text-center">Dus</th>
                        <th class="py-2 px-3 text-center">Pack</th>
                        <th class="py-2 px-3 text-center">Pcs</th>
                        <th class="py-2 px-3 text-center">No. DPB</th>
                        <th class="py-2 px-3 text-center w-16">Aksi</th>
                    </tr>
                </thead>
                <tbody id="loadproduk" class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                    @foreach ($pelunasan as $d)
                        @php
                            $jumlah = explode('|', convertToduspackpcsv2($d->isi_pcs_dus, $d->isi_pcs_pack, $d->jumlah));
                        @endphp
                        <tr id="index_{{ $d->kode_harga }}" class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition">
                            <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-700 dark:text-slate-200">
                                <input type="hidden" name="kode_harga_item[]" value="{{ $d->kode_harga }}">
                                <input type="hidden" name="jml_item[]" value="{{ $d->jumlah }}">
                                <input type="hidden" name="isi_pcs_pack_item[]" value="{{ $d->isi_pcs_pack }}">
                                <input type="hidden" name="isi_pcs_dus_item[]" value="{{ $d->isi_pcs_dus }}">
                                <input type="hidden" name="no_dpb_item[]" value="{{ $d->no_dpb }}">
                                {{ $d->kode_harga }}
                            </td>
                            <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d->nama_produk }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($jumlah[0]) }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($jumlah[1]) }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($jumlah[2]) }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-700 dark:text-slate-200">{{ $d->no_dpb }}</td>
                            <td class="py-1.5 px-3 text-center">
                                <div class="flex items-center justify-center">
                                    <button type="button" key="{{ $d->kode_harga }}"
                                            class="delete w-6 h-6 rounded-md bg-rose-50 dark:bg-rose-950/50 hover:bg-rose-100 dark:hover:bg-rose-900/60 text-rose-600 dark:text-rose-400 inline-flex items-center justify-center transition cursor-pointer"
                                            title="Hapus Item">
                                        <i data-lucide="trash-2" class="w-3 h-3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div id="pelunasanTableError"></div>

    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
        <button type="button" data-close-modal="modal"
                class="h-[34px] px-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSimpanPelunasan"
                class="inline-flex items-center gap-1.5 h-[34px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="send" class="w-3.5 h-3.5"></i>
            <span>Submit</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $('#formPelunasanRetur');
        const $kodeHarga = $form.find('#kode_harga_pelunasan');
        const $jmlDus = $form.find('#jml_dus_pelunasan');
        const $jmlPack = $form.find('#jml_pack_pelunasan');
        const $jmlPcs = $form.find('#jml_pcs_pelunasan');
        const $noDpb = $form.find('#no_dpb_pelunasan');
        const $noDpbVal = $form.find('#no_dpb_val_pelunasan');

        function setFieldError($field, message) {
            const $group = $field.closest('.field-group');
            $group.find('.field-error-msg').remove();
            $group.find('.field-icon').removeClass('text-slate-400').addClass('text-rose-500');
            $field.addClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            $group.append(`
                <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                    <svg class="w-3 h-3 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span>${message}</span>
                </p>
            `);
        }

        function clearFieldError($field) {
            const $group = $field.closest('.field-group');
            $group.find('.field-error-msg').remove();
            $group.find('.field-icon').removeClass('text-rose-500').addClass('text-slate-400');
            $field.removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
        }

        $form.find('input, select').on('input change', function() {
            clearFieldError($(this));
        });

        $noDpb.on('input', function() {
            $noDpbVal.val('');
        });

        $kodeHarga.on('change', function() {
            const isi_pcs_pack = $(this).find('option:selected').attr('isi_pcs_pack');
            if (isi_pcs_pack == 0) {
                $jmlPack.prop('disabled', true).val('');
            } else {
                $jmlPack.prop('disabled', false);
            }
        });

        $form.find('#tambahproduk').on('click', function(e) {
            e.preventDefault();
            const kode_harga = $kodeHarga.val();
            const nama_produk = $kodeHarga.find('option:selected').text().trim();
            const jumlah = parseInt($kodeHarga.find('option:selected').attr('jumlah') || '0', 10);
            const jml_dus = $jmlDus.val();
            const jml_pack = $jmlPack.val();
            const jml_pcs = $jmlPcs.val();

            const jmldus = jml_dus !== '' ? parseInt(jml_dus, 10) : 0;
            const jmlpack = jml_pack !== '' ? parseInt(jml_pack, 10) : 0;
            const jmlpcs = jml_pcs !== '' ? parseInt(jml_pcs, 10) : 0;

            const no_dpb = $noDpbVal.val();
            const isi_pcs_pack = parseInt($kodeHarga.find('option:selected').attr('isi_pcs_pack') || '0', 10);
            const isi_pcs_dus = parseInt($kodeHarga.find('option:selected').attr('isi_pcs_dus') || '0', 10);
            const jml = (jmldus * isi_pcs_dus) + (jmlpack * isi_pcs_pack) + jmlpcs;

            if (!kode_harga) {
                setFieldError($kodeHarga, 'Produk wajib dipilih.');
                $kodeHarga.trigger('focus');
                return false;
            }
            if (jml <= 0) {
                setFieldError($jmlDus, 'Jumlah pelunasan wajib diisi.');
                $jmlDus.trigger('focus');
                return false;
            }
            if (jml > jumlah) {
                setFieldError($jmlDus, 'Jumlah melebihi jumlah retur.');
                $jmlDus.trigger('focus');
                return false;
            }
            if (!no_dpb) {
                setFieldError($noDpb, 'Pilih No. DPB dari daftar autocomplete.');
                $noDpb.trigger('focus');
                return false;
            }
            if ($form.find('#loadproduk').find('#index_' + kode_harga).length > 0) {
                setFieldError($kodeHarga, 'Produk ini sudah ada di daftar.');
                $kodeHarga.trigger('focus');
                return false;
            }

            const produkRow = `
                <tr id="index_${kode_harga}" class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition">
                    <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-700 dark:text-slate-200">
                        <input type="hidden" name="kode_harga_item[]" value="${kode_harga}">
                        <input type="hidden" name="jml_item[]" value="${jml}">
                        <input type="hidden" name="isi_pcs_pack_item[]" value="${isi_pcs_pack}">
                        <input type="hidden" name="isi_pcs_dus_item[]" value="${isi_pcs_dus}">
                        <input type="hidden" name="no_dpb_item[]" value="${no_dpb}">
                        ${kode_harga}
                    </td>
                    <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">${nama_produk}</td>
                    <td class="py-1.5 px-3 text-center font-mono-num text-slate-700 dark:text-slate-200">${jmldus}</td>
                    <td class="py-1.5 px-3 text-center font-mono-num text-slate-700 dark:text-slate-200">${jmlpack}</td>
                    <td class="py-1.5 px-3 text-center font-mono-num text-slate-700 dark:text-slate-200">${jmlpcs}</td>
                    <td class="py-1.5 px-3 text-center font-mono-num text-slate-700 dark:text-slate-200">${no_dpb}</td>
                    <td class="py-1.5 px-3 text-center">
                        <div class="flex items-center justify-center">
                            <button type="button" key="${kode_harga}"
                                    class="delete w-6 h-6 rounded-md bg-rose-50 dark:bg-rose-950/50 hover:bg-rose-100 dark:hover:bg-rose-900/60 text-rose-600 dark:text-rose-400 inline-flex items-center justify-center transition cursor-pointer"
                                    title="Hapus Item">
                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;

            $form.find('#loadproduk').append(produkRow);
            $form.find('#pelunasanTableError').empty();
            if (typeof lucide !== 'undefined') lucide.createIcons();

            $kodeHarga.val('');
            $noDpb.val('');
            $noDpbVal.val('');
            $jmlDus.val('');
            $jmlPack.val('').prop('disabled', false);
            $jmlPcs.val('');
        });

        $form.on('click', '.delete', function(e) {
            e.preventDefault();
            const key = $(this).attr('key');
            Swal.fire({
                title: 'Hapus item pelunasan?',
                text: 'Item yang dihapus akan dikeluarkan dari daftar.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#284c9a',
                cancelButtonColor: '#e11d48',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $form.find(`#index_${key}`).remove();
                }
            });
        });

        // Custom V2 Floating Autocomplete for No. DPB (no jQuery UI dependency)
        $('#dpbAutocompleteDropdown').remove();
        const $dpbDropdown = $('<div id="dpbAutocompleteDropdown" style="z-index: 99999; max-height: 240px;" class="fixed hidden overflow-y-auto rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-xl py-1 text-xs"></div>').appendTo('body');
        let dpbSearchTimer = null;
        let dpbXhr = null;
        let dpbResults = [];
        let dpbActiveIdx = -1;

        function positionDpbDropdown() {
            const rect = $noDpb[0].getBoundingClientRect();
            $dpbDropdown.css({
                top: (rect.bottom + 4) + 'px',
                left: rect.left + 'px',
                width: rect.width + 'px'
            });
        }

        function hideDpbDropdown() {
            $dpbDropdown.addClass('hidden').empty();
            dpbActiveIdx = -1;
        }

        function selectDpbItem(item) {
            $noDpb.val(item.label);
            $noDpbVal.val(item.val);
            clearFieldError($noDpb);
            hideDpbDropdown();
        }

        function renderDpbItems(items) {
            dpbResults = Array.isArray(items) ? items : [];
            dpbActiveIdx = -1;
            $dpbDropdown.empty();

            if (dpbResults.length === 0) {
                $dpbDropdown.append('<div class="px-3 py-2 text-slate-400 dark:text-slate-500 text-center">No. DPB tidak ditemukan</div>');
            } else {
                dpbResults.forEach(function(item, idx) {
                    const $row = $('<button type="button" class="dpb-ac-item w-full text-left px-3 py-2 text-slate-700 dark:text-slate-200 hover:bg-[#284c9a] hover:text-white transition flex items-center justify-between gap-2 cursor-pointer"></button>');
                    $row.text(item.label);
                    $row.attr('data-idx', idx);
                    $row.on('mousedown', function(e) {
                        e.preventDefault();
                        selectDpbItem(item);
                    });
                    $dpbDropdown.append($row);
                });
            }

            positionDpbDropdown();
            $dpbDropdown.removeClass('hidden');
        }

        function fetchDpbAutocomplete(term) {
            if (dpbXhr && dpbXhr.readyState !== 4) {
                dpbXhr.abort();
            }
            positionDpbDropdown();
            $dpbDropdown.html('<div class="px-3 py-2 text-slate-400 dark:text-slate-500">Mencari No. DPB...</div>').removeClass('hidden');

            dpbXhr = $.ajax({
                url: "{{ route('dpb.getautocompletedpb', [], false) }}",
                type: 'POST',
                dataType: 'json',
                data: {
                    _token: "{{ csrf_token() }}",
                    search: term
                },
                success: function(data) {
                    renderDpbItems(data);
                },
                error: function(xhr, status) {
                    if (status !== 'abort') {
                        $dpbDropdown.html('<div class="px-3 py-2 text-rose-500">Gagal memuat daftar DPB</div>');
                    }
                }
            });
        }

        $noDpb.on('focus', function() {
            fetchDpbAutocomplete($(this).val().trim());
        });

        $noDpb.on('input', function() {
            $noDpbVal.val('');
            const term = $(this).val().trim();
            clearTimeout(dpbSearchTimer);
            dpbSearchTimer = setTimeout(function() {
                fetchDpbAutocomplete(term);
            }, 200);
        });

        $noDpb.on('keydown', function(e) {
            if ($dpbDropdown.hasClass('hidden') || dpbResults.length === 0) return;
            const $items = $dpbDropdown.find('.dpb-ac-item');
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                dpbActiveIdx = (dpbActiveIdx + 1) % dpbResults.length;
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                dpbActiveIdx = (dpbActiveIdx - 1 + dpbResults.length) % dpbResults.length;
            } else if (e.key === 'Enter' && dpbActiveIdx >= 0) {
                e.preventDefault();
                selectDpbItem(dpbResults[dpbActiveIdx]);
                return;
            } else if (e.key === 'Escape') {
                hideDpbDropdown();
                return;
            } else {
                return;
            }
            $items.removeClass('bg-[#284c9a] text-white');
            const $active = $items.eq(dpbActiveIdx).addClass('bg-[#284c9a] text-white');
            if ($active.length) {
                $active[0].scrollIntoView({ block: 'nearest' });
            }
        });

        $noDpb.on('blur', function() {
            setTimeout(hideDpbDropdown, 150);
        });

        $(window).on('resize.dpbAc scroll.dpbAc', function() {
            if (!$dpbDropdown.hasClass('hidden')) {
                positionDpbDropdown();
            }
        });

        $form.on('submit', function(e) {
            if ($form.find('#loadproduk tr').length === 0) {
                e.preventDefault();
                $form.find('#pelunasanTableError').html(`
                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 pl-1 flex items-center gap-1">
                        <svg class="w-3 h-3 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <span>Detail produk pelunasan tidak boleh kosong.</span>
                    </p>
                `);
                $kodeHarga.trigger('focus');
                return false;
            }

            const $btn = $form.find('#btnSimpanPelunasan');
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
