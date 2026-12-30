<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Kesepakatan Program Kat. 2 — {{ $detail->nama_pelanggan }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; color: #111; margin: 32px; line-height: 1.5; }
        h2 { text-align: center; text-decoration: underline; margin-bottom: 4px; }
        .sub { text-align: center; font-size: 12px; margin-bottom: 20px; }
        table.info { width: 100%; margin: 12px 0; }
        table.info td { padding: 4px 6px; vertical-align: top; }
        .box { border: 1px solid #333; padding: 12px; margin: 14px 0; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <button class="no-print" onclick="window.print()" style="float:right;">Cetak</button>
    <h2>SURAT KESEPAKATAN PROGRAM IKATAN 2027 (KATEGORI 2)</h2>
    <div class="sub">No. Dokumen: {{ $programikatan->no_pengajuan }} | Ref Memo: 2026/MARK/IM/XII/086</div>

    <p>Yang bertanda tangan di bawah ini menyatakan sepakat untuk mengikuti <strong>Program Pelanggan Unit Tahun 2027 Kategori 2 (Produk SC, BR20, BR500, CO2, SP8)</strong> dengan rincian:</p>

    <table class="info">
        <tr><td width="180">Kode / Nama Pelanggan</td><td>: <strong>{{ $detail->kode_pelanggan }} — {{ $detail->nama_pelanggan }}</strong></td></tr>
        <tr><td>Alamat</td><td>: {{ $detail->alamat_pelanggan ?? '-' }}</td></tr>
        <tr><td>Cabang</td><td>: {{ $programikatan->nama_cabang }}</td></tr>
        <tr><td>Periode Program</td><td>: 1 Januari 2027 – 31 Juli 2027 (Kumulatif 6 Bulan Jan–Jun 2027)</td></tr>
    </table>

    <div class="box">
        <table class="info" style="margin:0;">
            <tr><td width="220">Status Peserta</td><td>: <strong>{{ $detail->is_new_outlet ? 'Pelanggan Baru (New Outlet - Bulan Daftar '.$detail->bulan_daftar.')' : 'Pelanggan Existing' }}</strong></td></tr>
            <tr><td>Baseline Qty (Jul–Des 2026)</td><td>: {{ formatAngka($detail->baseline_qty) }} dus</td></tr>
            <tr><td>Target Growth</td><td>: {{ $detail->is_new_outlet ? 'Proporsional (10 dus/bln)' : number_format($detail->growth_percent, 1) . '%' }}</td></tr>
            <tr><td><strong>Total Target Qty (6 Bulan)</strong></td><td>: <strong>{{ formatAngka($detail->total_target_qty) }} dus</strong></td></tr>
            <tr><td>TOP Kredit Maksimal</td><td>: {{ $detail->top }} hari (Metode Reward: {{ $detail->metode_pembayaran }})</td></tr>
        </table>
    </div>

    <p>Ketentuan reward per dus: BR20 (Rp 6.500), BR500 (Rp 17.000), SC (Rp 7.000), SP8 (Rp 3.000), CO2 (Rp 11.500). Pencairan dilakukan per semester (Juli 2027) apabila total realisasi komulatif 6 bulan mencapai target, tanpa melebihi batas TOP 35 hari dan tidak berlaku retur potong faktur.</p>

    <table style="width:100%; margin-top:40px; text-align:center;">
        <tr>
            <td width="50%">Pelanggan,<br><br><br><br><strong>({{ $detail->nama_pelanggan }})</strong></td>
            <td width="50%">CV Makmur Permata,<br><br><br><br><strong>(Sales / Branch Manager)</strong></td>
        </tr>
    </table>
</body>
</html>
