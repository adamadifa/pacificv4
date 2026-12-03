@extends('layouts.app')
@section('titlepage', 'Monitoring Program Ikatan 2026')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('programikatan2026.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Program Ikatan 2026</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Monitoring</span>
    </div>
@endsection

@section('content')
<div class="space-y-4">
    <!-- Top Navigation Tabs (2026 Module) -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-2 shadow-2xs space-y-2">
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 scrollbar-none">
            @can('programikatan2026.index')
                @php $total_ikatan_2026 = ($notifikasi_ajuanprogramikatan ?? 0) + ($notifikasi_pencairanprogramikatan ?? 0); @endphp
                <a href="{{ route('programikatan2026.index') }}"
                   class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['programikatan2026', 'programikatan2026/*']) ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                    <span>Program Marketing 2026</span>
                    @if ($total_ikatan_2026 > 0)
                        <span class="px-1.5 py-0.2 rounded-full bg-rose-500 text-white text-[10px] font-mono-num">{{ $total_ikatan_2026 }}</span>
                    @endif
                </a>
            @endcan
            @can('ajuankumulatif.index')
                @php $total_kumulatif = ($notifikasi_ajuanprogramkumulatif ?? 0) + ($notifikasi_pencairanprogramkumulatif ?? 0); @endphp
                <a href="{{ route('ajuankumulatif.index') }}"
                   class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['ajuankumulatif', 'ajuankumulatif/*', 'pencairanprogram', 'pencairanprogram/*']) ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                    <span>Program Kumulatif</span>
                    @if ($total_kumulatif > 0)
                        <span class="px-1.5 py-0.2 rounded-full bg-rose-500 text-white text-[10px] font-mono-num">{{ $total_kumulatif }}</span>
                    @endif
                </a>
            @endcan
            @can('monitoringprogram.index')
                <a href="{{ route('monitoringprogram.saldosimpanan') }}"
                   class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['monitoringprogram/saldosimpanan', 'monitoringprogram/pencairansimpanan']) ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="piggy-bank" class="w-3.5 h-3.5"></i>
                    <span>Simpanan</span>
                </a>
                <a href="{{ route('monitoringprogram.saldovoucher') }}"
                   class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['monitoringprogram/saldovoucher']) ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="ticket" class="w-3.5 h-3.5"></i>
                    <span>Voucher</span>
                </a>
            @endcan
        </div>

        @if (auth()->user()->hasAnyPermission(['programikatan2026.index']))
            <div class="flex items-center gap-1.5 overflow-x-auto pt-2 border-t border-slate-100 dark:border-slate-800 scrollbar-none">
                @can('programikatan2026.index')
                    <a href="{{ route('programikatan2026.index') }}"
                       class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['programikatan2026', 'programikatan2026/*']) && !request()->is('programikatan2026/monitoring') ? 'bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 border border-blue-200 dark:border-blue-800' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        <i data-lucide="clipboard-list" class="w-3.5 h-3.5"></i>
                        <span>Ajuan Program Marketing 2026</span>
                        @if (($notifikasi_ajuanprogramikatan ?? 0) > 0)
                            <span class="px-1.5 py-0.2 rounded-full bg-rose-500 text-white text-[10px] font-mono-num">{{ $notifikasi_ajuanprogramikatan }}</span>
                        @endif
                    </a>
                @endcan
                @can('programikatan2026.monitoring')
                    <a href="{{ route('programikatan2026.monitoring') }}"
                       class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['programikatan2026/monitoring']) ? 'bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 border border-blue-200 dark:border-blue-800' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        <i data-lucide="bar-chart-3" class="w-3.5 h-3.5"></i>
                        <span>Monitoring Program Marketing 2026</span>
                    </a>
                @endcan
                @can('programikatan2026.index')
                    <a href="{{ route('pencairanprogramikatan2026.index') }}"
                       class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['pencairanprogramikatan2026', 'pencairanprogramikatan2026/*']) ? 'bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 border border-blue-200 dark:border-blue-800' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        <i data-lucide="coins" class="w-3.5 h-3.5"></i>
                        <span>Pencairan Program Marketing 2026</span>
                        @if (($notifikasi_pencairanprogramikatan ?? 0) > 0)
                            <span class="px-1.5 py-0.2 rounded-full bg-rose-500 text-white text-[10px] font-mono-num">{{ $notifikasi_pencairanprogramikatan }}</span>
                        @endif
                    </a>
                @endcan
            </div>
        @endif
    </div>

    <!-- Filter Card -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-2.5 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-[#284c9a]/10 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center shrink-0">
                    <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                </div>
                <div>
                    <h1 class="text-sm font-extrabold text-slate-800 dark:text-slate-100 leading-tight">Monitoring Realisasi Program 2026</h1>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Pantau pencapaian target, rata-rata, dan estimasi reward pelanggan.</p>
                </div>
            </div>

            <!-- View Toggle -->
            <div class="inline-flex rounded-lg border border-slate-200 dark:border-slate-700 p-0.5 bg-slate-50 dark:bg-slate-800 shrink-0 self-start sm:self-auto">
                <button type="button" id="btn-card-view"
                    class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-md text-xs font-bold transition cursor-pointer">
                    <i data-lucide="layout-grid" class="w-3.5 h-3.5"></i>
                    <span>Card</span>
                </button>
                <button type="button" id="btn-table-view"
                    class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-md text-xs font-bold transition cursor-pointer">
                    <i data-lucide="table" class="w-3.5 h-3.5"></i>
                    <span>Table</span>
                </button>
            </div>
        </div>

        <!-- Filter Form (No-Label Standard V2) -->
        <form action="{{ route('programikatan2026.monitoring') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2">
            @hasanyrole($roles_access_all_cabang)
                <div class="lg:col-span-3 relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                        <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="kode_cabang" id="kode_cabang_search" class="select2-filter-cabang w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200">
                        <option value="">Semua Cabang</option>
                        @foreach ($cabang as $d)
                            <option value="{{ $d->kode_cabang }}" {{ Request('kode_cabang') == $d->kode_cabang ? 'selected' : '' }}>
                                {{ textUpperCase($d->nama_cabang) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endhasanyrole

            <div class="{{ auth()->user()->hasAnyRole($roles_access_all_cabang) ? 'lg:col-span-3' : 'lg:col-span-4' }} relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                    <i data-lucide="tag" class="w-3.5 h-3.5"></i>
                </div>
                <select name="kode_program" id="kode_program_search" class="select2-filter-program w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200">
                    <option value="">Semua Program</option>
                    @foreach ($programikatan as $p)
                        <option value="{{ $p->kode_program }}" {{ Request('kode_program') == $p->kode_program ? 'selected' : '' }}>
                            {{ strtoupper($p->nama_program) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="{{ auth()->user()->hasAnyRole($roles_access_all_cabang) ? 'lg:col-span-2' : 'lg:col-span-3' }} relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="user" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="nama_pelanggan" id="nama_pelanggan_search" value="{{ Request('nama_pelanggan') }}" placeholder="Nama Pelanggan"
                    class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
            </div>

            <div class="lg:col-span-2 relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="dari" id="dari_search" value="{{ Request('dari') }}" readonly placeholder="Dari Tanggal"
                    class="flatpickr-date w-full h-[36px] pl-8 pr-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 cursor-pointer">
            </div>

            <div class="lg:col-span-2 flex items-center gap-1.5">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="text" name="sampai" id="sampai_search" value="{{ Request('sampai') }}" readonly placeholder="Sampai"
                        class="flatpickr-date w-full h-[36px] pl-8 pr-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 cursor-pointer">
                </div>
                <button type="submit" title="Cari Data"
                    class="inline-flex items-center justify-center h-[36px] px-3 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer shrink-0">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                </button>
                <button type="submit" name="export" value="true" title="Cetak Excel"
                    class="inline-flex items-center justify-center h-[36px] px-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition cursor-pointer shrink-0">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- CARD VIEW CONTAINER -->
    <div id="card-view-container" class="space-y-2.5">
        @forelse ($monitoring_data as $d)
            @php
                $total_target = $d->total_target ?? 0;
                $avg_target = $d->avg_target ?? 0;
                $persentase = $total_target > 0 ? ($d->realisasi / $total_target) * 100 : 0;

                if ($d->realisasi >= $total_target) {
                    $cardBg = 'bg-emerald-600 text-white';
                    $badgeText = 'Target Achieved';
                    $badgeClass = 'bg-white text-emerald-700';
                    $barBg = 'bg-amber-300';
                } elseif ($d->realisasi >= $avg_target) {
                    $cardBg = 'bg-[#284c9a] text-white';
                    $badgeText = 'Avg Achieved';
                    $badgeClass = 'bg-white text-[#284c9a]';
                    $barBg = 'bg-amber-300';
                } elseif ($d->realisasi >= ($avg_target - ($avg_target * 0.10))) {
                    $cardBg = 'bg-amber-500 text-slate-900';
                    $badgeText = 'Near Avg';
                    $badgeClass = 'bg-white text-amber-700';
                    $barBg = 'bg-[#284c9a]';
                } else {
                    $cardBg = 'bg-rose-600 text-white';
                    $badgeText = 'Below Target';
                    $badgeClass = 'bg-white text-rose-700';
                    $barBg = 'bg-amber-300';
                }
                $isDarkText = str_contains($cardBg, 'text-slate-900');
                $mutedClass = $isDarkText ? 'text-slate-800/75' : 'text-white/75';
            @endphp
            <div class="rounded-xl {{ $cardBg }} p-4 shadow-xs hover:shadow-md transition-all">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 items-center">
                    <!-- ID & Tanggal -->
                    <div class="lg:col-span-2">
                        <span class="block text-sm font-black font-mono-num">#{{ $d->no_pengajuan }}</span>
                        <div class="flex items-center gap-1 text-[11px] {{ $mutedClass }} mt-0.5">
                            <i data-lucide="calendar" class="w-3 h-3"></i>
                            <span>{{ formatIndo($d->tanggal) }}</span>
                        </div>
                        <span class="inline-block mt-1.5 px-2 py-0.5 rounded-full {{ $badgeClass }} text-[10px] font-extrabold">{{ $badgeText }}</span>
                    </div>

                    <!-- Program, Cabang, Salesman, Pelanggan -->
                    <div class="lg:col-span-5 min-w-0">
                        <div class="text-xs font-extrabold truncate opacity-95" title="{{ $d->nama_program }}">{{ $d->nama_program }}</div>
                        <div class="text-[11px] font-semibold uppercase {{ $mutedClass }} mt-0.5">{{ $d->nama_cabang }} &bull; {{ $d->nama_salesman }}</div>
                        <div class="text-sm font-black mt-1 truncate">{{ $d->nama_pelanggan }}</div>
                        <div class="flex items-center gap-1 text-[11px] {{ $mutedClass }} mt-0.5">
                            <i data-lucide="clock" class="w-3 h-3"></i>
                            <span>{{ date('M Y', strtotime($d->periode_dari)) }} - {{ date('M Y', strtotime($d->periode_sampai)) }}</span>
                        </div>
                    </div>

                    <!-- Metrics & Progress Bar -->
                    <div class="lg:col-span-5 space-y-2.5">
                        <div class="grid grid-cols-4 gap-2 text-center">
                            <div>
                                <span class="block text-[10px] uppercase font-bold {{ $mutedClass }}">Rata-rata</span>
                                <span class="text-sm font-black font-mono-num">{{ formatAngka($avg_target) }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] uppercase font-bold {{ $mutedClass }}">Target</span>
                                <span class="text-sm font-black font-mono-num">{{ formatAngka($total_target) }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] uppercase font-bold {{ $mutedClass }}">Realisasi</span>
                                <button type="button"
                                    class="btnDetailRealisasi text-sm font-black font-mono-num underline cursor-pointer hover:opacity-80"
                                    no_pengajuan="{{ Crypt::encrypt($d->no_pengajuan) }}"
                                    kode_pelanggan="{{ Crypt::encrypt($d->kode_pelanggan) }}">
                                    {{ formatAngka($d->realisasi) }}
                                </button>
                                @if (($d->realisasi_melebihi_top ?? 0) > 0)
                                    <span class="block text-[10px] font-bold font-mono-num opacity-90">-{{ formatAngka($d->realisasi_melebihi_top) }}</span>
                                @endif
                            </div>
                            <div>
                                <span class="block text-[10px] uppercase font-bold {{ $mutedClass }}">Capai</span>
                                <span class="inline-block px-2 py-0.5 rounded-md {{ $badgeClass }} text-xs font-black font-mono-num">{{ formatAngkaDesimal($persentase) }}%</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 divide-x {{ $isDarkText ? 'divide-slate-900/20' : 'divide-white/20' }} text-center text-xs pt-1 border-t {{ $isDarkText ? 'border-slate-900/15' : 'border-white/15' }}">
                            <div>
                                <span class="block text-[10px] {{ $mutedClass }}">Rate</span>
                                <span class="font-bold font-mono-num">{{ formatAngka($d->reward_rate) }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] {{ $mutedClass }}">Estimasi Reward</span>
                                <span class="font-black font-mono-num">{{ formatAngka($d->calculated_reward_total) }}</span>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="w-full h-3.5 rounded-full {{ $isDarkText ? 'bg-slate-900/15' : 'bg-white/25' }} overflow-hidden">
                            <div class="h-full {{ $barBg }} rounded-full flex items-center justify-center text-[9.5px] font-black text-slate-900 transition-all duration-300"
                                 style="width: {{ min(100, max(0, $persentase)) }}%">
                                {{ round($persentase, 1) }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-8 text-center text-xs text-slate-400">
                Tidak ada data monitoring.
            </div>
        @endforelse
    </div>

    <!-- TABLE VIEW CONTAINER -->
    @php
        $totalData = method_exists($monitoring_data, 'total') ? $monitoring_data->total() : $monitoring_data->count();
    @endphp
    <div id="table-view-container" class="hidden bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
        <div class="px-3.5 py-2 bg-[#284c9a] text-white flex items-center justify-between">
            <div class="flex items-center gap-2 text-xs font-bold text-white">
                <i data-lucide="table" class="w-3.5 h-3.5 text-blue-200"></i>
                <span>Data Realisasi Program 2026</span>
            </div>
            <span class="px-2 py-0.5 rounded-md bg-white/15 text-[11px] font-bold font-mono-num text-white">
                {{ number_format($totalData, 0, ',', '.') }} Data
            </span>
        </div>

        <div class="overflow-x-auto relative">
            <table id="tabelMonitoring2026" class="w-full text-left border-separate border-spacing-0 whitespace-nowrap text-xs">
                <thead>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th class="sticky-l0 py-2 px-3 border-r border-b border-white/10 text-center w-10 sticky left-0 z-30 bg-[#1e3a78]">No.</th>
                        <th class="sticky-l1 py-2 px-3 border-r border-b border-white/10 sticky z-30 bg-[#1e3a78]">No. Ajuan</th>
                        <th class="sticky-l2 py-2 px-3 border-r border-b border-white/10 sticky z-30 bg-[#1e3a78]">Tanggal</th>
                        <th class="sticky-l3 py-2 px-3 border-r border-b border-white/10 min-w-[160px] sticky z-30 bg-[#1e3a78]">Pelanggan</th>
                        <th class="sticky-l4 py-2 px-3 border-r border-b border-white/10 sticky z-30 bg-[#1e3a78] shadow-[2px_0_5px_-2px_rgba(0,0,0,0.28)]">Program</th>
                        <th class="py-2 px-3 border-r border-b border-white/10 text-center">Periode</th>
                        <th class="py-2 px-3 border-r border-b border-white/10">Cabang</th>
                        <th class="py-2 px-3 border-r border-b border-white/10">Salesman</th>
                        <th class="py-2 px-3 border-r border-b border-white/10 text-right">Rata-rata</th>
                        <th class="py-2 px-3 border-r border-b border-white/10 text-right">Target</th>
                        <th class="py-2 px-3 border-r border-b border-white/10 text-right">Realisasi</th>
                        <th class="py-2 px-3 border-r border-b border-white/10 text-right">%</th>
                        <th class="py-2 px-3 border-r border-b border-white/10 text-right">Rate</th>
                        <th class="sticky-r1 py-2 px-3 border-l border-r border-b border-white/10 text-right sticky z-30 bg-[#1e3a78] shadow-[-2px_0_5px_-2px_rgba(0,0,0,0.28)]">Reward</th>
                        <th class="sticky-r0 py-2 px-3 border-b border-white/10 text-center sticky right-0 z-30 bg-[#1e3a78]">Status</th>
                    </tr>
                </thead>
                <tbody class="text-xs">
                    @forelse ($monitoring_data as $d)
                        @php
                            $total_target = $d->total_target ?? 0;
                            $avg_target = $d->avg_target ?? 0;
                            $persentase = $total_target > 0 ? ($d->realisasi / $total_target) * 100 : 0;

                            if ($d->realisasi >= $total_target) {
                                $statusPill = '<span class="inline-flex px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10.5px] font-bold">Target Achieved</span>';
                            } elseif ($d->realisasi >= $avg_target) {
                                $statusPill = '<span class="inline-flex px-2 py-0.5 rounded-full bg-blue-100 text-[#284c9a] text-[10.5px] font-bold">Avg Achieved</span>';
                            } elseif ($d->realisasi >= ($avg_target - ($avg_target * 0.10))) {
                                $statusPill = '<span class="inline-flex px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[10.5px] font-bold">Near Avg</span>';
                            } else {
                                $statusPill = '<span class="inline-flex px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[10.5px] font-bold">Below Target</span>';
                            }
                        @endphp
                        <tr class="group hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors">
                            <td class="sticky-l0 py-1.5 px-3 border-b border-r border-slate-100 dark:border-slate-800/80 text-center font-mono-num text-slate-500 sticky left-0 z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800">
                                {{ $loop->iteration + ($monitoring_data->currentPage() - 1) * $monitoring_data->perPage() }}
                            </td>
                            <td class="sticky-l1 py-1.5 px-3 border-b border-r border-slate-100 dark:border-slate-800/80 font-mono-num font-bold text-[#284c9a] dark:text-blue-400 sticky z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800">#{{ $d->no_pengajuan }}</td>
                            <td class="sticky-l2 py-1.5 px-3 border-b border-r border-slate-100 dark:border-slate-800/80 text-slate-600 dark:text-slate-300 sticky z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800">{{ formatIndo($d->tanggal) }}</td>
                            <td class="sticky-l3 py-1.5 px-3 border-b border-r border-slate-100 dark:border-slate-800/80 font-semibold text-slate-800 dark:text-slate-100 sticky z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800">{{ $d->nama_pelanggan }}</td>
                            <td class="sticky-l4 py-1.5 px-3 border-b border-r border-slate-100 dark:border-slate-800/80 text-slate-700 dark:text-slate-200 sticky z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.08)]">{{ $d->nama_program }}</td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-center font-mono-num text-slate-600 dark:text-slate-300">{{ date('M Y', strtotime($d->periode_dari)) }} - {{ date('M Y', strtotime($d->periode_sampai)) }}</td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 font-semibold uppercase text-slate-700 dark:text-slate-200">{{ $d->nama_cabang }}</td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-slate-600 dark:text-slate-300">{{ $d->nama_salesman }}</td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-right font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($avg_target) }}</td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-right font-mono-num font-bold text-slate-800 dark:text-slate-100">{{ formatAngka($total_target) }}</td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-right font-mono-num">
                                <button type="button"
                                    class="btnDetailRealisasi font-bold text-[#284c9a] dark:text-blue-400 underline cursor-pointer"
                                    no_pengajuan="{{ Crypt::encrypt($d->no_pengajuan) }}"
                                    kode_pelanggan="{{ Crypt::encrypt($d->kode_pelanggan) }}">
                                    {{ formatAngka($d->realisasi) }}
                                </button>
                                @if (($d->realisasi_melebihi_top ?? 0) > 0)
                                    <span class="ml-1 text-[10.5px] font-bold text-rose-600">(-{{ formatAngka($d->realisasi_melebihi_top) }})</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-right font-mono-num font-bold {{ $persentase >= 100 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ formatAngkaDesimal($persentase) }}%
                            </td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->reward_rate) }}</td>
                            <td class="sticky-r1 py-1.5 px-3 border-b border-l border-r border-slate-100 dark:border-slate-800/80 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400 sticky z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800 shadow-[-2px_0_5px_-2px_rgba(0,0,0,0.08)]">{{ formatAngka($d->calculated_reward_total) }}</td>
                            <td class="sticky-r0 py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-center sticky right-0 z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800">{!! $statusPill !!}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="15" class="py-8 px-4 text-center text-xs text-slate-400">Tidak ada data monitoring.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($monitoring_data->hasPages())
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 px-4 py-3 shadow-2xs">
            {{ $monitoring_data->links('v2.components.pagination') }}
        </div>
    @endif
</div>

<!-- MODAL DETAIL REALISASI -->
<div id="modalDetailRealisasi2026" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="w-full max-w-5xl rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="receipt" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Detail Realisasi Penjualan</h3>
            </div>
            <button type="button" data-close-modal="modalDetailRealisasi2026"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalContentDetailRealisasi2026" class="p-4 max-h-[82vh] overflow-y-auto"></div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        $(".flatpickr-date").flatpickr({
            dateFormat: "Y-m-d",
            allowInput: false
        });

        $(".select2-filter-cabang").select2({
            placeholder: "Semua Cabang",
            allowClear: true,
            width: "100%"
        });

        $(".select2-filter-program").select2({
            placeholder: "Semua Program",
            allowClear: true,
            width: "100%"
        });

        const $btnCard = $("#btn-card-view");
        const $btnTable = $("#btn-table-view");
        const $cardBox = $("#card-view-container");
        const $tableBox = $("#table-view-container");

        function syncMonitoringStickyColumns() {
            const $table = $("#tabelMonitoring2026");
            if (!$table.is(":visible")) return;

            const l0 = $table.find("thead th.sticky-l0").outerWidth() || 0;
            const l1 = $table.find("thead th.sticky-l1").outerWidth() || 0;
            const l2 = $table.find("thead th.sticky-l2").outerWidth() || 0;
            const l3 = $table.find("thead th.sticky-l3").outerWidth() || 0;
            const r0 = $table.find("thead th.sticky-r0").outerWidth() || 0;

            $table.find(".sticky-l1").css("left", l0 + "px");
            $table.find(".sticky-l2").css("left", (l0 + l1) + "px");
            $table.find(".sticky-l3").css("left", (l0 + l1 + l2) + "px");
            $table.find(".sticky-l4").css("left", (l0 + l1 + l2 + l3) + "px");
            $table.find(".sticky-r1").css("right", r0 + "px");
        }

        function setView(viewType) {
            if (viewType === "table") {
                $btnCard.removeClass("bg-[#284c9a] text-white shadow-xs").addClass("text-slate-600 dark:text-slate-300");
                $btnTable.addClass("bg-[#284c9a] text-white shadow-xs").removeClass("text-slate-600 dark:text-slate-300");
                $cardBox.addClass("hidden");
                $tableBox.removeClass("hidden");
                localStorage.setItem("monitoring_view_pref_2026", "table");
                syncMonitoringStickyColumns();
            } else {
                $btnTable.removeClass("bg-[#284c9a] text-white shadow-xs").addClass("text-slate-600 dark:text-slate-300");
                $btnCard.addClass("bg-[#284c9a] text-white shadow-xs").removeClass("text-slate-600 dark:text-slate-300");
                $tableBox.addClass("hidden");
                $cardBox.removeClass("hidden");
                localStorage.setItem("monitoring_view_pref_2026", "card");
            }
        }

        $(window).on("resize", syncMonitoringStickyColumns);

        $btnCard.on("click", function() { setView("card"); });
        $btnTable.on("click", function() { setView("table"); });
        setView(localStorage.getItem("monitoring_view_pref_2026") || "card");

        function showModalLoading($content) {
            $content.html(`
                <div class="py-10 flex flex-col items-center justify-center gap-2 text-slate-400">
                    <svg class="animate-spin h-6 w-6 text-[#284c9a]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span class="text-xs font-medium">Memuat data...</span>
                </div>
            `);
        }

        $("[data-close-modal]").on("click", function() {
            const modalId = $(this).data("close-modal");
            const $modal = $("#" + modalId);
            $modal.addClass("hidden");
            $modal.find("[id^='modalContent']").html("");
        });

        $("#modalDetailRealisasi2026").on("click", function(e) {
            if (e.target === this) {
                const $box = $(this).find("> div");
                $box.addClass("scale-[1.015]");
                setTimeout(function() {
                    $box.removeClass("scale-[1.015]");
                }, 150);
            }
        });

        $(document).on("keydown", function(e) {
            if (e.key === "Escape" && !$("#modalDetailRealisasi2026").hasClass("hidden")) {
                e.preventDefault();
                const $box = $("#modalDetailRealisasi2026").find("> div");
                $box.addClass("scale-[1.015]");
                setTimeout(function() {
                    $box.removeClass("scale-[1.015]");
                }, 150);
            }
        });

        $(document).on("click", ".btnDetailRealisasi", function(e) {
            e.preventDefault();
            const no_pengajuan = $(this).attr("no_pengajuan");
            const kode_pelanggan = $(this).attr("kode_pelanggan");
            const $modal = $("#modalDetailRealisasi2026");
            const $content = $("#modalContentDetailRealisasi2026");
            $modal.removeClass("hidden");
            showModalLoading($content);
            $content.load(`/programikatan2026/${no_pengajuan}/${kode_pelanggan}/detailrealisasi`, function() {
                if (typeof lucide !== "undefined") {
                    lucide.createIcons();
                }
            });
        });
    });
</script>
@endpush
