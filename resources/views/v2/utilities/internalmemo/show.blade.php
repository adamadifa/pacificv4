@php
    $isExpired = !empty($memo->berlaku_sampai) && $memo->berlaku_sampai < date('Y-m-d');
    $isAktif = $memo->status === 'aktif' && !$isExpired;
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
    <!-- Info Memo -->
    <div class="lg:col-span-5 rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden bg-white dark:bg-slate-900">
        <div class="px-3.5 py-2 bg-[#284c9a] text-white flex items-center gap-2">
            <i data-lucide="info" class="w-3.5 h-3.5 text-blue-200"></i>
            <span class="text-xs font-bold">Informasi Internal Memo</span>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
            <div class="grid grid-cols-12 px-3.5 py-2 gap-2">
                <span class="col-span-5 font-semibold text-slate-500 dark:text-slate-400">No. Internal Memo</span>
                <span class="col-span-7 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ $memo->no_im }}</span>
            </div>
            <div class="grid grid-cols-12 px-3.5 py-2 gap-2">
                <span class="col-span-5 font-semibold text-slate-500 dark:text-slate-400">Judul Memo</span>
                <span class="col-span-7 font-semibold text-slate-800 dark:text-slate-100">{{ $memo->judul }}</span>
            </div>
            <div class="grid grid-cols-12 px-3.5 py-2 gap-2">
                <span class="col-span-5 font-semibold text-slate-500 dark:text-slate-400">Tanggal Upload</span>
                <span class="col-span-7 font-mono-num text-slate-700 dark:text-slate-200">{{ formatIndo($memo->tanggal_im) }}</span>
            </div>
            <div class="grid grid-cols-12 px-3.5 py-2 gap-2 items-center">
                <span class="col-span-5 font-semibold text-slate-500 dark:text-slate-400">Berlaku Dari</span>
                <div class="col-span-7">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num {{ $isAktif ? 'bg-blue-50 text-[#284c9a] dark:bg-blue-950/50 dark:text-blue-300 border border-blue-200 dark:border-blue-800' : 'bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-400 border border-rose-200 dark:border-rose-900' }}">
                        {{ $memo->berlaku_dari ? formatIndo($memo->berlaku_dari) : formatIndo($memo->tanggal_im) }}
                    </span>
                </div>
            </div>
            <div class="grid grid-cols-12 px-3.5 py-2 gap-2 items-center">
                <span class="col-span-5 font-semibold text-slate-500 dark:text-slate-400">Berlaku Sampai</span>
                <div class="col-span-7">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num {{ $isAktif ? 'bg-blue-50 text-[#284c9a] dark:bg-blue-950/50 dark:text-blue-300 border border-blue-200 dark:border-blue-800' : 'bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-400 border border-rose-200 dark:border-rose-900' }}">
                        {{ $memo->berlaku_sampai ? formatIndo($memo->berlaku_sampai) : 'Tidak Ditentukan' }}
                    </span>
                </div>
            </div>
            <div class="grid grid-cols-12 px-3.5 py-2 gap-2 items-center">
                <span class="col-span-5 font-semibold text-slate-500 dark:text-slate-400">Status</span>
                <div class="col-span-7 flex flex-wrap items-center gap-1.5">
                    @if ($isAktif)
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900">
                            <i data-lucide="thumbs-up" class="w-3 h-3"></i>
                            Aktif
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                            <i data-lucide="thumbs-down" class="w-3 h-3"></i>
                            Non Aktif
                        </span>
                    @endif

                    @if ($isExpired)
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-400 border border-rose-200 dark:border-rose-900">
                            <i data-lucide="alert-triangle" class="w-3 h-3"></i>
                            Expired
                        </span>
                    @endif
                </div>
            </div>
            <div class="grid grid-cols-12 px-3.5 py-2 gap-2">
                <span class="col-span-5 font-semibold text-slate-500 dark:text-slate-400">Keterangan</span>
                <span class="col-span-7 text-slate-700 dark:text-slate-200">{{ $memo->keterangan ?? '-' }}</span>
            </div>
        </div>
    </div>

    <!-- File Preview -->
    <div class="lg:col-span-7 rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden bg-white dark:bg-slate-900">
        <div class="px-3.5 py-2 bg-[#1e3a78] text-white flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <i data-lucide="file-text" class="w-3.5 h-3.5 text-blue-200"></i>
                <span class="text-xs font-bold">Dokumen PDF</span>
            </div>
            @if ($memo->file_im)
                <a href="{{ Storage::url('internal_memo/' . $memo->file_im) }}" target="_blank"
                   class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-white/15 hover:bg-white/25 text-white text-[11px] font-semibold transition">
                    <i data-lucide="external-link" class="w-3 h-3"></i>
                    <span>Buka Tab Baru</span>
                </a>
            @endif
        </div>
        @if ($memo->file_im)
            <iframe src="{{ Storage::url('internal_memo/' . $memo->file_im) }}" class="w-full h-[430px] border-0 bg-slate-100 dark:bg-slate-950"></iframe>
        @else
            <div class="flex flex-col items-center justify-center py-16 px-4 text-center text-slate-400 dark:text-slate-500 gap-2">
                <i data-lucide="file-x" class="w-9 h-9 stroke-1 text-slate-300 dark:text-slate-600"></i>
                <span class="text-xs font-medium">File memo tidak tersedia</span>
            </div>
        @endif
    </div>
</div>
