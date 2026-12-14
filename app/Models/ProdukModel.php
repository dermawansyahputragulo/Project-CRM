<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table            = 'produk';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['kdproduk', 'nmproduk', 'kategori', 'deskripsi', 'stok', 'satuan', 'harga', 'gambar'];

    /**
     * Mengambil daftar kategori unik yang tersedia di katalog produk.
     */
    public function getKategoriList(): array
    {
        $rows = $this->select('kategori')
            ->distinct()
            ->orderBy('kategori', 'ASC')
            ->findAll();

        return array_values(array_filter(array_column($rows, 'kategori')));
    }

    /**
     * Mengambil produk terkait berdasarkan kategori yang sama (kecuali produk aktif).
     */
    public function getProdukTerkait(string $kategori, int $excludeId, int $limit = 4): array
    {
        return $this->where('kategori', $kategori)
            ->where('id !=', $excludeId)
            ->orderBy('id', 'DESC')
            ->findAll($limit);
    }
}
