@extends('layouts.app')
@section('titlepage', 'Edit Config Approval Pengajuan Izin')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-[#284c9a] transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('izinabsen.index') }}" class="text-slate-400 hover:text-[#284c9a] transition-colors">Pengajuan Izin</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('pengajuanizinconfig.index') }}" class="text-slate-400 hover:text-[#284c9a] transition-colors">Config Approval</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-[#284c9a] dark:text-blue-400 font-bold">Edit Config</span>
    </div>
@endsection

@section('content')
<form action="{{ route('pengajuanizinconfig.update', $config->id) }}" method="POST" id="formConfigIzinEdit">
    @csrf
    @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        <div class="lg:col-span-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-4 shadow-2xs space-y-3">
            <div class="flex items-center gap-2 pb-2 mb-2.5 border-b border-slate-200/80 dark:border-slate-800">
                <i data-lucide="target" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-xs font-bold text-slate-800 dark:text-slate-100">Target Karyawan</h3>
            </div>

            <div>
                <label for="kode_dept_iz_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Departemen</label>
                <div class="relative select2-icon-wrapper">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-20 text-slate-400">
                        <i data-lucide="briefcase" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="kode_dept" id="kode_dept_iz_edit" class="select2IzinConfigEdit w-full" data-placeholder="ALL DEPARTEMEN">
                        <option value="">ALL DEPARTEMEN</option>
                        @foreach ($departemen as $d)
                            <option value="{{ $d->kode_dept }}" {{ $config->kode_dept == $d->kode_dept ? 'selected' : '' }}>{{ $d->nama_dept }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="kode_cabang_iz_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Cabang</label>
                <div class="relative select2-icon-wrapper">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-20 text-slate-400">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="kode_cabang" id="kode_cabang_iz_edit" class="select2IzinConfigEdit w-full" data-placeholder="ALL CABANG">
                        <option value="">ALL CABANG</option>
                        @foreach ($cabang as $d)
                            <option value="{{ $d->kode_cabang }}" {{ $config->kode_cabang == $d->kode_cabang ? 'selected' : '' }}>{{ $d->nama_cabang }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="kategori_jabatan_iz_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Kategori Jabatan</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="kategori_jabatan" id="kategori_jabatan_iz_edit" class="w-full h-[36px] pl-8 pr-3 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs font-semibold text-slate-800 dark:text-slate-100 focus:outline-none focus:border-[#284c9a]">
                        <option value="">ALL KATEGORI</option>
                        <option value="MJ" {{ $config->kategori_jabatan == 'MJ' ? 'selected' : '' }}>MANAJEMEN</option>
                        <option value="NM" {{ $config->kategori_jabatan == 'NM' ? 'selected' : '' }}>NON MANAJEMEN</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="kode_jabatan_iz_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Jabatan Spesifik</label>
                <div class="relative select2-icon-wrapper">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-20 text-slate-400">
                        <i data-lucide="award" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="kode_jabatan" id="kode_jabatan_iz_edit" class="select2IzinConfigEdit w-full" data-placeholder="ALL JABATAN">
                        <option value="">ALL JABATAN</option>
                        @foreach ($jabatan as $d)
                            <option value="{{ $d->kode_jabatan }}" {{ $config->kode_jabatan == $d->kode_jabatan ? 'selected' : '' }}>{{ $d->nama_jabatan }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="lg:col-span-8 rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
            <div class="p-4 space-y-3">
                <div class="flex items-center justify-between pb-2 mb-2.5 border-b border-slate-200/80 dark:border-slate-800">
                    <div class="flex items-center gap-2">
                        <i data-lucide="git-merge" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                        <h3 class="text-xs font-bold text-slate-800 dark:text-slate-100">Alur Persetujuan (Berlaku Untuk Semua Jenis Izin)</h3>
                    </div>
                    <span id="step-count-iz-edit" class="px-2 py-0.5 rounded-md bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 text-[11px] font-bold font-mono-num">{{ count($config->roles) }} Steps</span>
                </div>

                <div class="flex flex-col sm:flex-row gap-2 p-3 rounded-xl bg-slate-50 dark:bg-slate-800/40 border border-slate-200/80 dark:border-slate-800">
                    <div class="flex-1 relative select2-icon-wrapper">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-20 text-slate-400">
                            <i data-lucide="shield" class="w-3.5 h-3.5"></i>
                        </div>
                        <select id="role-selector-iz-edit" class="select2IzinConfigEdit w-full" data-placeholder="Pilih Role Pemberi Persetujuan">
                            <option value="">Pilih Role...</option>
                            @foreach ($roles as $d)
                                <option value="{{ $d->name }}">{{ textUpperCase($d->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="button" id="btn-add-role-iz-edit" class="h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold flex items-center justify-center gap-1.5 transition shrink-0 cursor-pointer">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Tambah Ke Alur</span>
                    </button>
                </div>

                <ul id="sortable-roles-iz-edit" class="space-y-2">
                    @foreach ($config->roles as $idx => $role)
                        <li class="role-item list-none" data-role="{{ $role }}">
                            <div class="flex items-center gap-3 p-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg hover:border-[#284c9a] transition">
                                <i data-lucide="grip-vertical" class="w-4 h-4 text-slate-400 drag-handle cursor-move"></i>
                                <div class="w-7 h-7 rounded-lg bg-[#284c9a] text-white text-xs font-bold flex items-center justify-center shrink-0">
                                    <span class="step-num-text">{{ $idx + 1 }}</span>
                                </div>
                                <div class="flex-1 text-xs font-bold text-slate-800 dark:text-slate-100">
                                    {{ strtoupper($role) }}
                                    <input type="hidden" name="roles[]" value="{{ $role }}">
                                </div>
                                <button type="button" class="btn-remove-role w-7 h-7 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white flex items-center justify-center transition cursor-pointer">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="px-4 py-3 bg-slate-50 dark:bg-slate-800/40 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-2">
                <a href="{{ route('pengajuanizinconfig.index') }}" class="h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 flex items-center transition">Batal</a>
                <button type="submit" class="h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold flex items-center gap-1.5 transition cursor-pointer">
                    <i data-lucide="save" class="w-3.5 h-3.5"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('myscript')
<script src="{{ asset('assets/vendor/libs/jquery-ui/jquery-ui.min.js') }}?v=1.0.1"></script>
<script>
    $(function() {
        $('.select2IzinConfigEdit').each(function() {
            $(this).select2({ placeholder: $(this).data('placeholder') || 'Pilih...', allowClear: true });
        });

        if (typeof $.fn.sortable === 'function') {
            $("#sortable-roles-iz-edit").sortable({ handle: ".drag-handle", update: updateStepNumbers });
        }

        function updateStepNumbers() {
            let count = 0;
            $(".role-item").each(function(index) {
                $(this).find(".step-num-text").text(index + 1);
                count++;
            });
            $("#step-count-iz-edit").text(count + " Steps");
        }

        $("#btn-add-role-iz-edit").click(function() {
            const role = $("#role-selector-iz-edit").val();
            if (!role) return;
            if ($(`.role-item[data-role="${role}"]`).length) {
                toastr.warning("Role '" + role.toUpperCase() + "' sudah ada dalam alur ini.");
                return;
            }
            $("#sortable-roles-iz-edit").append(`
                <li class="role-item list-none" data-role="${role}">
                    <div class="flex items-center gap-3 p-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg hover:border-[#284c9a] transition">
                        <i data-lucide="grip-vertical" class="w-4 h-4 text-slate-400 drag-handle cursor-move"></i>
                        <div class="w-7 h-7 rounded-lg bg-[#284c9a] text-white text-xs font-bold flex items-center justify-center shrink-0">
                            <span class="step-num-text">0</span>
                        </div>
                        <div class="flex-1 text-xs font-bold text-slate-800 dark:text-slate-100">
                            ${role.toUpperCase()}
                            <input type="hidden" name="roles[]" value="${role}">
                        </div>
                        <button type="button" class="btn-remove-role w-7 h-7 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white flex items-center justify-center transition cursor-pointer">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                </li>
            `);
            $("#role-selector-iz-edit").val('').trigger('change');
            updateStepNumbers();
            if (window.lucide) lucide.createIcons();
        });

        $(document).on('click', '.btn-remove-role', function() {
            $(this).closest('li').remove();
            updateStepNumbers();
        });
    });
</script>
@endpush
