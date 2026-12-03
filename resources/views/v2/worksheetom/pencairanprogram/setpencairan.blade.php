@extends('layouts.app')
@section('titlepage', 'Atur Pencairan Program')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('programmarketing.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Program Marketing</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('pencairanprogram.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Pencairan Program Kumulatif</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Atur Pencairan</span>
    </div>
@endsection

@section('content')
<div class="space-y-4">
    <!-- Top Action Bar -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5">
        <div class="flex items-center gap-2.5">
            <a href="{{ route('pencairanprogram.index') }}"
               class="inline-flex items-center gap-1.5 h-[34px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali</span>
            </a>
            <div>
                <h1 class="text-sm font-bold text-slate-800 dark:text-slate-100">Atur Pencairan Program Kumulatif</h1>
                <p class="text-[11px] text-slate-500 dark:text-slate-400">Kelola daftar pelanggan penerima pencairan program kumulatif.</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            @can('pencairanprogram.create')
                @if (($user->hasRole(['operation manager', 'sales marketing manager']) && $pencairanprogram->rsm == null) || $user->hasRole('super admin'))
                    <button type="button" id="btnCreate"
                            class="inline-flex items-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                        <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                        <span>Tambah Pelanggan</span>
                    </button>
                @endif
            @endcan
        </div>
    </div>

    <!-- Pacific Navy Summary Strip -->
    <div class="relative bg-[#284c9a] rounded-xl overflow-hidden shadow-xs text-white">
        <svg class="absolute right-0 top-0 h-full w-56 text-white/[0.06] pointer-events-none" viewBox="0 0 220 120" fill="none">
            <circle cx="190" cy="20" r="95" stroke="currentColor" stroke-width="28"/>
            <circle cx="190" cy="20" r="52" stroke="currentColor" stroke-width="16"/>
        </svg>
        <div class="relative grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/15">
            <div class="p-3.5">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Kode Pencairan</div>
                <div class="text-sm font-black font-mono-num mt-0.5">{{ $pencairanprogram->kode_pencairan }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">{{ DateToIndo($pencairanprogram->tanggal) }}</div>
            </div>
            <div class="p-3.5">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Program</div>
                <div class="text-sm font-black mt-0.5">{{ $pencairanprogram->kode_program == 'PR001' ? 'BB & DP' : 'AIDA' }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">Program Kumulatif</div>
            </div>
            <div class="p-3.5">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Cabang</div>
                <div class="text-sm font-black mt-0.5">{{ $pencairanprogram->kode_cabang }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">Wilayah Operasional</div>
            </div>
            <div class="p-3.5">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Periode Penjualan</div>
                <div class="text-sm font-black mt-0.5">{{ ($namabulan[$pencairanprogram->bulan] ?? $pencairanprogram->bulan) . ' ' . $pencairanprogram->tahun }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">Periode Perhitungan</div>
            </div>
        </div>
    </div>

    <!-- Detail Pencairan Table -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs whitespace-nowrap border-collapse">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="12" class="px-3.5 py-2 text-left">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="users" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span class="text-xs font-bold text-white">Daftar Penerima Pencairan Program</span>
                                </div>
                                <span class="text-[11px] text-white/75">Baris kuning menandakan TOP 30 Hari</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                        <th rowspan="2" class="py-2 px-3 text-center w-10 border-r border-white/10">No</th>
                        <th rowspan="2" class="py-2 px-3 text-left border-r border-white/10">Kode Pel</th>
                        <th rowspan="2" class="py-2 px-3 text-left min-w-[180px] border-r border-white/10">Nama Pelanggan</th>
                        <th rowspan="2" class="py-2 px-3 text-right border-r border-white/10">Qty</th>
                        <th colspan="2" class="py-2 px-3 text-center border-b border-r border-white/10">Diskon</th>
                        <th rowspan="2" class="py-2 px-3 text-right border-r border-white/10">Cashback</th>
                        <th rowspan="2" class="py-2 px-3 text-center border-r border-white/10">Metode</th>
                        <th rowspan="2" class="py-2 px-3 text-left border-r border-white/10">No. Rek</th>
                        <th rowspan="2" class="py-2 px-3 text-left border-r border-white/10">Pemilik</th>
                        <th rowspan="2" class="py-2 px-3 text-left border-r border-white/10">Bank</th>
                        <th rowspan="2" class="py-2 px-3 text-center w-20">Aksi</th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                        <th class="py-2 px-3 text-right border-r border-white/10">Reguler</th>
                        <th class="py-2 px-3 text-right border-r border-white/10">Kumulatif</th>
                    </tr>
                </thead>
                <tbody id="loaddetailpencairan" class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                    <tr>
                        <td colspan="12" class="py-8 text-center text-xs text-slate-400">Memuat data pencairan...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Pelanggan -->
<div id="modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[2px] p-4">
    <div class="modal-dialog-panel w-full max-w-5xl bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="user-plus" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Tambah Pelanggan Pencairan</h3>
            </div>
            <button type="button" data-close-modal="modal"
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="loadmodal" class="p-4 max-h-[85vh] overflow-y-auto"></div>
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
        <div id="loadmodaldetailfaktur" class="p-4 max-h-[82vh] overflow-y-auto"></div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        const encryptedKode = "{{ Crypt::encrypt($pencairanprogram->kode_pencairan) }}";

        function openV2Modal(id) {
            $('#' + id).removeClass('hidden').addClass('flex');
            $('body').addClass('overflow-hidden');
        }

        function closeV2Modal(id) {
            $('#' + id).addClass('hidden').removeClass('flex');
            if ($('#modal, #modalDetailfaktur').filter('.flex').length === 0) {
                $('body').removeClass('overflow-hidden');
            }
        }

        $('#modal, #modalDetailfaktur').on('click', function(e) {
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

        function getdetailpencairan() {
            $.ajax({
                type: 'POST',
                url: '/pencairanprogram/getdetailpencairan',
                data: {
                    _token: "{{ csrf_token() }}",
                    kode_pencairan: encryptedKode
                },
                cache: false,
                success: function(data) {
                    $('#loaddetailpencairan').html(data);
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                }
            });
        }

        function loadpenjualanpelanggan() {
            if (!$('#loadpenjualanpelanggan').length) return;
            $('#loadpenjualanpelanggan').html("<tr><td colspan='8' class='py-6 text-center text-xs text-slate-400'>Memuat data...</td></tr>");
            $.ajax({
                type: 'POST',
                url: '/pencairanprogram/getpelanggan',
                data: {
                    _token: "{{ csrf_token() }}",
                    kode_pencairan: encryptedKode
                },
                cache: false,
                success: function(data) {
                    $('#loadpenjualanpelanggan').html(data);
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                }
            });
        }

        function loadpenjualanpelanggantop30() {
            if (!$('#loadpenjualanpelanggantop30').length) return;
            $('#loadpenjualanpelanggantop30').html("<tr><td colspan='8' class='py-6 text-center text-xs text-slate-400'>Memuat data...</td></tr>");
            $.ajax({
                type: 'POST',
                url: '/pencairanprogram/getpelanggantop30',
                data: {
                    _token: "{{ csrf_token() }}",
                    kode_pencairan: encryptedKode
                },
                cache: false,
                success: function(data) {
                    $('#loadpenjualanpelanggantop30').html(data);
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                }
            });
        }

        getdetailpencairan();

        $('#btnCreate').on('click', function(e) {
            e.preventDefault();
            openV2Modal('modal');
            showModalSpinner($('#loadmodal'));
            $('#loadmodal').load(`/pencairanprogram/${encryptedKode}/tambahpelanggan`, function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });

        $(document).on('click', '.btnDetailfaktur', function(e) {
            e.preventDefault();
            const kode_pelanggan = $(this).attr('kode_pelanggan');
            const top = $(this).attr('top');
            openV2Modal('modalDetailfaktur');
            showModalSpinner($('#loadmodaldetailfaktur'));
            $('#loadmodaldetailfaktur').load(`/pencairanprogram/${kode_pelanggan}/${encryptedKode}/${top}/detailfaktur`, function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });

        $(document).on('submit', '.formAddpelanggan', function(e) {
            e.preventDefault();
            const $form = $(this);
            const $btn = $form.find('.btnTambahfaktur');
            const origHtml = $btn.html();
            $btn.prop('disabled', true).addClass('opacity-60 cursor-not-allowed');
            $btn.html(`<svg class="animate-spin h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg>`);

            $.ajax({
                type: 'POST',
                url: '/pencairanprogram/storepelanggan',
                data: $form.serialize(),
                cache: false,
                success: function() {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Data berhasil disimpan.',
                        icon: 'success',
                        showConfirmButton: true,
                        didClose: () => {
                            getdetailpencairan();
                            loadpenjualanpelanggan();
                            loadpenjualanpelanggantop30();
                        }
                    });
                },
                error: function(respond) {
                    $btn.prop('disabled', false).removeClass('opacity-60 cursor-not-allowed').html(origHtml);
                    Swal.fire({
                        title: 'Oops!',
                        text: respond.responseJSON?.message || 'Terjadi kesalahan.',
                        icon: 'warning',
                        showConfirmButton: true,
                        didClose: () => {
                            getdetailpencairan();
                        }
                    });
                }
            });
        });

        $(document).on('click', '.deletedetailpencairan', function(e) {
            e.preventDefault();
            const kode_pelanggan = $(this).attr('kode_pelanggan');
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Data ini akan dihapus!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#284c9a',
                cancelButtonColor: '#e11d48',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'POST',
                        url: '/pencairanprogram/deletedetailpencairan',
                        data: {
                            _token: "{{ csrf_token() }}",
                            kode_pencairan: encryptedKode,
                            kode_pelanggan: kode_pelanggan
                        },
                        cache: false,
                        success: function() {
                            Swal.fire({
                                title: 'Sukses!',
                                text: 'Data berhasil dihapus.',
                                icon: 'success',
                                showConfirmButton: true,
                                didClose: () => {
                                    getdetailpencairan();
                                    loadpenjualanpelanggan();
                                    loadpenjualanpelanggantop30();
                                }
                            });
                        },
                        error: function(respond) {
                            Swal.fire({
                                title: 'Oops!',
                                text: respond.responseJSON?.message || 'Terjadi kesalahan.',
                                icon: 'warning',
                                showConfirmButton: true,
                                didClose: () => {
                                    getdetailpencairan();
                                }
                            });
                        }
                    });
                }
            });
        });
    });
</script>
@endpush
