@extends('layouts.app')
@section('titlepage', 'Kelola Peserta Program Ikatan 2027')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('programikatan2027.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Program Ikatan 2027</a>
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
            <a href="{{ route('programikatan2027.index') }}"
               class="h-[34px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold inline-flex items-center gap-1.5 transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali</span>
            </a>
            <div>
                <h1 class="text-sm font-extrabold text-slate-800 dark:text-slate-100">Peserta Program Ikatan 2027 — {{ $programikatan->no_pengajuan }}</h1>
                <p class="text-[11px] text-slate-500">Baseline dihitung dari total omzet produk target (BB, DEP, BP500, SP, SP500, P1000, PP500) periode Jul – Des 2026.</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            @can('programikatan2027.show')
                <a href="{{ route('programikatan2027.cetak', Crypt::encrypt($programikatan->no_pengajuan)) }}" target="_blank"
                   class="h-[34px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold inline-flex items-center gap-1.5 transition">
                    <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                    <span>Cetak</span>
                </a>
            @endcan
            @can('programikatan2027.create')
                @if ($programikatan->status == '0')
                    <button type="button" id="btnTambahPelanggan2027"
                        class="h-[34px] px-3.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-xs transition cursor-pointer">
                        <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                        <span>Tambah Peserta</span>
                    </button>
                @endif
            @endcan
        </div>
    </div>

    <!-- Executive Summary Strip (Pacific Navy) -->
    <div class="rounded-xl overflow-hidden bg-[#284c9a] text-white shadow-xs relative">
        <svg class="absolute -right-8 -top-8 w-44 h-44 text-white/[0.06] pointer-events-none" viewBox="0 0 200 200" fill="none">
            <circle cx="100" cy="100" r="85" stroke="currentColor" stroke-width="20" />
            <circle cx="100" cy="100" r="48" stroke="currentColor" stroke-width="12" />
        </svg>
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
                <div class="text-[11px] text-white/70 font-medium">Total Target 6 Bln</div>
                <div class="text-sm font-black font-mono-num text-white mt-0.5">Rp {{ formatAngka($detail->sum('total_target_omzet')) }}</div>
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
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="11" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 text-xs font-bold text-white">
                                    <i data-lucide="users" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span>Daftar Pelanggan Peserta Program 2027</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-white/15 text-[11px] font-mono-num font-bold">
                                    {{ $detail->count() }} Data
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-2 px-3">Kode</th>
                        <th class="py-2 px-3">Nama Pelanggan</th>
                        <th class="py-2 px-3 text-right">Baseline (Jul-Des 26)</th>
                        <th class="py-2 px-3">Tier Baseline</th>
                        <th class="py-2 px-3 text-right">Growth 6 Bln</th>
                        <th class="py-2 px-3 text-right">Target 6 Bln</th>
                        <th class="py-2 px-3 text-right">Est. Reward</th>
                        <th class="py-2 px-3 text-center">TOP</th>
                        <th class="py-2 px-3 text-center">Bayar</th>
                        <th class="py-2 px-3 text-center">Dokumen</th>
                        <th class="py-2 px-3 text-center sticky right-0 z-10 bg-[#1e3a78]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                    @forelse ($detail as $d)
                        <tr class="hover:bg-slate-50/90 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ $d->kode_pelanggan }}</td>
                            <td class="py-1.5 px-3 font-semibold text-slate-800 dark:text-slate-100">{{ $d->nama_pelanggan }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($d->baseline_omzet) }}</td>
                            <td class="py-1.5 px-3">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold {{ $d->is_new_outlet ? 'bg-amber-50 text-amber-700' : 'bg-blue-50 text-[#284c9a]' }}">
                                    {{ $d->baseline_tier_label }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($d->growth_target) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-800 dark:text-slate-100">{{ formatAngka($d->total_target_omzet) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400">{{ formatAngka($d->reward_estimasi) }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num">{{ $d->top }} hr</td>
                            <td class="py-1.5 px-3 text-center font-bold">{{ $d->metode_pembayaran }}</td>
                            <td class="py-1.5 px-3 text-center">
                                @if ($d->file_doc)
                                    <a href="{{ asset('storage/programikatan2027/' . $d->file_doc) }}" target="_blank"
                                       class="inline-flex items-center gap-1 text-sky-600 hover:underline font-bold">
                                        <i data-lucide="file-check" class="w-3 h-3"></i>
                                        <span>Lihat</span>
                                    </a>
                                @else
                                    <span class="text-slate-400">Belum ada</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-center sticky right-0 z-10 bg-white dark:bg-slate-900">
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ route('programikatan2027.cetakkesepakatan', [Crypt::encrypt($d->no_pengajuan), Crypt::encrypt($d->kode_pelanggan)]) }}"
                                       target="_blank" title="Cetak Kesepakatan"
                                       class="w-6 h-6 rounded-md bg-sky-50 hover:bg-sky-100 text-sky-600 inline-flex items-center justify-center transition">
                                        <i data-lucide="printer" class="w-3 h-3"></i>
                                    </a>
                                    @can('programikatan2027.edit')
                                        <button type="button" class="btnUploadDoc2027 w-6 h-6 rounded-md bg-indigo-50 hover:bg-indigo-100 text-indigo-600 inline-flex items-center justify-center transition cursor-pointer"
                                            data-pelanggan="{{ Crypt::encrypt($d->kode_pelanggan) }}" title="Upload Dokumen">
                                            <i data-lucide="upload" class="w-3 h-3"></i>
                                        </button>
                                        @if ($programikatan->status == '0')
                                            <button type="button" class="btnEditPelanggan2027 w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 inline-flex items-center justify-center transition cursor-pointer"
                                                data-pelanggan="{{ Crypt::encrypt($d->kode_pelanggan) }}" title="Edit Peserta">
                                                <i data-lucide="pencil" class="w-3 h-3"></i>
                                            </button>
                                        @endif
                                    @endcan
                                    @can('programikatan2027.delete')
                                        @if ($programikatan->status == '0')
                                            <form action="{{ route('programikatan2027.deletepelanggan', [Crypt::encrypt($d->no_pengajuan), Crypt::encrypt($d->kode_pelanggan)]) }}"
                                                  method="POST" class="inline-flex m-0 p-0 deleteform">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center transition cursor-pointer delete-confirm" title="Hapus Peserta">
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
                            <td colspan="11" class="py-8 text-center text-xs text-slate-400">
                                Belum ada peserta terdaftar. Klik "Tambah Peserta" untuk mendaftarkan pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Utama (Static Backdrop) -->
