<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIM-Kos Modern</title>
    <link href="<?= base_url('bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link href="<?= base_url('css/modern-style.css') ?>" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            max-width: 420px;
            width: 100%;
            border: none;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<div class="container px-3">
    <div class="card login-card shadow-sm mx-auto">
        <div class="card-body p-4 p-sm-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-houses-fill fs-2"></i>
                </div>
                <h3 class="fw-bold text-dark mb-1">SIM- Ahnira Kos</h3>
                <p class="text-muted small">Masuk untuk mengelola atau membayar sewa kos</p>
            </div>


            <!-- Notifikasi Error Login / Akses Ditolak -->
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                    <?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Notifikasi Sukses Registrasi / Logout -->
            <?php if (session()->getFlashdata('pesan')) : ?>
                <div class="alert alert-success alert-dismissible fade show small" role="alert">
                    <?= esc(session()->getFlashdata('pesan')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Form Login -->
                        <!-- Form Login -->
                        <!-- Form Login -->
            <form action="<?= base_url('login/process') ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="<?= old('email') ?>" placeholder="nama@email.com" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Kata Sandi</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                </div>

                <!-- Kolom Captcha Gambar Terdistorsi -->
                <div class="mb-4">
                    <label for="captcha" class="form-label fw-semibold small">Kode Keamanan</label>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <img src="<?= base_url('captcha-image') ?>" id="imgCaptcha" class="rounded border" alt="Captcha">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="refreshCaptcha()" title="Ganti Gambar">
                            ↻ Ganti
                        </button>
                    </div>
                    <input type="text" name="captcha" id="captcha" class="form-control text-uppercase" placeholder="Masukkan 5 kode di atas" maxlength="5" autocomplete="off" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary fw-semibold py-2">Masuk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?= base_url('bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script>
    function refreshCaptcha() {
        document.getElementById('imgCaptcha').src = '<?= base_url('captcha-image') ?>?' + Date.now();
    }
</script>
</body>
</html>
