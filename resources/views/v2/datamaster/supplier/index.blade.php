@extends('layouts.app')
@section('titlepage', 'Supplier')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-slate-400">Data Master</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Supplier</span>
    </div>
@endsection

@section('content')
@php
    $totalSupplier = method_exists($supplier, 'total') ? $supplier->total() : $supplier->count();
@endphp

<div class="w-full space-y-3.5">
    <!-- PAGE TITLE BAR & ACTION BUTTONS -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <div>
            <h3 class="text-base font-black text-slate-900 dark:text-white leading-tight">Supplier</h3>
            <p class="text-[11px] text-slate-400 mt-0.5">Mengelola daftar pemasok dan mitra bisnis.</p>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            @can('supplier.create')
                <button type="button" id="btncreateSupplier"
                    class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold transition shadow-xs cursor-pointer shrink-0">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Supplier</span>
                </button>
            @endcan
        </div>
    </div>

    <!-- FILTER CARD (NO-LABEL V2) -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs">
        <form action="{{ route('supplier.index') }}" method="GET" autocomplete="off">
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                <div class="sm:col-span-10 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="text" name="nama_supplier" id="nama_supplier_search" value="{{ Request('nama_supplier') }}"
                        placeholder="Cari Nama Supplier..."
                        class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                </div>

                <div class="sm:col-span-2 flex items-center gap-1.5">
                    <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-1.5 h-[36px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        <span>Cari</span>
                    </button>
                    @if (request()->filled('nama_supplier'))
                        <a href="{{ route('supplier.index') }}" title="Reset Filter"
                            class="inline-flex items-center justify-center h-[36px] w-[36px] rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition shrink-0">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- DATA TABLE SECTION (STANDARD V2 PACIFIC NAVY, ~36PX ROW) -->
    <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse whitespace-nowrap">
                <thead>
                    <!-- Row 1: Table Title Strip -->
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="8" class="px-3.5 py-2 font-bold uppercase tracking-wider text-xs border-none">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="store" class="w-4 h-4 text-blue-200"></i>
                                    <span>Daftar Supplier</span>
                                </div>
                                <span class="text-[11px] font-normal font-mono-num text-white/75">
                                    Total: {{ number_format($totalSupplier, 0, ',', '.') }} Supplier
                                </span>
                            </div>
                        </th>
                    </tr>
                    <!-- Row 2: Column Headers -->
                    <tr class="bg-[#1e3a78] text-white text-[11px]">
                        <th class="py-2 px-3 text-center font-bold uppercase tracking-wider text-white/90 w-10">NO</th>
                        <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 w-24">KODE</th>
                        <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 min-w-[200px]">NAMA SUPPLIER</th>
                        <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 min-w-[220px]">ALAMAT</th>
                        <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 min-w-[140px]">CONTACT PERSON</th>
                        <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 w-32">NO. HP</th>
                        <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 w-36">NO. REKENING</th>
                        <th class="py-2 px-3 text-center font-bold uppercase tracking-wider text-white/90 sticky right-0 z-20 bg-[#1e3a78] shadow-[-1px_0_0_0_rgba(255,255,255,0.1)] w-24">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 bg-white dark:bg-slate-900">
                    @forelse ($supplier as $d)
                        @php
                            $rowNumber = method_exists($supplier, 'firstItem') && $supplier->firstItem()
                                ? $supplier->firstItem() + $loop->index
                                : $loop->iteration;
                        @endphp
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition">
                            <td class="py-1.5 px-3 text-center text-slate-400 font-mono-num text-[11px]">
                                {{ $rowNumber }}
                            </td>
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">
                                {{ $d->kode_supplier }}
                            </td>
                            <td class="py-1.5 px-3 font-semibold text-slate-800 dark:text-slate-200 max-w-[260px] truncate" title="{{ textupperCase($d->nama_supplier) }}">
                                {{ textupperCase($d->nama_supplier) }}
                            </td>
                            <td class="py-1.5 px-3 text-slate-600 dark:text-slate-400 max-w-[280px] truncate" title="{{ textCamelCase($d->alamat_supplier) }}">
                                {{ $d->alamat_supplier ? textCamelCase($d->alamat_supplier) : '-' }}
                            </td>
                            <td class="py-1.5 px-3 text-slate-700 dark:text-slate-300">
                                {{ strip_tags($d->contact_person) ?: '-' }}
                            </td>
                            <td class="py-1.5 px-3 font-mono-num text-slate-600 dark:text-slate-300">
                                {{ $d->no_hp_supplier ?: '-' }}
                            </td>
                            <td class="py-1.5 px-3 font-mono-num text-slate-600 dark:text-slate-300">
                                {{ $d->no_rekening_supplier ?: '-' }}
                            </td>
                            <td class="py-1.5 px-3 text-center sticky right-0 z-10 bg-white dark:bg-slate-900 shadow-[-1px_0_0_0_rgba(226,232,240,0.8)] dark:shadow-[-1px_0_0_0_rgba(30,41,59,0.8)]">
                                <div class="flex items-center justify-center gap-1">
                                    @can('supplier.edit')
                                        <button type="button"
                                            class="editSupplier w-6 h-6 rounded-md bg-blue-50 hover:bg-blue-100 text-[#284c9a] dark:bg-blue-950/50 dark:hover:bg-blue-900/50 dark:text-blue-400 inline-flex items-center justify-center transition cursor-pointer"
                                            kode_supplier="{{ Crypt::encrypt($d->kode_supplier) }}" title="Edit Supplier">
                                            <i data-lucide="edit" class="w-3 h-3"></i>
                                        </button>
                                    @endcan

                                    @can('supplier.delete')
                                        <form method="POST" class="inline-flex m-0 p-0 deleteform"
                                            action="{{ route('supplier.delete', Crypt::encrypt($d->kode_supplier)) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="delete-confirm w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 dark:bg-rose-950/50 dark:hover:bg-rose-900/50 dark:text-rose-400 inline-flex items-center justify-center transition cursor-pointer"
                                                title="Hapus Supplier">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-slate-400 dark:text-slate-500">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i data-lucide="store" class="w-8 h-8 stroke-1 text-slate-300 dark:text-slate-600"></i>
                                    <span class="text-xs font-medium">Belum ada data supplier</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($supplier->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $supplier->links('v2.components.pagination') }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Tambah Supplier -->
<div id="mdlcreateSupplier" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[2px] p-4">
    <div class="modal-dialog-panel w-full max-w-xl bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="store" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Tambah Supplier</h3>
            </div>
            <button type="button" data-close-modal="mdlcreateSupplier"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="loadcreateSupplier" class="p-4 max-h-[85vh] overflow-y-auto"></div>
    </div>
</div>

<!-- Modal Edit Supplier -->
<div id="mdleditSupplier" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[2px] p-4">
    <div class="modal-dialog-panel w-full max-w-xl bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="edit" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Edit Supplier</h3>
            </div>
            <button type="button" data-close-modal="mdleditSupplier"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="loadeditSupplier" class="p-4 max-h-[85vh] overflow-y-auto"></div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        function openV2Modal(id) {
            $('#' + id).removeClass('hidden').addClass('flex');
            $('body').addClass('overflow-hidden');
        }

        function closeV2Modal(id) {
            $('#' + id).addClass('hidden').removeClass('flex');
            if ($('#mdlcreateSupplier.flex, #mdleditSupplier.flex').length === 0) {
                $('body').removeClass('overflow-hidden');
            }
        }

        $('#mdlcreateSupplier, #mdleditSupplier').on('click', function(e) {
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
                    <span>Memuat formulir...</span>
                </div>
            `);
        }

        $('#btncreateSupplier').on('click', function(e) {
            e.preventDefault();
            openV2Modal('mdlcreateSupplier');
            showModalSpinner($('#loadcreateSupplier'));
            $('#loadcreateSupplier').load("{{ route('supplier.create', [], false) }}", function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });

        $(document).on('click', '.editSupplier', function(e) {
            e.preventDefault();
            const kode_supplier = $(this).attr('kode_supplier');
            openV2Modal('mdleditSupplier');
            showModalSpinner($('#loadeditSupplier'));
            $('#loadeditSupplier').load(`/supplier/${kode_supplier}/edit`, function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });

        $(document).on('click', '.delete-confirm', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            Swal.fire({
                title: 'Hapus Supplier?',
                text: 'Data supplier yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
