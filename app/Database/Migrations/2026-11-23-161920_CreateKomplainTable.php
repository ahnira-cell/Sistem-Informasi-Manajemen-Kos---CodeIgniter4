<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKomplainTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'penyewa_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'judul'       => ['type' => 'VARCHAR', 'constraint' => '100'],
            'deskripsi'   => ['type' => 'TEXT'],
            'foto_bukti'  => ['type' => 'VARCHAR', 'constraint' => '255', 'null' => true],
            'status'      => ['type' => 'ENUM', 'constraint' => ['Menunggu', 'Diproses', 'Selesai'], 'default' => 'Menunggu'],
            'catatan_admin' => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('penyewa_id', 'penyewa', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('komplain');
    }

    public function down()
    {
        $this->forge->dropTable('komplain');
    }
}
