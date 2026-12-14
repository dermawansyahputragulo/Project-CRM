<?php
namespace App\Models;
use CodeIgniter\Model;
class MenuModel extends Model {
 protected $table='menu';
 protected $primaryKey='id';
 protected $returnType='array';
 protected $useTimestamps=true;
 protected $allowedFields=['kode', 'nama', 'kategori', 'deskripsi', 'harga', 'aktif'];
}
