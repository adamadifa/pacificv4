@extends('layouts.app')
@section('titlepage', 'Ketentuan & Simulasi Program Ikatan 2027 Kat. 2')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('programikatan2027kat2.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Program Ikatan 2027 Kat. 2</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Ketentuan & Simulasi</span>
    </div>
@endsection

@section('content')
<div class="space-y-4">
    @include('v2.worksheetom.programikatan2027._tabs')

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs">
        <div class="flex items-center gap-2.5">
            <a href="{{ route('programikatan2027kat2.index') }}"
               class="h-[34px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold inline-flex items-center gap-1.5 transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali</span>
            </a>
            <div>
                <h1 class="text-sm font-extrabold text-slate-800 dark:text-slate-100">Ketentuan & Simulasi — Program Ikatan 2027 Kategori 2</h1>
                <p class="text-[11px] text-slate-500">Internal Memo: 2026/MARK/IM/XII/086 • Produk: SC, BR20, BR500, CO2, SP8 • Periode: 1 Januari 2027 – 31 Juli 2027</p>
            </div>
        </div>
    </div>

    <!-- Ketentuan Utama + Tabel Growth & Reward -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <!-- Ketentuan Memo -->
        <div class="lg:col-span-5 bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-2xs space-y-3 text-xs">
            <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-800">
                <i data-lucide="file-text" class="w-4 h-4 text-[#284c9a]"></i>
                <h2 class="font-extrabold text-slate-800 dark:text-slate-100">Ketentuan Pelaksanaan Program</h2>
            </div>

            <div class="space-y-2.5 text-slate-600 dark:text-slate-300 leading-relaxed">
                <div>
                    <span class="font-bold text-slate-800 dark:text-slate-100">1. Penentuan Target Dasar (Baseline)</span>
                    <ul class="list-disc pl-5 mt-1 space-y-1">
                        <li>Diambil dari history transaksi penjualan (<strong>Qty dus</strong>) produk <strong>SC, BR20, BR500, CO2, SP8</strong> selama 6 bulan terakhir (<strong>Jul – Des 2026</strong>).</li>
                        <li><strong>Pelanggan Baru (New Outlet):</strong> Minimal penjualan <strong>{{ $new_outlet_monthly_qty }} dus/bulan</strong>. Jika daftar saat program berjalan, target dihitung proporsional (contoh: daftar Maret 2027 → 10 dus × 4 bln = <strong>40 dus</strong>).</li>
                    </ul>
                </div>

                <div>
                    <span class="font-bold text-slate-800 dark:text-slate-100">2. Pencairan & Komitmen Bulanan</span>
                    <ul class="list-disc pl-5 mt-1 space-y-1">
                        <li>Pencapaian target berlaku <strong>komulatif 6 bulan</strong> (Jan – Jun 2027). Jika total realisasi &lt; target qty, reward = <strong>Rp 0</strong>.</li>
                        <li>Realisasi reward diserahkan per semester (Juli 2027) ditransfer ke rekening pelanggan.</li>
                        <li><strong>TOP (Term Of Payment) maksimal {{ $top_max }} hari.</strong> Jika terdapat faktur kredit melebihi TOP, nominal reward faktur tersebut tidak diperhitungkan namun Qty tetap dihitung komulatif.</li>
                        <li>Tidak berlaku retur potong faktur. Berlaku juga untuk anak pelanggan Mitra Distribusi.</li>
                    </ul>
                </div>
            </div>

            <!-- Tabel Reward per Dus -->
            <div class="pt-2">
                <h3 class="font-bold text-slate-800 dark:text-slate-100 mb-2">Reward per Dus (Memo Resmi)</h3>
                <div class="overflow-hidden rounded-lg border border-slate-200 dark:border-slate-700">
                    <table class="w-full text-xs">
                        <thead class="bg-[#284c9a] text-white">
                            <tr>
                                <th class="py-1.5 px-3 text-left">Produk</th>
                                <th class="py-1.5 px-3 text-right">Reward / Dus</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach ($reward_per_dus as $prod => $nom)
                                <tr>
                                    <td class="py-1.5 px-3 font-bold text-slate-700 dark:text-slate-200">{{ $produk_labels[$prod] ?? $prod }}</td>
                                    <td class="py-1.5 px-3 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400">Rp {{ formatAngka($nom) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tabel Target Growth -->
        <div class="lg:col-span-7 bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-2xs space-y-3">
            <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-800">
                <i data-lucide="trending-up" class="w-4 h-4 text-[#284c9a]"></i>
                <h2 class="text-xs font-extrabold text-slate-800 dark:text-slate-100">Tabel Target Growth (History Omset 6 Bulan Jul–Des 2026 Qty)</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach (array_chunk($growth_tiers, 7) as $chunk)
                    <div class="overflow-hidden rounded-lg border border-slate-200 dark:border-slate-700">
                        <table class="w-full text-xs">
                            <thead class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-bold">
                                <tr>
                                    <th class="py-1.5 px-3 text-center">Dari (Qty)</th>
                                    <th class="py-1.5 px-3 text-center">Sampai (Qty)</th>
                                    <th class="py-1.5 px-3 text-right">Target Growth</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-mono-num">
                                @foreach ($chunk as $gt)
                                    <tr>
                                        <td class="py-1.5 px-3 text-center">{{ formatAngka($gt['min']) }}</td>
                                        <td class="py-1.5 px-3 text-center">{{ $gt['max'] !== null ? formatAngka($gt['max']) : 'UP' }}</td>
                                        <td class="py-1.5 px-3 text-right font-bold text-[#284c9a] dark:text-blue-400">{{ number_format($gt['growth_percent'], 1) }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- KALKULATOR SIMULASI INTERAKTIF -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-2xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="calculator" class="w-4 h-4 text-[#284c9a]"></i>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-800 dark:text-slate-100">Simulasi Perhitungan Target & Reward (Kat. 2)</h2>
                    <p class="text-[11px] text-slate-500">Default angka terisi sesuai contoh kasus pada tabel simulasi (History 90 dus → Target 108 dus).</p>
                </div>
            </div>
            <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-xs font-bold cursor-pointer">
                <input type="checkbox" id="simNewOutlet" class="rounded border-slate-300 text-[#284c9a]">
                <span>Simulasi New Outlet (Proporsional)</span>
            </label>
        </div>

        <!-- New Outlet Month Selector -->
        <div id="simNewOutletBox" class="hidden p-3 rounded-lg bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 flex flex-wrap items-center gap-3 text-xs">
            <span class="font-bold text-amber-800 dark:text-amber-300">Bulan Daftar Program (2027):</span>
            <select id="simBulanDaftar" class="h-[34px] px-3 rounded-lg border border-amber-300 bg-white dark:bg-slate-800 text-xs font-bold">
                <option value="1">Januari 2027 (6 Bulan = 60 Dus)</option>
                <option value="2">Februari 2027 (5 Bulan = 50 Dus)</option>
                <option value="3" selected>Maret 2027 (4 Bulan = 40 Dus)</option>
                <option value="4">April 2027 (3 Bulan = 30 Dus)</option>
                <option value="5">Mei 2027 (2 Bulan = 20 Dus)</option>
                <option value="6">Juni 2027 (1 Bulan = 10 Dus)</option>
            </select>
        </div>

        <div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
            <table class="w-full text-xs whitespace-nowrap">
                <thead class="bg-[#284c9a] text-white font-bold">
                    <tr>
                        <th class="py-2 px-3 text-left">Uraian</th>
                        <th class="py-2 px-3 text-center">BR20</th>
                        <th class="py-2 px-3 text-center">BR500</th>
                        <th class="py-2 px-3 text-center">SC</th>
                        <th class="py-2 px-3 text-center">SP8</th>
                        <th class="py-2 px-3 text-center">CO2</th>
                        <th class="py-2 px-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-mono-num">
                    <tr id="rowSimHistory">
                        <td class="py-2 px-3 font-sans font-bold text-slate-700 dark:text-slate-200">History Omset (Jul–Des 26)</td>
                        <td class="py-1.5 px-2"><input type="number" min="0" data-prod="BR20" class="sim-hist w-20 h-[30px] px-2 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-right" value="12"></td>
                        <td class="py-1.5 px-2"><input type="number" min="0" data-prod="BR500" class="sim-hist w-20 h-[30px] px-2 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-right" value="6"></td>
                        <td class="py-1.5 px-2"><input type="number" min="0" data-prod="SC" class="sim-hist w-20 h-[30px] px-2 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-right" value="12"></td>
                        <td class="py-1.5 px-2"><input type="number" min="0" data-prod="SP8" class="sim-hist w-20 h-[30px] px-2 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-right" value="60"></td>
                        <td class="py-1.5 px-2"><input type="number" min="0" data-prod="CO2" class="sim-hist w-20 h-[30px] px-2 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-right" value="0"></td>
                        <td class="py-2 px-3 text-right font-bold" id="simHistTotal">90</td>
                    </tr>
                    <tr class="bg-slate-50/70 dark:bg-slate-800/40">
                        <td class="py-2 px-3 font-sans font-semibold text-slate-600 dark:text-slate-300">Growth % / Growth (Qty)</td>
                        <td colspan="5" class="py-2 px-3 text-right text-slate-500">Growth %: <strong id="simGrowthPct" class="text-[#284c9a]">20.00%</strong></td>
                        <td class="py-2 px-3 text-right font-bold text-[#284c9a]" id="simGrowthQty">18.00</td>
                    </tr>
                    <tr class="bg-amber-50/60 dark:bg-amber-950/20 font-bold">
                        <td class="py-2 px-3 font-sans text-slate-800 dark:text-slate-100">Target Qty (Jan–Jun 2027)</td>
                        <td colspan="5" class="py-2 px-3 text-right text-slate-500 text-[11px] font-sans">History + Growth Qty (atau proporsional New Outlet)</td>
                        <td class="py-2 px-3 text-right text-sm text-[#284c9a] dark:text-blue-400" id="simTargetQty">108</td>
                    </tr>
                    <tr>
                        <td class="py-2 px-3 font-sans font-bold text-slate-700 dark:text-slate-200">Simulasi Realisasi (Jan–Jun 27)</td>
                        <td class="py-1.5 px-2"><input type="number" min="0" data-prod="BR20" class="sim-real w-20 h-[30px] px-2 rounded border border-emerald-300 dark:border-emerald-700 bg-emerald-50/40 dark:bg-slate-800 text-right font-bold" value="15"></td>
                        <td class="py-1.5 px-2"><input type="number" min="0" data-prod="BR500" class="sim-real w-20 h-[30px] px-2 rounded border border-emerald-300 dark:border-emerald-700 bg-emerald-50/40 dark:bg-slate-800 text-right font-bold" value="10"></td>
                        <td class="py-1.5 px-2"><input type="number" min="0" data-prod="SC" class="sim-real w-20 h-[30px] px-2 rounded border border-emerald-300 dark:border-emerald-700 bg-emerald-50/40 dark:bg-slate-800 text-right font-bold" value="15"></td>
                        <td class="py-1.5 px-2"><input type="number" min="0" data-prod="SP8" class="sim-real w-20 h-[30px] px-2 rounded border border-emerald-300 dark:border-emerald-700 bg-emerald-50/40 dark:bg-slate-800 text-right font-bold" value="65"></td>
                        <td class="py-1.5 px-2"><input type="number" min="0" data-prod="CO2" class="sim-real w-20 h-[30px] px-2 rounded border border-emerald-300 dark:border-emerald-700 bg-emerald-50/40 dark:bg-slate-800 text-right font-bold" value="3"></td>
                        <td class="py-2 px-3 text-right font-bold" id="simRealTotal">108</td>
                    </tr>
                    <tr class="bg-slate-50/70 dark:bg-slate-800/40">
                        <td class="py-2 px-3 font-sans text-slate-600 dark:text-slate-300">Reward per Dus (Rp)</td>
                        <td class="py-2 px-3 text-center">{{ formatAngka($reward_per_dus['BR20'] ?? 6500) }}</td>
                        <td class="py-2 px-3 text-center">{{ formatAngka($reward_per_dus['BR500'] ?? 17000) }}</td>
                        <td class="py-2 px-3 text-center">{{ formatAngka($reward_per_dus['SC'] ?? 7000) }}</td>
                        <td class="py-2 px-3 text-center">{{ formatAngka($reward_per_dus['SP8'] ?? 3000) }}</td>
                        <td class="py-2 px-3 text-center">{{ formatAngka($reward_per_dus['CO2'] ?? 11500) }}</td>
                        <td class="py-2 px-3 text-right text-slate-400">-</td>
                    </tr>
                    <tr class="bg-emerald-50/70 dark:bg-emerald-950/30 font-extrabold">
                        <td class="py-2.5 px-3 font-sans text-emerald-800 dark:text-emerald-300">Total Reward Pelanggan</td>
                        <td class="py-2.5 px-3 text-center sim-rew" data-prod="BR20">0</td>
                        <td class="py-2.5 px-3 text-center sim-rew" data-prod="BR500">0</td>
                        <td class="py-2.5 px-3 text-center sim-rew" data-prod="SC">0</td>
                        <td class="py-2.5 px-3 text-center sim-rew" data-prod="SP8">0</td>
                        <td class="py-2.5 px-3 text-center sim-rew" data-prod="CO2">0</td>
                        <td class="py-2.5 px-3 text-right text-sm text-emerald-700 dark:text-emerald-300" id="simRewTotal">Rp 0</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="simStatusBadge" class="p-3 rounded-lg text-xs font-bold flex items-center gap-2"></div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        const growthTiers = @json($growth_tiers);
        const rewardPerDus = @json($reward_per_dus);
        const monthlyNewOutlet = {{ (int) $new_outlet_monthly_qty }};

        function formatNum(n) {
            return Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function resolveGrowth(qty) {
            if (qty < 60) return parseFloat(growthTiers[0]?.growth_percent || 20);
            for (const t of growthTiers) {
                if (qty >= t.min && (t.max === null || qty <= t.max)) {
                    return parseFloat(t.growth_percent);
                }
            }
            return parseFloat(growthTiers[growthTiers.length - 1]?.growth_percent || 3);
        }

        function recalcSim() {
            const isNew = $('#simNewOutlet').is(':checked');
            $('#simNewOutletBox').toggleClass('hidden', !isNew);
            $('#rowSimHistory').toggleClass('opacity-40 pointer-events-none', isNew);

            let histTotal = 0;
            $('.sim-hist').each(function() {
                histTotal += Math.max(0, parseFloat($(this).val()) || 0);
            });

            let targetQty = 0;
            let growthPct = 0;
            let growthQty = 0;

            if (isNew) {
                const bulan = parseInt($('#simBulanDaftar').val() || 1, 10);
                const sisaBulan = 7 - bulan;
                targetQty = monthlyNewOutlet * sisaBulan;
                growthQty = targetQty;
                $('#simHistTotal').text('0 (New)');
                $('#simGrowthPct').text('-');
                $('#simGrowthQty').text(sisaBulan + ' bln × ' + monthlyNewOutlet);
            } else {
                growthPct = resolveGrowth(histTotal);
                growthQty = histTotal * (growthPct / 100);
                targetQty = histTotal + growthQty;
                $('#simHistTotal').text(histTotal.toLocaleString('id-ID'));
                $('#simGrowthPct').text(growthPct.toFixed(2) + '%');
                $('#simGrowthQty').text(growthQty.toFixed(2));
            }
            $('#simTargetQty').text(Number.isInteger(targetQty) ? targetQty : targetQty.toFixed(2));

            let realTotal = 0;
            const realMap = {};
            $('.sim-real').each(function() {
                const prod = $(this).data('prod');
                const val = Math.max(0, parseFloat($(this).val()) || 0);
                realMap[prod] = val;
                realTotal += val;
            });
            $('#simRealTotal').text(realTotal.toLocaleString('id-ID'));

            const achieved = realTotal >= targetQty && targetQty > 0;
            let totalReward = 0;

            $('.sim-rew').each(function() {
                const prod = $(this).data('prod');
                const rew = achieved ? (realMap[prod] || 0) * (rewardPerDus[prod] || 0) : 0;
                totalReward += rew;
                $(this).text(achieved ? 'Rp ' + formatNum(rew) : 'Rp 0');
            });

            $('#simRewTotal').text('Rp ' + formatNum(totalReward));

            const $badge = $('#simStatusBadge');
            if (achieved) {
                $badge.removeClass('bg-rose-50 text-rose-700 border-rose-200')
                      .addClass('bg-emerald-50 text-emerald-700 border border-emerald-200')
                      .html('<i data-lucide="check-circle-2" class="w-4 h-4"></i><span>TARGET TERCAPAI (' + realTotal + ' / ' + targetQty + ' dus) — Reward cair sebesar Rp ' + formatNum(totalReward) + ' (syarat TOP ≤ 35 hari terpenuhi).</span>');
            } else {
                const kurang = Math.max(0, targetQty - realTotal);
                $badge.removeClass('bg-emerald-50 text-emerald-700 border-emerald-200')
                      .addClass('bg-rose-50 text-rose-700 border border-rose-200')
                      .html('<i data-lucide="alert-circle" class="w-4 h-4"></i><span>BELUM MENCAPAI TARGET (Realisasi ' + realTotal + ' / Target ' + targetQty + ' dus, kurang ' + kurang.toFixed(2) + ' dus) — Reward = Rp 0.</span>');
            }
            if (window.lucide) lucide.createIcons();
        }

        $('.sim-hist, .sim-real, #simNewOutlet, #simBulanDaftar').on('input change', recalcSim);
        recalcSim();
    });
</script>
@endpush
