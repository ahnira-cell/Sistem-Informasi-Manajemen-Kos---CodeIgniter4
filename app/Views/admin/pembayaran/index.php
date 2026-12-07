<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link href="<?= base_url('bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link href="<?= base_url('css/modern-style.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">

<?= $this->include('layout/navbar_admin') ?>

<div class="container py-3">
    <!-- Header Halaman Tunggal -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-0">Verifikasi Pembayaran Sewa</h3>
            <small class="text-muted">Kelola tagihan bulanan dan konfirmasi bukti transfer penghuni</small>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalGenerateTagihan">
            + Buat Tagihan Bulanan
        </button>
    </div>

    <!-- Notifikasi -->
    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= session()->getFlashdata('pesan') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Tabel Daftar Pembayaran -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Penghuni</th>
                            <th>Kamar</th>
                            <th>Bulan Tagihan</th>
                            <th>Nominal</th>
                            <th>Bukti Transfer</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($pembayaran as $p) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-semibold"><?= esc($p['nama_penghuni']) ?></td>
                            <td><span class="badge bg-dark"><?= esc($p['nomor_kamar']) ?></span></td>
                            <td><?= esc($p['bulan_tagihan']) ?></td>
                            <td>Rp <?= number_format($p['jumlah_bayar'], 0, ',', '.') ?></td>
                            <td>
                                <?php if ($p['bukti_transfer']) : ?>
                                    <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#modalBukti<?= $p['id'] ?>">
                                        Lihat Foto
                                    </button>
                                <?php else : ?>
                                    <span class="text-muted small">Belum ada</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                    $badge = 'bg-danger';
                                    if ($p['status_bayar'] == 'Menunggu Verifikasi') $badge = 'bg-warning text-dark';
                                    if ($p['status_bayar'] == 'Lunas') $badge = 'bg-success';
                                ?>
                                <span class="badge <?= $badge ?>"><?= esc($p['status_bayar']) ?></span>
                            </td>
                            <td>
                                <?php if ($p['status_bayar'] == 'Menunggu Verifikasi') : ?>
                                    <a href="<?= base_url('admin/pembayaran/verifikasi/' . $p['id']) ?>" class="btn btn-sm btn-success" onclick="return confirm('Konfirmasi pembayaran ini sudah valid dan lunas?')">
                                        Verifikasi Lunas
                                    </a>
                                <?php elseif ($p['status_bayar'] == 'Lunas') : ?>
                                    <a href="<?= base_url('kuitansi/cetak/' . $p['id']) ?>" target="_blank" class="btn btn-sm btn-outline-success">
                                        Cetak PDF
                                    </a>
                                <?php else : ?>
                                    <span class="text-muted small">Menunggu bayar</span>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Modal Pratinjau Foto Bukti Transfer -->
                        <?php if ($p['bukti_transfer']) : ?>
                        <div class="modal fade" id="modalBukti<?= $p['id'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Bukti Transfer - <?= esc($p['nama_penghuni']) ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <img src="<?= base_url('uploads/bukti/' . esc($p['bukti_transfer'])) ?>" class="img-fluid rounded shadow-sm" alt="Bukti Transfer">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                        <?php if ($p['status_bayar'] == 'Menunggu Verifikasi') : ?>
                                            <a href="<?= base_url('admin/pembayaran/verifikasi/' . $p['id']) ?>" class="btn btn-success">Terima & Set Lunas</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Generate Tagihan Bulanan -->
<div class="modal fade" id="modalGenerateTagihan" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('admin/pembayaran/generate') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title">Terbitkan Tagihan Bulanan Otomatis</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info small">
                        Sistem akan otomatis membuat tagihan berstatus <strong>Belum Bayar</strong> untuk seluruh penyewa aktif sesuai harga kamar masing-masing.
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Periode Bulan Tagihan</label>
                        <input type="text" name="bulan_tagihan" class="form-control" value="<?= date('F Y') ?>" placeholder="Contoh: Desember 2026" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Terbitkan Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?= base_url('bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
