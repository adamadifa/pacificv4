<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laporan Pengiriman Driver {{ $kode_cabang }} ({{ $dari }} - {{ $sampai }})</title>
    <link rel="stylesheet" href="{{ asset('assets/css/report.css') }}">
</head>

<body>
    <div class="header">
        <h4 class="title">LAPORAN PENGIRIMAN DRIVER &amp; HELPER</h4>
        <h4>PERIODE {{ DateToIndo($dari) }} - {{ DateToIndo($sampai) }}</h4>
        @if ($cabang != null)
            <h4>{{ textUpperCase($cabang->nama_cabang) }}</h4>
        @endif
    </div>

    <div class="content">
        <!-- RINGKASAN SELISIH PENGIRIMAN DRIVER VS FPB PER PRODUK -->
        <div class="row" style="margin-bottom: 14px;">
            <div class="col">
                <table class="datatable3">
                    <thead>
                        <tr>
                            <th>KETERANGAN (DUS)</th>
                            @foreach ($produk as $pr)
                                <th title="{{ $pr->nama_produk }}">{{ $pr->kode_produk }}</th>
                            @endforeach
                            <th>TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $sumPengiriman = 0;
                            $sumFpb = 0;
                        @endphp
                        <tr>
                            <td style="font-weight: bold;">Qty Pengiriman Driver</td>
                            @foreach ($produk as $pr)
                                @php
                                    $qtyPd = (float) ($pengirimanPerProduk[$pr->kode_produk] ?? 0);
                                    $sumPengiriman += $qtyPd;
                                @endphp
                                <td class="right">{{ $qtyPd != 0 ? formatAngkaDesimal($qtyPd) : '-' }}</td>
                            @endforeach
                            <td class="right" style="font-weight: bold;">{{ formatAngkaDesimal($sumPengiriman) }}</td>
                        </tr>
                        <tr>
                            <td style="font-weight: bold;">Qty FPB / Faktur</td>
                            @foreach ($produk as $pr)
                                @php
                                    $qtyFpb = (float) ($fpbPerProduk[$pr->kode_produk] ?? 0);
                                    $sumFpb += $qtyFpb;
                                @endphp
                                <td class="right">{{ $qtyFpb != 0 ? formatAngkaDesimal($qtyFpb) : '-' }}</td>
                            @endforeach
                            <td class="right" style="font-weight: bold;">{{ formatAngkaDesimal($sumFpb) }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        @php
                            $totalSelisih = round($sumPengiriman - $sumFpb, 2);
                        @endphp
                        <tr>
                            <th>SELISIH (PENGIRIMAN - FPB)</th>
                            @foreach ($produk as $pr)
                                @php
                                    $qtyPd = (float) ($pengirimanPerProduk[$pr->kode_produk] ?? 0);
                                    $qtyFpb = (float) ($fpbPerProduk[$pr->kode_produk] ?? 0);
                                    $sel = round($qtyPd - $qtyFpb, 2);
                                @endphp
                                <th class="right" style="color: {{ $sel == 0 ? '#a7f3d0' : ($sel > 0 ? '#fecaca' : '#fde68a') }};">
                                    {{ $sel == 0 ? '0' : (($sel > 0 ? '+' : '') . formatAngkaDesimal($sel)) }}
                                </th>
                            @endforeach
                            <th class="right" style="color: {{ $totalSelisih == 0 ? '#a7f3d0' : ($totalSelisih > 0 ? '#fecaca' : '#fde68a') }};">
                                {{ $totalSelisih == 0 ? '0' : (($totalSelisih > 0 ? '+' : '') . formatAngkaDesimal($totalSelisih)) }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- TABEL REKAP DRIVER & HELPER -->
        <div class="row">
            <div class="col">
                <table class="datatable3">
                    <thead>
                        <tr>
                            <th rowspan="2">KODE</th>
                            <th rowspan="2">NAMA</th>
                            <th rowspan="2">POSISI</th>
                            <th colspan="3">QUANTITY</th>
                            <th rowspan="2">TOTAL</th>
                        </tr>
                        <tr>
                            <th class="green">DRIVER</th>
                            <th class="red">HELPER</th>
                            <th class="red">TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $posisiLabel = [
                                'D' => 'Driver',
                                'H' => 'Helper',
                                'G' => 'Gudang',
                            ];
                            $grandTotalDriver = 0;
                            $grandTotalHelper = 0;
                            $grandTotalQty = 0;
                        @endphp
                        @forelse ($rekap as $d)
                            @php
                                $rowTotal = (float) $d->qty_driver + (float) $d->qty_helper;
                                $rowTotalRounded = round($rowTotal);
                                $grandTotalDriver += (float) $d->qty_driver;
                                $grandTotalHelper += (float) $d->qty_helper;
                                $grandTotalQty += $rowTotalRounded;
                            @endphp
                            <tr>
                                <td>{{ $d->kode_driver_helper }}</td>
                                <td>{{ $d->nama_driver_helper }}</td>
                                <td>{{ $posisiLabel[$d->posisi] ?? $d->posisi }}</td>
                                <td class="right">{{ formatAngkaDesimal($d->qty_driver) }}</td>
                                <td class="right">{{ formatAngkaDesimal($d->qty_helper) }}</td>
                                <td class="right">{{ formatAngkaDesimal($rowTotal) }}</td>
                                <td class="right" style="font-weight: bold;">{{ formatAngka($rowTotalRounded) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 16px;">Tidak ada data pengiriman driver pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">GRAND TOTAL</th>
                            <th class="right">{{ formatAngkaDesimal($grandTotalDriver) }}</th>
                            <th class="right">{{ formatAngkaDesimal($grandTotalHelper) }}</th>
                            <th class="right">{{ formatAngkaDesimal($grandTotalDriver + $grandTotalHelper) }}</th>
                            <th class="right">{{ formatAngka($grandTotalQty) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</body>

</html>
