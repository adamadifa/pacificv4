@extends('layouts.app')
@section('titlepage', 'Skema Tier & Matriks Reward 2027')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('programikatan2027.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Program Ikatan 2027</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Skema & Matriks Reward</span>
    </div>
@endsection

@section('content')
<form action="{{ route('programikatan2027.skema.update') }}" method="POST" class="space-y-4">
    @csrf
    <input type="hidden" name="kode_program" value="{{ $kode_program }}">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs">
        <div class="flex items-center gap-2.5">
            <a href="{{ route('programikatan2027.index') }}"
               class="h-[34px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold inline-flex items-center gap-1.5 transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali</span>
            </a>
            <div>
                <h1 class="text-sm font-extrabold text-slate-800 dark:text-slate-100">Skema Tier Baseline & Matriks Reward 2027</h1>
                <p class="text-[11px] text-slate-500">Pengaturan dinamis kategori tier baseline dan nominal reward 1 semester per kombinasi growth.</p>
            </div>
        </div>
        @can('programikatan2027.edit')
            <button type="submit"
                class="h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-xs transition cursor-pointer">
                <i data-lucide="save" class="w-3.5 h-3.5"></i>
                <span>Simpan Perubahan Skema</span>
            </button>
        @endcan
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="{{ 4 + count($growth_tiers) }}" class="px-3.5 py-2 text-xs font-bold">
                            Matriks Tier Baseline × Pertumbuhan Selama Program (6 Bulan)
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-2 px-2.5 text-center sticky left-0 z-10 bg-[#1e3a78]">Tier</th>
                        <th class="py-2 px-2.5">Label Tier</th>
                        <th class="py-2 px-2.5 text-right">Min Omzet</th>
                        <th class="py-2 px-2.5 text-right">Max Omzet</th>
                        @foreach ($growth_tiers as $gt)
                            <th class="py-2 px-2.5 text-right">{{ formatAngka($gt / 1000000) }} Jt</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                    @foreach ($baseline_tiers as $tierKe => $t)
                        <tr class="hover:bg-slate-50/90 dark:hover:bg-slate-800/50">
                            <td class="py-1.5 px-2.5 text-center font-mono-num font-bold sticky left-0 z-10 bg-white dark:bg-slate-900">
                                {{ $tierKe == 0 ? 'NEW' : $tierKe }}
                            </td>
                            <td class="py-1.5 px-2">
                                <input type="text" name="tiers[{{ $tierKe }}][label]" value="{{ $t['label'] }}"
                                    class="w-40 h-[30px] px-2 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-semibold">
                            </td>
                            <td class="py-1.5 px-2">
                                <input type="text" name="tiers[{{ $tierKe }}][min_omzet]" value="{{ $t['min'] }}"
                                    class="w-24 h-[30px] px-2 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num">
                            </td>
                            <td class="py-1.5 px-2">
                                <input type="text" name="tiers[{{ $tierKe }}][max_omzet]" value="{{ $t['max'] }}" placeholder="UP"
                                    class="w-24 h-[30px] px-2 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num">
                            </td>
                            @foreach ($growth_tiers as $gt)
                                <td class="py-1.5 px-1.5">
                                    <input type="text" name="matrix[{{ $tierKe }}][{{ $gt }}]"
                                        value="{{ $reward_matrix[$tierKe][$gt] ?? 0 }}"
                                        class="w-24 h-[30px] px-2 rounded-md border border-slate-200 dark:border-slate-700 bg-emerald-50/40 dark:bg-slate-800 text-xs text-right font-mono-num font-bold text-emerald-700 dark:text-emerald-400">
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</form>
@endsection
