@php
    $total_reward = 0;
    $status = 0;
@endphp
@foreach ($peserta as $d)
    @php
        $achieved = $d->jml_dus >= $d->qty_target;
        $rowClass = $achieved
            ? 'bg-emerald-50/75 dark:bg-emerald-950/30 text-emerald-950 dark:text-emerald-100'
            : 'bg-rose-50/75 dark:bg-rose-950/30 text-rose-950 dark:text-rose-100';

        $bb_dep = ['PRIK004', 'PRIK001'];
        if ($achieved) {
            $reward_tunai = in_array($d->kode_program, $bb_dep) ? ($d->budget_rsm + $d->budget_gm) * $d->jml_tunai : $d->reward * $d->jml_tunai;
            $reward_kredit = $d->reward * $d->jml_kredit;
            $reward = $reward_tunai + $reward_kredit;
        } else {
            $reward_tunai = 0;
            $reward_kredit = 0;
            $reward = 0;
        }
        $reward = $reward > 1000000 && !in_array($d->kode_program, $bb_dep) ? 1000000 : $reward;
        $total_reward += $reward;
        $status = $reward == 0 ? 0 : 1;
        $reward_tunai = $reward > 1000000 && !in_array($d->kode_program, $bb_dep) ? 1000000 : $reward_tunai;
        $reward_kredit = $reward > 1000000 && !in_array($d->kode_program, $bb_dep) ? 1000000 : $reward_kredit;
    @endphp

    <tr class="{{ $rowClass }} transition-colors">
        <td class="py-1.5 px-3 text-center font-mono-num">
            {{ $loop->iteration }} <span class="text-[10px] opacity-70">{{ $d->kode_program }}</span>
        </td>
        <td class="py-1.5 px-3 font-mono-num font-bold">
            <input type="hidden" name="kode_pelanggan[{{ $loop->index }}]" value="{{ $d->kode_pelanggan }}">
            <input type="hidden" name="status[{{ $loop->index }}]" value="{{ $status }}">
            {{ $d->kode_pelanggan }}
        </td>
        <td class="py-1.5 px-3 font-semibold">{{ $d->nama_pelanggan }}</td>
        <td class="py-1.5 px-3 text-center font-mono-num">{{ formatAngka($d->qty_target) }}</td>
        <td class="py-1.5 px-3 text-right font-mono-num">{{ formatAngka($d->budget_smm) }}</td>
        <td class="py-1.5 px-3 text-right font-mono-num">{{ formatAngka($d->budget_rsm) }}</td>
        <td class="py-1.5 px-3 text-right font-mono-num">{{ formatAngka($d->budget_gm) }}</td>
        <td class="py-1.5 px-3 text-right font-mono-num">
            <input type="hidden" name="qty_tunai[{{ $loop->index }}]" value="{{ $d->jml_tunai }}">
            {{ formatAngka($d->jml_tunai) }}
        </td>
        <td class="py-1.5 px-3 text-right font-mono-num">
            <input type="hidden" name="qty_kredit[{{ $loop->index }}]" value="{{ $d->jml_kredit }}">
            {{ formatAngka($d->jml_kredit) }}
        </td>
        <td class="py-1.5 px-3 text-right font-mono-num font-bold">
            <input type="hidden" name="jumlah[{{ $loop->index }}]" value="{{ $d->jml_dus }}">
            {{ formatAngka($d->jml_dus) }}
        </td>
        <td class="py-1.5 px-3 text-right font-mono-num">
            <input type="hidden" name="reward_tunai[{{ $loop->index }}]" value="{{ $reward_tunai }}">
            {{ formatAngka($reward_tunai) }}
        </td>
        <td class="py-1.5 px-3 text-right font-mono-num">
            <input type="hidden" name="reward_kredit[{{ $loop->index }}]" value="{{ $reward_kredit }}">
            {{ formatAngka($reward_kredit) }}
        </td>
        <td class="py-1.5 px-3 text-right font-mono-num font-bold">
            <input type="hidden" name="total_reward[{{ $loop->index }}]" value="{{ $reward }}">
            {{ formatAngka($reward) }}
        </td>
        <td class="py-1 px-2">
            @if ($achieved)
                <select name="status_pencairan[{{ $loop->index }}]" id="status_pencairan"
                    class="h-[30px] px-2 rounded-md border border-emerald-300 dark:border-emerald-700 bg-white dark:bg-slate-800 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
                    @if ($reward >= 100000)
                        <option value="1">Cairkan</option>
                    @endif
                    <option value="0">Simpan</option>
                </select>
            @else
                <input type="hidden" name="status_pencairan[{{ $loop->index }}]" value="0">
                <span class="text-[11px] opacity-60">-</span>
            @endif
        </td>
        <td class="py-1.5 px-3 text-center">
            @if ($achieved)
                <input class="checkpelanggan w-4 h-4 rounded border-slate-300 text-[#284c9a] focus:ring-[#284c9a] cursor-pointer"
                    name="checkpelanggan[{{ $loop->index }}]" value="1" type="checkbox">
            @else
                <input class="checkpelanggan pelangganna" name="checkpelanggan[{{ $loop->index }}]" value="1" type="checkbox" checked>
            @endif
        </td>
    </tr>
@endforeach

<script>
    $(function() {
        $(".pelangganna").hide();
    });
</script>
