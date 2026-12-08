<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ledger {{ date('Y-m-d H:i:s') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/report.css') }}">

    <style>
        .text-red {
            background-color: red;
            color: white;
        }
    </style>
</head>

<body>
    <div class="header">
        <h4 class="title">
            REKAPLEDGER<br>
        </h4>
        <h4> PERIODE {{ DateToIndo($dari) }} s/d {{ DateToIndo($sampai) }}</h4>
        @if ($bank != null)
            <h4>
                {{ $bank->nama_bank }} - {{ $bank->no_rekening }}
            </h4>
        @endif
    </div>
    <div class="content">
        <div class="freeze-table">
            <table class="datatable3">
                <thead>
                    <tr>
                        <th>Kode Akun</th>
                        <th>Nama Akun</th>
                        <th>Debet</th>
                        <th>Kredit</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totaldebet = 0;
                        $totalkredit = 0;
                    @endphp
                    @foreach ($ledger as $d)
                        @php
                            $totaldebet += $d->jmldebet;
                            $totalkredit += $d->jmlkredit;
                        @endphp
                        <tr>
                            <td>'{{ $d->kode_akun }}</td>
                            <td>{{ $d->nama_akun }}</td>
                            <td class="right">{{ formatAngkaDesimal($d->jmldebet) }}</td>
                            <td class="right">{{ formatAngkaDesimal($d->jmlkredit) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2">Total</th>
                        <th class="right">{{ formatAngkaDesimal($totaldebet) }}</th>
                        <th class="right">{{ formatAngkaDesimal($totalkredit) }}</th>
                    </tr>
                </tfoot>
            </table>

            @if (isset($ledgerPerBank) && $ledgerPerBank->isNotEmpty())
                <br><br>
                <h4 class="title" style="margin-bottom: 8px;">REKAP ALL AKUN PER LEDGER</h4>
                <table class="datatable3">
                    <thead>
                        <tr>
                            <th>Kode Akun</th>
                            <th>Nama Akun</th>
                            <th>Debet</th>
                            <th>Kredit</th>
                            <th>Ledger</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $grandDebetPerBank = 0;
                            $grandKreditPerBank = 0;
                        @endphp
                        @foreach ($ledgerPerBank as $kodeBank => $rows)
                            @php
                                $bankInfo = $rows->first();
                                $subDebet = 0;
                                $subKredit = 0;
                            @endphp
                            <tr style="background-color: #e2e8f0; font-weight: bold;">
                                <td colspan="5">
                                    {{ strtoupper($bankInfo->nama_bank) }}{{ !empty($bankInfo->no_rekening) ? ' - ' . $bankInfo->no_rekening : '' }}
                                </td>
                            </tr>
                            @foreach ($rows as $row)
                                @php
                                    $subDebet += $row->jmldebet;
                                    $subKredit += $row->jmlkredit;
                                    $grandDebetPerBank += $row->jmldebet;
                                    $grandKreditPerBank += $row->jmlkredit;
                                @endphp
                                <tr>
                                    <td>'{{ $row->kode_akun }}</td>
                                    <td>{{ $row->nama_akun }}</td>
                                    <td class="right">{{ formatAngkaDesimal($row->jmldebet) }}</td>
                                    <td class="right">{{ formatAngkaDesimal($row->jmlkredit) }}</td>
                                    <td>{{ $bankInfo->nama_bank }}</td>
                                </tr>
                            @endforeach
                            <tr style="background-color: #f8fafc; font-weight: bold;">
                                <td colspan="2" class="right">Subtotal {{ $bankInfo->nama_bank }}</td>
                                <td class="right">{{ formatAngkaDesimal($subDebet) }}</td>
                                <td class="right">{{ formatAngkaDesimal($subKredit) }}</td>
                                <td></td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2">Grand Total</th>
                            <th class="right">{{ formatAngkaDesimal($grandDebetPerBank) }}</th>
                            <th class="right">{{ formatAngkaDesimal($grandKreditPerBank) }}</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            @endif
        </div>
    </div>
</body>
