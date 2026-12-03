<form action="{{ route('pencairanprogram.store') }}" id="formCreatePencairan" method="POST" class="space-y-2.5" novalidate>
    @csrf

    <div class="field-group">
        <label for="tanggal_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Tanggal <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
            </div>
            <input type="text" name="tanggal" id="tanggal_create" value="{{ date('Y-m-d') }}"
                   placeholder="Pilih Tanggal" readonly
                   class="flatpickr-date-create w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
        </div>
    </div>

    @hasanyrole($roles_show_cabang)
        <div class="field-group">
            <label for="kode_cabang_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Cabang <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-20 transition-colors">
                    <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                </div>
                <select name="kode_cabang" id="kode_cabang_create" class="select2-create w-full">
                    <option value="">Pilih Cabang</option>
                    @foreach ($cabang as $c)
                        <option value="{{ $c->kode_cabang }}">{{ textUpperCase($c->nama_cabang) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    @endhasanyrole

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
        <div class="field-group">
            <label for="bulan_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Bulan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i data-lucide="calendar-days" class="w-3.5 h-3.5"></i>
                </div>
                <select name="bulan" id="bulan_create"
                        class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                    <option value="">Pilih Bulan</option>
                    @foreach ($list_bulan as $b)
                        <option value="{{ $b['kode_bulan'] }}">{{ $b['nama_bulan'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="field-group">
            <label for="tahun_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Tahun <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i data-lucide="calendar-range" class="w-3.5 h-3.5"></i>
                </div>
                <select name="tahun" id="tahun_create"
                        class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                    <option value="">Pilih Tahun</option>
                    @for ($t = $start_year; $t <= date('Y'); $t++)
                        <option value="{{ $t }}" {{ date('Y') == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endfor
                </select>
            </div>
        </div>
    </div>

    <div class="field-group">
        <label for="kode_program_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Program <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                <i data-lucide="tag" class="w-3.5 h-3.5"></i>
            </div>
            <select name="kode_program" id="kode_program_create"
                    class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                <option value="">Pilih Program</option>
                <option value="PR001">BB &amp; DP</option>
                <option value="PR002">AIDA</option>
            </select>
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
            <textarea name="keterangan" id="keterangan_create" rows="3" placeholder="Keterangan tambahan (opsional)"
                      class="w-full pl-9 pr-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition"></textarea>
        </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
        <button type="button" data-close-modal="modal"
                class="h-[34px] px-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSubmitCreate"
                class="inline-flex items-center gap-1.5 h-[34px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="save" class="w-3.5 h-3.5"></i>
            <span>Simpan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $('#formCreatePencairan');

        if (typeof flatpickr !== 'undefined') {
            flatpickr($form.find('.flatpickr-date-create')[0], {
                dateFormat: 'Y-m-d',
                allowInput: false
            });
        }

        if ($.fn.select2 && $form.find('#kode_cabang_create').length) {
            $form.find('#kode_cabang_create').select2({
                placeholder: 'Pilih Cabang',
                allowClear: true,
                width: '100%',
                dropdownParent: $(document.body)
            });
        }

        function setFieldError($field, message) {
            const $group = $field.closest('.field-group');
            $group.find('.field-error-msg').remove();
            $group.find('.field-icon').removeClass('text-slate-400').addClass('text-rose-500');

            if ($field.hasClass('select2-hidden-accessible')) {
                $field.next('.select2-container').find('.select2-selection')
                    .addClass('!border-rose-500 !ring-1 !ring-rose-500');
            } else {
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

            if ($field.hasClass('select2-hidden-accessible')) {
                $field.next('.select2-container').find('.select2-selection')
                    .removeClass('!border-rose-500 !ring-1 !ring-rose-500');
            } else {
                $field.removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            }
        }

        $form.find('input, select, textarea').on('input change select2:select', function() {
            clearFieldError($(this));
        });

        $form.on('submit', function(e) {
            let firstInvalid = null;

            const checks = [
                { selector: '#tanggal_create', msg: 'Tanggal wajib diisi.' },
                { selector: '#kode_cabang_create', msg: 'Cabang wajib dipilih.' },
                { selector: '#bulan_create', msg: 'Bulan wajib dipilih.' },
                { selector: '#tahun_create', msg: 'Tahun wajib dipilih.' },
                { selector: '#kode_program_create', msg: 'Program wajib dipilih.' },
            ];

            checks.forEach(({ selector, msg }) => {
                const $el = $form.find(selector);
                if (!$el.length) return;
                const val = ($el.val() || '').toString().trim();
                if (!val) {
                    setFieldError($el, msg);
                    if (!firstInvalid) firstInvalid = $el;
                } else {
                    clearFieldError($el);
                }
            });

            if (firstInvalid) {
                e.preventDefault();
                if (firstInvalid.hasClass('select2-hidden-accessible')) {
                    firstInvalid.select2('open');
                } else {
                    firstInvalid.trigger('focus');
                }
                return false;
            }

            const $btn = $form.find('#btnSubmitCreate');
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
