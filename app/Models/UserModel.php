<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'nama',
        'username',
        'email',
        'password',
        'aktif',
        'role',
        'no_hp',
        'alamat',
        'poin',
        'tier',
        'total_belanja',
        'remember_token',
        'reset_token',
        'reset_token_expires',
    ];

    /**
     * Menentukan tier keanggotaan CRM berdasarkan akumulasi total belanja pelanggan.
     */
    public static function hitungTier(int $totalBelanja): string
    {
        if ($totalBelanja >= 5000000) {
            return 'Platinum';
        }
        if ($totalBelanja >= 2000000) {
            return 'Gold';
        }
        if ($totalBelanja >= 500000) {
            return 'Silver';
        }

        return 'Bronze';
    }

    /**
     * Multiplier perolehan poin berdasarkan tier keanggotaan CRM.
     */
    public static function getMultiplierTier(string $tier): float
    {
        return match ($tier) {
            'Platinum' => 2.0,
            'Gold'     => 1.5,
            'Silver'   => 1.25,
            default    => 1.0,
        };
    }

    /**
     * Mengambil daftar member beserta ringkasan jumlah transaksi untuk panel admin CRM.
     */
    public function getDaftarPelangganCrm(): array
    {
        return $this->select('users.*, COUNT(pesanan.id) as jumlah_pesanan')
            ->join('pesanan', 'pesanan.user_id = users.id', 'left')
            ->where('users.role', 'member')
            ->groupBy('users.id')
            ->orderBy('users.total_belanja', 'DESC')
            ->findAll();
    }
}
