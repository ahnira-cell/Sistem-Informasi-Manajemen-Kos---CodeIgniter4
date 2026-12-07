<?php

namespace App\Controllers;

use App\Models\PembayaranModel;
use Dompdf\Dompdf;

class PembayaranController extends BaseController
{
    protected $pembayaranModel;

    public function __construct()
    {
        $this->pembayaranModel = new PembayaranModel();
    }

    // ADMIN: Menampilkan semua riwayat pembayaran
    public function index()
    {
        $data = [
            'title'      => 'Data Pembayaran Sewa',
            'pembayaran' => $this->pembayaranModel->getLaporanLengkap()
        ];
        return view('admin/pembayaran/index', $data);
    }

    // PENGHUNI: Upload bukti transfer
    public function uploadBukti($id)
    {
        $rules = [
            'bukti_transfer' => [
                'rules'  => 'uploaded[bukti_transfer]|max_size[bukti_transfer,2048]|is_image[bukti_transfer]|mime_in[bukti_transfer,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'uploaded' => 'Pilih file bukti transfer terlebih dahulu.',
                    'max_size' => 'Ukuran gambar maksimal 2MB.',
                    'is_image' => 'File harus berupa gambar.',
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', $this->validator->getError('bukti_transfer'));
        }

        $file = $this->request->getFile('bukti_transfer');
        $namaFile = $file->getRandomName();
        $file->move('uploads/bukti', $namaFile);

        $this->pembayaranModel->update($id, [
            'bukti_transfer' => $namaFile,
            'status_bayar'   => 'Menunggu Verifikasi'
        ]);

        return redirect()->back()->with('pesan', 'Bukti transfer berhasil diunggah dan menunggu konfirmasi admin.');
    }

    // ADMIN: Verifikasi pelunasan pembayaran
    public function verifikasi($id)
    {
        $this->pembayaranModel->update($id, [
            'status_bayar' => 'Lunas'
        ]);

        return redirect()->to('/admin/pembayaran')->with('pesan', 'Pembayaran telah diverifikasi sebagai Lunas.');
    }

    public function cetakKuitansi($id)
    {
        $transaksi = $this->pembayaranModel->getDetailKuitansi($id);

        if (!$transaksi || $transaksi['status_bayar'] !== 'Lunas') {
            return redirect()->back()->with('error', 'Kuitansi hanya tersedia untuk pembayaran yang sudah Lunas.');
        }

        // Keamanan: Pastikan penghuni hanya bisa mencetak kuitansinya sendiri
        if (session()->get('role') === 'penghuni' && $transaksi['email'] !== session()->get('email')) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $html = view('pdf/kuitansi', ['transaksi' => $transaksi]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A5', 'landscape');
        $dompdf->render();

        $namaFile = 'Kuitansi_Kos_' . $transaksi['nomor_kamar'] . '_' . str_replace(' ', '_', $transaksi['bulan_tagihan']) . '.pdf';
        $dompdf->stream($namaFile, ['Attachment' => false]); // false = buka pratinjau di browser
    }

        // ADMIN: Generate tagihan massal untuk semua penyewa aktif
    public function generateTagihan()
    {
        $db = \Config\Database::connect();
        $bulanTagihan = $this->request->getPost('bulan_tagihan'); // Contoh: "Desember 2026"

        if (empty($bulanTagihan)) {
            return redirect()->back()->with('error', 'Bulan tagihan wajib diisi.');
        }

        // Ambil semua penyewa aktif beserta harga kamarnya
        $penyewaAktif = $db->table('penyewa')
            ->select('penyewa.id as penyewa_id, kamar.harga_bulanan')
            ->join('kamar', 'kamar.id = penyewa.kamar_id')
            ->where('penyewa.status_sewa', 'Aktif')
            ->get()
            ->getResultArray();

        $jumlahDibuat = 0;

        foreach ($penyewaAktif as $p) {
            // Cek agar tidak membuat tagihan ganda di bulan yang sama
            $cekTagihan = $this->pembayaranModel
                ->where('penyewa_id', $p['penyewa_id'])
                ->where('bulan_tagihan', $bulanTagihan)
                ->first();

            if (!$cekTagihan) {
                $this->pembayaranModel->insert([
                    'penyewa_id'    => $p['penyewa_id'],
                    'bulan_tagihan' => $bulanTagihan,
                    'jumlah_bayar'  => $p['harga_bulanan'],
                    'status_bayar'  => 'Belum Bayar'
                ]);
                $jumlahDibuat++;
            }
        }

        if ($jumlahDibuat > 0) {
            return redirect()->to('/admin/pembayaran')->with('pesan', "Berhasil menerbitkan $jumlahDibuat tagihan baru untuk bulan $bulanTagihan.");
        }

        return redirect()->to('/admin/pembayaran')->with('pesan', "Semua penyewa aktif sudah memiliki tagihan untuk bulan $bulanTagihan.");
    }

}
