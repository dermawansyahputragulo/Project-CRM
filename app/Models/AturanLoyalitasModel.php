<?php
namespace App\Models;
use CodeIgniter\Model;
class AturanLoyalitasModel extends Model {
 protected $table='aturan_loyalitas';
 protected $primaryKey='id';
 protected $returnType='array';
 protected $useTimestamps=true;
 protected $allowedFields=['rupiah_per_poin', 'poin_tukar', 'nilai_voucher', 'min_belanja_voucher', 'masa_berlaku_hari'];
}
