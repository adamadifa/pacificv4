@extends('layouts.app')
@section('titlepage', 'Monitoring Ajuan Program Kumulatif')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('programmarketing.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Program Marketing</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Ajuan Program Kumulatif</span>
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
                    <i data-lucide="layers" class="w-4 h-4"></i>
                </div>
                <div>
                    <h1 class="text-sm font-extrabold text-slate-800 dark:text-slate-100 leading-tight">Ajuan Program Kumulatif</h1>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Kelola pengajuan dan persetujuan program kumulatif pelanggan.</p>
                </div>
            </div>
            @can('ajuankumulatif.create')
                <button type="button" id="btnCreateKumulatif"
                    class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] active:scale-[0.98] text-white text-xs font-bold shadow-xs transition cursor-pointer shrink-0">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Data</span>
                </button>
            @endcan
        </div>

        <!-- Status Segmented Tabs -->
        <div class="flex items-center gap-1.5 flex-wrap">
            <a href="{{ request()->fullUrlWithQuery(['status' => '0']) }}"
               class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold transition {{ Request('status') == '0' || Request('status') == '' ? 'bg-amber-500 text-white shadow-xs' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200/70' }}">
                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                <span>Pending</span>
                @if ($pendingCount > 0)
                    <span class="px-1.5 py-0.2 rounded-full {{ Request('status') == '0' || Request('status') == '' ? 'bg-white/25 text-white' : 'bg-rose-500 text-white' }} text-[10px] font-mono-num">{{ $pendingCount }}</span>
                @endif
            </a>
            <a href="{{ request()->fullUrlWithQuery(['status' => '1']) }}"
               class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold transition {{ Request('status') == '1' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200/70' }}">
                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                <span>Disetujui</span>
            </a>
            <a href="{{ request()->fullUrlWithQuery(['status' => '2']) }}"
               class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold transition {{ Request('status') == '2' ? 'bg-rose-600 text-white shadow-xs' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200/70' }}">
                <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                <span>Ditolak</span>
            </a>
        </div>

        <!-- Filter Form (No-Label Standard V2) -->
        <form action="{{ route('ajuankumulatif.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2">
            <input type="hidden" name="status" value="{{ Request('status') ?? '0' }}">

            @hasanyrole($roles_show_cabang)
                <div class="lg:col-span-4 relative">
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

            <div class="{{ auth()->user()->hasAnyRole($roles_show_cabang) ? 'lg:col-span-3' : 'lg:col-span-5' }} relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="dari" id="dari_search" value="{{ Request('dari') }}" readonly placeholder="Dari Tanggal"
                    class="flatpickr-date w-full h-[36px] pl-8 pr-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 cursor-pointer">
            </div>

            <div class="{{ auth()->user()->hasAnyRole($roles_show_cabang) ? 'lg:col-span-3' : 'lg:col-span-5' }} relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="sampai" id="sampai_search" value="{{ Request('sampai') }}" readonly placeholder="Sampai Tanggal"
                    class="flatpickr-date w-full h-[36px] pl-8 pr-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 cursor-pointer">
            </div>

            <div class="lg:col-span-2">
                <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    <span>Cari Data</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Card List -->
    <div class="space-y-2.5">
        @forelse ($ajuankumulatif as $d)
            @php
                $accentBorder = $d->status == '1'
                    ? 'border-l-emerald-500'
                    : ($d->status == '2' ? 'border-l-rose-500' : 'border-l-amber-500');
            @endphp
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 border-l-4 {{ $accentBorder }} px-4 py-3 shadow-2xs hover:shadow-md hover:border-slate-300 dark:hover:border-slate-700 transition-all">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-center">
                    <!-- No Pengajuan, Cabang & Tanggal -->
                    <div class="lg:col-span-5 flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-[#284c9a]/10 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center shrink-0">
                            <i data-lucide="file-text" class="w-4.5 h-4.5"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-sm font-extrabold font-mono-num text-[#284c9a] dark:text-blue-400">#{{ $d->no_pengajuan }}</span>
                                <span class="px-2 py-0.5 rounded-md bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-300 text-[10.5px] font-bold uppercase tracking-wide">
                                    {{ strtoupper($d->nama_cabang) }}
                                </span>
                            </div>
                            <div class="flex items-center gap-3 text-[11px] text-slate-500 dark:text-slate-400 mt-1">
                                <span class="inline-flex items-center gap-1">
                                    <i data-lucide="calendar" class="w-3 h-3"></i>
                                    {{ formatIndo($d->tanggal) }}
                                </span>
                                @if (!empty($d->nomor_dokumen) && $d->nomor_dokumen !== '-')
                                    <span class="inline-flex items-center gap-1 font-mono-num">
                                        <i data-lucide="hash" class="w-3 h-3"></i>
                                        {{ $d->nomor_dokumen }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Persetujuan Hirarki -->
                    <div class="lg:col-span-3 flex items-center gap-3">
                        <div class="text-center">
                            <span class="block text-[9.5px] font-bold text-slate-400 mb-0.5">OM</span>
                            @if (empty($d->om))
                                <span class="w-5 h-5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 inline-flex items-center justify-center"><i data-lucide="clock" class="w-3 h-3"></i></span>
                            @else
                                <span class="w-5 h-5 rounded-full bg-emerald-600 text-white inline-flex items-center justify-center"><i data-lucide="check" class="w-3 h-3"></i></span>
                            @endif
                        </div>
                        <div class="text-center">
                            <span class="block text-[9.5px] font-bold text-slate-400 mb-0.5">RSM</span>
                            @if (empty($d->rsm))
                                <span class="w-5 h-5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 inline-flex items-center justify-center"><i data-lucide="clock" class="w-3 h-3"></i></span>
                            @else
                                <span class="w-5 h-5 rounded-full bg-emerald-600 text-white inline-flex items-center justify-center"><i data-lucide="check" class="w-3 h-3"></i></span>
                            @endif
                        </div>
                        <div class="text-center">
                            <span class="block text-[9.5px] font-bold text-slate-400 mb-0.5">GM</span>
                            @if (empty($d->gm))
                                <span class="w-5 h-5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 inline-flex items-center justify-center"><i data-lucide="clock" class="w-3 h-3"></i></span>
                            @else
                                <span class="w-5 h-5 rounded-full bg-emerald-600 text-white inline-flex items-center justify-center"><i data-lucide="check" class="w-3 h-3"></i></span>
                            @endif
                        </div>
                        <div class="text-center">
                            <span class="block text-[9.5px] font-bold text-slate-400 mb-0.5">DIR</span>
                            @if (empty($d->direktur))
                                <span class="w-5 h-5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 inline-flex items-center justify-center"><i data-lucide="clock" class="w-3 h-3"></i></span>
                            @else
                                <span class="w-5 h-5 rounded-full bg-emerald-600 text-white inline-flex items-center justify-center"><i data-lucide="check" class="w-3 h-3"></i></span>
                            @endif
                        </div>
                    </div>

                    <!-- Overall Status & Actions -->
                    <div class="lg:col-span-4 flex flex-wrap items-center justify-between lg:justify-end gap-2">
                        <div>
                            @if ($d->status == '0')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 text-[11px] font-bold">
                                    <i data-lucide="clock" class="w-3 h-3"></i>Pending
                                </span>
                            @elseif ($d->status == '1')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 text-[11px] font-bold">
                                    <i data-lucide="check-check" class="w-3 h-3"></i>Disetujui
                                </span>
                            @elseif ($d->status == '2')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 text-[11px] font-bold">
                                    <i data-lucide="x-circle" class="w-3 h-3"></i>Ditolak
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center gap-1.5 pl-2 border-l border-slate-100 dark:border-slate-800">
                            @can('ajuankumulatif.approve')
                                @if (
                                    ($user->hasRole('operation manager') && $d->rsm == null) ||
                                    ($user->hasRole('regional sales manager') && $d->gm == null) ||
                                    ($user->hasRole('gm marketing') && $d->direktur == null) ||
                                    $user->hasRole(['super admin', 'direktur'])
                                )
                                    <button type="button" title="Approve / Review"
                                        class="btnApproveKumulatif inline-flex items-center gap-1 h-[30px] px-2.5 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100 text-xs font-bold transition cursor-pointer"
                                        data-no-pengajuan="{{ Crypt::encrypt($d->no_pengajuan) }}">
                                        <i data-lucide="check-square" class="w-3.5 h-3.5"></i>
                                        <span>Approve</span>
                                    </button>
                                @endif
                            @endcan

                            @can('ajuankumulatif.edit')
                                <a href="{{ route('ajuankumulatif.setajuankumulatif', Crypt::encrypt($d->no_pengajuan)) }}" title="Atur Ajuan"
                                   class="inline-flex items-center gap-1 h-[30px] px-2.5 rounded-lg bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-300 hover:bg-blue-100 text-xs font-bold transition">
                                    <i data-lucide="settings" class="w-3.5 h-3.5"></i>
                                    <span>Atur</span>
                                </a>
                            @endcan

                            @can('ajuankumulatif.delete')
                                @if ($user->hasRole(['operation manager', 'sales marketing manager']) && $d->rsm == null)
                                    <form method="POST" name="deleteform" class="inline-flex m-0 p-0 deleteform"
                                          action="{{ route('ajuankumulatif.delete', Crypt::encrypt($d->no_pengajuan)) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" title="Hapus"
                                            class="delete-confirm w-[30px] h-[30px] rounded-lg bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 hover:bg-rose-100 flex items-center justify-center transition cursor-pointer">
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
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-8 text-center text-xs text-slate-400">
                Tidak ada data ajuan program kumulatif ditemukan.
            </div>
        @endforelse
    </div>

    @if ($ajuankumulatif->hasPages())
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 px-4 py-3 shadow-2xs">
            {{ $ajuankumulatif->links('v2.components.pagination') }}
        </div>
    @endif
</div>

<!-- MODAL CREATE KUMULATIF -->
<div id="modalCreateKumulatif" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="w-full max-w-lg rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="file-plus-2" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Buat Ajuan Program Kumulatif</h3>
            </div>
            <button type="button" data-close-modal="modalCreateKumulatif"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalContentCreateKumulatif" class="p-4 max-h-[85vh] overflow-y-auto"></div>
    </div>
</div>

<!-- MODAL APPROVE KUMULATIF -->
<div id="modalApproveKumulatif" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="w-full max-w-5xl rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="check-square" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Approve Ajuan Program Kumulatif</h3>
            </div>
            <button type="button" data-close-modal="modalApproveKumulatif"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalContentApproveKumulatif" class="p-4 max-h-[85vh] overflow-y-auto"></div>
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

        $("#modalCreateKumulatif, #modalApproveKumulatif").on("click", function(e) {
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
                const $active = $("#modalCreateKumulatif, #modalApproveKumulatif").not(".hidden");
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

        $("#btnCreateKumulatif").on("click", function() {
            openV2Modal($("#modalCreateKumulatif"), $("#modalContentCreateKumulatif"), "/ajuankumulatif/create");
        });

        $(document).on("click", ".btnApproveKumulatif", function(e) {
            e.preventDefault();
            const no_pengajuan = $(this).data("no-pengajuan");
            openV2Modal($("#modalApproveKumulatif"), $("#modalContentApproveKumulatif"), "/ajuankumulatif/" + no_pengajuan + "/approve");
        });
    });
</script>
@endpush
