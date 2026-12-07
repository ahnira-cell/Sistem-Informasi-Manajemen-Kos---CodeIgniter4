<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> - SIM-Kos Modern</title>
    <link href="<?= base_url('bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">

<?= $this->include('layout/navbar_admin') ?>

<div class="container py-3">
    <div class="mb-4">
        <h3 class="fw-bold text-primary mb-0">Kelola Pengguna</h3>
        <small class="text-muted">Atur hak akses (role) pengguna aplikasi SIM-Kos Modern</small>
    </div>

    <!-- Notifikasi -->
    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('pesan')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role Saat Ini</th>
                            <th>Ubah Role & Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u) : ?>
                        <tr>
                            <td><?= esc($u['id']) ?></td>
                            <td class="fw-semibold"><?= esc($u['nama']) ?></td>
                            <td><?= esc($u['email']) ?></td>
                            <td>
                                <span class="badge <?= $u['role'] === 'admin' ? 'bg-primary' : 'bg-secondary' ?>">
                                    <?= esc($u['role']) ?>
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <?php if ($u['id'] == session()->get('user_id')) : ?>
                                    <span class="text-muted fst-italic small">Akun Anda (tidak bisa diubah)</span>
                                <?php else : ?>
                                    <div class="d-flex gap-2 align-items-center">
                                        <form action="<?= base_url('admin/pengguna/ubahRole/' . $u['id']) ?>" method="post" class="d-flex gap-2 m-0">
                                            <?= csrf_field() ?>
                                            <select name="role" class="form-select form-select-sm" style="width: 120px;">
                                                <option value="penghuni" <?= $u['role'] == 'penghuni' ? 'selected' : '' ?>>penghuni</option>
                                                <option value="admin" <?= $u['role'] == 'admin' ? 'selected' : '' ?>>admin</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                        </form>

                                        <a href="<?= base_url('admin/pengguna/delete/' . $u['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus akun ini? Semua riwayat sewa akun ini juga akan terhapus.')">
                                            Hapus
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </td>

                        </tr>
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
