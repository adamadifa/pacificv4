@extends('layouts.app')
@section('titlepage', 'Saldo Simpanan Kumulatif')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('programmarketing.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Program Marketing</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Saldo Simpanan Kumulatif</span>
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

    <!-- Header & Filter Card (No-Label V2) -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs space-y-3">
        <div class="flex items-center gap-2 pb-2.5 border-b border-slate-100 dark:border-slate-800">
            <div class="w-8 h-8 rounded-lg bg-[#284c9a]/10 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center shrink-0">
                <i data-lucide="wallet" class="w-4 h-4"></i>
            </div>
            <div>
                <h1 class="text-sm font-bold text-slate-800 dark:text-slate-100">Saldo Simpanan Kumulatif</h1>
                <p class="text-[11px] text-slate-500 dark:text-slate-400">Monitoring saldo simpanan pelanggan dari program kumulatif.</p>
            </div>
        </div>

        <form action="{{ URL::current() }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
            @hasanyrole($roles_show_cabang)
                <div class="sm:col-span-4 relative">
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

            <div class="{{ auth()->user()->hasAnyRole($roles_show_cabang) ? 'sm:col-span-5' : 'sm:col-span-9' }} relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="user" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="nama_pelanggan" id="nama_pelanggan_search" value="{{ Request('nama_pelanggan') }}"
                       placeholder="Cari Nama Pelanggan..."
                       class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
            </div>

            <div class="sm:col-span-3 flex items-center gap-1.5">
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-1.5 h-[36px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    <span>Tampilkan Data</span>
                </button>
                @if (Request('kode_cabang') || Request('nama_pelanggan'))
                    <a href="{{ URL::current() }}" title="Reset Filter"
                       class="inline-flex items-center justify-center w-[36px] h-[36px] rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-500 hover:text-rose-600 hover:border-rose-300 transition">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Data Table Card -->
    @php $totalData = method_exists($saldosimpanan, 'total') ? $saldosimpanan->total() : $saldosimpanan->count(); @endphp
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs whitespace-nowrap border-collapse">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="9" class="px-3.5 py-2 text-left">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="piggy-bank" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span class="text-xs font-bold text-white">Daftar Saldo Simpanan Pelanggan</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-white/15 text-white text-[10px] font-bold font-mono-num">
                                    {{ formatAngka($totalData) }} Data
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                        <th class="py-2 px-3 text-center w-10">No</th>
                        <th class="py-2 px-3 text-left">Kode</th>
                        <th class="py-2 px-3 text-left min-w-[180px]">Nama Pelanggan</th>
                        <th class="py-2 px-3 text-left min-w-[140px]">Salesman</th>
                        <th class="py-2 px-3 text-left min-w-[120px]">Wilayah</th>
                        <th class="py-2 px-3 text-right">Jumlah</th>
                        <th class="py-2 px-3 text-right">Dicairkan</th>
                        <th class="py-2 px-3 text-right">Saldo</th>
                        <th class="py-2 px-3 text-center w-20">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                    @forelse ($saldosimpanan as $d)
                        @php $saldo = ($d->total_reward ?? 0) - ($d->total_pencairan ?? 0); @endphp
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition">
                            <td class="py-1.5 px-3 text-center text-slate-500 font-mono-num">{{ $loop->iteration }}</td>
                            <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-700 dark:text-slate-200">{{ $d->kode_pelanggan }}</td>
                            <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d->nama_pelanggan }}</td>
                            <td class="py-1.5 px-3 text-slate-600 dark:text-slate-300">{{ $d->nama_salesman }}</td>
                            <td class="py-1.5 px-3 text-slate-600 dark:text-slate-300">{{ $d->nama_wilayah }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($d->total_reward) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-amber-600 dark:text-amber-400">{{ formatAngka($d->total_pencairan) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400">{{ formatAngka($saldo) }}</td>
                            <td class="py-1.5 px-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <button type="button"
                                            class="btnShow w-6 h-6 rounded-md bg-blue-50 dark:bg-blue-950/60 hover:bg-blue-100 dark:hover:bg-blue-900/60 text-[#284c9a] dark:text-blue-300 inline-flex items-center justify-center transition cursor-pointer"
                                            kode_pelanggan="{{ Crypt::encrypt($d->kode_pelanggan) }}"
                                            title="Detail Simpanan Kumulatif">
                                        <i data-lucide="file-text" class="w-3 h-3"></i>
                                    </button>
                                    <button type="button"
                                            class="btnCairkan w-6 h-6 rounded-md bg-emerald-50 dark:bg-emerald-950/50 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 text-emerald-600 dark:text-emerald-400 inline-flex items-center justify-center transition cursor-pointer"
                                            kode_pelanggan="{{ Crypt::encrypt($d->kode_pelanggan) }}"
                                            title="Cairkan Simpanan Kumulatif">
                                        <i data-lucide="external-link" class="w-3 h-3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 px-3 text-center text-xs text-slate-400">
                                Tidak ada data saldo simpanan ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($saldosimpanan->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $saldosimpanan->links('v2.components.pagination') }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Detail / Cairkan Simpanan -->
<div id="modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[2px] p-4">
    <div class="modal-dialog-panel w-full max-w-2xl bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="wallet" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 id="modalTitle" class="text-sm font-bold text-slate-800 dark:text-slate-100">Detail Simpanan</h3>
            </div>
            <button type="button" data-close-modal="modal"
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="loadmodal" class="p-4 max-h-[85vh] overflow-y-auto"></div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        if ($.fn.select2 && $('#kode_cabang_search').length) {
            $('#kode_cabang_search').select2({
                placeholder: 'Semua Cabang',
                allowClear: true,
                width: '100%',
                dropdownParent: $(document.body)
            });
        }

        function openV2Modal(id, title) {
            $('#modalTitle').text(title);
            $('#' + id).removeClass('hidden').addClass('flex');
            $('body').addClass('overflow-hidden');
        }

        function closeV2Modal(id) {
            $('#' + id).addClass('hidden').removeClass('flex');
            $('body').removeClass('overflow-hidden');
        }

        $('#modal').on('click', function(e) {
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

        $(document).on('click', '.btnShow', function(e) {
            e.preventDefault();
            const kode_pelanggan = $(this).attr('kode_pelanggan');
            openV2Modal('modal', 'Detail Simpanan Kumulatif');
            showModalSpinner($('#loadmodal'));
            $('#loadmodal').load(`/pencairanprogram/${kode_pelanggan}/getdetailsimpanan`, function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });

        $(document).on('click', '.btnCairkan', function(e) {
            e.preventDefault();
            const kode_pelanggan = $(this).attr('kode_pelanggan');
            openV2Modal('modal', 'Cairkan Simpanan Kumulatif');
            showModalSpinner($('#loadmodal'));
            $('#loadmodal').load(`/pencairanprogram/${kode_pelanggan}/createpencairansimpanan`, function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });
    });
</script>
@endpush
