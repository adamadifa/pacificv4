@extends('layouts.app')
@section('titlepage', 'Dashboard')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <span class="text-slate-400">Home</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Dashboard</span>
    </div>
@endsection

@section('content')
<div class="space-y-3 pb-6">

    <!-- WELCOME SLIM BAR -->
    @include('dashboard.welcome')

    <!-- DASHBOARD SUB-NAVIGATION BAR -->
    @include('layouts.navigation_dashboard')

    <!-- STATISTIC CARDS STRIP 2x2 (SOLID PACIFIC NAVY V2 MOBILE) -->
    <div class="rounded-xl overflow-hidden shadow-xs bg-[#284c9a] text-white relative">
        <div class="absolute inset-0 bg-radial from-white/[0.04] to-transparent pointer-events-none"></div>

        <div class="grid grid-cols-2 divide-x divide-y divide-white/15 relative z-10">
            <!-- 1. Ajuan Limit Kredit -->
            <a href="{{ route('ajuanlimit.index', ['posisi_ajuan' => $level_user, 'status' => 0]) }}"
               class="group relative overflow-hidden p-3.5 flex flex-col justify-between min-h-[104px] hover:bg-white/[0.05] transition">
                <div class="absolute -right-1 -bottom-1 text-white/[0.08] pointer-events-none">
                    <i data-lucide="credit-card" class="w-12 h-12 stroke-[1.2]"></i>
                </div>
                <div class="flex items-center justify-between">
                    <div class="w-8 h-8 rounded-lg bg-white/15 border border-white/20 flex items-center justify-center">
                        <i data-lucide="credit-card" class="w-4 h-4 text-white"></i>
                    </div>
                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 text-white/50"></i>
                </div>
                <div class="mt-2">
                    <div class="text-xl font-black font-mono-num leading-none text-white">{{ $notifikasi_limitkredit ?? 0 }}</div>
                    <p class="text-[11px] font-bold text-white/85 mt-1 leading-tight">Ajuan Limit Kredit</p>
                </div>
            </a>

            <!-- 2. Ajuan Faktur Kredit -->
            <a href="{{ route('ajuanfaktur.index', ['posisi_ajuan' => $level_user, 'status' => 0]) }}"
               class="group relative overflow-hidden p-3.5 flex flex-col justify-between min-h-[104px] hover:bg-white/[0.05] transition">
                <div class="absolute -right-1 -bottom-1 text-white/[0.08] pointer-events-none">
                    <i data-lucide="file-text" class="w-12 h-12 stroke-[1.2]"></i>
                </div>
                <div class="flex items-center justify-between">
                    <div class="w-8 h-8 rounded-lg bg-amber-400/20 border border-amber-400/30 flex items-center justify-center">
                        <i data-lucide="file-text" class="w-4 h-4 text-amber-300"></i>
                    </div>
                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 text-white/50"></i>
                </div>
                <div class="mt-2">
                    <div class="text-xl font-black font-mono-num leading-none text-amber-300">{{ $notifikasi_ajuanfaktur ?? 0 }}</div>
                    <p class="text-[11px] font-bold text-white/85 mt-1 leading-tight">Ajuan Faktur Kredit</p>
                </div>
            </a>

            <!-- 3. Penilaian Karyawan -->
            <a href="{{ route('penilaiankaryawan.index', ['posisi_ajuan' => $level_user, 'status' => 'pending']) }}"
               class="group relative overflow-hidden p-3.5 flex flex-col justify-between min-h-[104px] hover:bg-white/[0.05] transition">
                <div class="absolute -right-1 -bottom-1 text-white/[0.08] pointer-events-none">
                    <i data-lucide="users" class="w-12 h-12 stroke-[1.2]"></i>
                </div>
                <div class="flex items-center justify-between">
                    <div class="w-8 h-8 rounded-lg bg-sky-400/20 border border-sky-400/30 flex items-center justify-center">
                        <i data-lucide="users" class="w-4 h-4 text-sky-300"></i>
                    </div>
                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 text-white/50"></i>
                </div>
                <div class="mt-2">
                    <div class="text-xl font-black font-mono-num leading-none text-sky-300">{{ $notifikasi_penilaiankaryawan ?? 0 }}</div>
                    <p class="text-[11px] font-bold text-white/85 mt-1 leading-tight">Penilaian Karyawan</p>
                </div>
            </a>

            <!-- 4. Ajuan Target Marketing -->
            <div class="relative overflow-hidden p-3.5 flex flex-col justify-between min-h-[104px]">
                <div class="absolute -right-1 -bottom-1 text-white/[0.08] pointer-events-none">
                    <i data-lucide="target" class="w-12 h-12 stroke-[1.2]"></i>
                </div>
                <div class="flex items-center justify-between">
                    <div class="w-8 h-8 rounded-lg bg-emerald-400/20 border border-emerald-400/30 flex items-center justify-center">
                        <i data-lucide="target" class="w-4 h-4 text-emerald-300"></i>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-xl font-black font-mono-num leading-none text-emerald-300">{{ $notifikasi_target ?? 0 }}</div>
                    <p class="text-[11px] font-bold text-white/85 mt-1 leading-tight">Ajuan Target Marketing</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CARD 1: REKAP PENJUALAN -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs p-3 sm:p-3.5">
        <div class="flex items-center gap-2 pb-2 mb-2.5 border-b border-slate-200/80 dark:border-slate-800">
            <i data-lucide="bar-chart-3" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
            <h4 class="text-xs font-bold text-slate-700 dark:text-slate-200">Rekap Penjualan</h4>
        </div>

        <form action="#" id="formRekappenjualan" class="space-y-2.5">
            @hasanyrole($roles_show_cabang)
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                        <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="kode_cabang_rekappenjualan" id="kode_cabang_rekappenjualan" class="select2Kodecabangrekappenjualan w-full">
                        <option value="">Semua Cabang</option>
                        @foreach ($cabang as $d)
                            <option value="{{ $d->kode_cabang }}">{{ textUpperCase($d->nama_cabang) }}</option>
                        @endforeach
                    </select>
                </div>
            @endhasanyrole

            <div class="grid grid-cols-2 gap-2">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="bulan" id="bulan_rekappenjualan"
                        class="w-full h-[36px] pl-8 pr-2 bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-lg text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
                        <option value="">Bulan</option>
                        @foreach ($list_bulan as $d)
                            <option value="{{ $d['kode_bulan'] }}" {{ date('m') == $d['kode_bulan'] ? 'selected' : '' }}>{{ $d['nama_bulan'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="calendar-days" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="tahun" id="tahun_rekappenjualan"
                        class="w-full h-[36px] pl-8 pr-2 bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-lg text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
                        <option value="">Tahun</option>
                        @for ($t = $start_year; $t <= date('Y'); $t++)
                            <option value="{{ $t }}" {{ date('Y') == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <button type="submit" class="w-full h-[36px] rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold flex items-center justify-center gap-1.5 transition">
                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                <span>Tampilkan</span>
            </button>
        </form>
    </div>

    <!-- CARD 2: ANALISA UMUR PIUTANG (AUP) -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs p-3 sm:p-3.5">
        <div class="flex items-center gap-2 pb-2 mb-2.5 border-b border-slate-200/80 dark:border-slate-800">
            <i data-lucide="clock-alert" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
            <h4 class="text-xs font-bold text-slate-700 dark:text-slate-200">Analisa Umur Piutang</h4>
        </div>

        <form action="#" id="formAup" class="space-y-2.5">
            @hasanyrole($roles_show_cabang)
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                        <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="kode_cabang_aup" id="kode_cabang_aup" class="select2KodecabangAup w-full">
                        <option value="">Semua Cabang</option>
                        @foreach ($cabang as $d)
                            <option value="{{ $d->kode_cabang }}">{{ textUpperCase($d->nama_cabang) }}</option>
                        @endforeach
                    </select>
                </div>
            @endhasanyrole

            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="tanggal" id="tanggal_aup" value="{{ date('Y-m-d') }}" placeholder="Pilih Tanggal" readonly
                    class="flatpickr-date w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
            </div>

            <button type="submit" class="w-full h-[36px] rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold flex items-center justify-center gap-1.5 transition">
                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                <span>Tampilkan</span>
            </button>
        </form>
    </div>

    <!-- CARD 3: REKAP KENDARAAN -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs p-3 sm:p-3.5">
        <div class="flex items-center gap-2 pb-2 mb-2.5 border-b border-slate-200/80 dark:border-slate-800">
            <i data-lucide="truck" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
            <h4 class="text-xs font-bold text-slate-700 dark:text-slate-200">Rekap Kendaraan</h4>
        </div>

        <form action="#" id="formRekapkendaraan" class="space-y-2.5">
            @hasanyrole($roles_show_cabang)
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                        <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="kode_cabang_rekapkendaraan" id="kode_cabang_rekapkendaraan" class="select2Kodecabangrekapkendaraan w-full">
                        <option value="">Semua Cabang</option>
                        @foreach ($cabang as $d)
                            <option value="{{ $d->kode_cabang }}">{{ textUpperCase($d->nama_cabang) }}</option>
                        @endforeach
                    </select>
                </div>
            @endhasanyrole

            <div class="grid grid-cols-2 gap-2">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="bulan" id="bulan_kendaraan"
                        class="w-full h-[36px] pl-8 pr-2 bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-lg text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
                        <option value="">Bulan</option>
                        @foreach ($list_bulan as $d)
                            <option value="{{ $d['kode_bulan'] }}" {{ date('m') == $d['kode_bulan'] ? 'selected' : '' }}>{{ $d['nama_bulan'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="calendar-days" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="tahun" id="tahun_kendaraan"
                        class="w-full h-[36px] pl-8 pr-2 bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-lg text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
                        <option value="">Tahun</option>
                        @for ($t = $start_year; $t <= date('Y'); $t++)
                            <option value="{{ $t }}" {{ date('Y') == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <button type="submit" class="w-full h-[36px] rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold flex items-center justify-center gap-1.5 transition">
                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                <span>Tampilkan</span>
            </button>
        </form>
    </div>

</div>

<x-modal-form id="modal" show="loadmodal" title="" />
@endsection

@push('myscript')
<script>
    $(function() {
        if (typeof lucide !== 'undefined') lucide.createIcons();

        if (typeof flatpickr !== 'undefined') {
            flatpickr(".flatpickr-date", {
                dateFormat: "Y-m-d",
                allowInput: false
            });
        }

        $('.select2Kodecabangrekappenjualan, .select2KodecabangAup, .select2Kodecabangrekapkendaraan').each(function() {
            $(this).select2({
                placeholder: 'Semua Cabang',
                allowClear: true
            });
        });

        function loading() {
            $("#loadmodal").html(`
                <div class="flex items-center justify-center py-10 text-xs text-slate-400 gap-2">
                    <svg class="animate-spin h-4 w-4 text-[#284c9a]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span>Memuat data...</span>
                </div>
            `);
        }

        $('#formRekappenjualan').on('submit', function(e) {
            e.preventDefault();
            const kode_cabang = $(this).find('#kode_cabang_rekappenjualan').val();
            const bulan = $(this).find('#bulan_rekappenjualan').val();
            const tahun = $(this).find('#tahun_rekappenjualan').val();
            if (!bulan || !tahun) return;

            $("#modal").modal("show");
            $("#modal").find(".modal-title").text('Rekap Penjualan');
            loading();
            $.post("{{ route('dashboard.rekappenjualan') }}", {
                _token: "{{ csrf_token() }}",
                bulan: bulan,
                tahun: tahun,
                kode_cabang: kode_cabang
            }, function(res) {
                $("#loadmodal").html(res);
            });
        });

        $('#formAup').on('submit', function(e) {
            e.preventDefault();
            const kode_cabang = $(this).find('#kode_cabang_aup').val();
            const tanggal = $(this).find('#tanggal_aup').val();
            if (!tanggal) return;

            $("#modal").modal("show");
            $("#modal").find(".modal-title").text('Analisa Umur Piutang');
            loading();
            $.post("{{ route('dashboard.rekapaup') }}", {
                _token: "{{ csrf_token() }}",
                tanggal: tanggal,
                kode_cabang: kode_cabang
            }, function(res) {
                $("#loadmodal").html(res);
            });
        });

        $('#formRekapkendaraan').on('submit', function(e) {
            e.preventDefault();
            const kode_cabang = $(this).find('#kode_cabang_rekapkendaraan').val();
            const bulan = $(this).find('#bulan_kendaraan').val();
            const tahun = $(this).find('#tahun_kendaraan').val();
            if (!bulan || !tahun) return;

            $("#modal").modal("show");
            $("#modal").find(".modal-title").text('Rekap Kendaraan');
            loading();
            $.post("{{ route('dashboard.rekapkendaraan') }}", {
                _token: "{{ csrf_token() }}",
                bulan: bulan,
                tahun: tahun,
                kode_cabang: kode_cabang
            }, function(res) {
                $("#loadmodal").html(res);
            });
        });
    });
</script>
@endpush
