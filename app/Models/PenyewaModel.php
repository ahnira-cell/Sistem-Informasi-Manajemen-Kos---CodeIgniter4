<?php

namespace App\Models;

use CodeIgniter\Model;

class PenyewaModel extends Model
{
    protected $table         = 'penyewa';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['user_id', 'kamar_id', 'tanggal_masuk', 'status_sewa'];
    protected $useTimestamps = true;

    public function getPenyewaLengkap()
    {
        return $this->select('penyewa.*, users.nama as nama_penghuni, users.email, kamar.nomor_kamar, kamar.harga_bulanan')
                    ->join('users', 'users.id = penyewa.user_id')
                    ->join('kamar', 'kamar.id = penyewa.kamar_id')
                    ->orderBy('penyewa.created_at', 'DESC')
                    ->findAll();
    }
}
