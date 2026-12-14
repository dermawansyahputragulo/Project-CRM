<?php
namespace App\Models;
use CodeIgniter\Model;
class PromosiModel extends Model {
 protected $table='promosi';
 protected $primaryKey='id';
 protected $returnType='array';
 protected $useTimestamps=true;
 protected $allowedFields=['nama', 'menu_id', 'tipe', 'nilai', 'min_belanja', 'berlaku_mulai', 'berlaku_sampai', 'aktif'];
}
