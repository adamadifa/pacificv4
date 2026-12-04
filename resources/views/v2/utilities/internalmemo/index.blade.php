@extends('layouts.app')
@section('titlepage', 'Internal Memo')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-slate-400">Utilities</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Internal Memo</span>
    </div>
@endsection

@section('content')
@php
    $chatCount = DB::table('internal_memo_chat')
        ->select('internal_memo_id', DB::raw('COUNT(*) as total'))
        ->groupBy('internal_memo_id')
        ->pluck('total', 'internal_memo_id');
    $superUser = ['74', '1', '29'];
    $isSuperUser = in_array(Auth::user()->id, $superUser);
    $totalMemos = method_exists($internalMemos, 'total') ? $internalMemos->total() : $internalMemos->count();
@endphp

<div class="space-y-4">
    <!-- Header & Filter Card (No-Label V2) -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 pb-2.5 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-[#284c9a]/10 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center shrink-0">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                </div>
                <div>
                    <h1 class="text-sm font-bold text-slate-800 dark:text-slate-100">Internal Memo</h1>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Kelola, pantau distribusi, dan konfirmasi pemahaman internal memo.</p>
                </div>
            </div>

            @if ($isSuperUser)
                <button type="button" id="btnCreate"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer shrink-0">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Internal Memo</span>
                </button>
            @endif
        </div>

        <form method="GET" action="{{ route('internalmemo.index') }}" autocomplete="off">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                <div class="lg:col-span-2 relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="hash" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="text" name="no_im_search" value="{{ request('no_im_search') }}" placeholder="Cari No. IM..."
                           class="w-full h-[34px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                </div>

                <div class="lg:col-span-3 relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="text" name="judul_search" value="{{ request('judul_search') }}" placeholder="Cari Judul Memo..."
                           class="w-full h-[34px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                </div>

                <div class="lg:col-span-2 relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="toggle-left" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="status"
                            class="w-full h-[34px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Tidak Berlaku</option>
                    </select>
                </div>

                <div class="lg:col-span-2 relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="dibaca"
                            class="w-full h-[34px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                        <option value="">Status Baca</option>
                        <option value="sudah" {{ request('dibaca') == 'sudah' ? 'selected' : '' }}>Sudah Dibaca</option>
                        <option value="belum" {{ request('dibaca') == 'belum' ? 'selected' : '' }}>Belum Dibaca</option>
                    </select>
                </div>

                <div class="lg:col-span-2 relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="dept"
                            class="w-full h-[34px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                        <option value="">Semua Departemen</option>
                        @foreach ($deptList as $dept)
                            <option value="{{ $dept->kode_dept }}" {{ request('dept') == $dept->kode_dept ? 'selected' : '' }}>
                                {{ $dept->nama_dept }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-1 flex items-center gap-1.5">
                    <button type="submit" title="Cari"
                            class="flex-1 inline-flex items-center justify-center h-[34px] px-2.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    </button>
                    <a href="{{ route('internalmemo.index') }}" title="Reset Filter"
                       class="inline-flex items-center justify-center h-[34px] w-[34px] rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition shrink-0">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- DATA TABLE SECTION (STANDARD V2 PACIFIC NAVY, ~36PX ROW) -->
    <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse whitespace-nowrap">
                <thead>
                    <!-- Row 1: Table Title Strip -->
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="9" class="px-3.5 py-2 font-bold uppercase tracking-wider text-xs border-none">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="file-text" class="w-4 h-4 text-blue-200"></i>
                                    <span>Daftar Internal Memo</span>
                                </div>
                                <span class="text-[11px] font-normal font-mono-num text-white/75">
                                    Total: {{ number_format($totalMemos, 0, ',', '.') }} Memo
                                </span>
                            </div>
                        </th>
                    </tr>
                    <!-- Row 2: Column Headers -->
                    <tr class="bg-[#1e3a78] text-white text-[11px]">
                        <th class="py-2 px-3 text-center font-bold uppercase tracking-wider text-white/90 w-10">#</th>
                        <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 w-36">NO. IM</th>
                        <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 min-w-[240px]">JUDUL MEMO</th>
                        <th class="py-2 px-3 text-center font-bold uppercase tracking-wider text-white/90 w-28">TGL UPLOAD</th>
                        <th class="py-2 px-3 text-center font-bold uppercase tracking-wider text-white/90 w-28">PEMAHAMAN</th>
                        <th class="py-2 px-3 text-center font-bold uppercase tracking-wider text-white/90 w-20">DIRILIS</th>
                        <th class="py-2 px-3 text-center font-bold uppercase tracking-wider text-white/90 w-24">DIBACA</th>
                        <th class="py-2 px-3 text-center font-bold uppercase tracking-wider text-white/90 w-24">STATUS</th>
                        <th class="py-2 px-3 text-center font-bold uppercase tracking-wider text-white/90 sticky right-0 z-20 bg-[#1e3a78] shadow-[-1px_0_0_0_rgba(255,255,255,0.1)] w-36">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 bg-white dark:bg-slate-900">
                    @forelse ($internalMemos as $row)
                        @php
                            $isExpired = !empty($row->berlaku_sampai) && $row->berlaku_sampai < date('Y-m-d');
                            $isAktif = $row->status === 'aktif' && !$isExpired;
                            $rowNumber = method_exists($internalMemos, 'firstItem') && $internalMemos->firstItem()
                                ? $internalMemos->firstItem() + $loop->index
                                : $loop->iteration;
                        @endphp
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition">
                            <td class="py-1.5 px-3 text-center text-slate-400 font-mono-num text-[11px]">
                                {{ $rowNumber }}
                            </td>
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">
                                {{ $row->no_im }}
                            </td>
                            <td class="py-1.5 px-3 font-semibold text-slate-800 dark:text-slate-200 max-w-[300px] truncate" title="{{ $row->judul }}">
                                {{ $row->judul }}
                            </td>
                            <td class="py-1.5 px-3 text-center text-slate-600 dark:text-slate-400 font-mono-num text-[11px]">
                                {{ formatIndo($row->tanggal_im) }}
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                @if (isset($acks[$row->id]) && $acks[$row->id] === 'paham')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900">
                                        <i data-lucide="check" class="w-3 h-3"></i>
                                        Paham
                                    </span>
                                @else
                                    <button type="button" class="btnAckMemo inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 hover:bg-blue-100 text-[#284c9a] dark:bg-blue-950/50 dark:hover:bg-blue-900/50 dark:text-blue-300 border border-blue-200 dark:border-blue-800 transition cursor-pointer"
                                            data-id="{{ $row->id }}" data-judul="{{ $row->judul }}" title="Konfirmasi Pemahaman">
                                        <i data-lucide="list-checks" class="w-3 h-3"></i>
                                        Konfirmasi
                                    </button>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                                    {{ $row->kode_dept ?: '-' }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3 text-center" id="dibaca-{{ $row->id }}">
                                @if ($row->dibaca_pada)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900">
                                        <i data-lucide="eye" class="w-3 h-3"></i>
                                        Sudah
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-400 border border-amber-200 dark:border-amber-900">
                                        <i data-lucide="eye-off" class="w-3 h-3"></i>
                                        Belum
                                    </span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                @if ($isAktif)
                                    <button type="button"
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900 {{ $isSuperUser ? 'btnToggleStatus hover:bg-emerald-100 cursor-pointer' : 'cursor-default' }}"
                                            data-id="{{ $row->id }}" data-status="nonaktif"
                                            title="{{ $isSuperUser ? 'Klik untuk Nonaktifkan' : 'Status Aktif' }}">
                                        <i data-lucide="thumbs-up" class="w-3 h-3"></i>
                                        Aktif
                                    </button>
                                @else
                                    <button type="button"
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-400 border border-rose-200 dark:border-rose-900 {{ $isSuperUser ? 'btnToggleStatus hover:bg-rose-100 cursor-pointer' : 'cursor-default' }}"
                                            data-id="{{ $row->id }}" data-status="aktif"
                                            title="{{ $isSuperUser ? 'Klik untuk Aktifkan' : ($isExpired ? 'Expired' : 'Nonaktif') }}">
                                        <i data-lucide="thumbs-down" class="w-3 h-3"></i>
                                        {{ $isExpired ? 'Expired' : 'Nonaktif' }}
                                    </button>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-center sticky right-0 z-10 bg-white dark:bg-slate-900 shadow-[-1px_0_0_0_rgba(226,232,240,0.8)] dark:shadow-[-1px_0_0_0_rgba(30,41,59,0.8)]">
                                <div class="flex items-center justify-center gap-1">
                                    @if ($row->file_im)
                                        <a href="{{ Storage::url('internal_memo/' . $row->file_im) }}" target="_blank"
                                           class="w-6 h-6 rounded-md bg-sky-50 hover:bg-sky-100 text-sky-600 dark:bg-sky-950/50 dark:hover:bg-sky-900/50 dark:text-sky-400 inline-flex items-center justify-center transition"
                                           title="Lihat Lampiran PDF">
                                            <i data-lucide="paperclip" class="w-3 h-3"></i>
                                        </a>
                                    @endif

                                    <button type="button"
                                            class="btnShow w-6 h-6 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-600 dark:bg-emerald-950/50 dark:hover:bg-emerald-900/50 dark:text-emerald-400 inline-flex items-center justify-center transition cursor-pointer"
                                            data-id="{{ $row->id }}" title="Lihat Detail Memo">
                                        <i data-lucide="eye" class="w-3 h-3"></i>
                                    </button>

                                    <div class="relative inline-flex">
                                        <button type="button"
                                                class="btnDiskusi w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 dark:bg-amber-950/50 dark:hover:bg-amber-900/50 dark:text-amber-400 inline-flex items-center justify-center transition cursor-pointer"
                                                data-id="{{ $row->id }}" title="Diskusi Internal Memo">
                                            <i data-lucide="message-circle" class="w-3 h-3"></i>
                                        </button>
                                        @if (($chatCount[$row->id] ?? 0) > 0)
                                            <span class="absolute -top-1.5 -right-1.5 min-w-[14px] h-[14px] px-1 rounded-full bg-rose-600 text-white text-[9px] font-bold font-mono-num flex items-center justify-center leading-none pointer-events-none">
                                                {{ $chatCount[$row->id] }}
                                            </span>
                                        @endif
                                    </div>

                                    @if ($isSuperUser)
                                        <button type="button"
                                                class="btnEdit w-6 h-6 rounded-md bg-blue-50 hover:bg-blue-100 text-[#284c9a] dark:bg-blue-950/50 dark:hover:bg-blue-900/50 dark:text-blue-400 inline-flex items-center justify-center transition cursor-pointer"
                                                data-id="{{ $row->id }}" title="Edit Internal Memo">
                                            <i data-lucide="edit" class="w-3 h-3"></i>
                                        </button>

                                        <button type="button"
                                                class="btnReadLog w-6 h-6 rounded-md bg-indigo-50 hover:bg-indigo-100 text-indigo-600 dark:bg-indigo-950/50 dark:hover:bg-indigo-900/50 dark:text-indigo-400 inline-flex items-center justify-center transition cursor-pointer"
                                                data-id="{{ $row->id }}" data-title="Log Baca - {{ $row->no_im }}" title="Log Baca">
                                            <i data-lucide="users" class="w-3 h-3"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 text-center text-slate-400 dark:text-slate-500">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i data-lucide="file-x" class="w-8 h-8 stroke-1 text-slate-300 dark:text-slate-600"></i>
                                    <span class="text-xs font-medium">Tidak ada Internal Memo</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($internalMemos->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $internalMemos->links('v2.components.pagination') }}
            </div>
        @endif
    </div>
</div>

<!-- Hidden Read Logs Content -->
@php
    $readLogs = DB::table('internal_memo_log_baca as lb')
        ->join('users as u', 'u.id', '=', 'lb.user_id')
        ->leftJoin('internal_memo_ack as ack', function ($join) {
            $join->on('ack.internal_memo_id', '=', 'lb.internal_memo_id')->on('ack.user_id', '=', 'lb.user_id');
        })
        ->select('lb.internal_memo_id', 'u.name as nama_user', 'lb.dibaca_pada', 'ack.status as status_paham')
        ->orderBy('lb.dibaca_pada', 'desc')
        ->get()
        ->groupBy('internal_memo_id');
@endphp
@foreach ($internalMemos as $row)
    <div class="hidden" id="readLog{{ $row->id }}">
        <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="bg-[#1e3a78] text-white text-[11px]">
                            <th class="py-2 px-3 text-center font-bold uppercase tracking-wider w-10">#</th>
                            <th class="py-2 px-3 font-bold uppercase tracking-wider">NAMA</th>
                            <th class="py-2 px-3 font-bold uppercase tracking-wider w-44">DIBACA PADA</th>
                            <th class="py-2 px-3 text-center font-bold uppercase tracking-wider w-36">STATUS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 bg-white dark:bg-slate-900">
                        @php $logs = $readLogs[$row->id] ?? collect(); @endphp
                        @forelse ($logs as $log)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition">
                                <td class="py-1.5 px-3 text-center text-slate-400 font-mono-num text-[11px]">{{ $loop->iteration }}</td>
                                <td class="py-1.5 px-3 font-semibold text-slate-800 dark:text-slate-200">{{ $log->nama_user }}</td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600 dark:text-slate-400 text-[11px]">{{ $log->dibaca_pada }}</td>
                                <td class="py-1.5 px-3 text-center">
                                    @if ($log->status_paham === 'paham')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900">Sudah Paham</span>
                                    @elseif ($log->status_paham === 'belum')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-400 border border-rose-200 dark:border-rose-900">Belum Paham</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400 border border-slate-200 dark:border-slate-700">Belum Konfirmasi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-400">Belum ada yang membaca</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endforeach

<!-- Modal Utama Internal Memo (Create / Edit / Show) -->
<div id="mdlInternalMemo" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[2px] p-4">
    <div class="modal-dialog-panel w-full max-w-5xl bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="file-text" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 id="mdlInternalMemoTitle" class="text-sm font-bold text-slate-800 dark:text-slate-100">Internal Memo</h3>
            </div>
            <button type="button" data-close-modal="mdlInternalMemo"
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="loadInternalMemo" class="p-4 max-h-[85vh] overflow-y-auto"></div>
    </div>
</div>

<!-- Modal Log Baca -->
<div id="mdlInternalMemoLogBaca" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[2px] p-4">
    <div class="modal-dialog-panel w-full max-w-3xl bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="users" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 id="mdlInternalMemoLogBacaTitle" class="text-sm font-bold text-slate-800 dark:text-slate-100">Log Baca IM</h3>
            </div>
            <button type="button" data-close-modal="mdlInternalMemoLogBaca"
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="loadInternalMemoBaca" class="p-4 max-h-[80vh] overflow-y-auto"></div>
    </div>
</div>

<!-- Modal Diskusi Internal Memo -->
<div id="mdlBelumPaham" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[2px] p-4">
    <div class="modal-dialog-panel w-full max-w-2xl bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transition-transform duration-150">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="message-circle" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 id="mdlBelumPahamTitle" class="text-sm font-bold text-slate-800 dark:text-slate-100">Diskusi Internal Memo</h3>
            </div>
            <button type="button" data-close-modal="mdlBelumPaham"
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="loadBelumPaham" class="p-4 max-h-[82vh] overflow-y-auto"></div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        function openV2Modal(id, title) {
            if (title) {
                $('#' + id + 'Title').text(title);
            }
            $('#' + id).removeClass('hidden').addClass('flex');
            $('body').addClass('overflow-hidden');
        }

        function closeV2Modal(id) {
            $('#' + id).addClass('hidden').removeClass('flex');
            if ($('#mdlInternalMemo.flex, #mdlInternalMemoLogBaca.flex, #mdlBelumPaham.flex').length === 0) {
                $('body').removeClass('overflow-hidden');
            }
        }

        // Static backdrop feedback (anti-tutup sembarangan)
        $('#mdlInternalMemo, #mdlInternalMemoLogBaca, #mdlBelumPaham').on('click', function(e) {
            if (e.target === this) {
                const $panel = $(this).find('.modal-dialog-panel');
                $panel.addClass('scale-[1.01]');
                setTimeout(() => $panel.removeClass('scale-[1.01]'), 150);
            }
        });

        $(document).on('click', '[data-close-modal]', function() {
            closeV2Modal($(this).data('close-modal'));
        });

        function showModalSpinner($target) {
            $target.html(`
                <div class="flex items-center justify-center py-10 gap-2 text-xs text-slate-500">
                    <svg class="animate-spin h-4 w-4 text-[#284c9a]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    <span>Memuat data...</span>
                </div>
            `);
        }

        function loadToModal(modalId, containerId, url, title) {
            const $container = $('#' + containerId);
            openV2Modal(modalId, title);
            showModalSpinner($container);
            $container.load(url, function(response, status, xhr) {
                if (status === 'error') {
                    $container.html(`
                        <div class="p-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-xs text-rose-700 dark:text-rose-300 flex items-center gap-2">
                            <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                            <span>Gagal memuat data (${xhr.status} ${xhr.statusText}).</span>
                        </div>
                    `);
                }
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        }

        // CREATE
        $('#btnCreate').on('click', function(e) {
            e.preventDefault();
            loadToModal('mdlInternalMemo', 'loadInternalMemo', "{{ route('internalmemo.create', [], false) }}", 'Tambah Internal Memo');
        });

        // SHOW
        $(document).on('click', '.btnShow', function(e) {
            e.preventDefault();
            const id = $(this).data('id');
            loadToModal('mdlInternalMemo', 'loadInternalMemo', `/internalmemo/${id}/show`, 'Detail Internal Memo');

            $('#dibaca-' + id).html(`
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900">
                    <i data-lucide="eye" class="w-3 h-3"></i>
                    Sudah
                </span>
            `);
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });

        // EDIT
        $(document).on('click', '.btnEdit', function(e) {
            e.preventDefault();
            const id = $(this).data('id');
            loadToModal('mdlInternalMemo', 'loadInternalMemo', `/internalmemo/${id}/edit`, 'Edit Internal Memo');
        });

        // TOGGLE STATUS
        $(document).on('click', '.btnToggleStatus', function(e) {
            e.preventDefault();
            const id = $(this).data('id');
            const status = $(this).data('status');
            const url = status === 'aktif'
                ? `/internalmemo/${id}/aktifkan`
                : `/internalmemo/${id}/nonaktifkan`;

            Swal.fire({
                title: 'Yakin?',
                text: status === 'aktif' ? 'Aktifkan Internal Memo ini?' : 'Nonaktifkan Internal Memo ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#284c9a',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Lanjutkan',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $('<form>', { method: 'POST', action: url })
                        .append(`<input type="hidden" name="_token" value="{{ csrf_token() }}">`)
                        .appendTo('body')
                        .submit();
                }
            });
        });

        // READ LOG
        $(document).on('click', '.btnReadLog', function() {
            const id = $(this).data('id');
            const title = $(this).data('title') || 'Log Baca IM';
            $('#loadInternalMemoBaca').html($('#readLog' + id).html());
            openV2Modal('mdlInternalMemoLogBaca', title);
        });

        // KONFIRMASI PEMAHAMAN
        $(document).on('click', '.btnAckMemo', function() {
            const id = $(this).data('id');
            const judul = $(this).data('judul');

            Swal.fire({
                title: 'Konfirmasi Pemahaman',
                text: judul,
                icon: 'question',
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: 'Sudah Paham',
                denyButtonText: 'Belum Paham',
                cancelButtonText: 'Tutup',
                confirmButtonColor: '#16a34a',
                denyButtonColor: '#e11d48',
                cancelButtonColor: '#64748b'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post(`/internalmemo/${id}/paham`, {
                        _token: '{{ csrf_token() }}'
                    }, function() {
                        Swal.fire({
                            icon: 'success',
                            title: 'Tercatat',
                            text: 'Status pemahaman berhasil disimpan',
                            confirmButtonColor: '#284c9a'
                        }).then(() => location.reload());
                    });
                } else if (result.isDenied) {
                    $.post(`/internalmemo/${id}/paham`, {
                        _token: '{{ csrf_token() }}',
                        status: 'belum'
                    }, function() {
                        loadToModal('mdlBelumPaham', 'loadBelumPaham', `/internalmemo/${id}/diskusi`, 'Diskusi Internal Memo');
                    });
                }
            });
        });

        // DISKUSI
        $(document).on('click', '.btnDiskusi', function(e) {
            e.preventDefault();
            const id = $(this).data('id');
            loadToModal('mdlBelumPaham', 'loadBelumPaham', `/internalmemo/${id}/diskusi`, 'Diskusi Internal Memo');
        });
    });
</script>
@endpush
