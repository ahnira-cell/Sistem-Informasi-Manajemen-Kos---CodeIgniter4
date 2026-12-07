<?php

namespace App\Controllers;

use App\Models\PembayaranModel;
use Dompdf\Dompdf;

class LaporanController extends BaseController
{
    protected $pembayaranModel;

    public function __construct()
    {
        $this->pembayaranModel = new PembayaranModel();
    }

    // Halaman Utama Laporan dengan Filter
    public function index()
    {
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $laporan = $this->pembayaranModel->getLaporanKeuangan($bulan, $tahun);
        $total   = array_sum(array_column($laporan, 'jumlah_bayar'));

        $data = [
            'title'   => 'Laporan Keuangan Kos',
            'laporan' => $laporan,
            'total'   => $total,
            'bulan'   => $bulan,
            'tahun'   => $tahun,
        ];

        return view('admin/laporan/index', $data);
    }

    // Ekspor Laporan ke PDF
    public function exportPdf()
    {
        $bulan = $this->request->getGet('bulan');
        $tahun = $this->request->getGet('tahun');

        $laporan = $this->pembayaranModel->getLaporanKeuangan($bulan, $tahun);
        $total   = array_sum(array_column($laporan, 'jumlah_bayar'));

        $html = view('pdf/laporan_keuangan', [
            'laporan' => $laporan,
            'total'   => $total,
            'bulan'   => $bulan,
            'tahun'   => $tahun,
        ]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $periode = ($bulan ? "Bulan_{$bulan}_" : "Tahunan_") . $tahun;
        $dompdf->stream("Laporan_Keuangan_Kos_{$periode}.pdf", ['Attachment' => false]);
    }

    // Ekspor Laporan ke Excel (.xls)
    public function exportExcel()
    {
        $bulan = $this->request->getGet('bulan');
        $tahun = $this->request->getGet('tahun');

        $laporan = $this->pembayaranModel->getLaporanKeuangan($bulan, $tahun);
        $total   = array_sum(array_column($laporan, 'jumlah_bayar'));

        $periode = ($bulan ? "Bulan_{$bulan}_" : "Tahunan_") . $tahun;
        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Keuangan_Kos_{$periode}.xls");

        return view('pdf/laporan_keuangan', [
            'laporan' => $laporan,
            'total'   => $total,
            'bulan'   => $bulan,
            'tahun'   => $tahun,
        ]);
    }
}
