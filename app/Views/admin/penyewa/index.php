<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link href="<?= base_url('bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link href="<?= base_url('css/modern-style.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">

<?= $this->include('layout/navbar_admin') ?>

<div class="container py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary">Manajemen Data Penyewa</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahPenyewa">
            + Daftarkan Penyewa Baru
        </button>
    </div>

    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= session()->getFlashdata('pesan') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>


    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Penghuni</th>
                            <th>Email Login</th>
                            <th>Kamar</th>
                            <th>Tanggal Masuk</th>
                            <th>Status Sewa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($penyewa as $p) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-bold"><?= esc($p['nama_penghuni']) ?></td>
                            <td><?= esc($p['email']) ?></td>
                            <td><span class="badge bg-dark"><?= esc($p['nomor_kamar']) ?></span></td>
                            <td><?= date('d M Y', strtotime($p['tanggal_masuk'])) ?></td>
                            <td>
                                <span class="badge <?= $p['status_sewa'] == 'Aktif' ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= esc($p['status_sewa']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($p['status_sewa'] == 'Aktif') : ?>
                                    <a href="<?= base_url('admin/penyewa/checkout/' . $p['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Akhiri masa sewa penghuni ini? Kamar akan otomatis berstatus Tersedia.')">
                                        Checkout / Keluar
                                    </a>
                                <?php else : ?>
                                    <span class="text-muted small">Selesai</span>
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

<!-- Modal Tambah Penyewa -->
<div class="modal fade" id="modalTambahPenyewa" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('admin/penyewa/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title">Penempatan & Pendaftaran Penyewa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Pilihan Sumber Akun -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">Sumber Akun Penghuni</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="tipe_akun" id="akunExisting" value="existing" checked onchange="toggleFormAkun()">
                            <label class="btn btn-outline-primary" for="akunExisting">Pilih Akun Terdaftar</label>

                            <input type="radio" class="btn-check" name="tipe_akun" id="akunBaru" value="baru" onchange="toggleFormAkun()">
                            <label class="btn btn-outline-primary" for="akunBaru">Buat Akun Baru</label>
                        </div>
                    </div>

                    <!-- Form 1: Pilih Akun yang Sudah Registrasi -->
                    <div id="boxAkunExisting" class="mb-3">
                        <label class="form-label">Pilih Akun Penghuni</label>
                        <select name="user_id" id="inputUserId" class="form-select">
                            <option value="">-- Pilih Akun yang Sudah Mendaftar --</option>
                            <?php foreach ($akun_tersedia as $akun) : ?>
                                <option value="<?= $akun['id'] ?>">
                                    <?= esc($akun['nama']) ?> (<?= esc($akun['email']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Menampilkan akun hasil registrasi mandiri yang belum mendapat kamar.</div>
                    </div>

                    <!-- Form 2: Input Akun Baru Manual -->
                    <div id="boxAkunBaru" class="d-none">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" id="inputNama" class="form-control" placeholder="Nama lengkap penghuni">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email (Untuk Login Penghuni)</label>
                            <input type="email" name="email" id="inputEmail" class="form-control" placeholder="nama@email.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password Akun</label>
                            <input type="password" name="password" id="inputPassword" class="form-control" placeholder="Minimal 6 karakter">
                        </div>
                    </div>

                    <hr>

                    <!-- Pilihan Kamar Kosong -->
                    <div class="mb-3">
                        <label class="form-label">Pilih Kamar Kosong</label>
                        <select name="kamar_id" class="form-select" required>
                            <option value="">-- Pilih Kamar Tersedia --</option>
                            <?php foreach ($kamar_tersedia as $kt) : ?>
                                <option value="<?= $kt['id'] ?>">
                                    Kamar <?= esc($kt['nomor_kamar']) ?> - <?= esc($kt['tipe_kamar']) ?> (Rp <?= number_format($kt['harga_bulanan'], 0, ',', '.') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan & Aktifkan Sewa</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleFormAkun() {
    const isExisting = document.getElementById('akunExisting').checked;
    document.getElementById('boxAkunExisting').classList.toggle('d-none', !isExisting);
    document.getElementById('boxAkunBaru').classList.toggle('d-none', isExisting);

    document.getElementById('inputUserId').required = isExisting;
    document.getElementById('inputNama').required = !isExisting;
    document.getElementById('inputEmail').required = !isExisting;
    document.getElementById('inputPassword').required = !isExisting;
}
</script>


<script src="<?= base_url('bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
