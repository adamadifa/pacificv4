<form action="{{ route('programikatan2026.updatefile', [Crypt::encrypt($detail->no_pengajuan), Crypt::encrypt($detail->kode_pelanggan)]) }}"
    method="POST" id="formUploadFile2026V2" enctype="multipart/form-data" class="space-y-3">
    @csrf
    @method('PUT')

    <div>
        <label for="file_doc_upload" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Dokumen Kesepakatan (PDF, maks 2 MB) <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                <i data-lucide="file-up" class="w-3.5 h-3.5"></i>
            </div>
            <input type="file" name="file_doc" id="file_doc_upload" accept="application/pdf"
                class="w-full h-[36px] pl-8 pr-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:py-0.5 file:px-2.5 file:rounded-md file:border-0 file:text-[11px] file:font-bold file:bg-[#284c9a]/10 file:text-[#284c9a] hover:file:bg-[#284c9a]/20">
        </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="$('#modalSetPelanggan2026').addClass('hidden'); $('#modalContentSetPelanggan2026').html('');"
            class="inline-flex items-center justify-center h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-bold transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSimpanFile2026"
            class="inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="upload" class="w-3.5 h-3.5"></i>
            <span>Upload Dokumen</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $("#formUploadFile2026V2");
        const $input = $form.find("#file_doc_upload");

        function clearErr() {
            const $wrap = $input.closest("div.relative");
            $input.removeClass("border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20");
            $wrap.find(".field-icon").removeClass("text-rose-500").addClass("text-slate-400");
            $wrap.parent().find(".field-error-msg").remove();
        }

        function setErr(msg) {
            clearErr();
            const $wrap = $input.closest("div.relative");
            $input.addClass("border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20");
            $wrap.find(".field-icon").removeClass("text-slate-400").addClass("text-rose-500");
            $wrap.after(`
                <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span>${msg}</span>
                </p>
            `);
        }

        $input.on("change", clearErr);

        $form.on("submit", function(e) {
            const fileDoc = $input[0] && $input[0].files[0];
            if (!fileDoc) {
                e.preventDefault();
                setErr("File dokumen kesepakatan wajib dipilih.");
                $input.focus();
                return false;
            }
            if (fileDoc.type !== "application/pdf") {
                e.preventDefault();
                setErr("Format file harus PDF.");
                $input.focus();
                return false;
            }
            if (fileDoc.size > 2 * 1024 * 1024) {
                e.preventDefault();
                setErr("Ukuran file maksimal 2 MB.");
                $input.focus();
                return false;
            }

            const $btn = $form.find("#btnSimpanFile2026");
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
