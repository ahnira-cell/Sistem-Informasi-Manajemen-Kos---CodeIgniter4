<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SIM-Kos Modern</title>
    <link href="<?= base_url('bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm p-4">
                <div class="text-center mb-4">
                    <h4 class="fw-bold text-primary mb-1">Daftar Akun Baru</h4>
                    <small class="text-muted">Buat akun penghuni SIM-Kos Modern</small>
                </div>

                <!-- Menampilkan Daftar Error Validasi -->
                <?php if (session()->getFlashdata('errors')) : ?>
                    <div class="alert alert-danger py-2 small">
                        <ul class="mb-0 ps-3">
                            <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('register/process') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= old('nama') ?>" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Alamat Email</label>
                        <input type="email" name="email" class="form-control" value="<?= old('email') ?>" placeholder="contoh@email.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Password (min. 8 karakter)</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Ulangi Password</label>
                        <input type="password" name="password_confirm" class="form-control" placeholder="Ketik ulang password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Unit Kamar Pilihan</label>
                        <select name="kamar_id" class="form-select" required>
                            <option value="">-- Pilih Kamar Tersedia --</option>
                            <?php 
                                $db = \Config\Database::connect();
                                $kamarTersedia = $db->table('kamar')->where('status', 'Tersedia')->get()->getResultArray();
                                $kamarDipilih  = $_GET['kamar'] ?? old('kamar_id');
                            ?>
                            <?php foreach ($kamarTersedia as $kt) : ?>
                                <option value="<?= $kt['id'] ?>" <?= ($kamarDipilih == $kt['id']) ? 'selected' : '' ?>>
                                    Kamar <?= esc($kt['nomor_kamar']) ?> - <?= esc($kt['tipe_kamar']) ?> (Rp <?= number_format($kt['harga_bulanan'], 0, ',', '.') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>


                    <button type="submit" class="btn btn-primary w-100 fw-semibold">Daftar Sekarang</button>
                </form>

                <div class="text-center mt-3 small">
                    Sudah punya akun? <a href="<?= base_url('login') ?>" class="text-decoration-none fw-semibold">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
