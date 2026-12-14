<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model
{
    public const NILAI_TUKAR_POIN = 10; // 1 poin = Rp 10

    protected $table         = 'pesanan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kode_pesanan',
        'user_id',
        'nama_penerima',
        'no_hp',
        'alamat_pengiriman',
        'catatan',
        'metode_pembayaran',
        'bank_tujuan',
        'bukti_bayar',
        'subtotal',
        'kode_kupon',
        'diskon_kupon',
        'poin_digunakan',
        'diskon_poin',
        'ongkir',
        'total_bayar',
        'poin_didapat',
        'status_pesanan',
        'status_pembayaran',
    ];

    /**
     * Membuat kode invoice unik harian, misal INV-20261209-0001.
     */
    public function generateKodePesanan(): string
    {
        $prefix = 'INV-' . date('Ymd') . '-';
        $last   = $this->like('kode_pesanan', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        $nextNumber = 1;
        if ($last && preg_match('/(\d+)$/', $last['kode_pesanan'], $match)) {
            $nextNumber = ((int) $match[1]) + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Mengambil daftar pesanan milik seorang pelanggan beserta jumlah itemnya.
     */
    public function getPesananByUser(int $userId): array
    {
        return $this->select('pesanan.*, COALESCE(SUM(pesanan_detail.qty), 0) as total_item')
            ->join('pesanan_detail', 'pesanan_detail.pesanan_id = pesanan.id', 'left')
            ->where('pesanan.user_id', $userId)
            ->groupBy('pesanan.id')
            ->orderBy('pesanan.id', 'DESC')
            ->findAll();
    }

    /**
     * Mengambil semua pesanan beserta nama & tier akun pelanggan untuk admin CRM.
     */
    public function getSemuaPesananAdmin(): array
    {
        return $this->select('pesanan.*, users.nama as nama_akun, users.email as email_akun, users.tier as tier_akun')
            ->join('users', 'users.id = pesanan.user_id', 'left')
            ->orderBy('pesanan.id', 'DESC')
            ->findAll();
    }
}
