<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CrmSeeder extends Seeder
{
    public function run()
    {
        $now   = date('Y-m-d H:i:s');
        $today = date('Y-m-d');
        $nextY = date('Y-m-d', strtotime('+1 year'));

        $kupons = [
            [
                'kode'           => 'WELCOME10',
                'nama_promo'     => 'Diskon Member Baru 10%',
                'tipe'           => 'persen',
                'nilai'          => 10,
                'min_belanja'    => 50000,
                'maks_diskon'    => 50000,
                'kuota'          => 500,
                'terpakai'       => 0,
                'berlaku_mulai'  => $today,
                'berlaku_sampai' => $nextY,
                'aktif'          => 'Y',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kode'           => 'HEMAT25K',
                'nama_promo'     => 'Potongan Langsung Rp 25.000',
                'tipe'           => 'nominal',
                'nilai'          => 25000,
                'min_belanja'    => 150000,
                'maks_diskon'    => null,
                'kuota'          => 200,
                'terpakai'       => 0,
                'berlaku_mulai'  => $today,
                'berlaku_sampai' => $nextY,
                'aktif'          => 'Y',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kode'           => 'LOYALTY15',
                'nama_promo'     => 'Promo Spesial Pelanggan Setia 15%',
                'tipe'           => 'persen',
                'nilai'          => 15,
                'min_belanja'    => 200000,
                'maks_diskon'    => 75000,
                'kuota'          => 100,
                'terpakai'       => 0,
                'berlaku_mulai'  => $today,
                'berlaku_sampai' => $nextY,
                'aktif'          => 'Y',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ];

        foreach ($kupons as $kupon) {
            $exists = $this->db->table('kupon')->where('kode', $kupon['kode'])->get()->getRowArray();
            if (!$exists) {
                $this->db->table('kupon')->insert($kupon);
            }
        }
    }
}
