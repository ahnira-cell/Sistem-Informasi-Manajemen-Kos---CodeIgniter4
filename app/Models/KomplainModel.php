<?php

namespace App\Models;

use CodeIgniter\Model;

class KomplainModel extends Model
{
    protected $table         = 'komplain';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['penyewa_id', 'judul', 'deskripsi', 'foto_bukti', 'status', 'catatan_admin'];
    protected $useTimestamps = true;

    public function getKomplainLengkap()
    {
        return $this->select('komplain.*, users.nama as nama_penghuni, kamar.nomor_kamar')
                    ->join('penyewa', 'penyewa.id = komplain.penyewa_id')
                    ->join('users', 'users.id = penyewa.user_id')
                    ->join('kamar', 'kamar.id = penyewa.kamar_id')
                    ->orderBy('komplain.created_at', 'DESC')
                    ->findAll();
    }
}
