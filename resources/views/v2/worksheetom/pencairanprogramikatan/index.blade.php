@extends('layouts.app')
@section('titlepage', 'Pencairan Program Ikatan')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('programmarketing.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Program Marketing</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Pencairan Program Ikatan</span>
    </div>
@endsection

@section('content')
<div class="space-y-4">
    <!-- Top Navigation Tabs -->
    @if (auth()->user()->hasAnyPermission(['monitoringprogram.index', 'ajuanprogramikatan.index', 'pencairanprogramikatan.index', 'ajuankumulatif.index', 'pencairanprogram.index']))
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-2 shadow-2xs space-y-2">
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 scrollbar-none">
                @can('ajuanprogramikatan.index')
                    <a href="{{ route('ajuanprogramikatan.index') }}"
                       class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['ajuanprogramikatan', 'ajuanprogramikatan/*', 'pencairanprogramikatan', 'pencairanprogramikatan/*']) ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                        <span>Program Ikatan</span>
                    </a>
                @endcan
                @can('ajuanprogramenambulan.index')
                    <a href="{{ route('ajuanprogramenambulan.index') }}"
                       class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['ajuanprogramenambulan', 'ajuanprogramenambulan/*', 'pencairanprogramenambulan']) ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        <i data-lucide="calendar-range" class="w-3.5 h-3.5"></i>
                        <span>Program Ikatan 6 Bulan</span>
                    </a>
                @endcan
                @if (auth()->user()->hasAnyRole(['staff keuangan', 'manager keuangan']))
                    @can('pencairanprogramikt.index')
                        <a href="{{ route('pencairanprogramikatan.index') }}"
                           class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['pencairanprogramikatan', 'pencairanprogramikatan/*']) ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                            <i data-lucide="wallet" class="w-3.5 h-3.5"></i>
                            <span>Pencairan Ikatan</span>
                        </a>
                    @endcan
                    @can('pencairanprogramenambulan.index')
                        <a href="{{ route('pencairanprogramenambulan.index') }}"
                           class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['pencairanprogramenambulan', 'pencairanprogramenambulan/*']) ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                            <i data-lucide="wallet" class="w-3.5 h-3.5"></i>
                            <span>Pencairan 6 Bulan</span>
                        </a>
                    @endcan
                @endif
                @can('ajuankumulatif.index')
                    <a href="{{ route('ajuankumulatif.index') }}"
                       class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['ajuankumulatif', 'ajuankumulatif/*', 'pencairanprogram']) ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                        <span>Program Kumulatif</span>
                    </a>
                @endcan
                @if (auth()->user()->hasAnyRole(['staff keuangan', 'manager keuangan']))
                    @can('pencairanprogram.index')
                        <a href="{{ route('pencairanprogram.index') }}"
                           class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['pencairanprogram', 'pencairanprogram/*']) ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                            <i data-lucide="banknote" class="w-3.5 h-3.5"></i>
                            <span>Pencairan Kumulatif</span>
                        </a>
                    @endcan
                @endif
                <a href="{{ route('monitoringprogram.index') }}"
                   class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['monitoringprogram']) ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="bar-chart-3" class="w-3.5 h-3.5"></i>
                    <span>Monitoring Program</span>
                </a>
                <a href="{{ route('monitoringprogram.saldosimpanan') }}"
                   class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['monitoringprogram/saldosimpanan']) ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="piggy-bank" class="w-3.5 h-3.5"></i>
                    <span>Simpanan</span>
                </a>
                @if (auth()->user()->hasAnyRole(['staff keuangan', 'manager keuangan']))
                    <a href="{{ route('monitoringprogram.pencairansimpanan') }}"
                       class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['monitoringprogram/pencairansimpanan']) ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        <i data-lucide="credit-card" class="w-3.5 h-3.5"></i>
                        <span>Pencairan Simpanan</span>
                    </a>
                @endif
                <a href="{{ route('monitoringprogram.saldovoucher') }}"
                   class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['monitoringprogram/saldovoucher']) ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="ticket" class="w-3.5 h-3.5"></i>
                    <span>Voucher</span>
                </a>
            </div>

            <!-- Sub-Tabs -->
            @if (auth()->user()->hasAnyPermission(['ajuanprogramikatan.index', 'pencairanprogramikatan.index', 'pencairanprogramikt.index']))
                <div class="flex items-center gap-1.5 pt-2 border-t border-slate-100 dark:border-slate-800">
                    @can('ajuanprogramikatan.index')
                        <a href="{{ route('ajuanprogramikatan.index') }}"
                           class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-lg text-xs font-bold transition {{ request()->is(['ajuanprogramikatan', 'ajuanprogramikatan/*']) ? 'bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 border border-blue-200 dark:border-blue-800' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                            <i data-lucide="clipboard-list" class="w-3.5 h-3.5"></i>
                            <span>Ajuan Program Ikatan</span>
                        </a>
                    @endcan
                    @can('pencairanprogramikt.index')
                        <a href="{{ route('pencairanprogramikatan.index') }}"
                           class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-lg text-xs font-bold transition {{ request()->is(['pencairanprogramikatan', 'pencairanprogramikatan/*']) ? 'bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 border border-blue-200 dark:border-blue-800' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                            <i data-lucide="coins" class="w-3.5 h-3.5"></i>
                            <span>Pencairan Program Ikatan</span>
                        </a>
                    @endcan
                </div>
            @endif
        </div>
    @endif

    <!-- Action Bar & Filter Card -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 pb-2.5 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-[#284c9a]/10 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center shrink-0">
                    <i data-lucide="coins" class="w-4 h-4"></i>
                </div>
                <div>
                    <h1 class="text-sm font-extrabold text-slate-800 dark:text-slate-100 leading-tight">Pencairan Program Ikatan</h1>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Kelola pengajuan pencairan reward, persetujuan, dan bukti transfer.</p>
                </div>
            </div>
            @can('pencairanprogramikt.create')
                <button type="button" id="btnCreatePencairan"
                    class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] active:scale-[0.98] text-white text-xs font-bold shadow-xs transition cursor-pointer shrink-0">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Data</span>
                </button>
            @endcan
        </div>

        <!-- Filter Form (No-Label Standard V2) -->
        <form action="{{ route('pencairanprogramikatan.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2">
            @hasanyrole($roles_show_cabang)
                <div class="lg:col-span-3 relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                        <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="kode_cabang" id="kode_cabang_search" class="select2-filter-cabang w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200">
                        <option value="">Semua Cabang</option>
                        @foreach ($cabang as $c)
                            <option value="{{ $c->kode_cabang }}" {{ Request('kode_cabang') == $c->kode_cabang ? 'selected' : '' }}>
                                {{ strtoupper($c->nama_cabang) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endhasanyrole

            <div class="{{ auth()->user()->hasAnyRole($roles_show_cabang) ? 'lg:col-span-4' : 'lg:col-span-6' }} relative">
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

            <div class="{{ auth()->user()->hasAnyRole($roles_show_cabang) ? 'lg:col-span-2' : 'lg:col-span-3' }} relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="dari" id="dari_search" value="{{ Request('dari') }}" readonly placeholder="Dari Tanggal"
                    class="flatpickr-date w-full h-[36px] pl-8 pr-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 cursor-pointer">
            </div>

            <div class="lg:col-span-3 flex items-center gap-1.5">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="text" name="sampai" id="sampai_search" value="{{ Request('sampai') }}" readonly placeholder="Sampai"
                        class="flatpickr-date w-full h-[36px] pl-8 pr-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 cursor-pointer">
                </div>
                <button type="submit" title="Cari Data"
                    class="inline-flex items-center justify-center gap-1.5 h-[36px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer shrink-0">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    <span>Cari</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Data Table Card -->
    @php
        $totalData = method_exists($pencairanprogramikatan, 'total') ? $pencairanprogramikatan->total() : $pencairanprogramikatan->count();
    @endphp
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="14" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 text-xs font-bold text-white">
                                    <i data-lucide="list-checks" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span>Daftar Pencairan Program Ikatan</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-white/15 text-[11px] font-bold font-mono-num text-white">
                                    {{ number_format($totalData, 0, ',', '.') }} Data
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10">No. Ajuan</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10">Tanggal</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10">Bulan</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-center">Tahun</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10">Program</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10">Cabang</th>
                        <th colspan="4" class="py-1.5 px-3 border-b border-r border-white/10 text-center">Persetujuan</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-center">Status</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-center">Keuangan</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-center">Bukti</th>
                        <th rowspan="2" class="py-2 px-3 text-center sticky right-0 bg-[#1e3a78] z-10">Aksi</th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[10.5px] font-bold uppercase tracking-wider">
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-center">OM</th>
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-center">RSM</th>
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-center">GM</th>
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-center">Dir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                    @forelse ($pencairanprogramikatan as $d)
                        <tr class="hover:bg-slate-50/90 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="py-1.5 px-3 font-mono-num font-bold text-slate-800 dark:text-slate-100">
                                {{ $d->kode_pencairan }}
                            </td>
                            <td class="py-1.5 px-3 text-slate-600 dark:text-slate-300">
                                {{ formatIndo($d->tanggal) }}
                            </td>
                            <td class="py-1.5 px-3 font-medium text-slate-700 dark:text-slate-200">
                                {{ $namabulan[$d->bulan] ?? $d->bulan }}
                            </td>
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-600 dark:text-slate-300">
                                {{ $d->tahun }}
                            </td>
                            <td class="py-1.5 px-3 font-medium text-slate-700 dark:text-slate-200 min-w-[160px]">
                                {{ $d->nama_program }}
                            </td>
                            <td class="py-1.5 px-3 font-semibold text-slate-700 dark:text-slate-200">
                                {{ strtoupper($d->nama_cabang) }}
                            </td>
                            <!-- OM -->
                            <td class="py-1.5 px-2.5 text-center">
                                @if (empty($d->om))
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400">
                                        <i data-lucide="clock" class="w-3 h-3"></i>
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400">
                                        <i data-lucide="check" class="w-3 h-3"></i>
                                    </span>
                                @endif
                            </td>
                            <!-- RSM -->
                            <td class="py-1.5 px-2.5 text-center">
                                @if (empty($d->rsm))
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400">
                                        <i data-lucide="clock" class="w-3 h-3"></i>
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400">
                                        <i data-lucide="check" class="w-3 h-3"></i>
                                    </span>
                                @endif
                            </td>
                            <!-- GM -->
                            <td class="py-1.5 px-2.5 text-center">
                                @if (empty($d->gm))
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400">
                                        <i data-lucide="clock" class="w-3 h-3"></i>
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400">
                                        <i data-lucide="check" class="w-3 h-3"></i>
                                    </span>
                                @endif
                            </td>
                            <!-- Direktur -->
                            <td class="py-1.5 px-2.5 text-center">
                                @if (empty($d->direktur))
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400">
                                        <i data-lucide="clock" class="w-3 h-3"></i>
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400">
                                        <i data-lucide="check" class="w-3 h-3"></i>
                                    </span>
                                @endif
                            </td>
                            <!-- Status -->
                            <td class="py-1.5 px-3 text-center">
                                @if ($d->status == '0')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 text-[10.5px] font-bold">
                                        <i data-lucide="clock" class="w-2.5 h-2.5"></i>
                                        Pending
                                    </span>
                                @elseif ($d->status == '1')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 text-[10.5px] font-bold">
                                        <i data-lucide="check-check" class="w-2.5 h-2.5"></i>
                                        Disetujui
                                    </span>
                                @elseif ($d->status == '2')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 text-[10.5px] font-bold">
                                        <i data-lucide="x-circle" class="w-2.5 h-2.5"></i>
                                        Ditolak
                                    </span>
                                @endif
                            </td>
                            <!-- Keuangan -->
                            <td class="py-1.5 px-3 text-center">
                                @if ($d->keuangan == null)
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400" title="Belum diproses Keuangan">
                                        <i data-lucide="clock" class="w-3 h-3"></i>
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400" title="Selesai Keuangan">
                                        <i data-lucide="check-square" class="w-3 h-3"></i>
                                    </span>
                                @endif
                            </td>
                            <!-- Bukti Transfer -->
                            <td class="py-1.5 px-3 text-center">
                                @if (!empty($d->bukti_transfer))
                                    <a href="{{ url($d->bukti_transfer) }}" target="_blank" title="Lihat Bukti Transfer"
                                       class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 transition">
                                        <i data-lucide="receipt" class="w-3 h-3"></i>
                                    </a>
                                @else
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400" title="Belum ada bukti">
                                        <i data-lucide="clock" class="w-3 h-3"></i>
                                    </span>
                                @endif
                            </td>
                            <!-- Aksi -->
                            <td class="py-1.5 px-3 sticky right-0 bg-white dark:bg-slate-900 z-10 border-l border-slate-100 dark:border-slate-800">
                                <div class="flex items-center justify-center gap-1">
                                    @can('ajuanprogramikatan.approve')
                                        @if (
                                            ($user->hasRole('operation manager') && $d->rsm == null) ||
                                            ($user->hasRole('regional sales manager') && $d->gm == null) ||
                                            ($user->hasRole('gm marketing') && $d->direktur == null) ||
                                            ($user->hasRole(['manager keuangan', 'staff keuangan']) && $d->status == 1) ||
                                            $user->hasRole(['super admin', 'direktur'])
                                        )
                                            <button type="button" title="Approve / Proses"
                                                class="btnApprovePencairan w-6 h-6 rounded-md bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 flex items-center justify-center transition cursor-pointer"
                                                data-kode-pencairan="{{ Crypt::encrypt($d->kode_pencairan) }}">
                                                <i data-lucide="check-square" class="w-3 h-3"></i>
                                            </button>
                                        @endif
                                    @endcan

                                    @can('pencairanprogramikt.edit')
                                        <a href="{{ route('pencairanprogramikatan.setpencairan', Crypt::encrypt($d->kode_pencairan)) }}" title="Atur Pencairan"
                                           class="w-6 h-6 rounded-md bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/60 flex items-center justify-center transition">
                                            <i data-lucide="settings" class="w-3 h-3"></i>
                                        </a>
                                    @endcan

                                    @can('pencairanprogramikt.show')
                                        <a href="{{ route('pencairanprogramikatan.cetak', Crypt::encrypt($d->kode_pencairan)) }}" target="_blank" title="Cetak"
                                           class="w-6 h-6 rounded-md bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400 hover:bg-sky-100 dark:hover:bg-sky-900/60 flex items-center justify-center transition">
                                            <i data-lucide="printer" class="w-3 h-3"></i>
                                        </a>
                                        <a href="{{ route('pencairanprogramikatan.cetak', Crypt::encrypt($d->kode_pencairan)) }}?export=true" target="_blank" title="Export Excel"
                                           class="w-6 h-6 rounded-md bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 hover:bg-teal-100 dark:hover:bg-teal-900/60 flex items-center justify-center transition">
                                            <i data-lucide="download" class="w-3 h-3"></i>
                                        </a>
                                    @endcan

                                    @can('pencairanprogramikt.upload')
                                        <button type="button" title="Upload Bukti Transfer"
                                            class="btnUploadPencairan w-6 h-6 rounded-md bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-100 dark:hover:bg-indigo-900/60 flex items-center justify-center transition cursor-pointer"
                                            data-kode-pencairan="{{ Crypt::encrypt($d->kode_pencairan) }}">
                                            <i data-lucide="upload" class="w-3 h-3"></i>
                                        </button>
                                    @endcan

                                    @can('pencairanprogramikt.delete')
                                        @if ($user->hasRole(['operation manager', 'sales marketing manager', 'super admin']) && $d->rsm == null)
                                            <form method="POST" name="deleteform" class="inline-flex m-0 p-0 deleteform"
                                                  action="{{ route('pencairanprogramikatan.delete', Crypt::encrypt($d->kode_pencairan)) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" title="Hapus"
                                                    class="delete-confirm w-6 h-6 rounded-md bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 hover:bg-rose-100 dark:hover:bg-rose-900/60 flex items-center justify-center transition cursor-pointer">
                                                    <i data-lucide="trash-2" class="w-3 h-3"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="14" class="py-8 px-4 text-center text-xs text-slate-400 dark:text-slate-500">
                                Belum ada data pencairan program ikatan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pencairanprogramikatan->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $pencairanprogramikatan->links('v2.components.pagination') }}
            </div>
        @endif
    </div>
</div>

<!-- MODAL CREATE PENCAIRAN -->
<div id="modalCreatePencairan" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="w-full max-w-lg rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="file-plus-2" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Buat Pencairan Program Ikatan</h3>
            </div>
            <button type="button" data-close-modal="modalCreatePencairan"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalContentCreatePencairan" class="p-4 max-h-[85vh] overflow-y-auto"></div>
    </div>
</div>

<!-- MODAL APPROVE PENCAIRAN -->
<div id="modalApprovePencairan" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="w-full max-w-[96vw] rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="check-square" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Approve Pencairan Program Ikatan</h3>
            </div>
            <button type="button" data-close-modal="modalApprovePencairan"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalContentApprovePencairan" class="p-4 max-h-[86vh] overflow-y-auto"></div>
    </div>
</div>

<!-- MODAL DETAIL FAKTUR (z-[60]) -->
<div id="modalDetailFaktur" class="fixed inset-0 z-[60] overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="w-full max-w-5xl rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="receipt" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Detail Faktur</h3>
            </div>
            <button type="button" data-close-modal="modalDetailFaktur"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalContentDetailFaktur" class="p-4 max-h-[82vh] overflow-y-auto"></div>
    </div>
</div>

<!-- MODAL UPLOAD BUKTI TRANSFER -->
<div id="modalUploadBukti" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="w-full max-w-md rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="upload" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Upload Bukti Transfer</h3>
            </div>
            <button type="button" data-close-modal="modalUploadBukti"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalContentUploadBukti" class="p-4 max-h-[80vh] overflow-y-auto"></div>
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

        function openV2Modal($modal, $content, url) {
            $modal.removeClass("hidden");
            showModalLoading($content);
            $content.load(url, function() {
                if (typeof lucide !== "undefined") {
                    lucide.createIcons();
                }
            });
        }

        $("[data-close-modal]").on("click", function() {
            const modalId = $(this).data("close-modal");
            const $modal = $("#" + modalId);
            $modal.addClass("hidden");
            $modal.find("[id^='modalContent']").html("");
        });

        $("#modalCreatePencairan, #modalApprovePencairan, #modalDetailFaktur, #modalUploadBukti").on("click", function(e) {
            if (e.target === this) {
                const $box = $(this).find("> div");
                $box.addClass("scale-[1.015]");
                setTimeout(function() {
                    $box.removeClass("scale-[1.015]");
                }, 150);
            }
        });

        $(document).on("keydown", function(e) {
            if (e.key === "Escape") {
                const $active = $("#modalCreatePencairan, #modalApprovePencairan, #modalDetailFaktur, #modalUploadBukti").not(".hidden");
                if ($active.length) {
                    e.preventDefault();
                    const $box = $active.last().find("> div");
                    $box.addClass("scale-[1.015]");
                    setTimeout(function() {
                        $box.removeClass("scale-[1.015]");
                    }, 150);
                }
            }
        });

        $("#btnCreatePencairan").on("click", function() {
            openV2Modal($("#modalCreatePencairan"), $("#modalContentCreatePencairan"), "/pencairanprogramikatan/create");
        });

        $(document).on("click", ".btnUploadPencairan", function(e) {
            e.preventDefault();
            const kode_pencairan = $(this).data("kode-pencairan");
            openV2Modal($("#modalUploadBukti"), $("#modalContentUploadBukti"), "/pencairanprogramikatan/" + kode_pencairan + "/upload");
        });

        $(document).on("click", ".btnApprovePencairan", function(e) {
            e.preventDefault();
            const kode_pencairan = $(this).data("kode-pencairan");
            openV2Modal($("#modalApprovePencairan"), $("#modalContentApprovePencairan"), "/pencairanprogramikatan/" + kode_pencairan + "/approve");
        });

        $(document).on("click", ".btnDetailfaktur", function(e) {
            e.preventDefault();
            const kode_pelanggan = $(this).attr("kode_pelanggan");
            const kode_pencairan = $(this).attr("kode_pencairan");
            openV2Modal($("#modalDetailFaktur"), $("#modalContentDetailFaktur"), `/pencairanprogramikatan/${kode_pelanggan}/${kode_pencairan}/detailfaktur`);
        });
    });
</script>
@endpush
