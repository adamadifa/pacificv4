@if (!empty($d->posisi_ajuan) && $d->status == 0)
    <div class="inline-flex items-center gap-1">
        <span class="px-2 py-0.5 rounded bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 text-[10.5px] font-bold uppercase" title="{{ strtoupper($d->posisi_ajuan) }}">
            {{ strtoupper(singkatString($d->posisi_ajuan) == 'AMH' ? 'HRD' : singkatString($d->posisi_ajuan)) }}
        </span>
        @if (auth()->user()->hasRole('super admin'))
            <button type="button" onclick="openEditPosisiIzin('{{ $jenis }}', '{{ Crypt::encrypt($kode) }}')"
                class="w-5 h-5 rounded bg-indigo-50 hover:bg-indigo-100 text-indigo-600 inline-flex items-center justify-center transition cursor-pointer"
                title="Pindah Posisi Ajuan">
                <i data-lucide="arrow-right-left" class="w-3 h-3"></i>
            </button>
        @endif
    </div>
@elseif ($d->status == 1)
    <span class="px-2 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 text-[10.5px] font-bold">
        SELESAI
    </span>
@else
    <div class="inline-flex items-center gap-1">
        @if (empty($d->head))
            <span class="px-2 py-0.5 rounded bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 text-[10.5px] font-bold">HEAD</span>
        @elseif(!empty($d->head) && empty($d->hrd))
            <span class="px-2 py-0.5 rounded bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300 text-[10.5px] font-bold">HRD</span>
        @elseif(!empty($d->head) && !empty($d->hrd) && ($d->forward_to_direktur ?? '0') == '0')
            <span class="px-2 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 text-[10.5px] font-bold">HRD</span>
        @elseif(!empty($d->head) && !empty($d->hrd) && ($d->forward_to_direktur ?? '0') == '1' && ($d->direktur ?? '0') == '0')
            <span class="px-2 py-0.5 rounded bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 text-[10.5px] font-bold">DIREKTUR</span>
        @elseif(!empty($d->head) && !empty($d->hrd) && ($d->forward_to_direktur ?? '0') == '1' && ($d->direktur ?? '0') == '1')
            <span class="px-2 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 text-[10.5px] font-bold">DIREKTUR</span>
        @endif
        @if (auth()->user()->hasRole('super admin'))
            <button type="button" onclick="openEditPosisiIzin('{{ $jenis }}', '{{ Crypt::encrypt($kode) }}')"
                class="w-5 h-5 rounded bg-indigo-50 hover:bg-indigo-100 text-indigo-600 inline-flex items-center justify-center transition cursor-pointer"
                title="Pindah Posisi Ajuan">
                <i data-lucide="arrow-right-left" class="w-3 h-3"></i>
            </button>
        @endif
    </div>
@endif
