<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Kos</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2 { margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #999; padding: 8px; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .total-row { font-weight: bold; background-color: #e9ecef; }
    </style>
</head>
<body>

<div class="header">
    <h2>LAPORAN KEUANGAN PEMASUKAN SEWA KOS</h2>
    <p>Periode: <?= $bulan ? "Bulan $bulan Tahun $tahun" : "Tahun $tahun (Full)" ?></p>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal Lunas</th>
            <th>Nama Penghuni</th>
            <th>Nomor Kamar</th>
            <th>Bulan Tagihan</th>
            <th>Nominal (Rp)</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($laporan as $l) : ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= date('d/m/Y', strtotime($l['updated_at'])) ?></td>
            <td><?= esc($l['nama_penghuni']) ?></td>
            <td><?= esc($l['nomor_kamar']) ?></td>
            <td><?= esc($l['bulan_tagihan']) ?></td>
            <td class="text-right"><?= number_format($l['jumlah_bayar'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
        <tr class="total-row">
            <td colspan="5" class="text-right">TOTAL PEMASUKAN</td>
            <td class="text-right">Rp <?= number_format($total, 0, ',', '.') ?></td>
        </tr>
    </tbody>
</table>

</body>
</html>
