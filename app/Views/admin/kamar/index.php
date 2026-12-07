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
    <!-- Header Judul & Tombol Sejajar dengan Tabel -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-0">Manajemen Kamar Kos</h3>
            <small class="text-muted">Kelola daftar unit kamar, harga sewa, fasilitas, dan status ketersediaan</small>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            + Tambah Kamar
        </button>
    </div>

    <!-- Notifikasi Sukses -->
    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('pesan') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Tabel Data Kamar -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Kamar</th>
                            <th>Tipe</th>
                            <th>Harga / Bulan</th>
                            <th>Fasilitas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($kamar as $k) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-bold"><?= esc($k['nomor_kamar']) ?></td>
                            <td><?= esc($k['tipe_kamar']) ?></td>
                            <td>Rp <?= number_format($k['harga_bulanan'], 0, ',', '.') ?></td>
                            <td><?= esc($k['fasilitas']) ?></td>
                            <td>
                                <?php
                                    $badge = 'bg-success';
                                    if ($k['status'] == 'Terisi') $badge = 'bg-secondary';
                                    if ($k['status'] == 'Perbaikan') $badge = 'bg-warning text-dark';
                                ?>
                                <span class="badge <?= $badge ?>"><?= esc($k['status']) ?></span>
                            </td>
                            <td class="text-nowrap">
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $k['id'] ?>">Edit</button>
                                <a href="<?= base_url('admin/kamar/delete/' . $k['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus kamar ini?')">Hapus</a>
                            </td>
                        </tr>

                        <!-- Modal Edit Kamar -->
                        <div class="modal fade" id="modalEdit<?= $k['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="<?= base_url('admin/kamar/update/' . $k['id']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Kamar <?= esc($k['nomor_kamar']) ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Nomor Kamar</label>
                                                <input type="text" name="nomor_kamar" class="form-control" value="<?= esc($k['nomor_kamar']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Tipe Kamar</label>
                                                <select name="tipe_kamar" class="form-select">
                                                    <option value="VIP (AC + Kamar Mandi Dalam)" <?= $k['tipe_kamar'] == 'VIP (AC + Kamar Mandi Dalam)' ? 'selected' : '' ?>>VIP (AC + Kamar Mandi Dalam)</option>
                                                    <option value="Standar (Kipas + Kamar Mandi Luar)" <?= $k['tipe_kamar'] == 'Standar (Kipas + Kamar Mandi Luar)' ? 'selected' : '' ?>>Standar (Kipas + Kamar Mandi Luar)</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Harga Bulanan (Rp)</label>
                                                <input type="number" name="harga_bulanan" class="form-control" value="<?= esc($k['harga_bulanan']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Fasilitas</label>
                                                <textarea name="fasilitas" class="form-control" rows="2"><?= esc($k['fasilitas']) ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Status Kamar</label>
                                                <select name="status" class="form-select">
                                                    <option value="Tersedia" <?= $k['status'] == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                                    <option value="Terisi" <?= $k['status'] == 'Terisi' ? 'selected' : '' ?>>Terisi</option>
                                                    <option value="Perbaikan" <?= $k['status'] == 'Perbaikan' ? 'selected' : '' ?>>Perbaikan</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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

<!-- Modal Tambah Kamar -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('admin/kamar/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kamar Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nomor Kamar</label>
                        <input type="text" name="nomor_kamar" class="form-control" placeholder="Contoh: A-03" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipe Kamar</label>
                        <select name="tipe_kamar" class="form-select">
                            <option value="VIP (AC + Kamar Mandi Dalam)">VIP (AC + Kamar Mandi Dalam)</option>
                            <option value="Standar (Kipas + Kamar Mandi Luar)">Standar (Kipas + Kamar Mandi Luar)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga Bulanan (Rp)</label>
                        <input type="number" name="harga_bulanan" class="form-control" placeholder="Contoh: 1200000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fasilitas</label>
                        <textarea name="fasilitas" class="form-control" rows="2" placeholder="Kasur, Lemari, WiFi, Meja Belajar"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Kamar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?= base_url('bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
