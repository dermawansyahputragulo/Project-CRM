<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRiwayatPoinAndCrmInteraksiTables extends Migration
{
    public function up()
    {
        // Tabel riwayat poin CRM pelanggan
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
            ],
            'pesanan_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'tipe' => [
                'type'       => 'ENUM',
                'constraint' => ['earn', 'redeem', 'bonus'],
                'default'    => 'earn',
            ],
            'jumlah_poin' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'keterangan' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('pesanan_id', 'pesanan', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('riwayat_poin');

        // Tabel interaksi & ulasan CRM pelanggan
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
            ],
            'pesanan_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'rating' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'null'       => true,
            ],
            'kategori' => [
                'type'       => 'ENUM',
                'constraint' => ['Ulasan', 'Pertanyaan', 'Keluhan'],
                'default'    => 'Ulasan',
            ],
            'pesan' => [
                'type' => 'TEXT',
            ],
            'balasan_admin' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Baru', 'Ditanggapi', 'Selesai'],
                'default'    => 'Baru',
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
        $this->forge->addForeignKey('pesanan_id', 'pesanan', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('crm_interaksi');
    }

    public function down()
    {
        $this->forge->dropTable('crm_interaksi');
        $this->forge->dropTable('riwayat_poin');
    }
}
