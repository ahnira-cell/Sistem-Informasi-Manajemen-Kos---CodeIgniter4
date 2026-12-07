<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link href="<?= base_url('bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar Dinamis Berdasarkan Role -->
<?php if (session()->get('role') === 'admin') : ?>
    <?= $this->include('layout/navbar_admin') ?>
<?php else : ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('penghuni/dashboard') ?>">SIM-Kos Modern</a>
            <div class="d-flex align-items-center text-white">
                <a href="<?= base_url('penghuni/dashboard') ?>" class="btn btn-sm btn-light text-primary fw-semibold me-2">Kembali ke Dashboard</a>
                <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-outline-light">Keluar</a>
            </div>
        </div>
    </nav>
<?php endif; ?>

<div class="container py-3">
    <div class="mb-4">
        <h3 class="fw-bold text-primary mb-0">Pengaturan Akun</h3>
        <small class="text-muted">Perbarui informasi identitas dan keamanan kata sandi Anda</small>
    </div>

    <!-- Notifikasi Sukses / Error -->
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
    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                <?php foreach (session()->getFlashdata('errors') as $err) : ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Kartu 1: Ubah Informasi Profil -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Informasi Pribadi</h6>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('profil/update') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?= esc($user['nama']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Alamat Email</label>
                            <input type="email" name="email" class="form-control" value="<?= esc($user['email']) ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold small">Peran Akun</label>
                            <input type="text" class="form-control bg-light" value="<?= ucfirst(esc($user['role'])) ?>" readonly>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan Profil</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kartu 2: Ganti Kata Sandi -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Keamanan & Kata Sandi</h6>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('profil/password') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Kata Sandi Saat Ini</label>
                            <input type="password" name="password_lama" class="form-control" placeholder="Masukkan kata sandi lama" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Kata Sandi Baru</label>
                            <input type="password" name="password_baru" class="form-control" placeholder="Minimal 6 karakter" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold small">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi kata sandi baru" required>
                        </div>
                        <button type="submit" class="btn btn-warning fw-semibold">Perbarui Kata Sandi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
