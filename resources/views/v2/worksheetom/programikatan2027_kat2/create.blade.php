<form action="{{ route('programikatan2027kat2.store') }}" method="POST" id="formCreateKat2" class="space-y-3">
    @csrf
    <div class="p-3 rounded-lg bg-blue-50/70 dark:bg-blue-950/30 border border-blue-200/80 dark:border-blue-800 text-[11px] text-slate-700 dark:text-slate-200 flex items-start gap-2">
        <i data-lucide="info" class="w-4 h-4 text-[#284c9a] shrink-0 mt-0.5"></i>
        <div>
            <strong>Program Ikatan 2027 Kategori 2 ({{ $kode_program_default }})</strong><br>
            Produk: <strong>BR20, BR500, SC, SP8, CO2</strong> • Baseline otomatis dari Qty Jul–Des 2026.
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Tanggal Pengajuan <span class="text-rose-500">*</span></label>
            <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required
                class="w-full h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Semester <span class="text-rose-500">*</span></label>
            <select name="pilih_semester" required
                class="w-full h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                <option value="1" selected>Semester 1 (Jan – Jul 2027)</option>
                <option value="2">Semester 2</option>
            </select>
        </div>
    </div>

    @if (auth()->user()->hasRole($roles_access_all_cabang) || auth()->user()->hasRole('regional sales manager'))
        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Cabang <span class="text-rose-500">*</span></label>
            <select name="kode_cabang" required
                class="w-full h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                <option value="">Pilih Cabang</option>
                @foreach ($cabang as $c)
                    <option value="{{ $c->kode_cabang }}">{{ textUpperCase($c->nama_cabang) }}</option>
                @endforeach
            </select>
        </div>
    @endif

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
        <div>
            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Dari Bulan</label>
            <select name="bulan_dari" required class="w-full h-[36px] px-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                @foreach ($list_bulan as $b)
                    <option value="{{ $b['kode_bulan'] }}" {{ $b['kode_bulan'] == '01' ? 'selected' : '' }}>{{ $b['nama_bulan'] }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Dari Tahun</label>
            <select name="tahun_dari" required class="w-full h-[36px] px-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                <option value="2027" selected>2027</option>
                <option value="2026">2026</option>
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Sampai Bulan</label>
            <select name="bulan_sampai" required class="w-full h-[36px] px-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                @foreach ($list_bulan as $b)
                    <option value="{{ $b['kode_bulan'] }}" {{ $b['kode_bulan'] == '07' ? 'selected' : '' }}>{{ $b['nama_bulan'] }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Sampai Tahun</label>
            <select name="tahun_sampai" required class="w-full h-[36px] px-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                <option value="2027" selected>2027</option>
                <option value="2026">2026</option>
            </select>
        </div>
    </div>

    <div class="pt-2 flex justify-end gap-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="closeModalKat2()"
            class="h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-600 hover:bg-slate-100 transition cursor-pointer">
            Batal
        </button>
        <button type="submit"
            class="h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-xs transition cursor-pointer">
            <i data-lucide="save" class="w-3.5 h-3.5"></i>
            <span>Buat & Daftar Peserta</span>
        </button>
    </div>
</form>
