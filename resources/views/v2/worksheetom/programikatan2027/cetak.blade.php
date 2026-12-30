<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Pengajuan Program Ikatan 2027 - {{ $programikatan->no_pengajuan }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #1e293b; margin: 20px; }
        h2 { margin: 0 0 4px 0; font-size: 15px; }
        .meta { margin-bottom: 12px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 7px; }
        th { background: #1e3a78; color: #fff; font-size: 10px; text-transform: uppercase; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom:10px;">
        <button onclick="window.print()">Cetak</button>
    </div>
    <h2>PENGAJUAN PROGRAM IKATAN TARGET PRODUK 2027</h2>
    <div class="meta">
        No. Pengajuan: <strong>{{ $programikatan->no_pengajuan }}</strong> |
        Cabang: <strong>{{ textUpperCase($programikatan->nama_cabang) }}</strong> |
        Periode: <strong>{{ date('d/m/Y', strtotime($programikatan->periode_dari)) }} - {{ date('d/m/Y', strtotime($programikatan->periode_sampai)) }}</strong>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Pelanggan</th>
                <th class="text-right">Baseline (Jul-Des 26)</th>
                <th>Tier Baseline</th>
                <th class="text-right">Growth 6 Bln</th>
                <th class="text-right">Target 6 Bln</th>
                <th class="text-right">Est. Reward</th>
                <th class="text-center">TOP</th>
                <th class="text-center">Bayar</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($detail as $i => $d)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $d->kode_pelanggan }}</td>
                    <td>{{ $d->nama_pelanggan }}</td>
                    <td class="text-right">{{ formatAngka($d->baseline_omzet) }}</td>
                    <td>{{ $d->baseline_tier_label }}</td>
                    <td class="text-right">{{ formatAngka($d->growth_target) }}</td>
                    <td class="text-right"><strong>{{ formatAngka($d->total_target_omzet) }}</strong></td>
                    <td class="text-right"><strong>{{ formatAngka($d->reward_estimasi) }}</strong></td>
                    <td class="text-center">{{ $d->top }} hr</td>
                    <td class="text-center">{{ $d->metode_pembayaran }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
