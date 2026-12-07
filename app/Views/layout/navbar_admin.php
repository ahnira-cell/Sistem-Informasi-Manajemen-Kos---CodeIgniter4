<nav class="navbar navbar-expand-lg navbar-dark navbar-modern mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url('admin/dashboard') ?>">
            SIM-Kos Modern
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link <?= uri_string() == 'admin/dashboard' ? 'active fw-semibold' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= uri_string() == 'admin/kamar' ? 'active fw-semibold' : '' ?>" href="<?= base_url('admin/kamar') ?>">
                        Data Kamar
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= uri_string() == 'admin/penyewa' ? 'active fw-semibold' : '' ?>" href="<?= base_url('admin/penyewa') ?>">
                        Data Penyewa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= uri_string() == 'admin/pembayaran' ? 'active fw-semibold' : '' ?>" href="<?= base_url('admin/pembayaran') ?>">
                        Pembayaran
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= uri_string() == 'admin/laporan' ? 'active fw-semibold' : '' ?>" href="<?= base_url('admin/laporan') ?>">
                        Laporan
                    </a>
                </li>
            </ul>
            
            <div class="d-flex align-items-center text-white gap-3">
                <span class="small bg-white bg-opacity-10 px-3 py-1 rounded-pill">
                    <?= esc(session()->get('nama') ?? 'Admin') ?>
                </span>
                <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-light text-primary fw-bold" onclick="return confirm('Yakin ingin keluar dari sistem?')">
                    Keluar
                </a>
            </div>
        </div>
    </div>
</nav>
