<form action="{{ route('programikatan2027kat2.updatepelanggan', [Crypt::encrypt($detail->no_pengajuan), Crypt::encrypt($detail->kode_pelanggan)]) }}"
    method="POST" class="space-y-3">
    @csrf
    @method('PUT')

    <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs">
        <div class="font-bold text-slate-800 dark:text-slate-100">{{ $detail->nama_pelanggan }}</div>
        <div class="text-[11px] text-slate-500 font-mono-num">{{ $detail->kode_pelanggan }}</div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
        <div>
            <label class="block text-[10px] font-bold text-slate-500 mb-0.5">BR 20</label>
            <input type="number" step="0.01" min="0" name="qty_br20" value="{{ $detail->qty_br20 }}"
                class="w-full h-[34px] px-2 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num font-bold">
        </div>
        <div>
            <label class="block text-[10px] font-bold text-slate-500 mb-0.5">BR 500</label>
            <input type="number" step="0.01" min="0" name="qty_br500" value="{{ $detail->qty_br500 }}"
                class="w-full h-[34px] px-2 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num font-bold">
        </div>
        <div>
            <label class="block text-[10px] font-bold text-slate-500 mb-0.5">SC</label>
            <input type="number" step="0.01" min="0" name="qty_sc" value="{{ $detail->qty_sc }}"
                class="w-full h-[34px] px-2 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num font-bold">
        </div>
        <div>
            <label class="block text-[10px] font-bold text-slate-500 mb-0.5">SP8</label>
            <input type="number" step="0.01" min="0" name="qty_sp8" value="{{ $detail->qty_sp8 }}"
                class="w-full h-[34px] px-2 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num font-bold">
        </div>
        <div>
            <label class="block text-[10px] font-bold text-slate-500 mb-0.5">CO2</label>
            <input type="number" step="0.01" min="0" name="qty_co2" value="{{ $detail->qty_co2 }}"
                class="w-full h-[34px] px-2 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num font-bold">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-200">
            <input type="checkbox" name="is_new_outlet" value="1" {{ $detail->is_new_outlet ? 'checked' : '' }} class="rounded border-slate-300 text-[#284c9a]">
            <span>New Outlet (Proporsional)</span>
        </label>
        <select name="bulan_daftar" class="h-[34px] px-2 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-bold">
            @foreach ([1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni'] as $m => $nm)
                <option value="{{ $m }}" {{ (int)$detail->bulan_daftar === $m ? 'selected' : '' }}>Daftar Bulan {{ $nm }}</option>
            @endforeach
        </select>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">TOP (Maks 35 Hari)</label>
            <input type="number" name="top" min="1" max="35" value="{{ $detail->top }}" required
                class="w-full h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-mono-num font-bold">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Metode Pembayaran</label>
            <select name="metode_pembayaran" required class="w-full h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-bold">
                <option value="TF" {{ $detail->metode_pembayaran === 'TF' ? 'selected' : '' }}>Transfer (TF)</option>
                <option value="TN" {{ $detail->metode_pembayaran === 'TN' ? 'selected' : '' }}>Tunai (TN)</option>
                <option value="VC" {{ $detail->metode_pembayaran === 'VC' ? 'selected' : '' }}>Voucher (VC)</option>
            </select>
        </div>
    </div>

    <div class="pt-2 flex justify-end gap-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="closeModalPesertaKat2()" class="h-[36px] px-4 rounded-lg border border-slate-200 text-xs font-bold text-slate-600 cursor-pointer">Batal</button>
        <button type="submit" class="h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold cursor-pointer">Simpan</button>
    </div>
</form>
