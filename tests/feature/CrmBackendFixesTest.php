<?php

use App\Libraries\CrmWarungService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Services;

/**
 * Regresi fix backend/security/function hasil audit WBS 3.
 *
 * @internal
 */
final class CrmBackendFixesTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    // shortcut: refresh=false karena down() migrasi legacy
    // AddCrmFieldsToUsersTable gagal regress di SQLite (sudah ada sebelum
    // fix ini); fixture tiap test memakai username/kode unik.
    protected $refresh     = false;
    protected $migrateOnce = true;

    private function buatUser(string $username, string $role = 'member', array $extra = []): int
    {
        $now = date('Y-m-d H:i:s');
        $this->db->table('users')->insert($extra + [
            'nama' => ucfirst($username), 'username' => $username,
            'email' => $username . '@example.com',
            'password' => password_hash('password123', PASSWORD_BCRYPT, ['cost' => 4]),
            'aktif' => 'Y', 'role' => $role, 'no_hp' => null, 'alamat' => null,
            'poin' => 0, 'tier' => 'Bronze', 'total_belanja' => 0,
            'created_at' => $now, 'updated_at' => $now,
        ]);
        return (int) $this->db->insertID();
    }

    private function buatMenu(string $kode, string $nama, string $kategori, int $harga): int
    {
        $now = date('Y-m-d H:i:s');
        $this->db->table('menu')->insert([
            'kode' => $kode, 'nama' => $nama, 'kategori' => $kategori,
            'deskripsi' => 'Menu ' . $nama, 'harga' => $harga, 'aktif' => 'Y',
            'created_at' => $now, 'updated_at' => $now,
        ]);
        return (int) $this->db->insertID();
    }

    private function sesi(int $id, string $role = 'member'): array
    {
        return ['id' => $id, 'username' => 'user' . $id, 'nama' => 'User ' . $id, 'role' => $role, 'logged_in' => true];
    }

    private function post(string $path, array $params = [], ?array $session = null)
    {
        $token = bin2hex(random_bytes(16));
        $_COOKIE['csrf_cookie_name'] = $token;
        Services::resetSingle('superglobals');
        Services::resetSingle('security');
        $this->withHeaders(['Cookie' => 'csrf_cookie_name=' . $token]);
        if ($session !== null) {
            $this->withSession($session);
        }
        return $this->call('POST', $path, $params + ['csrf_test_name' => $token]);
    }

    private function getDenganSesi(string $path, ?array $session = null)
    {
        if ($session !== null) {
            $this->withSession($session);
        }
        return $this->call('GET', $path);
    }

    public function testPromoTumpangTindihDipilihDiskonTerbesar(): void
    {
        $svc    = new CrmWarungService();
        $promos = [
            ['menu_id' => 1, 'tipe' => 'persen', 'nilai' => 10, 'min_belanja' => 0],
            ['menu_id' => null, 'tipe' => 'nominal', 'nilai' => 5000, 'min_belanja' => 0],
            ['menu_id' => 2, 'tipe' => 'persen', 'nilai' => 90, 'min_belanja' => 0],
        ];
        // Harga 25000: spesifik 10% = 2500, umum nominal 5000 -> umum menang.
        $this->assertSame(5000, CrmWarungService::hitungDiskon(25000, $svc->promoUntukMenu(1, $promos, 25000)));
        // Promo umum syarat min. belanja tidak terpenuhi -> promo spesifik dipakai.
        $promos[1]['min_belanja'] = 100000;
        $this->assertSame(2500, CrmWarungService::hitungDiskon(25000, $svc->promoUntukMenu(1, $promos, 25000, 25000)));
    }

    public function testLoginErrorGenerikDanPasswordLamaTetapBisaLogin(): void
    {
        // Akun demo lama berpassword < 8 karakter tetap bisa login.
        $this->buatUser('demo_lama', 'member', [
            'password' => password_hash('gulo133', PASSWORD_BCRYPT, ['cost' => 4]),
        ]);

        $salahUser = $this->post('proses-login', ['username' => 'tidak_ada', 'password' => 'apapun123']);
        $salahUser->assertSessionHas('gagal', ['Username atau kata sandi tidak sesuai.']);

        $salahPass = $this->post('proses-login', ['username' => 'demo_lama', 'password' => 'salah12345']);
        $salahPass->assertSessionHas('gagal', ['Username atau kata sandi tidak sesuai.']);

        $ok = $this->post('proses-login', ['username' => 'demo_lama', 'password' => 'gulo133']);
        $ok->assertRedirectTo('pelanggan');
    }

    public function testRegisterPasswordMin8DanNoHpUnik(): void
    {
        $this->buatUser('pemilik_hp', 'member', ['no_hp' => '081200000001']);

        $pendek = $this->post('proses-register', [
            'nama' => 'Baru', 'username' => 'baru1', 'email' => 'baru1@example.com',
            'no_hp' => '081200000002', 'password' => 'abc123', 'konfirmasi_password' => 'abc123',
        ]);
        $pendek->assertSessionHas('gagal');
        $this->dontSeeInDatabase('users', ['username' => 'baru1']);

        $duplikatHp = $this->post('proses-register', [
            'nama' => 'Baru', 'username' => 'baru2', 'email' => 'baru2@example.com',
            'no_hp' => '081200000001', 'password' => 'password123', 'konfirmasi_password' => 'password123',
        ]);
        $duplikatHp->assertSessionHas('gagal');
        $this->dontSeeInDatabase('users', ['username' => 'baru2']);
    }

    public function testForgotPasswordGenerikTokenTerHashDanResetBekerja(): void
    {
        $id = $this->buatUser('lupa_pass');

        $tidakAda = $this->post('proses-forgot-password', ['email' => 'tidakada@example.com']);
        $tidakAda->assertSessionHas('success', 'Jika email terdaftar, link reset kata sandi telah dikirim ke email tersebut.');
        $tidakAda->assertDontSee('reset-password/');

        $ada = $this->post('proses-forgot-password', ['email' => 'lupa_pass@example.com']);
        $ada->assertSessionHas('success', 'Jika email terdaftar, link reset kata sandi telah dikirim ke email tersebut.');
        $ada->assertDontSee('reset-password/');

        $row = $this->db->table('users')->where('id', $id)->get()->getRowArray();
        $this->assertNotEmpty($row['reset_token']);
        // Token tersimpan sebagai hash SHA-256, bukan token mentah yang bisa dipakai.
        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $row['reset_token']);

        // Token mentah hasil hash tidak diketahui test; simulasikan token sah
        // dengan menanam hash dari token yang diketahui, seperti alur email.
        $token = bin2hex(random_bytes(32));
        $this->db->table('users')->where('id', $id)->update([
            'reset_token' => hash('sha256', $token),
            'reset_token_expires' => date('Y-m-d H:i:s', strtotime('+1 hour')),
        ]);
        $this->getDenganSesi('reset-password/' . $token)->assertOK();

        $pendek = $this->post('proses-reset-password', [
            'token' => $token, 'password' => 'abc123', 'konfirmasi_password' => 'abc123',
        ]);
        $pendek->assertSessionHas('gagal');

        $ok = $this->post('proses-reset-password', [
            'token' => $token, 'password' => 'passwordbaru1', 'konfirmasi_password' => 'passwordbaru1',
        ]);
        $ok->assertRedirectTo('login');
        $row = $this->db->table('users')->where('id', $id)->get()->getRowArray();
        $this->assertNull($row['reset_token']);
        $this->assertTrue(password_verify('passwordbaru1', $row['password']));
    }

    public function testMenuNamaKategoriUnikDanEditMenuPromoPenuh(): void
    {
        $admin  = $this->buatUser('admin1', 'admin');
        $menuId = $this->buatMenu('BG-001', 'Bakso Urat', 'Bakso', 25000);
        $sesi   = $this->sesi($admin, 'admin');

        $duplikat = $this->post('admin/menu', [
            'kode' => 'BG-002', 'nama' => 'bakso urat', 'kategori' => 'Bakso', 'harga' => 10000, 'aktif' => 'Y',
        ], $sesi);
        $duplikat->assertSessionHas('gagal');
        $this->dontSeeInDatabase('menu', ['kode' => 'BG-002']);

        // Edit penuh: nama, kategori, deskripsi, harga, status.
        $this->post('admin/menu', [
            'id' => $menuId, 'kode' => 'BG-001', 'nama' => 'Bakso Urat Spesial', 'kategori' => 'Bakso Sapi',
            'deskripsi' => 'Deskripsi baru', 'harga' => 27000, 'aktif' => 'Y',
        ], $sesi)->assertSessionHas('pesan');
        $this->seeInDatabase('menu', ['id' => $menuId, 'nama' => 'Bakso Urat Spesial', 'kategori' => 'Bakso Sapi', 'harga' => 27000]);

        // Buat lalu edit penuh promo.
        $this->post('admin/promo', [
            'nama' => 'Promo Awal', 'menu_id' => $menuId, 'tipe' => 'persen', 'nilai' => 10,
            'min_belanja' => 0, 'berlaku_mulai' => date('Y-m-d'), 'berlaku_sampai' => date('Y-m-d'), 'aktif' => 'Y',
        ], $sesi)->assertSessionHas('pesan');
        $promoId = (int) $this->db->table('promosi')->where('nama', 'Promo Awal')->get()->getRowArray()['id'];
        $this->post('admin/promo', [
            'id' => $promoId, 'nama' => 'Promo Revisi', 'menu_id' => '', 'tipe' => 'nominal', 'nilai' => 7000,
            'min_belanja' => 20000, 'berlaku_mulai' => date('Y-m-d'), 'berlaku_sampai' => date('Y-m-d', strtotime('+7 days')), 'aktif' => 'N',
        ], $sesi)->assertSessionHas('pesan');
        $this->seeInDatabase('promosi', ['id' => $promoId, 'nama' => 'Promo Revisi', 'tipe' => 'nominal', 'nilai' => 7000, 'aktif' => 'N']);
    }

    public function testTransaksiPromoTerbesarVoucherMilikSendiriDanMutasiBerreferensi(): void
    {
        $admin     = $this->buatUser('admin2', 'admin');
        $pelanggan = $this->buatUser('pelanggan1', 'member', ['poin' => 0]);
        $orangLain = $this->buatUser('pelanggan2');
        $menuId    = $this->buatMenu('BG-010', 'Bakso Promo', 'Bakso', 25000);
        $now       = date('Y-m-d H:i:s');
        // Promo spesifik 10% (2500) vs promo umum nominal 5000 -> terbesar menang.
        $this->db->table('promosi')->insert([
            'nama' => 'Spesifik 10', 'menu_id' => $menuId, 'tipe' => 'persen', 'nilai' => 10,
            'min_belanja' => 0, 'berlaku_mulai' => date('Y-m-d'), 'berlaku_sampai' => date('Y-m-d'),
            'aktif' => 'Y', 'created_at' => $now, 'updated_at' => $now,
        ]);
        $this->db->table('promosi')->insert([
            'nama' => 'Umum 5000', 'menu_id' => null, 'tipe' => 'nominal', 'nilai' => 5000,
            'min_belanja' => 0, 'berlaku_mulai' => date('Y-m-d'), 'berlaku_sampai' => date('Y-m-d'),
            'aktif' => 'Y', 'created_at' => $now, 'updated_at' => $now,
        ]);
        $this->db->table('voucher_pelanggan')->insert([
            'user_id' => $orangLain, 'kode' => 'GANGSAR-MILIKLAIN', 'nilai' => 10000, 'min_belanja' => 0,
            'poin_ditukar' => 100, 'berlaku_sampai' => date('Y-m-d', strtotime('+30 days')),
            'status' => 'belum_dipakai', 'created_at' => $now, 'updated_at' => $now,
        ]);
        $voucherLain = (int) $this->db->insertID();

        $jumlahTrxAwal = $this->db->table('transaksi')->countAllResults();
        // Voucher orang lain ditolak, transaksi tidak tersimpan.
        $ditolak = $this->post('admin/transaksi', [
            'user_id' => $pelanggan, 'qty' => [$menuId => '2'], 'voucher_id' => $voucherLain,
        ], $this->sesi($admin, 'admin'));
        $ditolak->assertSessionHas('gagal');
        $this->assertSame($jumlahTrxAwal, $this->db->table('transaksi')->countAllResults());

        $this->post('admin/transaksi', [
            'user_id' => $pelanggan, 'qty' => [$menuId => '2'], 'voucher_id' => '',
        ], $this->sesi($admin, 'admin'))->assertSessionHas('pesan');
        $trx = $this->db->table('transaksi')->where('user_id', $pelanggan)->orderBy('id', 'DESC')->get()->getRowArray();
        $this->assertSame(50000, (int) $trx['subtotal']);
        $this->assertSame(10000, (int) $trx['diskon_promo']); // 2 x 5000 promo terbesar
        $this->assertSame(40000, (int) $trx['total_bayar']);
        $this->assertSame(4, (int) $trx['poin_didapat']);

        $mutasi = $this->db->table('riwayat_poin')->where('user_id', $pelanggan)->get()->getRowArray();
        $this->assertSame((int) $trx['id'], (int) $mutasi['transaksi_id']);
        $this->assertSame('earn', $mutasi['tipe']);
    }

    public function testTukarPoinMutasiTanpaTransaksi(): void
    {
        $pelanggan = $this->buatUser('penukar', 'member', ['poin' => 150]);
        $this->post('pelanggan/tukar-poin', [], $this->sesi($pelanggan))->assertSessionHas('pesan');
        $mutasi = $this->db->table('riwayat_poin')->where('user_id', $pelanggan)->get()->getRowArray();
        $this->assertSame('redeem', $mutasi['tipe']);
        $this->assertNull($mutasi['transaksi_id']);
        $this->seeInDatabase('users', ['id' => $pelanggan, 'poin' => 50]);
    }

    public function testKritikSaranPelangganDanTanggapanAdmin(): void
    {
        $admin     = $this->buatUser('admin3', 'admin');
        $pelanggan = $this->buatUser('pengkritik');

        $this->post('pelanggan/kritik-saran', [
            'subjek' => 'Kuah kurang panas', 'pesan' => 'Mohon kuah disajikan lebih panas.',
        ], $this->sesi($pelanggan))->assertSessionHas('pesan');
        $kritik = $this->db->table('kritik_saran')->where('user_id', $pelanggan)->get()->getRowArray();
        $this->assertSame('baru', $kritik['status']);

        // Pelanggan lain tidak bisa menanggapi lewat route admin.
        $this->post('admin/kritik-saran/' . $kritik['id'], [
            'status' => 'ditanggapi', 'balasan_admin' => 'Palsu',
        ], $this->sesi($pelanggan));
        $this->seeInDatabase('kritik_saran', ['id' => $kritik['id'], 'status' => 'baru']);

        $this->post('admin/kritik-saran/' . $kritik['id'], [
            'status' => 'ditanggapi', 'balasan_admin' => 'Terima kasih, akan kami perbaiki.',
        ], $this->sesi($admin, 'admin'))->assertSessionHas('pesan');

        $adminPage = $this->getDenganSesi('admin', $this->sesi($admin, 'admin'));
        $adminPage->assertOK();
        $adminPage->assertSee('saran pelanggan');
        $adminPage->assertSee('Edit pelanggan');

        $halaman = $this->getDenganSesi('pelanggan', $this->sesi($pelanggan));
        $halaman->assertOK();
        $halaman->assertSee('Terima kasih, akan kami perbaiki.');
    }

    public function testStrukHanyaPemilikDanAdmin(): void
    {
        $admin     = $this->buatUser('admin4', 'admin');
        $pemilik   = $this->buatUser('pemilik_struk');
        $orangLain = $this->buatUser('bukan_pemilik');
        $menuId    = $this->buatMenu('BG-020', 'Bakso Struk', 'Bakso', 20000);
        $trx       = (new CrmWarungService())->catatTransaksi($admin, $pemilik, [$menuId => 1]);

        $strukPemilik = $this->getDenganSesi('transaksi/' . $trx['id'] . '/struk', $this->sesi($pemilik));
        $strukPemilik->assertOK();
        $strukPemilik->assertSee($trx['kode']);
        $this->getDenganSesi('transaksi/' . $trx['id'] . '/struk', $this->sesi($admin, 'admin'))->assertOK();

        // Di feature test PageNotFoundException dilempar, di produksi jadi 404.
        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);
        $this->getDenganSesi('transaksi/' . $trx['id'] . '/struk', $this->sesi($orangLain));
    }

    public function testAdminKelolaPelangganDanPenyesuaianPointTercatat(): void
    {
        $admin     = $this->buatUser('admin5', 'admin');
        $pelanggan = $this->buatUser('dikelola', 'member', ['poin' => 20, 'no_hp' => '081200000010']);
        $lain      = $this->buatUser('lain_hp', 'member', ['no_hp' => '081200000011']);
        $sesi      = $this->sesi($admin, 'admin');

        // No HP duplikat pelanggan lain ditolak.
        $this->post('admin/pelanggan/' . $pelanggan, [
            'nama' => 'Dikelola', 'no_hp' => '081200000011', 'alamat' => 'Baru', 'aktif' => 'Y',
        ], $sesi)->assertSessionHas('gagal');

        $this->post('admin/pelanggan/' . $pelanggan, [
            'nama' => 'Nama Baru', 'no_hp' => '081200000012', 'alamat' => 'Alamat baru', 'aktif' => 'N',
        ], $sesi)->assertSessionHas('pesan');
        $this->seeInDatabase('users', ['id' => $pelanggan, 'nama' => 'Nama Baru', 'aktif' => 'N']);

        $this->post('admin/pelanggan/' . $pelanggan . '/poin', [
            'delta' => 15, 'keterangan' => 'Kompensasi antrean',
        ], $sesi)->assertSessionHas('pesan');
        $this->seeInDatabase('users', ['id' => $pelanggan, 'poin' => 35]);
        $mutasi = $this->db->table('riwayat_poin')->where('user_id', $pelanggan)->get()->getRowArray();
        $this->assertStringContainsString('Penyesuaian point oleh admin: Kompensasi antrean', $mutasi['keterangan']);

        // Pengurangan melebihi saldo ditolak.
        $this->post('admin/pelanggan/' . $pelanggan . '/poin', [
            'delta' => -100, 'keterangan' => 'Terlalu besar',
        ], $sesi)->assertSessionHas('gagal');
        $this->seeInDatabase('users', ['id' => $pelanggan, 'poin' => 35]);
    }

    public function testGantiPasswordProfilDanProfilNoHpUnik(): void
    {
        $pelanggan = $this->buatUser('ganti_pass', 'member', ['no_hp' => '081200000020']);
        $this->buatUser('hp_lain', 'member', ['no_hp' => '081200000021']);
        $sesi = $this->sesi($pelanggan);

        $this->post('pelanggan/profil', [
            'nama' => 'Ganti Pass', 'no_hp' => '081200000021', 'alamat' => '',
        ], $sesi)->assertSessionHas('gagal');

        $this->post('pelanggan/ganti-password', [
            'password_lama' => 'salah', 'password_baru' => 'passwordbaru1', 'konfirmasi_password' => 'passwordbaru1',
        ], $sesi)->assertSessionHas('gagal');

        $this->post('pelanggan/ganti-password', [
            'password_lama' => 'password123', 'password_baru' => 'abc123', 'konfirmasi_password' => 'abc123',
        ], $sesi)->assertSessionHas('gagal');

        $this->post('pelanggan/ganti-password', [
            'password_lama' => 'password123', 'password_baru' => 'passwordbaru1', 'konfirmasi_password' => 'passwordbaru1',
        ], $sesi)->assertSessionHas('pesan');
        $row = $this->db->table('users')->where('id', $pelanggan)->get()->getRowArray();
        $this->assertTrue(password_verify('passwordbaru1', $row['password']));
    }

    public function testLaporanFilterCsvDanRingkasan(): void
    {
        $admin     = $this->buatUser('admin6', 'admin');
        $pelanggan = $this->buatUser('pelanggan_laporan', 'member', ['poin' => 100]);
        $menuId    = $this->buatMenu('BG-030', 'Bakso Laporan', 'Bakso', 30000);
        $trx       = (new CrmWarungService())->catatTransaksi($admin, $pelanggan, [$menuId => 2]);
        $hariIni   = date('Y-m-d');
        $sesi      = $this->sesi($admin, 'admin');
        $query     = 'dari=' . $hariIni . '&sampai=' . $hariIni;

        $html = $this->getDenganSesi('admin/laporan?' . $query, $sesi);
        $html->assertOK();
        $html->assertSee('Penjualan per menu');
        $html->assertSee('Bakso Laporan');
        $html->assertSee('Rata-rata per transaksi');
        $html->assertSee('Total point beredar');
        $html->assertSee('Rekap harian');
        $html->assertSee($trx['kode']); // referensi transaksi pada mutasi point

        foreach (['penjualan', 'pelanggan', 'point', 'voucher'] as $type) {
            $csv = $this->getDenganSesi('admin/laporan?' . $query . '&format=csv&type=' . $type, $sesi);
            $csv->assertOK();
            $this->assertStringContainsString('text/csv', $csv->response()->getHeaderLine('Content-Type'));
            $this->assertStringContainsString('laporan-' . $type, $csv->response()->getHeaderLine('Content-Disposition'));
        }
        $csvPoint = $this->getDenganSesi('admin/laporan?' . $query . '&format=csv&type=point', $sesi);
        $this->assertStringContainsString($trx['kode'], $csvPoint->response()->getBody());

        // Periode kosong: laporan pelanggan tidak menghitung transaksi di luar periode.
        $kemarin = date('Y-m-d', strtotime('-1 day'));
        $csvPelanggan = $this->getDenganSesi(
            'admin/laporan?dari=' . $kemarin . '&sampai=' . $kemarin . '&format=csv&type=pelanggan', $sesi);
        $this->assertStringContainsString(',0,0,', $csvPelanggan->response()->getBody());
    }

    public function testPencarianDanFilterKategoriMenu(): void
    {
        $this->buatMenu('BG-040', 'Bakso Keju', 'Bakso', 28000);
        $this->buatMenu('BG-041', 'Es Jeruk', 'Minuman', 8000);

        $cari = $this->getDenganSesi('pelanggan?q=keju');
        $cari->assertOK();
        $cari->assertSee('Bakso Keju');
        $cari->assertDontSee('Es Jeruk');

        $filter = $this->getDenganSesi('pelanggan?kategori=Minuman');
        $filter->assertOK();
        $filter->assertSee('Es Jeruk');
        $filter->assertDontSee('Bakso Keju');
    }

    public function testIndexUnikDatabaseNoHpDanMenu(): void
    {
        $this->buatUser('unik_hp', 'member', ['no_hp' => '081200000030']);
        $this->buatMenu('BG-050', 'Bakso Unik', 'Bakso', 10000);

        $gagalHp = false;
        try {
            $this->buatUser('unik_hp2', 'member', ['no_hp' => '081200000030']);
        } catch (\Throwable) {
            $gagalHp = true;
        }
        $this->assertTrue($gagalHp, 'Insert no_hp duplikat harus ditolak index unik');

        $gagalMenu = false;
        try {
            $this->buatMenu('BG-051', 'Bakso Unik', 'Bakso', 12000);
        } catch (\Throwable) {
            $gagalMenu = true;
        }
        $this->assertTrue($gagalMenu, 'Insert nama+kategori menu duplikat harus ditolak index unik');
    }
}
