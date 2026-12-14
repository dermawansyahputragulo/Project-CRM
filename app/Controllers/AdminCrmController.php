<?php

namespace App\Controllers;

use App\Models\CrmInteraksiModel;
use App\Models\KuponModel;
use App\Models\PesananDetailModel;
use App\Models\PesananModel;
use App\Models\UserModel;

class AdminCrmController extends BaseController
{
    protected PesananModel $pesananModel;
    protected PesananDetailModel $detailModel;
    protected UserModel $userModel;
    protected KuponModel $kuponModel;
    protected CrmInteraksiModel $interaksiModel;

    public function __construct()
    {
        helper(['url', 'form']);
        $this->pesananModel   = new PesananModel();
        $this->detailModel    = new PesananDetailModel();
        $this->userModel      = new UserModel();
        $this->kuponModel     = new KuponModel();
        $this->interaksiModel = new CrmInteraksiModel();
    }

    public function pesanan()
    {
        return view('admin_crm/pesanan', [
            'title'    => 'Manajemen Pesanan',
            'subtitle' => 'Kelola transaksi pelanggan, verifikasi pembayaran, dan pengiriman',
            'pesanan'  => $this->pesananModel->getSemuaPesananAdmin(),
        ]);
    }

    public function detailPesanan(int $id)
    {
        $pesanan = $this->pesananModel->select('pesanan.*, users.nama as nama_akun, users.email as email_akun, users.tier as tier_akun')
            ->join('users', 'users.id = pesanan.user_id', 'left')
            ->where('pesanan.id', $id)
            ->first();

        if (!$pesanan) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Pesanan ID {$id} tidak ditemukan.");
        }

