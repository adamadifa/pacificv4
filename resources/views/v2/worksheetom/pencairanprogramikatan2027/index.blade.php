@extends('layouts.app')
@section('titlepage', 'Pencairan Program Ikatan 2027')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('programmarketing.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Program Marketing</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Pencairan Program 2027</span>
    </div>
@endsection

@section('content')
<div class="space-y-4">
    @include('v2.worksheetom.programikatan2027._tabs')

    <!-- Top Header & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-[#284c9a] text-white flex items-center justify-center shrink-0">
                <i data-lucide="coins" class="w-5 h-5"></i>
            </div>
            <div>
                <h1 class="text-sm font-extrabold text-slate-800 dark:text-slate-100">Pencairan Program Ikatan 2027 — Target Produk</h1>
                <p class="text-[11px] text-slate-500 dark:text-slate-400">Hitung otomatis realisasi kumulatif 6 bulan, penyesuaian tier / proporsional (3 jt), & validasi TOP ≤ 35 hari.</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            @can('pencairanprogramikatan2027.create')
                <button type="button" id="btnCreatePencairan2027"
                    class="inline-flex items-center gap-1.5 h-[36px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Buat Pencairan</span>
                </button>
            @endcan
        </div>
    </div>

    <!-- Status Tabs & Filter Bar -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs space-y-3">
        @php $activeStatus = request('status', '0'); @endphp
        <div class="flex items-center gap-1.5 overflow-x-auto pb-2 border-b border-slate-100 dark:border-slate-800">
            <a href="{{ route('pencairanprogramikatan2027.index', array_merge(request()->except('page'), ['status' => '0'])) }}"
               class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ $activeStatus === '0' ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                <span>Pending</span>
                @if ($pendingCount > 0)
                    <span class="px-1.5 py-0.2 rounded-full bg-rose-500 text-white text-[10px] font-mono-num">{{ $pendingCount }}</span>
                @endif
            </a>
            <a href="{{ route('pencairanprogramikatan2027.index', array_merge(request()->except('page'), ['status' => '1'])) }}"
               class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ $activeStatus === '1' ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                <span>Disetujui</span>
            </a>
            <a href="{{ route('pencairanprogramikatan2027.index', array_merge(request()->except('page'), ['status' => '2'])) }}"
               class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ $activeStatus === '2' ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                <span>Ditolak</span>
            </a>
        </div>

        <form action="{{ route('pencairanprogramikatan2027.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
            <input type="hidden" name="status" value="{{ $activeStatus }}">
            <div class="lg:col-span-3 relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="hash" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="kode_pencairan" value="{{ request('kode_pencairan') }}" placeholder="Cari Kode Pencairan..."
                    class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
            </div>
            @if ($user->hasRole($roles_access_all_cabang) || $user->hasRole('regional sales manager'))
                <div class="lg:col-span-3 relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                        <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="kode_cabang"
                        class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
                        <option value="">Semua Cabang</option>
                        @foreach ($cabang as $c)
                            <option value="{{ $c->kode_cabang }}" {{ request('kode_cabang') == $c->kode_cabang ? 'selected' : '' }}>
                                {{ textUpperCase($c->nama_cabang) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="lg:col-span-2 relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="dari" value="{{ request('dari') }}" placeholder="Dari Tanggal" readonly
                    class="flatpickr-date w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
            </div>
            <div class="lg:col-span-2 relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="sampai" value="{{ request('sampai') }}" placeholder="Sampai Tanggal" readonly
                    class="flatpickr-date w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
            </div>
            <div class="lg:col-span-2 flex items-center gap-1.5">
                <button type="submit"
                    class="flex-1 h-[36px] px-3 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 transition cursor-pointer">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    <span>Cari</span>
                </button>
                <a href="{{ route('pencairanprogramikatan2027.index', ['status' => $activeStatus]) }}" title="Reset"
                    class="h-[36px] w-[36px] rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-100 text-slate-600 inline-flex items-center justify-center transition">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="12" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 text-xs font-bold text-white">
                                    <i data-lucide="coins" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span>Daftar Pencairan Program Ikatan 2027</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-white/15 text-[11px] font-mono-num font-bold">
                                    Total: {{ method_exists($pencairan, 'total') ? $pencairan->total() : $pencairan->count() }} Data
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-2 px-3">Kode Pencairan</th>
                        <th class="py-2 px-3">Tanggal</th>
                        <th class="py-2 px-3">Cabang</th>
                        <th class="py-2 px-3 text-center">Semester</th>
                        <th class="py-2 px-3">Keterangan</th>
                        <th class="py-2 px-3 text-center">Peserta</th>
                        <th class="py-2 px-3 text-right">Total Reward</th>
                        <th class="py-2 px-3 text-center">OM</th>
                        <th class="py-2 px-3 text-center">RSM</th>
                        <th class="py-2 px-3 text-center">GM</th>
                        <th class="py-2 px-3 text-center">Dir</th>
                        <th class="py-2 px-3 text-center sticky right-0 z-10 bg-[#1e3a78]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                    @forelse ($pencairan as $d)
                        <tr class="hover:bg-slate-50/90 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ $d->kode_pencairan }}</td>
                            <td class="py-1.5 px-3 font-mono-num text-slate-600 dark:text-slate-300">{{ DateToIndo($d->tanggal) }}</td>
                            <td class="py-1.5 px-3 font-semibold text-slate-700 dark:text-slate-200">{{ textUpperCase($d->nama_cabang) }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num">Sem {{ $d->semester }} / {{ $d->tahun }}</td>
                            <td class="py-1.5 px-3 text-slate-600 dark:text-slate-300">{{ $d->keterangan }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num font-bold">{{ $d->jumlah_peserta }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400">
                                {{ formatAngka($d->total_pencairan) }}
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full {{ $d->om ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-400' }}">
                                    <i data-lucide="{{ $d->om ? 'check' : 'minus' }}" class="w-3 h-3"></i>
                                </span>
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full {{ $d->rsm ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-400' }}">
                                    <i data-lucide="{{ $d->rsm ? 'check' : 'minus' }}" class="w-3 h-3"></i>
                                </span>
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full {{ $d->gm ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-400' }}">
                                    <i data-lucide="{{ $d->gm ? 'check' : 'minus' }}" class="w-3 h-3"></i>
                                </span>
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full {{ ($d->direktur || $d->status == '1') ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-400' }}">
                                    <i data-lucide="{{ ($d->direktur || $d->status == '1') ? 'check' : 'minus' }}" class="w-3 h-3"></i>
                                </span>
                            </td>
                            <td class="py-1.5 px-3 text-center sticky right-0 z-10 bg-white dark:bg-slate-900">
                                <div class="flex items-center justify-center gap-1">
                                    @can('pencairanprogramikatan2027.approve')
                                        <button type="button" class="btnApprovePencairan2027 w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 inline-flex items-center justify-center transition cursor-pointer"
                                            data-id="{{ Crypt::encrypt($d->kode_pencairan) }}" title="Approve">
                                            <i data-lucide="shield-check" class="w-3 h-3"></i>
                                        </button>
                                    @endcan
                                    @can('pencairanprogramikatan2027.show')
                                        <a href="{{ route('pencairanprogramikatan2027.cetak', Crypt::encrypt($d->kode_pencairan)) }}" target="_blank"
                                            class="w-6 h-6 rounded-md bg-sky-50 hover:bg-sky-100 text-sky-600 inline-flex items-center justify-center transition" title="Cetak">
                                            <i data-lucide="printer" class="w-3 h-3"></i>
                                        </a>
                                    @endcan
                                    @can('pencairanprogramikatan2027.edit')
                                        <a href="{{ route('pencairanprogramikatan2027.setpencairan', Crypt::encrypt($d->kode_pencairan)) }}"
                                            class="w-6 h-6 rounded-md bg-blue-50 hover:bg-blue-100 text-[#284c9a] inline-flex items-center justify-center transition" title="Kelola Pencairan">
                                            <i data-lucide="users" class="w-3 h-3"></i>
                                        </a>
                                    @endcan
                                    @can('pencairanprogramikatan2027.delete')
                                        @if ($d->status == '0')
                                            <form action="{{ route('pencairanprogramikatan2027.delete', Crypt::encrypt($d->kode_pencairan)) }}" method="POST" class="inline-flex m-0 p-0 deleteform">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center transition cursor-pointer delete-confirm" title="Hapus">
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
                            <td colspan="12" class="py-8 text-center text-xs text-slate-400">
                                Belum ada data pencairan Program Ikatan 2027.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pencairan->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $pencairan->links('v2.components.pagination') }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Container (Static Backdrop) -->
<div id="modalPencairan2027" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[1px] p-3 sm:p-4">
    <div id="modalPencairan2027Dialog" class="bg-white dark:bg-slate-900 rounded-xl shadow-2xl border border-slate-200 dark:border-slate-800 w-full max-w-xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 shrink-0">
            <div class="flex items-center gap-2">
                <i data-lucide="coins" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 id="modalPencairan2027Title" class="text-sm font-bold text-slate-800 dark:text-slate-100">Buat Pencairan</h3>
            </div>
            <button type="button" onclick="closeModalPencairan2027()"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalPencairan2027Body" class="p-4 overflow-y-auto flex-1"></div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    function openModalPencairan2027(title, url, maxW = 'max-w-xl') {
        $('#modalPencairan2027Dialog').removeClass('max-w-xl max-w-3xl max-w-5xl').addClass(maxW);
        $('#modalPencairan2027Title').text(title);
        $('#modalPencairan2027Body').html('<div class="py-10 text-center text-xs text-slate-400">Memuat...</div>');
        $('#modalPencairan2027').removeClass('hidden').addClass('flex');
        $('#modalPencairan2027Body').load(url, function() {
            if (window.lucide) lucide.createIcons();
        });
    }

    function closeModalPencairan2027() {
        $('#modalPencairan2027').addClass('hidden').removeClass('flex');
        $('#modalPencairan2027Body').empty();
    }

    $(function() {
        $('#btnCreatePencairan2027').on('click', function() {
            openModalPencairan2027('Buat Pencairan Program Ikatan 2027', '{{ route("pencairanprogramikatan2027.create") }}', 'max-w-xl');
        });

        $(document).on('click', '.btnApprovePencairan2027', function() {
            const id = $(this).data('id');
            openModalPencairan2027('Approval Pencairan Program 2027', `/pencairanprogramikatan2027/${id}/approve`, 'max-w-5xl');
        });
    });
</script>
@endpush
