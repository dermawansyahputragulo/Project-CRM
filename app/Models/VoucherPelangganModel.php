<?php
namespace App\Models;
use CodeIgniter\Model;
class VoucherPelangganModel extends Model {
 protected $table='voucher_pelanggan';
 protected $primaryKey='id';
 protected $returnType='array';
 protected $useTimestamps=true;
 protected $allowedFields=['user_id', 'kode', 'nilai', 'min_belanja', 'poin_ditukar', 'berlaku_sampai', 'status', 'transaksi_id'];
}
