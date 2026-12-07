<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KosSeeder extends Seeder
{
    public function run()
    {
        // 1. Tambah 1 kamar contoh
        $this->db->table('kamar')->insert([
            'nomor_kamar'   => 'A-01',
            'tipe_kamar'    => 'VIP (AC + Kamar Mandi Dalam)',
            'harga_bulanan' => 1500000,
            'fasilitas'     => 'Kasur Springbed, Lemari, AC, Meja, WiFi',
            'status'        => 'Terisi',
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
        $kamarId = $this->db->insertID();

        // 2. Ambil ID user Budi Santoso (role penghuni)
        $user = $this->db->table('users')->where('email', 'budi@kos.com')->get()->getRowArray();

        if ($user) {
            // 3. Hubungkan Budi dengan kamar A-01 di tabel penyewa
            $this->db->table('penyewa')->insert([
                'user_id'       => $user['id'],
                'kamar_id'      => $kamarId,
                'tanggal_masuk' => date('Y-m-d'),
                'status_sewa'   => 'Aktif',
                'created_at'    => date('Y-m-d H:i:s'),
            ]);
            $penyewaId = $this->db->insertID();

            // 4. Buat 1 tagihan bulan berjalan untuk Budi
            $this->db->table('pembayaran')->insert([
                'penyewa_id'    => $penyewaId,
                'bulan_tagihan' => 'November 2026',
                'jumlah_bayar'  => 1500000,
                'status_bayar'  => 'Belum Bayar',
                'created_at'    => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
