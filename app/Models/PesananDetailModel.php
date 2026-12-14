<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananDetailModel extends Model
{
    protected $table         = 'pesanan_detail';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'pesanan_id',
        'produk_id',
        'nmproduk',
        'harga_satuan',
        'qty',
        'subtotal',
    ];

    /**
     * Mengambil rincian produk pada suatu pesanan lengkap dengan gambar produk.
     */
    public function getDetailDenganProduk(int $pesananId): array
    {
        return $this->select('pesanan_detail.*, produk.kdproduk, produk.gambar, produk.satuan, produk.kategori')
            ->join('produk', 'produk.id = pesanan_detail.produk_id', 'left')
            ->where('pesanan_detail.pesanan_id', $pesananId)
            ->findAll();
    }
}
