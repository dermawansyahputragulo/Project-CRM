<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePesananTable extends Migration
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
            'kode_pesanan' => [
                'type'       => 'VARCHAR',
                'constraint' => '30',
                'unique'     => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
            ],
            'nama_penerima' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'no_hp' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
            ],
            'alamat_pengiriman' => [
                'type' => 'TEXT',
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'metode_pembayaran' => [
                'type'       => 'ENUM',
                'constraint' => ['COD', 'Transfer'],
                'default'    => 'COD',
            ],
            'bank_tujuan' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
            ],
            'bukti_bayar' => [
                'type'       => 'VARCHAR',
                'constraint' => '120',
                'null'       => true,
            ],
            'subtotal' => [
                'type'    => 'BIGINT',
                'default' => 0,
            ],
            'kode_kupon' => [
                'type'       => 'VARCHAR',
                'constraint' => '30',
                'null'       => true,
            ],
            'diskon_kupon' => [
                'type'    => 'BIGINT',
                'default' => 0,
            ],
            'poin_digunakan' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'diskon_poin' => [
                'type'    => 'BIGINT',
                'default' => 0,
            ],
            'ongkir' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'total_bayar' => [
                'type'    => 'BIGINT',
                'default' => 0,
            ],
            'poin_didapat' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'status_pesanan' => [
                'type'       => 'ENUM',
                'constraint' => ['Menunggu Konfirmasi', 'Menunggu Pembayaran', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'],
                'default'    => 'Menunggu Konfirmasi',
            ],
            'status_pembayaran' => [
                'type'       => 'ENUM',
                'constraint' => ['Belum Bayar', 'Menunggu Verifikasi', 'Lunas'],
                'default'    => 'Belum Bayar',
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
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('pesanan');
    }

    public function down()
    {
        $this->forge->dropTable('pesanan');
    }
}
