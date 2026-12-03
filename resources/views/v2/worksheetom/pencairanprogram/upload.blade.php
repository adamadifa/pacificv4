<form action="{{ route('pencairanprogram.storeupload', Crypt::encrypt($kode_pencairan)) }}"
      id="formUploadBukti" method="POST" class="space-y-3" novalidate>
    @csrf

    <div class="field-group">
        <label for="bukti_transfer_upload" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Link Bukti Transfer <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="field-icon absolute top-2.5 left-0 pl-3 flex items-start pointer-events-none text-slate-400 z-10 transition-colors">
                <i data-lucide="link" class="w-3.5 h-3.5"></i>
            </div>
            <textarea name="bukti_transfer" id="bukti_transfer_upload" rows="3"
                      placeholder="Tempelkan link bukti transfer (Google Drive / URL)..."
                      class="w-full pl-9 pr-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition"></textarea>
        </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
        <button type="button" data-close-modal="modalUpload"
                class="h-[34px] px-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSubmitUpload"
                class="inline-flex items-center gap-1.5 h-[34px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="upload" class="w-3.5 h-3.5"></i>
            <span>Simpan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $('#formUploadBukti');
        const $input = $form.find('#bukti_transfer_upload');

        function clearUploadError() {
            const $group = $input.closest('.field-group');
            $group.find('.field-error-msg').remove();
            $group.find('.field-icon').removeClass('text-rose-500').addClass('text-slate-400');
            $input.removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
        }

        $input.on('input change', clearUploadError);

        $form.on('submit', function(e) {
            const val = ($input.val() || '').toString().trim();
            if (!val) {
                e.preventDefault();
                const $group = $input.closest('.field-group');
                $group.find('.field-error-msg').remove();
                $group.find('.field-icon').removeClass('text-slate-400').addClass('text-rose-500');
                $input.addClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
                $group.append(`
                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                        <svg class="w-3 h-3 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <span>Link bukti transfer wajib diisi.</span>
                    </p>
                `);
                $input.trigger('focus');
                return false;
            }

            const $btn = $form.find('#btnSubmitUpload');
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
