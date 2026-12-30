<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Kesepakatan Program 2027 - {{ $detail->kode_pelanggan }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #1e293b; margin: 30px; line-height: 1.5; }
        h2 { text-align: center; margin-bottom: 4px; font-size: 15px; text-transform: uppercase; }
        .sub { text-align: center; margin-bottom: 20px; font-size: 11px; color: #475569; }
        table.info { width: 100%; border-collapse: collapse; margin: 12px 0; }
        table.info td { padding: 4px 6px; vertical-align: top; }
        table.box { width: 100%; border-collapse: collapse; margin: 14px 0; }
        table.box th, table.box td { border: 1px solid #94a3b8; padding: 6px 8px; }
        table.box th { background: #f1f5f9; text-align: left; }
        .ttd { width: 100%; margin-top: 40px; }
        .ttd td { width: 50%; text-align: center; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom:10px;">
        <button onclick="window.print()">Cetak</button>
    </div>
    <h2>SURAT KESEPAKATAN PROGRAM IKATAN TARGET PRODUK 2027</h2>
    <div class="sub">No. Pengajuan: {{ $programikatan->no_pengajuan }}</div>

    <p>Yang bertanda tangan di bawah ini menyatakan sepakat mengikuti <strong>Program Ikatan Target Produk 2027</strong> (BB, DEP, BP500, SP, SP500, P1000, PP500):</p>

    <table class="info">
        <tr><td width="160">Kode / Nama Pelanggan</td><td>: <strong>{{ $detail->kode_pelanggan }} — {{ $detail->nama_pelanggan }}</strong></td></tr>
        <tr><td>Alamat</td><td>: {{ $detail->alamat_pelanggan }}</td></tr>
        <tr><td>Cabang</td><td>: {{ textUpperCase($programikatan->nama_cabang) }}</td></tr>
        <tr><td>Periode Program</td><td>: {{ date('d/m/Y', strtotime($programikatan->periode_dari)) }} s/d {{ date('d/m/Y', strtotime($programikatan->periode_sampai)) }}</td></tr>
    </table>

    <table class="box">
        <tr><th>Baseline Omzet 6 Bulan (Jul – Des 2026)</th><td>Rp {{ formatAngka($detail->baseline_omzet) }} ({{ $detail->baseline_tier_label }})</td></tr>
        <tr><th>Target Growth (6 Bulan)</th><td>Rp {{ formatAngka($detail->growth_target) }}</td></tr>
        <tr><th>Total Target Omzet 6 Bulan</th><td><strong>Rp {{ formatAngka($detail->total_target_omzet) }}</strong></td></tr>
        <tr><th>Estimasi Reward (1 Semester)</th><td><strong>Rp {{ formatAngka($detail->reward_estimasi) }}</strong></td></tr>
        <tr><th>Ketentuan TOP & Pembayaran</th><td>Maksimal {{ $detail->top }} hari • Metode: {{ $detail->metode_pembayaran }} • Tidak berlaku retur potong faktur</td></tr>
    </table>

    <table class="ttd">
        <tr>
            <td>Pelanggan,<br><br><br><br><strong>( {{ $detail->nama_pelanggan }} )</strong></td>
            <td>Perwakilan Perusahaan,<br><br><br><br><strong>( ________________________ )</strong></td>
        </tr>
    </table>
</body>
</html>
