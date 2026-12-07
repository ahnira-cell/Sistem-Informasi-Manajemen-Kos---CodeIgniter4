<?php

namespace App\Controllers;

use App\Models\KomplainModel;

class KomplainController extends BaseController
{
    protected $komplainModel;

    public function __construct()
    {
        $this->komplainModel = new KomplainModel();
    }

    // ADMIN: Menampilkan semua laporan keluhan penghuni
    public function index()
    {
        $data = [
            'title'    => 'Daftar Keluhan & Komplain Kamar',
            'komplain' => $this->komplainModel->getKomplainLengkap(),
        ];
        return view('admin/komplain/index', $data);
    }

    // PENGHUNI: Mengirim laporan keluhan baru
    public function store()
    {
        $db     = \Config\Database::connect();
        $userId = session()->get('user_id');

        $penyewa = $db->table('penyewa')
            ->where('user_id', $userId)
            ->where('status_sewa', 'Aktif')
            ->get()
            ->getRowArray();

        if (!$penyewa) {
            return redirect()->back()->with('error', 'Anda belum terdaftar di unit kamar aktif.');
        }

        $namaFile = null;
        $file     = $this->request->getFile('foto_bukti');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFile = $file->getRandomName();
            $file->move('uploads/komplain', $namaFile);
        }

        $this->komplainModel->save([
            'penyewa_id' => $penyewa['id'],
            'judul'      => $this->request->getPost('judul'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'foto_bukti' => $namaFile,
            'status'     => 'Menunggu',
        ]);

        return redirect()->to('/penghuni/dashboard')->with('pesan', 'Laporan keluhan berhasil dikirim dan akan segera ditindaklanjuti.');
    }

    // ADMIN: Update status penanganan & tanggapan komplain
    public function updateStatus($id)
    {
        $this->komplainModel->update($id, [
            'status'        => $this->request->getPost('status'),
            'catatan_admin' => $this->request->getPost('catatan_admin'),
        ]);

        return redirect()->to('/admin/komplain')->with('pesan', 'Status keluhan berhasil diperbarui.');
    }
}
