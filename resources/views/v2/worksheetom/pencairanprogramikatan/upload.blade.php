<form action="{{ route('pencairanprogramikatan.storeupload', Crypt::encrypt($kode_pencairan)) }}" method="POST" id="formUploadBuktiV2" enctype="multipart/form-data" class="space-y-3">
    @csrf

    <div>
        <label for="bukti_transfer_upload" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Link Bukti Transfer <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="field-icon absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none text-slate-400 z-10">
                <i data-lucide="link" class="w-3.5 h-3.5"></i>
            </div>
            <textarea name="bukti_transfer" id="bukti_transfer_upload" rows="3" placeholder="Tempel link bukti transfer (Google Drive / URL)..."
                class="w-full pl-8 pr-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20"></textarea>
        </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="$('#modalUploadBukti').addClass('hidden'); $('#modalContentUploadBukti').html('');"
            class="inline-flex items-center justify-center h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-bold transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSimpanUploadBukti"
            class="inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="upload" class="w-3.5 h-3.5"></i>
            <span>Upload</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $("#formUploadBuktiV2");
        $form.find("#bukti_transfer_upload").on("input change", function() {
            const $wrap = $(this).closest("div.relative");
            $(this).removeClass("border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20");
            $wrap.find(".field-icon").removeClass("text-rose-500").addClass("text-slate-400");
            $wrap.parent().find(".field-error-msg").remove();
        });

        $form.on("submit", function(e) {
            const $el = $form.find("#bukti_transfer_upload");
            if (!$el.val() || $el.val().trim() === "") {
                e.preventDefault();
                const $wrap = $el.closest("div.relative");
                $el.addClass("border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20");
                $wrap.find(".field-icon").removeClass("text-slate-400").addClass("text-rose-500");
                $wrap.parent().find(".field-error-msg").remove();
                $wrap.after(`
                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                        <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <span>Link bukti transfer wajib diisi.</span>
                    </p>
                `);
                $el.focus();
                return false;
            }

            const $btn = $form.find("#btnSimpanUploadBukti");
            $btn.prop("disabled", true).addClass("opacity-75 cursor-not-allowed pointer-events-none");
            $btn.html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Mengupload...</span>
            `);
        });
    });
</script>
