@extends('layouts.app')
@section('titlepage', 'Reset Limit Kredit')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-[#284c9a] transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-slate-400">Marketing</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-[#284c9a] dark:text-blue-400 font-bold">Reset Limit Kredit</span>
    </div>
@endsection

@section('content')
<div class="space-y-3.5">

    <!-- PAGE TITLE BAR -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <div>
            <h3 class="text-base font-black text-slate-900 dark:text-white leading-tight">Reset Limit Kredit Pelanggan</h3>
            <p class="text-[11px] text-slate-400 mt-0.5">
                Analisis omset netto 6 bulan terakhir (<span class="font-bold text-slate-600 dark:text-slate-300">{{ $periodeLabel }}</span>) untuk persiapan reset periode <span class="font-bold text-[#284c9a] dark:text-blue-400">{{ $bulanResetLabel }}</span>.
            </p>
        </div>

        <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/70 text-[11px] font-semibold text-amber-800 dark:text-amber-200 shrink-0">
            <i data-lucide="info" class="w-3.5 h-3.5 text-amber-600 shrink-0"></i>
            <span>Anomali: omset bulan &le; 20% dari rata-rata bulan bertransaksi</span>
        </div>
    </div>

    <!-- FILTER SECTION (NO-LABEL, ICON PREFIX, H-[34PX], ROUNDED-LG) -->
    <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-3 shadow-2xs">
        <form action="{{ route('resetlimitkredit.index') }}" method="GET" id="formFilterResetLimit" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-2 items-start">
            <!-- Bulan Reset -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <select name="bulan" id="bulan_reset_search"
                    class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a] transition appearance-none cursor-pointer">
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                            Reset: {{ $namaBulanFull[$m] ?? $m }}
                        </option>
                    @endfor
                </select>
                <div class="absolute inset-y-0 right-0 pr-2 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                </div>
            </div>

            <!-- Tahun Reset -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar-days" class="w-3.5 h-3.5"></i>
                </div>
                <select name="tahun" id="tahun_reset_search"
                    class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a] transition appearance-none cursor-pointer">
                    @for ($y = date('Y'); $y >= $start_year; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
                <div class="absolute inset-y-0 right-0 pr-2 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                </div>
            </div>

            <!-- Cabang -->
            <div class="relative field-group">
                <div class="input-prefix-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 h-[34px]">
                    <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                </div>
                <select name="kode_cabang" id="kode_cabang_reset_search"
                    class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a] transition appearance-none cursor-pointer">
                    <option value="">Pilih Cabang...</option>
                    @foreach ($cabang as $c)
                        <option value="{{ $c->kode_cabang }}" {{ request('kode_cabang') == $c->kode_cabang ? 'selected' : '' }}>
                            {{ $c->nama_cabang }}
                        </option>
                    @endforeach
                </select>
                <div class="absolute top-0 right-0 h-[34px] pr-2 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                </div>
            </div>

            <!-- Salesman -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
                </div>
                <select name="kode_salesman" id="kode_salesman_reset_search"
                    class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a] transition appearance-none cursor-pointer">
                    <option value="">Semua Salesman</option>
                    @foreach ($salesman as $s)
                        <option value="{{ $s->kode_salesman }}" {{ request('kode_salesman') == $s->kode_salesman ? 'selected' : '' }}>
                            {{ $s->nama_salesman }}
                        </option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 pr-2 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                </div>
            </div>

            <!-- Cari Nama / Kode Pelanggan -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="nama_pelanggan" id="nama_pelanggan_reset_search" value="{{ request('nama_pelanggan') }}"
                    class="w-full h-[34px] pl-8 pr-2.5 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a] transition"
                    placeholder="Cari kode / nama pelanggan...">
            </div>

            <!-- Filter Anomali -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i>
                </div>
                <select name="filter_anomali" id="filter_anomali_reset_search"
                    class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a] transition appearance-none cursor-pointer">
                    <option value="">Semua Anomali</option>
                    <option value="ada" {{ request('filter_anomali') === 'ada' ? 'selected' : '' }}>Ada Anomali (&ge; 1)</option>
                    <option value="tidak" {{ request('filter_anomali') === 'tidak' ? 'selected' : '' }}>Normal (0 Anomali)</option>
                </select>
                <div class="absolute inset-y-0 right-0 pr-2 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-1.5">
                <button type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-1.5 h-[34px] px-3 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold transition shadow-xs cursor-pointer">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                    <span>Tampilkan</span>
                </button>
                <a href="{{ route('resetlimitkredit.index') }}"
                    class="inline-flex items-center justify-center w-[34px] h-[34px] rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 hover:bg-slate-50 transition"
                    title="Reset Filter">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- DATA TABLE V2 -->
    <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
        @if (!$hasFilter)
            <div class="px-3.5 py-2 bg-[#284c9a] text-white flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <i data-lucide="bar-chart-3" class="w-4 h-4 text-blue-200"></i>
                    <span class="text-xs font-bold uppercase tracking-wider">Rekap Omset Netto 6 Bulan Terakhir ({{ $periodeLabel }})</span>
                </div>
            </div>
            <div class="py-12 px-4 text-center">
                <div class="w-11 h-11 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center mx-auto mb-2.5 border border-blue-100 dark:border-blue-900">
                    <i data-lucide="building-2" class="w-5 h-5"></i>
                </div>
                <h4 class="text-xs font-bold text-slate-700 dark:text-slate-200">Pilih Cabang Terlebih Dahulu</h4>
                <p class="text-[11px] text-slate-400 mt-1">Silakan pilih <span class="font-semibold text-slate-600 dark:text-slate-300">Cabang</span> pada filter di atas lalu klik <span class="font-semibold text-[#284c9a] dark:text-blue-400">Tampilkan</span> untuk melihat omset netto 6 bulan terakhir dan anomali transaksi.</p>
            </div>
        @else
            <div class="px-3.5 py-2 bg-[#284c9a] text-white flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <i data-lucide="bar-chart-3" class="w-4 h-4 text-blue-200"></i>
                    <span class="text-xs font-bold uppercase tracking-wider">Rekap Omset Netto 6 Bulan Terakhir ({{ $periodeLabel }})</span>
                </div>
                <span class="px-2 py-0.5 rounded-md bg-white/15 text-white text-[11px] font-bold font-mono-num">
                    Total {{ method_exists($pelanggan, 'total') ? $pelanggan->total() : $pelanggan->count() }} Pelanggan
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs whitespace-nowrap border-collapse">
                    <thead>
                        <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                            <th class="py-2 px-3 text-center sticky z-30 bg-[#1e3a78]" style="width:48px; min-width:48px; max-width:48px; left:0px;">No</th>
                            <th class="py-2 px-3 sticky z-30 bg-[#1e3a78]" style="width:100px; min-width:100px; max-width:100px; left:48px;">Kode</th>
                            <th class="py-2 px-3 sticky z-30 bg-[#1e3a78]" style="width:210px; min-width:210px; max-width:210px; left:148px;">Nama Pelanggan</th>
                            <th class="py-2 px-3 sticky z-30 bg-[#1e3a78]" style="width:115px; min-width:115px; max-width:115px; left:358px;">Cabang</th>
                            <th class="py-2 px-3 sticky z-30 bg-[#1e3a78]" style="width:140px; min-width:140px; max-width:140px; left:473px;">Salesman</th>
                            <th class="py-2 px-3 text-right sticky z-30 bg-[#1e3a78] border-r border-blue-900/80 shadow-[4px_0_8px_-2px_rgba(0,0,0,0.2)]" style="width:115px; min-width:115px; max-width:115px; left:613px;">Limit Saat Ini</th>
                            @foreach ($months as $m)
                                <th class="py-2 px-3 text-right">{{ $m['label'] }}</th>
                            @endforeach
                            <th class="py-2 px-3 text-right">Rata-Rata</th>
                            <th class="py-2 px-3 text-center">Anomali (&le; 20%)</th>
                            <th class="py-2 px-3 text-right">Rata-Rata Non-Anomali</th>
                            <th class="py-2 px-3 text-center">Faktur Belum Lunas</th>
                            <th class="py-2 px-3 text-center">Kategori Piutang</th>
                            <th class="py-2 px-3 text-center">% Kenaikan</th>
                            <th class="py-2 px-3 text-right">Limit Baru</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-slate-700 dark:text-slate-200">
                        @forelse ($pelanggan as $d)
                            @php
                                $rataRata = (float) $d->rata_rata;
                                $batasAnomali = $rataRata * 0.2;
                                $jmlAnomali = (int) $d->jumlah_anomali;
                            @endphp
                            <tr class="group bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors">
                                <td class="py-1.5 px-3 text-center font-mono-num text-slate-400 sticky z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800/60" style="width:48px; min-width:48px; max-width:48px; left:0px;">
                                    {{ $loop->iteration + $pelanggan->firstItem() - 1 }}
                                </td>
                                <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400 sticky z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800/60" style="width:100px; min-width:100px; max-width:100px; left:48px;">
                                    {{ $d->kode_pelanggan }}
                                </td>
                                <td class="py-1.5 px-3 font-semibold text-slate-800 dark:text-slate-100 truncate sticky z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800/60" style="width:210px; min-width:210px; max-width:210px; left:148px;" title="{{ textUpperCase($d->nama_pelanggan) }}">
                                    {{ textUpperCase($d->nama_pelanggan) }}
                                </td>
                                <td class="py-1.5 px-3 truncate sticky z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800/60" style="width:115px; min-width:115px; max-width:115px; left:358px;" title="{{ $d->nama_cabang }}">
                                    {{ $d->nama_cabang }}
                                </td>
                                <td class="py-1.5 px-3 truncate sticky z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800/60" style="width:140px; min-width:140px; max-width:140px; left:473px;" title="{{ $d->nama_salesman }}">
                                    {{ $d->nama_salesman }}
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-900 dark:text-white sticky z-20 bg-white dark:bg-slate-900 group-hover:bg-slate-50 dark:group-hover:bg-slate-800/60 border-r border-slate-200 dark:border-slate-700 shadow-[4px_0_8px_-2px_rgba(0,0,0,0.08)]" style="width:115px; min-width:115px; max-width:115px; left:613px;">
                                    {{ formatAngka($d->limit_pelanggan) }}
                                </td>
                                @foreach ($months as $m)
                                    @php
                                        $val = (float) $d->{$m['col']};
                                        $isAnomali = $val <= $batasAnomali;
                                    @endphp
                                    <td class="py-1.5 px-3 text-right font-mono-num {{ $isAnomali ? 'bg-rose-50/70 dark:bg-rose-950/30 text-rose-700 dark:text-rose-300 font-bold' : '' }}">
                                        {{ formatAngka($val) }}
                                    </td>
                                @endforeach
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-[#284c9a] dark:text-blue-400 bg-blue-50/40 dark:bg-blue-950/20">
                                    {{ formatAngka(round($rataRata)) }}
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    @if ($jmlAnomali > 0)
                                        <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300">
                                            {{ $jmlAnomali }} bln
                                        </span>
                                    @else
                                        <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300">
                                            0 bln
                                        </span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-emerald-700 dark:text-emerald-400 bg-emerald-50/40 dark:bg-emerald-950/20">
                                    {{ formatAngka(round((float) $d->rata_rata_non_anomali)) }}
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    @if (($d->jml_faktur_belum_lunas ?? 0) > 0)
                                        <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300">
                                            {{ $d->jml_faktur_belum_lunas }} faktur
                                        </span>
                                    @else
                                        <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 dark:bg-slate-800 text-slate-500">
                                            0 faktur
                                        </span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    @if ($d->kategori_piutang_level === 'low')
                                        <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300" title="{{ $d->usia_piutang_info }}">
                                            &le; 17 Hari ({{ $d->usia_piutang_hari }} hr)
                                        </span>
                                    @elseif ($d->kategori_piutang_level === 'medium')
                                        <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300" title="{{ $d->usia_piutang_info }}">
                                            18 - 35 Hari ({{ $d->usia_piutang_hari }} hr)
                                        </span>
                                    @elseif ($d->kategori_piutang_level === 'high')
                                        <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300" title="{{ $d->usia_piutang_info }}">
                                            &gt; 35 Hari ({{ $d->usia_piutang_hari }} hr)
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-center font-mono-num">
                                    @if (($d->persen_kenaikan ?? 0) > 0)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-100 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-300">
                                            +{{ $d->persen_kenaikan }}%
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-500">
                                            0%
                                        </span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-black {{ ($d->limit_baru ?? 0) > 0 ? 'text-emerald-700 dark:text-emerald-400 bg-emerald-50/40 dark:bg-emerald-950/20' : 'text-rose-600 dark:text-rose-400 bg-rose-50/40 dark:bg-rose-950/20' }}">
                                    {{ formatAngka($d->limit_baru ?? 0) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="19" class="py-10 text-center text-slate-400">
                                    <i data-lucide="inbox" class="w-8 h-8 mx-auto text-slate-300 dark:text-slate-600 mb-2"></i>
                                    <span class="text-xs font-semibold block">Tidak ada data pelanggan berlimit pada filter ini</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($pelanggan, 'hasPages') && $pelanggan->hasPages())
                <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50">
                    {{ $pelanggan->links('v2.components.pagination') }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        const $form = $("#formFilterResetLimit");
        const $cabang = $form.find("#kode_cabang_reset_search");
        const $salesman = $form.find("#kode_salesman_reset_search");
        const selectedSalesman = "{{ request('kode_salesman') }}";

        function loadSalesmanByCabang(kodeCabang, preselect) {
            if (!kodeCabang) {
                $salesman.html('<option value="">Semua Salesman</option>');
                return;
            }
            $.ajax({
                type: 'POST',
                url: '/salesman/getsalesmanbycabang',
                data: {
                    _token: "{{ csrf_token() }}",
                    kode_cabang: kodeCabang,
                    kode_salesman: preselect || ''
                },
                cache: false,
                success: function(respond) {
                    $salesman.html('<option value="">Semua Salesman</option>' + respond);
                }
            });
        }

        if ($cabang.val()) {
            loadSalesmanByCabang($cabang.val(), selectedSalesman);
        }

        $cabang.on('change', function() {
            const val = $(this).val();
            const $group = $(this).closest('.field-group');
            $(this).removeClass('border-rose-500 ring-1 ring-rose-500');
            $group.find('.input-prefix-icon').removeClass('text-rose-500').addClass('text-slate-400');
            $group.find('.field-error-msg').remove();
            loadSalesmanByCabang(val, '');
        });

        $form.on('submit', function(e) {
            if (!$cabang.val()) {
                e.preventDefault();
                const $group = $cabang.closest('.field-group');
                $cabang.addClass('border-rose-500 ring-1 ring-rose-500').focus();
                $group.find('.input-prefix-icon').removeClass('text-slate-400').addClass('text-rose-500');
                $group.find('.field-error-msg').remove();
                $group.append(`
                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                        <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <span>Cabang wajib dipilih</span>
                    </p>
                `);
                return false;
            }
        });
    });
</script>
@endpush
