@extends('layouts.app')
@section('titlepage', 'Program Ikatan 2027 Kat. 2 - Target Unit (Qty)')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('programmarketing.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Program Marketing</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Program Ikatan 2027 Kat. 2</span>
    </div>
@endsection

@section('content')
<div class="space-y-4">
    @include('v2.worksheetom.programikatan2027._tabs')

    <!-- Top Header & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-[#284c9a] text-white flex items-center justify-center shrink-0">
                <i data-lucide="package" class="w-5 h-5"></i>
            </div>
            <div>
                <h1 class="text-sm font-extrabold text-slate-800 dark:text-slate-100">Program Ikatan 2027 Kategori 2 — Pendaftaran Target Unit (Qty)</h1>
                <p class="text-[11px] text-slate-500 dark:text-slate-400">Produk: BR20, BR500, SC, SP8, CO2 • Periode 1 Jan – 31 Jul 2027 (Kumulatif 6 Bulan • TOP 35 Hari)</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('programikatan2027kat2.ketentuan_simulasi') }}"
                class="inline-flex items-center gap-1.5 h-[36px] px-3.5 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-bold transition">
                <i data-lucide="calculator" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
                <span>Ketentuan & Simulasi</span>
            </a>
            <button type="button" id="btnCreateKat2"
                class="inline-flex items-center gap-1.5 h-[36px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                <span>Buat Pengajuan</span>
            </button>
        </div>
    </div>

    <!-- Status Tabs & Filter Bar -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs space-y-3">
        @php $activeStatus = request('status', '0'); @endphp
        <div class="flex items-center gap-1.5 overflow-x-auto pb-2 border-b border-slate-100 dark:border-slate-800">
            <a href="{{ route('programikatan2027kat2.index', array_merge(request()->except('page'), ['status' => '0'])) }}"
               class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ $activeStatus === '0' ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                <span>Pending</span>
                @if ($pendingCount > 0)
                    <span class="px-1.5 py-0.2 rounded-full bg-rose-500 text-white text-[10px] font-mono-num">{{ $pendingCount }}</span>
                @endif
            </a>
            <a href="{{ route('programikatan2027kat2.index', array_merge(request()->except('page'), ['status' => '1'])) }}"
               class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ $activeStatus === '1' ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                <span>Disetujui</span>
            </a>
            <a href="{{ route('programikatan2027kat2.index', array_merge(request()->except('page'), ['status' => '2'])) }}"
               class="inline-flex items-center gap-1.5 h-[32px] px-3 rounded-lg text-xs font-bold whitespace-nowrap transition {{ $activeStatus === '2' ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                <span>Ditolak</span>
            </a>
        </div>

        <!-- Filter Form -->
        <form action="{{ route('programikatan2027kat2.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
            <input type="hidden" name="status" value="{{ $activeStatus }}">
            <div class="lg:col-span-3 relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="file-search" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="no_pengajuan" value="{{ request('no_pengajuan') }}" placeholder="Cari No. Pengajuan..."
                    class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
            </div>
            @if ($user->hasRole($roles_access_all_cabang) || $user->hasRole('regional sales manager'))
                <div class="lg:col-span-3 relative">
                    <select name="kode_cabang" class="w-full h-[36px] px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
                        <option value="">Semua Cabang</option>
                        @foreach ($cabang as $c)
                            <option value="{{ $c->kode_cabang }}" {{ request('kode_cabang') == $c->kode_cabang ? 'selected' : '' }}>
                                {{ textUpperCase($c->nama_cabang) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="lg:col-span-2">
                <input type="date" name="dari" value="{{ request('dari') }}"
                    class="w-full h-[36px] px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
            </div>
            <div class="lg:col-span-2">
                <input type="date" name="sampai" value="{{ request('sampai') }}"
                    class="w-full h-[36px] px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
            </div>
            <div class="lg:col-span-2 flex gap-1.5">
                <button type="submit" class="flex-1 h-[36px] rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold inline-flex items-center justify-center gap-1 transition cursor-pointer">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    <span>Cari</span>
                </button>
                <a href="{{ route('programikatan2027kat2.index') }}" class="h-[36px] px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 inline-flex items-center justify-center transition" title="Reset">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-[#284c9a] text-white text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-2.5 px-3">No. Pengajuan</th>
                        <th class="py-2.5 px-3">Tanggal</th>
                        <th class="py-2.5 px-3">Cabang</th>
                        <th class="py-2.5 px-3">Periode Program</th>
                        <th class="py-2.5 px-3 text-center">Peserta</th>
                        <th class="py-2.5 px-3 text-right">Total Target Qty</th>
                        <th class="py-2.5 px-3 text-right">Est. Reward</th>
                        <th class="py-2.5 px-3 text-center">Status</th>
                        <th class="py-2.5 px-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                    @forelse ($ajuanprogramikatan as $d)
                        <tr class="hover:bg-slate-50/90 dark:hover:bg-slate-800/50 transition">
                            <td class="py-2.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">
                                <a href="{{ route('programikatan2027kat2.setajuanprogramikatan', Crypt::encrypt($d->no_pengajuan)) }}" class="hover:underline">
                                    {{ $d->no_pengajuan }}
                                </a>
                            </td>
                            <td class="py-2.5 px-3 font-mono-num text-slate-600 dark:text-slate-300">{{ date('d/m/Y', strtotime($d->tanggal)) }}</td>
                            <td class="py-2.5 px-3 font-semibold text-slate-700 dark:text-slate-200">{{ textUpperCase($d->nama_cabang) }}</td>
                            <td class="py-2.5 px-3 font-mono-num text-slate-600 dark:text-slate-300">
                                {{ date('d/m/Y', strtotime($d->periode_dari)) }} – {{ date('d/m/Y', strtotime($d->periode_sampai)) }}
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 font-mono-num font-bold text-slate-700 dark:text-slate-200">
                                    {{ $d->jumlah_pelanggan }} Outlet
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-right font-mono-num font-bold text-slate-700 dark:text-slate-200">
                                {{ formatAngka($d->total_target_qty_sum) }} Dus
                            </td>
                            <td class="py-2.5 px-3 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400">
                                Rp {{ formatAngka($d->total_reward_estimasi) }}
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                @if ($d->status == '1')
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold">Disetujui</span>
                                @elseif ($d->status == '2')
                                    <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[10px] font-bold">Ditolak</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold">Pending</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3">
                                <div class="flex items-center justify-center gap-1">
                                    <button type="button" class="btnApproveKat2 w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 inline-flex items-center justify-center transition cursor-pointer"
                                        data-id="{{ Crypt::encrypt($d->no_pengajuan) }}" title="Approve / Review">
                                        <i data-lucide="shield-check" class="w-3 h-3"></i>
                                    </button>
                                    <a href="{{ route('programikatan2027kat2.cetak', Crypt::encrypt($d->no_pengajuan)) }}" target="_blank"
                                        class="w-6 h-6 rounded-md bg-sky-50 hover:bg-sky-100 text-sky-600 inline-flex items-center justify-center transition" title="Cetak Pengajuan">
                                        <i data-lucide="printer" class="w-3 h-3"></i>
                                    </a>
                                    <a href="{{ route('programikatan2027kat2.setajuanprogramikatan', Crypt::encrypt($d->no_pengajuan)) }}"
                                        class="w-6 h-6 rounded-md bg-blue-50 hover:bg-blue-100 text-[#284c9a] inline-flex items-center justify-center transition" title="Kelola Peserta">
                                        <i data-lucide="users" class="w-3 h-3"></i>
                                    </a>
                                    @if ($d->status == '0')
                                        <form action="{{ route('programikatan2027kat2.delete', Crypt::encrypt($d->no_pengajuan)) }}" method="POST" class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center transition cursor-pointer delete-confirm" title="Hapus">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-xs text-slate-400">
                                Belum ada pengajuan Program Ikatan 2027 Kategori 2.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($ajuanprogramikatan->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $ajuanprogramikatan->links('v2.components.pagination') }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Container -->
<div id="modalKat2" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[1px] p-3 sm:p-4">
    <div id="modalKat2Dialog" class="bg-white dark:bg-slate-900 rounded-xl shadow-2xl border border-slate-200 dark:border-slate-800 w-full max-w-xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 shrink-0">
            <div class="flex items-center gap-2">
                <i data-lucide="file-plus-2" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 id="modalKat2Title" class="text-sm font-bold text-slate-800 dark:text-slate-100">Buat Pengajuan</h3>
            </div>
            <button type="button" onclick="closeModalKat2()"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalKat2Body" class="p-4 overflow-y-auto flex-1"></div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    function openModalKat2(title, url, maxWidthClass = 'max-w-xl') {
        const $modal = $('#modalKat2');
        const $dialog = $('#modalKat2Dialog');
        $dialog.removeClass('max-w-xl max-w-3xl max-w-5xl').addClass(maxWidthClass);
        $('#modalKat2Title').text(title);
        $('#modalKat2Body').html('<div class="py-10 text-center text-xs text-slate-400">Memuat...</div>');
        $modal.removeClass('hidden').addClass('flex');
        $('#modalKat2Body').load(url, function() {
            if (window.lucide) lucide.createIcons();
        });
    }

    function closeModalKat2() {
        $('#modalKat2').addClass('hidden').removeClass('flex');
        $('#modalKat2Body').empty();
    }

    $(function() {
        $('#btnCreateKat2').on('click', function() {
            openModalKat2('Buat Pengajuan Program Ikatan 2027 Kat. 2', '{{ route("programikatan2027kat2.create") }}', 'max-w-xl');
        });

        $(document).on('click', '.btnApproveKat2', function() {
            const id = $(this).data('id');
            openModalKat2('Approval Pengajuan Program 2027 Kat. 2', `/programikatan2027-kat2/${id}/approve`, 'max-w-5xl');
        });
    });
</script>
@endpush
