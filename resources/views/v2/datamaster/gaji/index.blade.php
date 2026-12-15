@extends('layouts.app')
@section('titlepage', 'Gaji Karyawan')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <span class="text-slate-400">Home</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-slate-400">Data Master</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Gaji</span>
    </div>
@endsection

@section('content')
<div class="space-y-3.5">

    <!-- PAGE TITLE BAR & ACTION -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <div>
            <h3 class="text-base font-black text-slate-900 dark:text-white leading-tight">Data Gaji Karyawan</h3>
            <p class="text-[11px] text-slate-400 mt-0.5">Kelola struktur gaji pokok dan rincian tunjangan karyawan per periode berlaku.</p>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            @can('gaji.import')
                <button type="button" id="btnHistoriImportGaji"
                    class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 text-slate-700 dark:text-slate-200 text-xs font-bold transition shadow-2xs cursor-pointer shrink-0">
                    <i data-lucide="history" class="w-3.5 h-3.5 text-[#284c9a]"></i>
                    <span>Histori Import</span>
                </button>
                <button type="button" id="btnImportGaji"
                    class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs cursor-pointer shrink-0">
                    <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i>
                    <span>Import Excel</span>
                </button>
            @endcan
            @can('gaji.create')
                <button type="button" id="btnCreateGaji"
                    class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-brand-600 hover:bg-brand-700 active:bg-brand-800 text-white text-xs font-bold transition shadow-xs cursor-pointer shrink-0">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Gaji</span>
                </button>
            @endcan
        </div>
    </div>

    <!-- FILTER SECTION (NO-LABEL, ICON PREFIX, H-[34PX], ROUNDED-LG) -->
    <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-3 shadow-2xs transition-colors duration-200">
        <form action="{{ route('gaji.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2">
            
            <!-- Cari Nama Karyawan -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="nama_karyawan" id="nama_karyawan_search" value="{{ request('nama_karyawan') }}"
                    class="w-full h-[34px] pl-8 pr-2.5 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition"
                    placeholder="Cari nama karyawan...">
            </div>

            <!-- Filter Cabang -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                </div>
                <select name="kode_cabang" id="kode_cabang_search"
                    class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition cursor-pointer appearance-none">
                    <option value="">Semua Cabang</option>
                    @foreach ($cabang as $c)
                        <option value="{{ $c->kode_cabang }}" {{ request('kode_cabang') == $c->kode_cabang ? 'selected' : '' }}>
                            {{ $c->nama_cabang }}
                        </option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                </div>
            </div>

            <!-- Filter Departemen -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="network" class="w-3.5 h-3.5"></i>
                </div>
                <select name="kode_dept" id="kode_dept_search"
                    class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition cursor-pointer appearance-none">
                    <option value="">Semua Dept</option>
                    @foreach ($departemen as $d)
                        <option value="{{ $d->kode_dept }}" {{ request('kode_dept') == $d->kode_dept ? 'selected' : '' }}>
                            {{ $d->nama_dept }}
                        </option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                </div>
            </div>

            <!-- Filter Group -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                </div>
                <select name="kode_group" id="kode_group_search"
                    class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition cursor-pointer appearance-none">
                    <option value="">Semua Group</option>
                    @foreach ($group as $g)
                        <option value="{{ $g->kode_group }}" {{ request('kode_group') == $g->kode_group ? 'selected' : '' }}>
                            {{ $g->nama_group }}
                        </option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex items-center gap-2">
                <button type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-1.5 h-[34px] px-4 rounded-lg bg-brand-600 hover:bg-brand-700 active:bg-brand-800 text-white text-xs font-bold transition shadow-xs cursor-pointer">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    <span>Cari</span>
                </button>

                @if (request('nama_karyawan') || request('kode_cabang') || request('kode_dept') || request('kode_group'))
                    <a href="{{ route('gaji.index') }}"
                        class="inline-flex items-center justify-center gap-1 h-[34px] px-3 rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/80 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 text-xs font-bold transition">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- MAIN DATA TABLE CARD WITH PACIFIC NAVY HEADER -->
    <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden transition-colors duration-200">
        
        <div class="overflow-x-auto scrollbar-thin">
            <table class="w-full text-xs text-left border-collapse font-sans whitespace-nowrap">
                <!-- Unified Header -->
                <thead>
                    <!-- Row 1: Title Strip -->
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="13" class="px-4 py-3 bg-[#284c9a] text-white border-0">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="wallet" class="w-4 h-4 text-blue-200"></i>
                                    <span class="text-xs font-bold uppercase tracking-wider text-white">Daftar Gaji Pokok & Tunjangan</span>
                                </div>
                                <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                    Total {{ method_exists($gaji, 'total') ? $gaji->total() : $gaji->count() }} Data
                                </span>
                            </div>
                        </th>
                    </tr>
                    <!-- Row 2: Sub-headers for Tunjangan -->
                    <tr class="bg-[#1e3a78] text-white text-[11px] border-none">
                        <th rowspan="2" class="py-2.5 px-3 text-center w-12 font-bold uppercase tracking-wider text-white/90 border-r border-white/10">NO</th>
                        <th rowspan="2" class="py-2.5 px-3 w-28 font-bold uppercase tracking-wider text-white/90 border-r border-white/10">KODE</th>
                        <th rowspan="2" class="py-2.5 px-3 w-28 font-bold uppercase tracking-wider text-white/90 border-r border-white/10">NIK</th>
                        <th rowspan="2" class="py-2.5 px-4 font-bold uppercase tracking-wider text-white/90 border-r border-white/10">NAMA KARYAWAN</th>
                        <th rowspan="2" class="py-2.5 px-3.5 text-right w-32 font-bold uppercase tracking-wider text-white/90 border-r border-white/10">GAJI POKOK</th>
                        <th colspan="6" class="py-1 px-3 text-center font-bold uppercase tracking-wider text-white/90 border-b border-r border-white/10">RINCIAN TUNJANGAN</th>
                        <th rowspan="2" class="py-2.5 px-3 text-center w-28 font-bold uppercase tracking-wider text-white/90 border-r border-white/10">BERLAKU</th>
                        <th rowspan="2" class="py-2.5 px-3 text-center w-20 font-bold uppercase tracking-wider text-white/90">AKSI</th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white text-[10px] border-none">
                        <th class="py-1.5 px-2.5 text-right w-24 font-semibold text-white/80 border-r border-white/10">JABATAN</th>
                        <th class="py-1.5 px-2.5 text-right w-24 font-semibold text-white/80 border-r border-white/10">MASA KERJA</th>
                        <th class="py-1.5 px-2.5 text-right w-24 font-semibold text-white/80 border-r border-white/10">TANG. JAWAB</th>
                        <th class="py-1.5 px-2.5 text-right w-24 font-semibold text-white/80 border-r border-white/10">MAKAN</th>
                        <th class="py-1.5 px-2.5 text-right w-24 font-semibold text-white/80 border-r border-white/10">ISTRI</th>
                        <th class="py-1.5 px-2.5 text-right w-24 font-semibold text-white/80 border-r border-white/10">SKILL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 bg-white dark:bg-slate-900">
                    @forelse ($gaji as $d)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/50 transition duration-100">
                            <!-- No -->
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-400 border-r border-slate-100 dark:border-slate-800/60 text-[11px]">
                                {{ $loop->iteration + $gaji->firstItem() - 1 }}
                            </td>
                            <!-- Kode -->
                            <td class="py-1.5 px-3 border-r border-slate-100 dark:border-slate-800/60">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-black font-mono-num bg-brand-50 dark:bg-brand-950/60 text-brand-700 dark:text-brand-300 border border-brand-200/60 dark:border-brand-800/60">
                                    {{ $d->kode_gaji }}
                                </span>
                            </td>
                            <!-- NIK -->
                            <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-600 dark:text-slate-300 border-r border-slate-100 dark:border-slate-800/60">
                                {{ $d->nik }}
                            </td>
                            <!-- Nama Karyawan -->
                            <td class="py-1.5 px-4 font-semibold text-slate-800 dark:text-slate-100 border-r border-slate-100 dark:border-slate-800/60">
                                <div class="flex items-center gap-2">
                                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></div>
                                    <span>{{ textCamelCase($d->nama_karyawan) }}</span>
                                </div>
                            </td>
                            <!-- Gaji Pokok -->
                            <td class="py-1.5 px-3.5 text-right font-bold text-slate-900 dark:text-white font-mono-num border-r border-slate-100 dark:border-slate-800/60">
                                {{ formatRupiah($d->gaji_pokok) }}
                            </td>
                            <!-- Tunj. Jabatan -->
                            <td class="py-1.5 px-2.5 text-right font-mono-num text-slate-600 dark:text-slate-400 border-r border-slate-100 dark:border-slate-800/60">
                                {{ !empty($d->t_jabatan) ? formatRupiah($d->t_jabatan) : '-' }}
                            </td>
                            <!-- Tunj. Masa Kerja -->
                            <td class="py-1.5 px-2.5 text-right font-mono-num text-slate-600 dark:text-slate-400 border-r border-slate-100 dark:border-slate-800/60">
                                {{ !empty($d->t_masakerja) ? formatRupiah($d->t_masakerja) : '-' }}
                            </td>
                            <!-- Tunj. Tanggung Jawab -->
                            <td class="py-1.5 px-2.5 text-right font-mono-num text-slate-600 dark:text-slate-400 border-r border-slate-100 dark:border-slate-800/60">
                                {{ !empty($d->t_tanggungjawab) ? formatRupiah($d->t_tanggungjawab) : '-' }}
                            </td>
                            <!-- Tunj. Makan -->
                            <td class="py-1.5 px-2.5 text-right font-mono-num text-slate-600 dark:text-slate-400 border-r border-slate-100 dark:border-slate-800/60">
                                {{ !empty($d->t_makan) ? formatRupiah($d->t_makan) : '-' }}
                            </td>
                            <!-- Tunj. Istri -->
                            <td class="py-1.5 px-2.5 text-right font-mono-num text-slate-600 dark:text-slate-400 border-r border-slate-100 dark:border-slate-800/60">
                                {{ !empty($d->t_istri) ? formatRupiah($d->t_istri) : '-' }}
                            </td>
                            <!-- Tunj. Skill -->
                            <td class="py-1.5 px-2.5 text-right font-mono-num text-slate-600 dark:text-slate-400 border-r border-slate-100 dark:border-slate-800/60">
                                {{ !empty($d->t_skill) ? formatRupiah($d->t_skill) : '-' }}
                            </td>
                            <!-- Berlaku -->
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-600 dark:text-slate-400 border-r border-slate-100 dark:border-slate-800/60">
                                {{ date('d-m-Y', strtotime($d->tanggal_berlaku)) }}
                            </td>
                            <!-- Aksi -->
                            <td class="py-1.5 px-3 text-center">
                                @if ($d->kode_gaji == $d->kode_lastgaji)
                                    <div class="flex items-center justify-center gap-1">
                                        @can('gaji.edit')
                                            <button type="button" 
                                                class="editGaji inline-flex items-center justify-center w-6 h-6 rounded-md bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 hover:bg-amber-500 hover:text-white transition shadow-2xs cursor-pointer"
                                                kode_gaji="{{ Crypt::encrypt($d->kode_gaji) }}"
                                                title="Edit Gaji">
                                                <i data-lucide="edit-3" class="w-3 h-3"></i>
                                            </button>
                                        @endcan

                                        @can('gaji.delete')
                                            <form method="POST" action="{{ route('gaji.delete', Crypt::encrypt($d->kode_gaji)) }}" class="inline-flex m-0 p-0 deleteform">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                    class="delete-confirm inline-flex items-center justify-center w-6 h-6 rounded-md bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 hover:bg-rose-500 hover:text-white transition shadow-2xs cursor-pointer"
                                                    title="Hapus Gaji">
                                                    <i data-lucide="trash-2" class="w-3 h-3"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13" class="py-8 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center gap-1.5">
                                    <i data-lucide="wallet" class="w-8 h-8 text-slate-300 dark:text-slate-600 stroke-[1.5]"></i>
                                    <span class="text-xs font-semibold">Belum ada data gaji</span>
                                    <span class="text-[10px] text-slate-400">Silakan tambahkan data gaji baru atau gunakan filter lain.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($gaji->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $gaji->links('v2.components.pagination') }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Container -->
