<?php

namespace App\Controllers;

use App\Models\CrmInteraksiModel;
use App\Models\PesananDetailModel;
use App\Models\PesananModel;
use App\Models\RiwayatPoinModel;
use App\Models\UserModel;

class PesananController extends BaseController
{
    protected PesananModel $pesananModel;
    protected PesananDetailModel $detailModel;
    protected UserModel $userModel;
    protected RiwayatPoinModel $riwayatPoinModel;
    protected CrmInteraksiModel $interaksiModel;

    public function __construct()
    {
        helper(['url', 'form']);
        $this->pesananModel     = new PesananModel();
        $this->detailModel      = new PesananDetailModel();
        $this->userModel        = new UserModel();
        $this->riwayatPoinModel = new RiwayatPoinModel();
        $this->interaksiModel   = new CrmInteraksiModel();
    }

    /**
     * Halaman daftar pesanan pelanggan + ringkasan poin & tier CRM.
     */
    public function index()
    {
        $userId  = (int) session()->get('id');
        $member  = $this->userModel->find($userId);
        $pesanan = $this->pesananModel->getPesananByUser($userId);

        return view('pelanggan/pesanan', [
            'title'   => 'Daftar Pesanan Saya — DMBotzZ',
            'member'  => $member,
            'pesanan' => $pesanan,
        ]);
    }

    /**
     * Halaman detail pesanan, upload bukti bayar transfer, dan feedback CRM.
     */
    public function detail(int $id)
    {
        $userId  = (int) session()->get('id');
        $pesanan = $this->pesananModel->where('id', $id)->where('user_id', $userId)->first();

        if (!$pesanan) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Pesanan tidak ditemukan.');
        }

        $member    = $this->userModel->find($userId);
        $items     = $this->detailModel->getDetailDenganProduk($id);
        $interaksi = $this->interaksiModel->where('pesanan_id', $id)
            ->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('pelanggan/detail_pesanan', [
            'title'     => 'Detail Pesanan ' . $pesanan['kode_pesanan'],
            'member'    => $member,
            'pesanan'   => $pesanan,
            'items'     => $items,
            'interaksi' => $interaksi,
        ]);
    }

    /**
     * Upload bukti transfer pembayaran oleh pelanggan.
     */
    public function uploadBukti(int $id)
    {
        $userId  = (int) session()->get('id');
        $pesanan = $this->pesananModel->where('id', $id)->where('user_id', $userId)->first();

        if (!$pesanan) {
            return redirect()->to('/pesanan')->with('gagal', ['Pesanan tidak ditemukan.']);
        }

        if (!$this->validate([
            'bukti_bayar' => [
                'rules'  => 'uploaded[bukti_bayar]|mime_in[bukti_bayar,image/png,image/jpeg,image/jpg]|max_size[bukti_bayar,2048]',
                'errors' => [
                    'uploaded' => 'Pilih file gambar bukti transfer terlebih dahulu.',
                    'mime_in'  => 'Format bukti bayar harus JPG, JPEG, atau PNG.',
                    'max_size' => 'Ukuran file maksimal 2 MB.',
                ],
            ],
        ])) {
            return redirect()->to('/pesanan/' . $id)->with('gagal', $this->validator->getErrors());
        }

        $uploadDir = FCPATH . 'uploads/bukti_bayar';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $file    = $this->request->getFile('bukti_bayar');
        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);

        if (!empty($pesanan['bukti_bayar']) && is_file($uploadDir . '/' . $pesanan['bukti_bayar'])) {
            unlink($uploadDir . '/' . $pesanan['bukti_bayar']);
        }

        $this->pesananModel->update($id, [
            'bukti_bayar'       => $newName,
            'status_pembayaran' => 'Menunggu Verifikasi',
        ]);

        return redirect()->to('/pesanan/' . $id)->with('pesan', 'Bukti transfer berhasil diunggah dan menunggu verifikasi admin.');
    }

    /**
     * Konfirmasi pesanan telah diterima oleh pelanggan.
     */
    public function tandaiSelesai(int $id)
    {
        $userId  = (int) session()->get('id');
        $pesanan = $this->pesananModel->where('id', $id)->where('user_id', $userId)->first();

        if (!$pesanan) {
            return redirect()->to('/pesanan')->with('gagal', ['Pesanan tidak ditemukan.']);
        }

        $this->pesananModel->update($id, [
            'status_pesanan'    => 'Selesai',
            'status_pembayaran' => 'Lunas',
        ]);

        return redirect()->to('/pesanan/' . $id)->with('pesan', 'Terima kasih! Pesanan telah ditandai selesai.');
    }

    /**
     * Mengirim ulasan, pertanyaan, atau keluhan CRM pada pesanan.
     */
    public function kirimUlasan(int $id)
    {
        $userId  = (int) session()->get('id');
        $pesanan = $this->pesananModel->where('id', $id)->where('user_id', $userId)->first();

        if (!$pesanan) {
            return redirect()->to('/pesanan')->with('gagal', ['Pesanan tidak ditemukan.']);
        }

        if (!$this->validate([
            'kategori' => 'required|in_list[Ulasan,Pertanyaan,Keluhan]',
            'pesan'    => 'required|min_length[5]',
        ])) {
            return redirect()->to('/pesanan/' . $id)->withInput()->with('gagal', $this->validator->getErrors());
        }

        $rating = (int) ($this->request->getPost('rating') ?? 5);
        $rating = max(1, min(5, $rating));

        $this->interaksiModel->insert([
            'user_id'    => $userId,
            'pesanan_id' => $id,
            'rating'     => $this->request->getPost('kategori') === 'Ulasan' ? $rating : null,
            'kategori'   => $this->request->getPost('kategori'),
            'pesan'      => $this->request->getPost('pesan'),
            'status'     => 'Baru',
        ]);

        return redirect()->to('/pesanan/' . $id)->with('pesan', 'Terima kasih! Masukan CRM Anda telah kami terima.');
    }

    /**
     * Profil Member & Riwayat Poin Loyalitas CRM.
     */
    public function profil()
    {
        $userId      = (int) session()->get('id');
        $member      = $this->userModel->find($userId);
        $riwayatPoin = $this->riwayatPoinModel->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->findAll(30);

        return view('pelanggan/profil', [
            'title'       => 'Profil & Poin CRM — DMBotzZ',
            'member'      => $member,
            'riwayatPoin' => $riwayatPoin,
        ]);
    }

    /**
     * Memperbarui data kontak dan alamat default member.
     */
    public function updateProfil()
    {
        $userId = (int) session()->get('id');

        if (!$this->validate([
            'nama'   => 'required|min_length[3]',
            'no_hp'  => 'permit_empty|min_length[8]',
            'alamat' => 'permit_empty|min_length[5]',
        ])) {
            return redirect()->to('/member-profil')->withInput()->with('gagal', $this->validator->getErrors());
        }

        $nama = $this->request->getPost('nama');
        $this->userModel->update($userId, [
            'nama'   => $nama,
            'no_hp'  => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat'),
        ]);

        session()->set('nama', $nama);

        return redirect()->to('/member-profil')->with('pesan', 'Profil member berhasil diperbarui.');
    }
}
