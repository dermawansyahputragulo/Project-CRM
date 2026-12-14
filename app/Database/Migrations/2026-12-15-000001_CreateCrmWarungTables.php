<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateCrmWarungTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'kode'=>['type'=>'VARCHAR','constraint'=>20,'unique'=>true],
            'nama'=>['type'=>'VARCHAR','constraint'=>100],
            'kategori'=>['type'=>'VARCHAR','constraint'=>50],
            'deskripsi'=>['type'=>'TEXT','null'=>true],
            'harga'=>['type'=>'BIGINT','default'=>0],
            'aktif'=>['type'=>'ENUM','constraint'=>['Y','N'],'default'=>'Y'],
            'created_at'=>['type'=>'DATETIME','null'=>true],
            'updated_at'=>['type'=>'DATETIME','null'=>true],
        ]); $this->forge->addKey('id',true); $this->forge->createTable('menu');

        $this->forge->addField([
            'id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'nama'=>['type'=>'VARCHAR','constraint'=>100],
            'menu_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'tipe'=>['type'=>'ENUM','constraint'=>['persen','nominal'],'default'=>'persen'],
            'nilai'=>['type'=>'INT','constraint'=>11,'default'=>0],
            'min_belanja'=>['type'=>'BIGINT','default'=>0],
            'berlaku_mulai'=>['type'=>'DATE'],
            'berlaku_sampai'=>['type'=>'DATE'],
            'aktif'=>['type'=>'ENUM','constraint'=>['Y','N'],'default'=>'Y'],
            'created_at'=>['type'=>'DATETIME','null'=>true],
            'updated_at'=>['type'=>'DATETIME','null'=>true],
        ]); $this->forge->addKey('id',true);
        $this->forge->addForeignKey('menu_id','menu','id','CASCADE','SET NULL');
        $this->forge->createTable('promosi');

        $this->forge->addField([
            'id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'rupiah_per_poin'=>['type'=>'BIGINT','default'=>10000],
            'poin_tukar'=>['type'=>'INT','constraint'=>11,'default'=>100],
            'nilai_voucher'=>['type'=>'BIGINT','default'=>10000],
            'min_belanja_voucher'=>['type'=>'BIGINT','default'=>30000],
            'masa_berlaku_hari'=>['type'=>'INT','constraint'=>11,'default'=>30],
            'created_at'=>['type'=>'DATETIME','null'=>true],
            'updated_at'=>['type'=>'DATETIME','null'=>true],
        ]); $this->forge->addKey('id',true); $this->forge->createTable('aturan_loyalitas');

        // Transaksi dibuat sebelum voucher agar FK voucher.transaksi_id valid.
        $this->forge->addField([
            'id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'kode'=>['type'=>'VARCHAR','constraint'=>30,'unique'=>true],
            'user_id'=>['type'=>'INT','constraint'=>5,'unsigned'=>true],
            'admin_id'=>['type'=>'INT','constraint'=>5,'unsigned'=>true,'null'=>true],
            'subtotal'=>['type'=>'BIGINT','default'=>0],
            'diskon_promo'=>['type'=>'BIGINT','default'=>0],
            'voucher_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'diskon_voucher'=>['type'=>'BIGINT','default'=>0],
            'total_bayar'=>['type'=>'BIGINT','default'=>0],
            'poin_didapat'=>['type'=>'INT','constraint'=>11,'default'=>0],
            'created_at'=>['type'=>'DATETIME','null'=>true],
            'updated_at'=>['type'=>'DATETIME','null'=>true],
        ]); $this->forge->addKey('id',true);
        $this->forge->addForeignKey('user_id','users','id','CASCADE','RESTRICT');
        $this->forge->addForeignKey('admin_id','users','id','CASCADE','SET NULL');
        $this->forge->createTable('transaksi');

        $this->forge->addField([
            'id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'transaksi_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'menu_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'nama_menu'=>['type'=>'VARCHAR','constraint'=>100],
            'harga_satuan'=>['type'=>'BIGINT','default'=>0],
            'harga_promo_satuan'=>['type'=>'BIGINT','default'=>0],
            'qty'=>['type'=>'INT','constraint'=>11,'default'=>1],
            'subtotal'=>['type'=>'BIGINT','default'=>0],
        ]); $this->forge->addKey('id',true);
        $this->forge->addForeignKey('transaksi_id','transaksi','id','CASCADE','CASCADE');
        $this->forge->addForeignKey('menu_id','menu','id','CASCADE','RESTRICT');
        $this->forge->createTable('transaksi_detail');

        $this->forge->addField([
            'id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'user_id'=>['type'=>'INT','constraint'=>5,'unsigned'=>true],
            'kode'=>['type'=>'VARCHAR','constraint'=>40,'unique'=>true],
            'nilai'=>['type'=>'BIGINT','default'=>0],
            'min_belanja'=>['type'=>'BIGINT','default'=>0],
            'poin_ditukar'=>['type'=>'INT','constraint'=>11,'default'=>0],
            'berlaku_sampai'=>['type'=>'DATE'],
            'status'=>['type'=>'ENUM','constraint'=>['belum_dipakai','sudah_dipakai','kedaluwarsa'],'default'=>'belum_dipakai'],
            'transaksi_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'created_at'=>['type'=>'DATETIME','null'=>true],
            'updated_at'=>['type'=>'DATETIME','null'=>true],
        ]); $this->forge->addKey('id',true);
        $this->forge->addForeignKey('user_id','users','id','CASCADE','CASCADE');
        $this->forge->addForeignKey('transaksi_id','transaksi','id','CASCADE','SET NULL');
        $this->forge->createTable('voucher_pelanggan');
    }
    public function down()
    {
        $this->forge->dropTable('voucher_pelanggan',true);
        $this->forge->dropTable('transaksi_detail',true);
        $this->forge->dropTable('transaksi',true);
        $this->forge->dropTable('aturan_loyalitas',true);
        $this->forge->dropTable('promosi',true);
        $this->forge->dropTable('menu',true);
    }
}