<div id="modalGaji" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="relative w-full max-w-xl bg-white dark:bg-slate-900 rounded-xl shadow-2xl border border-slate-200 dark:border-slate-800 overflow-hidden transform transition-all duration-200 my-8">
        <!-- Modal Header -->
        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-brand-50 dark:bg-brand-950/60 text-brand-600 dark:text-brand-400 flex items-center justify-center">
                    <i data-lucide="wallet" class="w-4 h-4"></i>
                </div>
                <h4 id="modalTitleGaji" class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider">
                    Form Gaji Karyawan
                </h4>
            </div>
            <button type="button" class="btn-close-modal text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 p-1 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <!-- Modal Body Content -->
        <div id="modalBodyGaji" class="p-4 max-h-[80vh] overflow-y-auto scrollbar-thin">
            <!-- Loaded via AJAX -->
        </div>
    </div>
</div>

<!-- Modal Import Excel & Perbandingan Data Gaji -->
<div id="modalImportGaji" class="fixed inset-0 hidden bg-slate-900/60 backdrop-blur-xs items-center justify-center p-3 sm:p-4" style="z-index: 9990;">
    <div style="max-width: 92vw; max-height: 92vh;"
        class="relative w-full flex flex-col bg-white dark:bg-slate-900 rounded-xl shadow-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
        <!-- Header -->
        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 shrink-0">
            <div class="flex items-center gap-2">
                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i>
                <h4 class="text-sm font-bold text-slate-800 dark:text-slate-100">Import Data Gaji via Excel</h4>
            </div>
            <button type="button" class="btnCloseImportGaji w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <!-- Body -->
        <div class="flex-1 overflow-y-auto p-4 space-y-3.5">
            <!-- Step 1: Download Template & Upload File -->
            <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-900/40 p-3.5 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2.5 border-b border-slate-200/80 dark:border-slate-800">
                    <div class="text-xs text-slate-600 dark:text-slate-300">
                        <p class="font-bold text-slate-800 dark:text-slate-100">1. Download Template & Isi Nominal Gaji</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Template otomatis berisi daftar karyawan aktif. Baris yang nominalnya masih 0 semua akan otomatis dilewati.</p>
                    </div>
                    <a href="{{ route('gaji.import.template') }}"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold transition shadow-xs shrink-0">
                        <i data-lucide="download" class="w-3.5 h-3.5"></i>
                        <span>Download Template (Karyawan Aktif)</span>
                    </a>
                </div>

                <form id="formPreviewImportGaji" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                    @csrf
                    <div class="flex-1 relative">
                        <input type="file" name="file" id="importGajiFile" accept=".xlsx,.xls,.csv"
                            class="w-full h-[36px] px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 file:mr-3 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer">
                    </div>
                    <button type="submit" id="btnPreviewImportGaji"
                        class="inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs cursor-pointer shrink-0">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        <span>Preview &amp; Bandingkan Data</span>
                    </button>
                </form>
            </div>

            <!-- Step 2: Hasil Preview & Perbandingan -->
            <div id="importPreviewSection" class="hidden space-y-3">
                <!-- Summary Strip -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
                    <div class="rounded-lg border border-slate-200 dark:border-slate-800 p-2.5 bg-white dark:bg-slate-900">
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Total Terbaca</span>
                        <span id="impSumTotal" class="text-base font-black font-mono-num text-slate-800 dark:text-white">0</span>
                    </div>
                    <div class="rounded-lg border border-emerald-200 dark:border-emerald-800/70 p-2.5 bg-emerald-50/50 dark:bg-emerald-950/20">
                        <span class="text-[10px] font-bold uppercase text-emerald-600 block">Data Baru</span>
                        <span id="impSumNew" class="text-base font-black font-mono-num text-emerald-700 dark:text-emerald-400">0</span>
                    </div>
                    <div class="rounded-lg border border-amber-200 dark:border-amber-800/70 p-2.5 bg-amber-50/60 dark:bg-amber-950/20">
                        <span class="text-[10px] font-bold uppercase text-amber-600 block">Sudah Ada (Duplikat)</span>
                        <span id="impSumDup" class="text-base font-black font-mono-num text-amber-700 dark:text-amber-400">0</span>
                    </div>
                    <div class="rounded-lg border border-rose-200 dark:border-rose-800/70 p-2.5 bg-rose-50/50 dark:bg-rose-950/20">
                        <span class="text-[10px] font-bold uppercase text-rose-600 block">Error / Ditolak</span>
                        <span id="impSumErr" class="text-base font-black font-mono-num text-rose-700 dark:text-rose-400">0</span>
                    </div>
                </div>

                <!-- Notif & Persetujuan Duplikat -->
                <div id="importDuplicateAlert" class="hidden rounded-lg border border-amber-300 dark:border-amber-700 bg-amber-50 dark:bg-amber-950/40 p-3 text-xs text-amber-900 dark:text-amber-200 space-y-2">
                    <div class="flex items-start gap-2">
                        <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
                        <div>
                            <p class="font-bold">Ditemukan data gaji dengan NIK &amp; Tanggal Berlaku yang sudah ada di sistem!</p>
                            <p class="text-[11px] opacity-85">Silakan cek perbandingan data lama vs data baru di tabel bawah, lalu pilih tindakan persetujuan:</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-4 pl-6 pt-1">
                        <label class="inline-flex items-center gap-1.5 cursor-pointer font-bold">
                            <input type="radio" name="duplicate_action" value="update" checked class="accent-[#284c9a]">
                            <span>Update / Timpa Data Lama</span>
                        </label>
                        <label class="inline-flex items-center gap-1.5 cursor-pointer font-bold">
                            <input type="radio" name="duplicate_action" value="skip" class="accent-[#284c9a]">
                            <span>Skip (Lewati Data Duplikat)</span>
                        </label>
                        <label class="inline-flex items-center gap-1.5 cursor-pointer font-bold">
                            <input type="radio" name="duplicate_action" value="insert" class="accent-[#284c9a]">
                            <span>Tetap Tambah Sebagai Data Baru</span>
                        </label>
                    </div>
                </div>

                <!-- Tabel Perbandingan -->
                <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">
                    <div class="overflow-x-auto max-h-[340px] overflow-y-auto">
                        <table class="w-full text-left text-xs whitespace-nowrap border-collapse">
                            <thead class="sticky top-0 z-10">
                                <tr class="bg-[#284c9a] text-white">
                                    <th colspan="12" class="px-3.5 py-2 text-xs font-bold uppercase tracking-wider">
                                        Perbandingan Data Import vs Data Eksisting
                                    </th>
                                </tr>
                                <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                                    <th class="py-2 px-3">Baris</th>
                                    <th class="py-2 px-3">Status</th>
                                    <th class="py-2 px-3">NIK</th>
                                    <th class="py-2 px-3">Nama Karyawan</th>
                                    <th class="py-2 px-3">Tgl Berlaku</th>
                                    <th class="py-2 px-3 text-right">Gaji Pokok</th>
                                    <th class="py-2 px-3 text-right">T. Jabatan</th>
                                    <th class="py-2 px-3 text-right">T. Masa Kerja</th>
                                    <th class="py-2 px-3 text-right">T. Tanggung Jawab</th>
                                    <th class="py-2 px-3 text-right">T. Makan</th>
                                    <th class="py-2 px-3 text-right">T. Istri</th>
                                    <th class="py-2 px-3 text-right">T. Skill</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyImportPreview" class="divide-y divide-slate-100 dark:divide-slate-800"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Tombol Persetujuan & Eksekusi -->
                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" class="btnCloseImportGaji h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-bold hover:bg-slate-50 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="button" id="btnConfirmImportGaji"
                        class="inline-flex items-center justify-center gap-1.5 h-[36px] px-5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold transition shadow-xs cursor-pointer">
                        <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
                        <span>Ya, Setujui &amp; Proses Import</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Histori Batch Import Gaji -->
