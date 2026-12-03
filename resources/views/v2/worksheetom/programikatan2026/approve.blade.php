<form action="{{ route('programikatan2026.storeapprove', Crypt::encrypt($programikatan->no_pengajuan)) }}" method="POST" id="formApprove2026V2" class="space-y-3.5">
    @csrf

    <!-- Executive Summary Strip -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-800/40 p-3 sm:p-3.5">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-2 mb-2.5 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-200">
                <i data-lucide="file-text" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
                <span>Ringkasan Pengajuan Program 2026</span>
            </div>
            <div class="flex items-center gap-1.5">
                @if (!empty($programikatan->semester))
                    <span class="px-2 py-0.5 rounded-md bg-sky-100 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300 text-[11px] font-bold">
                        Semester {{ $programikatan->semester }}
                    </span>
                @endif
                <span class="px-2 py-0.5 rounded-md bg-[#284c9a] text-white text-[11px] font-bold font-mono-num">
                    #{{ $programikatan->no_pengajuan }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5 text-xs">
            <div>
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Tanggal</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ formatIndo($programikatan->tanggal) }}</span>
            </div>
            <div>
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Program</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ $programikatan->nama_program }}</span>
            </div>
            <div>
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Cabang</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ strtoupper($programikatan->kode_cabang) }}</span>
            </div>
            <div>
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Periode</span>
                <span class="font-bold text-slate-700 dark:text-slate-200 font-mono-num">{{ date('m/y', strtotime($programikatan->periode_dari)) }} - {{ date('m/y', strtotime($programikatan->periode_sampai)) }}</span>
            </div>
        </div>
    </div>

    <!-- Daftar Pelanggan Table -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden bg-white dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap text-xs">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="12" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 text-xs font-bold text-white">
                                    <i data-lucide="users" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span>Daftar Pelanggan</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-white/15 text-[11px] font-bold font-mono-num">
                                    {{ $detail->count() }} Pelanggan
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-2 px-3 border-r border-white/10 text-center">No</th>
                        <th class="py-2 px-3 border-r border-white/10">Kode</th>
                        <th class="py-2 px-3 border-r border-white/10 min-w-[160px]">Nama Pelanggan</th>
                        <th class="py-2 px-3 border-r border-white/10 text-center">Rata-Rata</th>
                        <th class="py-2 px-3 border-r border-white/10 text-center">Target (Tambahan)</th>
                        <th class="py-2 px-3 border-r border-white/10 text-center">Total</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Ach (%)</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">TOP</th>
                        <th class="py-2 px-3 border-r border-white/10">Metode</th>
                        <th class="py-2 px-3 border-r border-white/10 text-right">Pencairan</th>
                        <th class="py-2 px-3 border-r border-white/10 text-center">Doc</th>
                        <th class="py-2 px-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                    @php
                        $metode_pembayaran = [
                            'TN' => 'Tunai',
                            'TF' => 'Transfer',
                            'VC' => 'Voucher',
                        ];
                    @endphp
                    @forelse ($detail as $d)
                        @php
                            $kenaikan = $d->qty_target;
                            $persentase = $d->qty_avg == 0 ? 0 : ($kenaikan / $d->qty_avg) * 100;
                        @endphp
                        <tr class="hover:bg-slate-50/90 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-500">{{ $loop->iteration }}</td>
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ $d->kode_pelanggan }}</td>
                            <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d->nama_pelanggan }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->qty_avg) }}</td>
                            <td class="py-1.5 px-3 text-center">
                                <span class="px-2 py-0.5 rounded-md bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-300 font-mono-num font-bold">{{ formatAngka($d->qty_target) }}</span>
                            </td>
                            <td class="py-1.5 px-3 text-center font-mono-num font-bold text-slate-700 dark:text-slate-200">{{ formatAngka($d->qty_avg + $d->qty_target) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold {{ $persentase >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                {{ formatAngkaDesimal($persentase) }}%
                            </td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ $d->top }}</td>
                            <td class="py-1.5 px-3 text-slate-700 dark:text-slate-200">{{ $metode_pembayaran[$d->metode_pembayaran] ?? $d->metode_pembayaran }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d->periode_pencairan) }} Bulan</td>
                            <td class="py-1.5 px-3 text-center">
                                @if ($d->file_doc != null)
                                    <a href="/storage/programikatan2026/{{ $d->file_doc }}" target="_blank" title="Lihat Dokumen"
                                       class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400 hover:bg-sky-100 transition">
                                        <i data-lucide="file-text" class="w-3 h-3"></i>
                                    </a>
                                @else
                                    <span class="text-slate-300 dark:text-slate-600">-</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <button type="button" title="Detail Target"
                                    class="btnDetailTarget w-6 h-6 rounded-md bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 hover:bg-blue-100 inline-flex items-center justify-center transition cursor-pointer"
                                    kode_pelanggan="{{ Crypt::encrypt($d->kode_pelanggan) }}"
                                    no_pengajuan="{{ Crypt::encrypt($d->no_pengajuan) }}">
                                    <i data-lucide="list" class="w-3 h-3"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="py-6 text-center text-xs text-slate-400">Belum ada detail pelanggan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @php
        $user = auth()->user();
        $showCancel = false;
        if ($user->hasRole('operation manager') && !empty($programikatan->om)) {
            $showCancel = true;
        } elseif ($user->hasRole('regional sales manager') && !empty($programikatan->rsm)) {
            $showCancel = true;
        } elseif ($user->hasRole('gm marketing') && !empty($programikatan->gm)) {
            $showCancel = true;
        } elseif ($user->hasRole('direktur') && !empty($programikatan->direktur)) {
            $showCancel = true;
        }
    @endphp

    <!-- Right-Aligned Action Buttons -->
    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800 flex-wrap">
        <button type="button" onclick="$('#modalApproveAjuan2026').addClass('hidden'); $('#modalContentApproveAjuan2026').html('');"
            class="inline-flex items-center justify-center h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-bold transition cursor-pointer">
            Tutup
        </button>

        @if ($showCancel || $user->hasRole('super admin'))
            <button type="submit" name="cancel" value="1"
                class="btnApprove2026Action inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                <span>Batalkan</span>
            </button>
        @endif

        <button type="submit" name="decline" value="1"
            class="btnApprove2026Action inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="thumbs-down" class="w-3.5 h-3.5"></i>
            <span>Tolak</span>
        </button>

        <button type="submit"
            class="btnApprove2026Action inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="thumbs-up" class="w-3.5 h-3.5"></i>
            <span>Approve</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        $("#formApprove2026V2").on("submit", function() {
            const $btns = $(this).find(".btnApprove2026Action");
            setTimeout(function() {
                $btns.prop("disabled", true).addClass("opacity-75 cursor-not-allowed pointer-events-none");
            }, 10);
        });
    });
</script>
