<form action="{{ route('pencairanprogramikatan2027.storepelanggan', Crypt::encrypt($pencairan->kode_pencairan)) }}" method="POST" class="space-y-3">
    @csrf

    <div class="p-3 rounded-lg bg-blue-50/70 dark:bg-blue-950/30 border border-blue-200/80 text-[11px] text-slate-700 dark:text-slate-300 flex items-center justify-between">
        <span>Menampilkan peserta yang sudah disetujui di cabang <strong>{{ textUpperCase($pencairan->nama_cabang) }}</strong> (Semester {{ $pencairan->semester }} / {{ $pencairan->tahun }}) dan belum dicairkan.</span>
        <label class="inline-flex items-center gap-1.5 font-bold text-[#284c9a] cursor-pointer whitespace-nowrap ml-3">
            <input type="checkbox" id="checkAllPc2027" class="rounded border-slate-300 text-[#284c9a]">
            <span>Pilih Semua</span>
        </label>
    </div>

    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">
        <div class="overflow-x-auto max-h-[380px]">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-2 px-3 text-center">Pilih</th>
                        <th class="py-2 px-3">Kode</th>
                        <th class="py-2 px-3">Nama Pelanggan</th>
                        <th class="py-2 px-3 text-right">Baseline</th>
                        <th class="py-2 px-3 text-right">Growth Awal</th>
                        <th class="py-2 px-3 text-right">Omzet Sah</th>
                        <th class="py-2 px-3 text-right">Telat TOP</th>
                        <th class="py-2 px-3 text-right">Growth Tercapai</th>
                        <th class="py-2 px-3 text-center">Status</th>
                        <th class="py-2 px-3 text-right">Reward Hitung</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                    @forelse ($peserta as $p)
                        <tr class="hover:bg-slate-50/90">
                            <td class="py-1.5 px-3 text-center">
                                <input type="checkbox" name="kode_pelanggan[]" value="{{ $p->kode_pelanggan }}"
                                    class="chk-pc2027 rounded border-slate-300 text-[#284c9a]" {{ $p->reward_hitung > 0 ? 'checked' : '' }}>
                            </td>
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a]">{{ $p->kode_pelanggan }}</td>
                            <td class="py-1.5 px-3 font-semibold">{{ $p->nama_pelanggan }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num">{{ formatAngka($p->baseline_omzet) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num">{{ formatAngka($p->growth_target) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold">{{ formatAngka($p->realisasi_omzet_sah) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num text-rose-600">{{ formatAngka($p->realisasi_omzet_melebihi_top) }}</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-blue-700">{{ formatAngka($p->growth_tercapai) }}</td>
                            <td class="py-1.5 px-3 text-center">
                                @php
                                    $badge = match($p->status_pencapaian) {
                                        'Lampaui Target' => 'bg-emerald-50 text-emerald-700',
                                        'Sesuai Target' => 'bg-blue-50 text-blue-700',
                                        'Turun Tier' => 'bg-amber-50 text-amber-700',
                                        'Proporsional' => 'bg-indigo-50 text-indigo-700',
                                        default => 'bg-rose-50 text-rose-700',
                                    };
                                @endphp
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $badge }}">{{ $p->status_pencapaian }}</span>
                            </td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-black text-emerald-600">{{ formatAngka($p->reward_hitung) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-8 text-center text-xs text-slate-400">
                                Tidak ada peserta yang siap dicairkan. Pastikan pengajuan sudah disetujui.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
        <button type="button" onclick="$('#modalSetPc2027').addClass('hidden').removeClass('flex')"
            class="h-[36px] px-4 rounded-lg border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-100 transition cursor-pointer">
            Batal
        </button>
        @if ($peserta->isNotEmpty())
            <button type="submit"
                class="h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-xs transition cursor-pointer">
                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                <span>Tambahkan ke Pencairan</span>
            </button>
        @endif
    </div>
</form>

<script>
    $('#checkAllPc2027').on('change', function() {
        $('.chk-pc2027').prop('checked', $(this).is(':checked'));
    });
</script>
