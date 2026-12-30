<form action="{{ route('programikatan2027.updatepelanggan', [Crypt::encrypt($detail->no_pengajuan), Crypt::encrypt($detail->kode_pelanggan)]) }}"
    method="POST" id="formEditPelanggan2027" class="space-y-3">
    @csrf
    @method('PUT')

    <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 text-xs">
        <div class="font-bold text-slate-800 dark:text-slate-100">{{ $detail->kode_pelanggan }} — {{ $detail->nama_pelanggan }}</div>
        <div class="text-[11px] text-slate-500 mt-0.5">Baseline Histori Jul–Des 2026: <span class="font-mono-num font-bold text-slate-700 dark:text-slate-200">Rp {{ formatAngka($detail->baseline_omzet) }}</span></div>
    </div>

    <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700">
        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-200 cursor-pointer">
            <input type="checkbox" name="is_new_outlet" id="is_new_outlet_edit27" value="1" {{ $detail->is_new_outlet ? 'checked' : '' }}
                class="rounded border-slate-300 text-[#284c9a] focus:ring-[#284c9a]">
            <span>New Outlet (Baseline Rp 0)</span>
        </label>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 items-start">
        <div>
            <label for="growth_target_edit27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Target Growth (6 Bln) <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
                </div>
                <select name="growth_target" id="growth_target_edit27"
                    class="w-full h-[36px] pl-8 pr-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-mono-num font-bold text-slate-700 dark:text-slate-200">
                    @foreach ($growth_tiers as $gt)
                        <option value="{{ $gt }}" {{ (int)$detail->growth_target === (int)$gt ? 'selected' : '' }}>Rp {{ formatAngka($gt) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label for="total_target_omzet_edit27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Total Target Omzet 6 Bln
            </label>
            <input type="text" id="total_target_omzet_edit27" readonly value="{{ formatAngka($detail->total_target_omzet) }}"
                class="w-full h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs text-right font-mono-num font-bold text-slate-800 dark:text-slate-100">
        </div>
        <div>
            <label for="reward_estimasi_edit27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Estimasi Reward (1 Semester)
            </label>
            <input type="text" id="reward_estimasi_edit27" readonly value="{{ formatAngka($detail->reward_estimasi) }}"
                class="w-full h-[36px] px-3 rounded-lg border border-emerald-200 dark:border-emerald-800 bg-emerald-50/70 dark:bg-emerald-950/40 text-xs text-right font-mono-num font-black text-emerald-700 dark:text-emerald-400">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
        <div>
            <label for="top_edit27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                TOP (Maks 35 Hari) <span class="text-rose-500">*</span>
            </label>
            <input type="number" name="top" id="top_edit27" value="{{ $detail->top }}" min="0" max="35"
                class="w-full h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-mono-num">
        </div>
        <div>
            <label for="metode_pembayaran_edit27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Metode Pembayaran <span class="text-rose-500">*</span>
            </label>
            <select name="metode_pembayaran" id="metode_pembayaran_edit27"
                class="w-full h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                <option value="TF" {{ $detail->metode_pembayaran === 'TF' ? 'selected' : '' }}>Transfer Rekening (TF)</option>
                <option value="TN" {{ $detail->metode_pembayaran === 'TN' ? 'selected' : '' }}>Tunai (TN)</option>
            </select>
        </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="closeModalSet2027()"
            class="h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 text-xs font-bold hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer">
            Batal
        </button>
        <button type="submit"
            class="h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-xs transition cursor-pointer">
            <i data-lucide="save" class="w-3.5 h-3.5"></i>
            <span>Simpan Perubahan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const baselineTiers = @json($baseline_tiers);
        const rewardMatrix = @json($reward_matrix);
        const rawBaseline = {{ (int) $detail->baseline_omzet }};

        function fmtRp(num) { return Number(num || 0).toLocaleString('id-ID'); }
        function resolveTier(omzet, isNew) {
            if (isNew || omzet < 3000000) return 0;
            for (const [idx, range] of Object.entries(baselineTiers)) {
                if (Number(idx) === 0) continue;
                if (omzet >= range.min && (range.max === null || omzet <= range.max)) return Number(idx);
            }
            return 12;
        }
        function recalcEdit2027() {
            const isNew = $('#is_new_outlet_edit27').is(':checked');
            const effectiveBaseline = isNew ? 0 : rawBaseline;
            const tier = resolveTier(effectiveBaseline, isNew);
            const growth = Number($('#growth_target_edit27').val() || 3000000);
            const reward = (rewardMatrix[tier] && rewardMatrix[tier][growth]) ? rewardMatrix[tier][growth] : 0;
            $('#total_target_omzet_edit27').val(fmtRp(effectiveBaseline + growth));
            $('#reward_estimasi_edit27').val(fmtRp(reward));
        }

        $('#is_new_outlet_edit27, #growth_target_edit27').on('change', recalcEdit2027);
    });
</script>
