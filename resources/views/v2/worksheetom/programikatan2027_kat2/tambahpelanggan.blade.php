<form action="{{ route('programikatan2027kat2.storepelanggan', Crypt::encrypt($ajuanprogramikatan->no_pengajuan)) }}"
    method="POST" id="formAddPelangganKat2" enctype="multipart/form-data" class="space-y-3">
    @csrf

    <!-- Pilih Pelanggan -->
    <div class="grid grid-cols-12 gap-2 items-start">
        <div class="col-span-10 sm:col-span-11">
            <label for="nama_pelanggan_kat2" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Pelanggan <span class="text-rose-500">*</span>
            </label>
            <input type="hidden" name="kode_pelanggan" id="kode_pelanggan_kat2">
            <input type="text" id="nama_pelanggan_kat2" readonly placeholder="Klik tombol cari untuk memilih pelanggan..."
                onclick="openPilihPelangganKat2()"
                class="w-full h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer">
        </div>
        <div class="col-span-2 sm:col-span-1">
            <label class="block text-xs font-bold text-transparent mb-1 select-none">&nbsp;</label>
            <button type="button" onclick="openPilihPelangganKat2()" title="Cari Pelanggan"
                class="w-full h-[36px] rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white flex items-center justify-center shadow-xs transition cursor-pointer">
                <i data-lucide="search" class="w-4 h-4"></i>
            </button>
        </div>
    </div>

    <!-- History Qty 6 Bulan (Jul - Des 2026) per Produk -->
    <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800/50 p-3 space-y-2">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-slate-700 dark:text-slate-200">History Omset 6 Bulan (Jul – Des 2026) dalam Qty (Dus)</span>
            <span id="statusLoadingBaselineKat2" class="hidden text-[11px] font-bold text-[#284c9a]">Mengambil histori...</span>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 mb-0.5">BR 20</label>
                <input type="number" step="0.01" min="0" name="qty_br20" id="qty_br20_kat2" value="0"
                    class="kat2-qty-input w-full h-[34px] px-2 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num font-bold">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 mb-0.5">BR 500</label>
                <input type="number" step="0.01" min="0" name="qty_br500" id="qty_br500_kat2" value="0"
                    class="kat2-qty-input w-full h-[34px] px-2 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num font-bold">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 mb-0.5">SC</label>
                <input type="number" step="0.01" min="0" name="qty_sc" id="qty_sc_kat2" value="0"
                    class="kat2-qty-input w-full h-[34px] px-2 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num font-bold">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 mb-0.5">SP8</label>
                <input type="number" step="0.01" min="0" name="qty_sp8" id="qty_sp8_kat2" value="0"
                    class="kat2-qty-input w-full h-[34px] px-2 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num font-bold">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 mb-0.5">CO2</label>
                <input type="number" step="0.01" min="0" name="qty_co2" id="qty_co2_kat2" value="0"
                    class="kat2-qty-input w-full h-[34px] px-2 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-right font-mono-num font-bold">
            </div>
        </div>
    </div>

    <!-- New Outlet & Proporsional -->
    <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700 space-y-2">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-200 cursor-pointer">
                <input type="checkbox" name="is_new_outlet" id="is_new_outlet_kat2" value="1"
                    class="rounded border-slate-300 text-[#284c9a] focus:ring-[#284c9a]">
                <span>New Outlet (Min. {{ $new_outlet_monthly_qty }} dus/bulan, proporsional s/d Juni 2027)</span>
            </label>
            <div id="wrapBulanDaftarKat2" class="hidden flex items-center gap-2">
                <span class="text-[11px] font-bold text-slate-600">Bulan Daftar:</span>
                <select name="bulan_daftar" id="bulan_daftar_kat2" class="h-[32px] px-2 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-bold">
                    <option value="1">Januari (6 bln = 60 dus)</option>
                    <option value="2">Februari (5 bln = 50 dus)</option>
                    <option value="3">Maret (4 bln = 40 dus)</option>
                    <option value="4">April (3 bln = 30 dus)</option>
                    <option value="5">Mei (2 bln = 20 dus)</option>
                    <option value="6">Juni (1 bln = 10 dus)</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Ringkasan Target & Estimasi Reward -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
        <div>
            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Total Baseline Qty</label>
            <input type="text" id="disp_baseline_kat2" readonly value="0 dus"
                class="w-full h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs text-right font-mono-num font-bold">
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">% Growth (Tabel)</label>
            <input type="text" id="disp_growth_pct_kat2" readonly value="20.0%"
                class="w-full h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs text-right font-mono-num font-bold text-[#284c9a]">
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Total Target (6 Bln)</label>
            <input type="text" id="disp_target_qty_kat2" readonly value="0 dus"
                class="w-full h-[36px] px-3 rounded-lg border border-blue-200 bg-blue-50/70 text-xs text-right font-mono-num font-black text-[#284c9a]">
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Est. Reward (Rp)</label>
            <input type="text" id="disp_reward_kat2" readonly value="Rp 0"
                class="w-full h-[36px] px-3 rounded-lg border border-emerald-200 bg-emerald-50/70 text-xs text-right font-mono-num font-black text-emerald-700">
        </div>
    </div>

    <!-- TOP, Metode Pembayaran, Mitra Distribusi & Dokumen -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">TOP (Maks 35 Hari) <span class="text-rose-500">*</span></label>
            <input type="number" name="top" min="1" max="35" value="35" required
                class="w-full h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-mono-num font-bold">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Metode Pembayaran <span class="text-rose-500">*</span></label>
            <select name="metode_pembayaran" required class="w-full h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-bold">
                <option value="TF" selected>Transfer (TF)</option>
                <option value="TN">Tunai (TN)</option>
                <option value="VC">Voucher (VC)</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Surat Kesepakatan (Opsional)</label>
            <input type="file" name="file_doc" accept=".pdf,.jpg,.jpeg,.png"
                class="w-full h-[36px] px-2 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-[11px]">
        </div>
    </div>

    <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700 flex flex-wrap items-center gap-3">
        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-200 cursor-pointer">
            <input type="checkbox" name="is_mitra_distribusi" id="is_mitra_kat2" value="1" class="rounded border-slate-300 text-[#284c9a]">
            <span>Anak Pelanggan Mitra Distribusi</span>
        </label>
        <input type="text" name="nama_mitra" id="nama_mitra_kat2" placeholder="Nama Mitra Distribusi..."
            class="hidden flex-1 min-w-[180px] h-[32px] px-2.5 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
    </div>

    <div class="pt-2 flex justify-end gap-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="closeModalPesertaKat2()"
            class="h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-600 hover:bg-slate-100 cursor-pointer">
            Batal
        </button>
        <button type="submit"
            class="h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-xs cursor-pointer">
            <i data-lucide="save" class="w-3.5 h-3.5"></i>
            <span>Daftarkan Pelanggan</span>
        </button>
    </div>
