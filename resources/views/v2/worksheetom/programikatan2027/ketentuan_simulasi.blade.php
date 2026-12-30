@extends('layouts.app')
@section('titlepage', 'Ketentuan & Simulasi Program Ikatan 2027 (Kat. 1)')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('programikatan2027.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Program Ikatan 2027</a>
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
            <a href="{{ route('programikatan2027.index') }}"
               class="h-[34px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold inline-flex items-center gap-1.5 transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali</span>
            </a>
            <div>
                <h1 class="text-sm font-extrabold text-slate-800 dark:text-slate-100">Ketentuan & Simulasi — Program Ikatan Target Produk (BB, DP, BP, SP1k, SP500, PP1k, PP500)</h1>
                <p class="text-[11px] text-slate-500">Periode: 1 Januari 2027 – 31 Juli 2027 • Berbasis Omzet Rupiah (Baseline Jul–Des 2026 × Harga Baru Aktif)</p>
            </div>
        </div>
        @can('programikatan2027.edit')
            <a href="{{ route('programikatan2027.skema') }}"
               class="h-[34px] px-3.5 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold inline-flex items-center gap-1.5 transition">
                <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5 text-[#284c9a]"></i>
                <span>Edit Skema & Matriks</span>
            </a>
        @endcan
    </div>

    <!-- Ketentuan + Kalkulator Simulasi -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <!-- Ketentuan -->
        <div class="lg:col-span-5 bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-2xs space-y-3 text-xs">
            <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-800">
                <i data-lucide="file-text" class="w-4 h-4 text-[#284c9a]"></i>
                <h2 class="font-extrabold text-slate-800 dark:text-slate-100">Ketentuan Program (Kategori 1)</h2>
            </div>

            <div class="space-y-2.5 text-slate-600 dark:text-slate-300 leading-relaxed">
                <div>
                    <span class="font-bold text-slate-800 dark:text-slate-100">1. Produk & Baseline Omzet</span>
                    <ul class="list-disc pl-5 mt-1 space-y-1">
                        <li>Produk target: <strong>{{ implode(', ', $produk_target) }}</strong>.</li>
                        <li>Baseline omzet 6 bulan (<strong>Jul – Des 2026</strong>) dihitung dari <strong>Qty per produk × Harga Baru Aktif</strong> sesuai kategori harga & cabang pelanggan.</li>
                        <li>Pelanggan baru (<strong>New Outlet</strong>) masuk kategori Tier 0 (Baseline Rp 0).</li>
                    </ul>
                </div>

                <div>
                    <span class="font-bold text-slate-800 dark:text-slate-100">2. Target Growth & Reward Matriks</span>
                    <ul class="list-disc pl-5 mt-1 space-y-1">
                        <li>Sales & Cabang memilih target kenaikan omzet (<strong>Growth 6 Bulan</strong>) mulai dari Rp 3 Jt s/d Rp 100 Jt.</li>
                        <li><strong>Total Target Omzet</strong> = Baseline Omzet + Target Growth.</li>
                        <li>Nominal reward 1 semester ditentukan langsung dari <strong>Matriks Tier Baseline × Target Growth</strong>.</li>
                    </ul>
                </div>

                <div>
                    <span class="font-bold text-slate-800 dark:text-slate-100">3. Pencairan & TOP</span>
                    <ul class="list-disc pl-5 mt-1 space-y-1">
                        <li>Evaluasi pencapaian berlaku <strong>komulatif 6 bulan</strong> (Jan – Jun 2027). Jika realisasi &lt; Total Target Omzet, reward = <strong>Rp 0</strong>.</li>
                        <li><strong>TOP maksimal {{ $top_max }} hari</strong> dan tidak berlaku retur potong faktur.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Kalkulator Simulasi -->
        <div class="lg:col-span-7 bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-2xs space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-slate-100 dark:border-slate-800">
                <div class="flex items-center gap-2">
                    <i data-lucide="calculator" class="w-4 h-4 text-[#284c9a]"></i>
                    <h2 class="text-sm font-extrabold text-slate-800 dark:text-slate-100">Simulasi Perhitungan Omzet & Reward</h2>
                </div>
                <label class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-xs font-bold cursor-pointer">
                    <input type="checkbox" id="simKat1New" class="rounded border-slate-300 text-[#284c9a]">
                    <span>New Outlet (Baseline Rp 0)</span>
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Baseline Omzet 6 Bln (Rp)</label>
                    <input type="number" min="0" step="500000" id="simKat1Base" value="10000000"
                        class="w-full h-[38px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 font-mono-num font-bold text-right">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Kategori Tier Baseline (Otomatis)</label>
                    <input type="text" id="simKat1TierLabel" readonly
                        class="w-full h-[38px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 font-bold text-[#284c9a]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Pilih Target Growth (6 Bulan)</label>
                    <select id="simKat1Growth" class="w-full h-[38px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 font-mono-num font-bold">
                        @foreach ($growth_tiers as $gt)
                            <option value="{{ $gt }}" {{ $gt == 10000000 ? 'selected' : '' }}>Rp {{ formatAngka($gt) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Simulasi Realisasi Jan–Jun 2027 (Rp)</label>
                    <input type="number" min="0" step="500000" id="simKat1Real" value="20000000"
                        class="w-full h-[38px] px-3 rounded-lg border border-emerald-300 dark:border-emerald-700 bg-emerald-50/40 dark:bg-slate-800 font-mono-num font-bold text-right">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-800/70 border border-slate-200 dark:border-slate-700">
                    <span class="text-[10.5px] text-slate-500 block">Total Target Omzet (6 Bln)</span>
                    <strong id="simKat1Target" class="text-sm font-mono-num text-[#284c9a] dark:text-blue-400">Rp 0</strong>
                </div>
                <div class="p-3 rounded-lg bg-blue-50/60 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-800">
                    <span class="text-[10.5px] text-slate-500 block">Reward Matriks (Jika Tercapai)</span>
                    <strong id="simKat1MatriksRew" class="text-sm font-mono-num text-[#284c9a] dark:text-blue-400">Rp 0</strong>
                </div>
                <div class="p-3 rounded-lg bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800">
                    <span class="text-[10.5px] text-emerald-700 dark:text-emerald-300 block">Reward Cair (Berdasarkan Realisasi)</span>
                    <strong id="simKat1Cair" class="text-sm font-mono-num text-emerald-700 dark:text-emerald-300">Rp 0</strong>
                </div>
            </div>

            <div id="simKat1Status" class="p-3 rounded-lg text-xs font-bold flex items-center gap-2"></div>
        </div>
    </div>

    <!-- Matriks Referensi Reward -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
        <div class="px-4 py-2.5 bg-[#284c9a] text-white text-xs font-bold flex items-center justify-between">
            <span>Matriks Referensi Tier Baseline × Pertumbuhan 6 Bulan (Nominal Reward 1 Semester)</span>
            <span class="text-[10.5px] text-white/80">Sel tersorot biru = kombinasi simulasi aktif</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap text-[11px]">
                <thead class="bg-[#1e3a78] text-white/90 font-bold">
                    <tr>
                        <th class="py-2 px-2.5 sticky left-0 z-10 bg-[#1e3a78]">Tier</th>
                        <th class="py-2 px-2.5">Range Baseline (Rp)</th>
                        @foreach ($growth_tiers as $gt)
                            <th class="py-2 px-2 text-right">{{ formatAngka($gt / 1000000) }} Jt</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-mono-num">
                    @foreach ($baseline_tiers as $tierKe => $t)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">
                            <td class="py-1.5 px-2.5 text-center font-bold sticky left-0 z-10 bg-white dark:bg-slate-900">
                                {{ $tierKe == 0 ? 'NEW' : $tierKe }}
                            </td>
                            <td class="py-1.5 px-2.5 font-sans font-semibold text-slate-700 dark:text-slate-200">{{ $t['label'] }}</td>
                            @foreach ($growth_tiers as $gt)
                                <td class="py-1.5 px-2 text-right matrix-cell" data-tier="{{ $tierKe }}" data-growth="{{ $gt }}">
                                    {{ formatAngka($reward_matrix[$tierKe][$gt] ?? 0) }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        const baselineTiers = @json($baseline_tiers);
        const rewardMatrix = @json($reward_matrix);

        function fmtRp(n) {
            return 'Rp ' + Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function resolveTier(baseOmzet, isNew) {
            if (isNew) return { tier: 0, label: baselineTiers[0]?.label || 'New Outlet' };
            const minT1 = baselineTiers[1]?.min ?? 3000000;
            if (baseOmzet < minT1) return { tier: 0, label: baselineTiers[0]?.label || 'New Outlet' };

            let lastKey = 0;
            for (const [k, r] of Object.entries(baselineTiers)) {
                const idx = parseInt(k, 10);
                if (idx === 0) continue;
                lastKey = idx;
                if (baseOmzet >= r.min && (r.max === null || baseOmzet <= r.max)) {
                    return { tier: idx, label: `Tier ${idx} (${r.label})` };
                }
            }
            return { tier: lastKey, label: `Tier ${lastKey} (${baselineTiers[lastKey]?.label || 'UP'})` };
        }

        function recalcKat1() {
            const isNew = $('#simKat1New').is(':checked');
            $('#simKat1Base').prop('readonly', isNew).toggleClass('opacity-50', isNew);

            const baseOmzet = isNew ? 0 : Math.max(0, parseFloat($('#simKat1Base').val()) || 0);
            const growthTarget = parseInt($('#simKat1Growth').val() || 0, 10);
            const realisasi = Math.max(0, parseFloat($('#simKat1Real').val()) || 0);

            const tInfo = resolveTier(baseOmzet, isNew);
            const totalTarget = baseOmzet + growthTarget;
            const matriksRew = (rewardMatrix[tInfo.tier] && rewardMatrix[tInfo.tier][growthTarget]) ? rewardMatrix[tInfo.tier][growthTarget] : 0;
            const achieved = realisasi >= totalTarget && totalTarget > 0;
            const rewardCair = achieved ? matriksRew : 0;

            $('#simKat1TierLabel').val(tInfo.label);
            $('#simKat1Target').text(fmtRp(totalTarget));
            $('#simKat1MatriksRew').text(fmtRp(matriksRew));
            $('#simKat1Cair').text(fmtRp(rewardCair));

            $('.matrix-cell').removeClass('bg-[#284c9a] text-white font-black');
            $(`.matrix-cell[data-tier="${tInfo.tier}"][data-growth="${growthTarget}"]`).addClass('bg-[#284c9a] text-white font-black');

            const $st = $('#simKat1Status');
            if (achieved) {
                $st.removeClass('bg-rose-50 text-rose-700 border-rose-200')
                   .addClass('bg-emerald-50 text-emerald-700 border border-emerald-200')
                   .html(`<i data-lucide="check-circle-2" class="w-4 h-4"></i><span>TARGET TERCAPAI — Realisasi ${fmtRp(realisasi)} ≥ Target ${fmtRp(totalTarget)}. Reward cair ${fmtRp(rewardCair)} (syarat TOP ≤ {{ $top_max }} hari).</span>`);
            } else {
                const kurang = Math.max(0, totalTarget - realisasi);
                $st.removeClass('bg-emerald-50 text-emerald-700 border-emerald-200')
                   .addClass('bg-rose-50 text-rose-700 border border-rose-200')
                   .html(`<i data-lucide="alert-circle" class="w-4 h-4"></i><span>BELUM TERCAPAI — Kurang ${fmtRp(kurang)} dari target ${fmtRp(totalTarget)}. Reward = Rp 0.</span>`);
            }
            if (window.lucide) lucide.createIcons();
        }

        $('#simKat1New, #simKat1Base, #simKat1Growth, #simKat1Real').on('input change', recalcKat1);
        recalcKat1();
    });
</script>
@endpush
