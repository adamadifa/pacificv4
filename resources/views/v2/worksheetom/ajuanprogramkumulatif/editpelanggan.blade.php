<form action="{{ route('ajuankumulatif.updatepelanggan', [Crypt::encrypt($detail->no_pengajuan), Crypt::encrypt($detail->kode_pelanggan)]) }}"
    method="POST" id="formEditPelangganKumulatifV2" enctype="multipart/form-data" class="space-y-3">
    @csrf
    @method('PUT')

    <!-- Pelanggan (Readonly) -->
    <div>
        <label for="nama_pelanggan_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Pelanggan
        </label>
        <div class="relative">
            <input type="hidden" name="kode_pelanggan" id="kode_pelanggan_edit" readonly value="{{ $detail->kode_pelanggan }}">
            <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                <i data-lucide="user" class="w-3.5 h-3.5"></i>
            </div>
            <input type="text" name="nama_pelanggan" id="nama_pelanggan_edit" readonly disabled value="{{ $detail->nama_pelanggan }}"
                class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800/80 text-xs font-semibold text-slate-600 dark:text-slate-300">
        </div>
    </div>

    <!-- Metode Pembayaran -->
    <div>
        <label for="metode_pembayaran_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Metode Pembayaran <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                <i data-lucide="credit-card" class="w-3.5 h-3.5"></i>
            </div>
            <select name="metode_pembayaran" id="metode_pembayaran_edit" class="w-full h-[36px] pl-8 pr-7 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
                <option value="">Pilih Metode Pembayaran</option>
                <option value="TN" @selected($detail->metode_pembayaran == 'TN')>Tunai</option>
                <option value="TF" @selected($detail->metode_pembayaran == 'TF')>Transfer</option>
            </select>
        </div>
    </div>

    <!-- Dokumen Kesepakatan -->
    <div>
        <label for="file_doc_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Dokumen Kesepakatan (PDF, maks 2 MB)
        </label>
        <div class="relative">
            <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                <i data-lucide="file-up" class="w-3.5 h-3.5"></i>
            </div>
            <input type="file" name="file_doc" id="file_doc_edit" accept="application/pdf"
                class="w-full h-[36px] pl-8 pr-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:py-0.5 file:px-2.5 file:rounded-md file:border-0 file:text-[11px] file:font-bold file:bg-[#284c9a]/10 file:text-[#284c9a] hover:file:bg-[#284c9a]/20">
        </div>
    </div>

    <!-- Right-aligned Action Buttons -->
    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="$('#modalSetPelangganKumulatif').addClass('hidden'); $('#modalContentSetPelangganKumulatif').html('');"
            class="inline-flex items-center justify-center h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-bold transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSimpanEditKumulatif"
            class="inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="save" class="w-3.5 h-3.5"></i>
            <span>Perbarui Pelanggan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $("#formEditPelangganKumulatifV2");

        function clearError($el) {
            const $wrap = $el.closest("div.relative");
            $el.removeClass("border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20");
            $wrap.find(".field-icon").removeClass("text-rose-500").addClass("text-slate-400");
            $wrap.parent().find(".field-error-msg").remove();
        }

        function setError($el, msg) {
            clearError($el);
            const $wrap = $el.closest("div.relative");
            $el.addClass("border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20");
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

        $form.find("input, select").on("input change", function() {
            clearError($(this));
        });

        $form.on("submit", function(e) {
            let firstInvalid = null;

            const $metode = $form.find("#metode_pembayaran_edit");
            if (!$metode.val()) {
                setError($metode, "Metode pembayaran wajib dipilih.");
                if (!firstInvalid) firstInvalid = $metode;
            }

            const $fileInput = $form.find("#file_doc_edit");
            const fileDoc = $fileInput[0] && $fileInput[0].files[0];
            if (fileDoc) {
                if (fileDoc.type !== "application/pdf") {
                    setError($fileInput, "Format file harus PDF.");
                    if (!firstInvalid) firstInvalid = $fileInput;
                } else if (fileDoc.size > 2 * 1024 * 1024) {
                    setError($fileInput, "Ukuran file maksimal 2 MB.");
                    if (!firstInvalid) firstInvalid = $fileInput;
                }
            }

            if (firstInvalid) {
                e.preventDefault();
                firstInvalid.focus();
                return false;
            }

            const $btn = $form.find("#btnSimpanEditKumulatif");
            $btn.prop("disabled", true).addClass("opacity-75 cursor-not-allowed pointer-events-none");
            $btn.html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Memperbarui...</span>
            `);
        });
    });
</script>
