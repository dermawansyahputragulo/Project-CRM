<?php

namespace App\Models;

use CodeIgniter\Model;

class CrmInteraksiModel extends Model
{
    protected $table         = 'crm_interaksi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'user_id',
        'pesanan_id',
        'rating',
        'kategori',
        'pesan',
        'balasan_admin',
        'status',
    ];

    /**
     * Mengambil semua interaksi/ulasan CRM beserta identitas pelanggan dan kode pesanan.
     */
    public function getSemuaInteraksiAdmin(): array
    {
        return $this->select('crm_interaksi.*, users.nama as nama_pelanggan, users.tier, pesanan.kode_pesanan')
            ->join('users', 'users.id = crm_interaksi.user_id', 'left')
            ->join('pesanan', 'pesanan.id = crm_interaksi.pesanan_id', 'left')
            ->orderBy('crm_interaksi.id', 'DESC')
            ->findAll();
    }
}
