<form action="{{ route('supplier.update', Crypt::encrypt($supplier->kode_supplier)) }}" id="formeditSupplier" method="POST" class="space-y-2.5" autocomplete="off" novalidate>
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-start">
        <div class="sm:col-span-4 field-group">
            <label for="kode_supplier_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Kode Supplier
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="barcode" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="kode_supplier" id="kode_supplier_edit" value="{{ $supplier->kode_supplier }}" disabled
                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 text-xs font-mono-num font-bold text-slate-500 dark:text-slate-400 cursor-not-allowed">
            </div>
        </div>

        <div class="sm:col-span-8 field-group">
            <label for="nama_supplier_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Nama Supplier <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i data-lucide="store" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="nama_supplier" id="nama_supplier_edit" value="{{ $supplier->nama_supplier }}" placeholder="Nama Supplier"
                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
            </div>
        </div>
    </div>

    <div class="field-group">
        <label for="alamat_supplier_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Alamat
        </label>
        <div class="relative">
            <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
            </div>
            <input type="text" name="alamat_supplier" id="alamat_supplier_edit" value="{{ $supplier->alamat_supplier }}" placeholder="Alamat lengkap supplier"
                class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
        <div class="field-group">
            <label for="contact_person_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Contact Person
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i data-lucide="user" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="contact_person" id="contact_person_edit" value="{{ $supplier->contact_person }}" placeholder="Nama Contact Person"
                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
            </div>
        </div>

        <div class="field-group">
            <label for="no_hp_supplier_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                No. HP
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="no_hp_supplier" id="no_hp_supplier_edit" value="{{ $supplier->no_hp_supplier }}" placeholder="08xxxxxxxxxx"
                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-mono-num font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
        <div class="field-group">
            <label for="email_supplier_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Email
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i data-lucide="mail" class="w-3.5 h-3.5"></i>
                </div>
                <input type="email" name="email_supplier" id="email_supplier_edit" value="{{ $supplier->email_supplier }}" placeholder="email@domain.com"
                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
            </div>
        </div>

        <div class="field-group">
            <label for="no_rekening_supplier_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                No. Rekening
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i data-lucide="credit-card" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="no_rekening_supplier" id="no_rekening_supplier_edit" value="{{ $supplier->no_rekening_supplier }}" placeholder="Nomor Rekening"
                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-mono-num font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-2.5 border-t border-slate-100 dark:border-slate-800">
        <button type="button" data-close-modal="mdleditSupplier"
            class="h-[34px] px-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSubmitEditSupplier"
            class="inline-flex items-center gap-1.5 h-[34px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="save" class="w-3.5 h-3.5"></i>
            <span>Update</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $('#formeditSupplier');
        const $nama = $form.find('#nama_supplier_edit');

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

        $form.find('input').on('input change', function() {
            clearFieldError($(this));
        });

        $form.on('submit', function(e) {
            if ($.trim($nama.val()) === '') {
                e.preventDefault();
                setFieldError($nama, 'Nama Supplier wajib diisi.');
                $nama.focus();
                return false;
            }

            const $btn = $form.find('#btnSubmitEditSupplier');
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none');
            $btn.html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                </svg>
                <span>Memperbarui...</span>
            `);
        });
    });
</script>
