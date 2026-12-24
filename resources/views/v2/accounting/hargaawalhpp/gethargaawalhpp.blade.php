@foreach ($detail as $d)
    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
        <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">
            <input type="hidden" class="kode_produk" name="kode_produk[]" value="{{ $d->kode_produk }}">
            {{ $d->kode_produk }}
        </td>
        <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d->nama_produk }}</td>
        <td class="py-1.5 px-3 text-right">
            <input type="text" name="harga_awal[]" value="{{ formatAngka($d->harga_awal ?? 0) }}"
                class="number-separator w-full h-[30px] px-2.5 text-right text-xs font-mono-num font-bold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a]">
        </td>
    </tr>
@endforeach
<script>
    if (typeof easyNumberSeparator === 'function') {
        easyNumberSeparator({
            selector: '.number-separator',
            separator: '.',
            decimalSeparator: ',',
        });
    }
</script>
