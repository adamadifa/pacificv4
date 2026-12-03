@php
    $total_reward = 0;
    $status = 0;
@endphp
@foreach ($peserta as $d)
    @php
        $total_target_pencapaian = ($d->avg + $d->target_perbulan);
        if ($d->jml_dus >= $total_target_pencapaian) {
            $cardStyle = 'bg-emerald-600 text-white border-emerald-700';
            $mutedClass = 'text-white/75';
            $badgeClass = 'bg-white text-emerald-700';
        } elseif ($d->jml_dus >= $d->avg) {
            $cardStyle = 'bg-[#284c9a] text-white border-[#1e3a78]';
            $mutedClass = 'text-white/75';
            $badgeClass = 'bg-white text-[#284c9a]';
        } elseif ($d->jml_dus >= ($d->avg - ($d->avg * 0.10))) {
            $cardStyle = 'bg-amber-400 text-slate-900 border-amber-500';
            $mutedClass = 'text-slate-800/75';
            $badgeClass = 'bg-white text-amber-800';
        } else {
            $cardStyle = 'bg-rose-600 text-white border-rose-700';
            $mutedClass = 'text-white/75';
            $badgeClass = 'bg-white text-rose-700';
        }

        $reward_tunai = $d->calculated_reward_tunai;
        $reward_kredit = $d->calculated_reward_kredit;
        $reward = $d->calculated_reward_total;
        $status = $reward == 0 ? 0 : 1;
    @endphp

    <div class="card rounded-xl border p-3 shadow-2xs {{ $cardStyle }}">
        <input type="hidden" name="kode_pelanggan[{{ $loop->index }}]" value="{{ $d->kode_pelanggan }}" class="input-pencairan" disabled>
        <input type="hidden" name="status[{{ $loop->index }}]" value="{{ $status }}" class="input-pencairan" disabled>
        <input type="hidden" name="qty_tunai[{{ $loop->index }}]" value="0" class="input-pencairan" disabled>
        <input type="hidden" name="qty_kredit[{{ $loop->index }}]" value="0" class="input-pencairan" disabled>
        <input type="hidden" name="jumlah[{{ $loop->index }}]" value="{{ $d->jml_dus }}" class="input-pencairan" disabled>
        <input type="hidden" name="reward_tunai[{{ $loop->index }}]" value="0" class="input-pencairan" disabled>
        <input type="hidden" name="reward_kredit[{{ $loop->index }}]" value="0" class="input-pencairan" disabled>
        <input type="hidden" name="total_reward[{{ $loop->index }}]" value="{{ $reward }}" class="input-pencairan" disabled>
        <input type="hidden" name="rate[{{ $loop->index }}]" value="{{ $d->reward_rate }}" class="input-pencairan" disabled>
        <input type="hidden" name="status_pencairan[{{ $loop->index }}]" value="{{ $reward >= 100000 ? 1 : 0 }}" class="input-pencairan" disabled>
        <input type="hidden" name="kredit_melebihi_top[{{ $loop->index }}]" value="{{ $d->jml_kredit_melebihi_top ?? 0 }}" class="input-pencairan" disabled>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-center text-xs">
            <!-- Pelanggan -->
            <div class="lg:col-span-4 flex items-center gap-2.5 min-w-0">
                <span class="px-2 py-0.5 rounded-md {{ $badgeClass }} text-[10.5px] font-bold font-mono-num shrink-0">
                    {{ $loop->iteration }} &bull; {{ $d->kode_program }}
                </span>
                <div class="min-w-0">
                    <div class="font-bold truncate">{{ $d->nama_pelanggan }}</div>
                    <div class="text-[11px] font-mono-num {{ $mutedClass }}">{{ $d->kode_pelanggan }}</div>
                </div>
            </div>

            <!-- Target -->
            <div class="lg:col-span-4 grid grid-cols-4 gap-2 text-center">
                <div>
                    <span class="block font-bold font-mono-num">{{ formatAngka($d->avg) }}</span>
                    <span class="text-[9.5px] uppercase font-bold {{ $mutedClass }}">Avg</span>
                </div>
                <div>
                    <span class="block font-bold font-mono-num">{{ formatAngka($d->kenaikan_per_bulan) }}</span>
                    <span class="text-[9.5px] uppercase font-bold {{ $mutedClass }}">Incr</span>
                </div>
                <div>
                    <span class="block font-bold font-mono-num">{{ formatAngka($d->target_perbulan) }}</span>
                    <span class="text-[9.5px] uppercase font-bold {{ $mutedClass }}">Target</span>
                </div>
                <div>
                    <span class="block font-black font-mono-num">{{ formatAngka($total_target_pencapaian) }}</span>
                    <span class="text-[9.5px] uppercase font-bold {{ $mutedClass }}">Total</span>
                </div>
            </div>

            <!-- Realisasi & Reward -->
            <div class="lg:col-span-3 grid grid-cols-2 gap-2 text-center">
                <div>
                    <span class="block font-black font-mono-num">{{ empty($d->jml_dus) ? '0' : formatAngka($d->jml_dus) }}</span>
                    @if (($d->jml_kredit_melebihi_top ?? 0) > 0)
                        <span class="block text-[10px] font-bold font-mono-num">-{{ formatAngka($d->jml_kredit_melebihi_top) }}</span>
                    @endif
                    <span class="text-[9.5px] uppercase font-bold {{ $mutedClass }}">Realisasi</span>
                </div>
                <div>
                    <span class="block font-black font-mono-num">{{ empty($reward) ? '0' : formatAngka($reward) }}</span>
                    <span class="text-[9.5px] font-semibold {{ $mutedClass }}">Rate: {{ formatAngka($d->reward_rate) }}</span>
                </div>
            </div>

            <!-- Checkbox -->
            <div class="lg:col-span-1 flex justify-end">
                @if ($reward > 0)
                    <input class="checkpelanggan w-4 h-4 rounded border-white/50 text-[#284c9a] focus:ring-white cursor-pointer"
                           name="checkpelanggan[{{ $loop->index }}]" value="1" type="checkbox">
                @else
                    <input class="checkpelanggan pelangganna" name="checkpelanggan[{{ $loop->index }}]" value="1" type="checkbox" checked>
                @endif
            </div>
        </div>
    </div>
@endforeach

<script>
    $(function() {
        $(".pelangganna").hide();

        function toggleInputs(checkbox) {
            let card = checkbox.closest(".card");
            let isChecked = checkbox.is(":checked");

            if (checkbox.hasClass("pelangganna")) {
                checkbox.prop("disabled", true);
                card.find(".input-pencairan").prop("disabled", true);
            } else {
                card.find(".input-pencairan").prop("disabled", !isChecked);
            }
        }

        $(".checkpelanggan").each(function() {
            toggleInputs($(this));
        });

        $(document).off("change.pencairan2026", ".checkpelanggan").on("change.pencairan2026", ".checkpelanggan", function() {
            toggleInputs($(this));
        });
    });
</script>
