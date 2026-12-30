@extends('layouts.app')
@section('titlepage', 'Pendaftaran Peserta Program Ikatan 2027 Kat. 2')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('programikatan2027kat2.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Program Ikatan 2027 Kat. 2</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">{{ $programikatan->no_pengajuan }}</span>
    </div>
@endsection

@section('content')
<div class="space-y-4">
    @include('v2.worksheetom.programikatan2027._tabs')

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 shadow-2xs">
        <div class="flex items-center gap-2.5">
            <a href="{{ route('programikatan2027kat2.index') }}"
               class="h-[34px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold inline-flex items-center gap-1.5 transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali</span>
            </a>
            <div>
                <h1 class="text-sm font-extrabold text-slate-800 dark:text-slate-100">Peserta Program Kat. 2 — {{ $programikatan->no_pengajuan }}</h1>
                <p class="text-[11px] text-slate-500">Baseline Qty otomatis dari penjualan (BR20, BR500, SC, SP8, CO2) periode Jul – Des 2026.</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('programikatan2027kat2.ketentuan_simulasi') }}"
               class="h-[34px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold inline-flex items-center gap-1.5 transition">
                <i data-lucide="calculator" class="w-3.5 h-3.5"></i>
                <span>Simulasi</span>
            </a>
            <a href="{{ route('programikatan2027kat2.cetak', Crypt::encrypt($programikatan->no_pengajuan)) }}" target="_blank"
               class="h-[34px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold inline-flex items-center gap-1.5 transition">
                <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                <span>Cetak</span>
            </a>
            @if ($programikatan->status == '0')
                <button type="button" id="btnTambahPelangganKat2"
                    class="h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-xs transition cursor-pointer">
                    <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                    <span>Daftarkan Pelanggan</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Executive Summary Strip -->
    <div class="rounded-xl overflow-hidden bg-[#284c9a] text-white shadow-xs relative">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
            <div class="p-3.5">
                <div class="text-[11px] text-white/70 font-medium">No. Pengajuan</div>
                <div class="text-xs font-bold font-mono-num text-white mt-0.5 truncate">{{ $programikatan->no_pengajuan }}</div>
            </div>
            <div class="p-3.5">
                <div class="text-[11px] text-white/70 font-medium">Cabang</div>
                <div class="text-xs font-bold text-white mt-0.5">{{ textUpperCase($programikatan->nama_cabang) }}</div>
            </div>
            <div class="p-3.5">
                <div class="text-[11px] text-white/70 font-medium">Periode Program</div>
                <div class="text-xs font-bold font-mono-num text-white mt-0.5">
                    {{ date('d/m/Y', strtotime($programikatan->periode_dari)) }} - {{ date('d/m/Y', strtotime($programikatan->periode_sampai)) }}
                </div>
            </div>
            <div class="p-3.5">
                <div class="text-[11px] text-white/70 font-medium">Total Peserta</div>
                <div class="text-sm font-black font-mono-num text-white mt-0.5">{{ $detail->count() }} Outlet</div>
            </div>
            <div class="p-3.5">
                <div class="text-[11px] text-white/70 font-medium">Total Target Qty</div>
                <div class="text-sm font-black font-mono-num text-white mt-0.5">{{ formatAngka($detail->sum('total_target_qty')) }} Dus</div>
            </div>
            <div class="p-3.5">
                <div class="text-[11px] text-white/70 font-medium">Total Est. Reward</div>
                <div class="text-sm font-black font-mono-num text-emerald-300 mt-0.5">Rp {{ formatAngka($detail->sum('reward_estimasi')) }}</div>
            </div>
        </div>
    </div>

    <!-- Table Peserta -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-[#284c9a] text-white text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-2.5 px-3 text-center">No</th>
                        <th class="py-2.5 px-3">Pelanggan</th>
                        <th class="py-2.5 px-3 text-center">Tipe</th>
                        <th class="py-2.5 px-3 text-right">Baseline Qty</th>
                        <th class="py-2.5 px-3 text-center">Growth</th>
                        <th class="py-2.5 px-3 text-right">Target Qty</th>
                        <th class="py-2.5 px-3 text-right">Est. Reward</th>
                        <th class="py-2.5 px-3 text-center">TOP / Bayar</th>
                        <th class="py-2.5 px-3 text-center">Dokumen</th>
                        <th class="py-2.5 px-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                    @forelse ($detail as $d)
                        <tr class="hover:bg-slate-50/90 dark:hover:bg-slate-800/50 transition">
                            <td class="py-2.5 px-3 text-center font-mono-num">{{ $loop->iteration }}</td>
                            <td class="py-2.5 px-3">
                                <div class="font-bold text-slate-800 dark:text-slate-100">{{ $d->nama_pelanggan }}</div>
                                <div class="text-[10px] text-slate-400 font-mono-num">{{ $d->kode_pelanggan }}
                                    @if ($d->is_mitra_distribusi)
                                        • Mitra: {{ $d->nama_mitra }}
                                    @endif
                                </div>
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                @if ($d->is_new_outlet)
                                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold">New Outlet (Bln {{ $d->bulan_daftar }})</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-blue-100 text-[#284c9a] text-[10px] font-bold">Existing</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-right font-mono-num">
                                <div class="font-bold text-slate-700 dark:text-slate-200">{{ formatAngka($d->baseline_qty) }} dus</div>
                                @if (!$d->is_new_outlet)
                                    <div class="text-[10px] text-slate-400">
                                        BR20:{{ (int)$d->qty_br20 }} • BR500:{{ (int)$d->qty_br500 }} • SC:{{ (int)$d->qty_sc }} • SP8:{{ (int)$d->qty_sp8 }} • CO2:{{ (int)$d->qty_co2 }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-center font-mono-num font-bold text-[#284c9a] dark:text-blue-400">
                                {{ $d->is_new_outlet ? 'Proporsional' : number_format($d->growth_percent, 1) . '%' }}
                            </td>
                            <td class="py-2.5 px-3 text-right font-mono-num font-extrabold text-slate-800 dark:text-slate-100">
                                {{ formatAngka($d->total_target_qty) }} dus
                            </td>
                            <td class="py-2.5 px-3 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400">
                                Rp {{ formatAngka($d->reward_estimasi) }}
                            </td>
                            <td class="py-2.5 px-3 text-center font-mono-num">
                                {{ $d->top }} hr / {{ $d->metode_pembayaran }}
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                @if ($d->file_doc)
                                    <a href="{{ asset('storage/programikatan2027_kat2/' . $d->file_doc) }}" target="_blank"
                                       class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-bold hover:underline">
                                        <i data-lucide="file-check" class="w-3 h-3"></i> Lihat
                                    </a>
                                @else
                                    <span class="text-[10px] text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3">
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ route('programikatan2027kat2.cetakkesepakatan', [Crypt::encrypt($d->no_pengajuan), Crypt::encrypt($d->kode_pelanggan)]) }}" target="_blank"
                                        class="w-6 h-6 rounded-md bg-sky-50 hover:bg-sky-100 text-sky-600 inline-flex items-center justify-center transition" title="Cetak Kesepakatan">
                                        <i data-lucide="file-text" class="w-3 h-3"></i>
                                    </a>
                                    <button type="button" class="btnUploadKat2 w-6 h-6 rounded-md bg-indigo-50 hover:bg-indigo-100 text-indigo-600 inline-flex items-center justify-center transition cursor-pointer"
                                        data-no="{{ Crypt::encrypt($d->no_pengajuan) }}" data-pel="{{ Crypt::encrypt($d->kode_pelanggan) }}" title="Upload Kesepakatan">
                                        <i data-lucide="upload" class="w-3 h-3"></i>
                                    </button>
                                    @if ($programikatan->status == '0')
                                        <button type="button" class="btnEditKat2 w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 inline-flex items-center justify-center transition cursor-pointer"
                                            data-no="{{ Crypt::encrypt($d->no_pengajuan) }}" data-pel="{{ Crypt::encrypt($d->kode_pelanggan) }}" title="Edit Peserta">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </button>
                                        <form action="{{ route('programikatan2027kat2.deletepelanggan', [Crypt::encrypt($d->no_pengajuan), Crypt::encrypt($d->kode_pelanggan)]) }}" method="POST" class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center transition cursor-pointer delete-confirm" title="Hapus Peserta">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-10 text-center text-xs text-slate-400">
                                Belum ada pelanggan yang didaftarkan. Klik <strong>Daftarkan Pelanggan</strong> untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="modalPesertaKat2" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[1px] p-3 sm:p-4">
    <div id="modalPesertaKat2Dialog" class="bg-white dark:bg-slate-900 rounded-xl shadow-2xl border border-slate-200 dark:border-slate-800 w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-200/80 dark:border-slate-800 shrink-0">
            <h3 id="modalPesertaKat2Title" class="text-sm font-bold text-slate-800 dark:text-slate-100">Peserta</h3>
            <button type="button" onclick="closeModalPesertaKat2()" class="w-7 h-7 rounded-lg text-slate-400 hover:bg-slate-100 flex items-center justify-center cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalPesertaKat2Body" class="p-4 overflow-y-auto flex-1"></div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    function openModalPesertaKat2(title, url, maxWidthClass = 'max-w-3xl') {
        $('#modalPesertaKat2Dialog').removeClass('max-w-lg max-w-xl max-w-3xl').addClass(maxWidthClass);
        $('#modalPesertaKat2Title').text(title);
        $('#modalPesertaKat2Body').html('<div class="py-10 text-center text-xs text-slate-400">Memuat...</div>');
        $('#modalPesertaKat2').removeClass('hidden').addClass('flex');
        $('#modalPesertaKat2Body').load(url, function() {
            if (window.lucide) lucide.createIcons();
        });
    }

    function closeModalPesertaKat2() {
        $('#modalPesertaKat2').addClass('hidden').removeClass('flex');
        $('#modalPesertaKat2Body').empty();
    }

    $(function() {
        $('#btnTambahPelangganKat2').on('click', function() {
            openModalPesertaKat2(
                'Daftarkan Pelanggan — Program Kat. 2',
                '{{ route("programikatan2027kat2.tambahpelanggan", Crypt::encrypt($programikatan->no_pengajuan)) }}',
                'max-w-3xl'
            );
        });

        $(document).on('click', '.btnEditKat2', function() {
            const no = $(this).data('no');
            const pel = $(this).data('pel');
            openModalPesertaKat2('Edit Data Peserta', `/programikatan2027-kat2/${no}/${pel}/editpelanggan`, 'max-w-3xl');
        });

        $(document).on('click', '.btnUploadKat2', function() {
            const no = $(this).data('no');
            const pel = $(this).data('pel');
            openModalPesertaKat2('Upload Dokumen Kesepakatan', `/programikatan2027-kat2/${no}/${pel}/uploadfile`, 'max-w-lg');
        });
    });
</script>
@endpush
