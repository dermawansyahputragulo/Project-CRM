<?php
namespace App\Models;
use CodeIgniter\Model;
class TransaksiDetailModel extends Model {
 protected $table='transaksi_detail';
 protected $primaryKey='id';
 protected $returnType='array';
 protected $useTimestamps=false;
 protected $allowedFields=['transaksi_id', 'menu_id', 'nama_menu', 'harga_satuan', 'harga_promo_satuan', 'qty', 'subtotal'];
}
