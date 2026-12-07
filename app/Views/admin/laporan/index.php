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
        <div>
            <h3 class="fw-bold text-primary mb-0">Laporan Keuangan Kos</h3>
            <small class="text-muted">Rekapitulasi pemasukan sewa berstatus Lunas</small>
        </div>
        <div>
            <a href="<?= base_url("admin/laporan/pdf?bulan=$bulan&tahun=$tahun") ?>" target="_blank" class="btn btn-danger me-1">
                Ekspor PDF
            </a>
            <a href="<?= base_url("admin/laporan/excel?bulan=$bulan&tahun=$tahun") ?>" class="btn btn-success">
                Ekspor Excel
            </a>
        </div>
    </div>

    <!-- Form Filter Periode -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="<?= base_url('admin/laporan') ?>" method="get" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Pilih Bulan (Kosongkan untuk Laporan Tahunan)</label>
                    <select name="bulan" class="form-select">
                        <option value="">-- Semua Bulan (Setahun Penuh) --</option>
                        <?php
                        $namaBulan = [
                            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                        ];
                        foreach ($namaBulan as $kode => $nama) : ?>
                            <option value="<?= $kode ?>" <?= $bulan == $kode ? 'selected' : '' ?>><?= $nama ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Pilih Tahun</label>
                    <select name="tahun" class="form-select">
                        <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--) : ?>
                            <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Tampilkan Laporan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Rekapitulasi -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal Lunas</th>
                            <th>Nama Penghuni</th>
                            <th>Kamar</th>
                            <th>Periode Tagihan</th>
                            <th class="text-end">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($laporan)) : ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Tidak ada transaksi lunas pada periode ini.</td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1; foreach ($laporan as $l) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= date('d/m/Y', strtotime($l['updated_at'])) ?></td>
                                <td class="fw-semibold"><?= esc($l['nama_penghuni']) ?></td>
                                <td><?= esc($l['nomor_kamar']) ?></td>
                                <td><?= esc($l['bulan_tagihan']) ?></td>
                                <td class="text-end">Rp <?= number_format($l['jumlah_bayar'], 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="5" class="text-end">TOTAL PEMASUKAN</td>
                            <td class="text-end text-success fs-5">Rp <?= number_format($total, 0, ',', '.') ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
