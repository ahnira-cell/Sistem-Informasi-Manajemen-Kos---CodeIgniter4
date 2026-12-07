<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePembayaranTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'penyewa_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'bulan_tagihan'  => ['type' => 'VARCHAR', 'constraint' => '30'],
            'jumlah_bayar'   => ['type' => 'INT', 'constraint' => 11],
            'bukti_transfer' => ['type' => 'VARCHAR', 'constraint' => '255', 'null' => true],
            'status_bayar'   => ['type' => 'ENUM', 'constraint' => ['Belum Bayar', 'Menunggu Verifikasi', 'Lunas'], 'default' => 'Belum Bayar'],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('penyewa_id', 'penyewa', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('pembayaran');
    }

    public function down()
    {
        $this->forge->dropTable('pembayaran');
    }
}
