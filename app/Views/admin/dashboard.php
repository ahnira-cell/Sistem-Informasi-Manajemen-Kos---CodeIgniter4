<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link href="<?= base_url('bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('css/modern-style.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">

<?= $this->include('layout/navbar_admin') ?>

<div class="container py-3">
    <div class="mb-4">
        <h3 class="fw-bold text-primary mb-0">Ringkasan Operasional Kos</h3>
        <small class="text-muted">Pantau keterisian kamar dan pemasukan periode <?= esc($bulan_ini) ?></small>
    </div>

    <!-- 4 Kartu Statistik Utama -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card card-stat border-start border-primary border-4 h-100">
                <div class="card-body">
                    <span class="text-muted small fw-semibold text-uppercase">Total Unit Kamar</span>
                    <h2 class="fw-bold mt-2 mb-0"><?= $total_kamar ?> <small class="fs-6 fw-normal text-muted">Kamar</small></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-stat border-start border-success border-4 h-100">
                <div class="card-body">
                    <span class="text-muted small fw-semibold text-uppercase">Kamar Tersedia</span>
                    <h2 class="fw-bold text-success mt-2 mb-0"><?= $kamar_tersedia ?> <small class="fs-6 fw-normal text-muted">Kosong</small></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-stat border-start border-warning border-4 h-100">
                <div class="card-body">
                    <span class="text-muted small fw-semibold text-uppercase">Perlu Verifikasi</span>
                    <h2 class="fw-bold text-warning mt-2 mb-0"><?= $perlu_verifikasi ?> <small class="fs-6 fw-normal text-muted">Bukti</small></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-stat border-start border-info border-4 h-100">
                <div class="card-body">
                    <span class="text-muted small fw-semibold text-uppercase">Pemasukan (<?= esc($bulan_ini) ?>)</span>
                    <h4 class="fw-bold text-dark mt-2 mb-0">Rp <?= number_format($total_pemasukan, 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Bar Tingkat Okupansi Kamar -->
    <?php $persenTerisi = $total_kamar > 0 ? round(($kamar_terisi / $total_kamar) * 100) : 0; ?>
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
                <span class="fw-semibold">Tingkat Okupansi Kamar</span>
                <span class="fw-bold text-primary"><?= $kamar_terisi ?> dari <?= $total_kamar ?> Kamar Terisi (<?= $persenTerisi ?>%)</span>
            </div>
            <div class="progress rounded-pill" style="height: 12px;">
                <div class="progress-bar bg-primary" style="width: <?= $persenTerisi ?>%"></div>
            </div>
        </div>
    </div>

    <!-- Tabel 5 Aktivitas Pembayaran Terbaru -->
    <div class="card">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-0">
            <h6 class="fw-bold mb-0">Aktivitas Pembayaran Terbaru</h6>
            <a href="<?= base_url('admin/pembayaran') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Penghuni</th>
                            <th>Kamar</th>
                            <th>Bulan</th>
                            <th>Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($transaksi_terbaru)) : ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada aktivitas pembayaran tercatat.</td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($transaksi_terbaru as $t) : ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($t['nama_penghuni']) ?></td>
                                <td><span class="badge bg-dark"><?= esc($t['nomor_kamar']) ?></span></td>
                                <td><?= esc($t['bulan_tagihan']) ?></td>
                                <td>Rp <?= number_format($t['jumlah_bayar'], 0, ',', '.') ?></td>
                                <td>
                                    <?php
                                        $badge = 'bg-danger';
                                        if ($t['status_bayar'] == 'Menunggu Verifikasi') $badge = 'bg-warning text-dark';
                                        if ($t['status_bayar'] == 'Lunas') $badge = 'bg-success';
                                    ?>
                                    <span class="badge <?= $badge ?>"><?= esc($t['status_bayar']) ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
