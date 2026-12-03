@extends('layouts.app')
@section('titlepage', 'Upload Dok. Opname')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-slate-400">Worksheet OM</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Upload Dok. Opname</span>
    </div>
@endsection

@section('content')
<div class="space-y-4">
    <!-- Action Bar & Filter Card (No-Label V2) -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 pb-2.5 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-[#284c9a]/10 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center shrink-0">
                    <i data-lucide="folder-check" class="w-4 h-4"></i>
                </div>
                <div>
                    <h1 class="text-sm font-bold text-slate-800 dark:text-slate-100">Daftar Dokumen Opname</h1>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Upload, monitoring, dan persetujuan dokumen opname cabang.</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" id="btnCreate"
                        class="inline-flex items-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Upload Dok. Opname</span>
                </button>
            </div>
        </div>

        <form action="{{ route('worksheetom.dokumenopname') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
            <div class="sm:col-span-3 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="dari" id="dari_search" value="{{ Request('dari') ?? $dari }}"
                       placeholder="Dari Tanggal" readonly
                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
            </div>

            <div class="sm:col-span-3 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="sampai" id="sampai_search" value="{{ Request('sampai') ?? $sampai }}"
                       placeholder="Sampai Tanggal" readonly
                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
            </div>

            @hasanyrole($roles_show_cabang)
                <div class="sm:col-span-4 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-20">
                        <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="kode_cabang" id="kode_cabang_search" class="select2Kodecabang w-full">
                        <option value="">Semua Cabang</option>
                        @foreach ($cabang as $d)
                            <option value="{{ $d->kode_cabang }}" {{ Request('kode_cabang') == $d->kode_cabang ? 'selected' : '' }}>
                                {{ textUpperCase($d->nama_cabang) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endhasanyrole

            <div class="{{ auth()->user()->hasAnyRole($roles_show_cabang) ? 'sm:col-span-2' : 'sm:col-span-6' }} flex items-center gap-1.5">
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-1.5 h-[36px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    <span>Cari</span>
                </button>
                @if (Request('dari') || Request('sampai') || Request('kode_cabang'))
                    <a href="{{ route('worksheetom.dokumenopname') }}" title="Reset Filter"
                       class="inline-flex items-center justify-center w-[36px] h-[36px] rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-500 hover:text-rose-600 hover:border-rose-300 transition">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Card List -->
    <div class="space-y-2.5">
        @forelse ($dokumen_opname as $d)
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs hover:shadow-md transition">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <!-- Left: Branch, Date, Uploader -->
                    <div class="flex items-start sm:items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-lg bg-[#284c9a]/10 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center shrink-0">
                            <i data-lucide="building-2" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0 space-y-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-300 text-[10px] font-bold uppercase tracking-wider">
                                    {{ textUpperCase($d->nama_cabang) }}
                                </span>
                                <span class="text-xs font-bold text-slate-800 dark:text-slate-100">
                                    {{ formatIndo($d->tanggal) }}
                                </span>
                            </div>
                            <div class="flex items-center gap-1.5 text-[11px] text-slate-500 dark:text-slate-400">
                                <i data-lucide="user-check" class="w-3 h-3 text-slate-400"></i>
                                <span>Diupload oleh <strong class="text-slate-700 dark:text-slate-200">{{ $d->nama_uploader }}</strong></span>
                            </div>
                        </div>
                    </div>

                    <!-- Middle: Documents Uploaded -->
                    <div class="flex flex-wrap items-center gap-1.5">
                        @if (!empty($d->file_persediaan))
                            <a href="{{ url(Storage::url('dokumen_opname/' . $d->file_persediaan)) }}" target="_blank"
                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-blue-50 dark:bg-blue-950/60 hover:bg-blue-100 dark:hover:bg-blue-900/60 text-[#284c9a] dark:text-blue-300 border border-blue-200/80 dark:border-blue-800 text-[11px] font-bold transition">
                                <i data-lucide="box" class="w-3 h-3"></i>
                                <span>Persediaan</span>
                            </a>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-rose-50 dark:bg-rose-950/40 text-rose-500 dark:text-rose-400 border border-rose-200/60 dark:border-rose-900/60 text-[11px] font-semibold">
                                <i data-lucide="x" class="w-3 h-3"></i>
                                <span>Persediaan (-)</span>
                            </span>
                        @endif

                        @if (!empty($d->file_kas_kecil))
                            <a href="{{ url(Storage::url('dokumen_opname/' . $d->file_kas_kecil)) }}" target="_blank"
                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-blue-50 dark:bg-blue-950/60 hover:bg-blue-100 dark:hover:bg-blue-900/60 text-[#284c9a] dark:text-blue-300 border border-blue-200/80 dark:border-blue-800 text-[11px] font-bold transition">
                                <i data-lucide="wallet" class="w-3 h-3"></i>
                                <span>Kas Kecil</span>
                            </a>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-rose-50 dark:bg-rose-950/40 text-rose-500 dark:text-rose-400 border border-rose-200/60 dark:border-rose-900/60 text-[11px] font-semibold">
                                <i data-lucide="x" class="w-3 h-3"></i>
                                <span>Kas Kecil (-)</span>
                            </span>
                        @endif

                        @if (!empty($d->file_kas_besar))
                            <a href="{{ url(Storage::url('dokumen_opname/' . $d->file_kas_besar)) }}" target="_blank"
                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-blue-50 dark:bg-blue-950/60 hover:bg-blue-100 dark:hover:bg-blue-900/60 text-[#284c9a] dark:text-blue-300 border border-blue-200/80 dark:border-blue-800 text-[11px] font-bold transition">
                                <i data-lucide="coins" class="w-3 h-3"></i>
                                <span>Kas Besar</span>
                            </a>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-rose-50 dark:bg-rose-950/40 text-rose-500 dark:text-rose-400 border border-rose-200/60 dark:border-rose-900/60 text-[11px] font-semibold">
                                <i data-lucide="x" class="w-3 h-3"></i>
                                <span>Kas Besar (-)</span>
                            </span>
                        @endif
                    </div>

                    <!-- Right: Approval Status & Actions -->
                    <div class="flex flex-wrap items-center justify-between lg:justify-end gap-2 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100 dark:border-slate-800">
                        @if ($d->status_approval == 0)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-amber-300 border border-amber-200/80 dark:border-amber-800 text-[11px] font-bold">
                                <i data-lucide="clock" class="w-3 h-3"></i>
                                <span>Waiting Approval</span>
                            </span>
                        @elseif ($d->status_approval == 1)
                            <span title="Disetujui oleh {{ $d->nama_approver }} pada {{ $d->approved_at }}"
                                  class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-800 text-[11px] font-bold">
                                <i data-lucide="check-check" class="w-3 h-3"></i>
                                <span>Approved</span>
                            </span>
                        @elseif ($d->status_approval == 2)
                            <span title="Ditolak oleh {{ $d->nama_approver }} pada {{ $d->approved_at }}"
                                  class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-rose-50 dark:bg-rose-950/50 text-rose-700 dark:text-rose-300 border border-rose-200/80 dark:border-rose-800 text-[11px] font-bold">
                                <i data-lucide="x-circle" class="w-3 h-3"></i>
                                <span>Rejected</span>
                            </span>
                        @endif

                        <div class="flex items-center gap-1">
                            @hasanyrole(['sales marketing manager', 'super admin'])
                                @if ($d->status_approval == 0)
                                    <form method="POST" action="{{ route('worksheetom.dokumenopname.approve', Crypt::encrypt($d->kode_dokumen_opname)) }}" class="inline-flex m-0 p-0">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 h-[28px] px-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold transition cursor-pointer"
                                                title="Setujui">
                                            <i data-lucide="check" class="w-3 h-3"></i>
                                            <span>Approve</span>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('worksheetom.dokumenopname.reject', Crypt::encrypt($d->kode_dokumen_opname)) }}" class="inline-flex m-0 p-0">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 h-[28px] px-2.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-bold transition cursor-pointer"
                                                title="Tolak">
                                            <i data-lucide="x" class="w-3 h-3"></i>
                                            <span>Reject</span>
                                        </button>
                                    </form>
                                @endif
                            @endhasanyrole

                            @if ($d->status_approval == 0 || Auth::user()->hasRole('super admin'))
                                <form method="POST" class="deleteform inline-flex m-0 p-0"
                                      action="{{ route('worksheetom.dokumenopname.delete', Crypt::encrypt($d->kode_dokumen_opname)) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            class="delete-confirm inline-flex items-center justify-center w-7 h-7 rounded-lg bg-rose-50 dark:bg-rose-950/50 hover:bg-rose-100 dark:hover:bg-rose-900/60 text-rose-600 dark:text-rose-400 transition cursor-pointer"
                                            title="Hapus">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-10 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="folder-open" class="w-6 h-6"></i>
                </div>
                <p class="text-xs font-bold text-slate-600 dark:text-slate-300">Belum ada dokumen opname yang diupload untuk periode ini</p>
                <p class="text-[11px] text-slate-400 mt-1">Ubah rentang tanggal atau klik Upload Dok. Opname untuk menambahkan dokumen baru.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Upload Dokumen Opname -->
<div id="mdlCreate" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[2px] p-4">
    <div class="modal-dialog-panel w-full max-w-lg bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="upload-cloud" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Upload Dokumen Opname</h3>
            </div>
            <button type="button" data-close-modal="mdlCreate"
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="loadCreate" class="p-4 max-h-[85vh] overflow-y-auto"></div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        if (typeof flatpickr !== 'undefined') {
            flatpickr('.flatpickr-date', {
                dateFormat: 'Y-m-d',
                allowInput: false
            });
        }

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

        $('#mdlCreate').on('click', function(e) {
            if (e.target === this) {
                const $panel = $(this).find('.modal-dialog-panel');
                $panel.addClass('scale-[1.01]');
                setTimeout(() => $panel.removeClass('scale-[1.01]'), 150);
            }
        });

        $(document).on('click', '[data-close-modal]', function() {
            closeV2Modal($(this).data('close-modal'));
        });

        $('#btnCreate').on('click', function(e) {
            e.preventDefault();
            openV2Modal('mdlCreate');
            $('#loadCreate').html(`
                <div class="flex items-center justify-center py-10 gap-2 text-xs text-slate-500">
                    <svg class="animate-spin h-4 w-4 text-[#284c9a]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    <span>Memuat form...</span>
                </div>
            `);
            $('#loadCreate').load('/worksheetom/dokumenopname/create', function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });

        $(document).on('click', '.delete-confirm', function(e) {
            const form = $(this).closest('form');
            e.preventDefault();
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Dokumen ini akan dihapus secara permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#284c9a',
                cancelButtonColor: '#e11d48',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
