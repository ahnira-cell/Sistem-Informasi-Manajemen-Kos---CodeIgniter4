<?php

namespace App\Controllers;

use App\Models\KamarModel;
use App\Models\PembayaranModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $kamarModel      = new KamarModel();
        $pembayaranModel = new PembayaranModel();

        // 1. Statistik Kamar
        $totalKamar    = $kamarModel->countAll();
        $kamarTersedia = $kamarModel->where('status', 'Tersedia')->countAllResults();
        $kamarTerisi   = $kamarModel->where('status', 'Terisi')->countAllResults();

        // 2. Total Pemasukan Lunas (Bulan Ini)
        $bulanIni = date('F Y');
        $pemasukanQuery = $pembayaranModel
            ->selectSum('jumlah_bayar')
            ->where('status_bayar', 'Lunas')
            ->where('bulan_tagihan', $bulanIni)
            ->first();
        $totalPemasukan = $pemasukanQuery['jumlah_bayar'] ?? 0;

        // 3. Jumlah Tagihan Menunggu Verifikasi
        $perluVerifikasi = $pembayaranModel
            ->where('status_bayar', 'Menunggu Verifikasi')
            ->countAllResults();

        // 4. Ambil 5 Transaksi Terbaru untuk Tabel Cepat
        $transaksiTerbaru = array_slice($pembayaranModel->getLaporanLengkap(), 0, 5);

        $data = [
            'title'             => 'Dashboard Admin - SIM-Kos',
            'total_kamar'       => $totalKamar,
            'kamar_tersedia'    => $kamarTersedia,
            'kamar_terisi'      => $kamarTerisi,
            'total_pemasukan'   => $totalPemasukan,
            'bulan_ini'         => $bulanIni,
            'perlu_verifikasi'  => $perluVerifikasi,
            'transaksi_terbaru' => $transaksiTerbaru,
        ];

        return view('admin/dashboard', $data);
    }
}
