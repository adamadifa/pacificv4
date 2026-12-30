<form action="{{ route('programikatan2027.store') }}" method="POST" id="formCreateProgram2027" class="space-y-3">
    @csrf

    <div class="p-3 rounded-lg bg-blue-50/70 dark:bg-blue-950/30 border border-blue-200/80 dark:border-blue-900 text-[11px] text-slate-700 dark:text-slate-300">
        <div class="font-bold text-[#284c9a] dark:text-blue-400 mb-0.5">Skema Kategori 1 — Target Produk 2027</div>
        <div>Produk: <span class="font-semibold">BB, DEP, BP500, SP, SP500, P1000, PP500</span> • Baseline: Omzet 6 Bulan (Jul – Des 2026)</div>
    </div>

    <div>
        <label for="tanggal_create27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Tanggal Pengajuan <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
            </div>
            <input type="text" name="tanggal" id="tanggal_create27" value="{{ date('Y-m-d') }}" readonly placeholder="Pilih Tanggal"
                class="flatpickr-date w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
        </div>
    </div>

    @if (auth()->user()->hasRole($roles_access_all_cabang) || auth()->user()->hasRole('regional sales manager'))
        <div>
            <label for="kode_cabang_create27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Cabang <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                    <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                </div>
                <select name="kode_cabang" id="kode_cabang_create27"
                    class="select2-create27 w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200">
                    <option value="">Pilih Cabang</option>
                    @foreach ($cabang as $c)
                        <option value="{{ $c->kode_cabang }}">{{ textUpperCase($c->nama_cabang) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 items-start">
        <div>
            <label for="bulan_dari_create27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Dari Bulan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar-range" class="w-3.5 h-3.5"></i>
                </div>
                <select name="bulan_dari" id="bulan_dari_create27"
                    class="w-full h-[36px] pl-8 pr-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
                    @foreach ($list_bulan as $b)
                        <option value="{{ $b['kode_bulan'] }}" {{ $b['kode_bulan'] == '01' ? 'selected' : '' }}>{{ $b['nama_bulan'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label for="tahun_dari_create27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Tahun <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <select name="tahun_dari" id="tahun_dari_create27"
                    class="w-full h-[36px] pl-8 pr-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
                    <option value="2027" selected>2027</option>
                </select>
            </div>
        </div>
        <div>
            <label for="bulan_sampai_create27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Sampai Bulan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar-range" class="w-3.5 h-3.5"></i>
                </div>
                <select name="bulan_sampai" id="bulan_sampai_create27"
                    class="w-full h-[36px] pl-8 pr-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
                    @foreach ($list_bulan as $b)
                        <option value="{{ $b['kode_bulan'] }}" {{ $b['kode_bulan'] == '06' ? 'selected' : '' }}>{{ $b['nama_bulan'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label for="tahun_sampai_create27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Tahun <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <select name="tahun_sampai" id="tahun_sampai_create27"
                    class="w-full h-[36px] pl-8 pr-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
                    <option value="2027" selected>2027</option>
                </select>
            </div>
        </div>
    </div>

    <div>
        <label for="pilih_semester_create27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Semester <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                <i data-lucide="layers" class="w-3.5 h-3.5"></i>
            </div>
            <select name="pilih_semester" id="pilih_semester_create27"
                class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
                <option value="1" selected>Semester 1 (2027)</option>
                <option value="2">Semester 2 (2027)</option>
            </select>
        </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="closeModal2027()"
            class="h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 text-xs font-bold hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSubmitCreate2027"
            class="h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-xs transition cursor-pointer">
            <i data-lucide="save" class="w-3.5 h-3.5"></i>
            <span>Simpan & Tambah Peserta</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        if (window.flatpickr) {
            flatpickr('#formCreateProgram2027 .flatpickr-date', { dateFormat: 'Y-m-d', allowInput: false });
        }
        if ($.fn.select2) {
            $('#kode_cabang_create27').select2({ placeholder: 'Pilih Cabang', width: '100%' });
        }

        const $form = $('#formCreateProgram2027');
        function clearErr($el) {
            $el.removeClass('border-rose-500 ring-1 ring-rose-500');
            $el.closest('div.relative').find('.field-icon').removeClass('text-rose-500').addClass('text-slate-400');
            $el.closest('div.relative').parent().find('.field-error-msg').remove();
        }
        function setErr($el, msg) {
            clearErr($el);
            $el.addClass('border-rose-500 ring-1 ring-rose-500');
            $el.closest('div.relative').find('.field-icon').removeClass('text-slate-400').addClass('text-rose-500');
            $el.closest('div.relative').after(`<p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i><span>${msg}</span></p>`);
            if (window.lucide) lucide.createIcons();
        }

        $form.find('input, select').on('input change select2:select', function() {
            clearErr($(this));
        });

        $form.on('submit', function(e) {
            let hasError = false;
            let $firstErr = null;
            const $tgl = $form.find('#tanggal_create27');
            const $cabang = $form.find('#kode_cabang_create27');

            if (!$tgl.val().trim()) {
                setErr($tgl, 'Tanggal wajib diisi.');
                hasError = true; $firstErr = $firstErr || $tgl;
            }
            if ($cabang.length && !$cabang.val()) {
                setErr($cabang, 'Cabang wajib dipilih.');
                hasError = true; $firstErr = $firstErr || $cabang;
            }

            if (hasError) {
                e.preventDefault();
                if ($firstErr) $firstErr.focus();
                return false;
            }

            const $btn = $form.find('#btnSubmitCreate2027');
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none')
                .html('<svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg><span>Menyimpan...</span>');
        });
    });
</script>
