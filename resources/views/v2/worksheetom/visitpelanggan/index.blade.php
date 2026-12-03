@extends('layouts.app')
@section('titlepage', 'Visit Pelanggan')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-slate-400">Worksheet OM</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Visit Pelanggan</span>
    </div>
@endsection

@section('content')
<div class="space-y-4">
    <!-- Header & Filter Card (No-Label V2) -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs space-y-3">
        <div class="flex items-center gap-2 pb-2.5 border-b border-slate-100 dark:border-slate-800">
            <div class="w-8 h-8 rounded-lg bg-[#284c9a]/10 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center shrink-0">
                <i data-lucide="users" class="w-4 h-4"></i>
            </div>
            <div>
                <h1 class="text-sm font-bold text-slate-800 dark:text-slate-100">Visit Pelanggan</h1>
                <p class="text-[11px] text-slate-500 dark:text-slate-400">Manajemen visit pelanggan dan kunjungan sales.</p>
            </div>
        </div>

        <form action="{{ route('visitpelanggan.index') }}" method="GET" id="formSearch" class="space-y-2">
            <input type="hidden" name="status_search" id="status_search" value="1" />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                <div class="lg:col-span-3 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="text" name="dari" id="dari_search" value="{{ Request('dari') }}"
                           placeholder="Dari Tanggal" readonly
                           class="flatpickr-date w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                </div>

                <div class="lg:col-span-3 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="text" name="sampai" id="sampai_search" value="{{ Request('sampai') }}"
                           placeholder="Sampai Tanggal" readonly
                           class="flatpickr-date w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                </div>

                <div class="{{ auth()->user()->hasAnyRole($roles_show_cabang) ? 'lg:col-span-3' : 'lg:col-span-6' }} relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="berdasarkan_tanggal" id="berdasarkan_tanggal_search"
                            class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                        <option value="tanggal_kunjungan" {{ (Request('berdasarkan_tanggal') ?? 'tanggal_kunjungan') == 'tanggal_kunjungan' ? 'selected' : '' }}>
                            Berdasarkan Tanggal Kunjungan
                        </option>
                        <option value="tanggal_faktur" {{ Request('berdasarkan_tanggal') == 'tanggal_faktur' ? 'selected' : '' }}>
                            Berdasarkan Tanggal Faktur
                        </option>
                    </select>
                </div>

                @hasanyrole($roles_show_cabang)
                    <div class="lg:col-span-3 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-20">
                            <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="kode_cabang_search" id="kode_cabang_search" class="select2Kodecabangsearch w-full">
                            <option value="">Semua Cabang</option>
                            @foreach ($cabang as $c)
                                <option value="{{ $c->kode_cabang }}" {{ Request('kode_cabang_search') == $c->kode_cabang ? 'selected' : '' }}>
                                    {{ textUpperCase($c->nama_cabang) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endhasanyrole
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                <div class="lg:col-span-3 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-20">
                        <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="kode_salesman_search" id="kode_salesman_search" class="select2Kodesalesmansearch w-full">
                        <option value="">Semua Salesman</option>
                    </select>
                </div>

                <div class="lg:col-span-2 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="barcode" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="text" name="no_faktur_search" id="no_faktur_search" value="{{ Request('no_faktur_search') }}"
                           placeholder="No. Faktur"
                           class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                </div>

                <div class="lg:col-span-2 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="hash" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="text" name="kode_pelanggan_search" id="kode_pelanggan_search" value="{{ Request('kode_pelanggan_search') }}"
                           placeholder="Kode Pelanggan"
                           class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                </div>

                <div class="lg:col-span-3 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="user" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="text" name="nama_pelanggan_search" id="nama_pelanggan_search" value="{{ Request('nama_pelanggan_search') }}"
                           placeholder="Nama Pelanggan"
                           class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                </div>

                <div class="lg:col-span-2 flex items-center gap-1.5">
                    <button type="submit"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 h-[36px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        <span>Cari</span>
                    </button>
                    @if (Request()->hasAny(['dari', 'sampai', 'kode_cabang_search', 'kode_salesman_search', 'no_faktur_search', 'kode_pelanggan_search', 'nama_pelanggan_search']) && (Request('dari') || Request('sampai') || Request('kode_cabang_search') || Request('kode_salesman_search') || Request('no_faktur_search') || Request('kode_pelanggan_search') || Request('nama_pelanggan_search')))
                        <a href="{{ route('visitpelanggan.index') }}" title="Reset Filter"
                           class="inline-flex items-center justify-center w-[36px] h-[36px] rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-500 hover:text-rose-600 hover:border-rose-300 transition">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Data Table Card -->
    @php $totalData = method_exists($visit, 'total') ? $visit->total() : $visit->count(); @endphp
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
        <!-- Card Header Pacific Navy -->
        <div class="bg-[#284c9a] text-white px-3.5 py-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div class="flex items-center gap-2">
                <i data-lucide="users" class="w-3.5 h-3.5 text-blue-200"></i>
                <span class="text-xs font-bold text-white uppercase tracking-wider">Data Visit Pelanggan</span>
                <span class="px-2 py-0.5 rounded-md bg-white/15 text-white text-[10px] font-bold font-mono-num">
                    {{ formatAngka($totalData) }} Data
                </span>
            </div>

            @can('pelanggan.show')
                <form action="/visitpelanggan/cetak" method="GET" id="formCetak" target="_blank" class="flex items-center gap-1.5 m-0">
                    <input type="hidden" name="status_search" id="status_search_cetak" value="{{ Request('status_search') }}">
                    <input type="hidden" name="dari" id="dari_cetak" value="{{ Request('dari') }}">
                    <input type="hidden" name="sampai" id="sampai_cetak" value="{{ Request('sampai') }}">
                    <input type="hidden" name="berdasarkan_tanggal" id="berdasarkan_tanggal_cetak" value="{{ Request('berdasarkan_tanggal') }}">
                    <input type="hidden" name="kode_cabang" id="kode_cabang_cetak" value="{{ Request('kode_cabang_search') }}">
                    <input type="hidden" name="kode_salesman" id="kode_salesman_cetak" value="{{ Request('kode_salesman_search') }}">
                    <input type="hidden" name="no_faktur" id="no_faktur_cetak" value="{{ Request('no_faktur_search') }}">
                    <input type="hidden" name="kode_pelanggan" id="kode_pelanggan_cetak" value="{{ Request('kode_pelanggan_search') }}">
                    <input type="hidden" name="nama_pelanggan" id="nama_pelanggan_cetak" value="{{ Request('nama_pelanggan_search') }}">
                    <button type="submit"
                            class="inline-flex items-center gap-1 h-[28px] px-3 rounded-lg bg-white/15 hover:bg-white/25 text-white text-xs font-bold transition cursor-pointer">
                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                        <span>Cetak</span>
                    </button>
                    <button type="submit" name="exportButton" value="1"
                            class="inline-flex items-center gap-1 h-[28px] px-3 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold transition cursor-pointer">
                        <i data-lucide="download" class="w-3.5 h-3.5"></i>
                        <span>Export</span>
                    </button>
                </form>
            @endcan
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs whitespace-nowrap border-collapse">
                <thead>
                    <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                        <th class="py-2 px-3 text-left">No. Faktur</th>
                        <th class="py-2 px-3 text-left">Tanggal</th>
                        <th class="py-2 px-3 text-left min-w-[180px]">Nama Pelanggan</th>
                        <th class="py-2 px-3 text-left min-w-[140px]">Salesman</th>
                        <th class="py-2 px-3 text-center">Cabang</th>
                        <th class="py-2 px-3 text-left">Tgl Faktur</th>
                        <th class="py-2 px-3 text-right">Nilai Faktur</th>
                        <th class="py-2 px-3 text-center">Tunai/Kredit</th>
                        <th class="py-2 px-3 text-center">JK</th>
                        <th class="py-2 px-3 text-center">C1: OTS?</th>
                        <th class="py-2 px-3 text-center">C2: Limit/Diskon?</th>
                        <th class="py-2 px-3 text-center">Valid OM?</th>
                        <th class="py-2 px-3 text-center sticky right-0 z-10 bg-[#1e3a78] w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                    @forelse ($visit as $d)
                        @php
                            $is_ots = $d->jenis_kunjungan === 'OTS';
                            $is_faktur_valid = false;
                            if ($d->jenis_transaksi === 'K') {
                                $is_faktur_valid = $d->total_netto >= 1000000;
                            } elseif ($d->jenis_transaksi === 'T') {
                                $is_faktur_valid = $d->potongan > 0 || $d->potongan_istimewa > 0;
                            }
                            $is_valid_om = $is_ots && $is_faktur_valid;
                        @endphp
                        <tr class="group hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition">
                            <td class="py-1.5 px-3 font-mono-num font-bold text-slate-800 dark:text-slate-100">{{ $d->no_faktur }}</td>
                            <td class="py-1.5 px-3 text-slate-600 dark:text-slate-300">{{ formatIndo($d->tanggal) }}</td>
                            <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d->nama_pelanggan }}</td>
                            <td class="py-1.5 px-3 text-slate-600 dark:text-slate-300">{{ $d->nama_salesman }}</td>
                            <td class="py-1.5 px-3 text-center font-semibold text-slate-700 dark:text-slate-200">{{ $d->kode_cabang }}</td>
                            <td class="py-1.5 px-3 text-slate-600 dark:text-slate-300">{{ formatIndo($d->tanggal_faktur) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-800 dark:text-slate-100">{{ formatRupiah($d->total_netto) }}</td>
                            <td class="py-1.5 px-3 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md {{ $d->jenis_transaksi == 'K' ? 'bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-amber-300 border border-amber-200/80 dark:border-amber-800' : 'bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-800' }} text-[10px] font-bold">
                                    {{ $d->jenis_transaksi == 'K' ? 'Kredit' : 'Tunai' }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3 text-center font-semibold text-slate-700 dark:text-slate-200">{{ $d->jenis_kunjungan }}</td>
                            <td class="py-1.5 px-3 text-center">
                                @if ($is_ots)
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400">
                                        <i data-lucide="check" class="w-3 h-3"></i>
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400">
                                        <i data-lucide="x" class="w-3 h-3"></i>
                                    </span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                @if ($is_faktur_valid)
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400">
                                        <i data-lucide="check" class="w-3 h-3"></i>
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400">
                                        <i data-lucide="x" class="w-3 h-3"></i>
                                    </span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                @if ($is_valid_om)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-800 text-[10px] font-bold">
                                        YA
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-rose-50 dark:bg-rose-950/50 text-rose-700 dark:text-rose-300 border border-rose-200/80 dark:border-rose-800 text-[10px] font-bold">
                                        TIDAK
                                    </span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-center sticky right-0 z-10 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800">
                                <div class="flex items-center justify-center gap-1">
                                    @can('penjualan.edit')
                                        <button type="button"
                                                class="btnEdit w-6 h-6 rounded-md bg-emerald-50 dark:bg-emerald-950/50 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 text-emerald-600 dark:text-emerald-400 inline-flex items-center justify-center transition cursor-pointer"
                                                kode_visit="{{ Crypt::encrypt($d->kode_visit) }}"
                                                title="Edit Visit Pelanggan">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </button>
                                    @endcan
                                    @can('penjualan.show')
                                        <button type="button"
                                                class="btnShow w-6 h-6 rounded-md bg-blue-50 dark:bg-blue-950/60 hover:bg-blue-100 dark:hover:bg-blue-900/60 text-[#284c9a] dark:text-blue-300 inline-flex items-center justify-center transition cursor-pointer"
                                                kode_visit="{{ Crypt::encrypt($d->kode_visit) }}"
                                                title="Detail Visit Pelanggan">
                                            <i data-lucide="file-text" class="w-3 h-3"></i>
                                        </button>
                                    @endcan
                                    @can('penjualan.delete')
                                        <form method="POST" name="deleteform" class="inline-flex m-0 p-0 deleteform"
                                              action="/visitpelanggan/{{ Crypt::encrypt($d->kode_visit) }}/delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="delete-confirm w-6 h-6 rounded-md bg-rose-50 dark:bg-rose-950/50 hover:bg-rose-100 dark:hover:bg-rose-900/60 text-rose-600 dark:text-rose-400 inline-flex items-center justify-center transition cursor-pointer"
                                                    title="Hapus Visit">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13" class="py-10 px-3 text-center text-xs text-slate-400">
                                Tidak ada data visit pelanggan ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($visit->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $visit->links('v2.components.pagination') }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Edit / Detail Visit Pelanggan -->
<div id="modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[2px] p-4">
    <div class="modal-dialog-panel w-full max-w-2xl bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="users" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 id="modalTitle" class="text-sm font-bold text-slate-800 dark:text-slate-100">Visit Pelanggan</h3>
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
        if (typeof flatpickr !== 'undefined') {
            flatpickr('.flatpickr-date', {
                dateFormat: 'Y-m-d',
                allowInput: false
            });
        }

        if ($.fn.select2 && $('.select2Kodecabangsearch').length) {
            $('.select2Kodecabangsearch').select2({
                placeholder: 'Semua Cabang',
                allowClear: true,
                width: '100%',
                dropdownParent: $(document.body)
            });
        }

        if ($.fn.select2 && $('.select2Kodesalesmansearch').length) {
            $('.select2Kodesalesmansearch').select2({
                placeholder: 'Semua Salesman',
                allowClear: true,
                width: '100%',
                dropdownParent: $(document.body)
            });
        }

        function getsalesmanbyCabang() {
            const kode_cabang = $('#kode_cabang_search').val();
            const kode_salesman = "{{ Request('kode_salesman_search') }}";
            $.ajax({
                type: 'POST',
                url: '/salesman/getsalesmanbycabang',
                data: {
                    _token: "{{ csrf_token() }}",
                    kode_cabang: kode_cabang,
                    kode_salesman: kode_salesman
                },
                cache: false,
                success: function(respond) {
                    $('#kode_salesman_search').html(respond).trigger('change');
                }
            });
        }

        getsalesmanbyCabang();
        $('#kode_cabang_search').on('change', function() {
            getsalesmanbyCabang();
        });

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

        $(document).on('click', '.btnEdit', function(e) {
            e.preventDefault();
            const kode_visit = $(this).attr('kode_visit');
            openV2Modal('modal', 'Edit Visit Pelanggan');
            showModalSpinner($('#loadmodal'));
            $('#loadmodal').load(`/visitpelanggan/${kode_visit}/edit`, function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });

        $(document).on('click', '.btnShow', function(e) {
            e.preventDefault();
            const kode_visit = $(this).attr('kode_visit');
            openV2Modal('modal', 'Detail Visit Pelanggan');
            showModalSpinner($('#loadmodal'));
            $('#loadmodal').load(`/visitpelanggan/${kode_visit}/show`, function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });

        $('#formCetak').on('submit', function() {
            const status_search = $(this).find('#status_search_cetak').val();
            if (status_search === '') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'Silahkan lakukan pencarian data terlebih dahulu.'
                });
                return false;
            }
        });
    });
</script>
@endpush
