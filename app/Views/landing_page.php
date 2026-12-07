<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link href="<?= base_url('bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link href="<?= base_url('css/modern-style.css') ?>" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 5rem 0 4rem;
            border-bottom-left-radius: 36px;
            border-bottom-right-radius: 36px;
        }
        .room-icon-box {
            height: 150px;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
        }
    </style>
</head>
<body>

<!-- Navbar Publik -->
<nav class="navbar navbar-expand-lg navbar-dark bg-transparent position-absolute w-100 py-3">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= base_url('/') ?>">
            <i class="bi bi-buildings-fill fs-4"></i>
            <span>SIM-Ahnira Kos</span>
        </a>
        <div class="ms-auto">
            <?php if (session()->get('isLoggedIn')) : ?>
                <a href="<?= base_url(session()->get('role') == 'admin' ? 'admin/dashboard' : 'penghuni/dashboard') ?>" class="btn btn-light text-primary fw-bold">
                    <i class="bi bi-speedometer2 me-1"></i> Ke Dashboard
                </a>
            <?php else : ?>
                <a href="<?= base_url('login') ?>" class="btn btn-light text-primary fw-bold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk / Portal
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Hero Banner -->
<section class="hero-section text-center">
    <div class="container pt-4">
        <span class="badge bg-white text-primary mb-3 px-3 py-2">
            <i class="bi bi-check-circle-fill me-1"></i> Tersedia <?= $kamar_tersedia ?> Kamar Kosong Saat Ini
        </span>
        <h1 class="display-5 fw-bold mb-3">Hunian Kos Nyaman, Aman & Modern</h1>
        <p class="lead opacity-75 mx-auto mb-4" style="max-width: 620px;">
            Dilengkapi fasilitas lengkap, akses WiFi berkecepatan tinggi, serta sistem pembayaran tagihan digital yang transparan.
        </p>
        <div class="d-flex justify-content-center gap-2">
            <a href="#katalog-kamar" class="btn btn-light text-primary fw-bold px-4 py-2">
                Lihat Daftar Kamar
            </a>
            <a href="https://wa.me/" target="_blank" class="btn btn-outline-light px-4 py-2">
                <i class="bi bi-whatsapp me-1"></i> Hubungi Pemilik
            </a>
        </div>
    </div>
</section>

<!-- Keunggulan Kos -->
<section class="container my-5">
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="card p-4 h-100 card-stat">
                <div class="text-primary fs-1 mb-2"><i class="bi bi-wifi"></i></div>
                <h5 class="fw-bold">WiFi Cepat 24 Jam</h5>
                <p class="text-muted small mb-0">Koneksi internet stabil di seluruh area kamar untuk mendukung kuliah dan kerja.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 h-100 card-stat">
                <div class="text-primary fs-1 mb-2"><i class="bi bi-shield-check"></i></div>
                <h5 class="fw-bold">Keamanan Terjamin</h5>
                <p class="text-muted small mb-0">Area parkir luas dilengkapi CCTV aktif 24 jam dan akses gerbang khusus penghuni.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 h-100 card-stat">
                <div class="text-primary fs-1 mb-2"><i class="bi bi-receipt"></i></div>
                <h5 class="fw-bold">Pembayaran Digital</h5>
                <p class="text-muted small mb-0">Cek tagihan bulanan, unggah bukti transfer, dan unduh kuitansi PDF langsung dari HP.</p>
            </div>
        </div>
    </div>
</section>

<!-- Katalog Kamar -->
<section id="katalog-kamar" class="container py-4 mb-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">Pilihan Unit Kamar Kos</h2>
        <p class="text-muted">Pilih kamar sesuai kebutuhan dan anggaran Anda</p>
    </div>

    <div class="row g-4">
        <?php if (empty($kamar)) : ?>
            <div class="col-12 text-center text-muted py-5">
                Belum ada data kamar yang ditampilkan.
            </div>
        <?php else : ?>
            <?php foreach ($kamar as $k) : ?>
            <div class="col-md-4">
                <div class="card h-100 card-stat">
                    <div class="room-icon-box d-flex flex-column align-items-center justify-content-center position-relative">
                        <i class="bi bi-door-closed-fill text-primary" style="font-size: 3.5rem;"></i>
                        <span class="fw-bold text-primary mt-1">Kamar <?= esc($k['nomor_kamar']) ?></span>
                        
                        <?php
                            $badge = 'bg-success';
                            if ($k['status'] == 'Terisi') $badge = 'bg-secondary';
                            if ($k['status'] == 'Perbaikan') $badge = 'bg-warning text-dark';
                        ?>
                        <span class="badge <?= $badge ?> position-absolute top-0 end-0 m-3">
                            <?= esc($k['status']) ?>
                        </span>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold mb-1"><?= esc($k['tipe_kamar']) ?></h5>
                        <h4 class="text-primary fw-bold mb-3">
                            Rp <?= number_format($k['harga_bulanan'], 0, ',', '.') ?>
                            <small class="fs-6 text-muted fw-normal">/ bulan</small>
                        </h4>

                        <p class="text-muted small mb-4 flex-grow-1">
                            <i class="bi bi-stars text-warning me-1"></i>
                            <strong>Fasilitas:</strong> <?= esc($k['fasilitas'] ?: 'Standar lengkap') ?>
                        </p>

                        <?php if ($k['status'] == 'Tersedia') : ?>
                            <a href="<?= base_url('register?kamar=' . $k['id']) ?>" class="btn btn-primary w-100">
                                Pesan Kamar Ini
                            </a>
                        <?php else : ?>
                            <button class="btn btn-secondary w-100" disabled>
                                Kamar Sudah <?= esc($k['status']) ?>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- Footer -->
<footer class="bg-white border-top py-4 text-center text-muted small">
    <div class="container">
        &copy; <?= date('Y') ?> <strong>SIM- Ahnira Kos</strong> • Sistem Informasi Manajemen Kos Berbasis CodeIgniter 4
    </div>
</footer>

<script src="<?= base_url('bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
