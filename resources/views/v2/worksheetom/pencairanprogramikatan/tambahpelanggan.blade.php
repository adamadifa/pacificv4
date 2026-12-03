<form action="{{ route('pencairanprogramikatan.storepelanggan', Crypt::encrypt($kode_pencairan)) }}" id="formprosesPelangganV2" method="POST" class="space-y-3">
    @csrf

    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden bg-white dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap text-xs">
                <thead>
                    <tr class="bg-[#284c9a] text-white">
                        <th colspan="15" class="px-3.5 py-2">
                            <div class="flex items-center gap-2 text-xs font-bold text-white">
                                <i data-lucide="users" class="w-3.5 h-3.5 text-blue-200"></i>
                                <span>Daftar Peserta Program Ikatan</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[11px] font-bold uppercase tracking-wider">
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-center">No</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10">Kode Pelanggan</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 min-w-[160px]">Nama Pelanggan</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-center">Target</th>
                        <th colspan="3" class="py-1.5 px-3 border-b border-r border-white/10 text-center">Budget</th>
                        <th colspan="3" class="py-1.5 px-3 border-b border-r border-white/10 text-center">Realisasi</th>
                        <th colspan="3" class="py-1.5 px-3 border-b border-r border-white/10 text-center">Reward</th>
                        <th rowspan="2" class="py-2 px-3 border-r border-white/10 text-center">Pencairan</th>
                        <th rowspan="2" class="py-2 px-3 text-center">Pilih</th>
                    </tr>
                    <tr class="bg-[#1e3a78] text-white/90 text-[10.5px] font-bold uppercase tracking-wider">
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-right">SMM</th>
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-right">RSM</th>
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-right">GM</th>
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-right">Tunai</th>
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-right">Kredit</th>
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-right">Total</th>
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-right">Tunai</th>
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-right">Kredit</th>
                        <th class="py-1.5 px-2.5 border-r border-white/10 text-right">Total</th>
                    </tr>
                </thead>
                <tbody id="loadpenjualanpelanggan" class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="$('#modalTambahPelangganPencairan').addClass('hidden'); $('#modalContentTambahPelangganPencairan').html('');"
            class="inline-flex items-center justify-center h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-bold transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSimpanProsesPelanggan"
            class="inline-flex items-center justify-center gap-1.5 h-[36px] px-5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="send" class="w-3.5 h-3.5"></i>
            <span>Proses</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        function loadpenjualanpelanggan() {
            const kode_pencairan = "{{ Crypt::encrypt($kode_pencairan) }}";
            $("#loadpenjualanpelanggan").html(`
                <tr>
                    <td colspan="15" class="py-8 text-center text-xs text-slate-400">
                        <span class="inline-flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-[#284c9a]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            Memuat data pelanggan...
                        </span>
                    </td>
                </tr>
            `);
            $.ajax({
                type: "POST",
                url: "/pencairanprogramikatan/getpelanggan",
                data: {
                    _token: "{{ csrf_token() }}",
                    kode_pencairan: kode_pencairan
                },
                cache: false,
                success: function(data) {
                    $("#loadpenjualanpelanggan").html(data);
                }
            });
        }

        loadpenjualanpelanggan();

        $("#formprosesPelangganV2").on("submit", function() {
            const $btn = $("#btnSimpanProsesPelanggan");
            $btn.prop("disabled", true).addClass("opacity-75 cursor-not-allowed pointer-events-none");
            $btn.html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Memproses...</span>
            `);
        });
    });
</script>
