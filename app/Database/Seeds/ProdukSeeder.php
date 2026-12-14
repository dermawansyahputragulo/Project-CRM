<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'kdproduk'  => 'KP-001',
                'nmproduk'  => 'Kemeja Flanel Lengan Panjang',
                'kategori'  => 'Atasan',
                'deskripsi' => 'Kemeja flanel kotak-kotak bahan katun lembut, nyaman dipakai santai maupun kasual.',
                'stok'      => '40',
                'satuan'    => 'pcs',
                'harga'     => '185000',
                'gambar'    => 'noimage.jpg',
            ],
            [
                'kdproduk'  => 'KP-002',
                'nmproduk'  => 'Kaos Polos Cotton Combed 30s',
                'kategori'  => 'Atasan',
                'deskripsi' => 'Kaos polos lengan pendek bahan cotton combed 30s, adem, tidak mudah melar.',
                'stok'      => '120',
                'satuan'    => 'pcs',
                'harga'     => '85000',
                'gambar'    => 'noimage.jpg',
            ],
            [
                'kdproduk'  => 'KP-003',
                'nmproduk'  => 'Celana Chino Slim Fit',
                'kategori'  => 'Bawahan',
                'deskripsi' => 'Celana chino potongan slim fit dengan bahan twill stretch, cocok untuk kerja dan jalan santai.',
                'stok'      => '60',
                'satuan'    => 'pcs',
                'harga'     => '250000',
                'gambar'    => 'noimage.jpg',
            ],
            [
                'kdproduk'  => 'KP-004',
                'nmproduk'  => 'Jaket Hoodie Fleece',
                'kategori'  => 'Outerwear',
                'deskripsi' => 'Jaket hoodie berbahan fleece tebal dengan kantong depan dan tali serut di tudung.',
                'stok'      => '35',
                'satuan'    => 'pcs',
                'harga'     => '275000',
                'gambar'    => 'noimage.jpg',
            ],
            [
                'kdproduk'  => 'KP-005',
                'nmproduk'  => 'Kaos Kaki Katun Sport',
                'kategori'  => 'Aksesoris',
                'deskripsi' => 'Kaos kaki katun sport setinggi mata kaki, menyerap keringat dan nyaman untuk aktivitas harian.',
                'stok'      => '200',
                'satuan'    => 'pasang',
                'harga'     => '25000',
                'gambar'    => 'noimage.jpg',
            ],
        ];

        // Using Query Builder
        $this->db->table('produk')->insertBatch($data);
    }
}
