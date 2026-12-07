<?php

namespace App\Controllers;

use App\Models\PembayaranModel;

class PenghuniController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');

        // Mengambil data penyewa yang aktif beserta detail kamarnya
        $penyewa = $db->table('penyewa')
            ->select('penyewa.id as penyewa_id, kamar.nomor_kamar, kamar.tipe_kamar, kamar.harga_bulanan')
            ->join('kamar', 'kamar.id = penyewa.kamar_id')
            ->where('penyewa.user_id', $userId)
            ->where('penyewa.status_sewa', 'Aktif')
            ->get()
            ->getRowArray();

        $tagihan = [];
        $komplain = [];
        if ($penyewa) {
            $pembayaranModel = new PembayaranModel();
            $tagihan = $pembayaranModel
                ->where('penyewa_id', $penyewa['penyewa_id'])
                ->orderBy('created_at', 'DESC')
                ->findAll();

            $komplainModel = new \App\Models\KomplainModel();
            $komplain = $komplainModel
                ->where('penyewa_id', $penyewa['penyewa_id'])
                ->orderBy('created_at', 'DESC')
                ->findAll();
        }

        $data = [
            'kamar'    => $penyewa,
            'tagihan'  => $tagihan,
            'komplain' => $komplain,
        ];

        return view('penghuni/dashboard', $data);
    }
}
