<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Pengajuan Program Ikatan 2027 Kat. 2 — {{ $programikatan->no_pengajuan }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; margin: 24px; }
        h2, h4 { margin: 0 0 6px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #333; padding: 6px 8px; }
        th { background: #f1f5f9; text-align: center; font-size: 11px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <div>
            <h2>PENGAJUAN PROGRAM IKATAN TARGET PRODUK 2027 (KATEGORI 2)</h2>
            <h4>No. Pengajuan: {{ $programikatan->no_pengajuan }} | Cabang: {{ $programikatan->nama_cabang }} | Periode: {{ date('d/m/Y', strtotime($programikatan->periode_dari)) }} – {{ date('d/m/Y', strtotime($programikatan->periode_sampai)) }}</h4>
        </div>
        <button class="no-print" onclick="window.print()">Cetak</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Pelanggan</th>
                <th>Tipe</th>
                <th>BR20</th>
                <th>BR500</th>
                <th>SC</th>
                <th>SP8</th>
                <th>CO2</th>
                <th>Baseline Qty</th>
                <th>Growth %</th>
                <th>Target Qty</th>
                <th>Est. Reward</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($detail as $d)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $d->kode_pelanggan }}</td>
                    <td>{{ $d->nama_pelanggan }}</td>
                    <td class="text-center">{{ $d->is_new_outlet ? 'New (Bln '.$d->bulan_daftar.')' : 'Existing' }}</td>
                    <td class="text-right">{{ formatAngka($d->qty_br20) }}</td>
                    <td class="text-right">{{ formatAngka($d->qty_br500) }}</td>
                    <td class="text-right">{{ formatAngka($d->qty_sc) }}</td>
                    <td class="text-right">{{ formatAngka($d->qty_sp8) }}</td>
                    <td class="text-right">{{ formatAngka($d->qty_co2) }}</td>
                    <td class="text-right">{{ formatAngka($d->baseline_qty) }}</td>
                    <td class="text-center">{{ $d->is_new_outlet ? 'Prop.' : number_format($d->growth_percent, 1).'%' }}</td>
                    <td class="text-right"><strong>{{ formatAngka($d->total_target_qty) }}</strong></td>
                    <td class="text-right">Rp {{ formatAngka($d->reward_estimasi) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
