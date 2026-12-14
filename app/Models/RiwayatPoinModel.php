<?php

namespace App\Models;

use CodeIgniter\Model;

class RiwayatPoinModel extends Model
{
    protected $table         = 'riwayat_poin';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'user_id',
        'pesanan_id',
        'transaksi_id',
        'tipe',
        'jumlah_poin',
        'keterangan',
        'created_at',
    ];

    /**
     * Mencatat mutasi poin CRM pelanggan.
     */
    public function catatPoin(int $userId, ?int $pesananId, string $tipe, int $jumlahPoin, string $keterangan, ?int $transaksiId = null): void
    {
        if ($jumlahPoin <= 0) {
            return;
        }

        $this->insert([
            'user_id'     => $userId,
            'pesanan_id'  => $pesananId,
            'transaksi_id' => $transaksiId,
            'tipe'        => $tipe,
            'jumlah_poin' => $jumlahPoin,
            'keterangan'  => $keterangan,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }
}
