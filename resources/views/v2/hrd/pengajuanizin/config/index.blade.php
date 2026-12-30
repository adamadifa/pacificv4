@extends('layouts.app')
@section('titlepage', 'Config Approval Pengajuan Izin')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-[#284c9a] transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-slate-400">HRD</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('izinabsen.index') }}" class="text-slate-400 hover:text-[#284c9a] transition-colors">Pengajuan Izin</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-[#284c9a] dark:text-blue-400 font-bold">Config Approval</span>
    </div>
@endsection

@section('content')
<div class="space-y-4">
    <!-- Header Strip -->
    <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-3.5 sm:p-4 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center border border-blue-100 dark:border-blue-900 shrink-0">
                <i data-lucide="settings-2" class="w-4 h-4"></i>
            </div>
            <div>
                <h2 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">Config Approval Pengajuan Izin</h2>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Satu pengaturan terpusat untuk seluruh ajuan izin (Absen, Keluar, Pulang, Terlambat, Sakit, Cuti, Dinas, Koreksi).</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('izinabsen.index') }}" class="inline-flex items-center gap-1.5 h-[34px] px-3 rounded-lg bg-white dark:bg-slate-800 hover:bg-slate-50 border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali</span>
            </a>
            @can('pengajuanizin.config.create')
                <a href="{{ route('pengajuanizinconfig.create') }}" class="inline-flex items-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold transition">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Konfigurasi</span>
                </a>
            @endcan
        </div>
    </div>

    <!-- Config List -->
    <div class="space-y-2.5">
        @forelse ($config as $d)
            <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs hover:border-slate-300 dark:hover:border-slate-700 transition-all">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                    <div class="md:col-span-3 flex items-center gap-3 md:border-r md:border-slate-100 dark:md:border-slate-800 md:pr-3">
                        <div class="w-9 h-9 rounded-lg bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center border border-blue-100 dark:border-blue-900 shrink-0">
                            <i data-lucide="building" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400 truncate">
                                {{ $d->nama_cabang ?? 'SEMUA CABANG' }}
                            </div>
                            <div class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate mt-0.5">
                                {{ $d->nama_dept ?? 'SEMUA DEPARTEMEN' }}
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-3 grid grid-cols-2 gap-2 md:border-r md:border-slate-100 dark:md:border-slate-800 md:pr-3">
                        <div class="min-w-0">
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Kategori</span>
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ $d->kategori_jabatan ?? 'ALL' }}</span>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Jabatan</span>
                            <span class="block text-xs font-bold text-slate-700 dark:text-slate-200 truncate" title="{{ $d->nama_jabatan ?? 'ALL' }}">
                                {{ $d->nama_jabatan ?? 'ALL' }}
                            </span>
                        </div>
                    </div>

                    <div class="md:col-span-5">
                        <div class="flex items-center flex-wrap gap-1.5 p-2 rounded-lg bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-800">
                            <span class="text-[10px] font-bold uppercase text-slate-400 mr-1">Flow:</span>
                            @foreach ($d->roles as $idx => $role)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-[10px] font-bold text-[#284c9a] dark:text-blue-400 uppercase">
                                    <span class="w-3.5 h-3.5 rounded-full bg-[#284c9a] text-white text-[9px] inline-flex items-center justify-center">{{ $idx + 1 }}</span>
                                    {{ $role }}
                                </span>
                                @if (!$loop->last)
                                    <i data-lucide="arrow-right" class="w-3 h-3 text-slate-400"></i>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="md:col-span-1 flex items-center justify-end gap-1">
                        @can('pengajuanizin.config.edit')
                            <a href="{{ route('pengajuanizinconfig.edit', $d->id) }}" title="Edit"
                               class="w-7 h-7 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-600 inline-flex items-center justify-center transition">
                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                            </a>
                        @endcan
                        @can('pengajuanizin.config.delete')
                            <form action="{{ route('pengajuanizinconfig.destroy', $d->id) }}" method="POST" class="inline-flex m-0 p-0 deleteform">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus"
                                        class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center transition cursor-pointer delete-confirm">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-xl bg-white dark:bg-slate-900 border border-dashed border-slate-300 dark:border-slate-700 p-8 text-center">
                <i data-lucide="git-merge" class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
                <p class="text-xs font-bold text-slate-600 dark:text-slate-300">Belum ada konfigurasi approval izin.</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Tambahkan konfigurasi agar approval seluruh ajuan izin berjalan berjenjang sesuai layer role.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