</form>

<!-- Modal Pilih Pelanggan -->
<div id="modalPilihPelangganKat2" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/60 p-3">
    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-2xl border border-slate-200 dark:border-slate-800 w-full max-w-2xl max-h-[85vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-200/80 dark:border-slate-800">
            <h4 class="text-sm font-bold text-slate-800 dark:text-slate-100">Pilih Pelanggan ({{ $ajuanprogramikatan->kode_cabang }})</h4>
            <button type="button" onclick="$('#modalPilihPelangganKat2').addClass('hidden').removeClass('flex')"
                class="w-7 h-7 rounded-lg text-slate-400 hover:bg-slate-100 flex items-center justify-center cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div class="p-3 border-b border-slate-100 dark:border-slate-800">
            <input type="text" id="searchPelangganKat2" placeholder="Ketik kode / nama / alamat pelanggan..."
                class="w-full h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
        </div>
        <div id="listPelangganKat2" class="p-3 overflow-y-auto flex-1 space-y-1.5 text-xs"></div>
        <div id="pagingPelangganKat2" class="px-3 py-2 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-[11px]"></div>
    </div>
</div>

<script>
    (function() {
        const growthTiers = @json($growth_tiers);
        const rewardPerDus = @json($reward_per_dus);
        const monthlyNewOutlet = {{ (int) $new_outlet_monthly_qty }};
        const pelangganUrl = '{{ route("programikatan2027kat2.getpelangganjson", Crypt::encrypt($ajuanprogramikatan->no_pengajuan)) }}';

        function fmtRp(n) {
            return 'Rp ' + Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function resolveGrowth(qty) {
            if (qty < 60) return parseFloat(growthTiers[0]?.growth_percent || 20);
            for (const t of growthTiers) {
                if (qty >= t.min && (t.max === null || qty <= t.max)) return parseFloat(t.growth_percent);
            }
            return parseFloat(growthTiers[growthTiers.length - 1]?.growth_percent || 3);
        }

        function recalcAddKat2() {
            const isNew = $('#is_new_outlet_kat2').is(':checked');
            $('#wrapBulanDaftarKat2').toggleClass('hidden', !isNew);
            $('.kat2-qty-input').prop('readonly', isNew).toggleClass('opacity-50', isNew);

            if (isNew) {
                const bln = parseInt($('#bulan_daftar_kat2').val() || 1, 10);
                const target = monthlyNewOutlet * (7 - bln);
                const est = target * (rewardPerDus.BR20 || 6500);
                $('#disp_baseline_kat2').val('0 dus');
                $('#disp_growth_pct_kat2').val('Proporsional');
                $('#disp_target_qty_kat2').val(target + ' dus');
                $('#disp_reward_kat2').val(fmtRp(est));
                return;
            }

            const qBr20 = parseFloat($('#qty_br20_kat2').val()) || 0;
            const qBr500 = parseFloat($('#qty_br500_kat2').val()) || 0;
            const qSc = parseFloat($('#qty_sc_kat2').val()) || 0;
            const qSp8 = parseFloat($('#qty_sp8_kat2').val()) || 0;
            const qCo2 = parseFloat($('#qty_co2_kat2').val()) || 0;
            const base = qBr20 + qBr500 + qSc + qSp8 + qCo2;
            const pct = resolveGrowth(base);
            const target = base + (base * pct / 100);
            const factor = base > 0 ? (target / base) : 0;
            const est = (qBr20 * factor * (rewardPerDus.BR20 || 6500)) +
                        (qBr500 * factor * (rewardPerDus.BR500 || 17000)) +
                        (qSc * factor * (rewardPerDus.SC || 7000)) +
                        (qSp8 * factor * (rewardPerDus.SP8 || 3000)) +
                        (qCo2 * factor * (rewardPerDus.CO2 || 11500));

            $('#disp_baseline_kat2').val(base.toFixed(0) + ' dus');
            $('#disp_growth_pct_kat2').val(pct.toFixed(1) + '%');
            $('#disp_target_qty_kat2').val(target.toFixed(2).replace(/\.00$/, '') + ' dus');
            $('#disp_reward_kat2').val(fmtRp(est));
        }

        window.openPilihPelangganKat2 = function() {
            $('#modalPilihPelangganKat2').removeClass('hidden').addClass('flex');
            loadPelangganKat2(1);
        };

        function loadPelangganKat2(page) {
            const q = $('#searchPelangganKat2').val() || '';
            $('#listPelangganKat2').html('<div class="py-6 text-center text-slate-400">Memuat pelanggan...</div>');
            $.get(pelangganUrl, { page: page, q: q }, function(res) {
                let html = '';
                if (!res.data || !res.data.length) {
                    html = '<div class="py-6 text-center text-slate-400">Pelanggan tidak ditemukan.</div>';
                } else {
                    res.data.forEach(function(item) {
                        html += `
                            <button type="button" class="pick-pel-kat2 w-full text-left p-2.5 rounded-lg border border-slate-200 hover:border-[#284c9a] hover:bg-blue-50/40 transition flex items-center justify-between gap-2 cursor-pointer"
                                data-kode="${item.kode_pelanggan}" data-enc="${item.kode_enc}" data-nama="${item.nama_pelanggan}">
                                <div>
                                    <div class="font-bold text-slate-800">${item.nama_pelanggan}</div>
                                    <div class="text-[11px] text-slate-500">${item.kode_pelanggan} • ${item.alamat_pelanggan}</div>
                                </div>
                                <span class="px-2 py-1 rounded bg-[#284c9a] text-white text-[10px] font-bold shrink-0">Pilih</span>
                            </button>`;
                    });
                }
                $('#listPelangganKat2').html(html);
                $('#pagingPelangganKat2').html(`
                    <span>Menampilkan ${res.from}–${res.to} dari ${res.total}</span>
                    <div class="flex gap-1">
                        <button type="button" ${res.current_page <= 1 ? 'disabled' : ''} class="px-2 py-1 rounded border border-slate-200 disabled:opacity-40 cursor-pointer" onclick="window._loadPelKat2(${res.current_page - 1})">Prev</button>
                        <button type="button" ${res.current_page >= res.last_page ? 'disabled' : ''} class="px-2 py-1 rounded border border-slate-200 disabled:opacity-40 cursor-pointer" onclick="window._loadPelKat2(${res.current_page + 1})">Next</button>
                    </div>
                `);
            });
        }
        window._loadPelKat2 = loadPelangganKat2;

        let searchTimer;
        $('#searchPelangganKat2').on('input', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => loadPelangganKat2(1), 300);
        });

        $(document).off('click', '.pick-pel-kat2').on('click', '.pick-pel-kat2', function() {
            const kode = $(this).data('kode');
            const enc = $(this).data('enc');
            const nama = $(this).data('nama');
            $('#kode_pelanggan_kat2').val(kode);
            $('#nama_pelanggan_kat2').val(`${kode} — ${nama}`);
            $('#modalPilihPelangganKat2').addClass('hidden').removeClass('flex');

            $('#statusLoadingBaselineKat2').removeClass('hidden');
            $.get(`/programikatan2027-kat2/${enc}/getbaselinepelanggan`, function(res) {
                $('#statusLoadingBaselineKat2').addClass('hidden');
                $('#qty_br20_kat2').val(res.qty_per_produk.BR20 || 0);
                $('#qty_br500_kat2').val(res.qty_per_produk.BR500 || 0);
                $('#qty_sc_kat2').val(res.qty_per_produk.SC || 0);
                $('#qty_sp8_kat2').val(res.qty_per_produk.SP8 || 0);
                $('#qty_co2_kat2').val(res.qty_per_produk.CO2 || 0);
                $('#is_new_outlet_kat2').prop('checked', !!res.is_new_outlet_suggested);
                recalcAddKat2();
            });
        });

        $('#is_new_outlet_kat2, #bulan_daftar_kat2, .kat2-qty-input').on('input change', recalcAddKat2);
        $('#is_mitra_kat2').on('change', function() {
            $('#nama_mitra_kat2').toggleClass('hidden', !$(this).is(':checked'));
        });

        $('#formAddPelangganKat2').on('submit', function(e) {
            if (!$('#kode_pelanggan_kat2').val()) {
                e.preventDefault();
                alert('Silakan pilih pelanggan terlebih dahulu.');
            }
        });
    })();
</script>
