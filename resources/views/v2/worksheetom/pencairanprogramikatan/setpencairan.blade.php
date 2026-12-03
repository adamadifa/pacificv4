@extends('layouts.app')
@section('titlepage', 'Atur Pencairan Program Ikatan')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('pencairanprogramikatan.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Pencairan Program Ikatan</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">{{ $pencairanprogram->kode_pencairan }}</span>
    </div>
@endsection

@section('content')
<div class="space-y-4">
    <!-- Top Header & Executive Summary -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 pb-2.5 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-2.5">
                <a href="{{ route('pencairanprogramikatan.index') }}"
                   class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-bold transition shrink-0">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Kembali</span>
                </a>
                <div>
                    <h1 class="text-sm font-extrabold text-slate-800 dark:text-slate-100 leading-tight">Atur Pencairan Program Ikatan</h1>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Kelola peserta pencairan, realisasi penjualan, dan reward pelanggan.</p>
                </div>
            </div>

            @can('pencairanprogramikt.create')
                @if (($user->hasRole(['operation manager', 'sales marketing manager']) && $pencairanprogram->rsm == null && $pencairanprogram->status == 0) || $user->hasRole('super admin'))
                    <button type="button" id="btnTambahPelangganPencairan"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] active:scale-[0.98] text-white text-xs font-bold shadow-xs transition cursor-pointer shrink-0">
                        <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                        <span>Tambah Pelanggan</span>
                    </button>
                @endif
            @endcan
        </div>

        <!-- Executive Summary Strip -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 text-xs">
            <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-800">
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Kode Pencairan</span>
                <span class="font-bold text-[#284c9a] dark:text-blue-400 font-mono-num">{{ $pencairanprogram->kode_pencairan }}</span>
            </div>
            <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-800">
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Tanggal</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ DateToIndo($pencairanprogram->tanggal) }}</span>
            </div>
            <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-800">
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Periode Penjualan</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ $namabulan[$pencairanprogram->bulan] }} {{ $pencairanprogram->tahun }}</span>
            </div>
            <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-800">
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">No. Dokumen</span>
                <span class="font-bold text-slate-700 dark:text-slate-200 font-mono-num">{{ $pencairanprogram->nomor_dokumen }}</span>
            </div>
            <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-800">
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Program</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ $pencairanprogram->nama_program }}</span>
            </div>
            <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-800">
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Cabang</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ strtoupper($pencairanprogram->nama_cabang) }}</span>
            </div>
        </div>
    </div>

    <!-- Form Filter di Luar Card Tabel (Full Width) -->
    <div class="relative w-full">
        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
            <i data-lucide="search" class="w-3.5 h-3.5"></i>
        </div>
        <input type="text" id="filterPelangganPencairan" placeholder="Cari kode, nama pelanggan, atau bank..."
            class="w-full h-[36px] pl-8 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-700 dark:text-slate-200 shadow-2xs focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
        <button type="button" id="clearFilterPelangganPencairan" title="Bersihkan"
            class="hidden absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
            <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
        </button>
    </div>

    <!-- Detail Pencairan Table Card (Pure CSS Sticky Columns, Tanpa DataTables) -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
        <div class="px-3.5 py-2 bg-[#284c9a] text-white flex items-center justify-between">
            <div class="flex items-center gap-2 text-xs font-bold text-white">
                <i data-lucide="users" class="w-3.5 h-3.5 text-blue-200"></i>
                <span>Daftar Pelanggan Pencairan</span>
            </div>
            <span class="px-2 py-0.5 rounded-md bg-white/15 text-[11px] font-bold font-mono-num text-white">
                {{ $detail->count() }} Pelanggan
            </span>
        </div>

        <div class="overflow-x-auto relative">
            <table class="w-full text-left border-separate border-spacing-0 whitespace-nowrap text-xs" id="tabelSetPencairan">
                <thead>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th rowspan="2" class="sticky-col sticky-l0 py-2 px-3 border-r border-b border-white/10 text-center sticky left-0 z-30 bg-[#1e3a78]">No.</th>
                        <th rowspan="2" class="sticky-col sticky-l1 py-2 px-3 border-r border-b border-white/10 sticky z-30 bg-[#1e3a78]">Kode</th>
                        <th rowspan="2" class="sticky-col sticky-l2 py-2 px-3 border-r border-b border-white/10 sticky z-30 bg-[#1e3a78] min-w-[200px] shadow-[2px_0_5px_-2px_rgba(0,0,0,0.28)]">Nama Pelanggan</th>
                        <th colspan="3" class="py-1.5 px-3 border-b border-r border-white/10 text-center">Budget</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-b border-white/10 text-center">Target</th>
                        <th colspan="3" class="py-1.5 px-3 border-b border-r border-white/10 text-center">Realisasi</th>
                        <th class="py-1.5 px-3 border-b border-r border-white/10 text-center">Reward</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-b border-white/10">Pembayaran</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-b border-white/10">No. Rekening</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-b border-white/10">Pemilik</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-b border-white/10">Bank</th>
                        <th rowspan="2" class="sticky-col sticky-r2 py-2 px-3 border-l border-r border-b border-white/10 text-center sticky z-30 bg-[#1e3a78] shadow-[-2px_0_5px_-2px_rgba(0,0,0,0.28)]">Bukti</th>
                        <th rowspan="2" class="sticky-col sticky-r1 py-2 px-3 border-r border-b border-white/10 text-center sticky z-30 bg-[#1e3a78]">Status</th>
                        <th rowspan="2" class="sticky-col sticky-r0 py-2 px-3 border-b border-white/10 text-center sticky right-0 z-30 bg-[#1e3a78]">Aksi</th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[10.5px] font-bold uppercase tracking-wider">
                        <th class="py-1.5 px-2.5 border-r border-b border-white/10 text-right">SMM</th>
                        <th class="py-1.5 px-2.5 border-r border-b border-white/10 text-right">RSM</th>
                        <th class="py-1.5 px-2.5 border-r border-b border-white/10 text-right">GM</th>
                        <th class="py-1.5 px-2.5 border-r border-b border-white/10 text-center">Tunai</th>
                        <th class="py-1.5 px-2.5 border-r border-b border-white/10 text-center">Kredit</th>
                        <th class="py-1.5 px-2.5 border-r border-b border-white/10 text-center">Total</th>
                        <th class="py-1.5 px-2.5 border-r border-b border-white/10 text-right">Total</th>
                    </tr>
                </thead>
                <tbody id="loaddetailpencairan" class="text-xs">
                    @php
                        $bb_dep = ['PRIK004', 'PRIK001'];
                    @endphp
                    @forelse ($detail as $d)
                        @php
                            $total_reward = $d->total_reward > 1000000 && !in_array($d->kode_program, $bb_dep) ? 1000000 : $d->total_reward;
                        @endphp
                        <tr class="row-pelanggan group hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors"
                            data-search="{{ strtolower($d->kode_pelanggan . ' ' . $d->nama_pelanggan . ' ' . $d->bank . ' ' . $d->pemilik_rekening . ' ' . $d->no_rekening) }}">
                            <td class="sticky-col sticky-l0 py-1.5 px-3 border-b border-r border-slate-100 dark:border-slate-800/80 text-center font-mono-num text-slate-500 dark:text-slate-400 sticky left-0 z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800">
                                {{ $loop->iteration }}
                            </td>
                            <td class="sticky-col sticky-l1 py-1.5 px-3 border-b border-r border-slate-100 dark:border-slate-800/80 font-mono-num font-bold text-[#284c9a] dark:text-blue-400 sticky z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800">
                                {{ $d->kode_pelanggan }}
                            </td>
                            <td class="sticky-col sticky-l2 py-1.5 px-3 border-b border-r border-slate-100 dark:border-slate-800/80 font-medium text-slate-800 dark:text-slate-100 sticky z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.08)]">
                                {{ $d->nama_pelanggan }}
                            </td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->budget_smm) }}</td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->budget_rsm) }}</td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->budget_gm) }}</td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-center font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($d->qty_target) }}</td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-center font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->qty_tunai) }}</td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-center font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->qty_kredit) }}</td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-center font-mono-num">
                                <a href="#" class="btnDetailfaktur font-bold text-[#284c9a] dark:text-blue-400 underline hover:text-[#1e3a78]"
                                   kode_pelanggan="{{ $d['kode_pelanggan'] }}">
                                    {{ formatAngka($d->jumlah) }}
                                </a>
                            </td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-right font-mono-num font-bold text-slate-800 dark:text-slate-100">{{ formatAngka($total_reward) }}</td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-slate-700 dark:text-slate-200">{{ $d->metode_pembayaran }}</td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 font-mono-num text-slate-600 dark:text-slate-300">{{ $d->no_rekening }}</td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-slate-700 dark:text-slate-200">{{ $d->pemilik_rekening }}</td>
                            <td class="py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-slate-700 dark:text-slate-200">{{ $d->bank }}</td>
                            <td class="sticky-col sticky-r2 py-1.5 px-3 border-b border-l border-r border-slate-100 dark:border-slate-800/80 text-center sticky z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800 shadow-[-2px_0_5px_-2px_rgba(0,0,0,0.08)]">
                                @if (!empty($d->bukti_transfer))
                                    <a href="{{ url($d->bukti_transfer) }}" target="_blank" title="Lihat Bukti Transfer"
                                       class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 transition">
                                        <i data-lucide="receipt" class="w-3 h-3"></i>
                                    </a>
                                @else
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400" title="Belum ada bukti">
                                        <i data-lucide="clock" class="w-3 h-3"></i>
                                    </span>
                                @endif
                            </td>
                            <td class="sticky-col sticky-r1 py-1.5 px-3 border-b border-r border-slate-100 dark:border-slate-800/80 text-center sticky z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800">
                                @if ($d->status_pencairan == '1')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 text-[10.5px] font-bold">Cair</span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 text-[10.5px] font-bold">Simpan</span>
                                @endif
                            </td>
                            <td class="sticky-col sticky-r0 py-1.5 px-3 border-b border-slate-100 dark:border-slate-800/80 text-center sticky right-0 z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800">
                                <div class="flex items-center justify-center gap-1">
                                    @can('pencairanprogramikt.delete')
                                        @if ($pencairanprogram->status == '0')
                                            <form method="POST" name="deleteform" class="inline-flex m-0 p-0 deleteform"
                                                  action="{{ route('pencairanprogramikatan.deletepelanggan', [Crypt::encrypt($pencairanprogram->kode_pencairan), Crypt::encrypt($d->kode_pelanggan)]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" title="Hapus Pelanggan"
                                                    class="delete-confirm w-6 h-6 rounded-md bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 hover:bg-rose-100 flex items-center justify-center transition cursor-pointer">
                                                    <i data-lucide="trash-2" class="w-3 h-3"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="18" class="py-8 px-4 text-center text-xs text-slate-400 dark:text-slate-500">
                                Belum ada pelanggan yang ditambahkan ke pencairan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH PELANGGAN -->
