@extends('layouts.app')
@section('titlepage', 'Detail Komplain WA')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-[#284c9a] transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('wa-komplain.index') }}" class="text-slate-400 hover:text-[#284c9a] transition-colors">Komplain WA</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-[#284c9a] dark:text-blue-400 font-bold">#{{ $komplain->no_komplain }}</span>
    </div>
@endsection

@section('content')
@php
    $statusMap = [
        'baru' => ['label' => 'Baru', 'bg' => 'bg-amber-400/20 text-amber-200 border-amber-300/30'],
        'diproses' => ['label' => 'Diproses', 'bg' => 'bg-sky-400/20 text-sky-100 border-sky-300/30'],
        'selesai' => ['label' => 'Selesai', 'bg' => 'bg-emerald-400/20 text-emerald-100 border-emerald-300/30'],
        'ditolak' => ['label' => 'Ditolak', 'bg' => 'bg-rose-400/20 text-rose-100 border-rose-300/30'],
    ];
    $st = $statusMap[$komplain->status] ?? ['label' => ucfirst($komplain->status ?? 'Baru'), 'bg' => 'bg-white/15 text-white border-white/20'];
    $assignedAgent = $csUsers->firstWhere('id', $komplain->ditangani_oleh);

    $waDigits = preg_replace('/\D+/', '', (string) $komplain->wa_number);
    if (str_starts_with($waDigits, '0')) {
        $waDigits = '62' . substr($waDigits, 1);
    }

    // Pisahkan pesan utama dan informasi tambahan + bukti foto dari isi_komplain
    $rawIsi = (string) ($komplain->isi_komplain ?? '');
    $parts = preg_split('/\s*---\s*\[Informasi Tambahan Pengaduan Web\]\s*---\s*/i', $rawIsi, 2);
    $pesanUtama = trim($parts[0] ?? $rawIsi);
    $metaBlock = $parts[1] ?? '';

    $extraMeta = [
        'email' => null,
        'cabang' => null,
        'no_transaksi' => null,
        'lampiran_url' => null,
    ];

    if ($metaBlock !== '') {
        foreach (preg_split('/\r\n|\r|\n/', $metaBlock) as $line) {
            $line = trim($line);
            if (preg_match('/^Email:\s*(.+)$/i', $line, $m)) {
                $extraMeta['email'] = trim($m[1]);
            } elseif (preg_match('/^Cabang\s*\/\s*Outlet:\s*(.+)$/i', $line, $m)) {
                $extraMeta['cabang'] = trim($m[1]);
            } elseif (preg_match('/^No\.\s*Transaksi\s*\/\s*Struk:\s*(.+)$/i', $line, $m)) {
                $extraMeta['no_transaksi'] = trim($m[1]);
            } elseif (preg_match('/^Bukti\s*Foto\s*\/\s*Lampiran:\s*(https?:\/\/\S+)$/i', $line, $m)) {
                $extraMeta['lampiran_url'] = trim($m[1]);
            }
        }
    }

    // Fallback deteksi URL gambar jika ada di kolom foto atau di dalam isi_komplain
    if (empty($extraMeta['lampiran_url']) && !empty($komplain->foto)) {
        $extraMeta['lampiran_url'] = str_starts_with($komplain->foto, 'http')
            ? $komplain->foto
            : url(\Illuminate\Support\Facades\Storage::url($komplain->foto));
    }
    if (empty($extraMeta['lampiran_url']) && preg_match('/(https?:\/\/\S+\.(?:jpg|jpeg|png|webp|gif|pdf))/i', $rawIsi, $m)) {
        $extraMeta['lampiran_url'] = $m[1];
    }

    $lampiranUrl = $extraMeta['lampiran_url'];
    $isPdf = $lampiranUrl && preg_match('/\.pdf(\?.*)?$/i', $lampiranUrl);
@endphp

<div class="space-y-3.5">
    @if (session('success'))
        <div class="rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 px-3.5 py-2.5 flex items-center gap-2 text-xs font-semibold text-emerald-700 dark:text-emerald-300">
            <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Executive Summary Strip (Pacific Navy) -->
    <div class="relative rounded-xl overflow-hidden bg-[#284c9a] text-white shadow-xs">
        <svg class="absolute right-0 top-0 h-full w-64 text-white/[0.06] pointer-events-none" viewBox="0 0 200 120" fill="none">
            <circle cx="160" cy="20" r="90" stroke="currentColor" stroke-width="24"/>
            <circle cx="185" cy="95" r="55" stroke="currentColor" stroke-width="18"/>
        </svg>

        <div class="relative z-10 px-4 py-3 flex flex-wrap items-center justify-between gap-3 border-b border-white/15">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-lg bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                    <i data-lucide="message-square-warning" class="w-4 h-4 text-white"></i>
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-sm font-black tracking-tight text-white">Komplain #{{ $komplain->no_komplain }}</h2>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold uppercase border {{ $st['bg'] }}">
                            {{ $st['label'] }}
                        </span>
                        @if ($komplain->kode_pelanggan)
                            <span class="px-2 py-0.5 rounded-md bg-white/10 border border-white/20 text-[10px] font-mono-num font-bold text-white/90">
                                {{ $komplain->kode_pelanggan }}
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-white/75 mt-0.5 truncate">{{ $komplain->nama_pelanggan }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                @if (!empty($waDigits))
                    <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer"
                       class="h-[32px] px-3 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold inline-flex items-center gap-1.5 transition shadow-xs">
                        <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                        <span>Chat WA</span>
                    </a>
                @endif
                <a href="{{ route('wa-komplain.index') }}"
                   class="h-[32px] px-3 rounded-lg bg-white/15 hover:bg-white/25 border border-white/20 text-white text-xs font-bold inline-flex items-center gap-1.5 transition">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <div class="relative z-10 grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
            <div class="px-4 py-2.5">
                <span class="block text-[10px] font-semibold uppercase tracking-wider text-white/60">Nomor WhatsApp</span>
                <span class="text-xs font-bold font-mono-num text-white mt-0.5 block">{{ $komplain->wa_number ?? '-' }}</span>
            </div>
            <div class="px-4 py-2.5">
                <span class="block text-[10px] font-semibold uppercase tracking-wider text-white/60">Kategori</span>
                <span class="text-xs font-bold text-white mt-0.5 block uppercase">{{ $komplain->kategori_ai ?? '-' }}</span>
            </div>
            <div class="px-4 py-2.5">
                <span class="block text-[10px] font-semibold uppercase tracking-wider text-white/60">Tanggal Masuk</span>
                <span class="text-xs font-bold font-mono-num text-white mt-0.5 block">{{ $komplain->tanggal_komplain ? $komplain->tanggal_komplain->format('d-m-Y') : '-' }}</span>
            </div>
            <div class="px-4 py-2.5">
                <span class="block text-[10px] font-semibold uppercase tracking-wider text-white/60">Ditangani Oleh</span>
                <span class="text-xs font-bold text-white mt-0.5 block truncate">{{ $assignedAgent->name ?? 'Belum ditugaskan' }}</span>
            </div>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 items-start">
        <!-- Left Column: Detail Komplain & Foto Bukti -->
        <div class="lg:col-span-8 space-y-3.5">
            <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-3 sm:p-3.5 shadow-2xs space-y-3">
                <div class="flex items-center justify-between pb-2 mb-2.5 border-b border-slate-200/80 dark:border-slate-800">
                    <div class="flex items-center gap-2">
                        <i data-lucide="file-text" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
                        <h3 class="text-xs font-bold text-slate-700 dark:text-slate-200">Rincian Laporan Komplain</h3>
                    </div>
                </div>

                @if ($extraMeta['email'] || $extraMeta['cabang'] || $extraMeta['no_transaksi'])
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/40 border border-slate-200/70 dark:border-slate-800">
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Email Pelapor</span>
                            <span class="text-xs font-semibold text-slate-700 dark:text-slate-200 break-all">{{ $extraMeta['email'] ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Cabang / Outlet</span>
                            <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">{{ $extraMeta['cabang'] ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">No. Transaksi / Struk</span>
                            <span class="text-xs font-mono-num font-bold text-slate-700 dark:text-slate-200">{{ $extraMeta['no_transaksi'] ?? '-' }}</span>
                        </div>
                    </div>
                @endif

                <div>
                    <span class="block text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-1">Isi Komplain Pelanggan</span>
                    <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-800/50 border border-slate-200/80 dark:border-slate-800 text-xs text-slate-700 dark:text-slate-200 leading-relaxed whitespace-pre-wrap">{{ $pesanUtama !== '' ? $pesanUtama : '-' }}</div>
                </div>

                @if ($komplain->ringkasan_ai)
                    <div>
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-[#284c9a] dark:text-blue-400 mb-1">
                            <i data-lucide="sparkles" class="w-3 h-3"></i>
                            <span>Ringkasan Sistem</span>
                        </span>
                        <div class="p-3 rounded-lg bg-blue-50/70 dark:bg-blue-950/30 border border-blue-200/80 dark:border-blue-900 text-xs text-slate-700 dark:text-blue-100 leading-relaxed whitespace-pre-wrap">{{ trim($komplain->ringkasan_ai) }}</div>
                    </div>
                @endif
            </div>

            <!-- Card Foto Bukti / Lampiran -->
            <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-3 sm:p-3.5 shadow-2xs">
                <div class="flex items-center justify-between pb-2 mb-2.5 border-b border-slate-200/80 dark:border-slate-800">
                    <div class="flex items-center gap-2">
                        <i data-lucide="image" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
                        <h3 class="text-xs font-bold text-slate-700 dark:text-slate-200">Foto Bukti / Lampiran</h3>
                    </div>
                    @if ($lampiranUrl)
                        <a href="{{ $lampiranUrl }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1 text-[11px] font-bold text-[#284c9a] dark:text-blue-400 hover:underline">
                            <i data-lucide="external-link" class="w-3 h-3"></i>
                            <span>Buka Ukuran Penuh</span>
                        </a>
                    @endif
                </div>

                @if ($lampiranUrl)
                    @if ($isPdf)
                        <a href="{{ $lampiranUrl }}" target="_blank" rel="noopener noreferrer"
                           class="flex items-center justify-between p-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 hover:bg-slate-100 transition">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-lg bg-rose-50 dark:bg-rose-950/50 text-rose-600 flex items-center justify-center">
                                    <i data-lucide="file-text" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-slate-800 dark:text-slate-100">Dokumen Lampiran (PDF)</div>
                                    <div class="text-[11px] text-slate-400 truncate max-w-[260px] sm:max-w-md">{{ $lampiranUrl }}</div>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-md bg-[#284c9a] text-white text-[11px] font-bold">Lihat PDF</span>
                        </a>
                    @else
                        <a href="{{ $lampiranUrl }}" target="_blank" rel="noopener noreferrer" class="block group">
                            <div class="rounded-lg overflow-hidden border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 flex items-center justify-center p-2">
                                <img src="{{ $lampiranUrl }}" alt="Bukti Komplain"
                                     class="max-h-[320px] w-auto rounded-md object-contain transition group-hover:scale-[1.01]"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div style="display:none;" class="flex-col items-center justify-center py-6 text-slate-400 text-xs gap-1.5">
                                    <i data-lucide="image-off" class="w-5 h-5"></i>
                                    <span>Gambar tidak dapat dimuat langsung. Klik "Buka Ukuran Penuh".</span>
                                </div>
                            </div>
                        </a>
                    @endif
                @else
                    <div class="py-6 text-center rounded-lg border border-dashed border-slate-200 dark:border-slate-800 text-xs text-slate-400">
                        <i data-lucide="image-off" class="w-5 h-5 mx-auto mb-1.5 text-slate-300 dark:text-slate-600"></i>
                        <span>Tidak ada foto bukti yang dilampirkan.</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Column: CS Actions -->
        <div class="lg:col-span-4 space-y-3.5">
            <!-- Form Update Status -->
            <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-3 sm:p-3.5 shadow-2xs">
                <div class="flex items-center gap-2 pb-2 mb-2.5 border-b border-slate-200/80 dark:border-slate-800">
                    <i data-lucide="check-square" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
                    <h3 class="text-xs font-bold text-slate-700 dark:text-slate-200">Update Penanganan</h3>
                </div>

                <form action="{{ route('wa-komplain.status', $komplain->id) }}" method="POST" class="space-y-2.5 form-komplain-action">
                    @csrf
                    <div>
                        <label for="status_komplain" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                            Status Komplain <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="activity" class="w-3.5 h-3.5"></i>
                            </div>
                            <select name="status" id="status_komplain" class="w-full h-[36px] pl-8 pr-3 bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs font-semibold text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a]">
                                <option value="baru" {{ $komplain->status == 'baru' ? 'selected' : '' }}>Baru</option>
                                <option value="diproses" {{ $komplain->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ $komplain->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="ditolak" {{ $komplain->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="catatan_cs" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Catatan Penyelesaian</label>
                        <textarea name="catatan_cs" id="catatan_cs" rows="4" class="w-full p-2.5 bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs font-medium text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a]" placeholder="Tuliskan catatan penanganan atau solusi di sini...">{{ $komplain->catatan_cs }}</textarea>
                    </div>

                    <div class="flex items-center justify-end pt-1">
                        <button type="submit" class="btn-submit-action h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 transition cursor-pointer">
                            <i data-lucide="save" class="w-3.5 h-3.5"></i>
                            <span>Simpan Status</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Form Tugaskan Agen -->
            <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-3 sm:p-3.5 shadow-2xs">
                <div class="flex items-center gap-2 pb-2 mb-2.5 border-b border-slate-200/80 dark:border-slate-800">
                    <i data-lucide="user-check" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
                    <h3 class="text-xs font-bold text-slate-700 dark:text-slate-200">Penugasan Agen CS</h3>
                </div>

                <form action="{{ route('wa-komplain.assign', $komplain->id) }}" method="POST" class="space-y-2.5 form-komplain-action">
                    @csrf
                    <div>
                        <label for="user_id_assign" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Pilih Agen</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="user" class="w-3.5 h-3.5"></i>
                            </div>
                            <select name="user_id" id="user_id_assign" class="w-full h-[36px] pl-8 pr-3 bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs font-semibold text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a]">
                                <option value="">-- Pilih Agen CS --</option>
                                @foreach ($csUsers as $user)
                                    <option value="{{ $user->id }}" {{ $komplain->ditangani_oleh == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-end pt-1">
                        <button type="submit" class="btn-submit-action h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 text-xs font-bold text-slate-700 dark:text-slate-200 inline-flex items-center justify-center gap-1.5 transition cursor-pointer">
                            <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                            <span>Tugaskan Agen</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        if (typeof lucide !== 'undefined') lucide.createIcons();

        $('.form-komplain-action').on('submit', function() {
            const $btn = $(this).find('.btn-submit-action');
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none');
            $btn.html('<svg class="animate-spin h-3.5 w-3.5 shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg><span>Menyimpan...</span>');
        });
    });
</script>
@endpush
