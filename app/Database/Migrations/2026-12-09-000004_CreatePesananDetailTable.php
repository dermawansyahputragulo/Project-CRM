<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePesananDetailTable extends Migration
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
            'pesanan_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'produk_id' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
            ],
            'nmproduk' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'harga_satuan' => [
                'type'    => 'BIGINT',
                'default' => 0,
            ],
            'qty' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 1,
            ],
            'subtotal' => [
                'type'    => 'BIGINT',
                'default' => 0,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('pesanan_id', 'pesanan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('produk_id', 'produk', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('pesanan_detail');
    }

    public function down()
    {
        $this->forge->dropTable('pesanan_detail');
    }
}
