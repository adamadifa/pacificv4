<form action="{{ route('programikatan2027.storepelanggan', Crypt::encrypt($ajuanprogramikatan->no_pengajuan)) }}"
    method="POST" id="formAddPelanggan2027" enctype="multipart/form-data" class="space-y-3">
    @csrf

    <!-- Pilih Pelanggan -->
    <div class="grid grid-cols-12 gap-2 items-start">
        <div class="col-span-10 sm:col-span-11">
            <label for="nama_pelanggan_add27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Pelanggan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <input type="hidden" name="kode_pelanggan" id="kode_pelanggan_add27">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="user" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" id="nama_pelanggan_add27" readonly placeholder="Klik tombol cari untuk memilih pelanggan..."
                    onclick="openPilihPelanggan2027()"
                    class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer">
            </div>
        </div>
        <div class="col-span-2 sm:col-span-1">
            <label class="block text-xs font-bold text-transparent mb-1 select-none pointer-events-none">&nbsp;</label>
            <button type="button" onclick="openPilihPelanggan2027()" title="Cari Pelanggan"
                class="w-full h-[36px] rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white flex items-center justify-center shadow-xs transition cursor-pointer">
                <i data-lucide="search" class="w-4 h-4"></i>
            </button>
        </div>
    </div>

    <!-- Baseline & Tier -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
        <div>
            <label for="baseline_omzet_add27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Baseline Omzet 6 Bln (Jul – Des 2026) <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="wallet" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="baseline_omzet" id="baseline_omzet_add27" readonly value="0"
                    class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs text-right font-mono-num font-bold text-slate-700 dark:text-slate-200 focus:outline-none">
            </div>
        </div>
        <div>
            <label for="baseline_tier_label_add27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Kategori Tier Baseline
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" id="baseline_tier_label_add27" readonly value="New Outlet"
                    class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs font-bold text-[#284c9a] dark:text-blue-400 focus:outline-none">
            </div>
        </div>
    </div>

    <!-- Rincian Perhitungan Baseline (Qty x Harga Baru) -->
    <div id="boxRincianBaseline2027" class="hidden rounded-lg border border-blue-200/80 dark:border-blue-900 bg-blue-50/40 dark:bg-blue-950/20 p-2.5 text-[11px] space-y-1.5">
        <div class="flex items-center justify-between font-bold text-[#284c9a] dark:text-blue-400">
            <span>Rincian Baseline (Qty Jul–Des 2026 × Harga Baru Aktif)</span>
            <span id="badgeKategoriHarga2027" class="px-2 py-0.5 rounded bg-[#284c9a] text-white text-[10px]"></span>
        </div>
        <div id="listRincianBaseline2027" class="grid grid-cols-1 sm:grid-cols-2 gap-1 text-slate-600 dark:text-slate-300"></div>
    </div>

    <!-- Flag New Outlet -->
    <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700">
        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-200 cursor-pointer">
            <input type="checkbox" name="is_new_outlet" id="is_new_outlet_add27" value="1"
                class="rounded border-slate-300 text-[#284c9a] focus:ring-[#284c9a]">
            <span>New Outlet (Baseline Rp 0)</span>
        </label>
    </div>

    <!-- Growth, Total Target, & Estimasi Reward -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 items-start">
        <div>
            <label for="growth_target_add27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Target Growth (6 Bln) <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
                </div>
                <select name="growth_target" id="growth_target_add27"
                    class="w-full h-[36px] pl-8 pr-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-mono-num font-bold text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
                    @foreach ($growth_tiers as $gt)
                        <option value="{{ $gt }}">Rp {{ formatAngka($gt) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label for="total_target_omzet_add27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Total Target Omzet 6 Bln
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="target" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" id="total_target_omzet_add27" readonly value="3.000.000"
                    class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs text-right font-mono-num font-bold text-slate-800 dark:text-slate-100 focus:outline-none">
            </div>
        </div>
        <div>
            <label for="reward_estimasi_add27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Estimasi Reward (1 Semester)
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-emerald-500 z-10">
                    <i data-lucide="coins" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" id="reward_estimasi_add27" readonly value="80.000"
                    class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-emerald-200 dark:border-emerald-800 bg-emerald-50/70 dark:bg-emerald-950/40 text-xs text-right font-mono-num font-black text-emerald-700 dark:text-emerald-400 focus:outline-none">
            </div>
        </div>
    </div>

    <!-- TOP, Metode Bayar, Upload File -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 items-start">
        <div>
            <label for="top_add27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                TOP (Maks 35 Hari) <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                </div>
                <input type="number" name="top" id="top_add27" value="35" min="0" max="35"
                    class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-mono-num text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
            </div>
        </div>
        <div>
            <label for="metode_pembayaran_add27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Metode Pembayaran <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="credit-card" class="w-3.5 h-3.5"></i>
                </div>
                <select name="metode_pembayaran" id="metode_pembayaran_add27"
                    class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a]">
                    <option value="TF" selected>Transfer Rekening (TF)</option>
                    <option value="TN">Tunai (TN)</option>
                </select>
            </div>
        </div>
        <div>
            <label for="file_doc_add27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Surat Kesepakatan (Opsional)
            </label>
            <input type="file" name="file_doc" id="file_doc_add27" accept=".pdf,.jpg,.jpeg,.png"
                class="w-full h-[36px] text-[11px] text-slate-600 file:mr-2 file:py-1.5 file:px-2.5 file:rounded-md file:border-0 file:text-[11px] file:font-bold file:bg-slate-200 file:text-slate-700 border border-slate-200 dark:border-slate-700 rounded-lg cursor-pointer">
        </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="closeModalSet2027()"
            class="h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 text-xs font-bold hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSubmitAddPelanggan2027"
            class="h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-xs transition cursor-pointer">
            <i data-lucide="save" class="w-3.5 h-3.5"></i>
            <span>Simpan Peserta</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const baselineTiers = @json($baseline_tiers);
        const rewardMatrix = @json($reward_matrix);
        let rawBaseline = 0;

        function fmtRp(num) {
            return Number(num || 0).toLocaleString('id-ID');
        }

        function resolveTier(omzet, isNew) {
            if (isNew || omzet < 3000000) {
                return { tier: 0, label: baselineTiers[0].label };
            }
            for (const [idx, range] of Object.entries(baselineTiers)) {
                if (Number(idx) === 0) continue;
                if (omzet >= range.min && (range.max === null || omzet <= range.max)) {
                    return { tier: Number(idx), label: range.label };
                }
            }
            return { tier: 12, label: baselineTiers[12].label };
        }

        function recalcAdd2027() {
            const isNew = $('#is_new_outlet_add27').is(':checked');
            const effectiveBaseline = isNew ? 0 : rawBaseline;
            const tierInfo = resolveTier(effectiveBaseline, isNew);
            const growth = Number($('#growth_target_add27').val() || 3000000);
            const reward = (rewardMatrix[tierInfo.tier] && rewardMatrix[tierInfo.tier][growth]) ? rewardMatrix[tierInfo.tier][growth] : 0;

            $('#baseline_omzet_add27').val(fmtRp(effectiveBaseline));
            $('#baseline_tier_label_add27').val(tierInfo.label);
            $('#total_target_omzet_add27').val(fmtRp(effectiveBaseline + growth));
            $('#reward_estimasi_add27').val(fmtRp(reward));
        }

        window.applyBaselinePelanggan2027 = function(data) {
            $('#kode_pelanggan_add27').val(data.kode_pelanggan);
            $('#nama_pelanggan_add27').val(data.kode_pelanggan + ' — ' + data.nama_pelanggan);
            rawBaseline = Number(data.baseline_omzet || 0);
            $('#is_new_outlet_add27').prop('checked', Boolean(data.is_new_outlet));

            if (data.rincian && data.rincian.length > 0) {
                $('#badgeKategoriHarga2027').text(`Cabang ${data.kode_cabang} • Pola ${data.kategori_harga}`);
                let rows = '';
                data.rincian.forEach(r => {
                    rows += `<div class="flex items-center justify-between bg-white dark:bg-slate-800 px-2 py-1 rounded border border-slate-200/70 dark:border-slate-700">
                        <span class="font-bold text-slate-700 dark:text-slate-200">${r.kode_produk}</span>
                        <span class="font-mono-num">${r.qty_dus} dus × ${fmtRp(r.harga_dus)} = <strong>${fmtRp(r.subtotal)}</strong></span>
                    </div>`;
                });
                $('#listRincianBaseline2027').html(rows);
                $('#boxRincianBaseline2027').removeClass('hidden');
            } else {
                $('#boxRincianBaseline2027').addClass('hidden');
                $('#listRincianBaseline2027').empty();
            }

            recalcAdd2027();
        };

        $('#is_new_outlet_add27, #growth_target_add27').on('change', recalcAdd2027);

        $('#formAddPelanggan2027').on('submit', function(e) {
            if (!$('#kode_pelanggan_add27').val()) {
                e.preventDefault();
                alert('Silakan pilih pelanggan terlebih dahulu.');
                return false;
            }
            const $btn = $('#btnSubmitAddPelanggan2027');
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none')
                .html('<svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg><span>Menyimpan...</span>');
        });
    });
</script>