<div id="modalTambahPelangganPencairan" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="w-full max-w-[96vw] rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="user-plus" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Tambah Pelanggan Pencairan</h3>
            </div>
            <button type="button" data-close-modal="modalTambahPelangganPencairan"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalContentTambahPelangganPencairan" class="p-4 max-h-[86vh] overflow-y-auto"></div>
    </div>
</div>

<!-- MODAL DETAIL FAKTUR (z-[60]) -->
<div id="modalDetailFaktur" class="fixed inset-0 z-[60] overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="w-full max-w-5xl rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="receipt" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Detail Faktur</h3>
            </div>
            <button type="button" data-close-modal="modalDetailFaktur"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalContentDetailFaktur" class="p-4 max-h-[82vh] overflow-y-auto"></div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        const encryptedKodePencairan = "{{ Crypt::encrypt($pencairanprogram->kode_pencairan) }}";

        // Hitung posisi sticky left & right secara presisi dari lebar kolom sebenarnya
        function syncStickyColumns() {
            const $table = $("#tabelSetPencairan");
            const l0Width = $table.find("thead th.sticky-l0").outerWidth() || 0;
            const l1Width = $table.find("thead th.sticky-l1").outerWidth() || 0;
            const r0Width = $table.find("thead th.sticky-r0").outerWidth() || 0;
            const r1Width = $table.find("thead th.sticky-r1").outerWidth() || 0;

            $table.find(".sticky-l1").css("left", l0Width + "px");
            $table.find(".sticky-l2").css("left", (l0Width + l1Width) + "px");
            $table.find(".sticky-r1").css("right", r0Width + "px");
            $table.find(".sticky-r2").css("right", (r0Width + r1Width) + "px");
        }

        syncStickyColumns();
        $(window).on("resize", syncStickyColumns);

        // Filter di luar card tabel (realtime client-side)
        function applyPelangganFilter() {
            const keyword = ($("#filterPelangganPencairan").val() || "").toLowerCase().trim();
            $("#clearFilterPelangganPencairan").toggleClass("hidden", keyword.length === 0);

            let shown = 0;
            $("#tabelSetPencairan tbody tr.row-pelanggan").each(function() {
                const text = $(this).data("search") || "";
                const match = keyword === "" || text.indexOf(keyword) !== -1;
                $(this).toggle(match);
                if (match) shown++;
            });
            $("#countPelangganShown").text(shown);
        }

        $("#filterPelangganPencairan").on("input", applyPelangganFilter);
        $("#clearFilterPelangganPencairan").on("click", function() {
            $("#filterPelangganPencairan").val("").focus();
            applyPelangganFilter();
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

        $("#modalTambahPelangganPencairan, #modalDetailFaktur").on("click", function(e) {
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
                const $active = $("#modalTambahPelangganPencairan, #modalDetailFaktur").not(".hidden");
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

        $("#btnTambahPelangganPencairan").on("click", function() {
            openV2Modal($("#modalTambahPelangganPencairan"), $("#modalContentTambahPelangganPencairan"), "/pencairanprogramikatan/" + encryptedKodePencairan + "/tambahpelanggan");
        });

        $(document).on("click", ".btnDetailfaktur", function(e) {
            e.preventDefault();
            const kode_pelanggan = $(this).attr("kode_pelanggan");
            openV2Modal($("#modalDetailFaktur"), $("#modalContentDetailFaktur"), `/pencairanprogramikatan/${kode_pelanggan}/${encryptedKodePencairan}/detailfaktur`);
        });
    });
</script>
@endpush
