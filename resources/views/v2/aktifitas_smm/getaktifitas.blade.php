@php
    $lat_start = '';
    $long_start = '';
@endphp

@forelse ($aktifitas as $d)
    @php
        if ($loop->first) {
            $jarak = isset($lokasi[0], $lokasi[1]) && !empty($d->latitude) && !empty($d->longitude)
                ? hitungjarak($lokasi[0], $lokasi[1], $d->latitude, $d->longitude)
                : 0;
            $totaljarak = $jarak / 1000;
        } else {
            $jarak = !empty($lat_start) && !empty($long_start) && !empty($d->latitude) && !empty($d->longitude)
                ? hitungjarak($lat_start, $long_start, $d->latitude, $d->longitude)
                : 0;
            $totaljarak = $jarak / 1000;
        }
    @endphp

    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs p-3 transition hover:border-slate-300 dark:hover:border-slate-700">
        <div class="flex items-start gap-3">
            <!-- Thumbnail Foto -->
            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-lg overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 shrink-0">
                @if (!empty($d->foto))
                    @php
                        $path = Storage::url('uploads/aktifitas_smm/' . $d->foto);
                    @endphp
                    <a href="{{ url($path) }}" target="_blank" title="Lihat Foto">
                        <img src="{{ url($path) }}" class="w-full h-full object-cover" alt="Foto Aktifitas">
                    </a>
                @else
                    <img src="{{ asset('assets/img/marker/default.png') }}" class="w-full h-full object-cover" alt="Default">
                @endif
            </div>

            <!-- Detail Konten -->
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-[#284c9a]/10 text-[#284c9a] dark:bg-blue-500/15 dark:text-blue-300 font-mono-num">
                        <i data-lucide="clock" class="w-3 h-3 shrink-0"></i>
                        <span>{{ DateToIndo($d->tanggal) }} • {{ !empty($d->created_at) ? date('H:i', strtotime($d->created_at)) : '-' }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/60 font-mono-num">
                        <i data-lucide="navigation" class="w-3 h-3 shrink-0"></i>
                        <span>{{ formatAngka($totaljarak) }} Km</span>
                    </span>
                </div>

                <p class="mt-1.5 text-xs font-medium text-slate-800 dark:text-slate-100 leading-relaxed break-words">
                    {{ $d->keterangan ?? '-' }}
                </p>

                @if (!empty($d->latitude) && !empty($d->longitude))
                    <div class="mt-1.5 flex items-center gap-1 text-[10px] text-slate-400 font-mono-num min-w-0">
                        <i data-lucide="map-pin" class="w-3 h-3 shrink-0 text-slate-400"></i>
                        <span class="truncate">{{ $d->latitude }}, {{ $d->longitude }}</span>
                    </div>
                @endif
            </div>

            <!-- Tombol Hapus -->
            <button type="button"
                class="btn-delete-aktifitas w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/40 dark:hover:bg-rose-900/60 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0 transition"
                data-kode="{{ $d->kode_aktifitas }}"
                title="Hapus Aktifitas">
                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
            </button>
        </div>
    </div>

    @php
        $lat_start = $d->latitude;
        $long_start = $d->longitude;
    @endphp
@empty
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs py-10 px-4 text-center">
        <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
            <i data-lucide="clipboard-list" class="w-5 h-5"></i>
        </div>
        <p class="text-xs font-bold text-slate-700 dark:text-slate-200">Belum ada aktifitas</p>
        <p class="text-[11px] text-slate-400 mt-0.5">Tidak ada catatan aktifitas pada tanggal yang dipilih.</p>
    </div>
@endforelse
