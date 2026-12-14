<?php

namespace App\Models;

use CodeIgniter\Model;

class KuponModel extends Model
{
    protected $table         = 'kupon';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kode',
        'nama_promo',
        'tipe',
        'nilai',
        'min_belanja',
        'maks_diskon',
        'kuota',
        'terpakai',
        'berlaku_mulai',
        'berlaku_sampai',
        'aktif',
    ];

    /**
     * Mengambil semua kupon yang sedang aktif dan kuotanya masih tersedia.
     */
    public function getKuponAktif(): array
    {
        $today = date('Y-m-d');

        return $this->where('aktif', 'Y')
            ->where('berlaku_mulai <=', $today)
            ->where('berlaku_sampai >=', $today)
            ->where('terpakai < kuota', null, false)
            ->orderBy('min_belanja', 'ASC')
            ->findAll();
    }

    /**
     * Memvalidasi kode kupon terhadap subtotal belanja dan menghitung nominal diskon.
     *
     * @return array{valid: bool, message: string, diskon: int, kupon: array|null}
     */
    public function validasiDanHitung(string $kode, int $subtotal): array
    {
        $kodeClean = strtoupper(trim($kode));
        if ($kodeClean === '') {
            return ['valid' => false, 'message' => 'Masukkan kode kupon terlebih dahulu.', 'diskon' => 0, 'kupon' => null];
        }

        $kupon = $this->where('kode', $kodeClean)->first();
        if (!$kupon) {
            return ['valid' => false, 'message' => 'Kode kupon tidak ditemukan.', 'diskon' => 0, 'kupon' => null];
        }

        if ($kupon['aktif'] !== 'Y') {
            return ['valid' => false, 'message' => 'Kupon sedang tidak aktif.', 'diskon' => 0, 'kupon' => null];
        }

        $today = date('Y-m-d');
        if ($today < $kupon['berlaku_mulai'] || $today > $kupon['berlaku_sampai']) {
            return ['valid' => false, 'message' => 'Masa berlaku kupon telah berakhir atau belum dimulai.', 'diskon' => 0, 'kupon' => null];
        }

        if ((int) $kupon['terpakai'] >= (int) $kupon['kuota']) {
            return ['valid' => false, 'message' => 'Kuota pemakaian kupon sudah habis.', 'diskon' => 0, 'kupon' => null];
        }

        if ($subtotal < (int) $kupon['min_belanja']) {
            $minRp = number_format((int) $kupon['min_belanja'], 0, ',', '.');
            return ['valid' => false, 'message' => "Minimal belanja untuk kupon ini adalah Rp {$minRp}.", 'diskon' => 0, 'kupon' => null];
        }

        if ($kupon['tipe'] === 'persen') {
            $diskon = (int) floor($subtotal * ((int) $kupon['nilai'] / 100));
            if (!empty($kupon['maks_diskon']) && $diskon > (int) $kupon['maks_diskon']) {
                $diskon = (int) $kupon['maks_diskon'];
            }
        } else {
            $diskon = (int) $kupon['nilai'];
        }

        $diskon = min($diskon, $subtotal);

        return [
            'valid'   => true,
            'message' => 'Kupon ' . $kupon['kode'] . ' berhasil diterapkan!',
            'diskon'  => $diskon,
            'kupon'   => $kupon,
        ];
    }
}
