@extends('layouts.app')
@section('titlepage', 'Pencairan Program Kumulatif')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('programmarketing.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Program Marketing</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Pencairan Program Kumulatif</span>
    </div>
@endsection

@section('content')
<div class="space-y-4">
    <!-- Top Navigation Tabs -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-2 shadow-2xs space-y-2">
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 scrollbar-none">
            @can('programikatan2026.index')
                @php $total_ikatan_2026 = ($notifikasi_ajuanprogramikatan ?? 0) + ($notifikasi_pencairanprogramikatan ?? 0); @endphp
                <a href="{{ route('programikatan2026.index') }}"
                   class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['programikatan2026', 'programikatan2026/*', 'pencairanprogramikatan2026', 'pencairanprogramikatan2026/*']) ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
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

        @if (auth()->user()->hasAnyPermission(['ajuankumulatif.index', 'pencairanprogram.index']))
            <div class="flex items-center gap-1.5 overflow-x-auto pt-2 border-t border-slate-100 dark:border-slate-800 scrollbar-none">
                @can('ajuankumulatif.index')
                    <a href="{{ route('ajuankumulatif.index') }}"
                       class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['ajuankumulatif', 'ajuankumulatif/*']) ? 'bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 border border-blue-200 dark:border-blue-800' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        <i data-lucide="clipboard-list" class="w-3.5 h-3.5"></i>
                        <span>Ajuan Program Kumulatif</span>
                        @if (($notifikasi_ajuanprogramkumulatif ?? 0) > 0)
                            <span class="px-1.5 py-0.2 rounded-full bg-rose-500 text-white text-[10px] font-mono-num">{{ $notifikasi_ajuanprogramkumulatif }}</span>
                        @endif
                    </a>
                @endcan
                @can('pencairanprogram.index')
                    <a href="{{ route('pencairanprogram.index') }}"
                       class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['pencairanprogram', 'pencairanprogram/*']) && !request()->is(['pencairanprogram/saldosimpanan', 'pencairanprogram/pencairansimpanan*']) ? 'bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 border border-blue-200 dark:border-blue-800' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        <i data-lucide="coins" class="w-3.5 h-3.5"></i>
                        <span>Pencairan Program Kumulatif</span>
                        @if (($notifikasi_pencairanprogramkumulatif ?? 0) > 0)
                            <span class="px-1.5 py-0.2 rounded-full bg-rose-500 text-white text-[10px] font-mono-num">{{ $notifikasi_pencairanprogramkumulatif }}</span>
                        @endif
                    </a>
                    <a href="{{ route('pencairanprogram.saldosimpanan') }}"
                       class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['pencairanprogram/saldosimpanan']) ? 'bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 border border-blue-200 dark:border-blue-800' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        <i data-lucide="wallet" class="w-3.5 h-3.5"></i>
                        <span>Simpanan</span>
                    </a>
                    @if (auth()->user()->hasAnyRole(['staff keuangan', 'manager keuangan', 'super admin']))
                        <a href="{{ route('pencairanprogram.pencairansimpanan') }}"
                           class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ request()->is(['pencairanprogram/pencairansimpanan', 'pencairanprogram/pencairansimpanan/*']) ? 'bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 border border-blue-200 dark:border-blue-800' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                            <i data-lucide="banknote" class="w-3.5 h-3.5"></i>
                            <span>Pencairan Simpanan</span>
                        </a>
                    @endif
                @endcan
            </div>
        @endif
    </div>

    <!-- Action Bar, Status Tabs & Filter Card -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 pb-2.5 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-[#284c9a]/10 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center shrink-0">
                    <i data-lucide="coins" class="w-4 h-4"></i>
                </div>
                <div>
                    <h1 class="text-sm font-bold text-slate-800 dark:text-slate-100">Pencairan Program Kumulatif</h1>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Monitoring pengajuan dan persetujuan pencairan program kumulatif.</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @can('pencairanprogram.create')
                    <button type="button" id="btnCreate"
                            class="inline-flex items-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Tambah Pencairan</span>
                    </button>
                @endcan
            </div>
        </div>

        <!-- Status Segmented Tabs -->
        @php $activeStatus = Request('status', '0'); @endphp
        <div class="flex flex-wrap items-center gap-1.5">
            <a href="{{ route('pencairanprogram.index', array_merge(request()->except('page'), ['status' => 0])) }}"
               class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold transition {{ $activeStatus == '0' ? 'bg-amber-500 text-white shadow-xs' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}">
                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                <span>Pending</span>
                @if (($pendingCount ?? 0) > 0)
                    <span class="px-1.5 py-0.2 rounded-full {{ $activeStatus == '0' ? 'bg-white/25 text-white' : 'bg-rose-500 text-white' }} text-[10px] font-mono-num">{{ $pendingCount }}</span>
                @endif
            </a>
            <a href="{{ route('pencairanprogram.index', array_merge(request()->except('page'), ['status' => 1])) }}"
               class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold transition {{ $activeStatus == '1' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}">
                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                <span>Disetujui</span>
            </a>
            <a href="{{ route('pencairanprogram.index', array_merge(request()->except('page'), ['status' => 2])) }}"
               class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold transition {{ $activeStatus == '2' ? 'bg-rose-600 text-white shadow-xs' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}">
                <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                <span>Ditolak</span>
            </a>
        </div>

        <!-- Filter Form (No-Label V2) -->
        <form action="{{ route('pencairanprogram.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
            <input type="hidden" name="status" value="{{ $activeStatus }}">

            @hasanyrole($roles_show_cabang)
                <div class="lg:col-span-3 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-20">
                        <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="kode_cabang" id="kode_cabang_search" class="select2-v2 w-full">
                        <option value="">Semua Cabang</option>
                        @foreach ($cabang as $c)
                            <option value="{{ $c->kode_cabang }}" {{ Request('kode_cabang') == $c->kode_cabang ? 'selected' : '' }}>
                                {{ textUpperCase($c->nama_cabang) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endhasanyrole

            <div class="lg:col-span-3 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="tag" class="w-3.5 h-3.5"></i>
                </div>
                <select name="kode_program" id="kode_program_search"
                        class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                    <option value="">Semua Program</option>
                    <option value="PR001" {{ Request('kode_program') == 'PR001' ? 'selected' : '' }}>BB &amp; DP</option>
                    <option value="PR002" {{ Request('kode_program') == 'PR002' ? 'selected' : '' }}>AIDA</option>
                </select>
            </div>

            <div class="lg:col-span-2 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="dari" id="dari_search" value="{{ Request('dari') }}"
                       placeholder="Dari Tanggal" readonly
                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
            </div>

            <div class="lg:col-span-2 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="sampai" id="sampai_search" value="{{ Request('sampai') }}"
                       placeholder="Sampai Tanggal" readonly
                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
            </div>

            <div class="lg:col-span-2 flex items-center gap-1.5">
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-1.5 h-[36px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    <span>Cari</span>
                </button>
                @if (Request()->hasAny(['kode_cabang', 'kode_program', 'dari', 'sampai']) && (Request('kode_cabang') || Request('kode_program') || Request('dari') || Request('sampai')))
                    <a href="{{ route('pencairanprogram.index', ['status' => $activeStatus]) }}"
                       title="Reset Filter"
                       class="inline-flex items-center justify-center w-[36px] h-[36px] rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-500 hover:text-rose-600 hover:border-rose-300 transition">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Card List -->
    @php $totalData = method_exists($pencairanprogram, 'total') ? $pencairanprogram->total() : $pencairanprogram->count(); @endphp
    <div class="space-y-2.5">
        @forelse ($pencairanprogram as $d)
            @php
                $canApprove = $user->hasRole('super admin')
                    || ($user->hasRole('operation manager') && $d->rsm == null)
                    || ($user->hasRole('regional sales manager') && $d->gm == null)
                    || ($user->hasRole('gm marketing') && $d->direktur == null)
                    || ($user->hasRole(['manager keuangan', 'staff keuangan']) && $d->status == 1)
                    || ($user->hasRole('direktur') && $d->keuangan == null);
            @endphp
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs hover:shadow-md transition">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <!-- Left Info -->
                    <div class="flex items-start sm:items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-lg bg-[#284c9a]/10 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center shrink-0">
                            <i data-lucide="file-text" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0 space-y-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="text-xs font-extrabold text-slate-800 dark:text-slate-100 font-mono-num">{{ $d->kode_pencairan }}</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-300 text-[10px] font-bold">
                                    {{ $d->kode_cabang }}
                                </span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-[10px] font-bold">
                                    {{ $d->kode_program == 'PR001' ? 'BB & DP' : 'AIDA' }}
                                </span>
                            </div>
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-slate-500 dark:text-slate-400">
                                <span class="inline-flex items-center gap-1">
                                    <i data-lucide="calendar" class="w-3 h-3 text-slate-400"></i>
                                    {{ DateToIndo($d->tanggal) }}
                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <i data-lucide="clock" class="w-3 h-3 text-slate-400"></i>
                                    Periode: <strong class="text-slate-700 dark:text-slate-200">{{ $namabulan[$d->bulan] ?? $d->bulan }} {{ $d->tahun }}</strong>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Middle: Approval Pipeline & Bukti Transfer -->
                    <div class="flex flex-wrap items-center gap-1.5">
                        <div class="flex flex-wrap items-center gap-1">
                            @foreach ([
                                ['label' => 'OM', 'done' => !empty($d->om)],
                                ['label' => 'RSM', 'done' => !empty($d->rsm)],
                                ['label' => 'GM', 'done' => !empty($d->gm)],
                                ['label' => 'Dir', 'done' => !empty($d->direktur)],
                                ['label' => 'Keu', 'done' => $d->keuangan != null],
                            ] as $step)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold {{ $step['done'] ? 'bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-800/70' : 'bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500 border border-slate-200/60 dark:border-slate-700' }}">
                                    @if ($step['done'])
                                        <i data-lucide="check" class="w-2.5 h-2.5"></i>
                                    @else
                                        <i data-lucide="minus" class="w-2.5 h-2.5"></i>
                                    @endif
                                    <span>{{ $step['label'] }}</span>
                                </span>
                            @endforeach
                        </div>

                        @if (!empty($d->bukti_transfer))
                            <a href="{{ url($d->bukti_transfer) }}" target="_blank"
                               class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-300 border border-blue-200/80 dark:border-blue-800 text-[10px] font-bold hover:bg-blue-100 dark:hover:bg-blue-900/60 transition">
                                <i data-lucide="external-link" class="w-2.5 h-2.5"></i>
                                <span>Bukti Transfer</span>
                            </a>
                        @endif
                    </div>

                    <!-- Right: Status & Actions -->
                    <div class="flex flex-wrap items-center justify-between lg:justify-end gap-2 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100 dark:border-slate-800">
                        @if ($d->status == 0)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-amber-300 border border-amber-200/80 dark:border-amber-800 text-[11px] font-bold">
                                <i data-lucide="clock" class="w-3 h-3"></i>
                                <span>Pending</span>
                            </span>
                        @elseif ($d->status == 1)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-800 text-[11px] font-bold">
                                <i data-lucide="check-check" class="w-3 h-3"></i>
                                <span>Disetujui</span>
                            </span>
                        @elseif ($d->status == 2)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-rose-50 dark:bg-rose-950/50 text-rose-700 dark:text-rose-300 border border-rose-200/80 dark:border-rose-800 text-[11px] font-bold">
                                <i data-lucide="x-circle" class="w-3 h-3"></i>
                                <span>Ditolak</span>
                            </span>
                        @endif

                        <div class="flex items-center gap-1">
                            @can('pencairanprogram.approve')
                                @if ($canApprove)
                                    <button type="button"
                                            class="btnApprove inline-flex items-center gap-1 h-[28px] px-2.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-[11px] font-bold transition cursor-pointer"
                                            kode_pencairan="{{ Crypt::encrypt($d->kode_pencairan) }}"
                                            title="Approve Pencairan">
                                        <i data-lucide="check-square" class="w-3 h-3"></i>
                                        <span>Approve</span>
                                    </button>
                                @endif
                            @endcan

                            @can('pencairanprogram.edit')
                                <a href="{{ route('pencairanprogram.setpencairan', Crypt::encrypt($d->kode_pencairan)) }}"
                                   class="inline-flex items-center gap-1 h-[28px] px-2.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-[11px] font-bold transition"
                                   title="Atur Pencairan">
                                    <i data-lucide="settings" class="w-3 h-3"></i>
                                    <span>Atur</span>
                                </a>
                            @endcan

                            @can('pencairanprogram.show')
                                <a href="{{ route('pencairanprogram.cetak', Crypt::encrypt($d->kode_pencairan)) }}" target="_blank"
                                   class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-blue-50 dark:hover:bg-blue-950/60 text-slate-600 dark:text-slate-300 hover:text-[#284c9a] transition"
                                   title="Cetak">
                                    <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                                </a>
                                <a href="{{ route('pencairanprogram.cetak', Crypt::encrypt($d->kode_pencairan)) }}?export=true" target="_blank"
                                   class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 text-emerald-700 dark:text-emerald-300 transition"
                                   title="Export Excel">
                                    <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i>
                                </a>
                            @endcan

                            @can('pencairanprogramikt.upload')
                                <button type="button"
                                        class="btnUpload inline-flex items-center justify-center w-7 h-7 rounded-lg bg-amber-50 dark:bg-amber-950/50 hover:bg-amber-100 dark:hover:bg-amber-900/60 text-amber-700 dark:text-amber-300 transition cursor-pointer"
                                        kode_pencairan="{{ Crypt::encrypt($d->kode_pencairan) }}"
                                        title="Upload Bukti Transfer">
                                    <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                                </button>
                            @endcan

                            @can('pencairanprogram.delete')
                                @if ($user->hasRole('operation manager') && $d->rsm == null)
                                    <form method="POST" name="deleteform" class="inline-flex m-0 p-0 deleteform"
                                          action="{{ route('pencairanprogram.delete', Crypt::encrypt($d->kode_pencairan)) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="delete-confirm inline-flex items-center justify-center w-7 h-7 rounded-lg bg-rose-50 dark:bg-rose-950/50 hover:bg-rose-100 dark:hover:bg-rose-900/60 text-rose-600 dark:text-rose-400 transition cursor-pointer"
                                                title="Hapus Pencairan">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                @endif
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-10 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="inbox" class="w-6 h-6"></i>
                </div>
                <p class="text-xs font-bold text-slate-600 dark:text-slate-300">Belum ada data pencairan program kumulatif</p>
                <p class="text-[11px] text-slate-400 mt-1">Ubah filter pencarian atau tambah pengajuan pencairan baru.</p>
            </div>
        @endforelse
    </div>

    @if ($pencairanprogram->hasPages())
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 px-4 py-3 shadow-2xs">
            {{ $pencairanprogram->links('v2.components.pagination') }}
        </div>
    @endif
</div>

<!-- Modal Create Pencairan -->
<div id="modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[2px] p-4">
    <div class="modal-dialog-panel w-full max-w-lg bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 id="modalTitle" class="text-sm font-bold text-slate-800 dark:text-slate-100">Buat Pencairan Program</h3>
            </div>
            <button type="button" data-close-modal="modal"
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="loadmodal" class="p-4 max-h-[82vh] overflow-y-auto"></div>
    </div>
</div>

<!-- Modal Approve Pencairan -->
<div id="modalApprove" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[2px] p-4">
    <div class="modal-dialog-panel w-full max-w-5xl bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="check-square" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Approve Pencairan Program Kumulatif</h3>
            </div>
            <button type="button" data-close-modal="modalApprove"
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="loadmodalApprove" class="p-4 max-h-[85vh] overflow-y-auto"></div>
    </div>
</div>

<!-- Modal Detail Faktur -->
<div id="modalDetailfaktur" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/65 backdrop-blur-[2px] p-4">
    <div class="modal-dialog-panel w-full max-w-4xl bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="receipt" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Detail Faktur Pelanggan</h3>
            </div>
            <button type="button" data-close-modal="modalDetailfaktur"
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="loadDetailfaktur" class="p-4 max-h-[82vh] overflow-y-auto"></div>
    </div>
</div>

<!-- Modal Upload Bukti Transfer -->
<div id="modalUpload" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[2px] p-4">
    <div class="modal-dialog-panel w-full max-w-md bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="upload" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Upload Bukti Transfer</h3>
            </div>
            <button type="button" data-close-modal="modalUpload"
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="loadmodalUpload" class="p-4 max-h-[82vh] overflow-y-auto"></div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        function initFilterWidgets() {
            if (typeof flatpickr !== 'undefined') {
                flatpickr('.flatpickr-date', {
                    dateFormat: 'Y-m-d',
                    allowInput: false
                });
            }
            if ($.fn.select2) {
                $('#kode_cabang_search').select2({
                    placeholder: 'Semua Cabang',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $(document.body)
                });
            }
        }
        initFilterWidgets();

        function openV2Modal(id) {
            const $m = $('#' + id);
            $m.removeClass('hidden').addClass('flex');
            $('body').addClass('overflow-hidden');
        }

        function closeV2Modal(id) {
            const $m = $('#' + id);
            $m.addClass('hidden').removeClass('flex');
            if ($('#modal, #modalApprove, #modalDetailfaktur, #modalUpload').filter('.flex').length === 0) {
                $('body').removeClass('overflow-hidden');
            }
        }

        // Static backdrop pulse (anti-close on backdrop click)
        $('#modal, #modalApprove, #modalDetailfaktur, #modalUpload').on('click', function(e) {
            if (e.target === this) {
                const $panel = $(this).find('.modal-dialog-panel');
                $panel.addClass('scale-[1.01]');
                setTimeout(() => $panel.removeClass('scale-[1.01]'), 150);
            }
        });

        $(document).on('click', '[data-close-modal]', function() {
            closeV2Modal($(this).data('close-modal'));
        });

        function showModalSpinner($target) {
            $target.html(`
                <div class="flex items-center justify-center py-10 gap-2 text-xs text-slate-500">
                    <svg class="animate-spin h-4 w-4 text-[#284c9a]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    <span>Memuat data...</span>
                </div>
            `);
        }

        $('#btnCreate').on('click', function(e) {
            e.preventDefault();
            openV2Modal('modal');
            showModalSpinner($('#loadmodal'));
            $('#loadmodal').load('/pencairanprogram/create', function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });

        $(document).on('click', '.btnApprove', function(e) {
            e.preventDefault();
            const kode_pencairan = $(this).attr('kode_pencairan');
            openV2Modal('modalApprove');
            showModalSpinner($('#loadmodalApprove'));
            $('#loadmodalApprove').load(`/pencairanprogram/${kode_pencairan}/approve`, function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });

        $(document).on('click', '.btnUpload', function(e) {
            e.preventDefault();
            const kode_pencairan = $(this).attr('kode_pencairan');
            openV2Modal('modalUpload');
            showModalSpinner($('#loadmodalUpload'));
            $('#loadmodalUpload').load(`/pencairanprogram/${kode_pencairan}/upload`, function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });

        $(document).on('click', '.btnDetailfaktur', function(e) {
            e.preventDefault();
            const kode_pelanggan = $(this).attr('kode_pelanggan');
            const kode_pencairan = $(this).attr('kode_pencairan');
            openV2Modal('modalDetailfaktur');
            showModalSpinner($('#loadDetailfaktur'));
            $('#loadDetailfaktur').load(`/pencairanprogram/${kode_pelanggan}/${kode_pencairan}/detailfaktur`, function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });
    });
</script>
@endpush
