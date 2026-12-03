<form action="{{ route('ajuanprogramikatan.updatepelanggan', [Crypt::encrypt($detail->no_pengajuan), Crypt::encrypt($detail->kode_pelanggan)]) }}"
    method="POST" id="formEditPelangganV2" enctype="multipart/form-data" class="space-y-3">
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

    <!-- Total Target -->
    <div>
        <label for="target_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Total Target <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                <i data-lucide="target" class="w-3.5 h-3.5"></i>
            </div>
            <input type="text" name="target" id="target_edit" value="{{ formatAngka($detail->qty_target) }}" placeholder="Total Target"
                class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num font-bold text-slate-800 dark:text-slate-100 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
        </div>
    </div>

    <!-- Tabel Target Per Bulan -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden bg-white dark:bg-slate-900">
        <table class="w-full text-left border-collapse whitespace-nowrap" id="targetperbulantable">
            <thead>
                <tr class="bg-[#284c9a] text-white">
                    <th colspan="3" class="px-3.5 py-2">
                        <div class="flex items-center gap-2 text-xs font-bold text-white">
                            <i data-lucide="calendar-days" class="w-3.5 h-3.5 text-blue-200"></i>
                            <span>Distribusi Target Per Bulan</span>
                        </div>
                    </th>
                </tr>
                <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                    <th class="py-2 px-3 border-r border-white/10">Bulan</th>
                    <th class="py-2 px-3 border-r border-white/10 text-center">Tahun</th>
                    <th class="py-2 px-3 text-right">Target</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                @php
                    $start_date = date('Y-m-d', strtotime($ajuanprogramikatan->periode_dari));
                    $end_date = date('Y-m-d', strtotime($ajuanprogramikatan->periode_sampai));
                    $current_date = $start_date;
                @endphp
                @while (strtotime($current_date) <= strtotime($end_date))
                    <tr class="targetbulanan hover:bg-slate-50/90 dark:hover:bg-slate-800/50 transition-colors">
                        <td class="py-1.5 px-3 font-medium text-slate-700 dark:text-slate-200">
                            <input type="hidden" name="bulan[]" value="{{ date('m', strtotime($current_date)) }}">
                            {{ getMonthName(date('m', strtotime($current_date))) }}
                        </td>
                        <td class="py-1.5 px-3 text-center font-mono-num text-slate-600 dark:text-slate-300">
                            <input type="hidden" name="tahun[]" value="{{ date('Y', strtotime($current_date)) }}">
                            {{ date('Y', strtotime($current_date)) }}
                        </td>
                        <td class="py-1 px-2 text-right">
                            @php
                                $keytarget = date('m', strtotime($current_date)) * 1 . date('Y', strtotime($current_date));
                            @endphp
                            <input type="text" name="target_perbulan[]"
                                value="{{ isset($array_target[$keytarget]) ? formatAngka($array_target[$keytarget]) : '' }}"
                                class="number-separator w-full h-[30px] px-2.5 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num font-bold text-slate-800 dark:text-slate-100 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
                        </td>
                    </tr>
                    @php
                        $current_date = date('Y-m-d', strtotime('+1 month', strtotime($current_date)));
                    @endphp
                @endwhile
            </tbody>
            <tfoot>
                <tr class="bg-[#1e3a78] text-white text-xs font-bold">
                    <td colspan="2" class="py-2 px-3 uppercase tracking-wider">Total</td>
                    <td class="py-2 px-3 text-right font-mono-num" id="gradTotaltarget">0</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Tipe Reward, Metode Pembayaran, Periode Pencairan -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 items-start">
        <div>
            <label for="tipe_reward_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Tipe Reward <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="award" class="w-3.5 h-3.5"></i>
                </div>
                <select name="tipe_reward" id="tipe_reward_edit" class="w-full h-[36px] pl-8 pr-7 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
                    <option value="">Pilih Tipe</option>
                    <option value="1" {{ $detail->tipe_reward == '1' ? 'selected' : '' }}>Quantity</option>
                    <option value="2" {{ $detail->tipe_reward == '2' ? 'selected' : '' }}>Flat</option>
                </select>
            </div>
        </div>
        <div>
            <label for="metode_pembayaran_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Metode Pembayaran <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="credit-card" class="w-3.5 h-3.5"></i>
                </div>
                <select name="metode_pembayaran" id="metode_pembayaran_edit" class="w-full h-[36px] pl-8 pr-7 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
                    <option value="">Pilih Metode</option>
                    <option value="TN" {{ $detail->metode_pembayaran == 'TN' ? 'selected' : '' }}>Tunai</option>
                    <option value="TF" {{ $detail->metode_pembayaran == 'TF' ? 'selected' : '' }}>Transfer</option>
                </select>
            </div>
        </div>
        <div>
            <label for="periode_pencairan_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Periode Pencairan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar-clock" class="w-3.5 h-3.5"></i>
                </div>
                <select name="periode_pencairan" id="periode_pencairan_edit" class="w-full h-[36px] pl-8 pr-7 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
                    <option value="">Pilih Periode</option>
                    <option value="1" {{ $detail->periode_pencairan == '1' ? 'selected' : '' }}>1 Bulan</option>
                    <option value="3" {{ $detail->periode_pencairan == '3' ? 'selected' : '' }}>3 Bulan</option>
                    <option value="6" {{ $detail->periode_pencairan == '6' ? 'selected' : '' }}>6 Bulan</option>
                    <option value="12" {{ $detail->periode_pencairan == '12' ? 'selected' : '' }}>12 Bulan</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Budget SMM, RSM, GM -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 items-start">
        <div>
            <label for="budget_smm_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Budget SMM <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="wallet" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="budget_smm" id="budget_smm_edit" value="{{ formatAngka($detail->budget_smm) }}" placeholder="0"
                    class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
            </div>
        </div>
        <div>
            <label for="budget_rsm_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Budget RSM
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="wallet" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="budget_rsm" id="budget_rsm_edit" value="{{ formatAngka($detail->budget_rsm) }}" placeholder="0"
                    class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
            </div>
        </div>
        <div>
            <label for="budget_gm_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Budget GM
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="wallet" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="budget_gm" id="budget_gm_edit" value="{{ formatAngka($detail->budget_gm) }}" placeholder="0"
                    class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
            </div>
        </div>
    </div>

    <!-- Total Reward & Dokumen Kesepakatan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
        <div>
            <label for="reward_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Total Reward <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="gift" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="reward" id="reward_edit" value="{{ formatAngka($detail->reward) }}" placeholder="0"
                    class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num font-bold text-slate-800 dark:text-slate-100 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
            </div>
        </div>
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
    </div>

    <!-- Right-aligned Action Buttons -->
    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="$('#modalSetPelanggan').addClass('hidden'); $('#modalContentSetPelanggan').html('');"
            class="inline-flex items-center justify-center h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-bold transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSimpanEditPelanggan"
            class="inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="save" class="w-3.5 h-3.5"></i>
            <span>Perbarui Pelanggan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $("#formEditPelangganV2");
        let grandTotaltarget = 0;

        function convertToRupiah(number) {
            if (number) {
                var rupiah = "";
                var numberrev = number.toString().split("").reverse().join("");
                for (var i = 0; i < numberrev.length; i++) {
                    if (i % 3 == 0) rupiah += numberrev.substr(i, 3) + ".";
                }
                return rupiah.split("", rupiah.length - 1).reverse().join("");
            }
            return number;
        }

        function calculateTotalTarget() {
            let total = 0;
            $form.find('input[name="target_perbulan[]"]').each(function() {
                let value = $(this).val().replace(/\./g, "");
                if (!isNaN(value) && value.length !== 0) {
                    total += parseFloat(value);
                }
            });
            $form.find("#gradTotaltarget").text(convertToRupiah(total) || "0");
            grandTotaltarget = total;
        }

        $form.find('input[name="target_perbulan[]"]').on("keyup", function() {
            calculateTotalTarget();
        });

        calculateTotalTarget();

        $form.find("#target_edit, #reward_edit, #budget_smm_edit, #budget_rsm_edit, #budget_gm_edit").maskMoney();

        function calculateReward() {
            let smm = ($form.find("#budget_smm_edit").val() || "").replace(/\./g, "") || 0;
            let rsm = ($form.find("#budget_rsm_edit").val() || "").replace(/\./g, "") || 0;
            let gm = ($form.find("#budget_gm_edit").val() || "").replace(/\./g, "") || 0;
            let totalReward = parseInt(smm) + parseInt(rsm) + parseInt(gm);
            $form.find("#reward_edit").val(convertToRupiah(totalReward) || 0).trigger("input");
        }

        $form.find("#budget_smm_edit, #budget_rsm_edit, #budget_gm_edit").on("keyup", function() {
            calculateReward();
        });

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

            const $target = $form.find("#target_edit");
            const targetVal = ($target.val() || "").replace(/\./g, "");
            const gradTotalVal = ($form.find("#gradTotaltarget").text() || "").replace(/\./g, "");
            if (!$target.val()) {
                setError($target, "Total target wajib diisi.");
                if (!firstInvalid) firstInvalid = $target;
            } else if (gradTotalVal !== targetVal) {
                setError($target, "Total target harus sama dengan total target per bulan.");
                if (!firstInvalid) firstInvalid = $target;
            }

            const requiredSelects = [
                { selector: "#tipe_reward_edit", msg: "Tipe reward wajib dipilih." },
                { selector: "#metode_pembayaran_edit", msg: "Metode pembayaran wajib dipilih." },
                { selector: "#periode_pencairan_edit", msg: "Periode pencairan wajib dipilih." }
            ];

            requiredSelects.forEach(function(item) {
                const $el = $form.find(item.selector);
                if (!$el.val()) {
                    setError($el, item.msg);
                    if (!firstInvalid) firstInvalid = $el;
                }
            });

            const $smm = $form.find("#budget_smm_edit");
            const $rsm = $form.find("#budget_rsm_edit");
            const $gm = $form.find("#budget_gm_edit");
            if (!$smm.val() && !$rsm.val() && !$gm.val()) {
                setError($smm, "Minimal salah satu budget wajib diisi.");
                if (!firstInvalid) firstInvalid = $smm;
            }

            const $reward = $form.find("#reward_edit");
            if (!$reward.val()) {
                setError($reward, "Reward wajib terisi.");
                if (!firstInvalid) firstInvalid = $reward;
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

            const $btn = $form.find("#btnSimpanEditPelanggan");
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
