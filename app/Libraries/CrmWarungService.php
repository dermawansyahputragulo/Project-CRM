<?php
namespace App\Libraries;

use App\Models\AturanLoyalitasModel;
use App\Models\MenuModel;
use App\Models\PromosiModel;
use App\Models\RiwayatPoinModel;
use App\Models\TransaksiDetailModel;
use App\Models\TransaksiModel;
use App\Models\UserModel;
use App\Models\VoucherPelangganModel;
use Config\Database;
use RuntimeException;

/**
 * Logika inti CRM Warung Bakso Gangsar (WBS 3 / SCRUM-46..48).
 * Transaksi dicatat admin di warung; point ditukar menjadi voucher.
 */
class CrmWarungService
{
    public static function hitungDiskon(int $harga, ?array $promo): int
    {
        if (!$promo || $harga <= 0) return 0;
        $nilai = (int) ($promo['nilai'] ?? 0);
        $diskon = ($promo['tipe'] ?? '') === 'persen'
            ? (int) floor($harga * max(0, min(100, $nilai)) / 100)
            : max(0, $nilai);
        return min($harga, $diskon);
    }

    public static function hargaPromo(int $harga, ?array $promo): int
    {
        return max(0, $harga - self::hitungDiskon($harga, $promo));
    }

    public static function poinDariTotal(int $totalBayar, int $rupiahPerPoin): int
    {
        if ($totalBayar <= 0 || $rupiahPerPoin <= 0) return 0;
        return intdiv($totalBayar, $rupiahPerPoin);
    }

    public function aturan(): array
    {
        $row = (new AturanLoyalitasModel())->first();
        return $row ?: [
            'id'=>null,'rupiah_per_poin'=>10000,'poin_tukar'=>100,
            'nilai_voucher'=>10000,'min_belanja_voucher'=>30000,'masa_berlaku_hari'=>30,
        ];
    }

    /** Promo aktif hari ini; yang spesifik menu didahulukan dari promo umum. */
    public function promoAktif(?string $tanggal = null): array
    {
        $tanggal ??= date('Y-m-d');
        return (new PromosiModel())->where('aktif','Y')
            ->where('berlaku_mulai <=',$tanggal)->where('berlaku_sampai >=',$tanggal)
            ->orderBy('menu_id','DESC')->findAll();
    }

    /**
     * Promo yang berlaku untuk satu menu. Bila beberapa promo aktif tumpang
     * tindih (spesifik menu maupun umum), dipilih diskon efektif terbesar
     * untuk harga menu tersebut (Kamus Data/Spesifikasi Proses).
     * $subtotal (bila diisi) menyaring promo yang syarat min. belanjanya
     * tidak terpenuhi, sehingga promo eligible berikutnya tetap bisa dipakai.
     */
    public function promoUntukMenu(int $menuId, array $promos, ?int $harga = null, ?int $subtotal = null): ?array
    {
        $terbaik = null; $diskonTerbaik = -1;
        foreach ($promos as $p) {
            if (!empty($p['menu_id']) && (int)$p['menu_id'] !== $menuId) continue;
            if ($subtotal !== null && $subtotal < (int)($p['min_belanja'] ?? 0)) continue;
            // Tanpa harga, urutan promoAktif() (spesifik dulu) dipertahankan.
            $diskon = $harga === null ? 0 : self::hitungDiskon($harga, $p);
            if ($diskon > $diskonTerbaik) { $terbaik = $p; $diskonTerbaik = $diskon; }
        }
        return $diskonTerbaik > 0 || $harga === null ? $terbaik : null;
    }

    public function menuDenganPromo(?string $q = null, ?string $kategori = null): array
    {
        $promos = $this->promoAktif();
        $model = (new MenuModel())->where('aktif','Y');
        if ($kategori !== null && $kategori !== '') $model->where('kategori', $kategori);
        if ($q !== null && trim($q) !== '') {
            $model->groupStart()->like('nama', trim($q))->orLike('deskripsi', trim($q))->groupEnd();
        }
        $menus = $model->orderBy('kategori')->orderBy('nama')->findAll();
        foreach ($menus as &$m) {
            $m['promo'] = $this->promoUntukMenu((int)$m['id'], $promos, (int)$m['harga']);
            $m['harga_promo'] = self::hargaPromo((int)$m['harga'], $m['promo']);
        }
        return $menus;
    }

    /** Daftar kategori menu aktif untuk filter pencarian. */
    public function kategoriMenu(): array
    {
        $rows = (new MenuModel())->select('kategori')->where('aktif','Y')
            ->groupBy('kategori')->orderBy('kategori')->findAll();
        return array_column($rows, 'kategori');
    }

    /** Tandai voucher lewat masa berlaku sebagai kedaluwarsa, lalu kembalikan daftar user. */
    public function voucherUser(int $userId): array
    {
        $model = new VoucherPelangganModel();
        $model->where('user_id',$userId)->where('status','belum_dipakai')
            ->where('berlaku_sampai <',date('Y-m-d'))->set(['status'=>'kedaluwarsa'])->update();
        return $model->where('user_id',$userId)->orderBy('id','DESC')->findAll();
    }

