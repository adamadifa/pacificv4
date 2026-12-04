<form action="{{ route('internalmemo.store') }}" method="POST" id="formCreateIM" enctype="multipart/form-data" class="space-y-3" novalidate>
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-12 gap-2.5 items-start">
        <div class="md:col-span-4 field-group">
            <label for="no_im_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                No. Internal Memo <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="no_im" id="no_im_create" placeholder="Contoh: IM/001/XII/2026"
                       class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
            </div>
        </div>

        <div class="md:col-span-8 field-group">
            <label for="judul_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Judul Memo <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="judul" id="judul_create" placeholder="Masukkan judul internal memo"
                       class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 items-start">
        <div class="field-group">
            <label for="tanggal_im_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Tanggal Memo <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="tanggal_im" id="tanggal_im_create" value="{{ date('Y-m-d') }}" placeholder="Pilih Tanggal" readonly
                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
            </div>
        </div>

        <div class="field-group">
            <label for="berlaku_dari_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Berlaku Dari <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i data-lucide="calendar-check" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="berlaku_dari" id="berlaku_dari_create" placeholder="Pilih Tanggal" readonly
                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
            </div>
        </div>

        <div class="field-group">
            <label for="berlaku_sampai_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Berlaku Sampai
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i data-lucide="calendar-off" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="berlaku_sampai" id="berlaku_sampai_create" placeholder="Pilih Tanggal (Opsional)" readonly
                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
            </div>
        </div>
    </div>

    <!-- Tujuan Departemen -->
    <div class="p-3 sm:p-3.5 rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/40 field-group">
        <div class="flex items-center justify-between mb-2.5">
            <div class="flex items-center gap-1.5">
                <i data-lucide="building-2" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
                <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Tujuan Departemen <span class="text-rose-500">*</span></span>
            </div>
            <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-600 dark:text-slate-300 cursor-pointer select-none">
                <input type="checkbox" id="checkAllDeptCreate" class="w-3.5 h-3.5 rounded border-slate-300 dark:border-slate-600 text-[#284c9a] focus:ring-0 cursor-pointer">
                <span>Pilih Semua</span>
            </label>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2">
            @foreach ($deptList as $d)
                <label class="inline-flex items-center gap-1.5 text-xs text-slate-700 dark:text-slate-300 cursor-pointer select-none">
                    <input type="checkbox" name="tujuan[]" value="{{ $d->kode_dept }}"
                           class="tujuan-dept w-3.5 h-3.5 rounded border-slate-300 dark:border-slate-600 text-[#284c9a] focus:ring-0 cursor-pointer">
                    <span class="truncate">{{ $d->nama_dept }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <!-- Tujuan Cabang -->
    <div class="p-3 sm:p-3.5 rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/40 field-group">
        <div class="flex items-center justify-between mb-2.5">
            <div class="flex items-center gap-1.5">
                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
                <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Tujuan Cabang</span>
            </div>
            <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-600 dark:text-slate-300 cursor-pointer select-none">
                <input type="checkbox" id="checkAllCabangCreate" class="w-3.5 h-3.5 rounded border-slate-300 dark:border-slate-600 text-[#284c9a] focus:ring-0 cursor-pointer">
                <span>Pilih Semua</span>
            </label>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2">
            @foreach ($cabangList as $c)
                <label class="inline-flex items-center gap-1.5 text-xs text-slate-700 dark:text-slate-300 cursor-pointer select-none">
                    <input type="checkbox" name="tujuan_cabang[]" value="{{ $c->kode_cabang }}"
                           class="tujuan-cabang w-3.5 h-3.5 rounded border-slate-300 dark:border-slate-600 text-[#284c9a] focus:ring-0 cursor-pointer">
                    <span class="truncate">{{ $c->nama_cabang }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <!-- Tujuan Jabatan -->
    <div class="p-3 sm:p-3.5 rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/40 field-group">
        <div class="flex items-center justify-between mb-2.5">
            <div class="flex items-center gap-1.5">
                <i data-lucide="briefcase" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
                <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Tujuan Jabatan</span>
            </div>
            <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-600 dark:text-slate-300 cursor-pointer select-none">
                <input type="checkbox" id="checkAllJabatanCreate" class="w-3.5 h-3.5 rounded border-slate-300 dark:border-slate-600 text-[#284c9a] focus:ring-0 cursor-pointer">
                <span>Pilih Semua</span>
            </label>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2">
            @foreach ($jabatanList as $r)
                <label class="inline-flex items-center gap-1.5 text-xs text-slate-700 dark:text-slate-300 cursor-pointer select-none">
                    <input type="checkbox" name="tujuan_jabatan[]" value="{{ $r->kode_jabatan }}"
                           class="tujuan-jabatan w-3.5 h-3.5 rounded border-slate-300 dark:border-slate-600 text-[#284c9a] focus:ring-0 cursor-pointer">
                    <span class="truncate">{{ $r->alias }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-2.5 items-start">
        <div class="md:col-span-5 field-group">
            <label for="kode_dept_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Departemen Pembuat
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                </div>
                <select name="kode_dept" id="kode_dept_create"
                        class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                    <option value="">- Pilih Departemen -</option>
                    <option value="ADT">AUDIT</option>
                    <option value="AKT">AKUNTING</option>
                    <option value="GAF">GENERAL AFFAIR</option>
                    <option value="GDG">GUDANG</option>
                    <option value="HRD">HRD</option>
                    <option value="KEU">KEUANGAN</option>
                    <option value="MKT">MARKETING</option>
                    <option value="MTC">MAINTENANCE</option>
                    <option value="PDQ">PDQC</option>
                    <option value="PMB">PEMBELIAN</option>
                    <option value="PRD">PRODUKSI</option>
                </select>
            </div>
        </div>

        <div class="md:col-span-7 field-group">
            <label for="file_im_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                File Internal Memo (PDF)
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                </div>
                <input type="file" name="file_im" id="file_im_create" accept="application/pdf"
                       class="w-full h-[36px] pl-9 pr-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 file:mr-2 file:py-0.5 file:px-2 file:rounded-md file:border-0 file:text-[11px] file:font-semibold file:bg-[#284c9a]/10 file:text-[#284c9a] dark:file:bg-blue-950/60 dark:file:text-blue-300 focus:outline-none focus:border-[#284c9a] transition">
            </div>
        </div>
    </div>

    <div class="field-group">
        <label for="keterangan_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Keterangan
        </label>
        <div class="relative">
            <div class="field-icon absolute top-2.5 left-0 pl-3 flex items-start pointer-events-none text-slate-400 z-10 transition-colors">
                <i data-lucide="align-left" class="w-3.5 h-3.5"></i>
            </div>
            <textarea name="keterangan" id="keterangan_create" rows="2" placeholder="Tambahkan keterangan (opsional)"
                      class="w-full pl-9 pr-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition"></textarea>
        </div>
    </div>

    <div class="pt-1">
        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-200 cursor-pointer select-none">
            <input type="checkbox" id="agreeIMCreate" class="agreement w-3.5 h-3.5 rounded border-slate-300 dark:border-slate-600 text-[#284c9a] focus:ring-0 cursor-pointer">
            <span>Yakin data internal memo akan disimpan?</span>
        </label>
    </div>

    <div id="saveButtonCreate" class="hidden flex items-center justify-end gap-2 pt-2.5 border-t border-slate-100 dark:border-slate-800">
        <button type="button" data-close-modal="mdlInternalMemo"
                class="h-[34px] px-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSubmitCreateIM"
                class="inline-flex items-center gap-1.5 h-[34px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="send" class="w-3.5 h-3.5"></i>
            <span>Simpan Internal Memo</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $('#formCreateIM');

        if (typeof flatpickr !== 'undefined') {
            $form.find('.flatpickr-date').flatpickr({
                dateFormat: 'Y-m-d'
            });
        }

        function setFieldError($field, message) {
            const $group = $field.closest('.field-group');
            $group.find('.field-error-msg').remove();
            $group.find('.field-icon').removeClass('text-slate-400').addClass('text-rose-500');
            if ($field.is('input, select, textarea')) {
                $field.addClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            }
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

        $form.find('input, select, textarea').on('input change', function() {
            clearFieldError($(this));
        });

        // Agreement toggle
        $form.find('#agreeIMCreate').on('change', function() {
            $form.find('#saveButtonCreate').toggleClass('hidden', !this.checked);
        });

        // Check All helpers
        function bindCheckAll(checkAllSel, itemSel) {
            $form.find(checkAllSel).on('change', function() {
                $form.find(itemSel).prop('checked', this.checked);
                clearFieldError($form.find(itemSel).first());
            });
            $form.find(itemSel).on('change', function() {
                const total = $form.find(itemSel).length;
                const checked = $form.find(itemSel + ':checked').length;
                $form.find(checkAllSel).prop('checked', total > 0 && checked === total);
                if (checked > 0) clearFieldError($(this));
            });
        }

        bindCheckAll('#checkAllDeptCreate', '.tujuan-dept');
        bindCheckAll('#checkAllCabangCreate', '.tujuan-cabang');
        bindCheckAll('#checkAllJabatanCreate', '.tujuan-jabatan');

        // Submit validation
        $form.on('submit', function(e) {
            let firstError = null;
            const $noIm = $form.find('#no_im_create');
            const $judul = $form.find('#judul_create');
            const $tglIm = $form.find('#tanggal_im_create');
            const $berlakuDari = $form.find('#berlaku_dari_create');
            const $firstDept = $form.find('.tujuan-dept').first();

            if ($.trim($noIm.val()) === '') {
                setFieldError($noIm, 'No. Internal Memo wajib diisi.');
                firstError = firstError || $noIm;
            }
            if ($.trim($judul.val()) === '') {
                setFieldError($judul, 'Judul Memo wajib diisi.');
                firstError = firstError || $judul;
            }
            if ($.trim($tglIm.val()) === '') {
                setFieldError($tglIm, 'Tanggal Memo wajib diisi.');
                firstError = firstError || $tglIm;
            }
            if ($.trim($berlakuDari.val()) === '') {
                setFieldError($berlakuDari, 'Tanggal Berlaku Dari wajib diisi.');
                firstError = firstError || $berlakuDari;
            }
            if ($form.find('.tujuan-dept:checked').length === 0 && $firstDept.length) {
                setFieldError($firstDept, 'Pilih minimal 1 tujuan departemen.');
                firstError = firstError || $firstDept;
            }

            if (firstError) {
                e.preventDefault();
                firstError.focus();
                return false;
            }

            const $btn = $form.find('#btnSubmitCreateIM');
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
