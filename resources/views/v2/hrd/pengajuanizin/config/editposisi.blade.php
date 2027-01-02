<form action="{{ route('pengajuanizin.updateposisi', [$jenis, Crypt::encrypt($kode)]) }}" method="POST" id="formEditPosisiIzin" class="space-y-3">
    @csrf
    @method('PUT')

    <div class="rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 p-3 text-xs space-y-1">
        <div class="flex items-center justify-between">
            <span class="text-slate-400">Jenis / Kode</span>
            <span class="font-bold font-mono-num text-[#284c9a] dark:text-blue-400">{{ $label }} • {{ $kode }}</span>
        </div>
        <div class="flex items-center justify-between">
            <span class="text-slate-400">Karyawan</span>
            <span class="font-bold text-slate-800 dark:text-slate-100">{{ $izin->nik }} — {{ $izin->nama_karyawan }}</span>
        </div>
        <div class="flex items-center justify-between">
            <span class="text-slate-400">Posisi Saat Ini</span>
            <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 text-[10px] font-bold uppercase">{{ $izin->posisi_ajuan ?: 'LEGACY' }}</span>
        </div>
    </div>

    @if (!empty($flow))
        <div class="p-2.5 rounded-lg bg-blue-50/60 dark:bg-blue-950/30 border border-blue-200/80 dark:border-blue-900">
            <div class="text-[10px] font-bold uppercase text-[#284c9a] dark:text-blue-400 mb-1.5">Alur Approval Terkonfigurasi (Klik Cepat)</div>
            <div class="flex flex-wrap items-center gap-1.5">
                @foreach ($flow as $idx => $r)
                    <button type="button" onclick="$('#posisi_ajuan_izin_edit').val('{{ $r }}')"
                        class="px-2 py-1 rounded-md text-[10px] font-bold uppercase border transition cursor-pointer {{ $izin->posisi_ajuan === $r ? 'bg-[#284c9a] text-white border-[#284c9a]' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700 hover:border-[#284c9a]' }}">
                        {{ $idx + 1 }}. {{ $r }}
                    </button>
                    @if (!$loop->last)
                        <i data-lucide="arrow-right" class="w-3 h-3 text-slate-400"></i>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

    <div>
        <label for="posisi_ajuan_izin_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Pindahkan Posisi Ajuan Ke Role <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                <i data-lucide="git-commit-horizontal" class="w-3.5 h-3.5"></i>
            </div>
            <select name="posisi_ajuan" id="posisi_ajuan_izin_edit" required
                class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
                @foreach ($roles as $role)
                    <option value="{{ $role->name }}" {{ $izin->posisi_ajuan === $role->name ? 'selected' : '' }}>
                        {{ strtoupper($role->name) }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="closeModalEditPosisiIzin()"
            class="h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 text-xs font-bold hover:bg-slate-100 transition cursor-pointer">
            Batal
        </button>
        <button type="submit"
            class="h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-xs transition cursor-pointer">
            <i data-lucide="arrow-right-left" class="w-3.5 h-3.5"></i>
            <span>Pindahkan Posisi</span>
        </button>
    </div>
</form>
