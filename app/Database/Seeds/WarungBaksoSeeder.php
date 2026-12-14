<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;

class WarungBaksoSeeder extends Seeder
{
    public function run()
    {
        $now=date('Y-m-d H:i:s'); $today=date('Y-m-d');
        $menus=[
            ['BG-001','Bakso Urat Spesial','Bakso','Bakso urat sapi dengan kuah kaldu gurih.',25000],
            ['BG-002','Bakso Telur','Bakso','Bakso sapi isi telur dengan mie dan bihun.',22000],
            ['BG-003','Mie Ayam Bakso','Mie Ayam','Mie ayam dengan tambahan bakso sapi.',18000],
            ['BG-004','Paket Gangsar Berdua','Paket','Dua bakso spesial dan dua es teh manis.',45000],
            ['BG-005','Es Teh Manis','Minuman','Es teh manis segar.',5000],
            ['BG-006','Kerupuk','Pelengkap','Kerupuk renyah pelengkap bakso.',3000],
        ];
        foreach($menus as [$kode,$nama,$kategori,$deskripsi,$harga]){
            $data=['kode'=>$kode,'nama'=>$nama,'kategori'=>$kategori,'deskripsi'=>$deskripsi,'harga'=>$harga,'aktif'=>'Y','updated_at'=>$now];
            $exists=$this->db->table('menu')->where('kode',$kode)->get()->getRowArray();
            $exists ? $this->db->table('menu')->where('id',$exists['id'])->update($data)
                    : $this->db->table('menu')->insert($data+['created_at'=>$now]);
        }
        if(!$this->db->table('aturan_loyalitas')->get()->getRowArray()){
            $this->db->table('aturan_loyalitas')->insert([
                'rupiah_per_poin'=>10000,'poin_tukar'=>100,'nilai_voucher'=>10000,
                'min_belanja_voucher'=>30000,'masa_berlaku_hari'=>30,'created_at'=>$now,'updated_at'=>$now]);
        }
        $menu=$this->db->table('menu')->where('kode','BG-001')->get()->getRowArray();
        $promo=['nama'=>'Diskon Hari Ini','menu_id'=>$menu['id'] ?? null,'tipe'=>'persen','nilai'=>20,
            'min_belanja'=>0,'berlaku_mulai'=>$today,'berlaku_sampai'=>$today,'aktif'=>'Y','updated_at'=>$now];
        $exists=$this->db->table('promosi')->where('nama','Diskon Hari Ini')->where('berlaku_mulai',$today)->get()->getRowArray();
        $exists ? $this->db->table('promosi')->where('id',$exists['id'])->update($promo)
                : $this->db->table('promosi')->insert($promo+['created_at'=>$now]);
    }
}
