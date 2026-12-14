<?php

namespace App\Controllers;

use App\Models\KuponModel;
use App\Models\PesananDetailModel;
use App\Models\PesananModel;
use App\Models\ProdukModel;
use App\Models\RiwayatPoinModel;
use App\Models\UserModel;

class CheckoutController extends BaseController
{
    protected ProdukModel $produkModel;
    protected KuponModel $kuponModel;
    protected PesananModel $pesananModel;
    protected PesananDetailModel $detailModel;
    protected UserModel $userModel;
    protected RiwayatPoinModel $riwayatPoinModel;

    public function __construct()
    {
        helper(['url', 'form']);
        $this->produkModel      = new ProdukModel();
        $this->kuponModel       = new KuponModel();
        $this->pesananModel     = new PesananModel();
        $this->detailModel      = new PesananDetailModel();
        $this->userModel        = new UserModel();
        $this->riwayatPoinModel = new RiwayatPoinModel();
    }

    /**
     * Menyinkronkan keranjang session dengan data harga dan stok terbaru di database.
     */
    private function sinkronisasiKeranjang(): array
    {
        $cart  = session()->get('cart') ?? [];
        $valid = [];

        foreach ($cart as $produkId => $item) {
            $produk = $this->produkModel->find((int) $produkId);
            if (!$produk || (int) $produk['stok'] <= 0) {
                continue;
            }

            $valid[(int) $produkId] = [
                'id'       => (int) $produk['id'],
                'kdproduk' => $produk['kdproduk'],
                'nmproduk' => $produk['nmproduk'],
                'kategori' => $produk['kategori'],
                'harga'    => (int) $produk['harga'],
                'stok'     => (int) $produk['stok'],
                'satuan'   => $produk['satuan'],
                'gambar'   => $produk['gambar'] ?: 'noimage.jpg',
                'qty'      => min((int) $item['qty'], (int) $produk['stok']),
            ];
        }

        session()->set('cart', $valid);
        return array_values($valid);
    }

    /**
     * Halaman Checkout (detail keranjang, ubah qty/hapus, kupon, poin, COD/Transfer).
     */
    public function index()
    {
        $items    = $this->sinkronisasiKeranjang();
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['harga'] * $item['qty'];
        }

        $member = null;
        if (session()->get('logged_in') && session()->get('id')) {
            $member = $this->userModel->find((int) session()->get('id'));
        }

        $pending = session()->get('pending_checkout') ?? [];
        $kupon   = $this->kuponModel->getKuponAktif();

