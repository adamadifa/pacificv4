<form action="{{ route('programikatan2026.store') }}" method="POST" id="formAjuanprogram2026V2" enctype="multipart/form-data" class="space-y-2.5">
    @csrf
    <input type="hidden" name="no_dokumen" id="no_dokumen_create" value="-">

    @php
        $bulan_data = collect($list_bulan)->map(function ($item) {
            return (object) $item;
        });
        $tahun_data = collect($list_tahun)->map(function ($item) {
            return (object) ['tahun' => $item];
        });
    @endphp

    <!-- Tanggal -->
    <div>
        <label for="tanggal_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Tanggal <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
            </div>
            <input type="text" name="tanggal" id="tanggal_create" value="{{ date('Y-m-d') }}" readonly placeholder="Pilih Tanggal"
                class="flatpickr-date w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 cursor-pointer">
        </div>
    </div>

    <!-- Cabang -->
    @hasanyrole($roles_access_all_cabang)
        <div>
            <label for="kode_cabang_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Cabang <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                    <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                </div>
                <select name="kode_cabang" id="kode_cabang_create" class="select2-create-cabang w-full h-[36px] pl-9 pr-12 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200">
                    <option value="">Pilih Cabang</option>
                    @foreach ($cabang as $c)
                        <option value="{{ $c->kode_cabang }}">{{ strtoupper($c->nama_cabang) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    @endhasanyrole

    <!-- Program & Semester -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
        <div>
            <label for="kode_program_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Program <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="tag" class="w-3.5 h-3.5"></i>
                </div>
                <select name="kode_program" id="kode_program_create" class="w-full h-[36px] pl-8 pr-7 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
                    <option value="">Pilih Program</option>
                    @foreach ($programikatan as $p)
                        <option value="{{ $p->kode_program }}">{{ $p->nama_program }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label for="pilih_semester_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Semester
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                </div>
                <select name="pilih_semester" id="pilih_semester_create" class="w-full h-[36px] pl-8 pr-7 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
                    <option value="">Pilih Semester</option>
                    <option value="1">Semester 1</option>
                    <option value="2">Semester 2</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Dari Bulan & Tahun -->
    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-start">
        <div class="sm:col-span-8">
            <label for="bulan_dari_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Dari Bulan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar-range" class="w-3.5 h-3.5"></i>
                </div>
                <select name="bulan_dari" id="bulan_dari_create" class="w-full h-[36px] pl-8 pr-7 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
                    <option value="">Pilih Bulan</option>
                    @foreach ($bulan_data as $b)
                        <option value="{{ $b->kode_bulan }}">{{ $b->nama_bulan }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="sm:col-span-4">
            <label for="tahun_dari_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Tahun <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <select name="tahun_dari" id="tahun_dari_create" class="w-full h-[36px] pl-8 pr-7 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
                    <option value="">Tahun</option>
                    @foreach ($tahun_data as $t)
                        <option value="{{ $t->tahun }}">{{ $t->tahun }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Sampai Bulan & Tahun -->
    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-start">
        <div class="sm:col-span-8">
            <label for="bulan_sampai_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Sampai Bulan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar-range" class="w-3.5 h-3.5"></i>
                </div>
                <select name="bulan_sampai" id="bulan_sampai_create" class="w-full h-[36px] pl-8 pr-7 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
                    <option value="">Pilih Bulan</option>
                    @foreach ($bulan_data as $b)
                        <option value="{{ $b->kode_bulan }}">{{ $b->nama_bulan }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="sm:col-span-4">
            <label for="tahun_sampai_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Tahun <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <select name="tahun_sampai" id="tahun_sampai_create" class="w-full h-[36px] pl-8 pr-7 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
                    <option value="">Tahun</option>
                    @foreach ($tahun_data as $t)
                        <option value="{{ $t->tahun }}">{{ $t->tahun }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Keterangan -->
    <div>
        <label for="keterangan_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Keterangan
        </label>
        <div class="relative">
            <div class="field-icon absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none text-slate-400 z-10">
                <i data-lucide="align-left" class="w-3.5 h-3.5"></i>
            </div>
            <textarea name="keterangan" id="keterangan_create" rows="2" placeholder="Keterangan tambahan (opsional)"
                class="w-full pl-8 pr-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20"></textarea>
        </div>
    </div>

    <!-- Right-aligned Action Buttons -->
    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="$('#modalCreateAjuan2026').addClass('hidden'); $('#modalContentCreateAjuan2026').html('');"
            class="inline-flex items-center justify-center h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-bold transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSimpanCreate2026"
            class="inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="send" class="w-3.5 h-3.5"></i>
            <span>Simpan Ajuan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $("#formAjuanprogram2026V2");

        function checkBulan() {
            var semester = $form.find("#pilih_semester_create").val();
            var tahun = $form.find("#tahun_dari_create").val();
            var currentYear = new Date().getFullYear();
            var currentMonth = new Date().getMonth() + 1;

            $form.find("#bulan_dari_create").val("");
            $form.find("#bulan_dari_create option").prop("disabled", false).show();

            if (semester == 1) {
                $form.find("#bulan_sampai_create").val(6);
                $form.find("#bulan_dari_create option").each(function() {
                    var val = parseInt($(this).val());
                    if (val > 6) {
                        $(this).prop("disabled", true).hide();
                    }
                });
            } else if (semester == 2) {
                $form.find("#bulan_sampai_create").val(12);
                $form.find("#bulan_dari_create option").each(function() {
                    var val = parseInt($(this).val());
                    if (val <= 6 && !isNaN(val)) {
                        $(this).prop("disabled", true).hide();
                    }
                });
            }

            if (tahun == currentYear) {
                $form.find("#bulan_dari_create option").each(function() {
                    var val = parseInt($(this).val());
                    if (val < currentMonth && !isNaN(val)) {
                        $(this).prop("disabled", true).hide();
                    }
                });
            }
        }

        $form.find("#pilih_semester_create, #tahun_dari_create").on("change", checkBulan);

        $form.find(".flatpickr-date").flatpickr({
            dateFormat: "Y-m-d",
            allowInput: false
        });

        $form.find(".select2-create-cabang").select2({
            placeholder: "Pilih Cabang",
            allowClear: true,
            width: "100%"
        });

        function clearError($el) {
            const $wrap = $el.closest("div.relative");
            $el.removeClass("border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20");
            if ($el.hasClass("select2-hidden-accessible")) {
                $wrap.find(".select2-selection").removeClass("!border-rose-500 !ring-1 !ring-rose-500");
            }
            $wrap.find(".field-icon").removeClass("text-rose-500").addClass("text-slate-400");
            $wrap.parent().find(".field-error-msg").remove();
        }

        function setError($el, msg) {
            clearError($el);
            const $wrap = $el.closest("div.relative");
            $el.addClass("border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20");
            if ($el.hasClass("select2-hidden-accessible")) {
                $wrap.find(".select2-selection").addClass("!border-rose-500 !ring-1 !ring-rose-500");
            }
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

        $form.find("input, select, textarea").on("input change select2:select", function() {
            clearError($(this));
        });

        $form.on("submit", function(e) {
            let firstInvalid = null;
            const checks = [
                { selector: "#tanggal_create", msg: "Tanggal wajib diisi." },
                { selector: "#kode_cabang_create", msg: "Cabang wajib dipilih." },
                { selector: "#kode_program_create", msg: "Program wajib dipilih." },
                { selector: "#bulan_dari_create", msg: "Bulan awal wajib dipilih." },
                { selector: "#tahun_dari_create", msg: "Tahun awal wajib dipilih." },
                { selector: "#bulan_sampai_create", msg: "Bulan akhir wajib dipilih." },
                { selector: "#tahun_sampai_create", msg: "Tahun akhir wajib dipilih." }
            ];

            checks.forEach(function(item) {
                const $el = $form.find(item.selector);
                if ($el.length && (!$el.val() || $el.val().trim() === "")) {
                    setError($el, item.msg);
                    if (!firstInvalid) firstInvalid = $el;
                }
            });

            if (firstInvalid) {
                e.preventDefault();
                if (firstInvalid.hasClass("select2-hidden-accessible")) {
                    firstInvalid.select2("open");
                } else {
                    firstInvalid.focus();
                }
                return false;
            }

            const $btn = $form.find("#btnSimpanCreate2026");
            $btn.prop("disabled", true).addClass("opacity-75 cursor-not-allowed pointer-events-none");
            $btn.html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Menyimpan...</span>
            `);
        });
    });
</script>
