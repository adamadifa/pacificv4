@extends('layouts.app')
@section('titlepage', 'Atur Pencairan Program Ikatan 2026')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('pencairanprogramikatan2026.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Pencairan 2026</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">{{ $pencairanprogram->kode_pencairan }}</span>
    </div>
@endsection

@section('content')
<div class="space-y-4">
    <!-- Top Header & Pacific Navy Summary Strip -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 pb-2.5 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-2.5">
                <a href="{{ route('pencairanprogramikatan2026.index') }}"
                   class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-bold transition shrink-0">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Kembali</span>
                </a>
                <div>
                    <h1 class="text-sm font-extrabold text-slate-800 dark:text-slate-100 leading-tight">Atur Pencairan Program Ikatan 2026</h1>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Kelola peserta pencairan, realisasi penjualan, dan reward pelanggan.</p>
                </div>
            </div>

            @can('pencairanprogramikatan2026.create')
                @if (($user->hasRole(['operation manager', 'sales marketing manager']) && $pencairanprogram->rsm == null && $pencairanprogram->status == 0) || $user->hasRole('super admin'))
                    <button type="button" id="btnTambahPelanggan2026"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] active:scale-[0.98] text-white text-xs font-bold shadow-xs transition cursor-pointer shrink-0">
                        <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                        <span>Tambah Pelanggan</span>
                    </button>
                @endif
            @endcan
        </div>

        <!-- Pacific Navy Executive Summary Strip -->
        <div class="relative rounded-xl overflow-hidden bg-[#284c9a] text-white shadow-xs">
            <svg class="absolute -right-8 -top-10 w-52 h-52 text-white/[0.06] pointer-events-none" viewBox="0 0 200 200" fill="none">
                <circle cx="100" cy="100" r="85" stroke="currentColor" stroke-width="18" />
                <circle cx="100" cy="100" r="50" stroke="currentColor" stroke-width="10" />
            </svg>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.12),transparent_55%)] pointer-events-none"></div>

            <div class="relative z-10 grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-white/15 text-xs">
                <div class="group relative p-3.5 sm:p-4 flex items-center gap-3 overflow-hidden">
                    <i data-lucide="file-text" class="absolute -right-2 -bottom-2 w-16 h-16 text-white/[0.08] group-hover:text-white/[0.14] transition-colors pointer-events-none"></i>
                    <div class="w-9 h-9 rounded-lg bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <span class="block text-[10.5px] text-white/75 font-bold uppercase tracking-wider">Kode Pencairan</span>
                        <span class="block text-sm font-black font-mono-num mt-0.5">{{ $pencairanprogram->kode_pencairan }}</span>
                        <span class="block text-[11px] text-white/60">{{ DateToIndo($pencairanprogram->tanggal) }}</span>
                    </div>
                </div>

                <div class="group relative p-3.5 sm:p-4 flex items-center gap-3 overflow-hidden">
                    <i data-lucide="tag" class="absolute -right-2 -bottom-2 w-16 h-16 text-white/[0.08] group-hover:text-white/[0.14] transition-colors pointer-events-none"></i>
                    <div class="w-9 h-9 rounded-lg bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                        <i data-lucide="tag" class="w-4 h-4"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-[10.5px] text-white/75 font-bold uppercase tracking-wider">Program & Cabang</span>
                        <span class="block text-sm font-black truncate mt-0.5" title="{{ $pencairanprogram->nama_program }}">{{ $pencairanprogram->nama_program }}</span>
                        <span class="inline-block mt-0.5 px-2 py-0.2 rounded-md bg-white/20 text-[10.5px] font-bold">{{ strtoupper($pencairanprogram->nama_cabang) }}</span>
                    </div>
                </div>

                <div class="group relative p-3.5 sm:p-4 flex items-center gap-3 overflow-hidden">
                    <i data-lucide="calendar-range" class="absolute -right-2 -bottom-2 w-16 h-16 text-white/[0.08] group-hover:text-white/[0.14] transition-colors pointer-events-none"></i>
                    <div class="w-9 h-9 rounded-lg bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                        <i data-lucide="calendar-range" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <span class="block text-[10.5px] text-white/75 font-bold uppercase tracking-wider">Periode Penjualan</span>
                        <span class="block text-sm font-black mt-0.5">Semester {{ $pencairanprogram->semester }} {{ $pencairanprogram->tahun }}</span>
                        <span class="block text-[11px] text-white/60">{{ $detail->count() }} Pelanggan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Pelanggan Table Card (Compact V2) -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap text-xs" id="loaddetailpencairan">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="16" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 text-xs font-bold text-white">
                                    <i data-lucide="users" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span>Daftar Pelanggan Pencairan</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-white/15 text-[11px] font-bold font-mono-num text-white">
                                    {{ $detail->count() }} Pelanggan
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-2 px-3 border-r border-white/10 text-center w-10">No</th>
                        <th class="py-2 px-3 border-r border-white/10">Kode</th>
                        <th class="py-2 px-3 border-r border-white/10 min-w-[160px]">Nama Pelanggan</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Avg</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Target</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Total</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Incr</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Realisasi</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Rate</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Reward</th>
                        <th class="py-2 px-3 border-r border-white/10 text-center">Metode</th>
                        <th class="py-2 px-3 border-r border-white/10">Bank</th>
                        <th class="py-2 px-3 border-r border-white/10">No. Rekening</th>
                        <th class="py-2 px-3 border-r border-white/10">Pemilik</th>
                        <th class="py-2 px-3 border-r border-white/10 text-center">Bukti</th>
                        <th class="py-2 px-3 text-center sticky right-0 bg-[#1e3a78] z-10">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                    @php $grandTotalReward = 0; @endphp
                    @forelse ($detail as $d)
                        @php
                            $total_reward = $d->reward;
                            $grandTotalReward += $total_reward;
                        @endphp
                        <tr class="hover:bg-slate-50/90 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-500">{{ $loop->iteration }}</td>
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ $d->kode_pelanggan }}</td>
                            <td class="py-1.5 px-3 font-semibold text-slate-800 dark:text-slate-100">{{ $d->nama_pelanggan }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->avg ?? 0) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->target_perbulan ?? 0) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ formatAngka(($d->avg ?? 0) + ($d->target_perbulan ?? 0)) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-sky-600 dark:text-sky-400">{{ formatAngka($d->kenaikan_per_bulan) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num">
                                <button type="button"
                                    class="btnDetailfaktur font-bold text-amber-600 hover:text-amber-700 underline cursor-pointer"
                                    kode_pelanggan="{{ $d['kode_pelanggan'] }}">
                                    {{ formatAngka($d->realisasi) }}
                                </button>
                                @if (($d->kredit_melebihi_top ?? 0) > 0)
                                    <span class="ml-1 px-1.5 py-0.2 rounded bg-rose-100 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 text-[10px] font-bold">-{{ formatAngka($d->kredit_melebihi_top) }}</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-sky-600 dark:text-sky-400">{{ formatAngka($d->rate) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-extrabold text-emerald-600 dark:text-emerald-400">{{ formatAngka($total_reward) }}</td>
                            <td class="py-1.5 px-3 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-300 text-[10.5px] font-bold">
                                    {{ $d->metode_pembayaran }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3 font-medium text-slate-700 dark:text-slate-200">{{ $d->bank ?: '-' }}</td>
                            <td class="py-1.5 px-3 font-mono-num text-slate-600 dark:text-slate-300">{{ $d->no_rekening ?: '-' }}</td>
                            <td class="py-1.5 px-3 text-slate-600 dark:text-slate-300">{{ $d->pemilik_rekening ?: '-' }}</td>
                            <td class="py-1.5 px-3 text-center">
                                @if (!empty($d->bukti_transfer))
                                    <a href="{{ url($d->bukti_transfer) }}" target="_blank" title="Bukti Transfer"
                                       class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 transition">
                                        <i data-lucide="receipt" class="w-3 h-3"></i>
                                    </a>
                                @else
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400" title="Belum Ada Bukti">
                                        <i data-lucide="clock" class="w-3 h-3"></i>
                                    </span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 sticky right-0 bg-white dark:bg-slate-900 z-10 border-l border-slate-100 dark:border-slate-800">
                                <div class="flex items-center justify-center gap-1">
                                    @can('pencairanprogramikatan2026.delete')
                                        @if ($pencairanprogram->status == '0')
                                            <form method="POST" name="deleteform" class="inline-flex m-0 p-0 deleteform"
                                                  action="{{ route('pencairanprogramikatan2026.deletepelanggan', [Crypt::encrypt($pencairanprogram->kode_pencairan), Crypt::encrypt($d->kode_pelanggan)]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" title="Hapus"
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
                            <td colspan="16" class="py-8 px-4 text-center text-xs text-slate-400 dark:text-slate-500">
                                Belum ada pelanggan yang ditambahkan ke pencairan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-[#1e3a78] text-white text-xs font-bold">
                        <td colspan="9" class="py-2 px-3 text-right uppercase tracking-wider">Total Reward</td>
                        <td class="py-2 px-3 text-right font-mono-num text-amber-300">{{ formatAngka($grandTotalReward) }}</td>
                        <td colspan="6"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH PELANGGAN -->
<div id="modalTambahPelanggan2026" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="w-full max-w-6xl rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="user-plus" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Tambah Pelanggan Pencairan 2026</h3>
            </div>
            <button type="button" data-close-modal="modalTambahPelanggan2026"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalContentTambahPelanggan2026" class="p-4 max-h-[86vh] overflow-y-auto"></div>
    </div>
</div>

<!-- MODAL DETAIL FAKTUR (z-[60]) -->
<div id="modalDetailFaktur2026" class="fixed inset-0 z-[60] overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="w-full max-w-5xl rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="receipt" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Detail Faktur</h3>
            </div>
            <button type="button" data-close-modal="modalDetailFaktur2026"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalContentDetailFaktur2026" class="p-4 max-h-[82vh] overflow-y-auto"></div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        const encryptedKodePencairan = "{{ Crypt::encrypt($pencairanprogram->kode_pencairan) }}";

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

        $("#modalTambahPelanggan2026, #modalDetailFaktur2026").on("click", function(e) {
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
                const $active = $("#modalTambahPelanggan2026, #modalDetailFaktur2026").not(".hidden");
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

        $("#btnTambahPelanggan2026").on("click", function() {
            openV2Modal($("#modalTambahPelanggan2026"), $("#modalContentTambahPelanggan2026"), "/pencairanprogramikatan2026/" + encryptedKodePencairan + "/tambahpelanggan");
        });

        $(document).on("click", ".btnDetailfaktur", function(e) {
            e.preventDefault();
            const kode_pelanggan = $(this).attr("kode_pelanggan");
            openV2Modal($("#modalDetailFaktur2026"), $("#modalContentDetailFaktur2026"), `/pencairanprogramikatan2026/${kode_pelanggan}/${encryptedKodePencairan}/detailfaktur`);
        });
    });
</script>
@endpush
