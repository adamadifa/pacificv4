@extends('layouts.app')
@section('titlepage', 'FPB & Pengiriman')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <span class="text-slate-400">Home</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-slate-400">Worksheet OM</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">FPB & Pengiriman</span>
    </div>
@endsection

@section('content')
<div class="w-full space-y-3.5">

    <!-- PAGE TITLE BAR & ACTION -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <div>
            <h3 class="text-base font-black text-slate-900 dark:text-white leading-tight">FPB & Pengiriman Driver</h3>
            <p class="text-[11px] text-slate-400 mt-0.5">Filter transaksi penjualan, pilih faktur yang akan dikirim, dan buat tim pengiriman sekaligus mencetak FPB & Pengiriman Driver.</p>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <button type="button" id="btnBuatTimPengiriman" disabled
                class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] disabled:bg-slate-300 dark:disabled:bg-slate-800 disabled:text-slate-500 disabled:cursor-not-allowed text-white text-xs font-bold transition shadow-xs cursor-pointer shrink-0">
                <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                <span>Buat Tim Pengiriman</span>
                <span id="badgeSelectedCount" class="inline-flex items-center justify-center min-w-[20px] h-4 px-1.5 rounded-full bg-white/20 text-[10px] font-black font-mono-num">0</span>
            </button>
        </div>
    </div>

    <!-- NAVIGATION TABS -->
    @include('v2.layouts.navigation_targetkomisi')

    <!-- FILTER SECTION (NO-LABEL, COMPACT, ROUNDED-LG, H-[34PX]) -->
    <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-3 shadow-2xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
            <!-- Tanggal (1 Tanggal) -->
            <div class="lg:col-span-3 relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" id="filter_tanggal" value="{{ date('Y-m-d') }}" placeholder="Pilih Tanggal" readonly
                    class="flatpickr-date w-full h-[34px] pl-8 pr-2.5 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition cursor-pointer">
            </div>

            <!-- Cabang -->
            @if ($canSelectAllCabang)
                <div class="lg:col-span-3 relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                        <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                    </div>
                    <select id="filter_cabang" class="select2-filter w-full h-[34px] pl-9 pr-7 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100">
                        <option value="">Pilih Cabang</option>
                        @foreach ($cabang as $c)
                            <option value="{{ $c->kode_cabang }}">{{ $c->kode_cabang }} - {{ $c->nama_cabang }}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <input type="hidden" id="filter_cabang" value="{{ $userCabang }}">
                <div class="lg:col-span-3 relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="text" value="Cabang: {{ $userCabang }}" readonly
                        class="w-full h-[34px] pl-8 pr-2.5 text-xs font-bold rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/60 text-slate-600 dark:text-slate-300 cursor-not-allowed">
                </div>
            @endif

            <!-- Salesman (Bisa All Salesman) -->
            <div class="lg:col-span-4 relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                    <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
                </div>
                <select id="filter_salesman" class="select2-filter w-full h-[34px] pl-9 pr-7 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100">
                    <option value="">Semua Salesman</option>
                    @foreach ($salesman as $s)
                        <option value="{{ $s->kode_salesman }}">{{ $s->kode_salesman }} - {{ $s->nama_salesman }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Tombol Tampilkan -->
            <div class="lg:col-span-2 flex items-center gap-1.5">
                <button type="button" id="btnFilterFaktur"
                    class="w-full inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold transition shadow-xs cursor-pointer">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    <span>Tampilkan</span>
                </button>
            </div>
        </div>
    </div>

    <!-- DATA TABLE CARD -->
    @php $totalCols = 5 + count($produk); @endphp
    <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap" id="tableFakturPenjualan">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="{{ $totalCols }}" class="px-3.5 py-2">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="file-text" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span class="text-xs font-bold">Daftar Transaksi Penjualan (Qty Dus per Produk)</span>
                                </div>
                                <div class="flex items-center gap-3 text-[11px] font-semibold text-white/85 font-mono-num">
                                    <span id="infoTotalFaktur">Total: 0 Faktur</span>
                                    <span class="text-white/40">|</span>
                                    <span id="infoSudahFpb">Sudah FPB: 0</span>
                                </div>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                        <th class="py-2 px-3 text-center w-10">
                            <input type="checkbox" id="checkAllFaktur" title="Pilih Semua yang Belum FPB"
                                class="w-3.5 h-3.5 rounded border-white/40 text-[#284c9a] focus:ring-0 cursor-pointer accent-blue-500">
                        </th>
                        <th class="py-2 px-3">No. Faktur</th>
                        <th class="py-2 px-3">Salesman</th>
                        <th class="py-2 px-3">Kode Pelanggan</th>
                        <th class="py-2 px-3 min-w-[200px]">Nama Pelanggan</th>
                        @foreach ($produk as $pr)
                            <th class="py-2 px-2.5 text-right font-mono-num" title="{{ $pr->nama_produk }}">{{ $pr->kode_produk }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody id="tbodyFaktur" class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                    <tr>
                        <td colspan="{{ $totalCols }}" class="py-8 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center gap-1.5">
                                <i data-lucide="filter" class="w-6 h-6 text-slate-300 dark:text-slate-600"></i>
                                <span class="text-xs font-medium">
                                    {{ $canSelectAllCabang ? 'Pilih cabang dan tanggal, lalu klik Tampilkan untuk memuat transaksi penjualan.' : 'Memuat data transaksi penjualan...' }}
                                </span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL BUAT TIM PENGIRIMAN (FULL SCREEN, STATIC BACKDROP, CLEAN HEADER) -->
<style>
    .input-qty-kirim::-webkit-outer-spin-button,
    .input-qty-kirim::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .input-qty-kirim {
        -moz-appearance: textfield;
    }
    .input-qty-kirim.qty-filled {
        background-color: #dcfce7 !important;
        border-color: #86efac !important;
        color: #166534 !important;
    }
    .dark .input-qty-kirim.qty-filled {
        background-color: rgba(6, 78, 59, 0.45) !important;
        border-color: #059669 !important;
        color: #a7f3d0 !important;
    }
</style>
<div id="modalTimPengiriman" class="fixed inset-0 hidden bg-slate-900/60" style="z-index: 9990;">
    <div id="modalTimPengirimanBox"
        class="w-full h-full flex flex-col bg-white dark:bg-slate-900 overflow-hidden transition-transform duration-150"
        style="height: 100vh; display: flex; flex-direction: column;">

        <!-- Header Modal Bersih -->
        <div class="flex items-center justify-between px-4 sm:px-6 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 shrink-0">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-[#284c9a]/10 text-[#284c9a] dark:text-blue-400 flex items-center justify-center">
                    <i data-lucide="truck" class="w-4 h-4"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-800 dark:text-slate-100 leading-tight">Buat Tim Pengiriman (FPB & Pengiriman Driver)</h4>
                    <p class="text-[11px] text-slate-400">Lengkapi data driver, helper, rute, kendaraan, dan sesuaikan qty pengiriman jika diperlukan.</p>
                </div>
            </div>
            <button type="button" class="btnCloseModalTim w-8 h-8 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <!-- Body Modal -->
        <form id="formFpbPengiriman" class="flex-1 flex flex-col min-h-0" style="flex: 1 1 0%; min-height: 0; display: flex; flex-direction: column;" autocomplete="off">
            @csrf
            <input type="hidden" name="kode_cabang" id="modal_kode_cabang">
            <input type="hidden" name="kode_salesman" id="modal_kode_salesman">
            <div id="modalHiddenFakturs"></div>

            <div class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-4 bg-slate-50/50 dark:bg-slate-950/40" style="flex: 1 1 0%; min-height: 0; overflow-y: auto;">

                <!-- PALING ATAS: Rekap Qty Faktur Terceklis & Selisih -->
                <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-3.5 sm:p-4 shadow-2xs">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                        <div class="flex items-center gap-2">
                            <i data-lucide="bar-chart-3" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                            <h5 class="text-xs font-bold text-slate-700 dark:text-slate-200">Rekap Qty Faktur Terceklis & Selisih Pengiriman (Dus)</h5>
                            <span id="modalRekapFakturCount" class="inline-flex items-center px-2 py-0.5 rounded-md bg-blue-50 dark:bg-blue-950/50 text-[11px] font-bold text-[#284c9a] dark:text-blue-400 font-mono-num">0 Faktur</span>
                        </div>
                    </div>
                    <div class="overflow-x-auto rounded-lg border border-slate-200/80 dark:border-slate-800">
                        <table class="w-full text-left border-collapse whitespace-nowrap text-xs">
                            <thead>
                                <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                                    <th class="py-2 px-3" style="min-width: 170px;">Keterangan</th>
                                    @foreach ($produk as $pr)
                                        <th class="py-2 px-2.5 text-center font-mono-num" style="min-width: 68px;">{{ $pr->kode_produk }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-mono-num">
                                <tr class="bg-blue-50/40 dark:bg-blue-950/20 font-bold text-[#284c9a] dark:text-blue-300">
                                    <td class="py-1.5 px-3 text-[11px] uppercase tracking-wider">Rekap Qty Faktur</td>
                                    @foreach ($produk as $pr)
                                        <td class="py-1.5 px-2.5 text-center font-black" data-rekap-produk="{{ $pr->kode_produk }}"></td>
                                    @endforeach
                                </tr>
                                <tr class="bg-emerald-50/40 dark:bg-emerald-950/20 font-bold text-emerald-700 dark:text-emerald-300">
                                    <td class="py-1.5 px-3 text-[11px] uppercase tracking-wider">Total Dikirim (Semua Tim)</td>
                                    @foreach ($produk as $pr)
                                        <td class="py-1.5 px-2.5 text-center font-black" id="rekapTotalDikirim_{{ $pr->kode_produk }}"></td>
                                    @endforeach
                                </tr>
                                <tr class="bg-white dark:bg-slate-900 font-bold">
                                    <td class="py-1.5 px-3 text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300">Selisih (Faktur - Dikirim)</td>
                                    @foreach ($produk as $pr)
                                        <td class="py-1.5 px-2.5 text-center font-black" id="rekapSelisih_{{ $pr->kode_produk }}"></td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB MENU TIM PENGIRIMAN (Horizontal) -->
                <div class="flex items-center justify-between gap-2 flex-wrap">
                    <div id="timTabsList" class="flex items-center gap-1.5 overflow-x-auto pb-1"></div>
                    <button type="button" id="btnTambahTimPengiriman"
                        class="inline-flex items-center justify-center gap-1.5 h-[32px] px-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs cursor-pointer shrink-0">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Tambah Tim</span>
                    </button>
                </div>

                <!-- KONTEN TAB TIM PENGIRIMAN -->
                <div id="timContainers"></div>

            </div>

            <!-- Footer Tombol Aksi Utama (Pinned Bottom, Right-Aligned) -->
            <div class="flex items-center justify-end gap-2 px-4 sm:px-6 py-3 bg-white dark:bg-slate-900 border-t border-slate-200/80 dark:border-slate-800 shrink-0">
                <button type="button" class="btnCloseModalTim h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-bold hover:bg-slate-50 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="btnSubmitFpbPengiriman"
                    class="inline-flex items-center justify-center gap-1.5 h-[36px] px-5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold transition shadow-xs cursor-pointer">
                    <i data-lucide="save" class="w-3.5 h-3.5"></i>
                    <span>Simpan FPB & Pengiriman</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        const produkList = @json($produk->pluck('kode_produk')->values());
        const canSelectAllCabang = @json($canSelectAllCabang);
        const todayDate = "{{ date('Y-m-d') }}";
        let masterDrivers = @json($drivers->values());
        let masterHelpers = @json($helpers->values());
        let masterKendaraan = @json($kendaraan->values());
        let fakturDataMap = {};
        let modalRekapTotals = {};
        let modalPelangganMap = {};
        let modalPelangganOrder = [];
        let teamCounter = 0;

        // Init Flatpickr
        if (typeof flatpickr !== 'undefined') {
            flatpickr('.flatpickr-date', {
                dateFormat: 'Y-m-d',
                allowInput: false
            });
        }

        // Init Select2 Filter
        if ($.fn.select2) {
            $('.select2-filter').select2({
                width: '100%',
                allowClear: true,
                placeholder: function() {
                    return $(this).attr('id') === 'filter_cabang' ? 'Pilih Cabang' : 'Semua Salesman';
                }
            });

            $('.select2-modal').select2({
                width: '100%',
                allowClear: true,
                placeholder: 'Pilih...'
            }).on('select2:select select2:clear', function() {
                clearFieldError($(this));
            });

            $('.select2-modal-multi').select2({
                width: '100%',
                placeholder: 'Pilih Helper (opsional)'
            });
        }

        function formatQty(val) {
            const num = parseFloat(val) || 0;
            if (num === 0) return '-';
            return Number.isInteger(num) ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
        }

        function formatNum(val) {
            const num = parseFloat(val) || 0;
            return Number.isInteger(num) ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
        }

        // Inline Validation Helpers (V2 Standard)
        function markFieldError($field, message) {
            clearFieldError($field);
            $field.addClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            if ($field.hasClass('select2-hidden-accessible')) {
                $field.next('.select2-container').find('.select2-selection')
                    .addClass('!border-rose-500 !ring-1 !ring-rose-500');
            }
            const $wrap = $field.closest('.relative');
            $wrap.find('.pointer-events-none').first().removeClass('text-slate-400').addClass('text-rose-500');
            $wrap.after(`
                <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span>${message}</span>
                </p>
            `);
        }

        function clearFieldError($field) {
            $field.removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            if ($field.hasClass('select2-hidden-accessible')) {
                $field.next('.select2-container').find('.select2-selection')
                    .removeClass('!border-rose-500 !ring-1 !ring-rose-500');
            }
            const $wrap = $field.closest('.relative');
            $wrap.find('.pointer-events-none').first().removeClass('text-rose-500').addClass('text-slate-400');
            $wrap.next('.field-error-msg').remove();
        }

        $('#formFpbPengiriman').on('input change', 'input, select', function() {
            clearFieldError($(this));
        });

        // Update pilihan cabang -> load salesman, driver, helper, kendaraan
        function loadMasterByCabang(kodeCabang) {
            if (!kodeCabang) {
                $('#filter_salesman').html('<option value="">Semua Salesman</option>').trigger('change');
                masterDrivers = [];
                masterHelpers = [];
                masterKendaraan = [];
                return;
            }

            $.get("{{ route('fpbpengiriman.getbycabang') }}", { kode_cabang: kodeCabang }, function(res) {
                let optSales = '<option value="">Semua Salesman</option>';
                (res.salesman || []).forEach(s => {
                    optSales += `<option value="${s.kode_salesman}">${s.kode_salesman} - ${s.nama_salesman}</option>`;
                });
                $('#filter_salesman').html(optSales).trigger('change');

                masterDrivers = res.drivers || [];
                masterHelpers = res.helpers || [];
                masterKendaraan = res.kendaraan || [];
            });
        }

        if (canSelectAllCabang) {
            $('#filter_cabang').on('change', function() {
                loadMasterByCabang($(this).val());
            });
        }

        // Update counter checklist
        function updateSelectedUI() {
            const count = $('.chk-faktur:checked').length;
            $('#badgeSelectedCount').text(count);
            $('#btnBuatTimPengiriman').prop('disabled', count === 0);

            const totalAvailable = $('.chk-faktur').length;
            $('#checkAllFaktur').prop('checked', totalAvailable > 0 && count === totalAvailable);
        }

        // Load data faktur penjualan
        function loadFaktur() {
            const tanggal = $('#filter_tanggal').val();
            const kodeCabang = $('#filter_cabang').val();
            const kodeSalesman = $('#filter_salesman').val();
            const totalCols = 5 + produkList.length;

            if (!kodeCabang) {
                $('#tbodyFaktur').html(`
                    <tr>
                        <td colspan="${totalCols}" class="py-8 text-center text-rose-500 font-semibold text-xs">
                            Silakan pilih cabang terlebih dahulu.
                        </td>
                    </tr>
                `);
                return;
            }

            $('#tbodyFaktur').html(`
                <tr>
                    <td colspan="${totalCols}" class="py-8 text-center text-slate-400">
                        <div class="inline-flex items-center gap-2 text-xs font-semibold">
                            <svg class="animate-spin h-4 w-4 text-[#284c9a]" viewBox="0 0 24 24" fill="none">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <span>Memuat transaksi penjualan...</span>
                        </div>
                    </td>
                </tr>
            `);

            $.get("{{ route('fpbpengiriman.getfaktur') }}", {
                tanggal: tanggal,
                kode_cabang: kodeCabang,
                kode_salesman: kodeSalesman
            }, function(res) {
                const fakturs = res.fakturs || [];
                fakturDataMap = {};
                let sudahFpbCount = 0;

                if (fakturs.length === 0) {
                    $('#infoTotalFaktur').text('Total: 0 Faktur');
                    $('#infoSudahFpb').text('Sudah FPB: 0');
                    $('#tbodyFaktur').html(`
                        <tr>
                            <td colspan="${totalCols}" class="py-8 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center gap-1">
                                    <i data-lucide="inbox" class="w-6 h-6 text-slate-300 dark:text-slate-600"></i>
                                    <span class="text-xs font-medium">Tidak ada transaksi penjualan pada periode dan filter ini.</span>
                                </div>
                            </td>
                        </tr>
                    `);
                    updateSelectedUI();
                    if (window.lucide) lucide.createIcons();
                    return;
                }

                let html = '';
                fakturs.forEach(f => {
                    fakturDataMap[f.no_faktur] = f;
                    if (f.sudah_fpb) sudahFpbCount++;

                    let checkCell = '';
                    if (f.sudah_fpb) {
                        checkCell = `
                            <div class="inline-flex items-center justify-center gap-1 text-emerald-600 dark:text-emerald-400" title="Sudah masuk FPB: ${f.no_fpb}">
                                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                            </div>
                        `;
                    } else {
                        checkCell = `
                            <input type="checkbox" class="chk-faktur w-3.5 h-3.5 rounded border-slate-300 text-[#284c9a] focus:ring-0 cursor-pointer accent-[#284c9a]" value="${f.no_faktur}">
                        `;
                    }

                    let produkCells = '';
                    produkList.forEach(kp => {
                        const qty = f.qty_by_produk[kp] || 0;
                        produkCells += `<td class="py-1.5 px-2.5 text-right font-mono-num ${qty > 0 ? 'font-bold text-slate-800 dark:text-slate-100' : 'text-slate-300 dark:text-slate-600'}">${formatQty(qty)}</td>`;
                    });

                    html += `
                        <tr class="${f.sudah_fpb ? 'bg-emerald-50/40 dark:bg-emerald-950/10' : 'hover:bg-slate-50/80 dark:hover:bg-slate-800/40'} transition-colors">
                            <td class="py-1.5 px-3 text-center">${checkCell}</td>
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">
                                ${f.no_faktur}
                                ${f.sudah_fpb ? `<span class="ml-1 inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">${f.no_fpb}</span>` : ''}
                            </td>
                            <td class="py-1.5 px-3 text-slate-700 dark:text-slate-300">${f.nama_salesman}</td>
                            <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-700 dark:text-slate-300">${f.kode_pelanggan}</td>
                            <td class="py-1.5 px-3 text-slate-800 dark:text-slate-100 font-medium">${f.nama_pelanggan}</td>
                            ${produkCells}
                        </tr>
                    `;
                });

                $('#infoTotalFaktur').text(`Total: ${fakturs.length} Faktur`);
                $('#infoSudahFpb').text(`Sudah FPB: ${sudahFpbCount}`);
                $('#tbodyFaktur').html(html);
                updateSelectedUI();
                if (window.lucide) lucide.createIcons();
            });
        }

        $('#btnFilterFaktur').on('click', loadFaktur);

        $('#checkAllFaktur').on('change', function() {
            const checked = $(this).is(':checked');
            $('.chk-faktur').prop('checked', checked);
            updateSelectedUI();
        });

        $(document).on('change', '.chk-faktur', updateSelectedUI);

        // Hitung ulang subtotal per tim, total semua tim, dan selisih vs rekap faktur
        function recalculatePengirimanTotals() {
            const globalProdukTotals = {};
            produkList.forEach(kp => globalProdukTotals[kp] = 0);

            $('.tim-card').each(function() {
                const tIdx = $(this).data('team-index');
                produkList.forEach(kp => {
                    let teamSum = 0;
                    $(this).find(`.input-qty-kirim[data-produk="${kp}"]`).each(function() {
                        const val = parseFloat($(this).val()) || 0;
                        $(this).toggleClass('qty-filled', val > 0);
                        teamSum += val;
                    });
                    globalProdukTotals[kp] += teamSum;
                    $(`#teamTotal_${tIdx}_${kp}`).text(teamSum > 0 ? formatNum(teamSum) : '');
                });
            });

            produkList.forEach(kp => {
                const dikirim = globalProdukTotals[kp] || 0;
                const faktur = modalRekapTotals[kp] || 0;
                const selisih = Math.round((faktur - dikirim) * 100) / 100;

                $(`#rekapTotalDikirim_${kp}`).text(dikirim > 0 ? formatNum(dikirim) : '');

                const $selCell = $(`#rekapSelisih_${kp}`);
                $selCell.removeClass('text-rose-600 dark:text-rose-400 text-amber-600 dark:text-amber-400 text-emerald-600 dark:text-emerald-400');

                if (faktur === 0 && dikirim === 0) {
                    $selCell.text('');
                } else if (selisih === 0) {
                    $selCell.text('0').addClass('text-emerald-600 dark:text-emerald-400');
                } else if (selisih > 0) {
                    $selCell.text(formatNum(selisih)).addClass('text-rose-600 dark:text-rose-400');
                } else {
                    $selCell.text(formatNum(selisih)).addClass('text-amber-600 dark:text-amber-400');
                }
            });
        }

        $(document).on('input', '.input-qty-kirim', recalculatePengirimanTotals);

        function buildTeamOptions() {
            let optDriver = '<option value="">Pilih Driver *</option>';
            masterDrivers.forEach(d => {
                optDriver += `<option value="${d.kode_driver_helper}">${d.nama_driver_helper}</option>`;
            });

            let optHelper = '';
            masterHelpers.forEach(h => {
                optHelper += `<option value="${h.kode_driver_helper}">${h.nama_driver_helper}</option>`;
            });

            let optKendaraan = '<option value="">Pilih Kendaraan (opsional)</option>';
            masterKendaraan.forEach(k => {
                optKendaraan += `<option value="${k.kode_kendaraan}">${k.no_polisi}${k.merek ? ' (' + k.merek + ')' : ''}</option>`;
            });

            return { optDriver, optHelper, optKendaraan };
        }

        function switchTeamTab(tIdx) {
            $('.tim-tab-btn').each(function() {
                const isActive = $(this).data('team-index') == tIdx;
                $(this)
                    .toggleClass('bg-[#284c9a] text-white shadow-xs border-transparent', isActive)
                    .toggleClass('bg-white dark:bg-slate-900 border-slate-200/80 dark:border-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50', !isActive);
            });
            $('.tim-card').addClass('hidden');
            $(`.tim-card[data-team-index="${tIdx}"]`).removeClass('hidden');
        }

        function updateTeamHeaders() {
            $('.tim-card').each(function(idx) {
                const num = idx + 1;
                const tIdx = $(this).data('team-index');
                $(this).find('.tim-title').text(`Tim Pengiriman #${num}`);
                $(this).find('.tim-table-title').text(`Rincian Pengiriman per Pelanggan — Tim #${num}`);
                $(this).find('.tim-subtotal-label').text(`Total Pengiriman Tim #${num}`);
                $(`.tim-tab-btn[data-team-index="${tIdx}"] .tim-tab-label`).text(`Tim Pengiriman #${num}`);
            });
        }

        function addTeamBlock(prefillMode) {
            const tIdx = ++teamCounter;
            const { optDriver, optHelper, optKendaraan } = buildTeamOptions();
            const isFirstTeam = $('.tim-card').length === 0;

            // Hitung sisa per pelanggan jika prefillMode === 'remaining'
            const allocatedMap = {};
            if (prefillMode === 'remaining') {
                modalPelangganOrder.forEach(kodePel => {
                    allocatedMap[kodePel] = {};
                    produkList.forEach(kp => {
                        let sumAllocated = 0;
                        $(`.tim-card .input-qty-kirim[data-pelanggan="${kodePel}"][data-produk="${kp}"]`).each(function() {
                            sumAllocated += parseFloat($(this).val()) || 0;
                        });
                        allocatedMap[kodePel][kp] = sumAllocated;
                    });
                });
            }

            let headerProdukCols = '';
            let footerProdukCols = '';
            produkList.forEach(kp => {
                headerProdukCols += `<th class="py-2 px-2 text-center font-mono-num" style="min-width: 74px; width: 74px;">${kp}</th>`;
                footerProdukCols += `<td class="py-2 px-2 text-center text-[#284c9a] dark:text-blue-400" id="teamTotal_${tIdx}_${kp}"></td>`;
            });

            let rowsHtml = '';
            modalPelangganOrder.forEach(kodePel => {
                const pel = modalPelangganMap[kodePel];
                let inputsHtml = '';
                produkList.forEach(kp => {
                    const baseQty = pel.qty_by_produk[kp] || 0;
                    let qty = 0;
                    if (prefillMode === 'full') {
                        qty = baseQty;
                    } else if (prefillMode === 'remaining') {
                        qty = Math.max(0, Math.round((baseQty - (allocatedMap[kodePel][kp] || 0)) * 100) / 100);
                    }
                    inputsHtml += `
                        <td class="py-1 px-1.5" style="min-width: 74px;">
                            <input type="number" step="0.01" min="0"
                                name="teams[${tIdx}][rows][${kodePel}][produk][${kp}]"
                                value="${qty > 0 ? formatNum(qty) : ''}"
                                data-pelanggan="${kodePel}"
                                data-produk="${kp}"
                                style="min-width: 64px; height: 30px;"
                                class="input-qty-kirim ${qty > 0 ? 'qty-filled' : ''} w-full px-2 text-right text-xs font-bold font-mono-num rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                        </td>
                    `;
                });

                rowsHtml += `
                    <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                        <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">
                            ${pel.kode_pelanggan}
                            <input type="hidden" name="teams[${tIdx}][rows][${kodePel}][kode_pelanggan]" value="${pel.kode_pelanggan}">
                        </td>
                        <td class="py-1.5 px-3 text-slate-800 dark:text-slate-100 font-medium">${pel.nama_pelanggan}</td>
                        ${inputsHtml}
                    </tr>
                `;
            });

            const removeBtnHtml = isFirstTeam ? '' : `
                <button type="button" class="btnRemoveTeam inline-flex items-center gap-1 h-[28px] px-2.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 dark:bg-rose-950/40 dark:text-rose-400 text-[11px] font-bold transition cursor-pointer">
                    <i data-lucide="trash-2" class="w-3 h-3"></i>
                    <span>Hapus Tim</span>
                </button>
            `;

            const teamHtml = `
                <div class="tim-card rounded-xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-3.5 sm:p-4 shadow-2xs space-y-3" data-team-index="${tIdx}">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100 dark:border-slate-800">
                        <div class="flex items-center gap-2">
                            <i data-lucide="truck" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                            <h5 class="tim-title text-xs font-bold text-slate-800 dark:text-slate-100">Tim Pengiriman</h5>
                        </div>
                        ${removeBtnHtml}
                    </div>

                    <!-- Form Tim & Armada (No-Label) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5 items-start">
                        <div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                                </div>
                                <input type="text" name="teams[${tIdx}][tanggal]" value="${todayDate}" placeholder="Tanggal Pengiriman *" readonly
                                    class="team-tanggal flatpickr-date w-full h-[36px] pl-8 pr-2.5 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition cursor-pointer">
                            </div>
                        </div>

                        <div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                                    <i data-lucide="user-cog" class="w-3.5 h-3.5"></i>
                                </div>
                                <select name="teams[${tIdx}][kode_driver]" data-placeholder="Pilih Driver *" class="team-driver select2-team w-full h-[36px] pl-9 pr-7 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
                                    ${optDriver}
                                </select>
                            </div>
                        </div>

                        <div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                                    <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                                </div>
                                <select name="teams[${tIdx}][kode_kendaraan]" data-placeholder="Pilih Kendaraan (opsional)" class="team-kendaraan select2-team w-full h-[36px] pl-9 pr-7 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
                                    ${optKendaraan}
                                </select>
                            </div>
                        </div>

                        <div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                                </div>
                                <input type="text" name="teams[${tIdx}][area_rute]" placeholder="Wilayah / Rute (contoh: Ciamis - Banjar)"
                                    class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-2.5 items-start">
                        <div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                                </div>
                                <input type="text" name="teams[${tIdx}][catatan]" placeholder="Catatan / Keterangan pengiriman (opsional)"
                                    class="w-full h-[36px] pl-8 pr-3 text-xs font-medium rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                            </div>
                        </div>

                        <div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                                    <i data-lucide="users" class="w-3.5 h-3.5"></i>
                                </div>
                                <select name="teams[${tIdx}][kode_helper][]" multiple data-placeholder="Pilih Helper (opsional, bisa lebih dari 1)" class="select2-team-multi w-full min-h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
                                    ${optHelper}
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Pengiriman per Pelanggan -->
                    <div class="overflow-x-auto rounded-lg border border-slate-200/80 dark:border-slate-800">
                        <table class="w-full text-left border-collapse whitespace-nowrap text-xs">
                            <thead>
                                <tr class="bg-[#284c9a] text-white">
                                    <th colspan="${2 + produkList.length}" class="tim-table-title px-3.5 py-2 text-xs font-bold">
                                        Rincian Pengiriman per Pelanggan
                                    </th>
                                </tr>
                                <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                                    <th class="py-2 px-3">Kode Pelanggan</th>
                                    <th class="py-2 px-3" style="min-width: 220px;">Nama Pelanggan</th>
                                    ${headerProdukCols}
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">${rowsHtml}</tbody>
                            <tfoot>
                                <tr class="bg-slate-100 dark:bg-slate-800/80 font-black text-slate-800 dark:text-slate-100 font-mono-num">
                                    <td colspan="2" class="tim-subtotal-label py-2 px-3 text-right text-[11px] uppercase tracking-wider">Total Pengiriman Tim</td>
                                    ${footerProdukCols}
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            `;

            const $teamEl = $(teamHtml);
            $('#timContainers').append($teamEl);

            // Tambahkan Tab Button di bar horizontal
            const removeTabIcon = isFirstTeam ? '' : `
                <span class="btnRemoveTeam ml-1 inline-flex items-center justify-center w-4 h-4 rounded-full hover:bg-rose-500 hover:text-white transition" title="Hapus Tim">
                    <i data-lucide="x" class="w-3 h-3"></i>
                </span>
            `;
            const $tabBtn = $(`
                <button type="button" class="tim-tab-btn inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg border text-xs font-bold transition cursor-pointer shrink-0" data-team-index="${tIdx}">
                    <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                    <span class="tim-tab-label">Tim Pengiriman</span>
                    ${removeTabIcon}
                </button>
            `);
            $('#timTabsList').append($tabBtn);

            if (typeof flatpickr !== 'undefined') {
                flatpickr($teamEl.find('.flatpickr-date')[0], {
                    dateFormat: 'Y-m-d',
                    allowInput: false
                });
            }

            if ($.fn.select2) {
                $teamEl.find('.select2-team').select2({
                    width: '100%',
                    allowClear: true,
                    placeholder: function() {
                        return $(this).data('placeholder') || 'Pilih...';
                    }
                }).on('select2:select select2:clear', function() {
                    clearFieldError($(this));
                });

                $teamEl.find('.select2-team-multi').select2({
                    width: '100%',
                    placeholder: 'Pilih Helper (opsional, bisa lebih dari 1)'
                });
            }

            updateTeamHeaders();
            switchTeamTab(tIdx);
            recalculatePengirimanTotals();
            if (window.lucide) lucide.createIcons();
        }

        // Buka Modal Buat Tim Pengiriman
        function openModalTim() {
            const selectedFakturs = $('.chk-faktur:checked').map(function() {
                return $(this).val();
            }).get();

            if (selectedFakturs.length === 0) return;

            $('#modal_kode_cabang').val($('#filter_cabang').val());
            $('#modal_kode_salesman').val($('#filter_salesman').val());

            // Hidden inputs no_faktur[]
            let hiddenHtml = '';
            selectedFakturs.forEach(nf => {
                hiddenHtml += `<input type="hidden" name="no_faktur[]" value="${nf}">`;
            });
            $('#modalHiddenFakturs').html(hiddenHtml);

            // Hitung Rekap Qty Faktur & Kelompokkan per Pelanggan
            modalRekapTotals = {};
            produkList.forEach(kp => modalRekapTotals[kp] = 0);

            modalPelangganMap = {};
            modalPelangganOrder = [];
            selectedFakturs.forEach(nf => {
                const f = fakturDataMap[nf];
                if (!f) return;

                if (!modalPelangganMap[f.kode_pelanggan]) {
                    modalPelangganMap[f.kode_pelanggan] = {
                        kode_pelanggan: f.kode_pelanggan,
                        nama_pelanggan: f.nama_pelanggan,
                        qty_by_produk: {}
                    };
                    produkList.forEach(kp => modalPelangganMap[f.kode_pelanggan].qty_by_produk[kp] = 0);
                    modalPelangganOrder.push(f.kode_pelanggan);
                }

                produkList.forEach(kp => {
                    const qty = parseFloat(f.qty_by_produk[kp]) || 0;
                    modalRekapTotals[kp] += qty;
                    modalPelangganMap[f.kode_pelanggan].qty_by_produk[kp] += qty;
                });
            });

            // Isi Rekap Qty Faktur
            $('#modalRekapFakturCount').text(`${selectedFakturs.length} Faktur`);
            produkList.forEach(kp => {
                const tot = modalRekapTotals[kp] || 0;
                $(`[data-rekap-produk="${kp}"]`).text(tot > 0 ? formatNum(tot) : '');
            });

            // Reset & buat Tim #1
            teamCounter = 0;
            $('#timTabsList').empty();
            $('#timContainers').empty();
            addTeamBlock('full');

            $('#modalTimPengiriman').removeClass('hidden').addClass('flex');
            if (window.lucide) lucide.createIcons();
        }

        function closeModalTim() {
            $('#modalTimPengiriman').removeClass('flex').addClass('hidden');
            $('#timTabsList').empty();
            $('#timContainers').empty();
            $('#formFpbPengiriman .field-error-msg').remove();
        }

        $('#btnBuatTimPengiriman').on('click', openModalTim);
        $('.btnCloseModalTim').on('click', closeModalTim);
        $('#btnTambahTimPengiriman').on('click', function() {
            addTeamBlock('remaining');
        });
        $(document).on('click', '.tim-tab-btn', function(e) {
            if ($(e.target).closest('.btnRemoveTeam').length) return;
            switchTeamTab($(this).data('team-index'));
        });
        $(document).on('click', '.btnRemoveTeam', function(e) {
            e.stopPropagation();
            const $card = $(this).closest('.tim-card');
            const tIdx = $card.length ? $card.data('team-index') : $(this).closest('.tim-tab-btn').data('team-index');
            const wasActive = !$(`.tim-card[data-team-index="${tIdx}"]`).hasClass('hidden');

            $(`.tim-card[data-team-index="${tIdx}"]`).remove();
            $(`.tim-tab-btn[data-team-index="${tIdx}"]`).remove();
            updateTeamHeaders();

            if (wasActive) {
                const firstRemaining = $('.tim-card').first().data('team-index');
                if (firstRemaining) switchTeamTab(firstRemaining);
            }
            recalculatePengirimanTotals();
        });

        // Static backdrop bounce feedback (anti tutup sembarangan)
        $('#modalTimPengiriman').on('click', function(e) {
            if (e.target === this) {
                const $box = $('#modalTimPengirimanBox');
                $box.addClass('scale-[1.015]');
                setTimeout(() => $box.removeClass('scale-[1.015]'), 150);
            }
        });

        // Submit Form FPB & Pengiriman
        $('#formFpbPengiriman').on('submit', function(e) {
            e.preventDefault();
            const $form = $(this);
            let hasError = false;
            let $firstError = null;

            let firstErrorTeamIdx = null;
            $('.tim-card').each(function() {
                const tIdx = $(this).data('team-index');
                const $tanggal = $(this).find('.team-tanggal');
                const $driver = $(this).find('.team-driver');

                if (!$tanggal.val()) {
                    markFieldError($tanggal, 'Tanggal wajib diisi!');
                    hasError = true;
                    if (!$firstError) {
                        $firstError = $tanggal;
                        firstErrorTeamIdx = tIdx;
                    }
                }
                if (!$driver.val()) {
                    markFieldError($driver, 'Driver wajib dipilih!');
                    hasError = true;
                    if (!$firstError) {
                        $firstError = $driver;
                        firstErrorTeamIdx = tIdx;
                    }
                }
            });

            if (hasError) {
                if (firstErrorTeamIdx) switchTeamTab(firstErrorTeamIdx);
                if ($firstError) $firstError.focus();
                return;
            }

            const $btn = $('#btnSubmitFpbPengiriman');
            const originalHtml = $btn.html();
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Menyimpan...</span>
            `);

            $.ajax({
                url: "{{ route('fpbpengiriman.store') }}",
                type: 'POST',
                data: $form.serialize(),
                success: function(res) {
                    closeModalTim();
                    if (typeof window.showToast === 'function') {
                        window.showToast('success', res.message);
                    } else if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message });
                    }
                    loadFaktur();
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan data.';
                    if (typeof window.showToast === 'function') {
                        window.showToast('error', msg);
                    } else if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed pointer-events-none').html(originalHtml);
                    if (window.lucide) lucide.createIcons();
                }
            });
        });

        // Auto-load untuk user cabang
        if (!canSelectAllCabang) {
            loadFaktur();
        }
    });
</script>
@endpush
