<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Pencairan Program 2027 - {{ $pencairan->kode_pencairan }}</title>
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
    <h2>PENCAIRAN REWARD PROGRAM IKATAN TARGET PRODUK 2027</h2>
    <div class="meta">
        Kode: <strong>{{ $pencairan->kode_pencairan }}</strong> |
        Tanggal: <strong>{{ DateToIndo($pencairan->tanggal) }}</strong> |
        Cabang: <strong>{{ textUpperCase($pencairan->nama_cabang) }}</strong> |
        Semester {{ $pencairan->semester }} / {{ $pencairan->tahun }}
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Pelanggan</th>
                <th class="text-right">Baseline</th>
                <th class="text-right">Growth Awal</th>
                <th class="text-right">Omzet Sah</th>
                <th class="text-right">Growth Tercapai</th>
                <th class="text-center">Status</th>
                <th class="text-right">Reward</th>
                <th>Rekening</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($detail as $i => $d)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $d->kode_pelanggan }}</td>
                    <td>{{ $d->nama_pelanggan }}</td>
                    <td class="text-right">{{ formatAngka($d->baseline_omzet) }}</td>
                    <td class="text-right">{{ formatAngka($d->growth_kesepakatan) }}</td>
                    <td class="text-right">{{ formatAngka($d->realisasi_omzet_sah) }}</td>
                    <td class="text-right">{{ formatAngka($d->growth_tercapai) }}</td>
                    <td class="text-center">{{ $d->status_pencapaian }}</td>
                    <td class="text-right"><strong>{{ formatAngka($d->reward_dibayar) }}</strong></td>
                    <td>{{ $d->bank ? $d->bank . ' ' . $d->no_rekening . ' a.n ' . $d->pemilik_rekening : '-' }}</td>
                </tr>
            @endforeach
            <tr>
                <th colspan="8" class="text-right">TOTAL PENCAIRAN</th>
                <th class="text-right">{{ formatAngka($detail->sum('reward_dibayar')) }}</th>
                <th></th>
            </tr>
        </tbody>
    </table>
</body>
</html>
