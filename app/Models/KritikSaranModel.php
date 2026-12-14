<?php
namespace App\Models;
use CodeIgniter\Model;
class KritikSaranModel extends Model {
 protected $table='kritik_saran';
 protected $primaryKey='id';
 protected $returnType='array';
 protected $useTimestamps=true;
 protected $allowedFields=['user_id', 'subjek', 'pesan', 'status', 'balasan_admin'];
}
