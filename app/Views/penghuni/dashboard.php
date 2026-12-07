<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penghuni Kos</title>
    <link href="<?= base_url('bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link href="<?= base_url('css/modern-style.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">SIM-Kos Modern</a>
        <div class="d-flex align-items-center text-white">
            <a href="<?= base_url('profil') ?>" class="text-white text-decoration-none me-3 small">
                Halo, <strong><?= esc(session()->get('nama')) ?></strong> ( 🖋️Edit profil)
            </a>
            <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-outline-light">Keluar</a>
        </div>
    </div>
</nav>

<div class="container py-5">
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

    <?php if (!$kamar) : ?>
        <div class="alert alert-warning border-0 shadow-sm mb-4">
            <strong>Akun Anda belum terhubung dengan unit kamar.</strong> Silakan hubungi pemilik kos untuk konfirmasi penempatan kamar Anda.
        </div>
    <?php endif; ?>


    <!-- Info Kamar Aktif -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="text-muted mb-1">Kamar Anda Saat Ini</h5>
                <h3 class="fw-bold text-primary mb-0">Kamar <?= esc($kamar['nomor_kamar'] ?? '-') ?></h3>
                <small class="text-secondary"><?= esc($kamar['tipe_kamar'] ?? '') ?></small>
            </div>
            <div class="text-end">
                <span class="text-muted d-block">Biaya Sewa Bulanan</span>
                <h4 class="fw-bold mb-0">Rp <?= number_format($kamar['harga_bulanan'] ?? 0, 0, ',', '.') ?></h4>
            </div>
        </div>
    </div>

    <!-- Tabel Tagihan Pembayaran -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Riwayat & Tagihan Pembayaran</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Bulan Tagihan</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tagihan as $t) : ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($t['bulan_tagihan']) ?></td>
                            <td>Rp <?= number_format($t['jumlah_bayar'], 0, ',', '.') ?></td>
                            <td>
                                <?php
                                    $badge = 'bg-danger';
                                    if ($t['status_bayar'] == 'Menunggu Verifikasi') $badge = 'bg-warning text-dark';
                                    if ($t['status_bayar'] == 'Lunas') $badge = 'bg-success';
                                ?>
                                <span class="badge <?= $badge ?>"><?= esc($t['status_bayar']) ?></span>
                            </td>
                            <td>
                                <?php if ($t['status_bayar'] == 'Belum Bayar') : ?>
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalBayar<?= $t['id'] ?>">
                                        Bayar Sekarang
                                    </button>
                                <?php elseif ($t['status_bayar'] == 'Menunggu Verifikasi') : ?>
                                    <span class="text-muted small">Sedang dicek admin</span>
                                <?php elseif ($t['status_bayar'] == 'Lunas') : ?>
                                    <a href="<?= base_url('kuitansi/cetak/' . $t['id']) ?>" target="_blank" class="btn btn-sm btn-outline-success">
                                        Cetak PDF
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Modal Upload Bukti Transfer -->
                        <div class="modal fade" id="modalBayar<?= $t['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="<?= base_url('penghuni/pembayaran/upload/' . $t['id']) ?>" method="post" enctype="multipart/form-data">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title">Upload Bukti Transfer (<?= esc($t['bulan_tagihan']) ?>)</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="alert alert-info small">
                                                Silakan transfer sebesar <strong>Rp <?= number_format($t['jumlah_bayar'], 0, ',', '.') ?></strong> ke Rekening BCA <strong>1234567890</strong> a.n Pemilik Kos.
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Pilih Foto Bukti Transfer (JPG/PNG, Maks 2MB)</label>
                                                <input type="file" name="bukti_transfer" class="form-control" accept="image/*" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Kirim Bukti</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

    <!-- Bagian Keluhan Fasilitas Kamar -->
    <?php if ($kamar) : ?>
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">Keluhan & Perbaikan Fasilitas Kamar</h5>
            <button class="btn btn-sm btn-warning fw-semibold" data-bs-toggle="modal" data-bs-target="#modalKomplain">
                + Laporkan Kerusakan
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Keluhan</th>
                            <th>Status</th>
                            <th>Tanggapan Pemilik Kos</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($komplain)) : ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada riwayat keluhan.</td></tr>
                        <?php else : ?>
                            <?php foreach ($komplain as $km) : ?>
                            <tr>
                                <td class="small"><?= date('d M Y', strtotime($km['created_at'])) ?></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($km['judul']) ?></div>
                                    <small class="text-muted"><?= esc($km['deskripsi']) ?></small>
                                </td>
                                <td>
                                    <?php
                                        $bg = 'bg-secondary';
                                        if ($km['status'] == 'Diproses') $bg = 'bg-warning text-dark';
                                        if ($km['status'] == 'Selesai') $bg = 'bg-success';
                                    ?>
                                    <span class="badge <?= $bg ?>"><?= esc($km['status']) ?></span>
                                </td>
                                <td class="small text-muted"><?= esc($km['catatan_admin'] ?? 'Belum ada catatan') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Form Laporan Keluhan -->
    <div class="modal fade" id="modalKomplain" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= base_url('penghuni/komplain/store') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h5 class="modal-title">Laporkan Kerusakan Fasilitas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Judul Keluhan</label>
                            <input type="text" name="judul" class="form-control" placeholder="Contoh: AC Kamar Tidak Dingin / Keran Bocor" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Detail Kerusakan</label>
                            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan kondisi kerusakan secara singkat..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Foto Bukti (Opsional, JPG/PNG)</label>
                            <input type="file" name="foto_bukti" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Kirim Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

<script src="<?= base_url('bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
