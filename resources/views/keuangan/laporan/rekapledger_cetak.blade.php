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
                                $ledgerLabel = $bankInfo->nama_bank . (!empty($bankInfo->no_rekening) ? ' - ' . $bankInfo->no_rekening : '');
                            @endphp
                            @foreach ($rows as $row)
                                @php
                                    $grandDebetPerBank += $row->jmldebet;
                                    $grandKreditPerBank += $row->jmlkredit;
                                @endphp
                                <tr>
                                    <td>'{{ $row->kode_akun }}</td>
                                    <td>{{ $row->nama_akun }}</td>
                                    <td class="right">{{ formatAngkaDesimal($row->jmldebet) }}</td>
                                    <td class="right">{{ formatAngkaDesimal($row->jmlkredit) }}</td>
                                    <td>{{ $ledgerLabel }}</td>
                                </tr>
                            @endforeach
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
