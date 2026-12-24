@extends('v2.layouts.app')
@section('titlepage', 'Harga Awal HPP')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <span class="text-slate-400">Accounting</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-[#284c9a] dark:text-blue-400 font-bold">Harga Awal HPP</span>
    </div>
@endsection

@section('content')
<div class="space-y-3.5 w-full max-w-4xl">

    <!-- PAGE TITLE & SEGMENTED NAVIGATION -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <div>
            <h3 class="text-base font-black text-slate-900 dark:text-white leading-tight">Harga Awal HPP</h3>
            <p class="text-[11px] text-slate-400 mt-0.5">Kelola dan generate data Harga Awal HPP per lokasi dan periode.</p>
        </div>

        @if (auth()->user()->hasAnyPermission(['hpp.index', 'hargaawalhpp.index']))
            <div class="inline-flex items-center p-1 rounded-lg bg-slate-100 dark:bg-slate-800/80 border border-slate-200/80 dark:border-slate-700 w-fit">
                @can('hpp.index')
                    <a href="{{ route('hpp.index') }}"
                        class="h-[30px] px-3 rounded-md text-xs font-bold inline-flex items-center gap-1.5 transition {{ request()->is('hpp') ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900' }}">
                        <i data-lucide="tag" class="w-3.5 h-3.5"></i>
                        <span>Harga HPP</span>
                    </a>
                @endcan
                @can('hargaawalhpp.index')
                    <a href="{{ route('hargaawalhpp.index') }}"
                        class="h-[30px] px-3 rounded-md text-xs font-bold inline-flex items-center gap-1.5 transition {{ request()->is('hargaawalhpp') ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900' }}">
                        <i data-lucide="calculator" class="w-3.5 h-3.5"></i>
                        <span>Harga Awal</span>
                    </a>
                @endcan
            </div>
        @endif
    </div>

    <form action="{{ route('hargaawalhpp.store') }}" method="POST" id="formHargaAwal" aria-autocomplete="off" class="space-y-3.5">
        @csrf

        <!-- FILTER / PERIODE & LOKASI -->
        <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-3 sm:p-3.5 shadow-2xs">
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-start">
                <div class="sm:col-span-4 field-group">
                    <label for="bulan_hargaawal" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                        Bulan <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="input-prefix-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="bulan" id="bulan_hargaawal"
                            class="w-full h-[36px] pl-8 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-2 focus:ring-[#284c9a]/15 transition">
                            <option value="">Pilih Bulan</option>
                            @foreach ($list_bulan as $d)
                                <option value="{{ $d['kode_bulan'] }}" @selected(request('bulan') == $d['kode_bulan'])>
                                    {{ $d['nama_bulan'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="sm:col-span-4 field-group">
                    <label for="tahun_hargaawal" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                        Tahun <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="input-prefix-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="calendar-days" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="tahun" id="tahun_hargaawal"
                            class="w-full h-[36px] pl-8 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-2 focus:ring-[#284c9a]/15 transition">
                            <option value="">Pilih Tahun</option>
                            @for ($t = $start_year; $t <= date('Y'); $t++)
                                <option value="{{ $t }}" @selected(request('tahun') == $t)>{{ $t }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="sm:col-span-4 field-group">
                    <label for="lokasi_hargaawal" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                        Lokasi <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative select2-icon-wrapper">
                        <div class="input-prefix-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="lokasi" id="lokasi_hargaawal" class="select2LokasiV2 w-full" data-placeholder="Pilih Lokasi">
                            <option value="">Pilih Lokasi</option>
                            <option value="GDG" @selected(request('lokasi') == 'GDG')>GUDANG</option>
                            @foreach ($cabang as $d)
                                <option value="{{ $d->kode_cabang }}" @selected(request('lokasi') == $d->kode_cabang)>
                                    {{ textUpperCase($d->nama_cabang) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- DATA TABLE CARD -->
        <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-2xs overflow-hidden">
            <div class="px-3.5 py-2 bg-[#284c9a] flex items-center justify-between gap-2 text-white">
                <div class="flex items-center gap-2">
                    <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 text-blue-200"></i>
                    <h5 class="text-xs font-bold text-white uppercase tracking-wider">Input Harga Awal HPP</h5>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="bg-[#1e3a78] text-white/90">
                            <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider w-28">Kode</th>
                            <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider">Nama Produk</th>
                            <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-right w-48">Harga Awal</th>
                        </tr>
                    </thead>
                    <tbody id="loadhargaawal" class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr>
                            <td colspan="3" class="py-10 text-center text-slate-400 text-xs">
                                Pilih Bulan, Tahun, dan Lokasi untuk memuat daftar produk.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="px-3.5 py-3 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 flex flex-wrap items-center justify-end gap-2">
                <button type="button" id="btnGenerateHarga"
                    class="h-[36px] px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition inline-flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                    <span>Generate Harga</span>
                </button>
                <button type="submit" id="btnSimpan"
                    class="h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition inline-flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="save" class="w-3.5 h-3.5"></i>
                    <span>Update Data</span>
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        if (typeof lucide !== 'undefined') lucide.createIcons();

        const $form = $('#formHargaAwal');

        $('.select2LokasiV2').select2({
            placeholder: 'Pilih Lokasi',
            allowClear: true
        });

        function clearErr($el) {
            const $g = $el.closest('.field-group');
            $el.removeClass('border-rose-500 ring-1 ring-rose-500');
            $g.find('.select2-selection--single').removeClass('!border-rose-500 !ring-1 !ring-rose-500');
            $g.find('.input-prefix-icon').removeClass('text-rose-500').addClass('text-slate-400');
            $g.find('.field-error-msg').remove();
        }

        function showErr($el, msg) {
            const $g = $el.closest('.field-group');
            clearErr($el);
            $el.addClass('border-rose-500 ring-1 ring-rose-500');
            $g.find('.select2-selection--single').addClass('!border-rose-500 !ring-1 !ring-rose-500');
            $g.find('.input-prefix-icon').removeClass('text-slate-400').addClass('text-rose-500');
            $g.append(`<p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1"><svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg><span>${msg}</span></p>`);
        }

        function validatePeriodeLokasi() {
            let firstErr = null;
            const fields = [
                { el: $('#bulan_hargaawal'), msg: 'Bulan wajib dipilih' },
                { el: $('#tahun_hargaawal'), msg: 'Tahun wajib dipilih' },
                { el: $('#lokasi_hargaawal'), msg: 'Lokasi wajib dipilih' },
            ];
            fields.forEach(item => {
                if (!item.el.val()) {
                    showErr(item.el, item.msg);
                    if (!firstErr) firstErr = item.el;
                }
            });
            if (firstErr) {
                firstErr.focus();
                return false;
            }
            return true;
        }

        function loadhargaawal() {
            const bulan = $('#bulan_hargaawal').val();
            const tahun = $('#tahun_hargaawal').val();
            const lokasi = $('#lokasi_hargaawal').val();
            if (bulan && tahun && lokasi) {
                $('#loadhargaawal').html('<tr><td colspan="3" class="py-8 text-center text-xs text-slate-400">Memuat data...</td></tr>');
                $.ajax({
                    url: '/hargaawalhpp/gethargaawal',
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        bulan: bulan,
                        tahun: tahun,
                        lokasi: lokasi
                    },
                    success: function(respond) {
                        $('#loadhargaawal').html(respond);
                    }
                });
            }
        }

        $('#bulan_hargaawal, #tahun_hargaawal, #lokasi_hargaawal').on('change select2:select', function() {
            clearErr($(this));
            loadhargaawal();
        });

        loadhargaawal();

        $form.on('submit', function(e) {
            if (!validatePeriodeLokasi()) {
                e.preventDefault();
                return false;
            }
            const $btn = $('#btnSimpan');
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(
                '<svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg><span>Menyimpan...</span>'
            );
        });

        $('#btnGenerateHarga').on('click', function(e) {
            e.preventDefault();
            if (!validatePeriodeLokasi()) return false;

            const bulan = $('#bulan_hargaawal').val();
            const tahun = $('#tahun_hargaawal').val();
            const lokasi = $('#lokasi_hargaawal').val();

            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin generate harga dari Rekap BJ bulan sebelumnya?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#059669',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Generate!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (!result.isConfirmed) return;

                const $btn = $('#btnGenerateHarga');
                const origHtml = $btn.html();
                $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(
                    '<svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg><span>Generating...</span>'
                );

                $.ajax({
                    url: '/hargaawalhpp/generateharga',
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        bulan: bulan,
                        tahun: tahun,
                        lokasi: lokasi
                    },
                    success: function(respond) {
                        $btn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed pointer-events-none').html(origHtml);
                        if (typeof lucide !== 'undefined') lucide.createIcons();

                        $('.kode_produk').each(function() {
                            const kode_produk = $(this).val();
                            if (respond[kode_produk] !== undefined) {
                                $(this).closest('tr').find('input[name="harga_awal[]"]').val(respond[kode_produk]);
                            }
                        });

                        if (typeof easyNumberSeparator === 'function') {
                            easyNumberSeparator({
                                selector: '.number-separator',
                                separator: '.',
                                decimalSeparator: ',',
                            });
                        }

                        Swal.fire({
                            title: 'Berhasil!',
                            text: 'Harga berhasil di-generate. Silakan periksa dan klik Update Data untuk menyimpan.',
                            icon: 'success',
                            confirmButtonColor: '#284c9a'
                        });
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed pointer-events-none').html(origHtml);
                        if (typeof lucide !== 'undefined') lucide.createIcons();
                        Swal.fire('Gagal!', 'Terjadi kesalahan: ' + (xhr.responseJSON?.message || 'Error'), 'error');
                    }
                });
            });
        });
    });
</script>
@endpush