<div id="modalHistoriImportGaji" class="fixed inset-0 hidden bg-slate-900/60 backdrop-blur-xs items-center justify-center p-3 sm:p-4" style="z-index: 9990;">
    <div style="max-width: 90vw; max-height: 88vh;"
        class="relative w-full max-w-4xl flex flex-col bg-white dark:bg-slate-900 rounded-xl shadow-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 shrink-0">
            <div class="flex items-center gap-2">
                <i data-lucide="history" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h4 class="text-sm font-bold text-slate-800 dark:text-slate-100">Histori Batch Import Gaji</h4>
            </div>
            <button type="button" class="btnCloseHistoriImportGaji w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-4">
            <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs whitespace-nowrap border-collapse">
                        <thead>
                            <tr class="bg-[#284c9a] text-white">
                                <th colspan="9" class="px-3.5 py-2 text-xs font-bold uppercase tracking-wider">
                                    Riwayat Batch Import (30 Terakhir)
                                </th>
                            </tr>
                            <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                                <th class="py-2 px-3">Kode Batch</th>
                                <th class="py-2 px-3">Waktu Import</th>
                                <th class="py-2 px-3">User</th>
                                <th class="py-2 px-3">Mode Duplikat</th>
                                <th class="py-2 px-3 text-center">Baru</th>
                                <th class="py-2 px-3 text-center">Update</th>
                                <th class="py-2 px-3 text-center">Skip</th>
                                <th class="py-2 px-3 text-center">Status</th>
                                <th class="py-2 px-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyHistoriBatch" class="divide-y divide-slate-100 dark:divide-slate-800"></tbody>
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
        const $modal = $("#modalGaji");
        const $modalTitle = $("#modalTitleGaji");
        const $modalBody = $("#modalBodyGaji");

        function openModal(title) {
            $modalTitle.text(title);
            $modalBody.html(`
                <div class="py-12 flex flex-col items-center justify-center gap-2">
                    <svg class="animate-spin h-6 w-6 text-brand-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="text-xs text-slate-400">Memuat formulir gaji...</span>
                </div>
            `);
            $modal.removeClass("hidden").addClass("flex");
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }

        function closeModal() {
            $modal.addClass("hidden").removeClass("flex");
            $modalBody.empty();
        }

        // Close on button click (Static Backdrop)
        $modal.on("click", ".btn-close-modal", closeModal);

        // Trigger Create
        $("#btnCreateGaji").on("click", function(e) {
            e.preventDefault();
            openModal("Tambah Gaji Karyawan");
            $modalBody.load("{{ route('gaji.create') }}", function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });

        // Trigger Edit
        $(document).on("click", ".editGaji", function(e) {
            e.preventDefault();
            const kode = $(this).attr("kode_gaji");
            openModal("Edit Gaji Karyawan");
            $modalBody.load(`/gaji/${kode}/edit`, function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });

        // ================= IMPORT EXCEL GAJI =================
        let previewRowsData = [];

        function fmtRp(val) {
            return new Intl.NumberFormat('id-ID').format(parseInt(val || 0, 10));
        }

        function fmtDiffCell(oldVal, newVal, isDup) {
            if (!isDup || oldVal === null || oldVal === undefined) {
                return `<span class="font-mono-num font-semibold">${fmtRp(newVal)}</span>`;
            }
            if (parseInt(oldVal, 10) === parseInt(newVal, 10)) {
                return `<span class="font-mono-num text-slate-500">${fmtRp(newVal)}</span>`;
            }
            return `
                <span class="font-mono-num text-[10px] text-slate-400 line-through block">${fmtRp(oldVal)}</span>
                <span class="font-mono-num font-black text-amber-700 dark:text-amber-300">${fmtRp(newVal)}</span>
            `;
        }

        $("#btnImportGaji").on("click", function() {
            $("#formPreviewImportGaji")[0].reset();
            $("#importPreviewSection").addClass("hidden");
            $("#tbodyImportPreview").empty();
            previewRowsData = [];
            $("#modalImportGaji").removeClass("hidden").addClass("flex");
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });

        $(".btnCloseImportGaji").on("click", function() {
            $("#modalImportGaji").addClass("hidden").removeClass("flex");
        });

        $("#formPreviewImportGaji").on("submit", function(e) {
            e.preventDefault();
            const fileInput = $("#importGajiFile")[0];
            if (!fileInput.files || !fileInput.files.length) {
                if (typeof window.showToast === 'function') window.showToast('warning', 'Pilih file Excel terlebih dahulu.');
                else alert('Pilih file Excel terlebih dahulu.');
                return;
            }

            const $btn = $("#btnPreviewImportGaji");
            const origHtml = $btn.html();
            $btn.prop("disabled", true).addClass("opacity-75 cursor-not-allowed").html('<span>Memproses...</span>');

            const fd = new FormData(this);
            $.ajax({
                url: "{{ route('gaji.import.preview') }}",
                type: "POST",
                data: fd,
                processData: false,
                contentType: false,
                success: function(res) {
                    const sum = res.summary || {};
                    previewRowsData = res.rows || [];

                    $("#impSumTotal").text(sum.total || 0);
                    $("#impSumNew").text(sum.new || 0);
                    $("#impSumDup").text(sum.duplicate || 0);
                    $("#impSumErr").text(sum.error || 0);

                    if ((sum.duplicate || 0) > 0) {
                        $("#importDuplicateAlert").removeClass("hidden");
                    } else {
                        $("#importDuplicateAlert").addClass("hidden");
                    }

                    let html = '';
                    previewRowsData.forEach(r => {
                        const isDup = r.status === 'duplicate';
                        const isErr = r.status === 'error';
                        let badge = '';
                        if (r.status === 'new') {
                            badge = `<span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700">BARU</span>`;
                        } else if (isDup) {
                            badge = `<span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800" title="Kode Gaji Lama: ${r.old?.kode_gaji || ''}">SUDAH ADA</span>`;
                        } else {
                            badge = `<span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-700" title="${r.error_message || ''}">ERROR</span>`;
                        }

                        html += `
                            <tr class="${isErr ? 'bg-rose-50/40' : (isDup ? 'bg-amber-50/40' : 'hover:bg-slate-50/70')}">
                                <td class="py-1.5 px-3 font-mono-num text-slate-500">${r.row_number}</td>
                                <td class="py-1.5 px-3">${badge}${isErr && r.error_message ? `<span class="block text-[10px] text-rose-600 mt-0.5">${r.error_message}</span>` : ''}</td>
                                <td class="py-1.5 px-3 font-mono-num font-bold">${r.nik}</td>
                                <td class="py-1.5 px-3 font-semibold">${r.nama_karyawan}</td>
                                <td class="py-1.5 px-3 font-mono-num">${r.tanggal_berlaku || '-'}</td>
                                <td class="py-1.5 px-3 text-right">${fmtDiffCell(r.old?.gaji_pokok, r.gaji_pokok, isDup)}</td>
                                <td class="py-1.5 px-3 text-right">${fmtDiffCell(r.old?.t_jabatan, r.t_jabatan, isDup)}</td>
                                <td class="py-1.5 px-3 text-right">${fmtDiffCell(r.old?.t_masakerja, r.t_masakerja, isDup)}</td>
                                <td class="py-1.5 px-3 text-right">${fmtDiffCell(r.old?.t_tanggungjawab, r.t_tanggungjawab, isDup)}</td>
                                <td class="py-1.5 px-3 text-right">${fmtDiffCell(r.old?.t_makan, r.t_makan, isDup)}</td>
                                <td class="py-1.5 px-3 text-right">${fmtDiffCell(r.old?.t_istri, r.t_istri, isDup)}</td>
                                <td class="py-1.5 px-3 text-right">${fmtDiffCell(r.old?.t_skill, r.t_skill, isDup)}</td>
                            </tr>
                        `;
                    });

                    $("#tbodyImportPreview").html(html);
                    $("#importPreviewSection").removeClass("hidden");
                    $("#btnConfirmImportGaji").prop("disabled", ((sum.new || 0) + (sum.duplicate || 0)) === 0);
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON?.message || 'Gagal membaca file Excel.';
                    if (typeof window.showToast === 'function') window.showToast('error', msg);
                    else alert(msg);
                },
                complete: function() {
                    $btn.prop("disabled", false).removeClass("opacity-75 cursor-not-allowed").html(origHtml);
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                }
            });
        });

        $("#btnConfirmImportGaji").on("click", function() {
            const validRows = previewRowsData.filter(r => r.status !== 'error');
            if (!validRows.length) return;

            const duplicateAction = $('input[name="duplicate_action"]:checked').val() || 'update';
            const $btn = $(this);
            const origHtml = $btn.html();
            $btn.prop("disabled", true).addClass("opacity-75 cursor-not-allowed").html('<span>Menyimpan...</span>');

            $.ajax({
                url: "{{ route('gaji.import.process') }}",
                type: "POST",
                contentType: "application/json",
                data: JSON.stringify({
                    _token: "{{ csrf_token() }}",
                    duplicate_action: duplicateAction,
                    rows: validRows
                }),
                success: function(res) {
                    $("#modalImportGaji").addClass("hidden").removeClass("flex");
                    if (typeof window.showToast === 'function') {
                        window.showToast('success', res.message);
                    } else if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message });
                    }
                    setTimeout(() => window.location.reload(), 900);
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON?.message || 'Gagal memproses import data.';
                    if (typeof window.showToast === 'function') window.showToast('error', msg);
                    else alert(msg);
                    $btn.prop("disabled", false).removeClass("opacity-75 cursor-not-allowed").html(origHtml);
                }
            });
        });

        // ================= HISTORI BATCH IMPORT & CANCEL =================
        const canCancelBatch = @json(auth()->user()->can('gaji.import'));

        function loadImportBatches() {
            $("#tbodyHistoriBatch").html(`
                <tr>
                    <td colspan="9" class="py-6 text-center text-slate-400 text-xs">Memuat histori batch import...</td>
                </tr>
            `);
            $.get("{{ route('gaji.import.batches') }}", function(res) {
                const batches = res.batches || [];
                if (!batches.length) {
                    $("#tbodyHistoriBatch").html(`
                        <tr>
                            <td colspan="9" class="py-8 text-center text-slate-400 text-xs">Belum ada histori batch import gaji.</td>
                        </tr>
                    `);
                    return;
                }

                let html = '';
                batches.forEach(b => {
                    const isCancelled = b.status === 'cancelled';
                    const statusBadge = isCancelled
                        ? `<span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-700" title="Dibatalkan oleh ${b.cancelled_by_name || '-'} (${b.cancelled_at_fmt || '-'})">DIBATALKAN</span>`
                        : `<span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700">AKTIF</span>`;

                    let actionHtml = '-';
                    if (!isCancelled && canCancelBatch) {
                        actionHtml = `
                            <button type="button" class="btnCancelBatch inline-flex items-center gap-1 h-6 px-2 rounded-md bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-[11px] font-bold transition cursor-pointer"
                                data-id="${b.id}" data-kode="${b.kode_batch}" title="Batalkan & Rollback Batch Ini">
                                <i data-lucide="rotate-ccw" class="w-3 h-3"></i>
                                <span>Cancel</span>
                            </button>
                        `;
                    }

                    html += `
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">${b.kode_batch}</td>
                            <td class="py-1.5 px-3 font-mono-num text-slate-600 dark:text-slate-300">${b.created_at_fmt}</td>
                            <td class="py-1.5 px-3 font-semibold">${b.user_name || '-'}</td>
                            <td class="py-1.5 px-3 uppercase text-[11px] font-semibold text-slate-500">${b.duplicate_action}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num font-bold text-emerald-600">${b.total_inserted}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num font-bold text-amber-600">${b.total_updated}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-500">${b.total_skipped}</td>
                            <td class="py-1.5 px-3 text-center">${statusBadge}</td>
                            <td class="py-1.5 px-3 text-center">${actionHtml}</td>
                        </tr>
                    `;
                });
                $("#tbodyHistoriBatch").html(html);
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        }

        $("#btnHistoriImportGaji").on("click", function() {
            $("#modalHistoriImportGaji").removeClass("hidden").addClass("flex");
            loadImportBatches();
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });

        $(".btnCloseHistoriImportGaji").on("click", function() {
            $("#modalHistoriImportGaji").addClass("hidden").removeClass("flex");
        });

        $(document).on("click", ".btnCancelBatch", function() {
            const batchId = $(this).data("id");
            const kodeBatch = $(this).data("kode");

            const doCancel = () => {
                $.ajax({
                    url: `/gaji/import/batches/${batchId}/cancel`,
                    type: "POST",
                    data: { _token: "{{ csrf_token() }}" },
                    success: function(res) {
                        if (typeof window.showToast === 'function') {
                            window.showToast('success', res.message);
                        } else if (typeof Swal !== 'undefined') {
                            Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message });
                        }
                        setTimeout(() => window.location.reload(), 900);
                    },
                    error: function(xhr) {
                        const msg = xhr.responseJSON?.message || 'Gagal membatalkan batch.';
                        if (typeof window.showToast === 'function') window.showToast('error', msg);
                        else alert(msg);
                    }
                });
            };

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: `Cancel Batch ${kodeBatch}?`,
                    text: 'Seluruh data baru pada batch ini akan dihapus dan data yang sempat ter-update akan dikembalikan ke nilai sebelumnya.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Rollback Batch',
                    cancelButtonText: 'Batal',
                    buttonsStyling: false,
                    customClass: {
                        popup: 'v2-delete-modal',
                        confirmButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs cursor-pointer',
                        cancelButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-bold hover:bg-slate-50 transition cursor-pointer ml-2'
                    }
                }).then((res) => {
                    if (res.isConfirmed) doCancel();
                });
            } else if (confirm(`Cancel Batch ${kodeBatch}?`)) {
                doCancel();
            }
        });
    });
</script>
@endpush