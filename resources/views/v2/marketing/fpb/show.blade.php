@extends('layouts.app')
@section('titlepage', 'Detail Form Permintaan Barang (FPB)')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <span class="text-slate-400">Home</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('fpb.index') }}" class="text-slate-400 hover:text-[#284c9a] transition">FPB</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">{{ $fpb->no_fpb }}</span>
    </div>
@endsection

@section('content')
@php
    $kenekNames = $fpb->helpers->map(fn($h) => $h->driverhelper->nama_driver_helper ?? $h->kode_driver_helper)->implode(', ');
    $totalPermintaan = $items->sum(fn($i) => (float) $i->jml_permintaan);
@endphp
<div class="w-full space-y-3.5">

    <!-- PAGE TITLE BAR & ACTION -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <div>
            <h3 class="text-base font-black text-slate-900 dark:text-white leading-tight">Detail Form Permintaan Barang (FPB)</h3>
            <p class="text-[11px] text-slate-400 mt-0.5 font-mono-num">No. FPB: {{ $fpb->no_fpb }}</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            @if (!empty($pengirimanDriver))
                <a href="{{ route('pengirimandriver.show', Crypt::encrypt($pengirimanDriver->no_pengiriman)) }}"
                    class="h-[34px] px-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold inline-flex items-center gap-1.5 shrink-0 transition shadow-xs">
                    <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                    <span>Lihat Pengiriman ({{ $pengirimanDriver->no_pengiriman }})</span>
                </a>
            @endif
            <button type="button" onclick="window.print()"
                class="h-[34px] px-3 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold inline-flex items-center gap-1.5 shrink-0 transition shadow-xs cursor-pointer">
                <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                <span>Cetak</span>
            </button>
            <a href="{{ route('fpb.index') }}"
                class="h-[34px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 text-xs font-bold inline-flex items-center gap-1.5 shrink-0 transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <!-- HEADER INFO STRIP (Solid Pacific Navy) -->
    <div class="relative overflow-hidden rounded-xl bg-[#284c9a] text-white shadow-xs">
        <div class="absolute -right-8 -bottom-8 pointer-events-none text-white/[0.06]">
            <svg class="w-40 h-40" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="100" cy="100" r="80" stroke-dasharray="8 6" />
                <circle cx="100" cy="100" r="50" />
            </svg>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10 text-xs">
            <div class="p-3 sm:p-3.5">
                <span class="text-[10px] font-bold uppercase tracking-wider text-white/70 block">Tanggal</span>
                <span class="font-bold font-mono-num mt-0.5 block">{{ DateToIndo($fpb->tanggal) }}</span>
            </div>
            <div class="p-3 sm:p-3.5">
                <span class="text-[10px] font-bold uppercase tracking-wider text-white/70 block">Cabang</span>
                <span class="font-bold mt-0.5 block">{{ $fpb->cabang->nama_cabang ?? $fpb->kode_cabang }}</span>
            </div>
            <div class="p-3 sm:p-3.5">
                <span class="text-[10px] font-bold uppercase tracking-wider text-white/70 block">Salesman</span>
                <span class="font-bold mt-0.5 block">{{ $fpb->salesman->nama_salesman ?? $fpb->kode_salesman }}</span>
            </div>
            <div class="p-3 sm:p-3.5">
                <span class="text-[10px] font-bold uppercase tracking-wider text-white/70 block">Driver</span>
                <span class="font-bold mt-0.5 block">{{ $fpb->driver->nama_driver_helper ?? $fpb->kode_driver }}</span>
            </div>
            <div class="p-3 sm:p-3.5">
                <span class="text-[10px] font-bold uppercase tracking-wider text-white/70 block">Helper / Kenek</span>
                <span class="font-bold mt-0.5 block">{{ $kenekNames ?: '-' }}</span>
            </div>
            <div class="p-3 sm:p-3.5">
                <span class="text-[10px] font-bold uppercase tracking-wider text-white/70 block">Kendaraan / Rute</span>
                <span class="font-bold font-mono-num mt-0.5 block">
                    {{ $fpb->kendaraan->no_polisi ?? '-' }}{{ $fpb->area_rute ? ' • ' . $fpb->area_rute : '' }}
                </span>
            </div>
        </div>
    </div>

    <!-- TABEL BARANG PERMINTAAN -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-[#284c9a]">
                        <th colspan="4" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="package" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span class="text-xs font-bold text-white uppercase tracking-wider">Daftar Barang Permintaan</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-white/15 text-white text-[10px] font-bold font-mono-num">{{ $items->count() }} Item</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78]">
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-white/90 text-center w-10">No</th>
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-white/90">Kode Barang</th>
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-white/90">Nama Barang</th>
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-white/90 text-right">Jumlah Permintaan (Dus)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs text-slate-700 dark:text-slate-200">
                    @forelse ($items as $idx => $item)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="py-1.5 px-3 text-center font-mono-num font-bold text-slate-500">{{ $idx + 1 }}</td>
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ $item->kode_produk }}</td>
                            <td class="py-1.5 px-3 font-semibold">{{ $item->nama_produk }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-black">
                                {{ rtrim(rtrim(number_format((float) $item->jml_permintaan, 2, ',', '.'), '0'), ',') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-slate-400 text-xs">Tidak ada rincian barang.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($items->isNotEmpty())
                    <tfoot>
                        <tr class="bg-slate-50 dark:bg-slate-800/60 border-t border-slate-200 dark:border-slate-700">
                            <td colspan="3" class="py-2 px-3 text-xs font-black text-slate-700 dark:text-slate-200 text-right uppercase tracking-wider">Total Permintaan</td>
                            <td class="py-2 px-3 text-right font-mono-num text-xs font-black text-[#284c9a] dark:text-blue-400">
                                {{ rtrim(rtrim(number_format($totalPermintaan, 2, ',', '.'), '0'), ',') }}
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    <!-- RINCIAN PENGIRIMAN DRIVER TERKAIT -->
    @if (!empty($pengirimanDriver))
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="bg-[#284c9a]">
                            <th colspan="{{ 3 + $pengirimanProduk->count() }}" class="px-3.5 py-2">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="truck" class="w-3.5 h-3.5 text-blue-200"></i>
                                        <span class="text-xs font-bold text-white uppercase tracking-wider">Rincian Pengiriman Driver ({{ $pengirimanDriver->no_pengiriman }})</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-md bg-white/15 text-white text-[10px] font-bold font-mono-num">{{ $pengirimanRows->count() }} Pelanggan</span>
                                </div>
                            </th>
                        </tr>
                        <tr class="bg-[#1e3a78]">
                            <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-white/90 text-center w-10">No</th>
                            <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-white/90">Kode Pelanggan</th>
                            <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-white/90">Nama Pelanggan</th>
                            @foreach ($pengirimanProduk as $p)
                                <th class="py-2 px-2 text-[11px] font-bold uppercase tracking-wider text-white/90 text-center font-mono-num" title="{{ $p->nama_produk }}">{{ $p->kode_produk }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs text-slate-700 dark:text-slate-200">
                        @php $pdTotals = []; @endphp
                        @forelse ($pengirimanRows as $r)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="py-1.5 px-3 text-center font-mono-num font-bold text-slate-500">{{ $r->no_urut }}</td>
                                <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ $r->kode_pelanggan }}</td>
                                <td class="py-1.5 px-3 font-semibold">{{ strtoupper($r->nama_pelanggan) }}</td>
                                @foreach ($pengirimanProduk as $p)
                                    @php
                                        $qty = $r->qty_map[$p->kode_produk] ?? null;
                                        $pdTotals[$p->kode_produk] = ($pdTotals[$p->kode_produk] ?? 0) + (float) ($qty ?? 0);
                                    @endphp
                                    <td class="py-1.5 px-2 text-center font-mono-num {{ ($qty ?? 0) > 0 ? 'font-bold text-emerald-700 dark:text-emerald-400' : '' }}">
                                        {{ ($qty ?? 0) > 0 ? rtrim(rtrim(number_format((float) $qty, 2, ',', '.'), '0'), ',') : '' }}
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 3 + $pengirimanProduk->count() }}" class="py-6 text-center text-slate-400 text-xs">Tidak ada rincian pengiriman driver.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($pengirimanRows->isNotEmpty())
                        <tfoot>
                            <tr class="bg-slate-50 dark:bg-slate-800/60 border-t border-slate-200 dark:border-slate-700">
                                <td colspan="3" class="py-2 px-3 text-xs font-black text-slate-700 dark:text-slate-200 text-right uppercase tracking-wider">Total Pengiriman Driver</td>
                                @foreach ($pengirimanProduk as $p)
                                    @php $t = $pdTotals[$p->kode_produk] ?? 0; @endphp
                                    <td class="py-2 px-2 text-center font-mono-num text-xs font-black text-[#284c9a] dark:text-blue-400">
                                        {{ $t > 0 ? rtrim(rtrim(number_format($t, 2, ',', '.'), '0'), ',') : '' }}
                                    </td>
                                @endforeach
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    @endif

    <!-- DAFTAR FAKTUR REFERENSI -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-[#284c9a]">
                        <th colspan="5" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="file-text" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span class="text-xs font-bold text-white uppercase tracking-wider">Faktur Penjualan Terkait</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-white/15 text-white text-[10px] font-bold font-mono-num">{{ $fakturs->count() }} Faktur</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78]">
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-white/90 text-center w-10">No</th>
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-white/90">No. Faktur</th>
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-white/90">Tanggal</th>
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-white/90">Kode Pelanggan</th>
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-white/90">Nama Pelanggan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs text-slate-700 dark:text-slate-200">
                    @forelse ($fakturs as $idx => $f)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="py-1.5 px-3 text-center font-mono-num font-bold text-slate-500">{{ $idx + 1 }}</td>
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ $f->no_faktur }}</td>
                            <td class="py-1.5 px-3 font-mono-num">{{ DateToIndo($f->tanggal) }}</td>
                            <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-600 dark:text-slate-300">{{ $f->kode_pelanggan }}</td>
                            <td class="py-1.5 px-3 font-semibold">{{ strtoupper($f->nama_pelanggan) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-400 text-xs">Tidak ada faktur terkait.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if (!empty($fpb->catatan))
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs p-3.5 text-xs">
            <div class="flex items-center gap-2 mb-1">
                <i data-lucide="message-square" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
                <p class="font-bold text-slate-700 dark:text-slate-200">Catatan</p>
            </div>
            <p class="text-slate-600 dark:text-slate-300 pl-5">{{ $fpb->catatan }}</p>
        </div>
    @endif
</div>
@endsection
