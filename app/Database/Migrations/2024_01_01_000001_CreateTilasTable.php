<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTilasTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_tilas'       => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true,
            ],
            'nama_tilas'     => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'foto_tilas'     => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'alamat_tilas'   => [
                'type' => 'TEXT',
            ],
            'latitude'       => [
                'type'       => 'DECIMAL',
                'constraint' => '10,8',
            ],
            'longitude'      => [
                'type'       => 'DECIMAL',
                'constraint' => '10,8',
            ],
            'zona_radius'    => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'created_at'     => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at'     => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id_tilas', true);
        $this->forge->createTable('tbl_tilas');
    }

    public function down()
    {
        $this->forge->dropTable('tbl_tilas');
    }
}
