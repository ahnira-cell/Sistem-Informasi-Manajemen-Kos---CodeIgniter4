<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuitansi Pembayaran Kos</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; margin: 0; padding: 15px; }
        .box { border: 2px solid #0d6efd; border-radius: 8px; padding: 25px; position: relative; }
        .header { border-bottom: 2px solid #eee; padding-bottom: 12px; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #0d6efd; }
        .header p { margin: 4px 0 0; font-size: 12px; color: #666; }
        .table-info { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px; }
        .table-info td { padding: 8px 4px; }
        .nominal-box { background-color: #f0f4f8; padding: 12px 15px; border-left: 4px solid #0d6efd; font-size: 18px; font-weight: bold; }
        .stamp { position: absolute; right: 40px; bottom: 55px; border: 3px solid #198754; color: #198754; padding: 8px 16px; font-weight: bold; font-size: 18px; transform: rotate(-8deg); border-radius: 6px; }
        .footer { margin-top: 30px; font-size: 11px; color: #777; text-align: right; }
    </style>
</head>
<body>

<div class="box">
    <div class="header">
        <h2>KUITANSI PEMBAYARAN SEWA KOS</h2>
        <p>SIM-Kos Modern • Bukti Pembayaran Sah Digital</p>
    </div>

    <table class="table-info">
        <tr>
            <td width="160">No. Transaksi</td>
            <td>: <strong>#INV-<?= str_pad($transaksi['id'], 5, '0', STR_PAD_LEFT) ?></strong></td>
        </tr>
        <tr>
            <td>Sudah Terima Dari</td>
            <td>: <strong><?= esc($transaksi['nama_penghuni']) ?></strong></td>
        </tr>
        <tr>
            <td>Unit Kamar</td>
            <td>: Kamar <?= esc($transaksi['nomor_kamar']) ?> (<?= esc($transaksi['tipe_kamar']) ?>)</td>
        </tr>
        <tr>
            <td>Untuk Pembayaran</td>
            <td>: Sewa Kos Bulan <strong><?= esc($transaksi['bulan_tagihan']) ?></strong></td>
        </tr>
        <tr>
            <td>Tanggal Lunas</td>
            <td>: <?= date('d F Y', strtotime($transaksi['updated_at'])) ?></td>
        </tr>
    </table>

    <div class="nominal-box">
        Jumlah Diterima: Rp <?= number_format($transaksi['jumlah_bayar'], 0, ',', '.') ?>
    </div>

    <div class="stamp">LUNAS</div>

    <div class="footer">
        Dicetak otomatis oleh sistem pada <?= date('d/m/Y H:i') ?> WIB
    </div>
</div>

</body>
</html>
