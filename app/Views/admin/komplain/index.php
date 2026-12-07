<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link href="<?= base_url('bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">

<?= $this->include('layout/navbar_admin') ?>

<div class="container py-3">
    <div class="mb-4">
        <h3 class="fw-bold text-primary mb-0">Keluhan & Perbaikan Fasilitas</h3>
        <small class="text-muted">Pantau dan tindak lanjuti laporan kerusakan dari penghuni kos</small>
    </div>

    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= session()->getFlashdata('pesan') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Penghuni & Kamar</th>
                            <th>Keluhan</th>
                            <th>Foto</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($komplain as $km) : ?>
                        <tr>
                            <td class="small"><?= date('d/m/Y', strtotime($km['created_at'])) ?></td>
                            <td>
                                <div class="fw-bold"><?= esc($km['nama_penghuni']) ?></div>
                                <span class="badge bg-dark">Kamar <?= esc($km['nomor_kamar']) ?></span>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= esc($km['judul']) ?></div>
                                <small class="text-muted"><?= esc($km['deskripsi']) ?></small>
                            </td>
                            <td>
                                <?php if ($km['foto_bukti']) : ?>
                                    <a href="<?= base_url('uploads/komplain/' . $km['foto_bukti']) ?>" target="_blank" class="btn btn-sm btn-outline-info">Lihat Foto</a>
                                <?php else : ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                    $bg = 'bg-secondary';
                                    if ($km['status'] == 'Diproses') $bg = 'bg-warning text-dark';
                                    if ($km['status'] == 'Selesai') $bg = 'bg-success';
                                ?>
                                <span class="badge <?= $bg ?>"><?= esc($km['status']) ?></span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTindakLanjut<?= $km['id'] ?>">
                                    Tindak Lanjuti
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Tindak Lanjut Admin -->
                        <div class="modal fade" id="modalTindakLanjut<?= $km['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="<?= base_url('admin/komplain/update/' . $km['id']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title">Tindak Lanjut Keluhan Kamar <?= esc($km['nomor_kamar']) ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold small">Status Penanganan</label>
                                                <select name="status" class="form-select">
                                                    <option value="Menunggu" <?= $km['status'] == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                                                    <option value="Diproses" <?= $km['status'] == 'Diproses' ? 'selected' : '' ?>>Diproses (Sedang Diperbaiki)</option>
                                                    <option value="Selesai" <?= $km['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai Diperbaiki</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold small">Catatan / Tanggapan untuk Penghuni</label>
                                                <textarea name="catatan_admin" class="form-control" rows="3" placeholder="Contoh: Teknisi AC akan datang besok jam 10 pagi."><?= esc($km['catatan_admin']) ?></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan Status</button>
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

<script src="<?= base_url('bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