        return view('pelanggan/checkout', [
            'title'          => 'Checkout & Pembayaran — DMBotzZ',
            'items'          => $items,
            'subtotal'       => $subtotal,
            'member'         => $member,
            'kuponAktif'     => $kupon,
            'pending'        => $pending,
            'nilaiTukarPoin' => PesananModel::NILAI_TUKAR_POIN,
        ]);
    }

    /**
     * Validasi kupon promo via AJAX sebelum checkout diproses.
     */
    public function cekKupon()
    {
        $kode     = (string) ($this->request->getPost('kode_kupon') ?? '');
        $items    = $this->sinkronisasiKeranjang();
        $subtotal = 0;

        foreach ($items as $item) {
            $subtotal += $item['harga'] * $item['qty'];
        }

        $hasil = $this->kuponModel->validasiDanHitung($kode, $subtotal);

        return $this->response->setJSON([
            'valid'     => $hasil['valid'],
            'message'   => $hasil['message'],
            'diskon'    => $hasil['diskon'],
            'kode'      => $hasil['kupon']['kode'] ?? '',
            'nama'      => $hasil['kupon']['nama_promo'] ?? '',
            'csrf_name' => csrf_token(),
            'csrf_hash' => csrf_hash(),
        ]);
    }

    /**
     * Memproses checkout:
     * - Belum login -> simpan draft checkout & redirect ke halaman login/daftar.
     * - Sudah login -> simpan transaksi DB, update stok & poin CRM, redirect ke daftar pesanan.
     */
    public function proses()
    {
        $items = $this->sinkronisasiKeranjang();
        if (empty($items)) {
            return redirect()->to('/')->with('gagal', ['Keranjang belanja Anda masih kosong.']);
        }

        // Jika belum login, simpan data checkout sementara lalu arahkan ke login/daftar
        if (!session()->get('logged_in')) {
            session()->set('pending_checkout', $this->request->getPost());
            session()->set('redirect_after_login', site_url('checkout'));

            return redirect()->to('/login')->with(
                'pesan',
                'Silakan login atau daftar member terlebih dahulu untuk menyelesaikan checkout dan mengumpulkan poin CRM.'
            );
        }

        $rules = [
            'nama_penerima' => [
                'rules'  => 'required|min_length[3]',
                'errors' => [
                    'required'   => 'Nama penerima wajib diisi.',
                    'min_length' => 'Nama penerima minimal 3 karakter.',
                ],
            ],
            'no_hp' => [
                'rules'  => 'required|min_length[8]',
                'errors' => [
                    'required'   => 'Nomor HP / WhatsApp wajib diisi.',
                    'min_length' => 'Nomor HP minimal 8 digit.',
                ],
            ],
            'alamat_pengiriman' => [
                'rules'  => 'required|min_length[10]',
                'errors' => [
                    'required'   => 'Alamat pengiriman wajib diisi.',
                    'min_length' => 'Alamat pengiriman minimal 10 karakter.',
                ],
            ],
            'metode_pembayaran' => [
                'rules'  => 'required|in_list[COD,Transfer]',
                'errors' => [
                    'required' => 'Pilih metode pembayaran terlebih dahulu.',
                    'in_list'  => 'Metode pembayaran tidak valid.',
                ],
            ],
        ];

        if ($this->request->getPost('metode_pembayaran') === 'Transfer') {
            $rules['bank_tujuan'] = [
                'rules'  => 'required',
                'errors' => ['required' => 'Pilih rekening bank tujuan transfer.'],
            ];
        }

        if (!$this->validate($rules)) {
            return redirect()->to('/checkout')->withInput()->with('gagal', $this->validator->getErrors());
        }

        $userId = (int) session()->get('id');
        $user   = $this->userModel->find($userId);
        if (!$user) {
            return redirect()->to('/login')->with('gagal', ['Sesi akun tidak ditemukan.']);
        }

        // Hitung subtotal terverifikasi di sisi server
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['harga'] * $item['qty'];
        }

        // Validasi kupon di server
        $kodeKuponInput = trim((string) ($this->request->getPost('kode_kupon') ?? ''));
        $diskonKupon    = 0;
        $kuponTerpakai  = null;
        if ($kodeKuponInput !== '') {
            $hasilKupon = $this->kuponModel->validasiDanHitung($kodeKuponInput, $subtotal);
            if (!$hasilKupon['valid']) {
                return redirect()->to('/checkout')->withInput()->with('gagal', [$hasilKupon['message']]);
            }
            $diskonKupon   = (int) $hasilKupon['diskon'];
            $kuponTerpakai = $hasilKupon['kupon'];
        }

        $sisaTagihan = max(0, $subtotal - $diskonKupon);

        // Validasi penukaran poin CRM
        $pakaiPoin     = (bool) $this->request->getPost('pakai_poin');
        $poinInput     = max(0, (int) ($this->request->getPost('jumlah_poin') ?? 0));
        $poinTersedia  = (int) ($user['poin'] ?? 0);
        $poinDigunakan = 0;
        $diskonPoin    = 0;

        if ($pakaiPoin && $poinInput > 0 && $poinTersedia > 0 && $sisaTagihan > 0) {
            $maxPoinTagihan = (int) floor($sisaTagihan / PesananModel::NILAI_TUKAR_POIN);
            $poinDigunakan  = min($poinInput, $poinTersedia, $maxPoinTagihan);
            $diskonPoin     = $poinDigunakan * PesananModel::NILAI_TUKAR_POIN;
        }

        $ongkir     = 0; // Gratis ongkir promo toko
        $totalBayar = max(0, $sisaTagihan - $diskonPoin + $ongkir);

        // Hitung reward poin CRM dari transaksi ini
        $multiplier  = $this->userModel->getMultiplierTier($user['tier'] ?? 'Bronze');
        $poinDidapat = (int) floor(($totalBayar / 1000) * $multiplier);

        $metode       = (string) $this->request->getPost('metode_pembayaran');
        $bankTujuan   = $metode === 'Transfer' ? (string) $this->request->getPost('bank_tujuan') : null;
        $statusOrder  = $metode === 'Transfer' ? 'Menunggu Pembayaran' : 'Menunggu Konfirmasi';
        $statusBayar  = 'Belum Bayar';
        $kodePesanan  = $this->pesananModel->generateKodePesanan();

        $db = \Config\Database::connect();
        $db->transStart();

        $pesananId = $this->pesananModel->insert([
            'kode_pesanan'      => $kodePesanan,
            'user_id'           => $userId,
            'nama_penerima'     => $this->request->getPost('nama_penerima'),
            'no_hp'             => $this->request->getPost('no_hp'),
            'alamat_pengiriman' => $this->request->getPost('alamat_pengiriman'),
            'catatan'           => $this->request->getPost('catatan'),
            'metode_pembayaran' => $metode,
            'bank_tujuan'       => $bankTujuan,
            'subtotal'          => $subtotal,
            'kode_kupon'        => $kuponTerpakai['kode'] ?? null,
            'diskon_kupon'      => $diskonKupon,
            'poin_digunakan'    => $poinDigunakan,
            'diskon_poin'       => $diskonPoin,
            'ongkir'            => $ongkir,
            'total_bayar'       => $totalBayar,
            'poin_didapat'      => $poinDidapat,
            'status_pesanan'    => $statusOrder,
            'status_pembayaran' => $statusBayar,
        ]);

        // Simpan detail pesanan & kurangi stok produk
        foreach ($items as $item) {
            $this->detailModel->insert([
                'pesanan_id'   => $pesananId,
                'produk_id'    => $item['id'],
                'nmproduk'     => $item['nmproduk'],
                'harga_satuan' => $item['harga'],
                'qty'          => $item['qty'],
                'subtotal'     => $item['harga'] * $item['qty'],
            ]);

            $this->produkModel->set('stok', 'stok - ' . (int) $item['qty'], false)
                ->where('id', $item['id'])
                ->where('stok >=', (int) $item['qty'])
                ->update();
        }

        // Tambah counter pemakaian kupon
        if ($kuponTerpakai) {
            $this->kuponModel->update($kuponTerpakai['id'], [
                'terpakai' => ((int) $kuponTerpakai['terpakai']) + 1,
            ]);
        }

        // Update saldo poin, total belanja, tier CRM, & lengkapi alamat/HP user jika kosong
        $poinBaru         = max(0, $poinTersedia - $poinDigunakan + $poinDidapat);
        $totalBelanjaBaru = ((int) ($user['total_belanja'] ?? 0)) + $totalBayar;
        $tierBaru         = $this->userModel->hitungTier($totalBelanjaBaru);

        $this->userModel->update($userId, [
            'poin'          => $poinBaru,
            'total_belanja' => $totalBelanjaBaru,
            'tier'          => $tierBaru,
            'no_hp'         => $user['no_hp'] ?: $this->request->getPost('no_hp'),
            'alamat'        => $user['alamat'] ?: $this->request->getPost('alamat_pengiriman'),
        ]);

        // Catat mutasi riwayat poin CRM
        $this->riwayatPoinModel->catatPoin(
            $userId,
            (int) $pesananId,
            'redeem',
            $poinDigunakan,
            "Penukaran poin untuk pesanan {$kodePesanan}"
        );
        $this->riwayatPoinModel->catatPoin(
            $userId,
            (int) $pesananId,
            'earn',
            $poinDidapat,
            "Reward poin belanja pesanan {$kodePesanan}"
        );

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('/checkout')->withInput()->with('gagal', ['Terjadi kesalahan saat menyimpan pesanan. Silakan coba lagi.']);
        }

        session()->remove(['cart', 'pending_checkout']);

        return redirect()->to('/pesanan')->with(
            'pesan',
            "Pesanan {$kodePesanan} berhasil dibuat! Anda memperoleh +{$poinDidapat} poin CRM."
        );
    }
}
