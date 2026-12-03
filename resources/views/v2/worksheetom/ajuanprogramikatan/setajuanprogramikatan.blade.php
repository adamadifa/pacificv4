@extends('layouts.app')
@section('titlepage', 'Atur Ajuan Program Ikatan')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('ajuanprogramikatan.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Ajuan Program Ikatan</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">{{ $programikatan->no_pengajuan }}</span>
    </div>
@endsection

@section('content')
<div class="space-y-4">
    <!-- Top Header & Actions -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 pb-2.5 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-2.5">
                <a href="{{ route('ajuanprogramikatan.index') }}"
                   class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-bold transition shrink-0">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Kembali</span>
                </a>
                <div>
                    <h1 class="text-sm font-extrabold text-slate-800 dark:text-slate-100 leading-tight">Atur Ajuan Program Ikatan</h1>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Kelola daftar pelanggan, target penjualan, dan budget reward program.</p>
                </div>
            </div>

            @can('ajuanprogramikatan.create')
                @if (($user->hasRole(['operation manager', 'sales marketing manager']) && $programikatan->rsm == null && $programikatan->status == 0) || $user->hasRole('super admin'))
                    <button type="button" id="btnTambahPelanggan"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] active:scale-[0.98] text-white text-xs font-bold shadow-xs transition cursor-pointer shrink-0">
                        <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                        <span>Tambah Pelanggan</span>
                    </button>
                @endif
            @endcan
        </div>

        <!-- Executive Summary Strip -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 text-xs">
            <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-800">
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">No. Pengajuan</span>
                <span class="font-bold text-[#284c9a] dark:text-blue-400 font-mono-num">{{ $programikatan->no_pengajuan }}</span>
            </div>
            <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-800">
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">No. Dokumen</span>
                <span class="font-bold text-slate-700 dark:text-slate-200 font-mono-num">{{ $programikatan->nomor_dokumen }}</span>
            </div>
            <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-800">
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Tanggal</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ DateToIndo($programikatan->tanggal) }}</span>
            </div>
            <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-800 col-span-2 sm:col-span-1">
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Periode Penjualan</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ DateToIndo($programikatan->periode_dari) }} s.d {{ DateToIndo($programikatan->periode_sampai) }}</span>
            </div>
            <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-800">
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Program</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ $programikatan->nama_program }}</span>
            </div>
            <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-800">
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Cabang</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ $programikatan->kode_cabang }}</span>
            </div>
        </div>
    </div>

    <!-- Detail Pelanggan Table Card -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="15" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 text-xs font-bold text-white">
                                    <i data-lucide="users" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span>Daftar Pelanggan Program Ikatan</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-white/15 text-[11px] font-bold font-mono-num">
                                    {{ $detail->count() }} Pelanggan
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-center w-10">No.</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10">Kode</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 min-w-[170px]">Nama Pelanggan</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-center">Total Penjualan</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-center">Target</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-center">%</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-right">Reward</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-right">TOP</th>
                        <th colspan="3" class="py-1.5 px-3 border-b border-r border-white/10 text-center">Budget</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10">PMB</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-right">Pencairan</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-center">Doc</th>
                        <th rowspan="2" class="py-2 px-3 text-center sticky right-0 bg-[#1e3a78] z-10">Aksi</th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[10.5px] font-bold uppercase tracking-wider">
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-right">SMM</th>
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-right">RSM</th>
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-right">GM</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                    @php
                        $metode_pembayaran = [
                            'TN' => 'Tunai',
                            'TF' => 'Transfer',
                            'VC' => 'Voucher',
                        ];
                    @endphp
                    @forelse ($detail as $d)
                        @php
                            $kenaikan = $d->qty_target - ROUND($d->qty_rata_rata);
                            $persentase = $d->qty_rata_rata == 0 ? 0 : ($kenaikan / ROUND($d->qty_rata_rata)) * 100;
                        @endphp
                        <tr class="hover:bg-slate-50/90 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-500 dark:text-slate-400">{{ $loop->iteration }}</td>
                            <td class="py-1.5 px-3 font-mono-num font-bold text-slate-700 dark:text-slate-200">{{ $d->kode_pelanggan }}</td>
                            <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d->nama_pelanggan }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->qty_rata_rata) }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ formatAngka($d->qty_target) }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num font-semibold text-emerald-600 dark:text-emerald-400">{{ formatAngkaDesimal($persentase) }}%</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($d->reward) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ $d->top }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->budget_smm) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->budget_rsm) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->budget_gm) }}</td>
                            <td class="py-1.5 px-3 text-slate-700 dark:text-slate-200">{{ $metode_pembayaran[$d->metode_pembayaran] ?? $d->metode_pembayaran }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->periode_pencairan) }} Bulan</td>
                            <td class="py-1.5 px-3 text-center">
                                @if ($d->file_doc != null)
                                    <a href="/storage/ajuanprogramikatan/{{ $d->file_doc }}" target="_blank" title="Lihat Dokumen"
                                       class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400 hover:bg-sky-100 transition">
                                        <i data-lucide="file-text" class="w-3 h-3"></i>
                                    </a>
                                @else
                                    <span class="text-slate-300 dark:text-slate-600">-</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 sticky right-0 bg-white dark:bg-slate-900 z-10 border-l border-slate-100 dark:border-slate-800">
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ route('ajuanprogramikatan.cetakkesepakatan', [Crypt::encrypt($d->no_pengajuan), Crypt::encrypt($d->kode_pelanggan)]) }}"
                                       target="_blank" title="Cetak Kesepakatan"
                                       class="w-6 h-6 rounded-md bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400 hover:bg-sky-100 dark:hover:bg-sky-900/60 flex items-center justify-center transition">
                                        <i data-lucide="printer" class="w-3 h-3"></i>
                                    </a>

                                    @can('ajuanprogramikatan.edit')
                                        @if ($programikatan->status == 0)
                                            <button type="button" title="Edit Target Pelanggan"
                                                class="btnEditPelanggan w-6 h-6 rounded-md bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 flex items-center justify-center transition cursor-pointer"
                                                data-kode-pelanggan="{{ Crypt::encrypt($d->kode_pelanggan) }}">
                                                <i data-lucide="edit-3" class="w-3 h-3"></i>
                                            </button>
                                        @endif
                                    @endcan

                                    @php
                                        $canDeletePelanggan = $programikatan->status == 0 && (
                                            ($user->hasRole(['operation manager', 'sales marketing manager']) && $d->rsm == null) ||
                                            ($user->hasRole('regional sales manager') && $d->gm == null) ||
                                            ($user->hasRole('gm marketing') && $d->direktur == null) ||
                                            $user->hasRole(['super admin', 'direktur', 'regional sales manager', 'gm marketing'])
                                        );
                                    @endphp
                                    @if ($canDeletePelanggan)
                                        @can('ajuanprogramikatan.delete')
                                            <form method="POST" name="deleteform" class="inline-flex m-0 p-0 deleteform"
                                                  action="{{ route('ajuanprogramikatan.deletepelanggan', [Crypt::encrypt($d->no_pengajuan), Crypt::encrypt($d->kode_pelanggan)]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" title="Hapus Pelanggan"
                                                    class="delete-confirm w-6 h-6 rounded-md bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 hover:bg-rose-100 dark:hover:bg-rose-900/60 flex items-center justify-center transition cursor-pointer">
                                                    <i data-lucide="trash-2" class="w-3 h-3"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="15" class="py-8 px-4 text-center text-xs text-slate-400 dark:text-slate-500">
                                Belum ada pelanggan yang ditambahkan ke pengajuan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL FORM TAMBAH / EDIT PELANGGAN -->
