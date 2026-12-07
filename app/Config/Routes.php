<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/login', 'AuthController::index');
$routes->get('/captcha-image', 'AuthController::captchaImage');
$routes->post('/login/process', 'AuthController::loginProcess');
$routes->get('/logout', 'AuthController::logout');

// Rute Register (Ditambahkan)
$routes->get('/register', 'AuthController::register');
$routes->post('/register/process', 'AuthController::registerProcess');

// Cetak Kuitansi PDF (Bisa diakses Admin & Penghuni)
$routes->get('kuitansi/cetak/(:num)', 'PembayaranController::cetakKuitansi/$1', ['filter' => 'role:admin,penghuni']);

// Grup Halaman Khusus Admin
$routes->group('admin', ['filter' => 'role:admin'], function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');
    
    // Rute Kamar
    $routes->get('kamar', 'KamarController::index');
    $routes->post('kamar/store', 'KamarController::store');
    $routes->post('kamar/update/(:num)', 'KamarController::update/$1');
    $routes->get('kamar/delete/(:num)', 'KamarController::delete/$1');

    // Rute Penyewa
    $routes->get('penyewa', 'PenyewaController::index');
    $routes->post('penyewa/store', 'PenyewaController::store');
    $routes->get('penyewa/checkout/(:num)', 'PenyewaController::checkout/$1');

    // Rute Pembayaran
    $routes->get('pembayaran', 'PembayaranController::index');
    $routes->post('pembayaran/generate', 'PembayaranController::generateTagihan');
    $routes->get('pembayaran/verifikasi/(:num)', 'PembayaranController::verifikasi/$1');

    // Rute Laporan
    $routes->get('laporan', 'LaporanController::index');
    $routes->get('laporan/pdf', 'LaporanController::exportPdf');
    $routes->get('laporan/excel', 'LaporanController::exportExcel');

    // Rute Keluhan & Pengguna
    $routes->get('komplain', 'KomplainController::index');
    $routes->post('komplain/update/(:num)', 'KomplainController::updateStatus/$1');

    $routes->get('pengguna', 'PenggunaController::index');
    $routes->post('pengguna/store', 'PenggunaController::store');
    $routes->post('pengguna/ubahRole/(:num)', 'PenggunaController::ubahRole/$1');
    $routes->get('pengguna/delete/(:num)', 'PenggunaController::delete/$1');
});

// Grup Halaman Khusus Penghuni
$routes->group('penghuni', ['filter' => 'role:penghuni'], function ($routes) {
    $routes->get('dashboard', 'PenghuniController::index');
    $routes->post('pembayaran/upload/(:num)', 'PembayaranController::uploadBukti/$1');
    $routes->post('komplain/store', 'KomplainController::store');
});
