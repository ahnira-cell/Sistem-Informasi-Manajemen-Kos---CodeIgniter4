<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
    <link href="<?= base_url('bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="card shadow-sm border-0 p-4 text-center" style="max-width: 450px;">
        <h3 class="fw-bold text-danger">403 - Akses Ditolak</h3>
        <p class="text-muted">Akun Anda tidak memiliki hak untuk membuka halaman ini.</p>
        <?php $kembali = session()->get('role') === 'admin' ? base_url('admin/dashboard') : base_url('penghuni/dashboard'); ?>
        <a href="<?= $kembali ?>" class="btn btn-primary btn-sm">Kembali ke Dashboard</a>
    </div>
</body>
</html>