        return view('admin_crm/detail_pesanan', [
            'title'    => 'Detail Pesanan ' . $pesanan['kode_pesanan'],
            'subtitle' => 'Rincian invoice dan verifikasi pembayaran',
            'pesanan'  => $pesanan,
            'items'    => $this->detailModel->getDetailDenganProduk($id),
        ]);
    }

    public function updateStatusPesanan(int $id)
    {
        $pesanan = $this->pesananModel->find($id);
        if (!$pesanan) {
            return redirect()->to('admin/pesanan')->with('gagal', ['Pesanan tidak ditemukan.']);
        }

        $this->pesananModel->update($id, [
            'status_pesanan'    => $this->request->getPost('status_pesanan'),
            'status_pembayaran' => $this->request->getPost('status_pembayaran'),
        ]);

        return redirect()->to('admin/pesanan/' . $id)->with('pesan', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * Inline edit status pesanan / pembayaran dari tabel via AJAX.
     */
    public function inlineUpdatePesanan(int $id)
    {
        $pesanan = $this->pesananModel->find($id);
        if (!$pesanan) {
            return $this->response->setStatusCode(404)->setJSON([
                'success'   => false,
                'message'   => 'Pesanan tidak ditemukan.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $field = (string) ($this->request->getPost('field') ?? '');
        $value = trim((string) ($this->request->getPost('value') ?? ''));

        $allowedStatus = ['Menunggu Konfirmasi', 'Menunggu Pembayaran', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
        $allowedBayar  = ['Belum Bayar', 'Menunggu Verifikasi', 'Lunas'];

        if ($field === 'status_pesanan' && in_array($value, $allowedStatus, true)) {
            $this->pesananModel->update($id, ['status_pesanan' => $value]);
        } elseif ($field === 'status_pembayaran' && in_array($value, $allowedBayar, true)) {
            $this->pesananModel->update($id, ['status_pembayaran' => $value]);
        } else {
            return $this->response->setStatusCode(422)->setJSON([
                'success'   => false,
                'message'   => 'Nilai status tidak valid.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        return $this->response->setJSON([
            'success'   => true,
            'message'   => 'Status berhasil diperbarui.',
            'field'     => $field,
            'value'     => $value,
            'csrf_hash' => csrf_hash(),
        ]);
    }

    /**
     * Aksi massal (bulk update status atau hapus) pesanan via AJAX.
     */
    public function bulkPesanan()
    {
        $action = (string) ($this->request->getPost('action') ?? '');
        $idsRaw = $this->request->getPost('ids');
        $ids    = is_array($idsRaw) ? array_values(array_filter(array_map('intval', $idsRaw))) : [];

        if (empty($ids)) {
            return $this->response->setStatusCode(422)->setJSON([
                'success'   => false,
                'message'   => 'Pilih minimal satu pesanan.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $allowedStatus = ['Menunggu Konfirmasi', 'Menunggu Pembayaran', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
        if ($action === 'status') {
            $status = (string) ($this->request->getPost('status_pesanan') ?? '');
            if (!in_array($status, $allowedStatus, true)) {
                return $this->response->setStatusCode(422)->setJSON([
                    'success'   => false,
                    'message'   => 'Status pesanan tidak valid.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }
            $this->pesananModel->whereIn('id', $ids)->set(['status_pesanan' => $status])->update();
            return $this->response->setJSON([
                'success'   => true,
                'message'   => count($ids) . ' pesanan diubah ke "' . $status . '".',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        if ($action === 'delete') {
            $this->pesananModel->whereIn('id', $ids)->delete();
            return $this->response->setJSON([
                'success'   => true,
                'message'   => count($ids) . ' pesanan berhasil dihapus.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        return $this->response->setStatusCode(422)->setJSON([
            'success'   => false,
            'message'   => 'Aksi tidak dikenal.',
            'csrf_hash' => csrf_hash(),
        ]);
    }

    public function pelanggan()
    {
        return view('admin_crm/pelanggan', [
            'title'     => 'Data Pelanggan CRM',
            'subtitle'  => 'Segmentasi Tier Member, Poin Loyalitas, dan Total Belanja',
            'pelanggan' => $this->userModel->getDaftarPelangganCrm(),
        ]);
    }

    public function kupon()
    {
        return view('admin_crm/kupon', [
            'title'    => 'Kupon Promo CRM',
            'subtitle' => 'Kelola kode kupon diskon untuk pelanggan',
            'kupon'    => $this->kuponModel->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function simpanKupon()
    {
        if (!$this->validate([
            'kode'           => 'required|min_length[3]|max_length[30]|is_unique[kupon.kode]',
            'nama_promo'     => 'required',
            'tipe'           => 'required|in_list[persen,nominal]',
            'nilai'          => 'required|integer|greater_than[0]',
            'min_belanja'    => 'required|integer|greater_than_equal_to[0]',
            'kuota'          => 'required|integer|greater_than[0]',
            'berlaku_mulai'  => 'required',
            'berlaku_sampai' => 'required',
        ])) {
            return redirect()->to('admin/kupon')->withInput()->with('gagal', $this->validator->getErrors());
        }

        $this->kuponModel->insert([
            'kode'           => strtoupper(trim((string) $this->request->getPost('kode'))),
            'nama_promo'     => $this->request->getPost('nama_promo'),
            'tipe'           => $this->request->getPost('tipe'),
            'nilai'          => (int) $this->request->getPost('nilai'),
            'min_belanja'    => (int) $this->request->getPost('min_belanja'),
            'maks_diskon'    => $this->request->getPost('maks_diskon') ? (int) $this->request->getPost('maks_diskon') : null,
            'kuota'          => (int) $this->request->getPost('kuota'),
            'terpakai'       => 0,
            'berlaku_mulai'  => $this->request->getPost('berlaku_mulai'),
            'berlaku_sampai' => $this->request->getPost('berlaku_sampai'),
            'aktif'          => 'Y',
        ]);

        return redirect()->to('admin/kupon')->with('pesan', 'Kupon promo berhasil ditambahkan.');
    }

    public function hapusKupon(int $id)
    {
        $this->kuponModel->delete($id);
        return redirect()->to('admin/kupon')->with('pesan', 'Kupon promo berhasil dihapus.');
    }

    public function interaksi()
    {
        return view('admin_crm/interaksi', [
            'title'     => 'Interaksi & Ulasan CRM',
            'subtitle'  => 'Tanggapi ulasan, pertanyaan, dan keluhan pelanggan',
            'interaksi' => $this->interaksiModel->getSemuaInteraksiAdmin(),
        ]);
    }

    public function balasInteraksi(int $id)
    {
        $item = $this->interaksiModel->find($id);
        if (!$item) {
            return redirect()->to('admin/interaksi')->with('gagal', ['Data interaksi tidak ditemukan.']);
        }

        $this->interaksiModel->update($id, [
            'balasan_admin' => $this->request->getPost('balasan_admin'),
            'status'        => $this->request->getPost('status') ?: 'Ditanggapi',
        ]);

        return redirect()->to('admin/interaksi')->with('pesan', 'Balasan CRM berhasil dikirim ke pelanggan.');
    }
}
