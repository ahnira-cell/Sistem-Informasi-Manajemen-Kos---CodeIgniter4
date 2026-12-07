<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table         = 'pembayaran';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['penyewa_id', 'bulan_tagihan', 'jumlah_bayar', 'bukti_transfer', 'status_bayar'];
    protected $useTimestamps = true;

    public function getLaporanLengkap()
    {
        return $this->select('pembayaran.*, users.nama as nama_penghuni, kamar.nomor_kamar')
                    ->join('penyewa', 'penyewa.id = pembayaran.penyewa_id')
                    ->join('users', 'users.id = penyewa.user_id')
                    ->join('kamar', 'kamar.id = penyewa.kamar_id')
                    ->orderBy('pembayaran.created_at', 'DESC')
                    ->findAll();
    }

    public function getDetailKuitansi($id)
    {
        return $this->select('pembayaran.*, users.nama as nama_penghuni, users.email, kamar.nomor_kamar, kamar.tipe_kamar')
                    ->join('penyewa', 'penyewa.id = pembayaran.penyewa_id')
                    ->join('users', 'users.id = penyewa.user_id')
                    ->join('kamar', 'kamar.id = penyewa.kamar_id')
                    ->where('pembayaran.id', $id)
                    ->first();
    }

    public function getLaporanKeuangan($bulan = null, $tahun = null)
    {
        $builder = $this->select('pembayaran.*, users.nama as nama_penghuni, kamar.nomor_kamar, kamar.tipe_kamar')
                        ->join('penyewa', 'penyewa.id = pembayaran.penyewa_id')
                        ->join('users', 'users.id = penyewa.user_id')
                        ->join('kamar', 'kamar.id = penyewa.kamar_id')
                        ->where('pembayaran.status_bayar', 'Lunas');

        if (!empty($bulan)) {
            $builder->where('MONTH(pembayaran.updated_at)', $bulan);
        }

        if (!empty($tahun)) {
            $builder->where('YEAR(pembayaran.updated_at)', $tahun);
        }

        return $builder->orderBy('pembayaran.updated_at', 'ASC')->findAll();
    }
}
