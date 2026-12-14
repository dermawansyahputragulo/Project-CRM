<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKuponTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kode' => [
                'type'       => 'VARCHAR',
                'constraint' => '30',
                'unique'     => true,
            ],
            'nama_promo' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'tipe' => [
                'type'       => 'ENUM',
                'constraint' => ['persen', 'nominal'],
                'default'    => 'nominal',
            ],
            'nilai' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'min_belanja' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'maks_diskon' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'kuota' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 100,
            ],
            'terpakai' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'berlaku_mulai' => [
                'type' => 'DATE',
            ],
            'berlaku_sampai' => [
                'type' => 'DATE',
            ],
            'aktif' => [
                'type'       => 'ENUM',
                'constraint' => ['Y', 'N'],
                'default'    => 'Y',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('kupon');
    }

    public function down()
    {
        $this->forge->dropTable('kupon');
    }
}
