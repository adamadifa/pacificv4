@extends('layouts.app')
@section('titlepage', 'Pencairan Simpanan Kumulatif')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('programmarketing.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Program Marketing</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Pencairan Simpanan Kumulatif</span>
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

    <!-- Header & Filter Card -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs space-y-3">
        <div class="flex items-center gap-2 pb-2.5 border-b border-slate-100 dark:border-slate-800">
            <div class="w-8 h-8 rounded-lg bg-[#284c9a]/10 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center shrink-0">
                <i data-lucide="banknote" class="w-4 h-4"></i>
            </div>
            <div>
                <h1 class="text-sm font-bold text-slate-800 dark:text-slate-100">Pencairan Simpanan Kumulatif</h1>
                <p class="text-[11px] text-slate-500 dark:text-slate-400">Monitoring pengajuan dan persetujuan pencairan simpanan kumulatif pelanggan.</p>
            </div>
        </div>

        @hasanyrole($roles_show_cabang)
            <form action="{{ URL::current() }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                <div class="sm:col-span-9 relative">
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

                <div class="sm:col-span-3 flex items-center gap-1.5">
                    <button type="submit"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 h-[36px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        <span>Tampilkan Data</span>
                    </button>
                    @if (Request('kode_cabang'))
                        <a href="{{ URL::current() }}" title="Reset Filter"
                           class="inline-flex items-center justify-center w-[36px] h-[36px] rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-500 hover:text-rose-600 hover:border-rose-300 transition">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        </a>
                    @endif
                </div>
            </form>
        @endhasanyrole
    </div>

    <!-- Data Table Card -->
    @php $totalData = method_exists($pencairan, 'total') ? $pencairan->total() : $pencairan->count(); @endphp
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs whitespace-nowrap border-collapse">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="9" class="px-3.5 py-2 text-left">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="receipt" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span class="text-xs font-bold text-white">Daftar Pengajuan Pencairan Simpanan</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-white/15 text-white text-[10px] font-bold font-mono-num">
                                    {{ formatAngka($totalData) }} Data
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                        <th class="py-2 px-3 text-left">No. Ajuan</th>
                        <th class="py-2 px-3 text-left">Kode</th>
                        <th class="py-2 px-3 text-left min-w-[180px]">Nama Pelanggan</th>
                        <th class="py-2 px-3 text-left min-w-[140px]">Salesman</th>
                        <th class="py-2 px-3 text-right">Jumlah</th>
                        <th class="py-2 px-3 text-center">Metode Bayar</th>
                        <th class="py-2 px-3 text-center">Status</th>
                        <th class="py-2 px-3 text-center">Bukti</th>
                        <th class="py-2 px-3 text-center w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                    @forelse ($pencairan as $d)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition">
                            <td class="py-1.5 px-3 font-mono-num font-bold text-slate-800 dark:text-slate-100">{{ $d->kode_pencairan }}</td>
                            <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-700 dark:text-slate-200">{{ $d->kode_pelanggan }}</td>
                            <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d->nama_pelanggan }}</td>
                            <td class="py-1.5 px-3 text-slate-600 dark:text-slate-300">{{ $d->nama_salesman }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400">{{ formatAngka($d->jumlah) }}</td>
                            <td class="py-1.5 px-3 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-[10px] font-bold">
                                    {{ $d->metode_pembayaran == 'TF' ? 'Transfer' : ($d->metode_pembayaran == 'TN' ? 'Tunai' : $d->metode_pembayaran) }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                @if ($d->status == 0)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-amber-300 border border-amber-200/80 dark:border-amber-800 text-[10px] font-bold">
                                        <i data-lucide="clock" class="w-2.5 h-2.5"></i>
                                        <span>Pending</span>
                                    </span>
                                @elseif ($d->status == 1)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-800 text-[10px] font-bold">
                                        <i data-lucide="check" class="w-2.5 h-2.5"></i>
                                        <span>Disetujui</span>
                                    </span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                @if (!empty($d->bukti))
                                    <a href="{{ url($d->bukti) }}" target="_blank"
                                       class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-800 text-[10px] font-bold hover:bg-emerald-100 transition">
                                        <i data-lucide="receipt" class="w-2.5 h-2.5"></i>
                                        <span>Lihat</span>
                                    </a>
                                @else
                                    <span class="text-[11px] text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    @if ($d->status == 0 && auth()->user()->hasRole(['kepala admin', 'super admin', 'operation manager', 'sales marketing manager']))
                                        <form method="POST" name="deleteform" class="inline-flex m-0 p-0 deleteform"
                                              action="{{ route('pencairanprogram.deletepencairansimpanan', Crypt::encrypt($d->kode_pencairan)) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="delete-confirm w-6 h-6 rounded-md bg-rose-50 dark:bg-rose-950/50 hover:bg-rose-100 dark:hover:bg-rose-900/60 text-rose-600 dark:text-rose-400 inline-flex items-center justify-center transition cursor-pointer"
                                                    title="Hapus Pengajuan">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    @endif

                                    @if (auth()->user()->hasRole(['manager keuangan', 'staff keuangan', 'super admin']))
                                        <a href="{{ route('pencairanprogram.cetakpencairansimpanan', Crypt::encrypt($d->kode_pencairan)) }}"
                                           target="_blank"
                                           class="w-6 h-6 rounded-md bg-slate-100 dark:bg-slate-800 hover:bg-blue-50 dark:hover:bg-blue-950/60 text-slate-600 dark:text-slate-300 hover:text-[#284c9a] inline-flex items-center justify-center transition"
                                           title="Cetak">
                                            <i data-lucide="printer" class="w-3 h-3"></i>
                                        </a>
                                        <button type="button"
                                                class="btnApprove w-6 h-6 rounded-md bg-emerald-50 dark:bg-emerald-950/50 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 text-emerald-600 dark:text-emerald-400 inline-flex items-center justify-center transition cursor-pointer"
                                                kode_pencairan="{{ Crypt::encrypt($d->kode_pencairan) }}"
                                                title="Approve Pencairan Simpanan">
                                            <i data-lucide="check-square" class="w-3 h-3"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 px-3 text-center text-xs text-slate-400">
                                Belum ada pengajuan pencairan simpanan kumulatif.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pencairan->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $pencairan->links('v2.components.pagination') }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Approve Pencairan Simpanan -->
<div id="modalApprove" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[2px] p-4">
    <div class="modal-dialog-panel w-full max-w-lg bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="check-square" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Approve Pencairan Simpanan</h3>
            </div>
            <button type="button" data-close-modal="modalApprove"
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="loadmodalapprove" class="p-4 max-h-[85vh] overflow-y-auto"></div>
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

        function openV2Modal(id) {
            $('#' + id).removeClass('hidden').addClass('flex');
            $('body').addClass('overflow-hidden');
        }

        function closeV2Modal(id) {
            $('#' + id).addClass('hidden').removeClass('flex');
            $('body').removeClass('overflow-hidden');
        }

        $('#modalApprove').on('click', function(e) {
            if (e.target === this) {
                const $panel = $(this).find('.modal-dialog-panel');
                $panel.addClass('scale-[1.01]');
                setTimeout(() => $panel.removeClass('scale-[1.01]'), 150);
            }
        });

        $(document).on('click', '[data-close-modal]', function() {
            closeV2Modal($(this).data('close-modal'));
        });

        $(document).on('click', '.btnApprove', function(e) {
            e.preventDefault();
            const kode_pencairan = $(this).attr('kode_pencairan');
            openV2Modal('modalApprove');
            $('#loadmodalapprove').html(`
                <div class="flex items-center justify-center py-10 gap-2 text-xs text-slate-500">
                    <svg class="animate-spin h-4 w-4 text-[#284c9a]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    <span>Memuat data...</span>
                </div>
            `);
            $('#loadmodalapprove').load(`/pencairanprogram/${kode_pencairan}/approvepencairansimpanan`, function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });
    });
</script>
@endpush
