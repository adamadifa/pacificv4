<form action="#" id="formAddproduk" class="space-y-3 no-auto-loading">
    <input type="hidden" name="isi_pcs_dus" id="isi_pcs_dus">
    <input type="hidden" name="isi_pcs_pack" id="isi_pcs_pack">
    <input type="hidden" name="kode_kategori_diskon" id="kode_kategori_diskon">
    <input type="hidden" name="kode_produk" id="kode_produk">

    <!-- Hidden native select kept for 100% compatibility with parent submit handler -->
    <select name="kode_harga" id="kode_harga" class="hidden" aria-hidden="true" tabindex="-1">
        <option value="">Pilih Produk</option>
        @foreach ($harga as $d)
            @php
                $harga_dus = str_contains($pelanggan->nama_pelanggan, 'KPBN') ? $d->harga_dus + 1000 : $d->harga_dus;
            @endphp
            <option data-isi_pcs_dus="{{ $d->isi_pcs_dus }}"
                data-isi_pcs_pack="{{ $d->isi_pcs_pack }}"
                data-harga_dus="{{ formatAngka($harga_dus) }}"
                data-harga_pack="{{ formatAngka($d->harga_pack) }}"
                data-harga_pcs="{{ formatAngka($d->harga_pcs) }}"
                data-kode_kategori_diskon="{{ $d->kode_kategori_diskon }}"
                value="{{ $d->kode_harga }}"
                data-kode_produk="{{ $d->kode_produk }}">
                {{ $d->nama_produk }} ({{ $d->kode_kategori_salesman }})
            </option>
        @endforeach
    </select>

    <!-- STEP 1: SEARCHABLE PRODUCT PICKER (THUMB-FRIENDLY, NO FLOATING DROPDOWN) -->
    <div id="stepPilihProduk" class="space-y-2.5">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10">
                <i data-lucide="search" class="w-4 h-4"></i>
            </div>
            <input type="text" id="searchProdukSfa" placeholder="Cari nama atau kategori produk..."
                autocomplete="off"
                class="w-full h-[42px] sm:h-[38px] pl-9 pr-9 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-xs font-medium text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-2 focus:ring-[#284c9a]/15 transition">
            <button type="button" id="clearSearchProdukSfa"
                class="hidden absolute inset-y-0 right-0 pr-3 items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div id="listProdukSfa" class="max-h-[46vh] overflow-y-auto space-y-1.5 pr-0.5">
            @foreach ($harga as $d)
                @php
                    $harga_dus = str_contains($pelanggan->nama_pelanggan, 'KPBN') ? $d->harga_dus + 1000 : $d->harga_dus;
                @endphp
                <button type="button"
                    class="sfa-product-item w-full text-left px-3 py-2.5 rounded-lg border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 hover:border-[#284c9a] hover:bg-blue-50/50 dark:hover:bg-blue-950/30 active:scale-[0.99] transition flex items-center justify-between gap-2 cursor-pointer"
                    data-value="{{ $d->kode_harga }}"
                    data-search="{{ strtolower($d->nama_produk . ' ' . $d->kode_produk . ' ' . $d->kode_kategori_salesman) }}"
                    data-label="{{ $d->nama_produk }} ({{ $d->kode_kategori_salesman }})">
                    <div class="min-w-0">
                        <div class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">
                            {{ $d->nama_produk }}
                        </div>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-[10px] font-bold">
                                {{ $d->kode_kategori_salesman }}
                            </span>
                            <span class="text-[11px] font-mono-num text-slate-500 dark:text-slate-400">
                                Rp {{ formatAngka($harga_dus) }} / dus
                            </span>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 shrink-0"></i>
                </button>
            @endforeach
            <div id="emptySearchProdukSfa" class="hidden py-8 text-center text-xs text-slate-400">
                Produk tidak ditemukan.
            </div>
        </div>

        <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex justify-end">
            <button type="button" class="btn-close-modal-produk w-full sm:w-auto h-[40px] sm:h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition cursor-pointer">
                Batal
            </button>
        </div>
    </div>

    <!-- STEP 2: INPUT JUMLAH & HARGA (SHOWN AFTER PRODUCT SELECTED) -->
    <div id="stepInputJumlah" class="hidden space-y-3">
        <!-- Selected Product Banner -->
        <div class="flex items-center justify-between gap-2 p-2.5 rounded-lg bg-blue-50/80 dark:bg-blue-950/50 border border-blue-200/80 dark:border-blue-800">
            <div class="flex items-center gap-2 min-w-0">
                <div class="w-8 h-8 rounded-lg bg-[#284c9a] text-white flex items-center justify-center shrink-0">
                    <i data-lucide="package" class="w-4 h-4"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-[#284c9a] dark:text-blue-300">Produk Dipilih</div>
                    <div id="selectedProdukLabel" class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">-</div>
                </div>
            </div>
            <button type="button" id="btnGantiProduk"
                class="h-[30px] px-2.5 rounded-lg bg-white dark:bg-slate-900 border border-blue-200 dark:border-blue-700 text-[#284c9a] dark:text-blue-300 text-[11px] font-bold hover:bg-blue-100/60 transition shrink-0 cursor-pointer">
                Ganti
            </button>
        </div>

        <div class="grid grid-cols-12 gap-2 items-start">
            <div class="col-span-5 field-group">
                <div class="relative">
                    <div class="input-prefix-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="box" class="w-4 h-4"></i>
                    </div>
                    <input type="text" inputmode="numeric" name="jml_dus" id="jml_dus" value="" placeholder="0"
                        class="money text-right w-full h-[40px] sm:h-[36px] pl-8 pr-10 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-xs font-bold font-mono-num text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-2 focus:ring-[#284c9a]/15 transition">
                    <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-[11px] font-bold text-slate-400">
                        Dus
                    </div>
                </div>
            </div>
            <div class="col-span-7">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="banknote" class="w-4 h-4"></i>
                    </div>
                    <input type="text" inputmode="numeric" name="harga_dus" id="harga_dus" value="" placeholder="Harga / Dus"
                        class="money text-right w-full h-[40px] sm:h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-xs font-medium font-mono-num text-slate-700 dark:text-slate-200 disabled:bg-slate-100 dark:disabled:bg-slate-800 disabled:text-slate-500 focus:outline-none focus:border-[#284c9a] focus:ring-2 focus:ring-[#284c9a]/15 transition">
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-2 items-start">
            <div class="col-span-5">
                <div class="relative">
                    <div class="input-prefix-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="box" class="w-4 h-4"></i>
                    </div>
                    <input type="text" inputmode="numeric" name="jml_pack" id="jml_pack" value="" placeholder="0"
                        class="money text-right w-full h-[40px] sm:h-[36px] pl-8 pr-11 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-xs font-bold font-mono-num text-slate-700 dark:text-slate-200 disabled:bg-slate-100 dark:disabled:bg-slate-800 disabled:text-slate-500 focus:outline-none focus:border-[#284c9a] focus:ring-2 focus:ring-[#284c9a]/15 transition">
                    <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-[11px] font-bold text-slate-400">
                        Pack
                    </div>
                </div>
            </div>
            <div class="col-span-7">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="banknote" class="w-4 h-4"></i>
                    </div>
                    <input type="text" inputmode="numeric" name="harga_pack" id="harga_pack" value="" placeholder="Harga / Pack"
                        class="money text-right w-full h-[40px] sm:h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-xs font-medium font-mono-num text-slate-700 dark:text-slate-200 disabled:bg-slate-100 dark:disabled:bg-slate-800 disabled:text-slate-500 focus:outline-none focus:border-[#284c9a] focus:ring-2 focus:ring-[#284c9a]/15 transition">
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-2 items-start">
            <div class="col-span-5">
                <div class="relative">
                    <div class="input-prefix-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="box" class="w-4 h-4"></i>
                    </div>
                    <input type="text" inputmode="numeric" name="jml_pcs" id="jml_pcs" value="" placeholder="0"
                        class="money text-right w-full h-[40px] sm:h-[36px] pl-8 pr-10 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-xs font-bold font-mono-num text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-2 focus:ring-[#284c9a]/15 transition">
                    <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-[11px] font-bold text-slate-400">
                        Pcs
                    </div>
                </div>
            </div>
            <div class="col-span-7">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="banknote" class="w-4 h-4"></i>
                    </div>
                    <input type="text" inputmode="numeric" name="harga_pcs" id="harga_pcs" value="" placeholder="Harga / Pcs"
                        class="money text-right w-full h-[40px] sm:h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-xs font-medium font-mono-num text-slate-700 dark:text-slate-200 disabled:bg-slate-100 dark:disabled:bg-slate-800 disabled:text-slate-500 focus:outline-none focus:border-[#284c9a] focus:ring-2 focus:ring-[#284c9a]/15 transition">
                </div>
            </div>
        </div>

        <div class="pt-1">
            <label for="status_promosi_modal"
                class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800/60 text-xs font-bold text-slate-700 dark:text-slate-200 cursor-pointer select-none">
                <input class="status_promosi rounded border-slate-300 text-[#284c9a] focus:ring-[#284c9a]" name="status_promosi" value="1" type="checkbox" id="status_promosi_modal">
                <span>Promosi (Harga Rp 0)</span>
            </label>
        </div>

        <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2">
            <button type="button" class="btn-close-modal-produk w-full sm:w-auto h-[40px] sm:h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition cursor-pointer">
                Batal
            </button>
            <button type="submit" id="btnTambahproduk"
                class="w-full sm:w-auto h-[40px] sm:h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition inline-flex items-center justify-center gap-1.5 cursor-pointer">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                <span>Tambah Produk</span>
            </button>
        </div>
    </div>
</form>

<script>
    $(function() {
        if (typeof lucide !== 'undefined') lucide.createIcons();
        $(".money").maskMoney();

        const form = $("#formAddproduk");
        const $stepPilih = form.find("#stepPilihProduk");
        const $stepInput = form.find("#stepInputJumlah");
        const $search = form.find("#searchProdukSfa");
        const $clearSearch = form.find("#clearSearchProdukSfa");

        function filterProdukList() {
            const q = ($search.val() || '').toLowerCase().trim();
            if (q.length > 0) {
                $clearSearch.removeClass('hidden').addClass('flex');
            } else {
                $clearSearch.addClass('hidden').removeClass('flex');
            }

            let visibleCount = 0;
            form.find('.sfa-product-item').each(function() {
                const text = $(this).data('search') || '';
                if (!q || text.includes(q)) {
                    $(this).removeClass('hidden');
                    visibleCount++;
                } else {
                    $(this).addClass('hidden');
                }
            });

            if (visibleCount === 0) {
                form.find('#emptySearchProdukSfa').removeClass('hidden');
            } else {
                form.find('#emptySearchProdukSfa').addClass('hidden');
            }
        }

        $search.on('input', filterProdukList);

        $clearSearch.on('click', function() {
            $search.val('');
            filterProdukList();
            $search.trigger('focus');
        });

        function getharga() {
            const selectedOption = form.find("#kode_harga").find(':selected');
            const isi_pcs_dus = selectedOption.data('isi_pcs_dus');
            const isi_pcs_pack = selectedOption.data('isi_pcs_pack');
            const kode_kategori_diskon = selectedOption.data('kode_kategori_diskon');
            const kode_produk = selectedOption.data('kode_produk');
            const kode_wilayah = $("#kode_wilayah").val();

            const harga_dus = selectedOption.data('harga_dus');
            const harga_pack = selectedOption.data('harga_pack');
            const harga_pcs = selectedOption.data('harga_pcs');

            form.find("#isi_pcs_dus").val(isi_pcs_dus);
            form.find("#isi_pcs_pack").val(isi_pcs_pack);
            form.find("#kode_kategori_diskon").val(kode_kategori_diskon);
            form.find("#kode_produk").val(kode_produk);

            form.find("#harga_dus").val(harga_dus);
            form.find("#harga_pack").val(harga_pack);
            form.find("#harga_pcs").val(harga_pcs);

            if (isi_pcs_pack == "" || isi_pcs_pack == 0 || isi_pcs_pack === '0') {
                form.find("#jml_pack").prop('disabled', true).val('');
            } else {
                form.find("#jml_pack").prop('disabled', false);
            }

            if (kode_wilayah == 'WSKB000005') {
                form.find("#harga_dus").prop('disabled', false);
                if (isi_pcs_pack == "" || isi_pcs_pack == 0 || isi_pcs_pack === '0') {
                    form.find("#harga_pack").prop('disabled', true);
                } else {
                    form.find("#harga_pack").prop('disabled', false);
                }
                form.find("#harga_pcs").prop('disabled', false);
            } else {
                form.find("#harga_dus").prop('disabled', true);
                form.find("#harga_pack").prop('disabled', true);
                form.find("#harga_pcs").prop('disabled', true);
            }
        }

        form.on('click', '.sfa-product-item', function(e) {
            e.preventDefault();
            e.stopPropagation();

            const val = $(this).data('value');
            const label = $(this).data('label');

            form.find("#kode_harga").val(val).trigger('change');
            form.find("#selectedProdukLabel").text(label);

            $stepPilih.addClass('hidden');
            $stepInput.removeClass('hidden');

            getharga();

            setTimeout(() => {
                form.find("#jml_dus").trigger('focus');
            }, 80);
        });

        form.find("#btnGantiProduk").on('click', function(e) {
            e.preventDefault();
            $stepInput.addClass('hidden');
            $stepPilih.removeClass('hidden');
            setTimeout(() => {
                $search.trigger('focus');
            }, 80);
        });

        form.find("#kode_harga").on('change', function() {
            getharga();
        });
    });
</script>