<div id="modalSet2027" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[1px] p-3 sm:p-4">
    <div id="modalSet2027Dialog" class="bg-white dark:bg-slate-900 rounded-xl shadow-2xl border border-slate-200 dark:border-slate-800 w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 shrink-0">
            <div class="flex items-center gap-2">
                <i data-lucide="user-check" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 id="modalSet2027Title" class="text-sm font-bold text-slate-800 dark:text-slate-100">Peserta Program</h3>
            </div>
            <button type="button" onclick="closeModalSet2027()"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="modalSet2027Body" class="p-4 overflow-y-auto flex-1"></div>
    </div>
</div>

<!-- Modal Pilih Pelanggan (Card Grid) -->
<div id="modalPelanggan2027" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/70 backdrop-blur-[1px] p-3 sm:p-4">
    <div class="bg-slate-50 dark:bg-slate-900 rounded-xl shadow-2xl border border-slate-200 dark:border-slate-800 w-full max-w-5xl max-h-[88vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 shrink-0">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-[#284c9a]/10 text-[#284c9a] dark:text-blue-400 flex items-center justify-center">
                    <i data-lucide="users" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Pilih Pelanggan Cabang {{ textUpperCase($programikatan->nama_cabang) }}</h3>
                    <p class="text-[11px] text-slate-400">Klik kartu pelanggan untuk menghitung baseline omzet Jul – Des 2026</p>
                </div>
            </div>
            <button type="button" onclick="$('#modalPelanggan2027').addClass('hidden').removeClass('flex')"
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <!-- Search Bar -->
        <div class="px-4 py-2.5 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2 shrink-0">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" id="searchPelangganCard2027" placeholder="Cari kode pelanggan, nama toko, atau alamat..."
                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:bg-white transition">
            </div>
            <span id="infoTotalPelangganCard2027" class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">Memuat data...</span>
        </div>

        <!-- Card Grid -->
        <div class="p-4 overflow-y-auto flex-1">
            <div id="gridPelangganCard2027" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5"></div>
        </div>

        <!-- Pagination Footer -->
        <div class="px-4 py-2.5 bg-white dark:bg-slate-900 border-t border-slate-200/80 dark:border-slate-800 flex items-center justify-between shrink-0">
            <span id="infoPagePelangganCard2027" class="text-[11px] text-slate-500 font-mono-num"></span>
            <div class="flex items-center gap-1.5">
                <button type="button" id="btnPrevPelangganCard2027"
                    class="h-[30px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 disabled:opacity-40 disabled:pointer-events-none transition cursor-pointer">
                    Sebelumnya
                </button>
                <button type="button" id="btnNextPelangganCard2027"
                    class="h-[30px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 disabled:opacity-40 disabled:pointer-events-none transition cursor-pointer">
                    Berikutnya
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    const noPengajuanEnc = "{{ Crypt::encrypt($programikatan->no_pengajuan) }}";
    let pelangganCardPage = 1;
    let pelangganCardLastPage = 1;
    let pelangganSearchTimer = null;

    function openModalSet2027(title, url, maxW = 'max-w-3xl') {
        $('#modalSet2027Dialog').removeClass('max-w-xl max-w-3xl max-w-4xl').addClass(maxW);
        $('#modalSet2027Title').text(title);
        $('#modalSet2027Body').html('<div class="py-10 text-center text-xs text-slate-400">Memuat...</div>');
        $('#modalSet2027').removeClass('hidden').addClass('flex');
        $('#modalSet2027Body').load(url, function() {
            if (window.lucide) lucide.createIcons();
        });
    }

    function closeModalSet2027() {
        $('#modalSet2027').addClass('hidden').removeClass('flex');
        $('#modalSet2027Body').empty();
    }

    function loadPelangganCards2027(page = 1) {
        pelangganCardPage = page;
        const q = $('#searchPelangganCard2027').val() || '';
        $('#gridPelangganCard2027').html('<div class="col-span-full py-10 text-center text-xs text-slate-400">Memuat daftar pelanggan...</div>');

        $.get("{{ route('programikatan2027.getpelangganjson', Crypt::encrypt($programikatan->no_pengajuan)) }}", {
            page: page,
            q: q
        }, function(res) {
            pelangganCardLastPage = res.last_page || 1;
            $('#infoTotalPelangganCard2027').text(`Menampilkan ${res.from} - ${res.to} dari ${res.total} pelanggan`);
            $('#infoPagePelangganCard2027').text(`Hal ${res.current_page} / ${pelangganCardLastPage}`);
            $('#btnPrevPelangganCard2027').prop('disabled', res.current_page <= 1);
            $('#btnNextPelangganCard2027').prop('disabled', res.current_page >= pelangganCardLastPage);

            if (!res.data || res.data.length === 0) {
                $('#gridPelangganCard2027').html('<div class="col-span-full py-10 text-center text-xs text-slate-400">Pelanggan tidak ditemukan.</div>');
                return;
            }

            let html = '';
            res.data.forEach(item => {
                const statusBadge = item.status_aktif === 1
                    ? '<span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-bold">Aktif</span>'
                    : '<span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 text-[10px] font-bold">Nonaktif</span>';

                html += `
                <div class="pilihpelanggan-card group rounded-xl border border-slate-200 dark:border-slate-700/80 bg-white dark:bg-slate-800/80 hover:border-[#284c9a] hover:shadow-md p-3 transition-all cursor-pointer flex flex-col justify-between gap-2"
                     data-kode="${item.kode_enc}">
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2 py-0.5 rounded-md bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 font-mono-num text-[10px] font-bold">
                                ${item.kode_pelanggan}
                            </span>
                            ${statusBadge}
                        </div>
                        <div class="text-xs font-extrabold text-slate-800 dark:text-slate-100 group-hover:text-[#284c9a] transition-colors line-clamp-1">
                            ${item.nama_pelanggan}
                        </div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400 flex items-start gap-1 line-clamp-2 min-h-[28px]">
                            <i data-lucide="map-pin" class="w-3 h-3 shrink-0 mt-0.5 text-slate-400"></i>
                            <span>${item.alamat_pelanggan}</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-slate-700/60">
                        <span class="text-[10px] text-slate-400 font-mono-num flex items-center gap-1">
                            <i data-lucide="phone" class="w-3 h-3"></i>
                            ${item.no_hp_pelanggan}
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-[#284c9a] group-hover:bg-[#1e3a78] text-white text-[11px] font-bold transition">
                            <span>Pilih</span>
                            <i data-lucide="arrow-right" class="w-3 h-3"></i>
                        </span>
                    </div>
                </div>`;
            });

            $('#gridPelangganCard2027').html(html);
            if (window.lucide) lucide.createIcons();
        });
    }

    function openPilihPelanggan2027() {
        $('#modalPelanggan2027').removeClass('hidden').addClass('flex');
        loadPelangganCards2027(1);
        setTimeout(() => $('#searchPelangganCard2027').focus(), 100);
    }

    $(function() {
        $('#btnTambahPelanggan2027').on('click', function() {
            openModalSet2027('Tambah Peserta Program 2027', `/programikatan2027/${noPengajuanEnc}/tambahpelanggan`, 'max-w-3xl');
        });

        $(document).on('click', '.btnEditPelanggan2027', function() {
            const p = $(this).data('pelanggan');
            openModalSet2027('Edit Peserta Program 2027', `/programikatan2027/${noPengajuanEnc}/${p}/editpelanggan`, 'max-w-3xl');
        });

        $(document).on('click', '.btnUploadDoc2027', function() {
            const p = $(this).data('pelanggan');
            openModalSet2027('Upload Dokumen Kesepakatan', `/programikatan2027/${noPengajuanEnc}/${p}/uploadfile`, 'max-w-xl');
        });

        $('#searchPelangganCard2027').on('input', function() {
            clearTimeout(pelangganSearchTimer);
            pelangganSearchTimer = setTimeout(() => loadPelangganCards2027(1), 300);
        });

        $('#btnPrevPelangganCard2027').on('click', function() {
            if (pelangganCardPage > 1) loadPelangganCards2027(pelangganCardPage - 1);
        });

        $('#btnNextPelangganCard2027').on('click', function() {
            if (pelangganCardPage < pelangganCardLastPage) loadPelangganCards2027(pelangganCardPage + 1);
        });

        $(document).on('click', '.pilihpelanggan-card', function() {
            const kodeEnc = $(this).data('kode');
            $('#modalPelanggan2027').addClass('hidden').removeClass('flex');

            $.get(`/programikatan2027/${kodeEnc}/getbaselinepelanggan`, function(res) {
                if (res.success && window.applyBaselinePelanggan2027) {
                    window.applyBaselinePelanggan2027(res.data);
                }
            });
        });
    });
</script>
@endpush
