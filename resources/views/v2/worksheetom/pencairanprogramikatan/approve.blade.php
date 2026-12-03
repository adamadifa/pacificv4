<link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/fixedcolumns/4.3.0/css/fixedColumns.dataTables.min.css" rel="stylesheet">

<style>
    #example_wrapper {
        width: 100%;
    }
    #example th,
    #example td {
        white-space: nowrap;
    }
    #example_wrapper thead th,
    #example_wrapper .dataTables_scrollHead thead th,
    #example_wrapper table.dataTable thead th {
        background-color: #1e3a78 !important;
        color: #ffffff !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
    }
    #example_wrapper table.dataTable tbody td.dtfc-fixed-left,
    #example_wrapper table.dataTable tbody td.dtfc-fixed-right {
        background-color: #ffffff !important;
    }
    .dark #example_wrapper table.dataTable tbody td.dtfc-fixed-left,
    .dark #example_wrapper table.dataTable tbody td.dtfc-fixed-right {
        background-color: #0f172a !important;
    }
    #example_filter {
        margin-bottom: 8px;
    }
    #example_filter input {
        height: 34px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 0 10px;
        font-size: 12px;
    }
</style>

<form action="{{ route('pencairanprogramikatan.storeapprove', Crypt::encrypt($pencairanprogram->kode_pencairan)) }}" method="POST" id="formApprovePencairanV2" class="space-y-3.5">
    @csrf

    <!-- Executive Summary Strip -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-800/40 p-3 sm:p-3.5">
        <div class="flex items-center justify-between pb-2 mb-2.5 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-200">
                <i data-lucide="file-text" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
                <span>Ringkasan Pencairan Program Ikatan</span>
            </div>
            <span class="px-2 py-0.5 rounded-md bg-[#284c9a] text-white text-[11px] font-bold font-mono-num">
                {{ $pencairanprogram->kode_pencairan }}
            </span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 text-xs">
            <div>
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Tanggal</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ DateToIndo($pencairanprogram->tanggal) }}</span>
            </div>
            <div>
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Periode Penjualan</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ $namabulan[$pencairanprogram->bulan] }} {{ $pencairanprogram->tahun }}</span>
            </div>
            <div>
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">No. Dokumen</span>
                <span class="font-bold text-slate-700 dark:text-slate-200 font-mono-num">{{ $pencairanprogram->nomor_dokumen }}</span>
            </div>
            <div>
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Program</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ $pencairanprogram->nama_program }}</span>
            </div>
            <div>
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Cabang</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">{{ strtoupper($pencairanprogram->nama_cabang) }}</span>
            </div>
            <div>
                <span class="block text-[10.5px] text-slate-400 font-semibold uppercase">Total Pelanggan</span>
                <span class="font-bold text-[#284c9a] dark:text-blue-400 font-mono-num">{{ $detail->count() }} Pelanggan</span>
            </div>
        </div>
    </div>

    <!-- Detail Pencairan Table -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden bg-white dark:bg-slate-900 p-2">
        <table id="example" class="display nowrap w-full text-left border-collapse text-xs" style="width:100%">
            <thead>
                <tr class="text-[11px] font-bold uppercase tracking-wider">
                    <th rowspan="2" class="py-2 px-3 !text-white text-center">No.</th>
                    <th rowspan="2" class="py-2 px-3 !text-white">Kode</th>
                    <th rowspan="2" class="py-2 px-3 !text-white">Nama Pelanggan</th>
                    <th colspan="3" class="py-1.5 px-3 !text-white text-center">Budget</th>
                    <th rowspan="2" class="py-2 px-3 !text-white text-center">Target</th>
                    <th colspan="3" class="py-1.5 px-3 !text-white text-center">Realisasi</th>
                    <th colspan="3" class="py-1.5 px-3 !text-white text-center">Reward</th>
                    <th rowspan="2" class="py-2 px-3 !text-white">Pembayaran</th>
                    <th rowspan="2" class="py-2 px-3 !text-white">No. Rekening</th>
                    <th rowspan="2" class="py-2 px-3 !text-white">Pemilik</th>
                    <th rowspan="2" class="py-2 px-3 !text-white">Bank</th>
                    <th rowspan="2" class="py-2 px-3 !text-white text-center">Status</th>
                </tr>
                <tr class="text-[10.5px] font-bold uppercase tracking-wider">
                    <th class="py-1.5 px-2.5 !text-white text-right">SMM</th>
                    <th class="py-1.5 px-2.5 !text-white text-right">RSM</th>
                    <th class="py-1.5 px-2.5 !text-white text-right">GM</th>
                    <th class="py-1.5 px-2.5 !text-white text-center">Tunai</th>
                    <th class="py-1.5 px-2.5 !text-white text-center">Kredit</th>
                    <th class="py-1.5 px-2.5 !text-white text-center">Total</th>
                    <th class="py-1.5 px-2.5 !text-white text-right">Tunai</th>
                    <th class="py-1.5 px-2.5 !text-white text-right">Kredit</th>
                    <th class="py-1.5 px-2.5 !text-white text-right">Total</th>
                </tr>
            </thead>
            <tbody id="loaddetailpencairan" class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                @php
                    $metode_pembayaran = [
                        'TN' => 'Tunai',
                        'TF' => 'Transfer',
                        'VC' => 'Voucher',
                    ];
                    $bb_dep = ['PRIK004', 'PRIK001'];
                @endphp
                @foreach ($detail as $d)
                    @php
                        $total_reward = $d->total_reward > 1000000 && !in_array($d->kode_program, $bb_dep) ? 1000000 : $d->total_reward;
                    @endphp
                    <tr class="hover:bg-slate-50/90 dark:hover:bg-slate-800/50">
                        <td class="py-1.5 px-3 text-center font-mono-num">{{ $loop->iteration }}</td>
                        <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a]">{{ $d->kode_pelanggan }}</td>
                        <td class="py-1.5 px-3 font-medium text-slate-800">{{ $d->nama_pelanggan }}</td>
                        <td class="py-1.5 px-3 text-right font-mono-num">{{ formatAngka($d->budget_smm) }}</td>
                        <td class="py-1.5 px-3 text-right font-mono-num">{{ formatAngka($d->budget_rsm) }}</td>
                        <td class="py-1.5 px-3 text-right font-mono-num">{{ formatAngka($d->budget_gm) }}</td>
                        <td class="py-1.5 px-3 text-center font-mono-num">{{ formatAngka($d->qty_target) }}</td>
                        <td class="py-1.5 px-3 text-center font-mono-num">{{ formatAngka($d->qty_tunai) }}</td>
                        <td class="py-1.5 px-3 text-center font-mono-num">{{ formatAngka($d->qty_kredit) }}</td>
                        <td class="py-1.5 px-3 text-center font-mono-num">
                            <a href="#" class="btnDetailfaktur font-bold text-[#284c9a] underline hover:text-[#1e3a78]"
                               kode_pelanggan="{{ $d->kode_pelanggan }}"
                               kode_pencairan="{{ Crypt::encrypt($pencairanprogram->kode_pencairan) }}">
                                {{ formatAngka($d->jumlah) }}
                            </a>
                        </td>
                        <td class="py-1.5 px-3 text-right font-mono-num">{{ formatAngka($d->reward_tunai) }}</td>
                        <td class="py-1.5 px-3 text-right font-mono-num">{{ formatAngka($d->reward_kredit) }}</td>
                        <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-800">{{ formatAngka($total_reward) }}</td>
                        <td class="py-1.5 px-3">{{ $metode_pembayaran[$d->metode_pembayaran] ?? '-' }}</td>
                        <td class="py-1.5 px-3 font-mono-num">{{ $d->no_rekening }}</td>
                        <td class="py-1.5 px-3">{{ $d->pemilik_rekening }}</td>
                        <td class="py-1.5 px-3">{{ $d->bank }}</td>
                        <td class="py-1.5 px-3 text-center">
                            @if ($d->status_pencairan == '1')
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10.5px] font-bold">Selesai</span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[10.5px] font-bold">Proses</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Right-Aligned Action Buttons -->
    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="$('#modalApprovePencairan').addClass('hidden'); $('#modalContentApprovePencairan').html('');"
            class="inline-flex items-center justify-center h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-bold transition cursor-pointer">
            Tutup
        </button>

        @if ($level_user == 'manager keuangan')
            <button type="submit" name="cancel" value="1"
                class="btnApprovePencairanAction inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                <i data-lucide="thumbs-down" class="w-3.5 h-3.5"></i>
                <span>Batalkan</span>
            </button>
        @else
            <button type="submit" name="decline" value="1"
                class="btnApprovePencairanAction inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                <i data-lucide="thumbs-down" class="w-3.5 h-3.5"></i>
                <span>Tolak</span>
            </button>
        @endif

        <button type="submit"
            class="btnApprovePencairanAction inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="thumbs-up" class="w-3.5 h-3.5"></i>
            <span>Approve</span>
        </button>
    </div>
</form>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>
<script>
    $(function() {
        $("#example").DataTable({
            scrollX: true,
            scrollCollapse: true,
            paging: false,
            fixedColumns: {
                left: 3,
                right: 3
            }
        });

        $("#formApprovePencairanV2").on("submit", function() {
            const $btns = $(this).find(".btnApprovePencairanAction");
            setTimeout(function() {
                $btns.prop("disabled", true).addClass("opacity-75 cursor-not-allowed pointer-events-none");
            }, 10);
        });
    });
</script>