    public function tukarPoin(int $userId): array
    {
        $db = Database::connect(); $db->transStart();
        try {
            $user = (new UserModel())->find($userId);
            if (!$user) throw new RuntimeException('Pelanggan tidak ditemukan.');
            $aturan = $this->aturan(); $butuh = (int)$aturan['poin_tukar'];
            if ((int)$user['poin'] < $butuh) throw new RuntimeException("Point belum cukup. Dibutuhkan {$butuh} point.");
            $kode = 'GANGSAR-' . strtoupper(bin2hex(random_bytes(4)));
            $voucher = [
                'user_id'=>$userId,'kode'=>$kode,'nilai'=>(int)$aturan['nilai_voucher'],
                'min_belanja'=>(int)$aturan['min_belanja_voucher'],'poin_ditukar'=>$butuh,
                'berlaku_sampai'=>date('Y-m-d', strtotime('+'.(int)$aturan['masa_berlaku_hari'].' days')),
                'status'=>'belum_dipakai',
            ];
            $id = (new VoucherPelangganModel())->insert($voucher, true);
            (new UserModel())->update($userId, ['poin'=>(int)$user['poin']-$butuh]);
            (new RiwayatPoinModel())->insert([
                'user_id'=>$userId,'pesanan_id'=>null,'transaksi_id'=>null,'tipe'=>'redeem','jumlah_poin'=>$butuh,
                'keterangan'=>'Penukaran point menjadi voucher '.$kode,'created_at'=>date('Y-m-d H:i:s'),
            ]);
            $db->transComplete();
            if ($db->transStatus() === false) throw new RuntimeException('Gagal menukar point.');
            return ['id'=>$id] + $voucher;
        } catch (\Throwable $e) { $db->transRollback(); throw $e; }
    }

    /**
     * Catat transaksi warung oleh admin.
     * $items: [menu_id => qty]
     */
    public function catatTransaksi(int $adminId, int $userId, array $items, ?int $voucherId = null): array
    {
        $items = array_filter(array_map('intval',$items), static fn($q)=>$q>0);
        if (!$items) throw new RuntimeException('Pilih minimal satu menu.');
        $db = Database::connect(); $db->transStart();
        try {
            $user = (new UserModel())->where('id',$userId)->where('role','member')->first();
            if (!$user) throw new RuntimeException('Pelanggan tidak ditemukan.');
            $promos = $this->promoAktif(); $details=[]; $subtotal=0; $diskonPromo=0;
            foreach ($items as $menuId=>$qty) {
                $menu = (new MenuModel())->where('id',(int)$menuId)->where('aktif','Y')->first();
                if (!$menu) throw new RuntimeException('Menu tidak tersedia.');
                $harga=(int)$menu['harga'];
                $details[]=['menu'=>$menu,'promo'=>null,'qty'=>$qty,'harga'=>$harga,'harga_promo'=>$harga];
                $subtotal += $harga*$qty;
            }
            foreach ($details as &$d) {
                $d['promo'] = $this->promoUntukMenu((int)$d['menu']['id'], $promos, $d['harga'], $subtotal);
                $d['harga_promo'] = self::hargaPromo($d['harga'], $d['promo']);
                $diskonPromo += ($d['harga']-$d['harga_promo'])*$d['qty'];
            } unset($d);
            $setelahPromo = max(0,$subtotal-$diskonPromo);
            $voucher=null; $diskonVoucher=0;
            if ($voucherId) {
                $voucher=(new VoucherPelangganModel())->where('id',$voucherId)->where('user_id',$userId)->first();
                if (!$voucher) throw new RuntimeException('Voucher bukan milik pelanggan tersebut.');
                if ($voucher['status']!=='belum_dipakai') throw new RuntimeException('Voucher sudah dipakai atau kedaluwarsa.');
                if ($voucher['berlaku_sampai'] < date('Y-m-d')) {
                    (new VoucherPelangganModel())->update($voucherId,['status'=>'kedaluwarsa']);
                    throw new RuntimeException('Voucher sudah kedaluwarsa.');
                }
                if ($setelahPromo < (int)$voucher['min_belanja']) throw new RuntimeException('Belanja belum mencapai syarat minimum voucher.');
                $diskonVoucher=min($setelahPromo,(int)$voucher['nilai']);
            }
            $total=max(0,$setelahPromo-$diskonVoucher);
            $aturan=$this->aturan();
            $poin=self::poinDariTotal($total,(int)$aturan['rupiah_per_poin']);
            $kode='TRX-'.date('YmdHis').'-'.strtoupper(bin2hex(random_bytes(2)));
            $trxId=(new TransaksiModel())->insert([
                'kode'=>$kode,'user_id'=>$userId,'admin_id'=>$adminId,'subtotal'=>$subtotal,
                'diskon_promo'=>$diskonPromo,'voucher_id'=>$voucherId,'diskon_voucher'=>$diskonVoucher,
                'total_bayar'=>$total,'poin_didapat'=>$poin,
            ],true);
            foreach ($details as $d) {
                (new TransaksiDetailModel())->insert([
                    'transaksi_id'=>$trxId,'menu_id'=>(int)$d['menu']['id'],'nama_menu'=>$d['menu']['nama'],
                    'harga_satuan'=>$d['harga'],'harga_promo_satuan'=>$d['harga_promo'],'qty'=>$d['qty'],
                    'subtotal'=>$d['harga_promo']*$d['qty'],
                ]);
            }
            if ($voucher) (new VoucherPelangganModel())->update($voucherId,['status'=>'sudah_dipakai','transaksi_id'=>$trxId]);
            (new UserModel())->update($userId,[
                'poin'=>(int)$user['poin']+$poin,
                'total_belanja'=>(int)($user['total_belanja'] ?? 0)+$total,
            ]);
            if ($poin>0) (new RiwayatPoinModel())->insert([
                'user_id'=>$userId,'pesanan_id'=>null,'transaksi_id'=>(int)$trxId,'tipe'=>'earn','jumlah_poin'=>$poin,
                'keterangan'=>'Point dari transaksi '.$kode,'created_at'=>date('Y-m-d H:i:s'),
            ]);
            $db->transComplete();
            if ($db->transStatus()===false) throw new RuntimeException('Gagal menyimpan transaksi.');
            return (new TransaksiModel())->find($trxId);
        } catch (\Throwable $e) { $db->transRollback(); throw $e; }
    }
}
