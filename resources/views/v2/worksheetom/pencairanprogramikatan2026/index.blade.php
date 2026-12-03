@extends('layouts.app')
@section('titlepage', 'Pencairan Program Marketing 2026')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('programikatan2026.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Program Ikatan 2026</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Pencairan 2026</span>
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

    <!-- Action Bar, Status Tabs & Filter Card -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 pb-2.5 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-[#284c9a]/10 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center shrink-0">
                    <i data-lucide="coins" class="w-4 h-4"></i>
                </div>
                <div>
                    <h1 class="text-sm font-extrabold text-slate-800 dark:text-slate-100 leading-tight">Pencairan Program Marketing 2026</h1>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Kelola pengajuan pencairan reward program ikatan tahun 2026.</p>
                </div>
            </div>
            @can('pencairanprogramikatan2026.create')
                <button type="button" id="btnCreatePencairan2026"
                    class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] active:scale-[0.98] text-white text-xs font-bold shadow-xs transition cursor-pointer shrink-0">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Buat Pencairan</span>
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
        <form action="{{ route('pencairanprogramikatan2026.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2">
            <input type="hidden" name="status" value="{{ Request('status') ?? '0' }}">

            <div class="{{ auth()->user()->hasAnyRole($roles_access_all_cabang) ? 'lg:col-span-3' : 'lg:col-span-5' }} relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="dari" id="dari_search" value="{{ Request('dari') }}" readonly placeholder="Dari Tanggal"
                    class="flatpickr-date w-full h-[36px] pl-8 pr-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 cursor-pointer">
            </div>

            <div class="{{ auth()->user()->hasAnyRole($roles_access_all_cabang) ? 'lg:col-span-3' : 'lg:col-span-5' }} relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="sampai" id="sampai_search" value="{{ Request('sampai') }}" readonly placeholder="Sampai Tanggal"
                    class="flatpickr-date w-full h-[36px] pl-8 pr-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 cursor-pointer">
            </div>

            @hasanyrole($roles_access_all_cabang)
                <div class="lg:col-span-4 relative">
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
        @forelse ($pencairanprogramikatan as $d)
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs hover:shadow-md hover:border-slate-300 dark:hover:border-slate-700 transition-all">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-center">
                    <!-- Kode Pencairan & Tanggal -->
                    <div class="lg:col-span-2">
                        <span class="block text-sm font-extrabold font-mono-num text-[#284c9a] dark:text-blue-400">#{{ $d->kode_pencairan }}</span>
                        <div class="flex items-center gap-1 text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                            <i data-lucide="calendar" class="w-3 h-3"></i>
                            <span>{{ formatIndo($d->tanggal) }}</span>
                        </div>
                    </div>

                    <!-- Program & Cabang -->
                    <div class="lg:col-span-3 min-w-0">
                        <div class="text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-100 truncate" title="{{ $d->nama_program }}">
                            {{ $d->nama_program }}
                        </div>
                        <div class="text-[11px] font-semibold uppercase text-slate-500 dark:text-slate-400 mt-0.5">
                            {{ $d->nama_cabang }}
                        </div>
                    </div>

                    <!-- Semester & Tahun -->
                    <div class="lg:col-span-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-[11px] font-bold">
                            <i data-lucide="calendar-range" class="w-3 h-3 text-slate-400"></i>
                            Semester {{ $d->semester }} {{ $d->tahun }}
                        </span>
                    </div>

                    <!-- Approval Progress (OM, RSM, GM, DIR, KEU) -->
                    <div class="lg:col-span-3 flex items-center gap-2.5">
                        <!-- OM -->
                        <div class="text-center">
                            <span class="block text-[9.5px] font-bold text-slate-400 mb-0.5">OM</span>
                            @if (empty($d->om))
                                <span class="w-5 h-5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 inline-flex items-center justify-center"><i data-lucide="clock" class="w-3 h-3"></i></span>
                            @else
                                <span class="w-5 h-5 rounded-full bg-emerald-600 text-white inline-flex items-center justify-center"><i data-lucide="check" class="w-3 h-3"></i></span>
                            @endif
                        </div>
                        <!-- RSM -->
                        <div class="text-center">
                            <span class="block text-[9.5px] font-bold text-slate-400 mb-0.5">RSM</span>
                            @if (empty($d->rsm))
                                <span class="w-5 h-5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 inline-flex items-center justify-center"><i data-lucide="clock" class="w-3 h-3"></i></span>
                            @elseif (empty($d->gm) && $d->status == '2')
                                <span class="w-5 h-5 rounded-full bg-rose-600 text-white inline-flex items-center justify-center"><i data-lucide="x" class="w-3 h-3"></i></span>
                            @else
                                <span class="w-5 h-5 rounded-full bg-emerald-600 text-white inline-flex items-center justify-center"><i data-lucide="check" class="w-3 h-3"></i></span>
                            @endif
                        </div>
                        <!-- GM -->
                        <div class="text-center">
                            <span class="block text-[9.5px] font-bold text-slate-400 mb-0.5">GM</span>
                            @if (empty($d->gm))
                                <span class="w-5 h-5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 inline-flex items-center justify-center"><i data-lucide="clock" class="w-3 h-3"></i></span>
                            @elseif (empty($d->direktur) && $d->status == '2')
                                <span class="w-5 h-5 rounded-full bg-rose-600 text-white inline-flex items-center justify-center"><i data-lucide="x" class="w-3 h-3"></i></span>
                            @else
                                <span class="w-5 h-5 rounded-full bg-emerald-600 text-white inline-flex items-center justify-center"><i data-lucide="check" class="w-3 h-3"></i></span>
                            @endif
                        </div>
                        <!-- DIR -->
                        <div class="text-center">
                            <span class="block text-[9.5px] font-bold text-slate-400 mb-0.5">DIR</span>
                            @if (empty($d->direktur))
                                <span class="w-5 h-5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 inline-flex items-center justify-center"><i data-lucide="clock" class="w-3 h-3"></i></span>
                            @elseif ($d->status == '2')
                                <span class="w-5 h-5 rounded-full bg-rose-600 text-white inline-flex items-center justify-center"><i data-lucide="x" class="w-3 h-3"></i></span>
                            @else
                                <span class="w-5 h-5 rounded-full bg-emerald-600 text-white inline-flex items-center justify-center"><i data-lucide="check" class="w-3 h-3"></i></span>
                            @endif
                        </div>
                        <!-- KEU -->
                        <div class="text-center">
                            <span class="block text-[9.5px] font-bold text-slate-400 mb-0.5">KEU</span>
                            @if (empty($d->keuangan))
                                <span class="w-5 h-5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 inline-flex items-center justify-center"><i data-lucide="clock" class="w-3 h-3"></i></span>
                            @else
                                <span class="w-5 h-5 rounded-full bg-emerald-600 text-white inline-flex items-center justify-center"><i data-lucide="check" class="w-3 h-3"></i></span>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="lg:col-span-2 flex items-center justify-start lg:justify-end gap-1.5 flex-wrap">
                        <button type="button" title="Detail"
                            class="btnShowPencairan2026 w-7 h-7 rounded-lg bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400 hover:bg-sky-100 flex items-center justify-center transition cursor-pointer"
                            data-kode-pencairan="{{ Crypt::encrypt($d->kode_pencairan) }}">
                            <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                        </button>

                        <a href="{{ route('pencairanprogramikatan2026.cetak', Crypt::encrypt($d->kode_pencairan)) }}?export=true" target="_blank" title="Export Excel"
                           class="w-7 h-7 rounded-lg bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 hover:bg-teal-100 flex items-center justify-center transition">
                            <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i>
                        </a>

                        @if ($user->hasRole('super admin') || $user->can('ajuanprogramikatan.approve'))
                            @if (
                                ($user->hasRole('operation manager') && $d->rsm == null) ||
                                ($user->hasRole('regional sales manager') && $d->gm == null) ||
                                ($user->hasRole('gm marketing') && $d->direktur == null) ||
                                ($user->hasRole(['manager keuangan', 'staff keuangan']) && $d->status == 1) ||
                                $user->hasRole(['super admin', 'direktur'])
                            )
                                <button type="button" title="Approve"
                                    class="btnApprovePencairan2026 w-7 h-7 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 flex items-center justify-center transition cursor-pointer"
                                    data-kode-pencairan="{{ Crypt::encrypt($d->kode_pencairan) }}">
                                    <i data-lucide="check-square" class="w-3.5 h-3.5"></i>
                                </button>
                            @endif
                        @endif

                        @can('pencairanprogramikatan2026.edit')
                            <a href="{{ route('pencairanprogramikatan2026.setpencairan', Crypt::encrypt($d->kode_pencairan)) }}" title="Set Pencairan"
                               class="w-7 h-7 rounded-lg bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 hover:bg-blue-100 flex items-center justify-center transition">
                                <i data-lucide="settings" class="w-3.5 h-3.5"></i>
                            </a>
                        @endcan

                        @can('pencairanprogramikatan2026.delete')
                            @if ($d->status == '0')
                                <form method="POST" name="deleteform" class="inline-flex m-0 p-0 deleteform"
                                      action="{{ route('pencairanprogramikatan2026.delete', Crypt::encrypt($d->kode_pencairan)) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" title="Hapus"
                                        class="delete-confirm w-7 h-7 rounded-lg bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 hover:bg-rose-100 flex items-center justify-center transition cursor-pointer">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            @endif
                        @endcan
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-8 text-center text-xs text-slate-400">
                Belum ada data pencairan program marketing 2026 pada status ini.
            </div>
        @endforelse
    </div>

    @if ($pencairanprogramikatan->hasPages())
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 px-4 py-3 shadow-2xs">
            {{ $pencairanprogramikatan->links('v2.components.pagination') }}
        </div>
    @endif
</div>

<!-- MODAL CREATE PENCAIRAN 2026 -->
<div id="modalCreatePencairan2026" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="w-full max-w-lg rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="file-plus-2" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Buat Pencairan Program Ikatan 2026</h3>
            </div>
            <button type="button" data-close-modal="modalCreatePencairan2026"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalContentCreatePencairan2026" class="p-4 max-h-[85vh] overflow-y-auto"></div>
    </div>
</div>

<!-- MODAL DETAIL / APPROVE PENCAIRAN 2026 -->
<div id="modalDetailApprovePencairan2026" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="w-full max-w-6xl rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="check-square" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 id="modalDetailApprovePencairan2026Title" class="text-sm font-bold text-slate-800 dark:text-slate-100">Detail Pencairan Program Ikatan</h3>
            </div>
            <button type="button" data-close-modal="modalDetailApprovePencairan2026"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalContentDetailApprovePencairan2026" class="p-4 max-h-[86vh] overflow-y-auto"></div>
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

        $("#modalCreatePencairan2026, #modalDetailApprovePencairan2026").on("click", function(e) {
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
                const $active = $("#modalCreatePencairan2026, #modalDetailApprovePencairan2026").not(".hidden");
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

        $("#btnCreatePencairan2026").on("click", function() {
            openV2Modal($("#modalCreatePencairan2026"), $("#modalContentCreatePencairan2026"), "/pencairanprogramikatan2026/create");
        });

        $(document).on("click", ".btnApprovePencairan2026", function(e) {
            e.preventDefault();
            const kode_pencairan = $(this).data("kode-pencairan");
            $("#modalDetailApprovePencairan2026Title").text("Approve Pencairan Program Ikatan 2026");
            openV2Modal($("#modalDetailApprovePencairan2026"), $("#modalContentDetailApprovePencairan2026"), "/pencairanprogramikatan2026/" + kode_pencairan + "/approve");
        });

        $(document).on("click", ".btnShowPencairan2026", function(e) {
            e.preventDefault();
            const kode_pencairan = $(this).data("kode-pencairan");
            $("#modalDetailApprovePencairan2026Title").text("Detail Pencairan Program Ikatan 2026");
            openV2Modal($("#modalDetailApprovePencairan2026"), $("#modalContentDetailApprovePencairan2026"), "/pencairanprogramikatan2026/" + kode_pencairan + "/show");
        });
    });
</script>
@endpush
