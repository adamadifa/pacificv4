@php
    $isKat2 = request()->is(['programikatan2027-kat2', 'programikatan2027-kat2/*', 'pencairanprogramikatan2027-kat2', 'pencairanprogramikatan2027-kat2/*']);
    $isKat1 = !$isKat2 && request()->is(['programikatan2027', 'programikatan2027/*', 'pencairanprogramikatan2027', 'pencairanprogramikatan2027/*']);
@endphp

<div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-2 shadow-2xs space-y-2">
    {{-- Level 1: Program Tabs --}}
    <div class="flex items-center gap-1.5 overflow-x-auto scrollbar-none">
        @can('programikatan2027.index')
            <a href="{{ route('programikatan2027.index') }}"
               class="inline-flex items-center gap-1.5 h-[34px] px-3.5 rounded-lg text-xs font-bold whitespace-nowrap transition {{ $isKat1 ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                <i data-lucide="clipboard-list" class="w-3.5 h-3.5"></i>
                <span>Program Ikatan Target Produk BB, DP, BP, SP1k, SP500, PP1k, PP500</span>
            </a>
            <a href="{{ route('programikatan2027kat2.index') }}"
               class="inline-flex items-center gap-1.5 h-[34px] px-3.5 rounded-lg text-xs font-bold whitespace-nowrap transition {{ $isKat2 ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                <i data-lucide="package" class="w-3.5 h-3.5"></i>
                <span>Program Ikatan Target Produk SC, BR20, BR500, CO2, SP8</span>
            </a>
        @endcan
    </div>

    {{-- Level 2: Sub-tabs Ajuan & Pencairan --}}
    <div class="flex items-center gap-1.5 overflow-x-auto scrollbar-none pt-1.5 border-t border-slate-100 dark:border-slate-800/80">
        @if ($isKat2)
            <a href="{{ route('programikatan2027kat2.index') }}"
               class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-lg text-[11.5px] font-bold whitespace-nowrap transition {{ request()->is(['programikatan2027-kat2', 'programikatan2027-kat2/*']) && !request()->routeIs('programikatan2027kat2.ketentuan_simulasi') ? 'bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-300 ring-1 ring-[#284c9a]/25' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                <span>Ajuan & Pendaftaran</span>
            </a>
            <a href="javascript:;"
               onclick="alert('Modul Pencairan Program Kategori 2 akan diaktifkan setelah pendaftaran selesai.')"
               class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-lg text-[11.5px] font-bold whitespace-nowrap text-slate-400 dark:text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-not-allowed">
                <i data-lucide="coins" class="w-3.5 h-3.5"></i>
                <span>Pencairan</span>
                <span class="px-1.5 py-0.2 rounded bg-slate-100 dark:bg-slate-800 text-[9.5px] font-semibold">Segera</span>
            </a>
            <a href="{{ route('programikatan2027kat2.ketentuan_simulasi') }}"
               class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-lg text-[11.5px] font-bold whitespace-nowrap transition {{ request()->routeIs('programikatan2027kat2.ketentuan_simulasi') ? 'bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-300 ring-1 ring-[#284c9a]/25' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                <i data-lucide="calculator" class="w-3.5 h-3.5"></i>
                <span>Ketentuan & Simulasi</span>
            </a>
        @else
            @can('programikatan2027.index')
                <a href="{{ route('programikatan2027.index') }}"
                   class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-lg text-[11.5px] font-bold whitespace-nowrap transition {{ request()->is(['programikatan2027', 'programikatan2027/*']) && !request()->routeIs('programikatan2027.ketentuan_simulasi') ? 'bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-300 ring-1 ring-[#284c9a]/25' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                    <span>Ajuan</span>
                </a>
            @endcan
            @can('pencairanprogramikatan2027.index')
                <a href="{{ route('pencairanprogramikatan2027.index') }}"
                   class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-lg text-[11.5px] font-bold whitespace-nowrap transition {{ request()->is(['pencairanprogramikatan2027', 'pencairanprogramikatan2027/*']) ? 'bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-300 ring-1 ring-[#284c9a]/25' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="coins" class="w-3.5 h-3.5"></i>
                    <span>Pencairan</span>
                </a>
            @endcan
            @can('programikatan2027.index')
                <a href="{{ route('programikatan2027.ketentuan_simulasi') }}"
                   class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-lg text-[11.5px] font-bold whitespace-nowrap transition {{ request()->routeIs('programikatan2027.ketentuan_simulasi') ? 'bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-300 ring-1 ring-[#284c9a]/25' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="calculator" class="w-3.5 h-3.5"></i>
                    <span>Ketentuan & Simulasi</span>
                </a>
            @endcan
        @endif
    </div>
</div>
