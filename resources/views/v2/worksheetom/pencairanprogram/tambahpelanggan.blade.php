<div class="space-y-3">
    <!-- Segmented Tabs TOP 14 vs TOP 30 -->
    <div class="flex items-center gap-1.5 border-b border-slate-200/80 dark:border-slate-800 pb-2.5">
        <button type="button" data-tab-target="tabTop14"
                class="top-tab-btn inline-flex items-center gap-1.5 h-[32px] px-3.5 rounded-lg text-xs font-bold bg-[#284c9a] text-white shadow-xs transition cursor-pointer">
            <i data-lucide="clock" class="w-3.5 h-3.5"></i>
            <span>TOP 14 Hari</span>
        </button>
        <button type="button" data-tab-target="tabTop30"
                class="top-tab-btn inline-flex items-center gap-1.5 h-[32px] px-3.5 rounded-lg text-xs font-bold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition cursor-pointer">
            <i data-lucide="calendar-clock" class="w-3.5 h-3.5"></i>
            <span>TOP 30 Hari</span>
        </button>
    </div>

    <!-- Tab TOP 14 Hari -->
    <div id="tabTop14" class="top-tab-panel space-y-3">
        <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
            <div class="overflow-x-auto">
                <table class="w-full text-xs whitespace-nowrap border-collapse">
                    <thead>
                        <tr class="bg-[#284c9a] text-white">
                            <th colspan="8" class="px-3.5 py-2 text-left">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="users" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span class="text-xs font-bold text-white">Daftar Pelanggan TOP 14 Hari</span>
                                </div>
                            </th>
                        </tr>
                        <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                            <th rowspan="2" class="py-2 px-3 text-center w-10 border-r border-white/10">No</th>
                            <th rowspan="2" class="py-2 px-3 text-left border-r border-white/10">Kode Pelanggan</th>
                            <th rowspan="2" class="py-2 px-3 text-left min-w-[180px] border-r border-white/10">Nama Pelanggan</th>
                            <th rowspan="2" class="py-2 px-3 text-right border-r border-white/10">Qty</th>
                            <th colspan="2" class="py-2 px-3 text-center border-b border-r border-white/10">Diskon</th>
                            <th rowspan="2" class="py-2 px-3 text-right border-r border-white/10">Cashback</th>
                            <th rowspan="2" class="py-2 px-3 text-center w-20">Aksi</th>
                        </tr>
                        <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                            <th class="py-2 px-3 text-right border-r border-white/10">Reguler</th>
                            <th class="py-2 px-3 text-right border-r border-white/10">Kumulatif</th>
                        </tr>
                    </thead>
                    <tbody id="loadpenjualanpelanggan" class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                        <tr>
                            <td colspan="8" class="py-6 text-center text-xs text-slate-400">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tab TOP 30 Hari -->
    <div id="tabTop30" class="top-tab-panel hidden space-y-3">
        <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
            <div class="overflow-x-auto">
                <table class="w-full text-xs whitespace-nowrap border-collapse">
                    <thead>
                        <tr class="bg-[#284c9a] text-white">
                            <th colspan="8" class="px-3.5 py-2 text-left">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="users" class="w-3.5 h-3.5 text-blue-200"></i>
                                    <span class="text-xs font-bold text-white">Daftar Pelanggan TOP 30 Hari</span>
                                </div>
                            </th>
                        </tr>
                        <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                            <th rowspan="2" class="py-2 px-3 text-center w-10 border-r border-white/10">No</th>
                            <th rowspan="2" class="py-2 px-3 text-left border-r border-white/10">Kode Pelanggan</th>
                            <th rowspan="2" class="py-2 px-3 text-left min-w-[180px] border-r border-white/10">Nama Pelanggan</th>
                            <th rowspan="2" class="py-2 px-3 text-right border-r border-white/10">Qty</th>
                            <th colspan="2" class="py-2 px-3 text-center border-b border-r border-white/10">Diskon</th>
                            <th rowspan="2" class="py-2 px-3 text-right border-r border-white/10">Cashback</th>
                            <th rowspan="2" class="py-2 px-3 text-center w-20">Aksi</th>
                        </tr>
                        <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                            <th class="py-2 px-3 text-right border-r border-white/10">Reguler</th>
                            <th class="py-2 px-3 text-right border-r border-white/10">Kumulatif</th>
                        </tr>
                    </thead>
                    <tbody id="loadpenjualanpelanggantop30" class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                        <tr>
                            <td colspan="8" class="py-6 text-center text-xs text-slate-400">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" data-close-modal="modal"
                class="h-[34px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition cursor-pointer">
            Tutup
        </button>
    </div>
</div>

<script>
    $(function() {
        const kodePencairanEnc = "{{ Crypt::encrypt($pencairanprogram->kode_pencairan) }}";

        $('.top-tab-btn').on('click', function() {
            const target = $(this).data('tab-target');
            $('.top-tab-btn')
                .removeClass('bg-[#284c9a] text-white shadow-xs')
                .addClass('bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700');
            $(this)
                .removeClass('bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700')
                .addClass('bg-[#284c9a] text-white shadow-xs');

            $('.top-tab-panel').addClass('hidden');
            $('#' + target).removeClass('hidden');
        });

        function loadTop14() {
            $('#loadpenjualanpelanggan').html("<tr><td colspan='8' class='py-6 text-center text-xs text-slate-400'>Memuat data...</td></tr>");
            $.ajax({
                type: 'POST',
                url: '/pencairanprogram/getpelanggan',
                data: { _token: "{{ csrf_token() }}", kode_pencairan: kodePencairanEnc },
                cache: false,
                success: function(data) {
                    $('#loadpenjualanpelanggan').html(data);
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                }
            });
        }

        function loadTop30() {
            $('#loadpenjualanpelanggantop30').html("<tr><td colspan='8' class='py-6 text-center text-xs text-slate-400'>Memuat data...</td></tr>");
            $.ajax({
                type: 'POST',
                url: '/pencairanprogram/getpelanggantop30',
                data: { _token: "{{ csrf_token() }}", kode_pencairan: kodePencairanEnc },
                cache: false,
                success: function(data) {
                    $('#loadpenjualanpelanggantop30').html(data);
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                }
            });
        }

        loadTop14();
        loadTop30();
    });
</script>
