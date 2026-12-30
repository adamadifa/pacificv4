@extends('layouts.app')
@section('titlepage', 'Kelola Pencairan Program Ikatan 2027')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('pencairanprogramikatan2027.index') }}" class="text-slate-400 hover:text-slate-600 transition">Pencairan Program 2027</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 font-bold">{{ $pencairan->kode_pencairan }}</span>
    </div>
@endsection

@section('content')
<div class="space-y-4">
    @include('v2.worksheetom.programikatan2027._tabs')

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs">
        <div class="flex items-center gap-2.5">
            <a href="{{ route('pencairanprogramikatan2027.index') }}"
               class="h-[34px] px-3 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 text-xs font-bold inline-flex items-center gap-1.5 transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali</span>
            </a>
            <div>
                <h1 class="text-sm font-extrabold text-slate-800 dark:text-slate-100">Detail Pencairan {{ $pencairan->kode_pencairan }}</h1>
                <p class="text-[11px] text-slate-500">{{ $pencairan->keterangan }} • Cabang {{ textUpperCase($pencairan->nama_cabang) }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('pencairanprogramikatan2027.cetak', Crypt::encrypt($pencairan->kode_pencairan)) }}" target="_blank"
               class="h-[34px] px-3 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold inline-flex items-center gap-1.5 transition">
                <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                <span>Cetak</span>
            </a>
            @if ($pencairan->status == '0')
                <button type="button" id="btnTambahPesertaPc2027"
                    class="h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-xs transition cursor-pointer">
                    <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                    <span>Ambil Peserta & Hitung Realisasi</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Summary Strip -->
    <div class="rounded-xl overflow-hidden bg-[#284c9a] text-white shadow-xs">
        <div class="grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
            <div class="p-3.5">
                <div class="text-[11px] text-white/70">Total Peserta Dicairkan</div>
                <div class="text-sm font-black font-mono-num mt-0.5">{{ $detail->count() }} Outlet</div>
            </div>
            <div class="p-3.5">
                <div class="text-[11px] text-white/70">Total Realisasi Sah (TOP ≤ 35 hr)</div>
                <div class="text-sm font-black font-mono-num mt-0.5">Rp {{ formatAngka($detail->sum('realisasi_omzet_sah')) }}</div>
            </div>
            <div class="p-3.5">
                <div class="text-[11px] text-white/70">Total Growth Tercapai</div>
                <div class="text-sm font-black font-mono-num mt-0.5">Rp {{ formatAngka($detail->sum('growth_tercapai')) }}</div>
            </div>
            <div class="p-3.5">
                <div class="text-[11px] text-white/70">Total Reward Dicairkan</div>
                <div class="text-sm font-black font-mono-num text-emerald-300 mt-0.5">Rp {{ formatAngka($detail->sum('reward_dibayar')) }}</div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="12" class="px-3.5 py-2 text-xs font-bold">Rincian Pencairan Reward Pelanggan 2027</th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-2 px-3">Kode</th>
                        <th class="py-2 px-3">Nama Pelanggan</th>
                        <th class="py-2 px-3 text-right">Baseline</th>
                        <th class="py-2 px-3 text-right">Growth Awal</th>
                        <th class="py-2 px-3 text-right">Omzet Sah</th>
                        <th class="py-2 px-3 text-right">Telat TOP</th>
                        <th class="py-2 px-3 text-right">Growth Tercapai</th>
                        <th class="py-2 px-3 text-center">Status</th>
                        <th class="py-2 px-3 text-right">Reward Dibayar</th>
                        <th class="py-2 px-3">Bank / Rekening</th>
                        <th class="py-2 px-3 text-center sticky right-0 z-10 bg-[#1e3a78]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                    @forelse ($detail as $d)
                        <tr class="hover:bg-slate-50/90 dark:hover:bg-slate-800/50">
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a]">{{ $d->kode_pelanggan }}</td>
                            <td class="py-1.5 px-3 font-semibold">{{ $d->nama_pelanggan }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num">{{ formatAngka($d->baseline_omzet) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num">{{ formatAngka($d->growth_kesepakatan) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold">{{ formatAngka($d->realisasi_omzet_sah) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-rose-600">{{ formatAngka($d->realisasi_omzet_melebihi_top) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-blue-700">{{ formatAngka($d->growth_tercapai) }}</td>
                            <td class="py-1.5 px-3 text-center">
                                @php
                                    $badge = match($d->status_pencapaian) {
                                        'Lampaui Target' => 'bg-emerald-50 text-emerald-700',
                                        'Sesuai Target' => 'bg-blue-50 text-blue-700',
                                        'Turun Tier' => 'bg-amber-50 text-amber-700',
                                        'Proporsional' => 'bg-indigo-50 text-indigo-700',
                                        default => 'bg-rose-50 text-rose-700',
                                    };
                                @endphp
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $badge }}">{{ $d->status_pencapaian }}</span>
                            </td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-black text-emerald-600">{{ formatAngka($d->reward_dibayar) }}</td>
                            <td class="py-1.5 px-3 text-[11px] text-slate-600">
                                {{ $d->bank ? $d->bank . ' • ' . $d->no_rekening : '-' }}
                            </td>
                            <td class="py-1.5 px-3 text-center sticky right-0 z-10 bg-white dark:bg-slate-900">
                                <div class="flex items-center justify-center gap-1">
                                    <button type="button" class="btnDetailFaktur2027 w-6 h-6 rounded-md bg-sky-50 hover:bg-sky-100 text-sky-600 inline-flex items-center justify-center transition cursor-pointer"
                                        data-pelanggan="{{ Crypt::encrypt($d->kode_pelanggan) }}" title="Detail Faktur">
                                        <i data-lucide="file-text" class="w-3 h-3"></i>
                                    </button>
                                    @if ($pencairan->status == '0')
                                        <form action="{{ route('pencairanprogramikatan2027.deletepelanggan', [Crypt::encrypt($d->kode_pencairan), Crypt::encrypt($d->kode_pelanggan)]) }}"
                                              method="POST" class="inline-flex m-0 p-0 deleteform">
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
                            <td colspan="12" class="py-8 text-center text-xs text-slate-400">
                                Belum ada peserta di pencairan ini. Klik "Ambil Peserta & Hitung Realisasi".
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="modalSetPc2027" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[1px] p-3 sm:p-4">
    <div id="modalSetPc2027Dialog" class="bg-white dark:bg-slate-900 rounded-xl shadow-2xl border border-slate-200 dark:border-slate-800 w-full max-w-5xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 shrink-0">
            <div class="flex items-center gap-2">
                <i data-lucide="calculator" class="w-4 h-4 text-[#284c9a]"></i>
                <h3 id="modalSetPc2027Title" class="text-sm font-bold text-slate-800 dark:text-slate-100">Hitung Realisasi</h3>
            </div>
            <button type="button" onclick="$('#modalSetPc2027').addClass('hidden').removeClass('flex')"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalSetPc2027Body" class="p-4 overflow-y-auto flex-1"></div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    const kodePencairanEnc = "{{ Crypt::encrypt($pencairan->kode_pencairan) }}";

    function openSetPcModal2027(title, url) {
        $('#modalSetPc2027Title').text(title);
        $('#modalSetPc2027Body').html('<div class="py-10 text-center text-xs text-slate-400">Menghitung realisasi...</div>');
        $('#modalSetPc2027').removeClass('hidden').addClass('flex');
        $('#modalSetPc2027Body').load(url, function() {
            if (window.lucide) lucide.createIcons();
        });
    }

    $(function() {
        $('#btnTambahPesertaPc2027').on('click', function() {
            openSetPcModal2027('Pilih Peserta & Hitung Realisasi 2027', `/pencairanprogramikatan2027/${kodePencairanEnc}/tambahpelanggan`);
        });

        $(document).on('click', '.btnDetailFaktur2027', function() {
            const p = $(this).data('pelanggan');
            openSetPcModal2027('Detail Faktur Realisasi 2027', `/pencairanprogramikatan2027/${p}/${kodePencairanEnc}/detailfaktur`);
        });
    });
</script>
@endpush
