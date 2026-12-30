<form action="{{ route('pencairanprogramikatan2027.store') }}" method="POST" id="formCreatePencairan2027" class="space-y-3">
    @csrf

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
        <div>
            <label for="tanggal_pc27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Tanggal Pencairan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="tanggal" id="tanggal_pc27" value="{{ date('Y-m-d') }}" readonly
                    class="flatpickr-date w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
            </div>
        </div>
        @if (auth()->user()->hasRole($roles_access_all_cabang) || auth()->user()->hasRole('regional sales manager'))
            <div>
                <label for="kode_cabang_pc27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                    Cabang <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                        <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="kode_cabang" id="kode_cabang_pc27"
                        class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                        <option value="">Pilih Cabang</option>
                        @foreach ($cabang as $c)
                            <option value="{{ $c->kode_cabang }}">{{ textUpperCase($c->nama_cabang) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
        <div>
            <label for="semester_pc27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Semester <span class="text-rose-500">*</span>
            </label>
            <select name="semester" id="semester_pc27"
                class="w-full h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                <option value="1" selected>Semester 1</option>
                <option value="2">Semester 2</option>
            </select>
        </div>
        <div>
            <label for="tahun_pc27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Tahun <span class="text-rose-500">*</span>
            </label>
            <select name="tahun" id="tahun_pc27"
                class="w-full h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-mono-num">
                <option value="2027" selected>2027</option>
            </select>
        </div>
    </div>

    <div>
        <label for="keterangan_pc27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Keterangan <span class="text-rose-500">*</span>
        </label>
        <input type="text" name="keterangan" id="keterangan_pc27" placeholder="Contoh: Pencairan Program Ikatan 2027 Semester 1"
            class="w-full h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
    </div>

    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="closeModalPencairan2027()"
            class="h-[36px] px-4 rounded-lg border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-100 transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSubmitCreatePc2027"
            class="h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-xs transition cursor-pointer">
            <i data-lucide="save" class="w-3.5 h-3.5"></i>
            <span>Simpan & Pilih Peserta</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        if (window.flatpickr) {
            flatpickr('#formCreatePencairan2027 .flatpickr-date', { dateFormat: 'Y-m-d', allowInput: false });
        }
        if ($.fn.select2 && $('#kode_cabang_pc27').length) {
            $('#kode_cabang_pc27').select2({ placeholder: 'Pilih Cabang', width: '100%' });
        }
    });
</script>