<div id="modalSetPelanggan" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="w-full max-w-2xl rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="user-cog" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 id="modalSetPelangganTitle" class="text-sm font-bold text-slate-800 dark:text-slate-100">Tambah Pelanggan</h3>
            </div>
            <button type="button" data-close-modal="modalSetPelanggan"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalContentSetPelanggan" class="p-4 max-h-[85vh] overflow-y-auto"></div>
    </div>
</div>

<!-- MODAL PILIH PELANGGAN (z-[60] agar tampil di atas modal form) -->
<div id="modalPilihPelanggan" class="fixed inset-0 z-[60] overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="w-full max-w-5xl rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <!-- Modal Header Bersih V2 -->
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-[#284c9a]/10 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center shrink-0">
                    <i data-lucide="users" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100 leading-tight">Pilih Pelanggan Cabang</h3>
                    <p class="text-[11px] text-slate-400 dark:text-slate-500">Cabang {{ strtoupper($programikatan->kode_cabang) }} &bull; Klik tombol Pilih pada baris pelanggan</p>
                </div>
            </div>
            <button type="button" data-close-modal="modalPilihPelanggan"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="p-4 max-h-[82vh] overflow-y-auto space-y-3">
            <!-- Custom V2 Toolbar -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5">
                <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                    <span>Tampilkan</span>
                    <select id="pelangganLengthSelect" class="h-[34px] px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                    <span>data</span>
                </div>

                <div class="relative w-full sm:w-72">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="text" id="pelangganSearchInput" placeholder="Cari kode atau nama pelanggan..."
                        class="w-full h-[36px] pl-8 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20">
                    <button type="button" id="clearPelangganSearch" title="Bersihkan pencarian"
                        class="hidden absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                        <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
            </div>

            <!-- DataTable Container -->
            <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden bg-white dark:bg-slate-900">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse whitespace-nowrap text-xs" id="tabelpelanggan" width="100%">
                        <thead>
                            <tr class="bg-[#284c9a] text-white">
                                <th colspan="7" class="px-3.5 py-2">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2 text-xs font-bold text-white">
                                            <i data-lucide="database" class="w-3.5 h-3.5 text-blue-200"></i>
                                            <span>Daftar Pelanggan</span>
                                        </div>
                                        <span id="pelangganTotalBadge" class="px-2 py-0.5 rounded-md bg-white/15 text-[11px] font-bold font-mono-num text-white">
                                            Memuat...
                                        </span>
                                    </div>
                                </th>
                            </tr>
                            <tr class="bg-[#1e3a78] text-white text-[11px] font-bold uppercase tracking-wider">
                                <th class="py-2 px-3 border-r border-white/10 text-center w-10 !text-white">No.</th>
                                <th class="py-2 px-3 border-r border-white/10 !text-white">Kode</th>
                                <th class="py-2 px-3 border-r border-white/10 !text-white">Nama Pelanggan</th>
                                <th class="py-2 px-3 border-r border-white/10 !text-white">Salesman</th>
                                <th class="py-2 px-3 border-r border-white/10 !text-white">Wilayah</th>
                                <th class="py-2 px-3 border-r border-white/10 text-center !text-white">Status</th>
                                <th class="py-2 px-3 text-center !text-white">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        const encryptedNoPengajuan = "{{ Crypt::encrypt($programikatan->no_pengajuan) }}";
        const encryptedKodeProgram = "{{ Crypt::encrypt($programikatan->kode_program) }}";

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

        function openFormModal(title, url) {
            $("#modalSetPelangganTitle").text(title);
            $("#modalSetPelanggan").removeClass("hidden");
            showModalLoading($("#modalContentSetPelanggan"));
            $("#modalContentSetPelanggan").load(url, function() {
                if (typeof lucide !== "undefined") {
                    lucide.createIcons();
                }
            });
        }

        $("[data-close-modal]").on("click", function() {
            const modalId = $(this).data("close-modal");
            $("#" + modalId).addClass("hidden");
            if (modalId === "modalSetPelanggan") {
                $("#modalContentSetPelanggan").html("");
            }
        });

        // Static Backdrop
        $("#modalSetPelanggan, #modalPilihPelanggan").on("click", function(e) {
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
                const $active = $("#modalSetPelanggan, #modalPilihPelanggan").not(".hidden");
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

        $("#btnTambahPelanggan").on("click", function() {
            openFormModal("Tambah Pelanggan Program", "/ajuanprogramikatan/" + encryptedNoPengajuan + "/tambahpelanggan");
        });

        $(document).on("click", ".btnEditPelanggan", function(e) {
            e.preventDefault();
            const kode_pelanggan = $(this).data("kode-pelanggan");
            openFormModal("Edit Target Pelanggan", "/ajuanprogramikatan/" + encryptedNoPengajuan + "/" + kode_pelanggan + "/edit");
        });

        $(document).on("click", "#kode_pelanggan_search", function(e) {
            e.preventDefault();
            $("#modalPilihPelanggan").removeClass("hidden");
            setTimeout(function() {
                $("#pelangganSearchInput").focus();
            }, 80);
        });

        const tablePelanggan = $("#tabelpelanggan").DataTable({
            processing: true,
            serverSide: true,
            dom: "rt<'flex flex-col sm:flex-row items-center justify-between gap-2 px-3.5 py-2.5 border-t border-slate-100 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-900/60 text-xs'ip>",
            order: [[2, "asc"]],
            ajax: "{{ route('pelanggan.getpelanggancabangjson', $programikatan->kode_cabang) }}",
            bAutoWidth: false,
            language: {
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ pelanggan",
                infoEmpty: "Tidak ada data pelanggan",
                infoFiltered: "(disaring dari _MAX_ total)",
                zeroRecords: "Pelanggan tidak ditemukan",
                paginate: {
                    previous: "Prev",
                    next: "Next"
                }
            },
            columns: [
                { data: "DT_RowIndex", name: "DT_RowIndex", orderable: false, searchable: false, width: "5%", className: "py-1.5 px-3 text-center font-mono-num" },
                { data: "kode_pelanggan", name: "kode_pelanggan", orderable: true, searchable: true, width: "12%", className: "py-1.5 px-3 font-mono-num font-bold" },
                { data: "nama_pelanggan", name: "nama_pelanggan", orderable: true, searchable: true, width: "28%", className: "py-1.5 px-3 font-semibold" },
                { data: "nama_salesman", name: "nama_salesman", orderable: true, searchable: false, width: "20%", className: "py-1.5 px-3" },
                { data: "nama_wilayah", name: "nama_wilayah", orderable: true, searchable: false, width: "20%", className: "py-1.5 px-3" },
                {
                    data: "status_pelanggan",
                    name: "status_pelanggan",
                    orderable: true,
                    searchable: false,
                    width: "10%",
                    className: "py-1.5 px-3 text-center",
                    render: function(data) {
                        if (data === "NonAktif") {
                            return '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 text-[10.5px] font-bold"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>NonAktif</span>';
                        }
                        return '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 text-[10.5px] font-bold"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Aktif</span>';
                    }
                },
                { data: "action", name: "action", orderable: false, searchable: false, width: "5%", className: "py-1.5 px-3 text-center" }
            ],
            createdRow: function(row, data) {
                const $cells = $("td", row);
                $cells.eq(0).addClass("text-slate-500 dark:text-slate-400");
                $cells.eq(1).addClass("text-[#284c9a] dark:text-blue-400");
                $cells.eq(2).addClass("text-slate-800 dark:text-slate-100");
                $cells.eq(3).addClass("text-slate-600 dark:text-slate-300");
                $cells.eq(4).addClass("text-slate-600 dark:text-slate-300");
            },
            drawCallback: function(settings) {
                const info = this.api().page.info();
                $("#pelangganTotalBadge").text(info.recordsDisplay.toLocaleString("id-ID") + " Pelanggan");

                $("#tabelpelanggan tbody .pilihpelanggan").each(function() {
                    $(this)
                        .removeClass("text-primary")
                        .addClass("inline-flex items-center justify-center gap-1 h-[26px] px-2.5 rounded-md bg-[#284c9a] hover:bg-[#1e3a78] text-white text-[11px] font-bold shadow-2xs transition cursor-pointer")
                        .html('<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg><span>Pilih</span>');
                });
            },
            rowCallback: function(row, data) {
                $(row).addClass("hover:bg-blue-50/50 dark:hover:bg-slate-800/60 transition-colors");
                if (data.status_pelanggan === "NonAktif") {
                    $(row).addClass("bg-rose-50/60 dark:bg-rose-950/20");
                }
            }
        });

        let searchTimer = null;
        $("#pelangganSearchInput").on("input", function() {
            const val = $(this).val();
            $("#clearPelangganSearch").toggleClass("hidden", val.length === 0);
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                tablePelanggan.search(val).draw();
            }, 220);
        });

        $("#clearPelangganSearch").on("click", function() {
            $("#pelangganSearchInput").val("").focus();
            $(this).addClass("hidden");
            tablePelanggan.search("").draw();
        });

        $("#pelangganLengthSelect").on("change", function() {
            tablePelanggan.page.len(parseInt($(this).val(), 10)).draw();
        });

        function getavgPelanggan(kode_pelanggan, kode_program) {
            $.ajax({
                url: `/pelanggan/${kode_pelanggan}/${kode_program}/getavgpelanggan`,
                type: "GET",
                cache: false,
                success: function(response) {
                    $("#modalPilihPelanggan").addClass("hidden");
                    const qtyAvg = response.type === 2 ? 0 : Math.round(response.data.qty);
                    $(document).find("input[name='qty_avg']").val(qtyAvg);
                    $(document).find("input[name='nama_pelanggan']").val(response.data.nama_pelanggan).trigger("input");
                    $(document).find("input[name='kode_pelanggan']").val(response.data.kode_pelanggan).trigger("change");
                }
            });
        }

        function gethistoripelangganprogram(kode_pelanggan, kode_program) {
            $.ajax({
                url: `/pelanggan/${kode_pelanggan}/${kode_program}/gethistoripelangganprogram`,
                type: "GET",
                cache: false,
                success: function(response) {
                    $("#gethistoripelangganprogram").html(response);
                }
            });
        }

        $("#tabelpelanggan tbody").on("click", ".pilihpelanggan", function(e) {
            e.preventDefault();
            const kode_pelanggan = $(this).attr("kode_pelanggan");
            const nama_pelanggan = $(this).attr("nama_pelanggan");

            getavgPelanggan(kode_pelanggan, encryptedKodeProgram);
            gethistoripelangganprogram(kode_pelanggan, encryptedKodeProgram);
            $(document).find("input[name='nama_pelanggan']").val(nama_pelanggan).trigger("input");
            $(document).find("input[name='kode_pelanggan']").val(kode_pelanggan).trigger("change");
            $("#modalPilihPelanggan").addClass("hidden");
        });
    });
</script>
@endpush
