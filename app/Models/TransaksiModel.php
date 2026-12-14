<?php
namespace App\Models;
use CodeIgniter\Model;
class TransaksiModel extends Model {
 protected $table='transaksi';
 protected $primaryKey='id';
 protected $returnType='array';
 protected $useTimestamps=true;
 protected $allowedFields=['kode', 'user_id', 'admin_id', 'subtotal', 'diskon_promo', 'voucher_id', 'diskon_voucher', 'total_bayar', 'poin_didapat'];
}
