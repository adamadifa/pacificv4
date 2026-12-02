@extends('layouts.app')
@section('titlepage', 'Owner Dashboard')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <span class="text-slate-400">Home</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Owner Dashboard</span>
    </div>
@endsection

@section('content')
<div class="max-w-2xl mx-auto space-y-3 pb-6">

    <!-- HERO BALANCE CARD (PACIFIC NAVY V2) -->
    <div class="relative overflow-hidden rounded-xl bg-[#284c9a] text-white p-4 shadow-xs">
        <div class="absolute inset-0 bg-radial from-white/[0.05] to-transparent pointer-events-none"></div>
        <svg class="absolute right-0 bottom-0 w-28 h-28 text-white/[0.06] pointer-events-none" viewBox="0 0 100 100" fill="none">
            <circle cx="100" cy="100" r="45" stroke="currentColor" stroke-width="1.5" stroke-dasharray="3 3"/>
            <circle cx="100" cy="100" r="78" stroke="currentColor" stroke-width="1"/>
        </svg>
        <div class="absolute -right-2 -bottom-2 text-white/[0.08] pointer-events-none">
            <i data-lucide="wallet" class="w-20 h-20 stroke-[1.2]"></i>
        </div>

        <div class="relative z-10 space-y-3">
            <div class="flex items-center justify-between">
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-white/15 text-white/90 text-[10px] font-bold uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Total Saldo
                </span>
                <span class="text-[11px] font-bold font-mono-num text-white/80">
                    {{ date('d M Y', strtotime($tanggal)) }}
                </span>
            </div>

            <div>
                <h1 class="text-2xl sm:text-3xl font-black font-mono-num tracking-tight leading-none">
                    Rp {{ formatAngka($total_net) }}
                </h1>
                <p class="text-[11px] text-white/65 mt-1">Akumulasi saldo rekening &amp; kas besar</p>
            </div>
        </div>
    </div>

    <!-- FILTER TANGGAL (NO-LABEL COMPACT V2) -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs p-3">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
            </div>
            <input type="text" id="tanggal_filter_display" value="{{ $tanggal }}" placeholder="Pilih Tanggal" readonly
                class="flatpickr-date w-full h-[36px] pl-8 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-2 focus:ring-[#284c9a]/15 transition cursor-pointer">
            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
            </div>
        </div>
    </div>

    <!-- REKAP REKENING -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs p-3 sm:p-3.5">
        <div class="flex items-center justify-between pb-2 mb-2.5 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="landmark" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
                <h4 class="text-xs font-bold text-slate-700 dark:text-slate-200">Rekap Rekening</h4>
            </div>
            <span class="text-[10px] font-semibold text-slate-400">Tap item untuk detail</span>
        </div>

        <div class="space-y-2">
            <div class="btn-detail-saldoawal flex items-center justify-between p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-950/50 text-[#284c9a] dark:text-blue-400 flex items-center justify-center shrink-0">
                        <i data-lucide="wallet" class="w-4 h-4"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Saldo Awal</span>
                </div>
                <span class="text-xs font-bold font-mono-num text-[#284c9a] dark:text-blue-400">Rp {{ formatAngka($saldo_awal) }}</span>
            </div>

            <div class="btn-detail-mutasi flex items-center justify-between p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition" data-jenis="K">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                        <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Penerimaan</span>
                </div>
                <span class="text-xs font-bold font-mono-num text-emerald-600 dark:text-emerald-400">+ Rp {{ formatAngka($penerimaan) }}</span>
            </div>

            <div class="btn-detail-mutasi flex items-center justify-between p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition" data-jenis="D">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
                        <i data-lucide="arrow-down-left" class="w-4 h-4"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Pengeluaran</span>
                </div>
                <span class="text-xs font-bold font-mono-num text-rose-600 dark:text-rose-400">- Rp {{ formatAngka($pengeluaran) }}</span>
            </div>

            <div class="pt-2.5 mt-1 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between px-2">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400">Net. (Saldo Akhir)</span>
                <span class="text-sm font-black font-mono-num text-[#284c9a] dark:text-blue-400">Rp {{ formatAngka($net) }}</span>
            </div>
        </div>
    </div>

    <!-- REKAP KAS BESAR -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs p-3 sm:p-3.5">
        <div class="flex items-center justify-between pb-2 mb-2.5 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="safe" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
                <h4 class="text-xs font-bold text-slate-700 dark:text-slate-200">Rekap Kas Besar</h4>
            </div>
            <span class="text-[10px] font-semibold text-slate-400">Tap item untuk detail</span>
        </div>

        <div class="space-y-2">
            <div class="btn-detail-saldoawal-kb flex items-center justify-between p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-950/50 text-[#284c9a] dark:text-blue-400 flex items-center justify-center shrink-0">
                        <i data-lucide="wallet" class="w-4 h-4"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Saldo Awal</span>
                </div>
                <span class="text-xs font-bold font-mono-num text-[#284c9a] dark:text-blue-400">Rp {{ formatAngka($saldo_awal_kb) }}</span>
            </div>

            <div class="btn-detail-mutasi-kb flex items-center justify-between p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition" data-jenis="K">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                        <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Penerimaan</span>
                </div>
                <span class="text-xs font-bold font-mono-num text-emerald-600 dark:text-emerald-400">+ Rp {{ formatAngka($penerimaan_kb) }}</span>
            </div>

            <div class="btn-detail-mutasi-kb flex items-center justify-between p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition" data-jenis="D">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
                        <i data-lucide="arrow-down-left" class="w-4 h-4"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Pengeluaran</span>
                </div>
                <span class="text-xs font-bold font-mono-num text-rose-600 dark:text-rose-400">- Rp {{ formatAngka($pengeluaran_kb) }}</span>
            </div>

            <div class="pt-2.5 mt-1 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between px-2">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400">Net. (Saldo Akhir)</span>
                <span class="text-sm font-black font-mono-num text-[#284c9a] dark:text-blue-400">Rp {{ formatAngka($net_kb) }}</span>
            </div>
        </div>
    </div>

    <!-- RINCIAN PER BANK -->
    @if (isset($bank))
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs p-3 sm:p-3.5">
            <div class="flex items-center justify-between pb-2 mb-2.5 border-b border-slate-100 dark:border-slate-800">
                <div class="flex items-center gap-2">
                    <i data-lucide="building-2" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
                    <h4 class="text-xs font-bold text-slate-700 dark:text-slate-200">Rincian Per Bank</h4>
                </div>
                <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-[10px] font-bold font-mono-num">
                    {{ count($bank) }} Akun
                </span>
            </div>

            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach ($bank as $b)
                    <div class="py-2.5 first:pt-1 last:pb-1 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-[#284c9a] dark:text-blue-400 flex items-center justify-center shrink-0">
                                <i data-lucide="landmark" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">{{ $b->nama_bank }}</p>
                                <p class="text-[11px] font-mono-num text-slate-400 truncate">{{ $b->no_rekening }}</p>
                            </div>
                        </div>

                        <div class="text-right shrink-0">
                            <p class="text-xs font-black font-mono-num text-slate-800 dark:text-slate-100">Rp {{ formatAngka($b->saldo) }}</p>
                            <div class="flex items-center justify-end gap-2 mt-0.5 text-[10px] font-mono-num font-bold">
                                <span class="text-emerald-600 dark:text-emerald-400">+{{ formatAngka($b->rekap_kredit) }}</span>
                                <span class="text-rose-600 dark:text-rose-400">-{{ formatAngka($b->rekap_debet) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<!-- MODAL DETAIL V2 (STATIC BACKDROP) -->
<div id="modalDetail" class="hidden fixed inset-0 z-50 items-center justify-center p-3 bg-slate-900/60 backdrop-blur-xs">
    <div style="max-height: 85vh;" class="w-full max-w-lg rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xl overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 shrink-0">
            <div class="flex items-center gap-2">
                <i data-lucide="file-text" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h5 id="modalTitle" class="text-sm font-bold text-slate-800 dark:text-slate-100">Detail Keuangan</h5>
            </div>
            <button type="button" id="btnCloseModalDetail"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalBody" style="flex: 1 1 auto; min-height: 0; overflow-y: auto; -webkit-overflow-scrolling: touch;" class="p-3 sm:p-4 text-xs"></div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        if (typeof lucide !== 'undefined') lucide.createIcons();

        if (typeof flatpickr !== 'undefined') {
            flatpickr("#tanggal_filter_display", {
                dateFormat: "Y-m-d",
                defaultDate: "{{ $tanggal }}",
                altInput: true,
                altFormat: "d F Y",
                onChange: function(selectedDates, dateStr) {
                    if (dateStr) {
                        window.location.href = "{{ URL::current() }}?tanggal=" + dateStr + "&dari=" + dateStr + "&sampai=" + dateStr;
                    }
                }
            });
        }

        function openDetailModal(title, url, params) {
            $("#modalTitle").text(title);
            $("#modalBody").html(`
                <div class="flex items-center justify-center py-8 gap-2 text-xs text-slate-400">
                    <svg class="animate-spin h-4 w-4 text-[#284c9a]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span>Memuat data...</span>
                </div>
            `);
            $("#modalDetail").removeClass("hidden").addClass("flex");

            $.ajax({
                url: url,
                type: "GET",
                data: params,
                success: function(response) {
                    $("#modalBody").html(response);
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                },
                error: function() {
                    $("#modalBody").html('<p class="text-center py-6 text-rose-500 font-semibold">Gagal memuat detail data.</p>');
                }
            });
        }

        $("#btnCloseModalDetail").on("click", function() {
            $("#modalDetail").addClass("hidden").removeClass("flex");
        });

        const tanggal = "{{ $tanggal }}";

        $(".btn-detail-saldoawal").on("click", function() {
            openDetailModal("Detail Saldo Rekening (" + tanggal + ")", "{{ route('dashboard.getdetailsaldoawal') }}", { tanggal });
        });

        $(".btn-detail-mutasi").on("click", function() {
            const jenis = $(this).data("jenis");
            const title = jenis == "K" ? "Penerimaan Rekening" : "Pengeluaran Rekening";
            openDetailModal(title + " (" + tanggal + ")", "{{ route('dashboard.getdetailmutasi') }}", { tanggal, jenis });
        });

        $(".btn-detail-saldoawal-kb").on("click", function() {
            openDetailModal("Detail Saldo Kas Besar (" + tanggal + ")", "{{ route('dashboard.getdetailsaldoawalkb') }}", { tanggal });
        });

        $(".btn-detail-mutasi-kb").on("click", function() {
            const jenis = $(this).data("jenis");
            const title = jenis == "K" ? "Penerimaan Kas Besar" : "Pengeluaran Kas Besar";
            openDetailModal(title + " (" + tanggal + ")", "{{ route('dashboard.getdetailmutasikb') }}", { tanggal, jenis });
        });
    });
</script>
@endpush
